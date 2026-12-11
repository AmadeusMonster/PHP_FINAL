<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 08 - Front Controller (/public/index.php)
 * Enruta de forma segura las peticiones HTTP hacia los Controladores correspondientes.
 */
require_once __DIR__ . '/../controllers/UsuarioController.php';
require_once __DIR__ . '/../controllers/EmpresaController.php';

$route = $_GET['route'] ?? 'empresas';
$action = $_GET['action'] ?? 'index';

switch ($route) {
    case 'usuarios':
        $controller = new UsuarioController();
        if ($action === 'buscar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->procesarSolicitud();
        } else {
            $controller->mostrarFormulario();
        }
        break;

    case 'empresas':
    default:
        $controller = new EmpresaController();
        if ($action === 'guardar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->guardar();
        } else {
            $controller->index();
        }
        break;
}
