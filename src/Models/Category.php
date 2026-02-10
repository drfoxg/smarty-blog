<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Category extends Model
{
    protected string $table = 'categories';

    /**
     * Категории, в которых есть хотя бы одна статья, с количеством статей.
     */
    public function getWithPostCount(): array
    {
        $sql = "SELECT c.*, COUNT(pc.post_id) AS post_count
                FROM categories c
                INNER JOIN post_categories pc ON c.id = pc.category_id
                GROUP BY c.id
                HAVING post_count > 0
                ORDER BY c.name";

        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Последние N постов категории.
     */
    public function getLatestPosts(int $categoryId, int $limit = 3): array
    {
        $sql = "SELECT p.*
                FROM posts p
                INNER JOIN post_categories pc ON p.id = pc.post_id
                WHERE pc.category_id = ?
                ORDER BY p.created_at DESC
                LIMIT ?";

        return $this->db->query($sql, [$categoryId, $limit])->fetchAll();
    }

    /**
     * Посты категории с сортировкой и пагинацией.
     */
    public function getPosts(int $categoryId, string $sort, int $limit, int $offset): array
    {
        $orderBy = $sort === 'views' ? 'p.views DESC' : 'p.created_at DESC';

        $sql = "SELECT p.*
                FROM posts p
                INNER JOIN post_categories pc ON p.id = pc.post_id
                WHERE pc.category_id = ?
                ORDER BY {$orderBy}
                LIMIT ? OFFSET ?";

        return $this->db->query($sql, [$categoryId, $limit, $offset])->fetchAll();
    }

    /**
     * Общее количество постов в категории.
     */
    public function getPostCount(int $categoryId): int
    {
        $sql = "SELECT COUNT(*) AS cnt FROM post_categories WHERE category_id = ?";
        return (int) $this->db->query($sql, [$categoryId])->fetch()['cnt'];
    }
}
