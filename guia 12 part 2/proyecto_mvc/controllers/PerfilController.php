<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Conexion;

/**
 * ARCHIVO: controllers/PerfilController.php
 * DESCRIPCIÓN: Controlador especializado para la gestión de perfil del aprendiz/usuario
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class PerfilController
{
    public function mostrarPerfil(): array
    {
        $conexion = new Conexion();
        $pdo = $conexion->conectar();

        return [
            'aprendiz'        => 'Juan Guerrero',
            'ficha'           => '3317878',
            'programa'        => 'Análisis y Desarrollo de Software (ADSO)',
            'region'          => 'Girardot, Cundinamarca',
            'estado_conexion' => $pdo !== null ? 'PDO Conectado (cursophp_adso)' : 'Modo Offline / Sin BD',
        ];
    }
}
