<?php

use Illuminate\Support\Facades\Route;
use Webkul\Security\Http\Controllers\API\V1\AuthController;

// Authentication routes (public)
Route::prefix('admin/api/v1')->group(function (): void {
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes (require authentication)
Route::prefix('admin/api/v1')->middleware(['auth:sanctum'])->group(function (): void {
    Route::post('logout', [AuthController::class, 'logout']);
});
