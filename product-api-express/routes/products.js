/**
 * Routes /api/products.
 * Les blocs @openapi sont lus par swagger-jsdoc (étape 7, apis: ['./routes/*.js']).
 * Les schémas Product / ProductInput sont définis dans docs/express-openapi.yaml (étape 8).
 */
const express = require('express');
const db = require('../db');

const router = express.Router();

// Validation commune du corps { name, price } -> renvoie un objet d'erreurs (vide si valide)
function validateProduct(body, { partial = false } = {}) {
  const errors = {};
  if (!body || typeof body !== 'object') {
    return { body: 'Corps JSON requis' };
  }
  if (!partial || body.name !== undefined) {
    if (typeof body.name !== 'string' || body.name.trim() === '') errors.name = 'name est obligatoire';
  }
  if (!partial || body.price !== undefined) {
    if (typeof body.price !== 'number' || !Number.isFinite(body.price)) errors.price = 'price est obligatoire (nombre)';
    else if (body.price <= 0) errors.price = 'price doit être strictement positif';
  }
  return errors;
}

function parseId(req, res) {
  const id = Number.parseInt(req.params.id, 10);
  if (!Number.isInteger(id) || id <= 0) {
    res.status(400).json({ message: 'Identifiant invalide' });
    return null;
  }
  return id;
}

const notFound = (res, id) => res.status(404).json({ message: `Produit ${id} introuvable` });

/**
 * @openapi
 * /api/products:
 *   get:
 *     tags: [Products]
 *     summary: Récupérer tous les produits
 *     responses:
 *       '200':
 *         description: Liste des produits
 */
router.get('/', async (req, res, next) => {
  try {
    res.json(await db.findAll());
  } catch (err) {
    next(err);
  }
});

/**
 * @openapi
 * /api/products/{id}:
 *   get:
 *     tags: [Products]
 *     summary: Récupérer un produit
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema: {type: integer}
 *     responses:
 *       '200':
 *         description: Produit trouvé
 *       '404':
 *         description: Produit introuvable
 */
router.get('/:id', async (req, res, next) => {
  try {
    const id = parseId(req, res);
    if (id === null) return;
    const product = await db.findById(id);
    return product ? res.json(product) : notFound(res, id);
  } catch (err) {
    return next(err);
  }
});

/**
 * @openapi
 * /api/products:
 *   post:
 *     tags: [Products]
 *     summary: Créer un produit
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *             $ref: '#/components/schemas/ProductInput'
 *     responses:
 *       '201':
 *         description: Produit créé
 *       '400':
 *         description: Requête invalide
 */
router.post('/', async (req, res, next) => {
  try {
    const errors = validateProduct(req.body);
    if (Object.keys(errors).length) return res.status(400).json({ message: 'Requête invalide', errors });
    const created = await db.create({ name: req.body.name.trim(), price: req.body.price });
    return res.status(201).json(created);
  } catch (err) {
    return next(err);
  }
});

/**
 * @openapi
 * /api/products/{id}:
 *   put:
 *     tags: [Products]
 *     summary: Modifier un produit
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema: {type: integer}
 *     responses:
 *       '200':
 *         description: Produit modifié
 */
router.put('/:id', async (req, res, next) => {
  try {
    const id = parseId(req, res);
    if (id === null) return;
    const errors = validateProduct(req.body);
    if (Object.keys(errors).length) return res.status(400).json({ message: 'Requête invalide', errors });
    const updated = await db.update(id, { name: req.body.name.trim(), price: req.body.price });
    return updated ? res.json(updated) : notFound(res, id);
  } catch (err) {
    return next(err);
  }
});

/**
 * @openapi
 * /api/products/{id}/price:
 *   patch:
 *     tags: [Products]
 *     summary: Mettre à jour le prix
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema: {type: integer}
 *     responses:
 *       '200':
 *         description: Prix mis à jour
 */
router.patch('/:id/price', async (req, res, next) => {
  try {
    const id = parseId(req, res);
    if (id === null) return;
    const errors = validateProduct(req.body, { partial: true });
    if (req.body && req.body.price === undefined) errors.price = 'price est obligatoire (nombre)';
    if (Object.keys(errors).length) return res.status(400).json({ message: 'Requête invalide', errors });
    const updated = await db.update(id, { price: req.body.price });
    return updated ? res.json(updated) : notFound(res, id);
  } catch (err) {
    return next(err);
  }
});

/**
 * @openapi
 * /api/products/{id}:
 *   delete:
 *     tags: [Products]
 *     summary: Supprimer un produit
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema: {type: integer}
 *     responses:
 *       '204':
 *         description: Produit supprimé
 */
router.delete('/:id', async (req, res, next) => {
  try {
    const id = parseId(req, res);
    if (id === null) return;
    const removed = await db.remove(id);
    return removed ? res.status(204).end() : notFound(res, id);
  } catch (err) {
    return next(err);
  }
});

module.exports = router;
