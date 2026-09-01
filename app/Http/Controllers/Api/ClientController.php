<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    public function storeByDriver(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'wilaya' => 'required|string',
            'commune' => 'nullable|string',
            'rc_number' => 'nullable|string',
        ]);

        $driver = $request->user();

        $client = Client::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'wilaya' => $request->wilaya,
            'commune' => $request->commune ?? $driver->assigned_communes[0] ?? 'Centre',
            'rc_number' => $request->rc_number ?? 'NON_IMMATRICULÉ',
            'overdue_balance' => 0.00,
            'tier' => 'Bronze',
            'dedicated_driver_id' => $driver->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Client enregistré sur le terrain avec succès.',
            'data' => $client
        ], 201);
    }
}
