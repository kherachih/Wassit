<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class DeliveryController extends Controller
{
    public function activeMissions(Request $request)
    {
        // Missions for the logged-in driver
        $driverId = $request->user()->id;
        
        $missions = Order::with('client')
            ->where('driver_id', $driverId)
            ->whereIn('status', ['Confirmées', 'En livraison'])
            ->orderBy('scheduled_date', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $missions
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:En livraison,Livrées,Annulées',
            'notes' => 'nullable|string'
        ]);

        $order = Order::find($id);
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Mission introuvable'], 404);
        }

        $order->status = $request->status;
        if ($request->has('notes')) {
            $order->notes = $request->notes;
        }
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Statut mis à jour.'
        ]);
    }

    public function updateLocation(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        // Insert into driver_locations or update User GPS fields
        // Broadcast location to Reverb so supervisor map updates

        return response()->json([
            'success' => true,
            'message' => 'Localisation GPS synchronisée.'
        ]);
    }
}
