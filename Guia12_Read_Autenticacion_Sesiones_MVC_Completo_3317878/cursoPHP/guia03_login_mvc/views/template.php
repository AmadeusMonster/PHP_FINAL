<!-- ARCHIVO: views/template.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autenticación y Sesiones MVC - Guía 12 (ADSO SENA)</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; color: #1e293b; max-width: 960px; margin: 20px auto; padding: 0 15px; }
        .encabezado-principal { background: #1b365d; color: #fff; padding: 18px 24px; border-radius: 8px; border-bottom: 4px solid #39a900; }
        .encabezado-principal h1 { margin: 0; font-size: 1.4rem; }
        .encabezado-principal p { margin: 4px 0 0; font-size: 0.9rem; color: #dbeafe; }
        .navegacion-principal { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 16px; margin: 12px 0; }
        .nav-list { list-style: none; display: flex; flex-wrap: wrap; align-items: center; gap: 14px; margin: 0; padding: 0; }
        .nav-link { text-decoration: none; font-weight: 600; color: #1b365d; padding: 6px 10px; border-radius: 5px; }
        .nav-link:hover { background: #e2e8f0; color: #39a900; }
        .contenedor-principal { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 22px 26px; min-height: 220px; }
        .campo { margin-bottom: 14px; }
        .campo label { display: block; font-weight: 600; margin-bottom: 5px; }
        .campo input, .campo select { width: 100%; max-width: 420px; padding: 9px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        .btn-primary { display: inline-block; background: #39a900; color: #fff; text-decoration: none; border: none; padding: 10px 18px; border-radius: 6px; font-weight: 700; cursor: pointer; }
        .btn-danger { display: inline-block; background: #dc2626; color: #fff; text-decoration: none; border: none; padding: 7px 14px; border-radius: 6px; font-weight: 600; font-size: 0.9rem; }
        .alert { padding: 12px 14px; border-radius: 6px; margin-bottom: 14px; font-weight: 500; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; }
        .alert-ok { background: #dcfce7; border: 1px solid #86efac; color: #166534; }
        .pie-principal { margin-top: 14px; text-align: center; font-size: 0.85rem; color: #64748b; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <?php include __DIR__ . '/modules/nav.php'; ?>

    <main class="contenedor-principal">
        <?php
        $controller = new \App\Controllers\FormularioController();
        $controller->traerPaginaController();
        ?>
    </main>

    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
