<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\CategoriaModel;

class CategoriaController extends Controller {
    public function registrar(): void {
        if (!$this->esPost()) return;
        $this->guardar(['nombre' => $this->texto('nombre'), 'descripcion' => $this->texto('descripcion')],
            [new CategoriaModel(), 'registrar'], 'categoria_registrar');
    }
}
