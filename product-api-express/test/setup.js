// Chargé par mocha (--require test/setup.js) : les tests utilisent le stockage en mémoire,
// aucun serveur MySQL n'est nécessaire.
process.env.DB_DRIVER = 'memory';
delete process.env.API_KEY;
