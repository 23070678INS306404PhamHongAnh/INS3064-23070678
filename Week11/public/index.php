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
session_name('INSWeek11');
session_start();
require ROOT . '/app/helpers.php';
(new Router())->dispatch([
    'GET ' => [ContactController::class, 'index'],
    'GET create' => [ContactController::class, 'create'],
    'POST store' => [ContactController::class, 'store'],
    'GET edit' => [ContactController::class, 'edit'],
    'POST update' => [ContactController::class, 'update'],
    'GET delete' => [ContactController::class, 'delete'],
    'POST delete' => [ContactController::class, 'delete'],
]);
