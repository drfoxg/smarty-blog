<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function render(string $template, array $data = [], int $code = 200): void
    {
        http_response_code($code);
        App::getInstance()->getView()->display($template, $data);
    }
}
