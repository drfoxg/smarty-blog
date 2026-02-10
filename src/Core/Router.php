<?php

declare(strict_types=1);

namespace App\Core;

use App\Exceptions\NotFoundException;

class Router
{
    private array $routes = [];

    public function add(string $pattern, string $controller, string $action): self
    {
        $this->routes[] = [
            'pattern'    => $this->compilePattern($pattern),
            'controller' => $controller,
            'action'     => $action,
        ];

        return $this;
    }

    public function dispatch(): void
    {
        $uri = $this->getUri();

        foreach ($this->routes as $route) {
            if (preg_match($route['pattern'], $uri, $matches)) {
                $args = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                $controllerClass = $route['controller'];

                if (!class_exists($controllerClass)) {
                    throw new NotFoundException("Контроллер {$controllerClass} не найден");
                }

                $controller = new $controllerClass();
                $action = $route['action'];

                if (!method_exists($controller, $action)) {
                    throw new NotFoundException("Метод {$action} не найден");
                }

                $controller->$action(...array_values($args));
                return;
            }
        }

        throw new NotFoundException();
    }

    private function compilePattern(string $pattern): string
    {
        $regex = preg_replace_callback('/\{(\w+)(?::([^}]+))?\}/', function ($m) {
            $name    = $m[1];
            $regexp  = $m[2] ?? '[^/]+';
            return "(?P<{$name}>{$regexp})";
        }, $pattern);

        return '#^' . $regex . '$#';
    }

    private function getUri(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        return '/' . trim($uri, '/');
    }
}
