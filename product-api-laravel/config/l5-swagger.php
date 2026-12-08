<?php

/*
|--------------------------------------------------------------------------
| L5-Swagger (étapes 10 et 11)
|--------------------------------------------------------------------------
| Fichier publié par :
|   php artisan vendor:publish --provider "L5Swagger\L5SwaggerServiceProvider"
| puis adapté au LAB 11 :
|   - title et version de la documentation (constantes reprises dans @OA\Info) ;
|   - chemin des contrôleurs à analyser (app/) ;
|   - spec généré dans public/docs/swagger.json ;
|   - Swagger UI servie sur /api/documentation ; http://localhost:8000/docs y redirige.
| Génération : php artisan l5-swagger:generate
*/

return [
    'default' => 'default',

    'documentations' => [
        'default' => [
            'api' => [
                // Titre affiché par Swagger UI (onglet du navigateur)
                'title' => 'Product API – Laravel',
            ],

            'routes' => [
                // Swagger UI : http://localhost:8000/api/documentation
                // (/docs y redirige : voir routes/web.php et public/docs/index.php ;
                //  une route "docs" entrerait en conflit avec le dossier public/docs sous php artisan serve)
                'api' => 'api/documentation',
            ],

            'paths' => [
                'use_absolute_path' => env('L5_SWAGGER_USE_ABSOLUTE_PATH', true),
                'swagger_ui_assets_path' => env('L5_SWAGGER_UI_ASSETS_PATH', 'vendor/swagger-api/swagger-ui/dist/'),
                // Nom du fichier généré dans public/docs
                'docs_json' => 'swagger.json',
                'docs_yaml' => 'swagger.yaml',
                'format_to_use_for_docs' => env('L5_FORMAT_TO_USE_FOR_DOCS', 'json'),
                // Chemin des contrôleurs et modèles contenant les annotations @OA
                'annotations' => [
                    base_path('app'),
                ],
            ],
        ],
    ],

    'defaults' => [
        'routes' => [
            // Route qui sert le JSON à Swagger UI : http://localhost:8000/docs-json/swagger.json
            'docs' => 'docs-json',
            'oauth2_callback' => 'api/oauth2-callback',
            'middleware' => [
                'api' => [],
                'asset' => [],
                'docs' => [],
                'oauth2_callback' => [],
            ],
            'group_options' => [],
        ],

        'paths' => [
            // Étape 11 : swagger.json est écrit dans public/docs (donc aussi servi à /docs/swagger.json)
            'docs' => public_path('docs'),
            'views' => base_path('resources/views/vendor/l5-swagger'),
            'base' => env('L5_SWAGGER_BASE_PATH', null),
            'excludes' => [],
        ],

        'scanOptions' => [
            'default_processors_configuration' => [],
            'analyser' => null,
            'analysis' => null,
            'processors' => [],
            'pattern' => null,
            'exclude' => [],
            'open_api_spec_version' => env('L5_SWAGGER_OPEN_API_SPEC_VERSION', '3.0.0'),
        ],

        'securityDefinitions' => [
            'securitySchemes' => [],
            'security' => [],
        ],

        // true en local pour régénérer le spec à chaque ouverture de /docs
        'generate_always' => env('L5_SWAGGER_GENERATE_ALWAYS', false),
        // Copie YAML (public/docs/swagger.yaml), pratique pour l'import Postman (étape 12)
        'generate_yaml_copy' => env('L5_SWAGGER_GENERATE_YAML_COPY', true),

        'proxy' => false,
        'additional_config_url' => null,
        'operations_sort' => env('L5_SWAGGER_OPERATIONS_SORT', null),
        'validator_url' => null,

        'ui' => [
            'display' => [
                'dark_mode' => env('L5_SWAGGER_UI_DARK_MODE', false),
                'doc_expansion' => env('L5_SWAGGER_UI_DOC_EXPANSION', 'list'),
                'filter' => env('L5_SWAGGER_UI_FILTERS', true),
            ],
            'authorization' => [
                'persist_authorization' => env('L5_SWAGGER_UI_PERSIST_AUTHORIZATION', false),
                'oauth2' => [
                    'use_pkce_with_authorization_code_grant' => false,
                ],
            ],
        ],

        // Constantes utilisables dans les annotations (@OA\Info(title=L5_SWAGGER_API_TITLE, ...))
        'constants' => [
            'L5_SWAGGER_API_TITLE' => 'Product API – Laravel',
            'L5_SWAGGER_API_VERSION' => '1.0',
            'L5_SWAGGER_CONST_HOST' => env('L5_SWAGGER_CONST_HOST', 'http://localhost:8000'),
        ],
    ],
];
