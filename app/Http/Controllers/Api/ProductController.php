<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    // GET /api/products
    // Lister, filtrer, trier et paginer les produits
    public function index(Request $request): JsonResponse
    {
        // Validation des paramètres de requête
        $validated = $request->validate([
            'name'      => 'sometimes|string|max:255',
            'price_min' => 'sometimes|numeric|min:0',
            'price_max' => isset($request->price_min)
                ? 'sometimes|numeric|min:0|gte:price_min'
                : 'sometimes|numeric|min:0',
            'sort'      => 'sometimes|string',
            'direction' => 'sometimes|in:asc,desc',
            'page'      => 'sometimes|integer|min:1',
        ]);

        $query = Product::query();

        // Filtrage par nom (recherche partielle)
        if (isset($validated['name'])) {
            $query->where(
                'name',
                'like',
                '%' . $validated['name'] . '%'
            );
        }

        // Filtrage par prix minimum
        if (isset($validated['price_min'])) {
            $query->where('price', '>=', $validated['price_min']);
        }

        // Filtrage par prix maximum
        if (isset($validated['price_max'])) {
            $query->where('price', '<=', $validated['price_max']);
        }

        // Tri multi-colonnes avec liste blanche
        $allowedSorts = ['id', 'name', 'price', 'quantity', 'created_at'];
        $sort         = $validated['sort'] ?? 'id';
        $direction    = $validated['direction'] ?? 'asc';
        $sortFields   = array_map('trim', explode(',', $sort));
        $appliedSorts = [];

        foreach ($sortFields as $field) {
            if (
                in_array($field, $allowedSorts, true) &&
                !in_array($field, $appliedSorts, true)
            ) {
                $query->orderBy($field, $direction);
                $appliedSorts[] = $field;
            }
        }

        // Tri secondaire par id pour des résultats stables
        if (!in_array('id', $appliedSorts, true)) {
            $query->orderBy('id', 'asc');
        }

        // Pagination (conserve les paramètres dans les liens)
        $products = $query->paginate(10)->withQueryString();

        return ProductResource::collection($products)->response();
    }

    // POST /api/products
    // Créer un nouveau produit
    public function store(ProductStoreRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201);
    }

    // GET /api/products/{product}
    // Consulter un produit
    public function show(Product $product): JsonResponse
    {
        return (new ProductResource($product))->response();
    }

    // PUT/PATCH /api/products/{product}
    // Modifier un produit
    public function update(
        ProductUpdateRequest $request,
        Product $product
    ): JsonResponse {
        $product->update($request->validated());

        return (new ProductResource($product->fresh()))->response();
    }

    // DELETE /api/products/{product}
    // Supprimer un produit
    public function destroy(Product $product): Response
    {
        $product->delete();

        return response()->noContent();
    }
}
