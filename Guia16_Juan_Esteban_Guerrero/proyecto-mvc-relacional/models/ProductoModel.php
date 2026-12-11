<?php
declare(strict_types=1);
namespace App\Models;
use App\Config\Database;

class ProductoModel extends Database {
    public function registrar(array $d): bool {
        return self::conectar()->prepare('INSERT INTO productos (categoria_id, codigo, nombre, precio, stock)
            VALUES (:categoria_id, :codigo, :nombre, :precio, :stock)')->execute($d);
    }
    public function listarConCategoria(): array {
        return self::conectar()->query('SELECT p.id, p.codigo, p.nombre, c.nombre AS categoria, p.precio, p.stock
            FROM productos p INNER JOIN categorias c ON p.categoria_id = c.id
            WHERE p.estado = 1 ORDER BY p.id DESC')->fetchAll();
    }
}
