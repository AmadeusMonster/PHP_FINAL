<?php
declare(strict_types=1);

namespace App\Models;

/**
 * ARCHIVO: models/Enlaces.php
 * DESCRIPCIÓN: Lista blanca (White List) para validar rutas GET y prevenir LFI
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class Enlaces
{
    public static function obtenerRutaModulo(string $enlace): string
    {
        $vistasPermitidas = [
            'registro'  => 'views/modules/registro.php',
            'login'     => 'views/modules/login.php',
            'dashboard' => 'views/modules/dashboard.php',
            'usuarios'  => 'views/modules/usuarios.php',
            'salir'     => 'views/modules/salir.php',
            'ok'        => 'views/modules/ok.php',
            'error404'  => 'views/modules/error404.php',
        ];

        if (array_key_exists($enlace, $vistasPermitidas)) {
            $modulo = $vistasPermitidas[$enlace];
            if (file_exists($modulo)) {
                return $modulo;
            }
        }

        if ($enlace === 'index' || $enlace === '') {
            return 'views/modules/login.php';
        }

        return 'views/modules/error404.php';
    }
}
