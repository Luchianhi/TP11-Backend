<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modèle Product. Table "products" (id, name, price) partagée avec les API Spring et Express
 * dans docker-compose : pas de colonnes created_at / updated_at.
 *
 * @OA\Schema(
 *     schema="Product",
 *     type="object",
 *     description="Produit enregistré en base",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Clavier mécanique"),
 *     @OA\Property(property="price", type="number", format="double", example=79.99)
 * )
 *
 * @OA\Schema(
 *     schema="ProductInput",
 *     type="object",
 *     required={"name","price"},
 *     @OA\Property(property="name", type="string", example="Clavier mécanique"),
 *     @OA\Property(property="price", type="number", format="double", example=79.99)
 * )
 *
 * @OA\Schema(
 *     schema="PriceUpdate",
 *     type="object",
 *     required={"price"},
 *     @OA\Property(property="price", type="number", format="double", example=69.99)
 * )
 *
 * @OA\Schema(
 *     schema="Error",
 *     type="object",
 *     @OA\Property(property="message", type="string", example="Requête invalide"),
 *     @OA\Property(property="errors", type="object", additionalProperties={"type":"string"})
 * )
 */
class Product extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['name', 'price'];

    protected $casts = [
        'id' => 'integer',
        'price' => 'float',
    ];
}
