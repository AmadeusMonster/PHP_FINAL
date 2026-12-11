<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;
use App\Models\UsuarioModel;
use App\Controllers\AuthController;

/**
 * ARCHIVO: controllers/FormularioController.php
 * DESCRIPCIÓN: Orquesta plantilla, navegación GET, registro POST y acciones de autenticación
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class FormularioController
{
    public function cargarPlantilla(): void
    {
        include __DIR__ . '/../views/template.php';
    }

    public function traerPaginaController(): void
    {
        $action = isset($_GET['action']) && is_string($_GET['action'])
            ? $_GET['action']
            : 'index';

        if ($action === 'validarLogin') {
            $auth = new AuthController();
            $auth->login();
            return;
        }

        if ($action === 'salir' || $action === 'logout') {
            $auth = new AuthController();
            $auth->logout();
            return;
        }

        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = __DIR__ . '/../' . $respuesta;

        if (file_exists($rutaModulo)) {
            include $rutaModulo;
        } else {
            include __DIR__ . '/../views/modules/error404.php';
        }
    }

    public static function registrarUsuarioController(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['usuario'], $_POST['email'], $_POST['password'])) {
            return;
        }

        $usuario = trim((string) filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $emailRaw = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
        $emailValidado = filter_var($emailRaw, FILTER_VALIDATE_EMAIL);
        $passwordPlana = (string) ($_POST['password'] ?? '');
        $rolRaw = (string) ($_POST['rol'] ?? 'CLIENTE');
        $rol = in_array($rolRaw, ['ADMIN', 'OPERADOR', 'CLIENTE'], true) ? $rolRaw : 'CLIENTE';

        if ($usuario === '' || $emailValidado === false || strlen($passwordPlana) < 6) {
            header('Location: index.php?action=registro&error=invalid_input');
            exit();
        }

        $datos = [
            'usuario'  => $usuario,
            'email'    => $emailValidado,
            'password' => password_hash($passwordPlana, PASSWORD_BCRYPT),
            'rol'      => $rol,
        ];

        $respuesta = UsuarioModel::registrarUsuarioModel('usuarios', $datos);

        if ($respuesta) {
            header('Location: index.php?action=ok');
            exit();
        }

        header('Location: index.php?action=registro&error=duplicate_or_db');
        exit();
    }
}
