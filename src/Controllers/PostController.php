<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;
use App\Exceptions\NotFoundException;

class PostController extends Controller
{
    public function show(string $id): void
    {
        $postModel = new Post();
        $post = $postModel->getWithCategories((int) $id);

        if (!$post) {
            throw new NotFoundException();
        }

        $postModel->incrementViews((int) $id);

        $similarPosts = $postModel->getSimilarPosts(
            (int) $id,
            array_map('intval', $post['category_ids']),
            3
        );

        $this->render('pages/post.tpl', [
            'post'             => $post,
            'similarPosts'     => $similarPosts,
            'meta_title'       => $post['title'] . ' — Блог',
            'meta_description' => $post['description'] ?? '',
        ]);
    }
}
