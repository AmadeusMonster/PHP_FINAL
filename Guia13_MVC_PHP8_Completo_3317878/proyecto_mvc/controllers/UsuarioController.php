<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController
{
    public static function registrarUsuario(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['usuario'], $_POST['email'], $_POST['password'])) {
            return;
        }

        $usuario = trim((string) $_POST['usuario']);
        $email = trim((string) $_POST['email']);
        $passwordPlano = (string) $_POST['password'];

        if ($usuario === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($passwordPlano) < 6) {
            echo '<div class="alert alert-danger"> Verifique los datos ingresados (correo válido y contraseña mínima de 6 caracteres). </div>';
            return;
        }

        $datos = [
            'usuario' => $usuario,
            'email' => $email,
            'password' => password_hash($passwordPlano, PASSWORD_DEFAULT),
        ];

        $respuesta = UsuarioModel::registrarUsuarioModel('usuarios', $datos);

        if ($respuesta) {
            echo '<div class="alert alert-success"> Usuario registrado correctamente. </div>';
        } else {
            echo '<div class="alert alert-danger"> Error al registrar usuario. </div>';
        }
    }

    public static function listarUsuarios(): array
    {
        $modelo = new UsuarioModel();
        return $modelo->obtenerTodosUsuarios();
    }
}
