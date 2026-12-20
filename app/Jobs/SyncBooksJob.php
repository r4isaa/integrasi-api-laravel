<?php

namespace App\Jobs;

use App\Services\BookSyncService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncBooksJob implements ShouldQueue
{
    use Queueable;

    protected string $query;
    protected int $limit;

    public function __construct(string $query, int $limit = 20)
    {
        $this->query = $query;
        $this->limit = $limit;
    }

    public function handle(BookSyncService $bookSyncService): void
    {
        $bookSyncService->syncBooks(
            $this->query,
            $this->limit
        );
    }
}
