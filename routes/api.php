 <?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;

// Sinkronisasi buku dari Open Library
Route::post('/books/sync', [BookController::class, 'sync']);

// CRUD data buku
Route::apiResource('books', BookController::class);
