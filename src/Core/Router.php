<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<int, array{method: string, regex: string, params: string[], handler: callable|array}> */
    private array $routes = [];

    public function get(string $pattern, callable|array $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, callable|array $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    private function add(string $method, string $pattern, callable|array $handler): void
    {
        $params = [];
        $regex  = preg_replace_callback(
            '#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#',
            function ($m) use (&$params) {
                $params[] = $m[1];
                return '(?P<' . $m[1] . '>[^/]+)';
            },
            $pattern
        );

        $this->routes[] = [
            'method'  => $method,
            'regex'   => '#^' . $regex . '$#',
            'params'  => $params,
            'handler' => $handler,
        ];
    }

    public function dispatch(Request $request, ?callable $resolver = null): mixed
    {
        $pathMatchedButMethodNot = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $request->path, $matches)) {
                continue;
            }

            if ($route['method'] !== $request->method) {
                $pathMatchedButMethodNot = true;
                continue;
            }

            $args = [];
            foreach ($route['params'] as $name) {
                $args[$name] = $matches[$name];
            }

            return $this->invoke($route['handler'], $request, $args, $resolver);
        }

        if ($pathMatchedButMethodNot) {
            http_response_code(405);
            return 'Method Not Allowed';
        }

        http_response_code(404);
        return 'Not Found';
    }

    private function invoke(callable|array $handler, Request $request, array $args, ?callable $resolver): mixed
    {
        if (is_array($handler)) {
            [$class, $method] = $handler;
            $controller = $resolver ? $resolver($class) : new $class();
            return $controller->$method($request, ...array_values($args));
        }

        return $handler($request, ...array_values($args));
    }
}
