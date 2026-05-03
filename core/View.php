<?php

declare(strict_types=1);

namespace Core;

class View
{
    public static function render(string $view, array $data = [], string $layout = 'main'): void
    {
        $viewPath = dirname(__DIR__) . '/views/' . $view . '.php';
        $layoutPath = dirname(__DIR__) . '/views/layouts/' . $layout . '.php';

        if (! file_exists($viewPath)) {
            http_response_code(500);
            exit('View not found: ' . $view);
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        require $layoutPath;
    }
}
