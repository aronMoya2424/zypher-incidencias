<?php
declare(strict_types=1);

use App\Core\Database;

$root = dirname(__DIR__);
try {
    $config = require $root . '/bootstrap.php';
    $database = new Database((require $root . '/config/database.php')($config));
    $pdo = $database->connection();
    foreach (['roles', 'usuarios', 'tipos_incidencia', 'incidencias', 'historial_incidencias'] as $table) {
        $pdo->query('SELECT 1 FROM ' . $table . ' LIMIT 0');
        echo "OK: $table disponible.\n";
    }
    $roles = $pdo->query('SELECT codigo FROM roles')->fetchAll(PDO::FETCH_COLUMN);
    if (array_diff(['usuario', 'tecnico', 'admin'], $roles)) {
        throw new RuntimeException('Faltan roles del catálogo inicial.');
    }
    if ((int) $pdo->query('SELECT COUNT(*) FROM tipos_incidencia WHERE activo = 1')->fetchColumn() < 1) {
        throw new RuntimeException('No hay tipos activos.');
    }
    echo "OK: conexión, tablas y catálogos iniciales.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "No se pudo verificar la BD: " . $e->getMessage() . "\n");
    exit(1);
}
