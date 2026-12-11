<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

final class UsuarioModel
{
    private ?PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo;
    }

    private function conectar(): PDO
    {
        return $this->pdo ??= Database::conectar();
    }

    public function obtenerTodosUsuarios(): array
    {
        $sql = 'SELECT id, usuario, email, fecha_registro
                FROM usuarios WHERE activo = 1 ORDER BY id DESC';
        return $this->conectar()->query($sql)->fetchAll();
    }

    public function obtenerUsuarioPorId(int $id): array|false
    {
        $sql = 'SELECT id, usuario, email, fecha_registro
                FROM usuarios WHERE id = :id AND activo = 1 LIMIT 1';
        $stmt = $this->conectar()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function obtenerPorEmail(string $email): array|false
    {
        $sql = 'SELECT id, usuario, email FROM usuarios
                WHERE email = :email AND activo = 1 LIMIT 1';
        $stmt = $this->conectar()->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function actualizarUsuario(int $id, array $datos): bool
    {
        $sql = 'UPDATE usuarios SET usuario = :usuario, email = :email
                WHERE id = :id AND activo = 1';
        $stmt = $this->conectar()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':usuario', $datos['usuario'], PDO::PARAM_STR);
        $stmt->bindValue(':email', $datos['email'], PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function eliminarUsuario(int $id): bool
    {
        // Soft Delete: conserva el registro y cambia su estado.
        $sql = 'UPDATE usuarios SET activo = 0 WHERE id = :id AND activo = 1';
        $stmt = $this->conectar()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() === 1;
    }
}
