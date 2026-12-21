<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ServicePackageController;
use Illuminate\Support\Facades\Route;

// ===== Route publik (tanpa token) =====
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/service-packages', [ServicePackageController::class, 'index']);
Route::get('/service-packages/{servicePackage}', [ServicePackageController::class, 'show']);

// ===== Route protected (wajib header Authorization: Bearer <token>) =====
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // apiResource membuat store (POST), update (PUT & PATCH), destroy (DELETE).
    Route::apiResource('service-packages', ServicePackageController::class)
        ->only(['store', 'update', 'destroy']);
});
