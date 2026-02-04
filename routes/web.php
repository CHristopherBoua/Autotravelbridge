<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminAuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Routes d'authentification admin
Route::prefix('admin')->name('admin.')->group(function () {
    // Page de connexion (accessible sans authentification)
    Route::get('/login', [\App\Http\Controllers\Auth\AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Auth\AdminAuthController::class, 'login'])->name('login.post');
    
    // Routes protégées par authentification
    Route::middleware('admin.auth')->group(function () {
        // Pages principales
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');
        
        Route::get('/agencies', function () {
            return view('admin.agencies');
        })->name('agencies');
        
        Route::get('/bookings', function () {
            return view('admin.bookings');
        })->name('bookings');
        
        Route::get('/payments', function () {
            return view('admin.payments');
        })->name('payments');
        
        Route::get('/reports', function () {
            return view('admin.reports');
        })->name('reports');
        
        Route::get('/settings', function () {
            return view('admin.settings');
        })->name('settings');
        
        // Authentification
        Route::post('/logout', [\App\Http\Controllers\Auth\AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/profile', [\App\Http\Controllers\Auth\AdminAuthController::class, 'me'])->name('profile');
        Route::put('/profile', [\App\Http\Controllers\Auth\AdminAuthController::class, 'updateProfile'])->name('profile.update');
        Route::put('/password', [\App\Http\Controllers\Auth\AdminAuthController::class, 'changePassword'])->name('password.change');
        
        // Routes API pour l'interface d'administration (web routes, pas API routes)
        Route::prefix('api')->group(function () {
            Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index']);
            Route::get('/agencies', [\App\Http\Controllers\Admin\AgencyController::class, 'index']);
            Route::post('/agencies', [\App\Http\Controllers\Admin\AgencyController::class, 'store']);
            Route::put('/agencies/{id}', [\App\Http\Controllers\Admin\AgencyController::class, 'update']);
            Route::delete('/agencies/{id}', [\App\Http\Controllers\Admin\AgencyController::class, 'destroy']);
            Route::get('/bookings', [\App\Http\Controllers\Admin\BookingController::class, 'index']);
            Route::get('/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index']);
            Route::get('/reports/global', [\App\Http\Controllers\Admin\ReportController::class, 'global']);
        });
    });
});

// Route legacy pour compatibilité (redirige vers la nouvelle)
Route::get('/admin', function () {
    return redirect()->route('admin.login');
});
