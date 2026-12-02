<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class Config
{
    private array $values = [];

    public function __construct(string $file)
    {
        if (!is_file($file)) {
            return;
        }
        $values = parse_ini_file($file, false, INI_SCANNER_RAW);
        if ($values === false) {
            throw new RuntimeException('No se pudo leer la configuración local.');
        }
        $this->values = $values;
    }

    public function get(string $key, string $default = ''): string
    {
        $value = getenv($key);
        if ($value !== false) {
            return $value;
        }
        return (string) ($this->values[$key] ?? $default);
    }
}
