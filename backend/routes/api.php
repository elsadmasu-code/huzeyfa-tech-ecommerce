<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\WishlistController;
use App\Http\Controllers\Api\V1\Admin\CategoryManagementController;
use App\Http\Controllers\Api\V1\Admin\CustomerManagementController;
use App\Http\Controllers\Api\V1\Admin\DashboardController;
use App\Http\Controllers\Api\V1\Admin\InventoryController;
use App\Http\Controllers\Api\V1\Admin\OrderManagementController;
use App\Http\Controllers\Api\V1\Admin\PaymentManagementController;
use App\Http\Controllers\Api\V1\Admin\ProductManagementController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // ── Public ────────────────────────────────────────────────
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);

    Route::get('categories',       [CategoryController::class, 'index']);
    Route::get('categories/{slug}',[CategoryController::class, 'show']);

    Route::get('products',          [ProductController::class, 'index']);
    Route::get('products/featured', [ProductController::class, 'featured']);
    Route::get('products/{slug}',   [ProductController::class, 'show']);

    Route::post('contact', [ContactController::class, 'store']);

    // Cart (session-based for guests)
    Route::get ('cart',           [CartController::class, 'index']);
    Route::post('cart',           [CartController::class, 'add']);
    Route::put ('cart/{item}',    [CartController::class, 'update']);
    Route::delete('cart/{item}',  [CartController::class, 'remove']);
    Route::delete('cart',         [CartController::class, 'clear']);

    // ── Authenticated customers ───────────────────────────────
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get ('me',     [AuthController::class, 'me']);

        Route::get ('orders',       [OrderController::class, 'index']);
        Route::post('orders',       [OrderController::class, 'store']);
        Route::get ('orders/{order}',[OrderController::class, 'show']);

        Route::get ('wishlist',  [WishlistController::class, 'index']);
        Route::post('wishlist',  [WishlistController::class, 'toggle']);

        Route::post('products/{product}/reviews', [ReviewController::class, 'store']);
    });

    // ── Admin ─────────────────────────────────────────────────
    Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index']);

        // Products
        Route::apiResource('products', ProductManagementController::class);

        // Categories
        Route::apiResource('categories', CategoryManagementController::class);

        // Orders
        Route::get ('orders',                   [OrderManagementController::class, 'index']);
        Route::get ('orders/{order}',           [OrderManagementController::class, 'show']);
        Route::patch('orders/{order}/status',   [OrderManagementController::class, 'updateStatus']);

        // Inventory
        Route::get  ('inventory',                      [InventoryController::class, 'index']);
        Route::patch('inventory/{product}/adjust',     [InventoryController::class, 'adjust']);
        Route::get  ('inventory/{product}/movements',  [InventoryController::class, 'movements']);

        // Payments
        Route::get  ('payments',              [PaymentManagementController::class, 'index']);
        Route::patch('payments/{payment}/verify', [PaymentManagementController::class, 'verify']);

        // Customers
        Route::get  ('customers',                     [CustomerManagementController::class, 'index']);
        Route::get  ('customers/{user}',              [CustomerManagementController::class, 'show']);
        Route::patch('customers/{user}/toggle-active',[CustomerManagementController::class, 'toggleActive']);
    });
});
