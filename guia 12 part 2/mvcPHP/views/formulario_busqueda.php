<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Usuarios ADSO SENA - MVC</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f6f9; color: #1f2937; margin: 0; padding: 30px; }
        .container { max-width: 720px; margin: auto; background: #fff; padding: 25px 30px; border-radius: 10px; box-shadow: 0 4px 14px rgba(0,0,0,0.08); }
        h2 { color: #1b365d; margin-top: 0; border-bottom: 3px solid #39a900; padding-bottom: 8px; }
        .nav { margin-bottom: 20px; }
        .nav a { text-decoration: none; color: #1b365d; font-weight: 600; margin-right: 15px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input[type="number"] { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; margin-bottom: 14px; }
        button { background: #1b365d; color: #fff; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer; font-weight: 600; }
        button:hover { background: #264b82; }
        .card { background: #f0fdf4; border: 1px solid #86efac; padding: 15px; border-radius: 6px; margin-top: 20px; }
        .alert { background: #fef3c7; border: 1px solid #fcd34d; padding: 12px; border-radius: 6px; margin-top: 15px; }
    </style>
    <script>
        // Primer Filtro: Validación del lado del cliente (JavaScript)
        function validarFormularioCliente(event) {
            const inputId = document.getElementById('usuario_id').value.trim();
            if (inputId === '' || isNaN(inputId) || parseInt(inputId, 10) <= 0) {
                alert('Filtro Vista (Cliente): Ingrese un ID numérico válido mayor a 0 antes de enviar la petición.');
                event.preventDefault();
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
<div class="container">
    <div class="nav">
        <a href="index.php?route=empresas">Reto 3.4.2: Registro Empresas Girardot</a>
        <a href="index.php?route=usuarios">Ejercicio 3.3: Consulta Usuarios MVC</a>
    </div>

    <h2>Módulo de Consulta Arquitectura MVC (Ejercicio 3.3)</h2>
    <form action="index.php?route=usuarios&action=buscar" method="POST" onsubmit="return validarFormularioCliente(event)">
        <label for="usuario_id">Código de Usuario (Prueba con 105 o 106):</label>
        <input type="number" id="usuario_id" name="usuario_id" min="1" required placeholder="Ej. 105">
        <button type="submit">Consultar en Servidor</button>
    </form>

    <?php if (!empty($mensajeInfo)): ?>
        <div class="alert"><?= htmlspecialchars($mensajeInfo, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (!empty($usuarioEncontrado)): ?>
        <div class="card">
            <strong>Usuario Encontrado:</strong><br>
            ID: <?= (int) $usuarioEncontrado['id_usuario'] ?><br>
            Nombre: <?= htmlspecialchars((string) $usuarioEncontrado['nombre'], ENT_QUOTES, 'UTF-8') ?><br>
            Email: <?= htmlspecialchars((string) $usuarioEncontrado['email'], ENT_QUOTES, 'UTF-8') ?><br>
            Rol: <?= htmlspecialchars((string) $usuarioEncontrado['rol'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
