<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ReportApiController;
use App\Http\Controllers\Api\TransactionApiController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/login', [AuthApiController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/user', [AuthApiController::class, 'user']);

    // Reports
    Route::get('/reports', [ReportApiController::class, 'index']);

    // Transactions
    Route::get('/transactions', [TransactionApiController::class, 'index']);
    Route::post('/transaction', [TransactionApiController::class, 'store']);
});

