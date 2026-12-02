<?php
declare(strict_types=1);

namespace App\Core;

final class Request
{
    public function __construct(public string $method, public string $path)
    {
    }

    public static function fromServer(array $server, string $basePath = ''): self
    {
        $path = parse_url($server['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $path = is_string($path) && $path !== '' ? $path : '/';
        if ($basePath !== '' && ($path === $basePath || str_starts_with($path, $basePath . '/'))) {
            $path = substr($path, strlen($basePath));
        }
        if ($path === '/index.php') {
            $path = '/';
        }
        return new self(strtoupper($server['REQUEST_METHOD'] ?? 'GET'), rtrim($path, '/') ?: '/');
    }
}
