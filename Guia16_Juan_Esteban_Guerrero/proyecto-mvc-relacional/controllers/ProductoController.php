<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\CategoriaModel;
use App\Models\ProductoModel;

class ProductoController extends Controller {
    public function categorias(): array { return (new CategoriaModel())->obtenerTodas(); }
    public function listar(): array { return (new ProductoModel())->listarConCategoria(); }
    public function registrar(): void {
        if (!$this->esPost()) return;
        $this->guardar([
            'categoria_id' => filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT),
            'codigo' => $this->texto('codigo'),
            'nombre' => $this->texto('nombre'),
            'precio' => filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]]),
            'stock' => filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]),
        ], [new ProductoModel(), 'registrar'], 'productos');
    }
}
