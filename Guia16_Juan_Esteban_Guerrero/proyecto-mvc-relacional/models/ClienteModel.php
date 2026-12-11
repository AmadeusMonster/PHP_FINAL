<?php
declare(strict_types=1);
namespace App\Models;
use App\Config\Database;

class ClienteModel extends Database {
    public function obtenerTodos(): array {
        return self::conectar()->query('SELECT id, nombre FROM clientes ORDER BY nombre')->fetchAll();
    }
}
