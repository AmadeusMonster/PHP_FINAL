<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\CitaModel;
use App\Models\ClienteModel;

class CitaController extends Controller {
    public function clientes(): array { return (new ClienteModel())->obtenerTodos(); }
    public function listar(): array { return (new CitaModel())->listarConCliente(); }
    public function registrar(): void {
        if (!$this->esPost()) return;
        $this->guardar([
            'cliente_id' => filter_input(INPUT_POST, 'cliente_id', FILTER_VALIDATE_INT),
            'servicio' => $this->texto('servicio'),
            'fecha_hora' => $this->texto('fecha_hora'),
        ], [new CitaModel(), 'registrar'], 'citas');
    }
}
