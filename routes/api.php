<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\CollectionController;

// Endpoint CRUD Media
Route::apiResource('media', MediaController::class);

// Endpoint koleksi pengguna
Route::get('/users/{user}/collection', [CollectionController::class, 'index']);

Route::post('/users/{user}/media/{medium}', [CollectionController::class, 'attach']);

Route::delete('/users/{user}/media/{medium}', [CollectionController::class, 'detach']);
