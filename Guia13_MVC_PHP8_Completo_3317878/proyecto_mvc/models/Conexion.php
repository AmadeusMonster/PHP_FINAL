<?php

declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;
use PDOException;

class Conexion
{
    private static ?PDO $instance = null;

    public function conectar(): ?PDO
    {
        if (self::$instance instanceof PDO) {
            return self::$instance;
        }

        $cfg = Database::getConfig();
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $cfg['host'],
            $cfg['port'],
            $cfg['dbname'],
            $cfg['charset']
        );

        try {
            self::$instance = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            return self::$instance;
        } catch (PDOException $e) {
            error_log('Error de conexión PDO en Conexion::conectar: ' . $e->getMessage());
            return null;
        }
    }
}
