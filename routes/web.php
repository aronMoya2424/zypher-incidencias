<?php
declare(strict_types=1);

use App\Core\Router;
use App\Controllers\HomeController;

return static function (Router $router): void {
    $controller = new HomeController();
    $router->add('GET', '/', [$controller, 'index']);
};
