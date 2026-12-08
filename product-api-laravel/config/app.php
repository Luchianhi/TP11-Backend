<?php

/*
| Configuration de l'application (Laravel 12).
| Les fichiers de configuration absents de config/ (database, cache, session, cors...)
| reprennent automatiquement les valeurs par défaut du framework, pilotées par le fichier .env.
*/

return [

    'name' => env('APP_NAME', 'Laravel'),

    'env' => env('APP_ENV', 'production'),

    'debug' => (bool) env('APP_DEBUG', false),

    'url' => env('APP_URL', 'http://localhost'),

    'timezone' => 'UTC',

    'locale' => env('APP_LOCALE', 'fr'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'fr_FR'),

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

    /*
    | LAB 11 - étape 21, exercice 2 : clé d'API exigée par App\Http\Middleware\ApiKey
    | (header "Authorization: Bearer <API_KEY>"). Vide = API ouverte.
    */
    'api_key' => env('API_KEY', ''),

];
