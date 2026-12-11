<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alerta de Validación - Arquitectura MVC</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #fef2f2; color: #7f1d1d; padding: 40px; }
        .box { max-width: 600px; margin: auto; background: #fff; border-left: 6px solid #dc2626; padding: 24px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        a { display: inline-block; margin-top: 14px; color: #1b365d; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
<div class="box">
    <h2>Solicitud Detenida por Capa de Seguridad</h2>
    <p><?= htmlspecialchars($mensajeError ?? 'Error inesperado en la solicitud.', ENT_QUOTES, 'UTF-8') ?></p>
    <a href="index.php">&larr; Volver al inicio</a>
</div>
</body>
</html>
