<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class UsuarioModel extends Conexion
{
    public static function registrarUsuarioModel(string $tabla, array $datos): bool
    {
        $columnasPermitidas = ['usuarios'];
        if (!in_array($tabla, $columnasPermitidas, true)) {
            return false;
        }

        try {
            $conexion = (new self())->conectar();
            if ($conexion === null) {
                return false;
            }

            $sql = "INSERT INTO {$tabla} (usuario, email, password) VALUES (:usuario, :email, :password)";
            $stmt = $conexion->prepare($sql);
            $stmt->bindValue(':usuario', $datos['usuario'], PDO::PARAM_STR);
            $stmt->bindValue(':email', $datos['email'], PDO::PARAM_STR);
            $stmt->bindValue(':password', $datos['password'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Error en UsuarioModel::registrarUsuarioModel: ' . $e->getMessage());
            return false;
        }
    }

    public function obtenerTodosUsuarios(): array
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return [];
            }

            $sql = 'SELECT id, usuario, email, fecha_registro FROM usuarios ORDER BY id DESC';
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Error en UsuarioModel::obtenerTodosUsuarios: ' . $e->getMessage());
            return [];
        }
    }
}
