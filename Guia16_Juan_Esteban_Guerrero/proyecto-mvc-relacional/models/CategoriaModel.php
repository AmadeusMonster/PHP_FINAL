<?php
declare(strict_types=1);
namespace App\Models;
use App\Config\Database;

class CategoriaModel extends Database {
    public function registrar(array $d): bool {
        return self::conectar()->prepare('INSERT INTO categorias (nombre, descripcion) VALUES (:nombre, :descripcion)')->execute($d);
    }
    public function obtenerTodas(): array {
        return self::conectar()->query('SELECT id, nombre FROM categorias WHERE estado = 1 ORDER BY nombre')->fetchAll();
    }
}
