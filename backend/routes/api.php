<?php

use App\Http\Controllers\Api\V1\Admin\CategoryManagementController;
use App\Http\Controllers\Api\V1\Admin\CustomerManagementController;
use App\Http\Controllers\Api\V1\Admin\DashboardController;
use App\Http\Controllers\Api\V1\Admin\InventoryController;
use App\Http\Controllers\Api\V1\Admin\OrderManagementController;
use App\Http\Controllers\Api\V1\Admin\PaymentManagementController;
use App\Http\Controllers\Api\V1\Admin\ProductManagementController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\WishlistController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // ── Public ────────────────────────────────────────────────
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1'); // 5 attempts per minute

    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{slug}', [CategoryController::class, 'show']);

    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/featured', [ProductController::class, 'featured']);
    Route::get('products/{slug}', [ProductController::class, 'show']);

    Route::post('contact', [ContactController::class, 'store']);

    // Cart (session-based for guests)
    Route::get('cart', [CartController::class, 'index']);
    Route::post('cart', [CartController::class, 'add']);
    Route::put('cart/{item}', [CartController::class, 'update']);
    Route::delete('cart/{item}', [CartController::class, 'remove']);
    Route::delete('cart', [CartController::class, 'clear']);

    // ── Authenticated customers ───────────────────────────────
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);

        Route::get('orders', [OrderController::class, 'index']);
        Route::post('orders', [OrderController::class, 'store']);
        Route::get('orders/{order}', [OrderController::class, 'show']);

        Route::get('wishlist', [WishlistController::class, 'index']);
        Route::post('wishlist', [WishlistController::class, 'toggle']);

        Route::post('products/{product}/reviews', [ReviewController::class, 'store']);
    });

    // ── Admin ─────────────────────────────────────────────────
    Route::middleware(['auth:sanctum'])->prefix('admin')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])
            ->middleware('permission:view.dashboard');

        // Products
        Route::get('products', [ProductManagementController::class, 'index'])
            ->middleware('permission:view.products');
        Route::post('products', [ProductManagementController::class, 'store'])
            ->middleware('permission:create.products');
        Route::get('products/{product}', [ProductManagementController::class, 'show'])
            ->middleware('permission:view.products');
        Route::match(['put', 'patch'], 'products/{product}', [ProductManagementController::class, 'update'])
            ->middleware('permission:edit.products');
        Route::delete('products/{product}', [ProductManagementController::class, 'destroy'])
            ->middleware('permission:delete.products');

        // Categories
        Route::get('categories', [CategoryManagementController::class, 'index'])
            ->middleware('permission:view.categories');
        Route::post('categories', [CategoryManagementController::class, 'store'])
            ->middleware('permission:create.categories');
        Route::get('categories/{category}', [CategoryManagementController::class, 'show'])
            ->middleware('permission:view.categories');
        Route::match(['put', 'patch'], 'categories/{category}', [CategoryManagementController::class, 'update'])
            ->middleware('permission:edit.categories');
        Route::delete('categories/{category}', [CategoryManagementController::class, 'destroy'])
            ->middleware('permission:delete.categories');

        // Orders
        Route::get('orders', [OrderManagementController::class, 'index'])
            ->middleware('permission:view.orders');
        Route::get('orders/{order}', [OrderManagementController::class, 'show'])
            ->middleware('permission:view.orders');
        Route::patch('orders/{order}/status', [OrderManagementController::class, 'updateStatus'])
            ->middleware('permission:manage.order-status');

        // Inventory
        Route::get('inventory', [InventoryController::class, 'index'])
            ->middleware('permission:manage.inventory');
        Route::patch('inventory/{product}/adjust', [InventoryController::class, 'adjust'])
            ->middleware('permission:manage.inventory');
        Route::get('inventory/{product}/movements', [InventoryController::class, 'movements'])
            ->middleware('permission:manage.inventory');

        // Payments
        Route::get('payments', [PaymentManagementController::class, 'index'])
            ->middleware('permission:view.payments');
        Route::patch('payments/{payment}/verify', [PaymentManagementController::class, 'verify'])
            ->middleware('permission:verify.payments');

        // Customers
        Route::get('customers', [CustomerManagementController::class, 'index'])
            ->middleware('permission:view.customers');
        Route::get('customers/{user}', [CustomerManagementController::class, 'show'])
            ->middleware('permission:view.customers');
        Route::patch('customers/{user}/toggle-active', [CustomerManagementController::class, 'toggleActive'])
            ->middleware('permission:toggle.customer-status');
    });
});
