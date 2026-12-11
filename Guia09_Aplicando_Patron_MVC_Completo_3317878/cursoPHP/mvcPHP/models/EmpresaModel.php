<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 08 - Numeral 3.4.2: Reto de Programación (Modelo EmpresaModel con PDO)
 */
require_once __DIR__ . '/../config/Database.php';

class EmpresaModel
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
     * Registra una empresa cliente usando sentencias preparadas PDO.
     */
    public function registrarEmpresa(
        string $nit,
        string $razonSocial,
        string $municipio,
        string $emailContacto,
        string $telefono
    ): bool {
        $sql = 'INSERT INTO empresas_clientes (nit, razon_social, municipio, email_contacto, telefono)
                VALUES (:nit, :razon_social, :municipio, :email_contacto, :telefono)';

        try {
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':nit', $nit, PDO::PARAM_STR);
            $stmt->bindValue(':razon_social', $razonSocial, PDO::PARAM_STR);
            $stmt->bindValue(':municipio', $municipio, PDO::PARAM_STR);
            $stmt->bindValue(':email_contacto', $emailContacto, PDO::PARAM_STR);
            $stmt->bindValue(':telefono', $telefono, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Error PDO al registrar empresa: ' . $e->getMessage());
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Ya existe una empresa registrada con ese NIT.');
            }
            throw new RuntimeException('No fue posible guardar el registro en la base de datos.');
        }
    }

    /**
     * Lista todas las empresas registradas en orden descendente.
     *
     * @return array<int, array<string, mixed>>
     */
    public function listarEmpresas(): array
    {
        $sql = 'SELECT id_empresa, nit, razon_social, municipio, email_contacto, telefono, fecha_creacion
                FROM empresas_clientes
                ORDER BY id_empresa DESC';
        $stmt = $this->conexion->query($sql);
        return $stmt !== false ? $stmt->fetchAll() : [];
    }
}
