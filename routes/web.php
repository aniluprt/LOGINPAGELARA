<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Guest Routes (Unauthenticated)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Root URL shows login form
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');

    // Login POST
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Register GET/POST
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});


/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard - Main landing page after login
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // EV App Pages
    Route::get('/map', function () {
        return view('map');
    })->name('map');

    Route::get('/live-map', [DashboardController::class, 'liveMap'])->name('live-map');

    // Charging Stations
    Route::get('/charging-stations', [DashboardController::class, 'chargingStations'])->name('charging-stations');

    // Battery Status
    Route::get('/battery-status', [DashboardController::class, 'batteryStatus'])->name('battery-status');

    // Trip History/Activity
    Route::get('/activity', [DashboardController::class, 'tripHistory'])->name('activity');
    Route::get('/trip-history', [DashboardController::class, 'tripHistory'])->name('trip-history');

    // Notifications
    Route::get('/notifications', [DashboardController::class, 'notifications'])->name('notifications');

    // Settings
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');

    // Profile
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | API Routes for AJAX/Dynamic Updates
    |--------------------------------------------------------------------------
    */
    Route::prefix('api')->group(function () {
        // Dashboard Data Updates
        Route::get('/dashboard-data', [DashboardController::class, 'getDashboardData'])->name('api.dashboard-data');

        // Vehicle Controls
        Route::post('/vehicle/charging', [DashboardController::class, 'toggleCharging'])->name('api.charging-toggle');
    });
});

/*
|--------------------------------------------------------------------------
| Fallback Route
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/test-notification', function() {
    $user = \App\Models\User::first();
    $user->notify(new \App\Notifications\TestNotification());
    return "Notification sent to " . $user->name;
});
