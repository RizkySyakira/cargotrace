<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\LocationController;

/*
|--------------------------------------------------------------------------
| Web Routes (Jalur Navigasi Web CargoTrace)
|--------------------------------------------------------------------------
*/

// =========================================================================
// 1. PELACAKAN PUBLIK (TANPA PERLU LOGIN)
// =========================================================================
Route::get('/', [PublicTrackingController::class, 'index'])->name('tracking.index');
Route::post('/track', [PublicTrackingController::class, 'search'])->name('tracking.search');
Route::get('/track/{tracking_number}', [PublicTrackingController::class, 'show'])->name('tracking.show');
Route::get('/track/{tracking_number}/weather', [PublicTrackingController::class, 'liveWeather'])->name('tracking.weather');

// =========================================================================
// 2. AUTENTIKASI WEB (LOGIN & LOGOUT)
// =========================================================================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =========================================================================
// 3. DASHBOARD INTERNAL & CRUD PENGIRIMAN KARGO (WAJIB LOGIN)
// =========================================================================
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export', [DashboardController::class, 'exportCsv'])->name('dashboard.export');

    // CRUD Pengiriman Kargo (Slide 05 & 16: Admin / Operator)
    Route::get('/shipments/create', [ShipmentController::class, 'create'])->name('shipments.create');
    Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store');

    // State Machine Status Transition (Slide 06)
    Route::post('/shipments/{tracking_number}/status', [ShipmentController::class, 'transitionStatus'])->name('shipments.status');

    // Lapor Kendala Operasional & Picu Delay (Slide 08)
    Route::post('/shipments/{tracking_number}/exceptions', [ShipmentController::class, 'reportException'])->name('shipments.exceptions.store');
    Route::post('/exceptions/{exception_id}/resolve', [ShipmentController::class, 'resolveException'])->name('shipments.exceptions.resolve');

    // CRUD Kelola Maskapai / Carrier (Slide 05: Admin & Operator)
    Route::resource('carriers', CarrierController::class);
    Route::patch('/carriers/{carrier}/toggle', [CarrierController::class, 'toggleStatus'])->name('carriers.toggle');

    // CRUD Kelola Pelabuhan & Hub Maritim (Slide 05: Admin & Operator)
    Route::resource('locations', LocationController::class);
    Route::patch('/locations/{location}/toggle', [LocationController::class, 'toggleStatus'])->name('locations.toggle');
});
