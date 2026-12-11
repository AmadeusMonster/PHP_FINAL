<?php
declare(strict_types=1);

final class ProfesionalModel
{
    public function __construct(private PDO $db) {}

    public function listar(): array
    {
        $sql = "SELECT p.*, COUNT(ps.servicio_id) AS total_servicios
                FROM profesionales p
                LEFT JOIN profesional_servicio ps ON ps.profesional_id=p.id
                GROUP BY p.id ORDER BY p.nombre";
        return $this->db->query($sql)->fetchAll();
    }

    public function obtener(int $id): ?array
    {
        $st = $this->db->prepare("SELECT * FROM profesionales WHERE id=?");
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public function crear(array $data, array $servicios): int
    {
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare(
                "INSERT INTO profesionales(nombre,documento,telefono,correo,especialidad,estado)
                 VALUES(:nombre,:documento,:telefono,:correo,:especialidad,:estado)"
            );
            $st->execute($data);
            $id = (int)$this->db->lastInsertId();
            $this->sincronizarServicios($id, $servicios);
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function actualizar(int $id, array $data, array $servicios): void
    {
        $this->db->beginTransaction();
        try {
            $data['id'] = $id;
            $st = $this->db->prepare(
                "UPDATE profesionales SET nombre=:nombre, documento=:documento,
                 telefono=:telefono, correo=:correo, especialidad=:especialidad,
                 estado=:estado WHERE id=:id"
            );
            $st->execute($data);
            if ($st->rowCount() === 0 && !$this->obtener($id)) {
                throw new RuntimeException('El profesional no existe.');
            }
            $this->sincronizarServicios($id, $servicios);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    private function sincronizarServicios(int $profesionalId, array $servicios): void
    {
        $del = $this->db->prepare("DELETE FROM profesional_servicio WHERE profesional_id=?");
        $del->execute([$profesionalId]);

        if (!$servicios) return;
        $ins = $this->db->prepare(
            "INSERT INTO profesional_servicio(profesional_id,servicio_id) VALUES(?,?)"
        );
        foreach (array_unique(array_map('intval', $servicios)) as $servicioId) {
            if ($servicioId <= 0) continue;
            $ins->execute([$profesionalId, $servicioId]);
        }
    }

    public function eliminar(int $id): void
    {
        $st = $this->db->prepare("DELETE FROM profesionales WHERE id=?");
        $st->execute([$id]);
    }
}
