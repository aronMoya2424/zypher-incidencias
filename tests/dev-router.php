<?php
declare(strict_types=1);

// Solo para el servidor local integrado de PHP, con -t public.
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (is_string($path) && str_starts_with($path, '/assets/')) {
    $base = realpath(dirname(__DIR__) . '/public/assets');
    $file = realpath(dirname(__DIR__) . '/public' . $path);
    if ($base !== false && $file !== false && str_starts_with($file, $base . DIRECTORY_SEPARATOR) && is_file($file)) {
        return false;
    }
}
require dirname(__DIR__) . '/public/index.php';
