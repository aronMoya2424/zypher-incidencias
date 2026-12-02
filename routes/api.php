<?php
declare(strict_types=1);

use App\Core\Router;
use App\Core\Database;
use App\Controllers\HealthController;

return static function (Router $router, Database $database): void {
    $controller = new HealthController($database);
    $router->add('GET', '/api/health', [$controller, 'show']);
};
