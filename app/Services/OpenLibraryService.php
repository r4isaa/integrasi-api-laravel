<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class OpenLibraryService
{
    protected string $baseUrl = 'https://openlibrary.org';

    public function searchBooks(string $query, int $limit = 20): array
    {
        $maxAttempts = 3;
        $attempt = 0;

        while ($attempt < $maxAttempts) {
            $attempt++;

            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'T3-Integrasi-API/1.0 (Student Project)',
                ])
                    ->timeout(20)
                    ->get($this->baseUrl . '/search.json', [
                        'q' => $query,
                        'limit' => $limit,
                    ]);

                // Jika terkena HTTP 429, tunggu sebelum mencoba kembali
                if ($response->status() === 429) {
                    if ($attempt >= $maxAttempts) {
                        throw new RuntimeException(
                            'Open Library membatasi permintaan. HTTP 429 setelah 3 percobaan.'
                        );
                    }

                    // Exponential backoff: 1 detik, lalu 2 detik
                    sleep(2 ** ($attempt - 1));

                    continue;
                }

                // Menangani HTTP error lainnya
                if ($response->failed()) {
                    throw new RuntimeException(
                        'Gagal mengambil data Open Library. HTTP Status: '
                        . $response->status()
                    );
                }

                return $response->json();

            } catch (Throwable $e) {
                throw new RuntimeException(
                    'Kesalahan saat mengakses Open Library: ' . $e->getMessage(),
                    0,
                    $e
                );
            }
        }

        throw new RuntimeException(
            'Gagal mengambil data Open Library setelah beberapa percobaan.'
        );
    }
}