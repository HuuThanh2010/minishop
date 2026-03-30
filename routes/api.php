<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Middleware\EnsureAdmin;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public product/category endpoints
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);

Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Cart and orders are user-scoped for the API.
    Route::post('/cart/add', [App\Http\Controllers\OrderController::class, 'addToCart']);
    Route::get('/cart', [App\Http\Controllers\OrderController::class, 'cart']);
    Route::delete('/cart/{product_id}', [App\Http\Controllers\OrderController::class, 'removeFromCart']);

    Route::post('/orders', [App\Http\Controllers\OrderController::class, 'placeOrder']);
    Route::get('/orders', [App\Http\Controllers\OrderController::class, 'userOrders']);

    // Admin-protected product CRUD and order management.
    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{id}', [ProductController::class, 'update']);
        Route::delete('/products/{id}', [ProductController::class, 'destroy']);
        Route::put('/orders/{id}/status', [App\Http\Controllers\OrderController::class, 'updateStatus']);
    });
});
