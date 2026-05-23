<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AutoLoginMiddleware;
use Illuminate\Support\Facades\Auth;

// Redirect root to dashboard (will go through the auto-login middleware)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Main dashboard routes wrapped with AutoLoginMiddleware
Route::middleware([AutoLoginMiddleware::class])->group(function () {
    Route::get('/dashboard', \App\Livewire\AdminDashboard::class)->name('dashboard');
    Route::get('/catalogue', \App\Livewire\CatalogueManagement::class)->name('catalogue');
    Route::get('/orders', \App\Livewire\OrdersManagement::class)->name('orders');
    Route::get('/deliveries', \App\Livewire\DeliveriesTracking::class)->name('deliveries');
    Route::get('/payments', \App\Livewire\PaymentsManagement::class)->name('payments');
    Route::get('/tenders', \App\Livewire\TendersManagement::class)->name('tenders');
    Route::get('/users', \App\Livewire\UsersManagement::class)->name('users');
    Route::get('/supervisor', \App\Livewire\SupervisorDashboard::class)->name('supervisor');
    Route::get('/preseller', \App\Livewire\PresellerDashboard::class)->name('preseller');
});

// Logout route
Route::get('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');




