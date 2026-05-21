<?php

namespace App\Core;

class Router
{
    public static function dispatch(string $route): void
    {
        $parts = explode('/', trim($route, '/'));
        $controllerName = ucfirst($parts[0] ?? 'home') . 'Controller';
        $action = $parts[1] ?? 'index';

        $class = 'App\\Controllers\\' . $controllerName;

        if (!class_exists($class)) {
            http_response_code(404);
            echo 'Ruta no encontrada';
            return;
        }

        $controller = new $class();
        if (!method_exists($controller, $action)) {
            http_response_code(404);
            echo 'Acción no encontrada';
            return;
        }

        $controller->$action();
    }
}
