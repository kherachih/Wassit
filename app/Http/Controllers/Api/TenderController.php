<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Models\Tender;

class TenderController extends Controller
{
    public function index()
    {
        // $tenders = Tender::where('status', 'Ouvert')->get();
        return response()->json([
            'success' => true,
            'data' => [] // Mock
        ]);
    }

    public function respond(Request $request, $id)
    {
        $request->validate([
            'price_offer' => 'required|numeric'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Réponse à l\'appel d\'offre soumise.'
        ]);
    }
}
