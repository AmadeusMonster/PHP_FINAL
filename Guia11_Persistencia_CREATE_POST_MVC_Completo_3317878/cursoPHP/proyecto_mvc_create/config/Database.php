<?php
declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;

/**
 * ARCHIVO: config/Database.php
 * DESCRIPCIÓN: Configuración de conexión PDO para cursophp_adso
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class Database
{
    public static function getDsn(
        string $host = 'localhost',
        string $dbName = 'cursophp_adso',
        string $charset = 'utf8mb4'
    ): string {
        return "mysql:host={$host};dbname={$dbName};charset={$charset}";
    }

    public static function getOptions(): array
    {
        return [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
    }
}
