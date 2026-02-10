<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Helpers\Pagination;
use App\Exceptions\NotFoundException;

class CategoryController extends Controller
{
    private const PER_PAGE = 6;
    private const ALLOWED_SORTS = ['created_at', 'views'];

    public function show(string $id): void
    {
        $categoryModel = new Category();
        $category = $categoryModel->find((int) $id);

        if (!$category) {
            throw new NotFoundException();
        }

        $sort    = $this->getSort();
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $total   = $categoryModel->getPostCount((int) $id);

        $pagination = new Pagination($total, self::PER_PAGE, $page);

        $posts = $categoryModel->getPosts(
            (int) $id,
            $sort,
            self::PER_PAGE,
            $pagination->getOffset()
        );

        $this->render('pages/category.tpl', [
            'category'         => $category,
            'posts'            => $posts,
            'sort'             => $sort,
            'pagination'       => $pagination->toArray(),
            'meta_title'       => $category['name'] . ' — Блог',
            'meta_description' => $category['description'] ?? '',
        ]);
    }

    private function getSort(): string
    {
        $sort = $_GET['sort'] ?? 'created_at';
        return in_array($sort, self::ALLOWED_SORTS, true) ? $sort : 'created_at';
    }
}
