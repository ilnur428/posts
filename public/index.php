<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use App\Controllers\CategoryController;
use App\Controllers\HomeController;
use App\Controllers\PostController;
use App\Core\Container;
use App\Core\Request;
use App\Core\Router;

$config    = require __DIR__ . '/../config/config.php';
$container = new Container($config);
$router    = new Router();

$router->get('/',                [HomeController::class,     'index']);
$router->get('/post/{slug}',     [PostController::class,     'show']);
$router->get('/category/{slug}', [CategoryController::class, 'show']);

try {
    $output = $router->dispatch(
        Request::fromGlobals(),
        fn(string $class) => $container->make($class)
    );
    echo $output;
} catch (\Throwable $e) {
    http_response_code(500);
    if ($config['debug']) {
        echo '<pre>' . htmlspecialchars((string) $e) . '</pre>';
    } else {
        error_log((string) $e);
        echo 'Внутренняя ошибка сервера';
    }
}
