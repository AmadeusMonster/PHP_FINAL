<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 08 - Numeral 3.3.2: Modelo UsuarioModel (/models/UsuarioModel.php)
 */
require_once __DIR__ . '/../config/Database.php';

class UsuarioModel
{
    private PDO $conexion;

    public function __construct(?PDO $pdo = null)
    {
        if ($pdo instanceof PDO) {
            $this->conexion = $pdo;
        } else {
            $database = new Database();
            $this->conexion = $database->getConnection();
        }
    }

    /**
     * Consulta un usuario por su ID mediante sentencia preparada PDO.
     *
     * @param int $id
     * @return array<string, mixed>|null
     */
    public function obtenerPorId(int $id): ?array
    {
        $sql = 'SELECT id_usuario, nombre, email, rol FROM usuarios WHERE id_usuario = :id';
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $resultado = $stmt->fetch();
        return $resultado !== false ? $resultado : null;
    }
}
