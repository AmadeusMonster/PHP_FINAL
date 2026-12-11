<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;
use App\Models\UsuarioModel;

/**
 * ARCHIVO: controllers/FormularioController.php
 * DESCRIPCIÓN: Orquesta plantilla, navegación GET, validación POST, password_hash() y redirección PRG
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

        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = __DIR__ . '/../' . $respuesta;

        if (file_exists($rutaModulo)) {
            include $rutaModulo;
        } else {
            include __DIR__ . '/../views/modules/registro.php';
        }
    }

    /**
     * Procesa el formulario POST de registro de usuario, cifra la contraseña con password_hash()
     * y aplica el patrón Post/Redirect/Get (PRG) mediante header('Location: ...') + exit.
     */
    public static function registrarUsuarioController(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['usuario'], $_POST['email'], $_POST['password'])) {
            return;
        }

        $usuario = trim((string) filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $emailRaw = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
        $emailValidado = filter_var($emailRaw, FILTER_VALIDATE_EMAIL);
        $passwordPlana = (string) ($_POST['password'] ?? '');

        if ($usuario === '' || $emailValidado === false || strlen($passwordPlana) < 6) {
            header('Location: index.php?action=error');
            exit;
        }

        $datos = [
            'usuario'  => $usuario,
            'email'    => $emailValidado,
            'password' => password_hash($passwordPlana, PASSWORD_DEFAULT),
        ];

        $respuesta = UsuarioModel::registrarUsuarioModel('usuarios', $datos);

        if ($respuesta) {
            // Patrón PRG (Post/Redirect/Get): evita reenvío duplicado al refrescar con F5
            header('Location: index.php?action=ok');
            exit;
        }

        header('Location: index.php?action=error');
        exit;
    }
}
