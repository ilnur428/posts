<?php
declare(strict_types=1);

namespace App\Core;

final class Pagination
{
    public readonly int $totalPages;

    public function __construct(
        public readonly int $total,
        public readonly int $perPage,
        public readonly int $currentPage,
    ) {
        $this->totalPages = $perPage > 0 ? (int) ceil($total / $perPage) : 1;
    }

    public function hasPrev(): bool { return $this->currentPage > 1; }
    public function hasNext(): bool { return $this->currentPage < $this->totalPages; }
    public function prevPage(): int  { return $this->currentPage - 1; }
    public function nextPage(): int  { return $this->currentPage + 1; }

    public function pages(): array
    {
        $range = [];
        $start = max(1, $this->currentPage - 2);
        $end   = min($this->totalPages, $this->currentPage + 2);
        for ($i = $start; $i <= $end; $i++) {
            $range[] = $i;
        }
        return $range;
    }
}
