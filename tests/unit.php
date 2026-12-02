<?php
declare(strict_types=1);

use App\Core\Request;
use App\Core\Response;
use App\Core\Router;

require dirname(__DIR__) . '/bootstrap.php';
$count = 0;
function check(bool $condition, string $label): void {
    global $count;
    if (!$condition) {
        fwrite(STDERR, "FAIL: $label\n");
        exit(1);
    }
    ++$count;
    echo "OK: $label\n";
}
$request = Request::fromServer(['REQUEST_URI' => '/zypher-incidencias/public/api/health?x=1', 'REQUEST_METHOD' => 'get'], '/zypher-incidencias/public');
check($request->path === '/api/health' && $request->method === 'GET', 'Ruta relativa bajo htdocs y query string');
check(Request::fromServer(['REQUEST_URI' => '/public/index.php'], '/public')->path === '/', 'Acceso directo a index.php');
check(Request::fromServer(['REQUEST_URI' => '/publicidad'], '/public')->path === '/publicidad', 'No elimina un prefijo parcial');
$router = new Router();
$router->add('GET', '/api/health', static fn() => Response::json(['estado' => 'ok']));
$ok = $router->dispatch($request);
check($ok->status === 200 && json_decode($ok->body, true)['estado'] === 'ok', 'Despacho y respuesta JSON');
check($router->dispatch(new Request('GET', '/no-existe'))->status === 404, 'Ruta inexistente');
$wrong = $router->dispatch(new Request('POST', '/api/health'));
check($wrong->status === 405 && $wrong->headers['Allow'] === 'GET', 'Método incorrecto y cabecera Allow');
echo "$count pruebas aprobadas.\n";
