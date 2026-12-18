<?php
final class Router
{
    public function api(string $route): void
    {
        $api = new ApiController();
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method === 'GET' && $route === 'api/categories') $api->categories();
        if ($route === 'api/products') {
            if ($method === 'GET') $api->products();
            if ($method === 'POST') $api->create();
        }
        if ($method === 'DELETE' && preg_match('~^api/products/([1-9][0-9]*)$~D', $route, $matches)) {
            $api->remove((int)$matches[1]);
        }
        ApiController::error('Unknown endpoint or method.', 404);
    }

    public function dispatch(array $routes): void
    {
        $route = trim($_GET['route'] ?? '', '/');
        $key = $_SERVER['REQUEST_METHOD'] . ' ' . $route;
        if (!isset($routes[$key])) {
            http_response_code(404);
            exit('Page not found.');
        }
        [$controller, $action] = $routes[$key];
        (new $controller())->$action();
    }
}
