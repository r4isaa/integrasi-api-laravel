<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Services\BookSyncService;
use App\Jobs\SyncBooksJob;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Throwable;

class BookController extends Controller
{
    // Menampilkan semua data buku
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil ditampilkan.',
            'data' => Book::latest()->get(),
        ]);
    }

    // Menambahkan buku baru
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'external_id' => 'required|string|unique:books,external_id',
            'title' => 'required|string|max:255',
            'author_name' => 'nullable|array',
            'first_publish_year' => 'nullable|integer',
        ]);

        $validated['synced_at'] = now();

        $book = Book::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil ditambahkan.',
            'data' => $book,
        ], 201);
    }

    // Menampilkan detail buku
    public function show(Book $book): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail buku berhasil ditampilkan.',
            'data' => $book,
        ]);
    }

    // Mengubah data buku
    public function update(Request $request, Book $book): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'author_name' => 'sometimes|nullable|array',
            'first_publish_year' => 'sometimes|nullable|integer',
        ]);

        $validated['synced_at'] = now();

        $book->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil diperbarui.',
            'data' => $book->fresh(),
        ]);
    }

    // Menghapus buku
    public function destroy(Book $book): JsonResponse
    {
        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil dihapus.',
        ]);
    }

    // Sinkronisasi data dari Open Library
    public function sync(
        Request $request, 
        BookSyncService $syncService
    ): JsonResponse {
        $validated = $request->validate([
            'query' => 'required|string|max:255',
            'limit' => 'nullable|integer|min:1|max:100',
        ]);

        try {
            $log = $syncService->syncBooks(
                $validated['query'],
                $validated['limit'] ?? 20
            );

            return response()->json([
                'success' => true,
                'message' => 'Sinkronisasi buku berhasil.',
                'data' => $log,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sinkronisasi buku gagal.',
                'error' => $e->getMessage(),
            ], 502);
        }
    }

    // Sinkronisasi menggunakan Laravel Queue Job
    public function syncQueue(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'query' => 'required|string|max:255',
            'limit' => 'nullable|integer|min:1|max:100',
        ]);

        SyncBooksJob::dispatch(
            $validated['query'],
            $validated['limit'] ?? 20
        );

        return response()->json([
            'success' => true,
            'message' => 'Sinkronisasi buku berhasil dimasukkan ke antrean.',
            'data' => [
                'query' => $validated['query'],
                'limit' => $validated['limit'] ?? 20,
                'status' => 'queued',
            ],
        ], 202);
    }
}
