# Блог на PHP + Smarty + MySQL

Простой блог без фреймворков с чистой архитектурой.

## Стек

- PHP 8.1+, PDO/MySQL
- Smarty 5 (шаблонизатор)
- SCSS → CSS
- Docker (Apache + MySQL + phpMyAdmin)

## Быстрый старт (Docker)

```bash
# Запуск контейнеров
docker-compose up -d --build

# Сидинг данных (после запуска БД)
docker-compose exec web php database/seed.php

# Открыть в браузере
# Блог:        http://localhost:8080
# phpMyAdmin:  http://localhost:8081
```

## Локальный запуск (без Docker)

```bash
composer install

# Создать БД и таблицы (MySQL должен быть запущен)
mysql -u root < database/sql/schema.sql

# Настроить переменные окружения
export DB_HOST=localhost DB_DATABASE=blog DB_USERNAME=root DB_PASSWORD=

# Сидинг
php database/seed.php

# Dev-сервер
php -S localhost:8080 -t public
```

## SCSS

```bash
npm install
npm run dev       # однократная сборка
npm run watch     # отслеживание изменений
npm run build     # production (minified)
```

## Структура проекта

```
config/     Конфигурация (app.php, routes.php)
database/   Сидеры (CategorySeeder, PostSeeder), SQL-схема, CLI-скрипт сидинга
public/     Document root (index.php, css, js, ядро проекта)
storage/    Кеш, логи, сессии
templates/  Smarty-шаблоны
docker-compose.yml
Dockerfile
composer.json
```

## Маршруты

| Метод | URL              | Контроллер         | Описание           |
| ----- | ---------------- | ------------------ | ------------------ |
| GET   | `/`              | HomeController     | Главная страница   |
| GET   | `/category/{id}` | CategoryController | Страница категории |
| GET   | `/post/{id}`     | PostController     | Страница статьи    |
