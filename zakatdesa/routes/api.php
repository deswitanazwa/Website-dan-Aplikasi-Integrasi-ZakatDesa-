<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\UserPortalApiController;
use App\Http\Controllers\Api\OperatorApiController;
use Illuminate\Support\Facades\Route;


// Public Auth Endpoints
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);

// Authenticated Endpoints
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me', [AuthApiController::class, 'me']);

    // Khusus role: user (Warga)
    Route::middleware('role:user')->prefix('user')->group(function () {
        Route::get('/dashboard', [UserPortalApiController::class, 'dashboard']);
        Route::get('/riwayat', [UserPortalApiController::class, 'riwayat']);
        Route::get('/warga', [UserPortalApiController::class, 'showWarga']);
        Route::put('/warga', [UserPortalApiController::class, 'updateWarga']);
        Route::post('/chatbot', [UserPortalApiController::class, 'chatbot']);
    });

    // Khusus role: operator
    Route::middleware('role:operator')->prefix('operator')->group(function () {
        Route::get('/dashboard', [OperatorApiController::class, 'dashboard']);
        Route::get('/warga', [OperatorApiController::class, 'wargaIndex']);
        Route::get('/riwayat', [OperatorApiController::class, 'riwayatIndex']);
    });
});