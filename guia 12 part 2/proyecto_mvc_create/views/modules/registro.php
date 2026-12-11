<!-- ARCHIVO: views/modules/registro.php -->
<section class="modulo-registro">
    <h2>Registro de Usuarios</h2>
    <p>Complete los datos para persistir un nuevo registro de forma segura mediante <strong>POST + PDO + password_hash()</strong>.</p>

    <form method="post" class="formulario-mvc">
        <div class="campo">
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" required maxlength="50" placeholder="Ej. jguerrero_adso">
        </div>

        <div class="campo">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" required maxlength="100" placeholder="Ej. juan@empresa.com.co">
        </div>

        <div class="campo">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required minlength="6" placeholder="Mínimo 6 caracteres">
        </div>

        <button type="submit" class="btn btn-primary">Registrar Cuenta</button>
    </form>

    <?php
    \App\Controllers\FormularioController::registrarUsuarioController();
    ?>
</section>
