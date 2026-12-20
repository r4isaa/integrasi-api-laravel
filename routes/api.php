<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;

// Sinkronisasi buku dari Open Library
Route::post('/books/sync', [BookController::class, 'sync']);

// Sinkronisasi menggunakan Laravel Queue Job
Route::post('/books/sync-queue', [BookController::class, 'syncQueue']);

// CRUD data buku
Route::apiResource('books', BookController::class);
