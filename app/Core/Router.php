<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function add(string $method, string $path, callable $handler): void
    {
        $this->routes[$path][strtoupper($method)] = $handler;
    }

    public function dispatch(Request $request): Response
    {
        $methods = $this->routes[$request->path] ?? null;
        if ($methods === null) {
            return Response::json(['error' => 'Ruta no encontrada.'], 404);
        }
        $handler = $methods[$request->method] ?? null;
        if ($handler === null) {
            return Response::json(['error' => 'Método no permitido.'], 405, ['Allow' => implode(', ', array_keys($methods))]);
        }
        return $handler($request);
    }
}
