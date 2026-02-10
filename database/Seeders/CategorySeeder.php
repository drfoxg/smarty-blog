<?php

declare(strict_types=1);

namespace Database\Seeders;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $this->truncate('post_categories');
        $this->truncate('categories');

        $categories = [
            ['Программирование', 'Статьи о программировании, алгоритмах и лучших практиках разработки'],
            ['Дизайн',           'Всё о веб-дизайне, UX/UI и графическом дизайне'],
            ['Маркетинг',        'Digital-маркетинг, SEO, SMM и продвижение'],
            ['Бизнес',           'Стартапы, управление проектами и предпринимательство'],
            ['Технологии',       'Новости и обзоры современных технологий'],
            ['Карьера',          'Развитие карьеры в IT и смежных областях'],
            ['Образование',      'Обучение, курсы и саморазвитие'],
            ['Разработка игр',   'Создание игр, геймдизайн и игровые движки'],
            ['Мобильная разработка', 'Создание приложений для iOS и Android'],
            ['DevOps',           'Администрирование, развёртывание и автоматизация'],
        ];

        foreach ($categories as [$name, $desc]) {
            $this->db->query(
                "INSERT INTO categories (name, description) VALUES (?, ?)",
                [$name, $desc]
            );
        }

        echo "Создано " . count($categories) . " категорий\n";
    }
}
