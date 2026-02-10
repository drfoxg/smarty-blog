<?php

declare(strict_types=1);

namespace Database\Seeders;

use Faker\Factory;
use Faker\Generator;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $this->truncate('post_categories');
        $this->truncate('posts');

        $faker = Factory::create('ru_RU');

        $categoryIds = array_column(
            $this->db->query("SELECT id FROM categories")->fetchAll(),
            'id'
        );

        if (empty($categoryIds)) {
            echo "Нет категорий. Сначала запустите CategorySeeder.\n";
            return;
        }

        $total = 50;

        for ($i = 1; $i <= $total; $i++) {
            $this->db->query(
                "INSERT INTO posts (title, description, content, views, image, created_at)
                 VALUES (?, ?, ?, ?, ?, ?)",
                [
                    $faker->sentence(6),
                    $faker->paragraph(2),
                    $this->generateContent($faker),
                    $faker->numberBetween(0, 1000),
                    'https://picsum.photos/seed/' . $i . '/800/400',
                    $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d H:i:s'),
                ]
            );

            $postId = $this->db->lastInsertId();

            // Привязка к 1–3 случайным категориям
            $selected = $faker->randomElements($categoryIds, $faker->numberBetween(1, 3));

            foreach ($selected as $catId) {
                $this->db->query(
                    "INSERT INTO post_categories (post_id, category_id) VALUES (?, ?)",
                    [(int) $postId, (int) $catId]
                );
            }

            if ($i % 10 === 0) {
                echo "⏳ Создано {$i}/{$total} постов\n";
            }
        }

        echo "Создано {$total} постов\n";
    }

    private function generateContent(Generator $faker): string
    {
        $parts = [];

        for ($i = 0; $i < $faker->numberBetween(3, 6); $i++) {
            if ($i > 0 && $i % 2 === 0) {
                $parts[] = '<h3>' . $faker->sentence(4) . '</h3>';
            }
            $parts[] = '<p>' . $faker->paragraph(8) . '</p>';
        }

        return implode("\n\n", $parts);
    }
}
