<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\View;
use App\Repositories\PostRepository;

final class PostController extends AbstractController
{
    public function __construct(
        View $view,
        private readonly PostRepository $posts,
    ) {
        parent::__construct($view);
    }

    public function show(Request $request, string $slug): string
    {
        $post = $this->posts->findBySlug($slug);

        if ($post === null) {
            return $this->notFound("Статья «{$slug}» не найдена");
        }

        $this->posts->incrementViews((int) $post['id']);

        return $this->render('post.tpl', [
            'post'    => $post,
            'similar' => $this->posts->findSimilar((int) $post['id'], 3),
        ]);
    }
}
