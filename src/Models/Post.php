<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Post extends Model
{
    protected string $table = 'posts';

    /**
     * Получить пост со списком категорий.
     */
    public function getWithCategories(int $id): ?array
    {
        $sql = "SELECT p.*,
                       GROUP_CONCAT(c.id)   AS category_ids,
                       GROUP_CONCAT(c.name) AS category_names
                FROM posts p
                LEFT JOIN post_categories pc ON p.id = pc.post_id
                LEFT JOIN categories c ON pc.category_id = c.id
                WHERE p.id = ?
                GROUP BY p.id";

        $row = $this->db->query($sql, [$id])->fetch();

        if (!$row) {
            return null;
        }

        $row['category_ids']   = $row['category_ids']   ? explode(',', $row['category_ids'])   : [];
        $row['category_names'] = $row['category_names'] ? explode(',', $row['category_names']) : [];

        return $row;
    }

    /**
     * Увеличить счётчик просмотров.
     */
    public function incrementViews(int $id): void
    {
        $this->db->query("UPDATE posts SET views = views + 1 WHERE id = ?", [$id]);
    }

    /**
     * Похожие статьи — из тех же категорий, исключая текущую.
     */
    public function getSimilarPosts(int $postId, array $categoryIds, int $limit = 3): array
    {
        if (empty($categoryIds)) {
            return $this->getLatest($limit);
        }

        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));

        $sql = "SELECT DISTINCT p.*
                FROM posts p
                INNER JOIN post_categories pc ON p.id = pc.post_id
                WHERE pc.category_id IN ({$placeholders})
                  AND p.id != ?
                ORDER BY p.created_at DESC
                LIMIT ?";

        $params = [...$categoryIds, $postId, $limit];

        return $this->db->query($sql, $params)->fetchAll();
    }

    /**
     * Последние N постов.
     */
    public function getLatest(int $limit = 10): array
    {
        return $this->db->query(
            "SELECT * FROM posts ORDER BY created_at DESC LIMIT ?",
            [$limit]
        )->fetchAll();
    }
}
