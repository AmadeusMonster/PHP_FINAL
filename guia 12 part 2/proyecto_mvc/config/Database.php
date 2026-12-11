<?php
declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;

/**
 * ARCHIVO: config/Database.php
 * DESCRIPCIÓN: Clase de conexión PDO centralizada para la base de datos cursophp_adso
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(
        string $host = 'localhost',
        string $dbName = 'cursophp_adso',
        string $user = 'root',
        string $password = '',
        string $charset = 'utf8mb4'
    ): PDO {
        if (self::$instance instanceof PDO) {
            return self::$instance;
        }

        $dsn = "mysql:host={$host};dbname={$dbName};charset={$charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            self::$instance = new PDO($dsn, $user, $password, $options);
            return self::$instance;
        } catch (PDOException $e) {
            error_log('Error crítico de conexión PDO: ' . $e->getMessage());
            throw new PDOException('Error interno al conectar con el servidor de base de datos.');
        }
    }
}
