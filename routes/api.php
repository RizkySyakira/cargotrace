<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ShipmentApiController;
use App\Http\Controllers\Api\CarrierApiController;
use App\Http\Controllers\Api\LocationApiController;

/*
|--------------------------------------------------------------------------
| REST API Routes (CargoTrace v1) - Slide 12 & 13
|--------------------------------------------------------------------------
| Seluruh endpoint di bawah ini otomatis diawali dengan prefix: /api/...
*/

Route::prefix('v1')->group(function () {

    // =========================================================================
    // 1. ENDPOINT PUBLIK (TERBUKA - TANPA PERLU BEARER TOKEN)
    // =========================================================================
    
    // Login API untuk mendapatkan Bearer Token Sanctum
    Route::post('/auth/login', [AuthController::class, 'login'])->name('api.auth.login');

    // Pelacakan Kargo Terbuka (Public Tracking API)
    Route::get('/public/track/{tracking_number}', [ShipmentApiController::class, 'trackPublic'])->name('api.public.track');

    // Daftar Maskapai / Carrier Publik (Slide 12)
    Route::get('/carriers', [CarrierApiController::class, 'index'])->name('api.carriers.index');

    // Daftar Pelabuhan / Lokasi Publik (Slide 12: GET /api/locations)
    Route::get('/locations', [LocationApiController::class, 'index'])->name('api.locations.index');


    // =========================================================================
    // 2. ENDPOINT TERLINDUNGI (WAJIB MENYERTAKAN BEARER TOKEN SANCTUM)
    // =========================================================================
    Route::middleware('auth:sanctum')->group(function () {

        // Cek Profil & Pencabutan Token (Logout)
        Route::get('/auth/me', [AuthController::class, 'me'])->name('api.auth.me');
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('api.auth.logout');

        // Daftar & Detail Kargo
        Route::get('/shipments', [ShipmentApiController::class, 'index'])->name('api.shipments.index');
        Route::get('/shipments/{tracking_number}', [ShipmentApiController::class, 'show'])->name('api.shipments.show');

        // Pendaftaran Carrier Baru (Slide 12: Admin / Operator)
        Route::post('/carriers', [CarrierApiController::class, 'store'])->name('api.carriers.store');

        // Pendaftaran Pelabuhan / Lokasi Baru (Slide 12: Admin / Operator)
        Route::post('/locations', [LocationApiController::class, 'store'])->name('api.locations.store');

        // Operasional Petugas: Catat Checkpoint & Lapor Gangguan/Badai
        Route::post('/shipments/{tracking_number}/checkpoints', [ShipmentApiController::class, 'storeCheckpoint'])->name('api.shipments.checkpoints');
        Route::post('/shipments/{tracking_number}/exceptions', [ShipmentApiController::class, 'storeException'])->name('api.shipments.exceptions');
    });

});

// ALIAS LANGSUNG SESUAI PERSIS TEKS SLIDE 12 (Slide 12: GET/POST /api/carriers & GET/POST /api/locations)
Route::get('/carriers', [CarrierApiController::class, 'index']);
Route::post('/carriers', [CarrierApiController::class, 'store'])->middleware('auth:sanctum');

Route::get('/locations', [LocationApiController::class, 'index']);
Route::post('/locations', [LocationApiController::class, 'store'])->middleware('auth:sanctum');
