<?php
// src/Controllers/AbstractController.php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;

abstract class AbstractController
{
    public function __construct(protected readonly View $view) {}

    protected function render(string $template, array $data = []): string
    {
        return $this->view->render($template, $data);
    }

    protected function notFound(string $message = 'Страница не найдена'): string
    {
        http_response_code(404);
        return $this->view->render('errors/404.tpl', ['message' => $message]);
    }

    protected function redirect(string $url, int $status = 302): string
    {
        http_response_code($status);
        header("Location: $url");
        return '';
    }
}