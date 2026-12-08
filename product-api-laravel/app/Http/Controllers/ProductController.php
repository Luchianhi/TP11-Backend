<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Contrôleur REST des produits. Étape 10 : chaque méthode porte une annotation OpenAPI (Get, Post, Put, Patch, Delete) lue par L5-Swagger.
 * Attention : ne jamais écrire le préfixe des annotations dans un commentaire libre, swagger-php le prendrait pour une vraie annotation.
 * Les réponses sont des tableaux / objets JSON simples (pas d'enveloppe "data"),
 * comme les API Spring et Express, pour que les tests Postman soient identiques.
 */
class ProductController extends Controller
{
    /**
     * @OA\Get(
     *   path="/api/products",
     *   tags={"Products"},
     *   summary="Liste des produits",
     *   security={{"bearerAuth":{}}},
     *   @OA\Response(response=200, description="Succès", @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Product")))
     * )
     */
    public function index(): JsonResponse
    {
        return response()->json(Product::orderBy('id')->get());
    }

    /**
     * @OA\Get(
     *   path="/api/products/{id}",
     *   tags={"Products"},
     *   summary="Récupérer un produit",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="id", in="path", required=true, description="Identifiant du produit", @OA\Schema(type="integer", example=1)),
     *   @OA\Response(response=200, description="Produit trouvé", @OA\JsonContent(ref="#/components/schemas/Product")),
     *   @OA\Response(response=404, description="Produit introuvable", @OA\JsonContent(ref="#/components/schemas/Error"))
     * )
     */
    public function show(Product $product): JsonResponse
    {
        return response()->json($product);
    }

    /**
     * @OA\Post(
     *   path="/api/products",
     *   tags={"Products"},
     *   summary="Créer un produit",
     *   description="Enregistre un nouveau produit dans la base.",
     *   security={{"bearerAuth":{}}},
     *   @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/ProductInput")),
     *   @OA\Response(response=201, description="Produit créé", @OA\JsonContent(ref="#/components/schemas/Product")),
     *   @OA\Response(response=400, description="Requête invalide", @OA\JsonContent(ref="#/components/schemas/Error"))
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), $this->rules());
        if ($validator->fails()) {
            return $this->badRequest($validator->errors()->toArray());
        }

        $product = Product::create($validator->validated());

        return response()->json($product->fresh(), 201);
    }

    /**
     * @OA\Put(
     *   path="/api/products/{id}",
     *   tags={"Products"},
     *   summary="Modifier un produit",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/ProductInput")),
     *   @OA\Response(response=200, description="Produit modifié", @OA\JsonContent(ref="#/components/schemas/Product")),
     *   @OA\Response(response=400, description="Requête invalide", @OA\JsonContent(ref="#/components/schemas/Error")),
     *   @OA\Response(response=404, description="Produit introuvable", @OA\JsonContent(ref="#/components/schemas/Error"))
     * )
     */
    public function update(Request $request, Product $product): JsonResponse
    {
        $validator = Validator::make($request->all(), $this->rules());
        if ($validator->fails()) {
            return $this->badRequest($validator->errors()->toArray());
        }

        $product->update($validator->validated());

        return response()->json($product->fresh());
    }

    /**
     * Exercice 1 (étape 21) : mise à jour du prix seul.
     *
     * @OA\Patch(
     *   path="/api/products/{id}/price",
     *   tags={"Products"},
     *   summary="Mettre à jour le prix",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/PriceUpdate")),
     *   @OA\Response(response=200, description="Prix mis à jour", @OA\JsonContent(ref="#/components/schemas/Product")),
     *   @OA\Response(response=400, description="Requête invalide", @OA\JsonContent(ref="#/components/schemas/Error")),
     *   @OA\Response(response=404, description="Produit introuvable", @OA\JsonContent(ref="#/components/schemas/Error"))
     * )
     */
    public function updatePrice(Request $request, Product $product): JsonResponse
    {
        $validator = Validator::make($request->all(), ['price' => $this->rules()['price']]);
        if ($validator->fails()) {
            return $this->badRequest($validator->errors()->toArray());
        }

        $product->update(['price' => $validator->validated()['price']]);

        return response()->json($product->fresh());
    }

    /**
     * @OA\Delete(
     *   path="/api/products/{id}",
     *   tags={"Products"},
     *   summary="Supprimer un produit",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=204, description="Produit supprimé"),
     *   @OA\Response(response=404, description="Produit introuvable", @OA\JsonContent(ref="#/components/schemas/Error"))
     * )
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json(null, 204);
    }

    /** Règles de validation communes à la création et à la modification. */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'gt:0'],
        ];
    }

    /** Erreur 400 au même format que les API Spring et Express. */
    private function badRequest(array $errors): JsonResponse
    {
        $flat = array_map(fn (array $messages) => $messages[0], $errors);

        return response()->json(['message' => 'Requête invalide', 'errors' => $flat], 400);
    }
}
