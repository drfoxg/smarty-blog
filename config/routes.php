<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\CategoryController;
use App\Controllers\PostController;

/**
 * Маршруты: [pattern, controller_class, action]
 */
return [
    ['/',                 HomeController::class,     'index'],
    ['/category/{id:\d+}', CategoryController::class, 'show'],
    ['/post/{id:\d+}',     PostController::class,     'show'],
];
