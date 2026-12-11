<?php
declare(strict_types=1);
namespace App\Models;
use App\Config\Database;

class CitaModel extends Database {
    public function registrar(array $d): bool {
        return self::conectar()->prepare('INSERT INTO citas (cliente_id, servicio, fecha_hora)
            VALUES (:cliente_id, :servicio, :fecha_hora)')->execute($d);
    }
    public function listarConCliente(): array {
        return self::conectar()->query('SELECT ci.id, cl.nombre AS cliente, cl.telefono, ci.servicio, ci.fecha_hora, ci.estado
            FROM citas ci INNER JOIN clientes cl ON ci.cliente_id = cl.id
            ORDER BY ci.fecha_hora')->fetchAll();
    }
}
