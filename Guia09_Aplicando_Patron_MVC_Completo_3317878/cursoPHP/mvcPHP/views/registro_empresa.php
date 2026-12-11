<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reto MVC - Registro de Empresas Clientes Girardot</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f6f9; color: #1f2937; margin: 0; padding: 30px; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 25px 30px; border-radius: 10px; box-shadow: 0 4px 14px rgba(0,0,0,0.08); }
        h2 { color: #1b365d; margin-top: 0; border-bottom: 3px solid #39a900; padding-bottom: 8px; }
        .nav { margin-bottom: 20px; }
        .nav a { text-decoration: none; color: #1b365d; font-weight: 600; margin-right: 15px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        label { display: block; font-weight: 600; margin-bottom: 4px; font-size: 0.92rem; }
        input { width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { background: #39a900; color: #fff; border: none; padding: 11px 20px; border-radius: 6px; cursor: pointer; font-weight: 700; margin-top: 14px; }
        button:hover { background: #2f8c00; }
        .ok { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 12px; border-radius: 6px; margin-bottom: 16px; }
        .err { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 22px; font-size: 0.92rem; }
        th, td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; }
        th { background: #1b365d; color: #fff; }
    </style>
    <script>
        // Primer Filtro (Capa Vista - JavaScript)
        function validarEmpresaCliente(event) {
            const nit = document.getElementById('nit').value.trim();
            const razon = document.getElementById('razon_social').value.trim();
            const email = document.getElementById('email_contacto').value.trim();
            const telefono = document.getElementById('telefono').value.trim();
            const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (nit.length < 5 || razon.length < 3 || !regexEmail.test(email) || telefono.length < 7) {
                alert('Filtro Vista (JS): Complete correctamente NIT, Razón Social, Correo válido y Teléfono.');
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

    <h2>Registro de Empresas Clientes – Región de Girardot (MVC + PDO)</h2>

    <?php if (!empty($mensajeExito)): ?>
        <div class="ok"><?= htmlspecialchars($mensajeExito, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (!empty($mensajeError)): ?>
        <div class="err"><?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form action="index.php?route=empresas&action=guardar" method="POST" onsubmit="return validarEmpresaCliente(event)">
        <div class="grid">
            <div>
                <label for="nit">NIT Empresarial:</label>
                <input type="text" id="nit" name="nit" required placeholder="Ej. 901234567-8">
            </div>
            <div>
                <label for="razon_social">Razón Social:</label>
                <input type="text" id="razon_social" name="razon_social" required placeholder="Ej. Comercializadora Girardot S.A.S.">
            </div>
            <div>
                <label for="municipio">Municipio / Área de Influencia:</label>
                <input type="text" id="municipio" name="municipio" value="Girardot" required>
            </div>
            <div>
                <label for="email_contacto">Correo Electrónico Corporativo:</label>
                <input type="email" id="email_contacto" name="email_contacto" required placeholder="gerencia@empresa.com.co">
            </div>
            <div>
                <label for="telefono">Teléfono de Contacto:</label>
                <input type="text" id="telefono" name="telefono" required placeholder="Ej. 3124567890">
            </div>
        </div>
        <button type="submit">Registrar Empresa Cliente</button>
    </form>

    <h3>Empresas Clientes Registradas</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NIT</th>
                <th>Razón Social</th>
                <th>Municipio</th>
                <th>Email</th>
                <th>Teléfono</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($empresas)): ?>
                <tr><td colspan="6">No hay empresas registradas o aún no se ha importado el script SQL.</td></tr>
            <?php else: ?>
                <?php foreach ($empresas as $emp): ?>
                    <tr>
                        <td><?= (int) $emp['id_empresa'] ?></td>
                        <td><?= htmlspecialchars((string) $emp['nit'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $emp['razon_social'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $emp['municipio'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $emp['email_contacto'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $emp['telefono'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
