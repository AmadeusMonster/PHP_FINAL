<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 08 - Capa de Configuración (/config/Database.php)
 * Gestiona la conexión PDO hacia MySQL aplicando manejo seguro de excepciones.
 */
class Database
{
    private string $host = 'localhost';
    private string $dbName = 'sena_adso_db';
    private string $username = 'root';
    private string $password = '';
    private string $charset = 'utf8mb4';

    public function getConnection(): PDO
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";

        try {
            return new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('Error crítico de conexión PDO: ' . $e->getMessage());
            throw new PDOException('Error interno al conectar con el servidor de base de datos.');
        }
    }
}
