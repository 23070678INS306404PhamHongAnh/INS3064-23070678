<?php
define('ROOT', dirname(__DIR__));
ini_set('display_errors', '0');
set_exception_handler(function (Throwable $e) {
    error_log($e->getMessage());
    if (defined('API_REQUEST') && API_REQUEST) {
        ApiController::error('Unable to complete request. Please try again.',500);
    }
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
Security::headers();
ini_set('session.use_strict_mode', '1');
session_name('INSw15');
session_set_cookie_params(cookieOptions());
session_start();
$route = trim($_GET['route'] ?? ($_SERVER['PATH_INFO'] ?? ''), '/');
define('API_REQUEST', str_starts_with($route, 'api/'));
if (in_array($_SERVER['REQUEST_METHOD'], ['POST','DELETE'], true)) {
    Csrf::validate();
}
if (API_REQUEST) {
    if (!Auth::check()) ApiController::error('Sign in again to continue.',401);
    (new Router())->api($route);
}
$authenticated = Auth::check();
if (in_array($route, ['login','register'], true)) {
    if ($authenticated) go('products');
} elseif (!$authenticated) {
    go('login');
}
$routes = [
    'POST logout' => [AuthController::class, 'logout'],
    'GET ' => [ProductController::class, 'index'],
    'POST products/search' => [ProductController::class, 'search'],
    'GET products/show' => [ProductController::class, 'show'],
];
foreach (['products'=>ProductController::class, 'categories'=>CategoryController::class] as $path=>$controller) {
    $routes["GET $path"] = [$controller, 'index'];
    foreach (['create','edit'] as $action) {
        $routes["GET $path/$action"] = $routes["POST $path/$action"] = [$controller, $action];
    }
    $routes["POST $path/delete"] = [$controller, 'delete'];
}
foreach (['GET','POST'] as $method) {
    $routes["$method login"] = [AuthController::class, 'login'];
    $routes["$method register"] = [AuthController::class, 'register'];
    $routes["$method profile"] = [UserController::class, 'profile'];
    $routes["$method change-password"] = [UserController::class, 'password'];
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
