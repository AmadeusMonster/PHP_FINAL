<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Middleware\SessionGuard;

/**
 * ARCHIVO: controllers/AuthController.php
 * DESCRIPCIÓN: Autenticación de usuarios con password_verify() y cierre seguro de sesión
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class AuthController
{
    private UsuarioModel $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
    }

    /**
     * Procesa la solicitud de ingreso del usuario (POST).
     */
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=login');
            exit();
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = (string) ($_POST['password'] ?? '');

        if (!$email || $password === '') {
            header('Location: index.php?action=login&error=empty_fields');
            exit();
        }

        // Consultar el usuario a través del modelo (Lectura puntual READ)
        $usuario = $this->usuarioModel->obtenerPorEmail($email);

        // Verificar la contraseña hash del usuario
        if ($usuario && password_verify($password, (string) $usuario['password'])) {
            SessionGuard::iniciarSesion();
            session_regenerate_id(true);

            $_SESSION['user_id'] = $usuario['id'];
            $_SESSION['user_name'] = $usuario['usuario'];
            $_SESSION['user_email'] = $usuario['email'];
            $_SESSION['user_rol'] = $usuario['rol'] ?? 'CLIENTE';
            $_SESSION['is_logged'] = true;

            // Redirección segura (Patrón PRG) al área privada
            header('Location: index.php?action=dashboard');
            exit();
        }

        // Si las credenciales son inválidas se redirecciona con error
        header('Location: index.php?action=login&error=invalid_credentials');
        exit();
    }

    /**
     * Finaliza la sesión del usuario de forma segura y limpia la cookie PHPSESSID.
     */
    public function logout(): void
    {
        SessionGuard::iniciarSesion();

        // Se elimina o limpia el arreglo de sesión
        $_SESSION = [];

        // Se elimina la cookie de sesión en el cliente
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        // Se destruye la sesión en el servidor
        session_destroy();
        header('Location: index.php?action=login&status=logged_out');
        exit();
    }
}
