<?php
declare(strict_types=1);

namespace App\Middleware;

/**
 * ARCHIVO: middleware/SessionGuard.php
 * DESCRIPCIÓN: Guardia de sesión (Session Guard) y control de acceso por rol en PHP 8.x
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */
class SessionGuard
{
    /**
     * Inicia la sesión de forma segura si no se ha iniciado previamente.
     */
    public static function iniciarSesion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Verifica que el usuario tenga una sesión activa y autenticada.
     * Si no, redirige al login con error=unauthorized y detiene la ejecución.
     */
    public static function proteger(): void
    {
        self::iniciarSesion();

        if (empty($_SESSION['is_logged']) || $_SESSION['is_logged'] !== true) {
            header('Location: index.php?action=login&error=unauthorized');
            exit();
        }
    }

    /**
     * Reto 3.4: Verifica que el rol en $_SESSION['user_rol'] esté dentro de los roles permitidos.
     *
     * @param array<int, string> $rolesPermitidos
     */
    public static function protegerPorRol(array $rolesPermitidos): void
    {
        self::proteger();

        $rolActual = (string) ($_SESSION['user_rol'] ?? '');
        if (!in_array($rolActual, $rolesPermitidos, true)) {
            header('Location: index.php?action=login&error=unauthorized');
            exit();
        }
    }
}
