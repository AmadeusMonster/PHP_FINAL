<?php
declare(strict_types=1);
namespace App\Models;

class Enlaces {
    // Lista blanca de vistas permitidas
    public static function ruta(string $accion): string {
        $vistas = ['inicio', 'categoria_registrar', 'productos_crear', 'productos', 'cita_registrar', 'citas'];
        $vista = in_array($accion, $vistas, true) ? $accion : 'inicio';
        $vista = $vista === 'productos' ? 'productos_listado' : ($vista === 'citas' ? 'citas_listado' : $vista);
        return "views/modules/$vista.php";
    }
}
