<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

require_once __DIR__ . '/Conexion.php';

/**
 * ARCHIVO: models/UsuarioModel.php
 * DESCRIPCIÓN: Lectura puntual (READ) con WHERE, prepare(), bindParam() y fetch() + persistencia CREATE
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class UsuarioModel extends Conexion
{
    public static function registrarUsuarioModel(string $tabla, array $datos): bool
    {
        $instancia = new self();
        $pdo = $instancia->conectar();

        $sql = "INSERT INTO {$tabla} (usuario, email, password, rol) VALUES (:usuario, :email, :password, :rol)";

        try {
            $stmt = $pdo->prepare($sql);
            $usuario = (string) $datos['usuario'];
            $email = (string) $datos['email'];
            $password = (string) $datos['password'];
            $rol = (string) ($datos['rol'] ?? 'CLIENTE');

            $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':password', $password, PDO::PARAM_STR);
            $stmt->bindParam(':rol', $rol, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('[' . date('Y-m-d H:i:s') . '] Error en UsuarioModel::registrarUsuarioModel: ' . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../logs/app.log');
            return false;
        }
    }

    /**
     * Busca un usuario por su correo electrónico (Lectura Puntual READ).
     * Retorna un arreglo asociativo con los datos (incluyendo rol) o false si no existe.
     *
     * @param string $email
     * @return array<string, mixed>|false
     */
    public function obtenerPorEmail(string $email): array|false
    {
        $sql = 'SELECT id, usuario, email, password, rol FROM usuarios WHERE email = :email LIMIT 1';
        $stmt = $this->conectar()->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        // fetch() extrae únicamente un registro puntual
        return $stmt->fetch();
    }
}
