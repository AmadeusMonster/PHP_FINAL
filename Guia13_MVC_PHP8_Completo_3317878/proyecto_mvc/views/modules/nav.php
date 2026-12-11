<?php

declare(strict_types=1);

use function Views\e;

$currentAction = is_string($_GET['action'] ?? null) ? $_GET['action'] : 'usuarios';
?>
<nav class="navbar">
    <a href="index.php?action=dashboard" class="<?= $currentAction === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
    <a href="index.php?action=usuarios" class="<?= $currentAction === 'usuarios' ? 'active' : '' ?>">Listado de Usuarios</a>
    <a href="index.php?action=registro" class="<?= $currentAction === 'registro' ? 'active' : '' ?>">Registrar Usuario</a>
    <a href="index.php?action=login" class="<?= $currentAction === 'login' ? 'active' : '' ?>">Acceso</a>
</nav>
