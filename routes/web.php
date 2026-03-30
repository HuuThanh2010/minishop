<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WebAuthController;

Route::get('/', [ShopController::class, 'index']);
Route::get('/products', [ShopController::class, 'index']);
Route::get('/products/{id}', [ShopController::class, 'show']);

Route::post('/cart/add', [ShopController::class, 'addToCart']);
Route::get('/cart', [ShopController::class, 'cart']);
Route::post('/cart/remove', [ShopController::class, 'removeFromCart']);

// Web auth (register/login/logout)
Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [WebAuthController::class, 'register']);

Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'login']);

Route::post('/logout', [WebAuthController::class, 'logout']);

// Checkout (requires auth)
Route::post('/checkout', [ShopController::class, 'checkout'])->middleware('auth');
Route::get('/checkout/success/{id}', [ShopController::class, 'success'])->middleware('auth')->name('checkout.success');

// User order history
Route::middleware('auth')->group(function () {
	Route::get('/orders/history', [\App\Http\Controllers\ShopController::class, 'history']);
	Route::get('/orders/{id}', [\App\Http\Controllers\ShopController::class, 'orderShow']);
});

// Admin routes
use App\Http\Controllers\Admin\OrderController as AdminOrderController;

Route::middleware(['auth', \App\Http\Middleware\EnsureAdmin::class])->group(function () {
	Route::get('/admin/orders', [AdminOrderController::class, 'index']);
	Route::post('/admin/orders/{id}/status', [AdminOrderController::class, 'updateStatus']);

	// Admin product management
	Route::get('/admin/products', [\App\Http\Controllers\Admin\ProductController::class, 'index']);
	Route::get('/admin/products/create', [\App\Http\Controllers\Admin\ProductController::class, 'create']);
	Route::post('/admin/products', [\App\Http\Controllers\Admin\ProductController::class, 'store']);
	Route::get('/admin/products/{id}/edit', [\App\Http\Controllers\Admin\ProductController::class, 'edit']);
	Route::put('/admin/products/{id}', [\App\Http\Controllers\Admin\ProductController::class, 'update']);
	Route::delete('/admin/products/{id}', [\App\Http\Controllers\Admin\ProductController::class, 'destroy']);
});

// Redirect /admin root to orders list
Route::get('/admin', function () {
    return redirect('/admin/orders');
})->middleware(['auth', \App\Http\Middleware\EnsureAdmin::class]);
