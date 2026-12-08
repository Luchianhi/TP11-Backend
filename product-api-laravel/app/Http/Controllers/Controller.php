<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * Informations générales du spec OpenAPI (étape 10).
 * Le titre et la version viennent de config/l5-swagger.php (constantes L5_SWAGGER_API_TITLE / L5_SWAGGER_API_VERSION).
 *
 * @OA\Info(
 *     title=L5_SWAGGER_API_TITLE,
 *     version=L5_SWAGGER_API_VERSION,
 *     description="Gestion des produits avec Laravel"
 * )
 *
 * @OA\Server(url=L5_SWAGGER_CONST_HOST, description="Serveur courant")
 *
 * @OA\Tag(name="Products", description="Gestion des produits")
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     description="Exercice 2 : Authorization: Bearer {{API_KEY}}. Actif seulement si API_KEY est définie."
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
