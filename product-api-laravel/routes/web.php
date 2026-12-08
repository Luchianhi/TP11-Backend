<?php

use Illuminate\Support\Facades\Route;

// Étape 11 : http://localhost:8000/docs -> Swagger UI (servie par L5-Swagger sur /api/documentation).
// Avec nginx (Docker), /docs arrive ici ; avec php artisan serve, c'est public/docs/index.php qui redirige.
Route::redirect('/docs', '/api/documentation');

// Page d'accueil : renvoie vers la documentation
Route::redirect('/', '/api/documentation');

// Point de contrôle pour Docker / monitoring
Route::get('/health', fn () => response()->json(['status' => 'UP']));
