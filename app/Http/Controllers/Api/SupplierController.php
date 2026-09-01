<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;

class SupplierController extends Controller
{
    public function index()
    {
        // Query users with the Spatie role DISTRIBUTOR
        $suppliers = User::role('DISTRIBUTOR')->where('is_active', true)->get();

        $formatted = $suppliers->map(function ($supplier) {
            return [
                'id' => (string)$supplier->id,
                'name' => $supplier->name,
                'wilaya' => $supplier->wilaya ?? 'Alger',
                'rating' => 4.8,
                'logo_url' => 'https://ui-avatars.com/api/?name=' . urlencode($supplier->name) . '&background=2e86de&color=fff',
                'cover_url' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?w=800&q=80',
                'description' => "Distributeur officiel agréé. Livraison rapide dans toute la wilaya.",
                'phone' => $supplier->phone ?? '0550000000',
                'email' => $supplier->email,
                'min_order_amount' => 10000.0,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $formatted
        ]);
    }

    public function catalogue($id)
    {
        $supplier = User::role('DISTRIBUTOR')->find($id);
        if (!$supplier) {
            return response()->json(['success' => false, 'message' => 'Fournisseur introuvable'], 404);
        }

        $products = Product::where('supplier_id', $id)
            ->where('is_active', true)
            ->with('category')
            ->get();

        $formattedProducts = $products->map(function ($product) use ($supplier) {
            return [
                'id' => (string)$product->id,
                'name' => $product->name,
                'description' => $product->description ?? "Pas de description disponible.",
                'price' => (float)$product->price,
                'image_url' => $product->image_path ? asset($product->image_path) : 'https://images.unsplash.com/photo-1542838132-92c53300491e?w=400&q=80',
                'category' => $product->category?->name ?? 'Divers',
                'min_qty' => (int)($product->min_quantity ?? 1),
                'unit' => $product->unit ?? 'Unités',
                'supplier_id' => (string)$supplier->id,
                'supplier_name' => $supplier->name,
                'stock_qty' => (int)($product->stock ?? 0),
            ];
        });

        return response()->json([
            'success' => true,
            'supplier_name' => $supplier->name,
            'data' => $formattedProducts
        ]);
    }

    public function show($id)
    {
        // Handle both integer IDs and mock SUP00X IDs from the mobile app config
        if (is_string($id) && str_starts_with($id, 'SUP')) {
            $map = [
                'SUP001' => 'Brimco Boissons Spas',
                'SUP002' => 'Générale Laitière Soummam',
                'SUP003' => 'Cevital Agro',
            ];
            $name = $map[$id] ?? 'Brimco Boissons Spas';
            $supplier = User::role('DISTRIBUTOR')->where('name', $name)->first();
        } else {
            $supplier = User::role('DISTRIBUTOR')->find($id);
        }

        if (!$supplier) {
            return response()->json([
                'success' => false,
                'message' => 'Fournisseur introuvable'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => (string)$supplier->id,
                'name' => $supplier->name,
                'wilaya' => $supplier->wilaya ?? 'Alger',
                'rating' => 4.8,
                'logo_url' => 'https://ui-avatars.com/api/?name=' . urlencode($supplier->name) . '&background=2e86de&color=fff',
                'cover_url' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?w=800&q=80',
                'description' => "Distributeur officiel agréé. Livraison rapide dans toute la wilaya.",
                'phone' => $supplier->phone ?? '0550000000',
                'email' => $supplier->email,
                'min_order_amount' => 10000.0,
            ]
        ]);
    }
}
