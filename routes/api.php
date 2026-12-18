<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AuthController;

Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// AuthController
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes requiring a valid JWT
Route::middleware('auth:api')->group(function () {

    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Only Admin Can Audit the Products
    Route::middleware('role:admin')->group(function () {

        Route::post('/products', [ProductController::class, 'store']);

        Route::put('/products/{id}', [ProductController::class, 'update']);

        Route::patch('/products/{id}', [ProductController::class, 'update']);

        Route::delete('/products/{id}', [ProductController::class, 'destroy']);

    });
});