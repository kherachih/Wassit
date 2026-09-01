<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier'])->where('is_active', true);

        // Filter by supplier_id if provided
        if ($request->has('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Limit results if popular is true
        if ($request->boolean('popular')) {
            $query->limit(6); // return top 6 products as popular
        }

        $products = $query->get();

        $formattedProducts = $products->map(function ($product) {
            return [
                'id' => (string)$product->id,
                'name' => $product->name,
                'description' => $product->description ?? "Pas de description disponible.",
                'price' => (float)$product->price,
                'image_url' => $product->image_path ? asset($product->image_path) : 'https://images.unsplash.com/photo-1542838132-92c53300491e?w=400&q=80',
                'category' => $product->category?->name ?? 'Divers',
                'min_qty' => (int)($product->min_quantity ?? 1),
                'unit' => $product->unit ?? 'Unités',
                'supplier_id' => (string)($product->supplier_id ?? ''),
                'supplier_name' => $product->supplier?->name ?? 'Distributeur Wissla',
                'stock_qty' => (int)($product->stock ?? 0),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $formattedProducts
        ]);
    }

    public function show($id)
    {
        $product = Product::with(['category', 'supplier'])->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produit introuvable.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => (string)$product->id,
                'name' => $product->name,
                'description' => $product->description ?? "Pas de description disponible.",
                'price' => (float)$product->price,
                'image_url' => $product->image_path ? asset($product->image_path) : 'https://images.unsplash.com/photo-1542838132-92c53300491e?w=400&q=80',
                'category' => $product->category?->name ?? 'Divers',
                'min_qty' => (int)($product->min_quantity ?? 1),
                'unit' => $product->unit ?? 'Unités',
                'supplier_id' => (string)($product->supplier_id ?? ''),
                'supplier_name' => $product->supplier?->name ?? 'Distributeur Wissla',
                'stock_qty' => (int)($product->stock ?? 0),
            ]
        ]);
    }
}
