<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Pagination;
use App\Core\Request;
use App\Core\View;
use App\Repositories\CategoryRepository;
use App\Repositories\PostRepository;

final class CategoryController extends AbstractController
{
    private const PER_PAGE = 9;

    public function __construct(
        View $view,
        private readonly PostRepository $posts,
        private readonly CategoryRepository $categories,
    ) {
        parent::__construct($view);
    }

    public function show(Request $request, string $slug): string
    {
        $category = $this->categories->findBySlug($slug);

        if ($category === null) {
            return $this->notFound("Категория «{$slug}» не найдена");
        }

        $sort = $request->input('sort', 'date');
        if (!in_array($sort, ['date', 'views'], true)) {
            $sort = 'date';
        }

        $page  = max(1, (int) $request->input('page', 1));
        $total = $this->posts->countByCategory($slug);
        $posts = $this->posts->findByCategory($slug, $sort, $page, self::PER_PAGE);

        return $this->render('category.tpl', [
            'category'   => $category,
            'posts'      => $posts,
            'sort'       => $sort,
            'pagination' => new Pagination($total, self::PER_PAGE, $page),
        ]);
    }
}
