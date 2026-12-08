<?php

use App\Http\Middleware\ApiKey;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/*
| Configuration de l'application (structure Laravel 11/12) :
| routes, middleware et gestion des exceptions sont déclarés ici
| (plus de app/Http/Kernel.php ni de app/Exceptions/Handler.php).
*/

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',   // préfixe /api
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Étape 21, exercice 2 : clé d'API sur le groupe "api" (active seulement si API_KEY est définie)
        $middleware->api(prepend: [ApiKey::class]);
        $middleware->alias(['api.key' => ApiKey::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Produit introuvable (route model binding) -> 404 JSON documenté dans OpenAPI
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                $previous = $e->getPrevious();
                $message = $previous instanceof ModelNotFoundException
                    ? 'Produit '.implode(',', $previous->getIds()).' introuvable'
                    : 'Route introuvable';

                return response()->json(['message' => $message], 404);
            }
        });
    })->create();
