<?php

declare(strict_types=1);

namespace App\Core;

use Smarty\Smarty;

class View
{
    private Smarty $smarty;

    public function __construct(string $basePath)
    {
        $this->smarty = new Smarty();

        $this->smarty->setTemplateDir($basePath . '/templates');
        $this->smarty->setCompileDir($basePath . '/templates_c');
        $this->smarty->setCacheDir($basePath . '/storage/cache/smarty');

        $this->smarty->caching = false;
        $this->smarty->debugging = false;
    }

    public function display(string $template, array $data = []): void
    {
        foreach ($data as $key => $value) {
            $this->smarty->assign($key, $value);
        }

        $this->smarty->display($template);
    }
}
