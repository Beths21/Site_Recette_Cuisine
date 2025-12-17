<?php

namespace App;

class Router
{
    private $controllerNamespace = '\\App\\Controllers\\';
    private $defaultController = 'RecetteController';
    private $defaultAction = 'index';

    public function dispatch(): void
    {
        $action = $_GET['action'] ?? $this->defaultAction;
        $controllerName = $_GET['controller'] ?? $this->defaultController;
        $controllerClass = $this->controllerNamespace . $controllerName;

        if (!class_exists($controllerClass)) {
            http_response_code(404);
            echo "404 - Controller not found";
            return;
        }

        $controller = new $controllerClass();
        $method = $action;

        if (!method_exists($controller, $method)) {
            http_response_code(404);
            echo "404 - Page introuvable";
            return;
        }

        // Build call params from method signature using $_GET values (name-based)
        $reflection = new \ReflectionMethod($controller, $method);
        $params = [];
        foreach ($reflection->getParameters() as $param) {
            $name = $param->getName();
            $value = $_GET[$name] ?? null;
            $params[] = $value;
        }

        call_user_func_array([$controller, $method], $params);
    }
}
