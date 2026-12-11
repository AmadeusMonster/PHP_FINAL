<?php

declare(strict_types=1);
?>
<section class="card">
    <h2>Acceso al Sistema</h2>
    <form method="post" action="index.php?action=login">
        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Ingresar</button>
    </form>
</section>
