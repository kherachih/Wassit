<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Product;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Company::whereIn('type', ['factory', 'supplier'])->where('is_active', true)->get();

        return response()->json([
            'success' => true,
            'data' => $suppliers
        ]);
    }

    public function catalogue($id)
    {
        $supplier = Company::find($id);
        if (!$supplier) {
            return response()->json(['success' => false, 'message' => 'Fournisseur introuvable'], 404);
        }

        $products = Product::where('company_id', $id)
            ->where('is_active', true)
            ->with('category')
            ->get();

        return response()->json([
            'success' => true,
            'supplier_name' => $supplier->name,
            'data' => $products
        ]);
    }
}
