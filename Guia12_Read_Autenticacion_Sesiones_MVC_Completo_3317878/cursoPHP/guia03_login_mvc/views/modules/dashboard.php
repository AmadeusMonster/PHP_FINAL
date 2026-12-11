<?php
use App\Middleware\SessionGuard;

// Protección para las vistas privadas
SessionGuard::proteger();
?>
<div style="max-width: 800px;">
    <h2>Panel Privado de Control (Dashboard)</h2>
    <div class="alert alert-ok">
        Bienvenido(a), <strong><?= htmlspecialchars((string) $_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?></strong>.
        Autenticación exitosa.
    </div>

    <p><strong>Detalles de la Sesión Activa:</strong></p>
    <ul>
        <li><strong>ID de Usuario:</strong> <?= htmlspecialchars((string) $_SESSION['user_id'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Correo Registrado:</strong> <?= htmlspecialchars((string) $_SESSION['user_email'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Rol Asignado:</strong> <?= htmlspecialchars((string) ($_SESSION['user_rol'] ?? 'CLIENTE'), ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>ID de Sesión Servidor:</strong> <?= htmlspecialchars(session_id(), ENT_QUOTES, 'UTF-8') ?></li>
    </ul>

    <hr>
    <a href="index.php?action=salir" class="btn-danger">Cerrar Sesión Segura</a>
</div>
