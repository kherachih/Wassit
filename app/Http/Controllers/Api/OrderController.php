<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        // If Retailer, see his orders. If Driver, see his assigned orders.
        $orders = Order::with('items.product', 'company')
            ->when($user->role === 'retailer', function($q) use ($user) {
                // $q->where('client_id', $user->client->id);
            })
            ->when($user->role === 'driver', function($q) use ($user) {
                $q->where('driver_id', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    public function show($id)
    {
        $order = Order::with('items.product', 'client', 'driver')->find($id);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Commande introuvable'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'required|integer',
            'items' => 'required|array',
            'items.*.product_id' => 'required|integer',
            'items.*.quantity' => 'required|numeric|min:1',
            'scheduled_date' => 'required|date',
        ]);

        // Logic to create order (transaction)
        // ...

        return response()->json([
            'success' => true,
            'message' => 'Commande passée avec succès.',
            'order_id' => 'ORD-' . rand(1000, 9999) // mock
        ], 201);
    }
}
