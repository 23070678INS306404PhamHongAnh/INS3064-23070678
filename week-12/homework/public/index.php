<?php
define('ROOT', dirname(__DIR__));
ini_set('display_errors', '0');
set_exception_handler(function (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Unable to complete the request. Check the server log and database setup.');
});
spl_autoload_register(function (string $class) {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $path = ROOT . "/app/$dir/$class.php";
        if (is_file($path)) {
            require $path;
            return;
        }
    }
});
session_name('INSWeek12');
session_set_cookie_params(cookieOptions());
session_start();
$routes = [
    'GET ' => [ProductController::class, 'index'],
    'GET products/show' => [ProductController::class, 'show'],
];
foreach (['products'=>ProductController::class, 'categories'=>CategoryController::class] as $path=>$controller) {
    $routes["GET $path"] = [$controller, 'index'];
    foreach (['create','edit'] as $action) {
        $routes["GET $path/$action"] = $routes["POST $path/$action"] = [$controller, $action];
    }
    $routes["POST $path/delete"] = [$controller, 'delete'];
}
(new Router())->dispatch($routes);

function cookieOptions(): array
{
    return [
        'path' => rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'])), '/') . '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true, 'samesite' => 'Lax',
    ];
}

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function render(string $template, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    require ROOT . '/app/views/layout.php';
}

function go(string $route, string $message = ''): void
{
    if ($message !== '') $_SESSION['flash'] = $message;
    header("Location: index.php?route=$route", true, 303);
    exit;
}

function missing(): void
{
    http_response_code(404);
    exit('Record not found.');
}
