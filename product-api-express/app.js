/**
 * Application Express (exportée sans écouter de port, pour Supertest - étape 15).
 * Le serveur est démarré par src/index.js.
 */
const express = require('express');
const swaggerUi = require('swagger-ui-express');
const yaml = require('js-yaml');
const fs = require('fs');
const path = require('path');
const apiKey = require('./middleware/apiKey');
const productRoutes = require('./routes/products');

const app = express();
app.use(express.json());

// Corps JSON mal formé -> 400 au lieu d'une page d'erreur HTML
app.use((err, req, res, next) => {
  if (err.type === 'entity.parse.failed') return res.status(400).json({ message: 'Corps JSON invalide' });
  return next(err);
});

// ---------- Documentation OpenAPI ----------
if (process.env.SWAGGER_SOURCE === 'jsdoc') {
  // Étapes 7-8 : spec construit par swagger-jsdoc
  require('./swagger')(app);
} else {
  // Étape 9 : middleware d'exposition du fichier YAML
  const spec = yaml.load(fs.readFileSync(path.join(__dirname, 'docs/express-openapi.yaml'), 'utf8'));
  app.use('/api-docs', swaggerUi.serve, swaggerUi.setup(spec));
  // Spec brut, pratique pour l'import Postman (étape 12)
  app.get('/api-docs.json', (req, res) => res.json(spec));
}

// Point de contrôle utilisé par le HEALTHCHECK Docker (étape 17)
app.get('/health', (req, res) => res.json({ status: 'UP' }));

// ---------- API ----------
app.use('/api', apiKey); // exercice 2 (actif seulement si API_KEY est définie)
app.use('/api/products', productRoutes);

app.use((req, res) => res.status(404).json({ message: 'Route introuvable' }));

// eslint-disable-next-line no-unused-vars
app.use((err, req, res, next) => {
  console.error(err);
  res.status(500).json({ message: 'Erreur interne du serveur' });
});

module.exports = app;
