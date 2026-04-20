<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Authentication routes dengan rate limiting
Route::middleware('throttle:5,1')->group(function (): void {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/auth/refresh', [AuthController::class, 'refresh']);

Route::prefix('auth')->group(function (): void {
    Route::middleware('throttle:5,1')->group(function (): void {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
    });

    Route::get('/google/redirect', [AuthController::class, 'redirectToGoogle']);
    Route::match(['get', 'post'], '/google/callback', [AuthController::class, 'handleGoogleCallback']);
});

Route::middleware('jwt.auth')->group(function (): void {
    Route::get('/profile', [AuthController::class, 'profile']);

    Route::get('/admin', [AuthController::class, 'adminArea'])
        ->middleware('role:admin');

    Route::get('/orders', [AuthController::class, 'ordersArea'])
        ->middleware('role:admin,agen');

    Route::get('/checkout', [AuthController::class, 'checkoutArea'])
        ->middleware('role:customer');
});
