<?php

namespace Tests\Unit;

use App\Models\Product;
use PHPUnit\Framework\TestCase;

class ProductModelTest extends TestCase
{
    public function test_price_is_cast_to_float(): void
    {
        $product = new Product(['name' => 'Test', 'price' => '12.50']);

        $this->assertSame(12.5, $product->price);
        $this->assertFalse($product->timestamps);
    }
}
