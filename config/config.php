<?php
declare(strict_types=1);

$dir = dirname(__DIR__);
$debug = (bool)($_ENV['APP_DEBUG'] ?? true);

return [
    'debug' => $debug,
    'site'  => [
        'name' => $_ENV['SITE_NAME'] ?? 'PHP Blog',
    ],
    'db' => [
        'host' => $_ENV['DB_HOST'] ?? '127.0.0.1',
        'port' => (int)($_ENV['DB_PORT'] ?? 3306),
        'name' => $_ENV['DB_NAME'] ?? 'blog',
        'user' => $_ENV['DB_USER'] ?? 'root',
        'pass' => $_ENV['DB_PASS'] ?? '',
    ],
    'view' => [
        'template_dir' => $dir . '/templates/',
        'compile_dir'  => $dir . '/var/templates_c/',
        'cache_dir'    => $dir . '/var/cache/',
        'config_dir'   => $dir . '/var/configs/',
        'debug'        => $debug,
    ],
];
