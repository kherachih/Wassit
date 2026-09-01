<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Auth\Login;

// Redirect root to dashboard (based on role) or to login
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->hasRole('SUPERVISEUR')) {
            return redirect()->route('supervisor');
        } elseif ($user->hasRole('PREVENDEUR')) {
            return redirect()->route('preseller');
        } else {
            return redirect()->route('dashboard');
        }
    }
    return redirect()->route('login');
});

// Guest route for login
Route::get('/login', Login::class)->name('login')->middleware('guest');

// Main dashboard routes wrapped with standard auth middleware
Route::middleware(['auth'])->group(function () {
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
    return redirect()->route('login');
})->name('logout');

// Temporary Helper Routes for Production Migration (cPanel)
Route::get('/clear-cache', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('route:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        return 'Cache, routes, and config cleared successfully!';
    } catch (\Exception $e) {
        return 'Cache clearing error: ' . $e->getMessage();
    }
});

Route::get('/list-routes', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('route:list');
        return '<pre>' . \Illuminate\Support\Facades\Artisan::output() . '</pre>';
    } catch (\Exception $e) {
        return 'Route list error: ' . $e->getMessage();
    }
});

Route::get('/activate-users', function () {
    try {
        $count = \App\Models\User::where('is_active', false)->update(['is_active' => true]);
        return "Activated $count users successfully!";
    } catch (\Exception $e) {
        return 'Activation error: ' . $e->getMessage();
    }
});

Route::get('/run-migrations', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        return '<pre>Migrations completed successfully:<br>' . \Illuminate\Support\Facades\Artisan::output() . '</pre>';
    } catch (\Exception $e) {
        return 'Migration error: ' . $e->getMessage();
    }
});

Route::get('/run-seeder', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
        return '<pre>Seeding completed successfully:<br>' . \Illuminate\Support\Facades\Artisan::output() . '</pre>';
    } catch (\Exception $e) {
        return 'Seeding error: ' . $e->getMessage();
    }
});





