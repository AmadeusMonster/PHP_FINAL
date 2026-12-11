<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/core/Security.php';
require_once __DIR__ . '/../app/controllers/UsuarioController.php';

Security::iniciarSesion();
$controller = new UsuarioController();
$accion = $_GET['accion'] ?? 'listar';

try {
    switch ($accion) {
        case 'listar':
            $controller->listar();
            break;
        case 'editar':
            $controller->editar();
            break;
        case 'actualizar':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                exit('Método no permitido.');
            }
            $controller->actualizarUsuario();
            break;
        case 'eliminar':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                exit('Método no permitido.');
            }
            $controller->eliminarUsuario();
            break;
        default:
            http_response_code(404);
            echo 'Ruta no encontrada.';
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo 'Ocurrió un error interno. Consulte el registro del servidor.';
}
