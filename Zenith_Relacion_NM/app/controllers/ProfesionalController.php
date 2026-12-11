<?php
declare(strict_types=1);

final class ProfesionalController
{
    public function __construct(
        private ProfesionalModel $profesionales,
        private ServicioModel $servicios
    ) {}

    public function index(): void
    {
        $profesionales = $this->profesionales->listar();
        $servicioModel = $this->servicios;
        $servicios = $this->servicios->listarActivos();
        $asignaciones = $this->servicios->listarAsignaciones();
        require __DIR__ . '/../views/profesionales/index.php';
    }

    public function guardar(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
        $data = [
            'nombre' => trim((string)($_POST['nombre'] ?? '')),
            'documento' => trim((string)($_POST['documento'] ?? '')),
            'telefono' => trim((string)($_POST['telefono'] ?? '')) ?: null,
            'correo' => trim((string)($_POST['correo'] ?? '')) ?: null,
            'especialidad' => trim((string)($_POST['especialidad'] ?? '')) ?: null,
            'estado' => ($_POST['estado'] ?? 'activo') === 'inactivo' ? 'inactivo' : 'activo',
        ];
        $servicios = $_POST['servicios'] ?? [];
        if (!is_array($servicios)) $servicios = [];

        if ($data['nombre'] === '' || $data['documento'] === '') {
            flash('error', 'Nombre y documento son obligatorios.');
            redirect();
        }
        if ($data['correo'] && !filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) {
            flash('error', 'El correo no tiene un formato válido.');
            redirect();
        }

        try {
            if ($id > 0) {
                $this->profesionales->actualizar($id, $data, $servicios);
                flash('ok', 'Profesional actualizado y servicios sincronizados.');
            } else {
                $this->profesionales->crear($data, $servicios);
                flash('ok', 'Profesional registrado correctamente.');
            }
        } catch (PDOException $e) {
            flash('error', $e->getCode() === '23000'
                ? 'El documento ya está registrado o existe una asignación duplicada.'
                : 'No fue posible guardar. Verifique la base de datos.');
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
        }
        redirect();
    }

    public function eliminar(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
        if ($id > 0) {
            $this->profesionales->eliminar($id);
            flash('ok', 'Profesional eliminado; sus relaciones se eliminaron en cascada.');
        }
        redirect();
    }
}
