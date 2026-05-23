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

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    
    // Auth
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Suppliers (for Retailers)
    Route::get('/suppliers', [SupplierController::class, 'index']);
    Route::get('/suppliers/{id}/catalogue', [SupplierController::class, 'catalogue']);

    // Orders (for Retailers & Drivers)
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);

    // Deliveries (for Drivers)
    Route::get('/deliveries/missions', [DeliveryController::class, 'activeMissions']);
    Route::post('/deliveries/{id}/status', [DeliveryController::class, 'updateStatus']);
    Route::post('/deliveries/location', [DeliveryController::class, 'updateLocation']);

    // Clients
    Route::get('/clients', [ClientController::class, 'index']);

    // Stats
    Route::get('/stats', [StatController::class, 'index']);

    // Tenders
    Route::get('/tenders', [TenderController::class, 'index']);
    Route::post('/tenders/{id}/respond', [TenderController::class, 'respond']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
});
