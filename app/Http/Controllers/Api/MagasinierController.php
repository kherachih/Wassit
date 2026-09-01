<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\MagasinierLog;

class MagasinierController extends Controller
{
    public function logLoading(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'loaded_qty' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $magasinier = $request->user();
        $order = Order::with('items')->findOrFail($request->order_id);
        $orderedQty = $order->items->sum('quantity');
        $loadedQty = (int)$request->loaded_qty;
        $isDiscrepancy = $loadedQty < $orderedQty;

        $log = MagasinierLog::create([
            'order_id' => $order->id,
            'magasinier_id' => $magasinier->id,
            'driver_id' => $order->driver_id,
            'ordered_qty' => $orderedQty,
            'loaded_qty' => $loadedQty,
            'discrepancy_alert' => $isDiscrepancy,
            'notes' => $request->notes,
        ]);

        $order->update([
            'magasinier_id' => $magasinier->id,
            'loaded_quantity' => $loadedQty,
            'loading_status' => $isDiscrepancy ? 'ECART_DETECTÉ' : 'CHARGÉ',
        ]);

        return response()->json([
            'success' => true,
            'message' => $isDiscrepancy ? 'Alerte: Quantité chargée inférieure à la commande!' : 'Chargement validé avec succès.',
            'data' => $log
        ]);
    }
}
