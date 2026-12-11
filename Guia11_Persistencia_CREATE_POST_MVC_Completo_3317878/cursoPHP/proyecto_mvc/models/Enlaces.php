<?php
declare(strict_types=1);

namespace App\Models;

/**
 * ARCHIVO: models/Enlaces.php
 * DESCRIPCIÓN: Modelo encargado de validar mediante Lista Blanca (White List) y retornar rutas de módulos
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class Enlaces
{
    public static function obtenerRutaModulo(string $enlace): string
    {
        $vistasPermitidas = [
            'inicio'   => 'views/modules/inicio.php',
            'ingreso'  => 'views/modules/ingreso.php',
            'registro' => 'views/modules/registro.php',
            'usuarios' => 'views/modules/usuarios.php',
            'perfil'   => 'views/modules/perfil.php',
            'salir'    => 'views/modules/salir.php',
        ];

        if (array_key_exists($enlace, $vistasPermitidas)) {
            $modulo = $vistasPermitidas[$enlace];
            if (file_exists($modulo)) {
                return $modulo;
            }
        }

        if ($enlace === 'index' || $enlace === '') {
            return 'views/modules/registro.php';
        }

        return 'views/modules/error404.php';
    }
}
