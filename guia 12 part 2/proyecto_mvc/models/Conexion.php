<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

/**
 * ARCHIVO: models/Conexion.php
 * DESCRIPCIÓN: Modelo de conexión segura a MySQL/MariaDB usando PDO y POO en PHP 8.x
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class Conexion
{
    private string $host = 'localhost';
    private string $dbName = 'cursophp_adso';
    private string $user = 'root';
    private string $password = '';
    private string $charset = 'utf8mb4';

    public function conectar(): ?PDO
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";
        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            return new PDO($dsn, $this->user, $this->password, $opciones);
        } catch (PDOException $e) {
            // En producción se registra en log; no se expone el mensaje directo al cliente
            error_log('Error de conexión a la base de datos: ' . $e->getMessage());
            return null;
        }
    }
}
