<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 08 - Numeral 3.3.1: Controlador Base (/controllers/UsuarioController.php)
 */
require_once __DIR__ . '/../models/UsuarioModel.php';

class UsuarioController
{
    public function mostrarFormulario(): void
    {
        $usuarioEncontrado = null;
        $mensajeInfo = null;
        require __DIR__ . '/../views/formulario_busqueda.php';
    }

    public function procesarSolicitud(): void
    {
        // Segundo Filtro: Validación estricta del lado del Servidor (PHP 8.x)
        $idRaw = $_POST['usuario_id'] ?? null;
        $idSanitizado = filter_var($idRaw, FILTER_VALIDATE_INT);

        if ($idSanitizado === false || $idSanitizado <= 0) {
            $mensajeError = 'Petición rechazada en el Controlador: ID de usuario inválido o no coherente.';
            require __DIR__ . '/../views/error.php';
            return;
        }

        try {
            $model = new UsuarioModel();
            $usuarioEncontrado = $model->obtenerPorId($idSanitizado);
            $mensajeInfo = $usuarioEncontrado === null
                ? "No se encontró ningún usuario registrado con el ID {$idSanitizado}."
                : 'Consulta ejecutada correctamente mediante PDO.';

            require __DIR__ . '/../views/formulario_busqueda.php';
        } catch (Throwable $e) {
            $mensajeError = 'Error controlado al consultar el usuario en la capa de datos.';
            require __DIR__ . '/../views/error.php';
        }
    }
}
