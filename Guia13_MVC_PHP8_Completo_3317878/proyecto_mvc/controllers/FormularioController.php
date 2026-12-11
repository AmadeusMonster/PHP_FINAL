<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;

class FormularioController
{
    public function cargarPlantilla(): void
    {
        require_once 'views/template.php';
    }

    public function traerPaginaController(): string
    {
        $action = $_GET['action'] ?? 'usuarios';
        return Enlaces::enlacesPaginasModel(is_string($action) ? $action : 'usuarios');
    }
}
