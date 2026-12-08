<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * LAB 11 - étape 21, exercice 2 : middleware simple de clé d'API.
 * Si API_KEY est définie (.env ou variable d'environnement), chaque requête /api/* doit porter
 * "Authorization: Bearer <API_KEY>". Sans API_KEY, l'API reste ouverte (étapes 10 à 20).
 */
class ApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = trim((string) config('app.api_key', ''));

        if ($expected === '' || $request->header('Authorization') === 'Bearer '.$expected) {
            return $next($request);
        }

        return response()->json(['message' => "Clé d'API manquante ou invalide"], 401);
    }
}
