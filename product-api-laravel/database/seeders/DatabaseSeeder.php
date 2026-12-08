<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Trois produits de démonstration (mêmes données que les API Spring et Express),
     * insérés seulement si la table est vide.
     */
    public function run(): void
    {
        if (Product::query()->exists()) {
            return;
        }

        Product::insert([
            ['name' => 'Souris sans fil', 'price' => 29.90],
            ['name' => 'Écran 27 pouces', 'price' => 249.00],
            ['name' => 'Casque audio', 'price' => 89.50],
        ]);
    }
}
