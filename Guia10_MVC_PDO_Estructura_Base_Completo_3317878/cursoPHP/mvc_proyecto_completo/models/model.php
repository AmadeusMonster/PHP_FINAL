<?php
declare(strict_types=1);

/**
 * ARCHIVO: models/model.php
 * DESCRIPCIÓN: Modelo encargado de validar mediante Lista Blanca (White List) y retornar las rutas de los módulos
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class EnlacesPaginas
{
    /**
     * Valida el parámetro enviado por el controlador contra la Lista Blanca usando match (PHP 8.x)
     * Previene vulnerabilidades LFI (Local File Inclusion) redirigiendo cualquier ruta no autorizada a inicio.php.
     */
    public static function enlacesPaginasModel(string $enlacesModel): string
    {
        $baseModules = __DIR__ . '/../views/modules/';

        return match ($enlacesModel) {
            'nosotros', 'servicios', 'contactenos' => $baseModules . $enlacesModel . '.php',
            'index'                                => $baseModules . 'inicio.php',
            default                                => $baseModules . 'inicio.php', // Lista blanca por defecto
        };
    }
}
