<?php
// app/Http/Controllers/Api/ProductController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductClick;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    // GET /api/products
    public function index(Request $request): JsonResponse
    {
        $query = Product::query();

        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        match($request->get('sort', 'newest')) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'popular'    => $query->withCount('clicks')->orderBy('clicks_count', 'desc'),
            default      => $query->orderBy('created_at', 'desc'),
        };

        $products = $query->get()->map(fn($p) => $this->formatProduct($p));

        return response()->json([
            'success' => true,
            'data'    => $products,
            'count'   => $products->count(),
        ]);
    }

    // GET /api/products/{id}
    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $this->formatProduct($product),
        ]);
    }

    // POST /api/products
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'required|string',
            'price'          => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'category'       => 'required|in:homme,femme,mixte',
            'stock_status'   => 'required|in:available,limited,out',
            'is_featured'    => 'boolean',
            'is_promo'       => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,webp|max:5120',
            'image_url'      => 'nullable|url',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_url'] = $this->uploadImage($request->file('image'));
        }

        unset($validated['image']);
        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'data'    => $this->formatProduct($product),
            'message' => 'Produit créé avec succès',
        ], 201);
    }

    // POST /api/products/{id} avec _method=PUT
    public function update(Request $request, Product $product): JsonResponse
    {
        // Log de debug — à supprimer après résolution
        Log::info('Update produit #' . $product->id, [
            'has_file'  => $request->hasFile('image'),
            'all_files' => array_keys($request->allFiles()),
            'data'      => $request->except(['image']),
        ]);

        $validated = $request->validate([
            'name'           => 'sometimes|string|max:255',
            'description'    => 'sometimes|string',
            'price'          => 'sometimes|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'category'       => 'sometimes|in:homme,femme,mixte',
            'stock_status'   => 'sometimes|in:available,limited,out',
            'is_featured'    => 'boolean',
            'is_promo'       => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,webp|max:5120',
            'image_url'      => 'nullable|url',
        ]);

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image locale si elle existe
            $this->deleteOldImage($product->image_url);
            // Uploader la nouvelle
            $validated['image_url'] = $this->uploadImage($request->file('image'));

            Log::info('Image uploadée:', ['url' => $validated['image_url']]);
        }

        unset($validated['image']);
        $product->update($validated);
        $product->refresh(); // Recharger depuis la base

        return response()->json([
            'success' => true,
            'data'    => $this->formatProduct($product),
            'message' => 'Produit modifié avec succès',
        ]);
    }

    // DELETE /api/products/{id}
    public function destroy(Product $product): JsonResponse
    {
        $this->deleteOldImage($product->image_url);
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produit supprimé',
        ]);
    }

    // POST /api/products/{id}/click
    public function trackClick(Product $product): JsonResponse
    {
        ProductClick::create(['product_id' => $product->id]);

        return response()->json(['success' => true]);
    }

    // ─── MÉTHODES PRIVÉES ────────────────────────

    private function uploadImage($file): string
    {
        $path = $file->store('products', 'public');

        return url('storage/' . $path);
    }

    private function deleteOldImage(?string $imageUrl): void
    {
        if (!$imageUrl) return;

        // Ne supprimer que les images stockées localement
        if (str_contains($imageUrl, '/storage/products/')) {
            $path = 'products/' . basename($imageUrl);
            Storage::disk('public')->delete($path);
        }
    }

    private function formatProduct(Product $product): array
    {
        return [
            'id'               => $product->id,
            'name'             => $product->name,
            'description'      => $product->description,
            'price'            => $product->price,
            'original_price'   => $product->original_price,
            'image_url'        => $product->image_url,
            'category'         => $product->category,
            'stock_status'     => $product->stock_status,
            'is_featured'      => (bool) $product->is_featured,
            'is_promo'         => (bool) $product->is_promo,
            'discount_percent' => $product->discount_percent_attribute ?? null,
            'created_at'       => $product->created_at,
        ];
    }
}