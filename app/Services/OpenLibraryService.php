<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use RuntimeException;
  
class OpenLibraryService
{
    protected string $baseUrl = 'https://openlibrary.org';

    public function searchBooks(string $query, int $limit = 20): array
    {
        $maxAttempts = 3;
        $lastError = null;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'T3-Integrasi-API/1.0 (Student Project)',
                ])
                    ->timeout(20)
                    ->get($this->baseUrl . '/search.json', [
                        'q' => $query,
                        'limit' => $limit,
                    ]);

                // Menangani HTTP 429 dan server error
                if ($response->status() === 429 || $response->serverError()) {
                    $lastError = 'Open Library memberikan HTTP '
                        . $response->status();

                    if ($attempt < $maxAttempts) {
                        $retryAfter = $response->header('Retry-After');

                        $delay = is_numeric($retryAfter)
                            ? min((int) $retryAfter, 10)
                            : (2 ** ($attempt - 1));

                        sleep($delay);
                        continue;
                    }

                    throw new RuntimeException(
                        $lastError . ' setelah 3 percobaan.'
                    );
                }

                // Menangani HTTP error lainnya
                if ($response->failed()) {
                    throw new RuntimeException(
                        'Gagal mengambil data Open Library. HTTP Status: '
                        . $response->status()
                    );
                }

                $data = $response->json();

                if (!is_array($data)) {
                    throw new RuntimeException(
                        'Respons Open Library bukan JSON yang valid.'
                    );
                }

                return $data;

            } catch (ConnectionException $e) {
                $lastError = 'Koneksi Open Library gagal: '
                    . $e->getMessage();

                if ($attempt < $maxAttempts) {
                    sleep(2 ** ($attempt - 1));
                    continue;
                }

            } catch (RuntimeException $e) {
                throw $e;
            }
        }

        throw new RuntimeException(
            $lastError ?? 'Gagal mengakses Open Library setelah 3 percobaan.'
        );
    }
}
