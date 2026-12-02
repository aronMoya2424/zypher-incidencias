<?php
declare(strict_types=1);

use App\Core\Config;

return static function (Config $config): array {
    return [
        'host' => $config->get('DB_HOST', '127.0.0.1'),
        'port' => $config->get('DB_PORT', '3306'),
        'name' => $config->get('DB_NAME', 'zypher_incidencias'),
        'user' => $config->get('DB_USER', 'root'),
        'password' => $config->get('DB_PASSWORD'),
    ];
};
