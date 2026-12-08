/**
 * Accès aux données des produits.
 *  - DB_DRIVER=mysql (défaut) : MySQL 8 via mysql2 (variables DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT).
 *  - DB_DRIVER=memory          : stockage en mémoire, utilisé par les tests Mocha (étape 15).
 * La table "products" (id, name, price) est partagée avec les API Spring et Laravel dans docker-compose.
 */
const SEED = [
  { name: 'Souris sans fil', price: 29.9 },
  { name: 'Écran 27 pouces', price: 249 },
  { name: 'Casque audio', price: 89.5 },
];

// ---------- Implémentation en mémoire ----------
function createMemoryStore() {
  let rows = [];
  let nextId = 1;
  const add = (p) => {
    const row = { id: nextId++, name: p.name, price: Number(p.price) };
    rows.push(row);
    return row;
  };
  return {
    async init() {
      rows = [];
      nextId = 1;
      SEED.forEach(add);
    },
    async findAll() {
      return rows.map((r) => ({ ...r }));
    },
    async findById(id) {
      const row = rows.find((r) => r.id === id);
      return row ? { ...row } : null;
    },
    async create(p) {
      return { ...add(p) };
    },
    async update(id, fields) {
      const row = rows.find((r) => r.id === id);
      if (!row) return null;
      Object.assign(row, fields);
      return { ...row };
    },
    async remove(id) {
      const before = rows.length;
      rows = rows.filter((r) => r.id !== id);
      return rows.length < before;
    },
    async close() {},
  };
}

// ---------- Implémentation MySQL ----------
function createMysqlStore() {
  const mysql = require('mysql2/promise');
  let pool;
  const toProduct = (r) => ({ id: Number(r.id), name: r.name, price: Number(r.price) });

  return {
    async init() {
      pool = mysql.createPool({
        host: process.env.DB_HOST || 'localhost',
        port: Number(process.env.DB_PORT || 3306),
        user: process.env.DB_USER || 'root',
        password: process.env.DB_PASSWORD || '',
        database: process.env.DB_NAME || 'products',
        waitForConnections: true,
        connectionLimit: 10,
      });
      await pool.query(`CREATE TABLE IF NOT EXISTS products (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        price DOUBLE NOT NULL
      )`);
      const [[{ total }]] = await pool.query('SELECT COUNT(*) AS total FROM products');
      if (Number(total) === 0) {
        for (const p of SEED) {
          await pool.query('INSERT INTO products (name, price) VALUES (?, ?)', [p.name, p.price]);
        }
      }
    },
    async findAll() {
      const [rows] = await pool.query('SELECT id, name, price FROM products ORDER BY id');
      return rows.map(toProduct);
    },
    async findById(id) {
      const [rows] = await pool.query('SELECT id, name, price FROM products WHERE id = ?', [id]);
      return rows.length ? toProduct(rows[0]) : null;
    },
    async create(p) {
      const [result] = await pool.query('INSERT INTO products (name, price) VALUES (?, ?)', [p.name, p.price]);
      return { id: Number(result.insertId), name: p.name, price: Number(p.price) };
    },
    async update(id, fields) {
      const current = await this.findById(id);
      if (!current) return null;
      const next = { ...current, ...fields };
      await pool.query('UPDATE products SET name = ?, price = ? WHERE id = ?', [next.name, next.price, id]);
      return next;
    },
    async remove(id) {
      const [result] = await pool.query('DELETE FROM products WHERE id = ?', [id]);
      return result.affectedRows > 0;
    },
    async close() {
      if (pool) await pool.end();
    },
  };
}

const driver = (process.env.DB_DRIVER || 'mysql').toLowerCase();
module.exports = driver === 'memory' ? createMemoryStore() : createMysqlStore();
