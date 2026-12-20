<?php

namespace App\Services;

use App\Models\Book;
use App\Models\SyncLog;
use Illuminate\Support\Facades\DB;
use Throwable;

class BookSyncService
{
    public function __construct(
        protected OpenLibraryService $openLibrary
    ) {}

    public function syncBooks(string $query, int $limit = 20): SyncLog
    {
        // Membuat catatan awal sinkronisasi
        $log = SyncLog::create([
            'started_at' => now(),
        ]);

        try {
            // Mengambil data dari Open Library
            $response = $this->openLibrary->searchBooks($query, $limit);

            $books = $response['docs'] ?? [];
            $syncTime = now();

            // Menyimpan data menggunakan database transaction
            $totals = DB::transaction(function () use ($books, $syncTime) {
                $inserted = 0;
                $updated = 0;

                foreach ($books as $item) {
                    if (empty($item['key']) || empty($item['title'])) {
                        continue;
                    }

                    $externalId = $item['key'];

                    $book = Book::where('external_id', $externalId)
                        ->lockForUpdate()
                        ->first();

                    $data = [
                        'title' => $item['title'],
                        'author_name' => $item['author_name'] ?? null,
                        'first_publish_year' => $item['first_publish_year'] ?? null,
                        'synced_at' => $syncTime,
                    ];

                    if (!$book) {
                        Book::create(array_merge($data, [
                            'external_id' => $externalId,
                        ]));

                        $inserted++;
                    } elseif (
                        !$book->synced_at ||
                        $syncTime->greaterThan($book->synced_at)
                    ) {
                        $book->update($data);
                        $updated++;
                    }
                }

                return [
                    'inserted' => $inserted,
                    'updated' => $updated,
                ];
            });

            // Memperbarui catatan sinkronisasi
            $log->update([
                'finished_at' => now(),
                'total_fetched' => count($books),
                'total_inserted' => $totals['inserted'],
                'total_updated' => $totals['updated'],
            ]);

            return $log->fresh();

        } catch (Throwable $e) {
            // Mencatat error jika sinkronisasi gagal
            $log->update([
                'finished_at' => now(),
                'error_message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
