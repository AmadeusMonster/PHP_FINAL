<!-- ARCHIVO: views/modules/login.php -->
<div class="auth-card">
    <h2>Iniciar Sesión</h2>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid_credentials'): ?>
        <div class="alert alert-error">Credenciales incorrectas. Verifique su correo y contraseña.</div>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'unauthorized'): ?>
        <div class="alert alert-error">Acceso denegado. Debe iniciar sesión para acceder al panel.</div>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'empty_fields'): ?>
        <div class="alert alert-error">Complete el correo electrónico y la contraseña.</div>
    <?php endif; ?>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'logged_out'): ?>
        <div class="alert alert-ok">Ha cerrado sesión correctamente.</div>
    <?php endif; ?>

    <form action="index.php?action=validarLogin" method="POST" class="formulario-mvc">
        <div class="campo">
            <label for="email">Correo Electrónico:</label>
            <input type="email" id="email" name="email" required placeholder="correo@ejemplo.com">
        </div>

        <div class="campo">
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required placeholder="........">
        </div>

        <button type="submit" class="btn-primary">Ingresar al Sistema</button>
    </form>
</div>
