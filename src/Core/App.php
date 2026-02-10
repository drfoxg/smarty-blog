<?php

declare(strict_types=1);

namespace App\Core;

use App\Exceptions\NotFoundException;

class App
{
    private static ?self $instance = null;

    private Router $router;
    private View $view;
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
        self::$instance = $this;
    }

    public static function getInstance(): self
    {
        return self::$instance;
    }

    public function run(): void
    {
        try {
            $this->initDatabase();
            $this->initView();
            $this->initRouter();
            $this->router->dispatch();
        } catch (NotFoundException $e) {
            http_response_code(404);
            $this->view->display('errors/404.tpl');
        } catch (\Throwable $e) {
            $this->handleError($e);
        }
    }

    private function initDatabase(): void
    {
        Database::getInstance($this->config['db']);
    }

    private function initView(): void
    {
        $this->view = new View($this->config['base_path']);
    }

    private function initRouter(): void
    {
        $this->router = new Router();

        $routes = require $this->config['base_path'] . '/config/routes.php';

        foreach ($routes as $route) {
            $this->router->add($route[0], $route[1], $route[2]);
        }
    }

    private function handleError(\Throwable $e): void
    {
        if ($this->config['debug']) {
            echo '<pre>';
            echo "Error: {$e->getMessage()}\n";
            echo "File: {$e->getFile()}:{$e->getLine()}\n\n";
            echo $e->getTraceAsString();
            echo '</pre>';
        } else {
            http_response_code(500);
            echo 'Internal Server Error';
        }
    }

    public function getView(): View
    {
        return $this->view;
    }

    public function getConfig(string $key = null): mixed
    {
        if ($key === null) {
            return $this->config;
        }
        return $this->config[$key] ?? null;
    }
}
