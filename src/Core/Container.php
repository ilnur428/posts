<?php
declare(strict_types=1);

namespace App\Core;

use App\Controllers\CategoryController;
use App\Controllers\HomeController;
use App\Controllers\PostController;
use App\Repositories\CategoryRepository;
use App\Repositories\PostRepository;
use PDO;

final class Container
{
    private array $instances = [];

    public function __construct(private readonly array $config) {}

    public function make(string $class): object
    {
        return match ($class) {
            HomeController::class     => $this->homeController(),
            PostController::class     => $this->postController(),
            CategoryController::class => $this->categoryController(),
            default                   => throw new \InvalidArgumentException("Cannot resolve $class"),
        };
    }

    public function pdo(): PDO
    {
        if (!isset($this->instances['pdo'])) {
            $cfg = $this->config['db'];
            $dsn = "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['name']};charset=utf8mb4";
            $this->instances['pdo'] = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return $this->instances['pdo'];
    }

    public function view(): View
    {
        if (!isset($this->instances['view'])) {
            $this->instances['view'] = new View($this->config['view']);
            $this->instances['view']->assign('siteName', $this->config['site']['name'] ?? 'PHP Blog');
            $this->instances['view']->assign('allCategories', $this->categoryRepository()->findAll());
        }
        return $this->instances['view'];
    }

    public function postRepository(): PostRepository
    {
        return $this->instances['postRepo'] ??= new PostRepository($this->pdo());
    }

    public function categoryRepository(): CategoryRepository
    {
        return $this->instances['catRepo'] ??= new CategoryRepository($this->pdo());
    }

    public function homeController(): HomeController
    {
        return new HomeController($this->view(), $this->postRepository(), $this->categoryRepository());
    }

    public function postController(): PostController
    {
        return new PostController($this->view(), $this->postRepository());
    }

    public function categoryController(): CategoryController
    {
        return new CategoryController($this->view(), $this->postRepository(), $this->categoryRepository());
    }
}
