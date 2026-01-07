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
// AUTH
// ==========================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);


// ==========================
// ROUTE LOGIN WAJIB
// ==========================
Route::middleware('auth:sanctum')->group(function () {

    // info user
    Route::get('/me', fn (Request $request) => $request->user());

    // ======================
    // PESERTA
    // ======================
    
    Route::get('/pelatihans', [PelatihanController::class, 'index']);
    
    Route::post('/pendaftaran', [PendaftaranController::class, 'store']);
    
    
    Route::get('/pendaftaran-saya', [PendaftaranController::class, 'myPendaftaran']);

    
    // ======================
    // ADMIN (SATU PINTU)
    // ======================
    Route::prefix('admin')
        ->middleware('role:admin')
        ->group(function () {

            // dashboard
            Route::get('/dashboard', fn () =>
                response()->json(['message' => 'Halo Admin'])
            );

            // pelatihan
            Route::get('/pelatihans', [PelatihanController::class, 'index']);
            Route::post('/pelatihans', [PelatihanController::class, 'store']);
            Route::put('/pelatihans/{id}', [PelatihanController::class, 'update']);
            Route::delete('/pelatihans/{id}', [PelatihanController::class, 'destroy']);

            // pendaftaran
            Route::get('/pendaftaran', [PendaftaranAdminController::class, 'index']);
            Route::put('/pendaftaran/{id}', [PendaftaranAdminController::class, 'seleksi']);
        });
});
