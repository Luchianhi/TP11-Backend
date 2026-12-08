/**
 * Démarrage du serveur Express (commande du Dockerfile, étape 17 : CMD ["node","src/index.js"]).
 * Local : npm start  ->  http://localhost:3000/api/products  |  http://localhost:3000/api-docs
 */
const path = require('path');

// Charge le fichier .env du projet s'il existe (Node >= 20.12) : DB_PASSWORD, PORT, API_KEY...
// Les variables déjà définies (terminal, docker-compose) restent prioritaires.
try {
  process.loadEnvFile(path.join(__dirname, '..', '.env'));
} catch (err) {
  if (err.code !== 'ENOENT') console.warn(`.env non chargé : ${err.message}`);
}

const app = require('../app');
const db = require('../db');

const PORT = Number(process.env.PORT || 3000);

async function start(retries = 10) {
  try {
    await db.init();
  } catch (err) {
    // Dans docker-compose, MySQL peut encore terminer son initialisation : on réessaie
    if (retries > 0) {
      console.warn(`Base indisponible (${err.code || err.message}), nouvel essai dans 3 s...`);
      setTimeout(() => start(retries - 1), 3000);
      return;
    }
    console.error('Impossible de se connecter à la base :', err.message);
    if (err.code === 'ER_ACCESS_DENIED_ERROR') {
      console.error('-> Vérifiez DB_USER / DB_PASSWORD dans le fichier .env (ou lancez avec DB_DRIVER=memory).');
    }
    process.exit(1);
  }
  const server = app.listen(PORT, () => {
    console.log(`Product API – Express : http://localhost:${PORT}/api/products`);
    console.log(`Swagger UI : http://localhost:${PORT}/api-docs`);
  });
  server.on('error', (err) => {
    if (err.code === 'EADDRINUSE') {
      console.error(`Le port ${PORT} est déjà utilisé. Choisissez-en un autre : PORT=3001 dans .env (ou $env:PORT="3001").`);
      process.exit(1);
    }
    throw err;
  });
}

start();
