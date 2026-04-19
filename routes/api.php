<?php
// routes/api.php

use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AnalyticsController;

// ─── RATE LIMITING ───────────────────────────────
// POURQUOI ? Empêche les attaques brute-force sur le login.
// 5 tentatives max par minute par IP.
RateLimiter::for('login', function (Request $request) {
    return \Illuminate\Cache\RateLimiting\Limit::perMinute(5)
        ->by($request->ip());
});

// ─── ROUTES PUBLIQUES ────────────────────────────
Route::get('/products',                  [ProductController::class, 'index']);
Route::get('/products/{product}',        [ProductController::class, 'show']);
Route::post('/products/{product}/click', [ProductController::class, 'trackClick']);

// ─── AUTH ─────────────────────────────────────────
Route::middleware('throttle:login')->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::get('/analytics', [AnalyticsController::class, 'index']);
});

// ─── ROUTES ADMIN PROTÉGÉES ───────────────────────
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout',           [AuthController::class, 'logout']);
    Route::get('/auth/me',                [AuthController::class, 'me']);

    // CRUD produits
    Route::post('/products',              [ProductController::class, 'store']);
    Route::put('/products/{product}',     [ProductController::class, 'update']);
    Route::delete('/products/{product}',  [ProductController::class, 'destroy']);
});