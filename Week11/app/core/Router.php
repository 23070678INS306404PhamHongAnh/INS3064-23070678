<?php
final class Router
{
    public function dispatch(array $routes): void
    {
        $route = trim($_GET['route'] ?? '', '/');
        $route = preg_replace('~^contacts/~', '', $route);
        $key = $_SERVER['REQUEST_METHOD'] . ' ' . $route;
        if (!isset($routes[$key])) {
            http_response_code(404);
            exit('Page not found.');
        }
        [$controller, $action] = $routes[$key];
        (new $controller())->$action();
    }
}
