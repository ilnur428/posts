<?php
declare(strict_types=1);

namespace Tests\Unit\Core;

use App\Core\Request;
use PHPUnit\Framework\TestCase;

final class RequestTest extends TestCase
{
    public function test_stores_method_and_path(): void
    {
        $req = new Request('GET', '/foo', [], [], []);
        $this->assertSame('GET', $req->method);
        $this->assertSame('/foo', $req->path);
    }

    public function test_input_reads_from_query(): void
    {
        $req = new Request('GET', '/', ['page' => '2'], [], []);
        $this->assertSame('2', $req->input('page'));
    }

    public function test_input_reads_from_post(): void
    {
        $req = new Request('POST', '/', [], ['name' => 'Alice'], []);
        $this->assertSame('Alice', $req->input('name'));
    }

    public function test_post_takes_priority_over_query(): void
    {
        $req = new Request('POST', '/', ['x' => 'from_query'], ['x' => 'from_post'], []);
        $this->assertSame('from_post', $req->input('x'));
    }

    public function test_input_returns_default_when_missing(): void
    {
        $req = new Request('GET', '/', [], [], []);
        $this->assertSame('default', $req->input('missing', 'default'));
    }

    public function test_input_returns_null_by_default(): void
    {
        $req = new Request('GET', '/', [], [], []);
        $this->assertNull($req->input('missing'));
    }

    public function test_from_globals_strips_trailing_slash(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI']    = '/category/tech/';
        $_GET = [];
        $_POST = [];

        $req = Request::fromGlobals();
        $this->assertSame('/category/tech', $req->path);
    }

    public function test_from_globals_keeps_root_slash(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI']    = '/';
        $_GET = [];
        $_POST = [];

        $req = Request::fromGlobals();
        $this->assertSame('/', $req->path);
    }

    public function test_from_globals_method_override(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REQUEST_URI']    = '/resource';
        $_GET  = [];
        $_POST = ['_method' => 'DELETE'];

        $req = Request::fromGlobals();
        $this->assertSame('DELETE', $req->method);
    }

    public function test_from_globals_uppercases_method(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'get';
        $_SERVER['REQUEST_URI']    = '/';
        $_GET = [];
        $_POST = [];

        $req = Request::fromGlobals();
        $this->assertSame('GET', $req->method);
    }
}
