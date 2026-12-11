<?php
declare(strict_types=1);

final class ServicioModel
{
    public function __construct(private PDO $db) {}

    public function listarActivos(): array
    {
        return $this->db->query(
            "SELECT id,nombre,descripcion,duracion_minima,duracion_maxima
             FROM servicios WHERE estado='activo' ORDER BY nombre"
        )->fetchAll();
    }

    public function serviciosDeProfesional(int $profesionalId): array
    {
        $st = $this->db->prepare(
            "SELECT s.id,s.nombre FROM servicios s
             INNER JOIN profesional_servicio ps ON ps.servicio_id=s.id
             WHERE ps.profesional_id=? ORDER BY s.nombre"
        );
        $st->execute([$profesionalId]);
        return array_map('intval', array_column($st->fetchAll(), 'id'));
    }

    public function listarAsignaciones(): array
    {
        return $this->db->query(
            "SELECT p.id AS profesional_id,p.nombre AS profesional,
                    s.id AS servicio_id,s.nombre AS servicio,ps.asignado_en
             FROM profesional_servicio ps
             INNER JOIN profesionales p ON p.id=ps.profesional_id
             INNER JOIN servicios s ON s.id=ps.servicio_id
             ORDER BY p.nombre,s.nombre"
        )->fetchAll();
    }
}
