<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use RuntimeException;

final class Database
{
    private ?PDO $connection = null;

    public function __construct(private array $settings)
    {
    }

    public function connection(): PDO
    {
        if ($this->connection !== null) {
            return $this->connection;
        }
        if (!in_array('mysql', PDO::getAvailableDrivers(), true)) {
            throw new RuntimeException('La extensión pdo_mysql no está habilitada.');
        }
        $s = $this->settings;
        if (!ctype_digit($s['port']) || (int) $s['port'] < 1 || (int) $s['port'] > 65535) {
            throw new RuntimeException('Puerto de base de datos inválido.');
        }
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $s['host'], $s['port'], $s['name']);
        $pdo = new PDO($dsn, $s['user'], $s['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        // Los instantes de auditoría se almacenan en UTC.
        $pdo->exec("SET time_zone = '+00:00'");
        return $this->connection = $pdo;
    }
}
