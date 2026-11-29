<?php

declare(strict_types=1);

namespace App\Database;

use InvalidArgumentException;
use PDO;

final class Conexao
{
    public static function criar(array $config): PDO
    {
        $dsn = match ($config['driver']) {
            'mysql' => "mysql:host={$config['host']};port={$config['port']};dbname={$config['name']};charset=utf8mb4",
            'pgsql' => "pgsql:host={$config['host']};port={$config['port']};dbname={$config['name']};connect_timeout=5",
            default => throw new InvalidArgumentException('DB_DRIVER inválido: use "mysql" ou "pgsql".'),
        };

        return new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 5,
        ]);
    }
}
