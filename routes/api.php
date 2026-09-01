<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\StatController;
use App\Http\Controllers\Api\TenderController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ProductController;

use App\Http\Controllers\Api\QrDecoderController;
use App\Http\Controllers\Api\MagasinierController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Auth & Public Tools (guest)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/clients/register', [AuthController::class, 'register']);
Route::post('/qr/decode', [QrDecoderController::class, 'decode']);

Route::middleware('auth:sanctum')->group(function () {
    
    // Auth (authenticated)
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Suppliers (for Retailers)
    Route::get('/suppliers', [SupplierController::class, 'index']);
    Route::get('/suppliers/{id}', [SupplierController::class, 'show']);
    Route::get('/suppliers/{id}/catalogue', [SupplierController::class, 'catalogue']);

    // Products (for Retailers)
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show']);

    // Orders (for Retailers & Drivers)
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel']);

    // Deliveries (for Drivers)
    Route::get('/deliveries/missions', [DeliveryController::class, 'activeMissions']);
    Route::post('/deliveries/{id}/status', [DeliveryController::class, 'updateStatus']);
    Route::post('/deliveries/location', [DeliveryController::class, 'updateLocation']);

    // Magasinier Warehouse Loading
    Route::post('/magasinier/log-loading', [MagasinierController::class, 'logLoading']);

    // Clients
    Route::get('/clients', [ClientController::class, 'index']);
    Route::post('/clients/driver-store', [ClientController::class, 'storeByDriver']);

    // Stats
    Route::get('/stats', [StatController::class, 'index']);

    // Tenders
    Route::get('/tenders', [TenderController::class, 'index']);
    Route::post('/tenders/{id}/respond', [TenderController::class, 'respond']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
});
