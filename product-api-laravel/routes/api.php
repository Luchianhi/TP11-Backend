<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
| Routes de l'API produit (préfixe /api, groupe de middleware "api").
| Local : php artisan serve -> http://localhost:8000/api/products
*/

Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::put('/products/{product}', [ProductController::class, 'update']);
Route::patch('/products/{product}/price', [ProductController::class, 'updatePrice']); // exercice 1
Route::delete('/products/{product}', [ProductController::class, 'destroy']);
