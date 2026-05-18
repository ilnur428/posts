<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\View;
use App\Repositories\CategoryRepository;
use App\Repositories\PostRepository;

final class HomeController extends AbstractController
{
    public function __construct(
        View $view,
        private readonly PostRepository $posts,
        private readonly CategoryRepository $categories,
    ) {
        parent::__construct($view);
    }

    public function index(Request $_request): string
    {
        $categories = $this->categories->findAllHavingPosts();

        foreach ($categories as &$category) {
            $category['posts'] = $this->posts->findLatestByCategoryId((int) $category['id'], 3);
        }
        unset($category);

        return $this->render('home.tpl', [
            'categories' => $categories,
        ]);
    }
}
