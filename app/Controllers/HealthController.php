<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Response;
use PDOException;
use RuntimeException;

final class HealthController
{
    public function __construct(private Database $database)
    {
    }

    public function show(): Response
    {
        try {
            $pdo = $this->database->connection();
            $pdo->query('SELECT 1');
            // Nombres fijos, no provienen de la solicitud HTTP.
            foreach (['roles', 'usuarios', 'tipos_incidencia', 'incidencias', 'historial_incidencias'] as $table) {
                $pdo->query('SELECT 1 FROM ' . $table . ' LIMIT 0');
            }
            return Response::json([
                'estado' => 'operativo', 'api' => 'disponible',
                'base_datos' => 'conectada', 'esquema' => 'tablas_disponibles',
                'version' => '1.0.0',
                'mensaje' => 'Conexión y tablas principales verificadas.',
            ]);
        } catch (PDOException | RuntimeException $e) {
            error_log('Diagnóstico de BD: ' . $e->getMessage());
            return Response::json([
                'estado' => 'degradado', 'api' => 'disponible',
                'base_datos' => 'no_verificada', 'esquema' => 'no_verificado',
                'version' => '1.0.0',
                'mensaje' => 'No fue posible verificar la base de datos. Revise la configuración y el esquema.',
            ], 503);
        }
    }
}
