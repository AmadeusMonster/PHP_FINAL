<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

require_once __DIR__ . '/Conexion.php';

/**
 * ARCHIVO: models/UsuarioModel.php
 * DESCRIPCIÓN: Modelo de persistencia CREATE con PDO, sentencias preparadas y bindParam()
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class UsuarioModel extends Conexion
{
    /**
     * Registra un nuevo usuario utilizando sentencias preparadas y bindParam().
     *
     * @param string $tabla Nombre de la tabla destino
     * @param array<string, mixed> $datos Arreglo asociativo con 'usuario', 'password' y 'email'
     * @return bool
     */
    public static function registrarUsuarioModel(string $tabla, array $datos): bool
    {
        $instanciaConexion = new self();
        $pdo = $instanciaConexion->conectar();

        if (!$pdo instanceof PDO) {
            return false;
        }

        $sql = "INSERT INTO {$tabla} (usuario, password, email) VALUES (:usuario, :password, :email)";

        try {
            $stmt = $pdo->prepare($sql);

            $usuario = (string) $datos['usuario'];
            $password = (string) $datos['password'];
            $email = (string) $datos['email'];

            // Vinculación explícita de parámetros por referencia con PDO::PARAM_STR
            $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
            $stmt->bindParam(':password', $password, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            // Manejo de violaciones de restricción UNIQUE (1062 / 23000) u otros errores SQL
            error_log('Error en UsuarioModel::registrarUsuarioModel: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Método del Reto Práctico ADSO (3.4): Registra entidad principal en clientes_girardot.
     *
     * @param array<string, mixed> $datos
     * @return bool
     */
    public static function registrarClienteModel(array $datos): bool
    {
        $instanciaConexion = new self();
        $pdo = $instanciaConexion->conectar();

        if (!$pdo instanceof PDO) {
            return false;
        }

        $sql = 'INSERT INTO clientes_girardot
                    (documento_nit, nombre_razon_social, correo_electronico, telefono, municipio)
                VALUES
                    (:documento_nit, :nombre_razon_social, :correo_electronico, :telefono, :municipio)';

        try {
            $stmt = $pdo->prepare($sql);

            $docNit = (string) $datos['documento_nit'];
            $razon = (string) $datos['nombre_razon_social'];
            $correo = (string) $datos['correo_electronico'];
            $telefono = (string) $datos['telefono'];
            $municipio = (string) $datos['municipio'];

            $stmt->bindParam(':documento_nit', $docNit, PDO::PARAM_STR);
            $stmt->bindParam(':nombre_razon_social', $razon, PDO::PARAM_STR);
            $stmt->bindParam(':correo_electronico', $correo, PDO::PARAM_STR);
            $stmt->bindParam(':telefono', $telefono, PDO::PARAM_STR);
            $stmt->bindParam(':municipio', $municipio, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Error en UsuarioModel::registrarClienteModel: ' . $e->getMessage());
            return false;
        }
    }
}
