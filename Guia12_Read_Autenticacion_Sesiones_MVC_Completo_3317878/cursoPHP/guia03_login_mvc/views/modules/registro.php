<!-- ARCHIVO: views/modules/registro.php -->
<section class="modulo-registro">
    <h2>Registro de Usuarios</h2>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">No se pudo completar el registro. Revise los datos o si el correo/usuario ya existe.</div>
    <?php endif; ?>

    <form method="POST" class="formulario-mvc">
        <div class="campo">
            <label for="usuario">Usuario:</label>
            <input type="text" id="usuario" name="usuario" required maxlength="50">
        </div>
        <div class="campo">
            <label for="email">Correo Electrónico:</label>
            <input type="email" id="email" name="email" required maxlength="100">
        </div>
        <div class="campo">
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required minlength="6">
        </div>
        <div class="campo">
            <label for="rol">Rol:</label>
            <select id="rol" name="rol">
                <option value="CLIENTE">CLIENTE</option>
                <option value="OPERADOR">OPERADOR</option>
                <option value="ADMIN">ADMIN</option>
            </select>
        </div>
        <button type="submit" class="btn-primary">Registrar Cuenta</button>
    </form>

    <?php \App\Controllers\FormularioController::registrarUsuarioController(); ?>
</section>
