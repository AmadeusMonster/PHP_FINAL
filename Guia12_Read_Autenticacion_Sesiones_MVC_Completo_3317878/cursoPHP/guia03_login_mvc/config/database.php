<?php
declare(strict_types=1);

namespace Config;

use PDO;
use PDOException;

/**
 * ARCHIVO: config/database.php
 * DESCRIPCIÓN: Conexión segura a MySQL mediante PDO en PHP 8.x
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class Database
{
    private string $host = 'localhost';
    private string $dbName = 'curso_php_mvc';
    private string $username = 'root';
    private string $password = '';
    private string $charset = 'utf8mb4';

    public function conectar(): PDO
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";
        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            return new PDO($dsn, $this->username, $this->password, $opciones);
        } catch (PDOException $e) {
            $logFile = __DIR__ . '/../logs/app.log';
            error_log('[' . date('Y-m-d H:i:s') . '] Error de Conexión PDO: ' . $e->getMessage() . PHP_EOL, 3, $logFile);
            throw new PDOException('No fue posible establecer la conexión con la base de datos.');
        }
    }
}
