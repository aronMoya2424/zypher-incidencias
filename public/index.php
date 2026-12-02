<?php
declare(strict_types=1);

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;

try {
    $root = dirname(__DIR__);
    $config = require $root . '/bootstrap.php';
    $settings = (require $root . '/config/database.php')($config);
    $database = new Database($settings);
    $router = new Router();
    (require $root . '/routes/web.php')($router);
    (require $root . '/routes/api.php')($router, $database);
    // Apache puede alojar el proyecto en una subcarpeta de htdocs.
    $basePath = PHP_SAPI === 'cli-server' ? '' : rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
    $router->dispatch(Request::fromServer($_SERVER, $basePath))->send();
} catch (Throwable $e) {
    error_log('Error de aplicación: ' . $e->getMessage());
    Response::json(['error' => 'Error interno del servidor.'], 500)->send();
}
