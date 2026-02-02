<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // Health check (for connectivity debugging - no DB, fast)
    Route::get('/health', fn () => response()->json(['ok' => true, 'ts' => now()->toIso8601String()]));

    // Public routes
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/tree', [CategoryController::class, 'tree']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);

    // Authentication routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Protected routes (require authentication)
    Route::middleware('auth:sanctum')->group(function () {
        // Auth routes
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
        Route::put('/user/profile', [AuthController::class, 'updateProfile']);
        Route::post('/user/change-password', [AuthController::class, 'changePassword']);

        // Cart routes (authenticated – Bearer token from app)
        Route::get('/cart', [CartController::class, 'show']);
        Route::post('/cart/add', [CartController::class, 'add']);
        Route::put('/cart/items/{cartItem}', [CartController::class, 'update']);
        Route::delete('/cart/items/{cartItem}', [CartController::class, 'remove']);
        Route::delete('/cart/clear', [CartController::class, 'clear']);
        Route::post('/cart/validate-coupon', [CartController::class, 'validateCoupon']);

        // Order routes
        Route::get('/orders', [OrderController::class, 'index']);
        Route::get('/orders/{order}', [OrderController::class, 'show']);
        Route::post('/orders/checkout', [OrderController::class, 'checkout']);
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel']);

        // Payment routes
        Route::post('/payments/process', [PaymentController::class, 'process']);
        Route::post('/payments/{payment}/confirm', [PaymentController::class, 'confirm']);
    });

    // Admin routes
    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        // Product management
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);
    });

    // Payment webhook (no auth required, but should verify signature)
    Route::post('/payments/webhook', [PaymentController::class, 'webhook'])
        ->withoutMiddleware(['auth:sanctum']);
});
