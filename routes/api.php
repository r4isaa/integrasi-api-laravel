<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;

Route::apiResource('books', BookController::class);

Route::post('/books/sync', [BookController::class, 'sync']);

Route::post('/books/sync-queue', [BookController::class, 'syncQueue']);