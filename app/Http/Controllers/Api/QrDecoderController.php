<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\QrDecoderService;

class QrDecoderController extends Controller
{
    public function decode(Request $request)
    {
        $request->validate([
            'qr_payload' => 'required|string',
        ]);

        $data = QrDecoderService::decode($request->qr_payload);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
