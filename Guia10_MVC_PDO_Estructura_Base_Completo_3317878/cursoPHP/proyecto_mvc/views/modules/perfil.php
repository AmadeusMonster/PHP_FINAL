<!-- ARCHIVO: views/modules/perfil.php (Ejercicio 2 - Etapa 8.3) -->
<?php
$perfilCtrl = new \App\Controllers\PerfilController();
$datosPerfil = $perfilCtrl->mostrarPerfil();
?>
<section class="contenido-modulo">
    <h2>Perfil del Usuario / Aprendiz</h2>
    <ul>
        <li><strong>Nombre:</strong> <?= htmlspecialchars($datosPerfil['aprendiz'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Ficha:</strong> <?= htmlspecialchars($datosPerfil['ficha'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Programa:</strong> <?= htmlspecialchars($datosPerfil['programa'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Sede / Región:</strong> <?= htmlspecialchars($datosPerfil['region'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Estado BD:</strong> <?= htmlspecialchars($datosPerfil['estado_conexion'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
</section>
