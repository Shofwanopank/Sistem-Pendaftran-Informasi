<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\Admin\PendaftaranAdminController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ==========================
// AUTH (LOGIN & REGISTER)
// ==========================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

// ==========================
// ROUTE YANG PERLU LOGIN
// ==========================
Route::middleware('auth:sanctum')->group(function () {

    // INFO USER LOGIN
    Route::get('/me', function (Request $request) {
        return $request->user();
    });

    // ======================
    // PESERTA
    // ======================

    // lihat semua pelatihan
    Route::get('/pelatihans', [PelatihanController::class, 'index']);

    // daftar pelatihan
    Route::post('/pendaftaran', [PendaftaranController::class, 'store']);

    // lihat pendaftaran sendiri
    Route::get('/pendaftaran-saya', [PendaftaranController::class, 'myPendaftaran']);

    

    // ======================
    // ADMIN
    // ======================
    Route::middleware('role:admin')->group(function () {

         Route::get('/admin/dashboard', function () {
        return response()->json([
            'message' => 'Halo Admin'
        ]);
    });


});
        

        // lihat semua pendaftaran
        Route::get('/admin/pendaftaran', [PendaftaranAdminController::class, 'index']);
        

        // seleksi peserta (terima / tolak)
        Route::put('/admin/pendaftaran/{id}', [PendaftaranAdminController::class, 'seleksi']);
    });

    Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {

    Route::get('/pelatihans', [PelatihanController::class, 'index']);
    Route::post('/pelatihans', [PelatihanController::class, 'store']);
    Route::put('/pelatihans/{id}', [PelatihanController::class, 'update']);
    Route::delete('/pelatihans/{id}', [PelatihanController::class, 'destroy']);

});

    

    