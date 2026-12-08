<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Étape 15 : tests PHPUnit de l'API produit. Exécution : php artisan test
 */
class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    // Test fourni par le lab (étape 15)
    public function test_can_list_products()
    {
        $response = $this->getJson('/api/products');
        $response->assertStatus(200)->assertJsonStructure(['*' => ['id','name','price']]);
    }

    public function test_can_create_product(): void
    {
        $this->postJson('/api/products', ['name' => 'Clavier mécanique', 'price' => 79.99])
            ->assertStatus(201)
            ->assertJsonPath('name', 'Clavier mécanique')
            ->assertJsonStructure(['id', 'name', 'price']);
    }

    public function test_invalid_product_returns_400(): void
    {
        $this->postJson('/api/products', ['name' => ''])
            ->assertStatus(400)
            ->assertJsonStructure(['message', 'errors' => ['name', 'price']]);
    }

    public function test_unknown_product_returns_404(): void
    {
        $this->getJson('/api/products/9999')->assertStatus(404);
    }

    // Exercice 1 (étape 21)
    public function test_can_update_price(): void
    {
        $product = Product::first();

        $this->patchJson("/api/products/{$product->id}/price", ['price' => 19.99])
            ->assertOk()
            ->assertJsonPath('price', 19.99)
            ->assertJsonPath('name', $product->name);
    }

    public function test_can_delete_product(): void
    {
        $product = Product::first();

        $this->deleteJson("/api/products/{$product->id}")->assertNoContent();
        $this->getJson("/api/products/{$product->id}")->assertStatus(404);
    }

    // Exercice 2 (étape 21)
    public function test_api_key_is_required_when_configured(): void
    {
        config(['app.api_key' => 'secret-test']);

        $this->getJson('/api/products')->assertStatus(401);
        $this->getJson('/api/products', ['Authorization' => 'Bearer secret-test'])->assertOk();
    }
}
