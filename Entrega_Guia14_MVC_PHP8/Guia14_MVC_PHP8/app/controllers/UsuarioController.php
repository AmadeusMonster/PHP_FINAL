<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../core/Security.php';

final class UsuarioController
{
    public function __construct(private UsuarioModel $modelo = new UsuarioModel()) {}

    public function listar(): void
    {
        $usuarios = $this->modelo->obtenerTodosUsuarios();
        require __DIR__ . '/../views/usuarios.php';
    }

    public function obtenerUsuarioPorId(int $id): array|false
    {
        return $this->modelo->obtenerUsuarioPorId($id);
    }

    public function editar(): void
    {
        $id = Security::idDesdeGet();
        if ($id === 0 || !($usuario = $this->obtenerUsuarioPorId($id))) {
            http_response_code(404);
            $mensaje = 'Usuario no encontrado o inactivo.';
            require __DIR__ . '/../views/mensaje.php';
            return;
        }
        require __DIR__ . '/../views/editar.php';
    }

    public function actualizarUsuario(): void
    {
        Security::validarCsrf();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $nombre = trim((string)($_POST['usuario'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));

        if (!$id || $id < 1 || $nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(422);
            $mensaje = 'Datos inválidos. Verifique el nombre y el correo electrónico.';
            require __DIR__ . '/../views/mensaje.php';
            return;
        }

        try {
            if ($this->modelo->actualizarUsuario((int)$id, [
                'usuario' => $nombre,
                'email' => $email
            ])) {
                header('Location: index.php?accion=listar&estado=actualizado');
                exit;
            }
            http_response_code(404);
            $mensaje = 'No se pudo actualizar: el usuario no existe o está inactivo.';
        } catch (PDOException $e) {
            error_log('Error al actualizar usuario: ' . $e->getMessage());
            http_response_code(409);
            $mensaje = 'No se pudo actualizar. Compruebe que el correo no esté registrado por otro usuario.';
        }
        require __DIR__ . '/../views/mensaje.php';
    }

    public function eliminarUsuario(): void
    {
        Security::validarCsrf();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(400);
            $mensaje = 'Identificador inválido.';
            require __DIR__ . '/../views/mensaje.php';
            return;
        }

        $eliminado = $this->modelo->eliminarUsuario((int)$id);
        header('Location: index.php?accion=listar&estado=' . ($eliminado ? 'eliminado' : 'no_encontrado'));
        exit;
    }
}
