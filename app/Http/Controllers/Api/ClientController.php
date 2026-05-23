<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        // For a preseller: list his clients
        $presellerId = $request->user()->id;
        
        $clients = Client::where('preseller_id', $presellerId)->get();

        return response()->json([
            'success' => true,
            'data' => $clients
        ]);
    }
}
