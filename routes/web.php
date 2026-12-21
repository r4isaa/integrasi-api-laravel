<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Book;

// Halaman utama Laravel
Route::get('/', function () {
    return view('welcome');
});

// Menampilkan daftar buku
Route::get('/books', function () {
    $books = Book::latest()->get();

    return view('books.index', compact('books'));
})->name('web.books.index');

// Menambahkan buku
Route::post('/books', function (Request $request) {
    $validated = $request->validate([
        'external_id' => 'required|string|unique:books,external_id',
        'title' => 'required|string|max:255',
        'author_name' => 'nullable|string',
        'first_publish_year' => 'nullable|integer',
    ]);

    $validated['author_name'] = $request->filled('author_name')
        ? array_map('trim', explode(',', $request->author_name))
        : null;

    $validated['synced_at'] = now();

    Book::create($validated);

    return redirect()->route('web.books.index')
        ->with('success', 'Buku berhasil ditambahkan.');
})->name('web.books.store');

// Memperbarui buku
Route::put('/books/{book}', function (Request $request, Book $book) {
    $validated = $request->validate([
        'external_id' => [
            'required',
            'string',
            Rule::unique('books', 'external_id')->ignore($book->id),
        ],
        'title' => 'required|string|max:255',
        'author_name' => 'nullable|string',
        'first_publish_year' => 'nullable|integer',
    ]);

    $validated['author_name'] = $request->filled('author_name')
        ? array_map('trim', explode(',', $request->author_name))
        : null;

    $validated['synced_at'] = now();

    $book->update($validated);

    return redirect()->route('web.books.index')
        ->with('success', 'Buku berhasil diperbarui.');
})->name('web.books.update');

// Menghapus buku
Route::delete('/books/{book}', function (Book $book) {
    $book->delete();

    return redirect()->route('web.books.index')
        ->with('success', 'Buku berhasil dihapus.');
})->name('web.books.destroy');
