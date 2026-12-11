<?php
declare(strict_types=1);

/**
 * ARCHIVO: controllers/controller.php
 * DESCRIPCIÓN: Controlador para gestionar la plantilla y las peticiones de navegación GET
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class MVCController
{
    /**
     * Llama a la plantilla principal de la aplicación
     */
    public function plantilla(): void
    {
        include __DIR__ . '/../views/template.php';
    }

    /**
     * Captura la variable GET 'action' con isset() y gestiona la respuesta mediante el Modelo
     */
    public function enlacesPaginasController(): void
    {
        // Verificamos si la variable 'action' viene con información mediante isset()
        if (isset($_GET['action']) && is_string($_GET['action'])) {
            $enlacesController = $_GET['action'];
        } else {
            $enlacesController = 'index';
        }

        // Conexión con la clase y método estático del Modelo (EnlacesPaginas::enlacesPaginasModel)
        $respuesta = EnlacesPaginas::enlacesPaginasModel($enlacesController);

        // Incluimos el archivo del módulo validado por la Lista Blanca del Modelo
        include $respuesta;
    }
}
