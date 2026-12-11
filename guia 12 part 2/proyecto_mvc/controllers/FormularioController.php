<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;

/**
 * ARCHIVO: controllers/FormularioController.php
 * DESCRIPCIÓN: Controlador para gestionar la plantilla base y las peticiones de navegación GET
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class FormularioController
{
    public function cargarPlantilla(): void
    {
        include __DIR__ . '/../views/template.php';
    }

    public function traerPaginaController(): void
    {
        $action = isset($_GET['action']) && is_string($_GET['action'])
            ? $_GET['action']
            : 'index';

        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = __DIR__ . '/../' . $respuesta;

        if (file_exists($rutaModulo)) {
            include $rutaModulo;
        } else {
            include __DIR__ . '/../views/modules/error404.php';
        }
    }
}
