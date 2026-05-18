<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\Api\Customer\CartController as CustomerCartController;
use App\Http\Controllers\Api\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Api\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Api\Customer\ProductController as CustomerProductController;
use App\Http\Controllers\Api\Customer\ServiceController as CustomerServiceController;
use App\Http\Controllers\Api\MidtransController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// ============================================================
// MIDTRANS WEBHOOK (public, no auth)
// ============================================================
Route::post('/midtrans/notification', [MidtransController::class, 'handleNotification']);

// ============================================================
// CUSTOMER ROUTES (mobile React Native)
// ============================================================
Route::prefix('customer')->group(function () {

    // --- Auth ---
    Route::post('/auth/register', [CustomerAuthController::class, 'register']);
    Route::post('/auth/login', [CustomerAuthController::class, 'login']);

    // --- Public Product Catalog ---
    Route::get('/products', [CustomerProductController::class, 'index']);
    Route::get('/products/categories', [CustomerProductController::class, 'categories']);
    Route::get('/products/{id}', [CustomerProductController::class, 'show']);

    // --- Public Service Catalog ---
    Route::get('/services', [CustomerServiceController::class, 'index']);
    Route::get('/services/{id}', [CustomerServiceController::class, 'show']);

    // --- Protected Routes ---
    Route::middleware('auth:customer')->group(function () {
        Route::post('/auth/logout', [CustomerAuthController::class, 'logout']);
        Route::get('/auth/profile', [CustomerAuthController::class, 'profile']);
        Route::put('/auth/profile', [CustomerAuthController::class, 'updateProfile']);

        // --- Cart ---
        Route::get('/cart', [CustomerCartController::class, 'index']);
        Route::post('/cart', [CustomerCartController::class, 'store']);
        Route::put('/cart/{itemId}', [CustomerCartController::class, 'update']);
        Route::delete('/cart/{itemId}', [CustomerCartController::class, 'destroy']);

        // --- Orders ---
        Route::post('/shipping-cost', [\App\Http\Controllers\Api\Customer\ShippingController::class, 'calculateCost']);
        Route::get('/orders', [CustomerOrderController::class, 'index']);
        Route::post('/orders', [CustomerOrderController::class, 'store']);
        Route::get('/orders/{id}', [CustomerOrderController::class, 'show']);

        // --- Bookings ---
        Route::get('/bookings', [CustomerBookingController::class, 'index']);
        Route::post('/bookings', [CustomerBookingController::class, 'store']);
        Route::get('/bookings/{id}', [CustomerBookingController::class, 'show']);
    });
});
