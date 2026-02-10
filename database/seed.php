<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../config/app.php';

echo "=== Запуск сидинга базы данных ===\n\n";

try {
    // Создание таблиц из schema.sql
    $db = App\Core\Database::getInstance($config['db']);

    $schemaFile = __DIR__ . '/sql/schema.sql';

    if (file_exists($schemaFile)) {
        $sql = file_get_contents($schemaFile);
        // Удаляем CREATE DATABASE / USE — БД уже должна существовать
        $sql = preg_replace('/^CREATE DATABASE.*?;\s*/mi', '', $sql);
        $sql = preg_replace('/^USE\s+\w+;\s*/mi', '', $sql);

        $pdo = $db->getConnection();
        $pdo->exec($sql);
        echo "Таблицы созданы\n\n";
    }

    // Запуск сидинга
    $seeder = new Database\Seeders\DatabaseSeeder();
    $seeder->run();

} catch (Throwable $e) {
    echo "Ошибка: {$e->getMessage()}\n";
    echo "   Файл: {$e->getFile()}:{$e->getLine()}\n";
    exit(1);
}
