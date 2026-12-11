<?php

declare(strict_types=1);

use App\Controllers\FormularioController;

$formulario = new FormularioController();
$moduloActual = $formulario->traerPaginaController();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema ADSO - Arquitectura MVC PHP 8.x</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; margin: 24px; background: #f4f7f9; color: #1f2937; }
        .navbar { display: flex; gap: 12px; margin-bottom: 20px; padding: 12px; background: #1b365d; border-radius: 6px; }
        .navbar a { color: #ffffff; text-decoration: none; padding: 6px 12px; border-radius: 4px; }
        .navbar a.active, .navbar a:hover { background: #00a896; }
        .card { background: #ffffff; padding: 20px; border-radius: 8px; border: 1px solid #e5e7eb; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        .data-table th, .data-table td { border: 1px solid #d1d5db; padding: 10px; text-align: left; }
        .data-table th { background: #eef2f7; color: #1b365d; }
        .form-group { margin-bottom: 12px; }
        .form-group label { display: block; margin-bottom: 4px; font-weight: bold; }
        .form-group input { width: 100%; max-width: 380px; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; }
        .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-primary { background: #1b365d; color: #ffffff; }
        .alert { margin-top: 14px; padding: 10px 14px; border-radius: 4px; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-danger { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <?php require_once 'views/modules/nav.php'; ?>
    <main>
        <?php require_once $moduloActual; ?>
    </main>
</body>
</html>
