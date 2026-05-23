<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class StatController extends Controller
{
    public function index(Request $request)
    {
        // Example stats for Retailer or Preseller
        $user = $request->user();
        
        if ($user->role === 'retailer') {
            $totalOrders = Order::where('client_id', $user->client->id ?? 0)->count();
            return response()->json([
                'success' => true,
                'data' => [
                    'total_orders' => $totalOrders,
                    'total_spent' => 0 // Mock
                ]
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Non autorisé'], 403);
    }
}
