<?php

namespace App\Core;

class Controller
{
    protected function view(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require dirname(__DIR__) . '/Views/' . $template . '.php';
        $content = ob_get_clean();
        require dirname(__DIR__) . '/Views/layout.php';
    }

    protected function redirect(string $route): void
    {
        header('Location: index.php?route=' . urlencode($route));
        exit;
    }
}
