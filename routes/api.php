
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\AuthController;

// ==========================================
// AUTHENTICATION PUBLIC
// ==========================================

// Register
Route::post('/auth/register', [AuthController::class, 'register']);

// Login
Route::post('/auth/login', [AuthController::class, 'login']);


// ==========================================
// MEDIA PUBLIC (TANPA LOGIN)
// ==========================================

// Menampilkan semua media
Route::get('/media', [MediaController::class, 'index']);

// Menampilkan detail media
Route::get('/media/{medium}', [MediaController::class, 'show']);


// ==========================================
// ROUTE YANG MEMERLUKAN AUTENTIKASI
// ==========================================

Route::middleware('auth:api')->group(function () {

    // Authentication
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);


    // ======================================
    // CREATOR STUDIO (KHUSUS CREATOR)
    // ======================================

    Route::prefix('creator')
        ->middleware('role:creator')
        ->group(function () {

            // Menambahkan media
            Route::post('/media', [MediaController::class, 'store']);

            // Mengubah seluruh data media
            Route::put('/media/{medium}', [MediaController::class, 'update']);

            // Mengubah sebagian data media
            Route::patch('/media/{medium}', [MediaController::class, 'update']);

            // Menghapus media
            Route::delete('/media/{medium}', [MediaController::class, 'destroy']);

        });


    // ======================================
    // USER COLLECTION
    // ======================================

    // Menampilkan koleksi user
    Route::get('/users/{user}/collection', [CollectionController::class, 'index']);

    // Menambahkan media ke koleksi
    Route::post('/users/{user}/media/{medium}', [CollectionController::class, 'attach']);

    // Menghapus media dari koleksi
    Route::delete('/users/{user}/media/{medium}', [CollectionController::class, 'detach']);

});
