<?php
declare(strict_types=1);

namespace Tests\Unit\Core;

use App\Core\Request;
use App\Core\Router;
use PHPUnit\Framework\TestCase;

final class RouterTest extends TestCase
{
    private function request(string $method, string $path): Request
    {
        return new Request(method: $method, path: $path, query: [], post: [], server: []);
    }

    public function test_matches_simple_get_route(): void
    {
        $router = new Router();
        $router->get('/', fn($req) => 'home');

        $this->assertSame('home', $router->dispatch($this->request('GET', '/')));
    }

    public function test_matches_post_route(): void
    {
        $router = new Router();
        $router->post('/submit', fn($req) => 'submitted');

        $this->assertSame('submitted', $router->dispatch($this->request('POST', '/submit')));
    }

    public function test_extracts_single_param(): void
    {
        $router = new Router();
        $router->get('/post/{slug}', fn($req, $slug) => "post:$slug");

        $result = $router->dispatch($this->request('GET', '/post/hello-world'));
        $this->assertSame('post:hello-world', $result);
    }

    public function test_extracts_multiple_params(): void
    {
        $router = new Router();
        $router->get('/cat/{cat}/post/{slug}', fn($req, $cat, $slug) => "$cat/$slug");

        $result = $router->dispatch($this->request('GET', '/cat/tech/post/php-tips'));
        $this->assertSame('tech/php-tips', $result);
    }

    public function test_returns_not_found_for_unknown_path(): void
    {
        $router = new Router();
        $router->get('/', fn($req) => 'home');

        $result = $router->dispatch($this->request('GET', '/unknown'));
        $this->assertSame('Not Found', $result);
    }

    public function test_returns_method_not_allowed_for_wrong_method(): void
    {
        $router = new Router();
        $router->get('/api', fn($req) => 'ok');

        $result = $router->dispatch($this->request('POST', '/api'));
        $this->assertSame('Method Not Allowed', $result);
    }

    public function test_resolver_is_invoked_for_array_handler(): void
    {
        $router = new Router();
        $controller = new class {
            public function index(Request $req): string { return 'from controller'; }
        };

        $router->get('/', [get_class($controller), 'index']);
        $result = $router->dispatch($this->request('GET', '/'), fn($class) => $controller);

        $this->assertSame('from controller', $result);
    }

    public function test_resolver_passes_params_to_controller(): void
    {
        $router = new Router();
        $controller = new class {
            public function show(Request $req, string $slug): string { return "slug:$slug"; }
        };

        $router->get('/post/{slug}', [get_class($controller), 'show']);
        $result = $router->dispatch($this->request('GET', '/post/my-post'), fn($class) => $controller);

        $this->assertSame('slug:my-post', $result);
    }

    public function test_param_does_not_cross_slash(): void
    {
        $router = new Router();
        $router->get('/post/{slug}', fn($req, $slug) => $slug);

        $result = $router->dispatch($this->request('GET', '/post/a/b'));
        $this->assertSame('Not Found', $result);
    }

    public function test_routes_are_matched_in_order(): void
    {
        $router = new Router();
        $router->get('/about', fn($req) => 'first');
        $router->get('/about', fn($req) => 'second');

        $this->assertSame('first', $router->dispatch($this->request('GET', '/about')));
    }
}
