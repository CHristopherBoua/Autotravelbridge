<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\AgencyController;
use App\Http\Controllers\Api\PaymentController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Routes publiques pour les agences
Route::prefix('v1')->group(function () {
    // Routes publiques
    Route::post('/agencies/register', [\App\Http\Controllers\Api\AgencyController::class, 'register']);
    Route::post('/agencies/login', [\App\Http\Controllers\Api\AgencyController::class, 'login']);
    
    // Routes protégées par authentification agence
    Route::middleware('auth:sanctum')->prefix('agencies')->group(function () {
        Route::get('/profile', [\App\Http\Controllers\Api\AgencyController::class, 'profile']);
        Route::put('/profile', [\App\Http\Controllers\Api\AgencyController::class, 'updateProfile']);
        Route::post('/logout', [\App\Http\Controllers\Api\AgencyController::class, 'logout']);
        
        // Réservations
        Route::apiResource('bookings', \App\Http\Controllers\Api\BookingController::class);
        Route::post('/bookings/{booking}/confirm', [\App\Http\Controllers\Api\BookingController::class, 'confirm']);
        Route::post('/bookings/{booking}/cancel', [\App\Http\Controllers\Api\BookingController::class, 'cancel']);
        
        // Paiements
        Route::apiResource('payments', \App\Http\Controllers\Api\PaymentController::class);
        Route::post('/payments/{payment}/process', [\App\Http\Controllers\Api\PaymentController::class, 'process']);
        
        // GDS
        Route::prefix('gds')->group(function () {
            Route::get('/search', [\App\Http\Controllers\Api\GdsController::class, 'search']);
            Route::get('/availability', [\App\Http\Controllers\Api\GdsController::class, 'availability']);
            Route::post('/booking', [\App\Http\Controllers\Api\GdsController::class, 'createBooking']);
        });
    });
    
    // Routes publiques pour la recherche de vols (sans authentification)
    Route::post('/flights/search', [\App\Http\Controllers\Api\BookingController::class, 'searchFlights']);
    
    // Routes publiques pour les paiements (sans authentification)
    Route::get('/payment/methods', [\App\Http\Controllers\Api\PaymentController::class, 'getPaymentMethods']);
    Route::post('/payment/process', [\App\Http\Controllers\Api\PaymentController::class, 'processPayment']);
    Route::post('/payment/verify', [\App\Http\Controllers\Api\PaymentController::class, 'verifyPayment']);
    Route::post('/payment/refund', [\App\Http\Controllers\Api\PaymentController::class, 'refundPayment']);
    Route::get('/payment/status/{reference}', [\App\Http\Controllers\Api\PaymentController::class, 'getPaymentStatus']);
    
    // Routes publiques pour les réservations (sans authentification)
    Route::post('/bookings', [\App\Http\Controllers\Api\BookingController::class, 'createBooking']);
    Route::get('/bookings/{reference}/status', [\App\Http\Controllers\Api\BookingController::class, 'getBookingStatus']);
    
    // Webhooks pour les paiements (sans authentification)
    Route::post('/webhooks/payment/{provider}', [\App\Http\Controllers\Api\PaymentController::class, 'webhook']);
});
