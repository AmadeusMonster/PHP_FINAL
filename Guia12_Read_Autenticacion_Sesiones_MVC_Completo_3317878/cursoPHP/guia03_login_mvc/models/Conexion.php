<?php
declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

require_once __DIR__ . '/../config/database.php';

/**
 * ARCHIVO: models/Conexion.php
 * DESCRIPCIÓN: Clase base de conexión para los modelos de dominio
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class Conexion
{
    protected function conectar(): PDO
    {
        $db = new Database();
        return $db->conectar();
    }
}
