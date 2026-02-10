<?php

declare(strict_types=1);

/**
 * Конфигурация приложения.
 * Значения из ENV-переменных с разумными дефолтами.
 */
return [
    'debug'     => (bool) ($_ENV['APP_DEBUG'] ?? true),
    'base_path' => dirname(__DIR__),

    'db' => [
        'host'     => $_ENV['DB_HOST']     ?? 'db',
        'port'     => $_ENV['DB_PORT']     ?? '3306',
        'database' => $_ENV['DB_DATABASE'] ?? 'blog',
        'username' => $_ENV['DB_USERNAME'] ?? 'blog_user',
        'password' => $_ENV['DB_PASSWORD'] ?? 'blog_password',
        'charset'  => 'utf8mb4',
    ],
];
