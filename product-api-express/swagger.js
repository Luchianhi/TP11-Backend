// Étapes 7 et 8 : documentation générée par swagger-jsdoc à partir des commentaires @openapi des routes
// et du fichier docs/express-openapi.yaml.
// À l'étape 9, app.js expose directement le fichier YAML (js-yaml) : ce module reste disponible
// pour comparer les deux approches -> SWAGGER_SOURCE=jsdoc npm start
const swaggerJSDoc = require('swagger-jsdoc');
const swaggerUi = require('swagger-ui-express');
const options = {
  definition: {openapi: '3.0.0', info: {title: 'Product API – Express', version: '1.0'}},
  // Étape 8 : le tableau apis inclut aussi ./docs/express-openapi.yaml
  apis: ['./routes/*.js', './docs/express-openapi.yaml']
};
const swaggerSpec = swaggerJSDoc(options);
// swagger-jsdoc range les clés racine du YAML (openapi, info, servers, security) parmi les "paths" :
// on ne garde que les vrais chemins (commençant par "/"). C'est la limite que l'étape 9 supprime.
for (const key of Object.keys(swaggerSpec.paths || {})) {
  if (!key.startsWith('/')) delete swaggerSpec.paths[key];
}
module.exports = (app) => {
  app.use('/api-docs', swaggerUi.serve, swaggerUi.setup(swaggerSpec));
};
module.exports.swaggerSpec = swaggerSpec;
