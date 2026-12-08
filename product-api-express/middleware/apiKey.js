/**
 * Étape 21 - exercice 2 : middleware simple de clé d'API.
 * Si la variable d'environnement API_KEY est définie, chaque requête /api/* doit porter
 * le header "Authorization: Bearer <API_KEY>". Sans API_KEY, l'API reste ouverte.
 */
module.exports = function apiKey(req, res, next) {
  const expected = (process.env.API_KEY || '').trim();
  if (!expected) return next();
  if (req.get('Authorization') === `Bearer ${expected}`) return next();
  return res.status(401).json({ message: "Clé d'API manquante ou invalide" });
};
