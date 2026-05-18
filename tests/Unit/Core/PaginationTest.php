<?php
declare(strict_types=1);

namespace Tests\Unit\Core;

use App\Core\Pagination;
use PHPUnit\Framework\TestCase;

final class PaginationTest extends TestCase
{
    public function test_total_pages_rounds_up(): void
    {
        $p = new Pagination(total: 25, perPage: 9, currentPage: 1);
        $this->assertSame(3, $p->totalPages);
    }

    public function test_total_pages_exact_fit(): void
    {
        $p = new Pagination(total: 9, perPage: 9, currentPage: 1);
        $this->assertSame(1, $p->totalPages);
    }

    public function test_total_pages_zero_total(): void
    {
        $p = new Pagination(total: 0, perPage: 9, currentPage: 1);
        $this->assertSame(1, $p->totalPages);
    }

    public function test_no_prev_on_first_page(): void
    {
        $p = new Pagination(total: 50, perPage: 9, currentPage: 1);
        $this->assertFalse($p->hasPrev());
    }

    public function test_has_prev_after_first_page(): void
    {
        $p = new Pagination(total: 50, perPage: 9, currentPage: 2);
        $this->assertTrue($p->hasPrev());
    }

    public function test_no_next_on_last_page(): void
    {
        $p = new Pagination(total: 27, perPage: 9, currentPage: 3);
        $this->assertFalse($p->hasNext());
    }

    public function test_has_next_before_last_page(): void
    {
        $p = new Pagination(total: 27, perPage: 9, currentPage: 2);
        $this->assertTrue($p->hasNext());
    }

    public function test_prev_page_number(): void
    {
        $p = new Pagination(total: 50, perPage: 9, currentPage: 3);
        $this->assertSame(2, $p->prevPage());
    }

    public function test_next_page_number(): void
    {
        $p = new Pagination(total: 50, perPage: 9, currentPage: 3);
        $this->assertSame(4, $p->nextPage());
    }

    public function test_pages_range_at_start(): void
    {
        $p = new Pagination(total: 100, perPage: 9, currentPage: 1);
        $this->assertSame([1, 2, 3], $p->pages());
    }

    public function test_pages_range_centered(): void
    {
        $p = new Pagination(total: 100, perPage: 9, currentPage: 6);
        $this->assertSame([4, 5, 6, 7, 8], $p->pages());
    }

    public function test_pages_range_at_end(): void
    {
        $p = new Pagination(total: 100, perPage: 9, currentPage: 12);
        $this->assertSame([10, 11, 12], $p->pages());
    }

    public function test_single_page(): void
    {
        $p = new Pagination(total: 5, perPage: 9, currentPage: 1);
        $this->assertSame(1, $p->totalPages);
        $this->assertFalse($p->hasPrev());
        $this->assertFalse($p->hasNext());
    }
}
