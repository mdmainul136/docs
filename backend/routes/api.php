<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TenantController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Central routes (no tenant middleware)
Route::prefix('central')->group(function () {
    Route::apiResource('tenants', TenantController::class);
});

// Tenant routes (with tenant middleware)
Route::middleware(['tenant'])->group(function () {
    
    // Public routes
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);

    // Authentication routes
    Route::post('/auth/customer/register', [AuthController::class, 'customerRegister']);
    Route::post('/auth/customer/login', [AuthController::class, 'customerLogin']);
    Route::post('/auth/admin/login', [AuthController::class, 'adminLogin']);

    // Customer protected routes
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);
        
        // Customer orders
        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{order}', [OrderController::class, 'show']);
    });

    // Admin protected routes
    Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
        // Products management
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);

        // Categories management
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

        // Orders management
        Route::put('/orders/{order}', [OrderController::class, 'update']);

        // Customers management
        Route::apiResource('customers', CustomerController::class);
    });
});
