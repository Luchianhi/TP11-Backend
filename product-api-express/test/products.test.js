// Étape 15 : tests unitaires Mocha + Supertest. Exécution : npm test
const assert = require('assert');
const request = require('supertest');
const app = require('../app');
const db = require('../db');

beforeEach(() => db.init());

// Test fourni par le lab (étape 15)
describe('GET /api/products', () => {
  it('responds with json', async () => {
    await request(app).get('/api/products').expect('Content-Type', /json/).expect(200);
  });

  it('returns a non-empty array', async () => {
    const res = await request(app).get('/api/products').expect(200);
    assert.ok(Array.isArray(res.body));
    assert.ok(res.body.length > 0);
    assert.ok(res.body[0].id);
  });
});

describe('POST /api/products', () => {
  it('creates a product (201)', async () => {
    const res = await request(app)
      .post('/api/products')
      .send({ name: 'Clavier mécanique', price: 79.99 })
      .expect(201);
    assert.ok(res.body.id);
    assert.strictEqual(res.body.name, 'Clavier mécanique');
  });

  it('rejects an invalid body (400)', async () => {
    const res = await request(app).post('/api/products').send({ name: '' }).expect(400);
    assert.ok(res.body.errors.name);
    assert.ok(res.body.errors.price);
  });
});

describe('GET /api/products/:id', () => {
  it('returns 404 for an unknown product', async () => {
    await request(app).get('/api/products/9999').expect(404);
  });
});

describe('PATCH /api/products/:id/price (exercice 1)', () => {
  it('updates only the price', async () => {
    const res = await request(app).patch('/api/products/1/price').send({ price: 19.99 }).expect(200);
    assert.strictEqual(res.body.price, 19.99);
    assert.strictEqual(res.body.name, 'Souris sans fil');
  });
});

describe('DELETE /api/products/:id', () => {
  it('deletes then returns 404', async () => {
    await request(app).delete('/api/products/2').expect(204);
    await request(app).get('/api/products/2').expect(404);
  });
});

describe('API_KEY (exercice 2)', () => {
  afterEach(() => delete process.env.API_KEY);

  it('returns 401 without the Bearer header when API_KEY is set', async () => {
    process.env.API_KEY = 'secret-test';
    await request(app).get('/api/products').expect(401);
  });

  it('accepts the right Bearer token', async () => {
    process.env.API_KEY = 'secret-test';
    await request(app).get('/api/products').set('Authorization', 'Bearer secret-test').expect(200);
  });
});

describe('Swagger UI (étape 9)', () => {
  it('serves the documentation', async () => {
    await request(app).get('/api-docs/').expect(200);
  });
});
