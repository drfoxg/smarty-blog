<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;

class HomeController extends Controller
{
    public function index(): void
    {
        $categoryModel = new Category();
        $categories = $categoryModel->getWithPostCount();

        foreach ($categories as &$category) {
            $category['latest_posts'] = $categoryModel->getLatestPosts((int) $category['id'], 3);
        }
        unset($category);

        $this->render('pages/home.tpl', [
            'categories'       => $categories,
            'meta_title'       => 'Главная — Блог',
            'meta_description' => 'Простой блог на PHP с Smarty и MySQL',
        ]);
    }
}
