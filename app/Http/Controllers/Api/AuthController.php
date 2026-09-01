<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Client;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'password' => 'required',
            'device_name' => 'required',
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiants incorrects.'
            ], 401);
        }

        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Compte inactif ou en cours de validation. Veuillez contacter l\'administration.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie.',
            'data' => [
                'token' => $user->createToken($request->device_name)->plainTextToken,
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
                'role' => $user->role,
                'wilaya' => $user->wilaya ?? '',
                'rc_number' => $user->client?->rc_number ?? '',
                'avatar_url' => $user->avatar,
                'unpaid_balance' => (float)($user->client?->overdue_balance ?? 0.0),
            ]
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'trade_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|string|in:retailer,distributor',
            'wilaya' => 'required|string',
            'commune' => 'required|string',
            'activities' => 'nullable|array',
            'rc_number' => 'required|string',
            'second_rc_number' => 'nullable|string',
            'rc_photo' => 'nullable|string', // Base64 or file path
            'second_rc_photo' => 'nullable|string',
            'target_wilayas' => 'nullable|array',
        ]);

        DB::beginTransaction();
        try {
            // Handle RC photo uploads/base64
            $rcPhotoPath = null;
            $secondRcPhotoPath = null;
            if ($request->filled('rc_photo')) {
                $rcPhotoPath = 'rc_docs/' . uniqid('rc_') . '.jpg';
            }
            if ($request->filled('second_rc_photo')) {
                $secondRcPhotoPath = 'rc_docs/' . uniqid('rc2_') . '.jpg';
            }

            // 1. Create client business profile
            $client = Client::create([
                'name' => $request->trade_name,
                'phone' => $request->phone,
                'address' => $request->wilaya . ', ' . $request->commune,
                'wilaya' => $request->wilaya,
                'commune' => $request->commune,
                'overdue_balance' => 0.00,
                'rc_number' => $request->rc_number,
                'second_rc_number' => $request->second_rc_number,
                'rc_photo_path' => $rcPhotoPath,
                'second_rc_photo_path' => $secondRcPhotoPath,
                'client_type' => strtoupper($request->role),
                'target_wilayas' => $request->target_wilayas ?? [$request->wilaya],
                'activities' => $request->activities ?? [],
                'tier' => 'Bronze',
            ]);

            // Auto-generate email
            $email = $request->phone . '@wissla.dz';

            // 2. Create the user credentials
            $user = User::create([
                'name' => $request->name,
                'email' => $email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'wilaya' => $request->wilaya,
                'is_active' => true,
                'client_id' => $client->id,
            ]);

            // 3. Assign Spatie role (RETAILER or DISTRIBUTOR)
            $user->assignRole(strtoupper($request->role));

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Votre demande d\'inscription a été soumise avec succès.',
                'data' => [
                    'token' => $user->createToken('MobileApp')->plainTextToken,
                    'user' => $user,
                    'client' => $client,
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'inscription: ' . $e->getMessage()
            ], 500);
        }
    }

    public function profile(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => $request->user()
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie.'
        ]);
    }
}
