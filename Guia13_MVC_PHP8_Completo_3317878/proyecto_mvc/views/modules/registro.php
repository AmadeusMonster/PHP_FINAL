<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;
?>
<section class="card">
    <h2>Registro de Usuario</h2>
    <form method="post" action="index.php?action=registro">
        <div class="form-group">
            <label for="usuario">Nombre de usuario</label>
            <input id="usuario" type="text" name="usuario" required>
        </div>
        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password" minlength="6" required>
        </div>
        <button type="submit" class="btn btn-primary">Registrar</button>
    </form>

    <?php
    UsuarioController::registrarUsuario();
    ?>
</section>
