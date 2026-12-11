<?php
declare(strict_types=1);

namespace App\Models;

/**
 * ARCHIVO: models/Enlaces.php
 * DESCRIPCIÓN: Valida rutas GET mediante lista blanca (White List) para prevenir LFI
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class Enlaces
{
    public static function obtenerRutaModulo(string $enlace): string
    {
        $vistasPermitidas = [
            'registro' => 'views/modules/registro.php',
            'ok'       => 'views/modules/ok.php',
            'error'    => 'views/modules/error.php',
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

        return 'views/modules/registro.php';
    }
}
