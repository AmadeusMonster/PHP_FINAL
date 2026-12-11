<!-- ARCHIVO: views/template.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplicando el Patrón MVC - Guía 09 (ADSO SENA)</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: #1e293b;
            max-width: 960px;
            margin: 20px auto;
            padding: 0 15px;
        }
        header, nav, section, footer {
            background-color: #ffffff;
            padding: 18px 24px;
            margin: 12px 0;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }
        header {
            background-color: #1b365d;
            color: #ffffff;
            border-bottom: 4px solid #39a900;
        }
        header h1 {
            margin: 0;
            font-size: 1.5rem;
        }
        header p {
            margin: 4px 0 0;
            font-size: 0.9rem;
            color: #dbeafe;
        }
        nav a {
            margin-right: 18px;
            text-decoration: none;
            color: #003366;
            font-weight: bold;
            padding: 6px 10px;
            border-radius: 5px;
            transition: background-color 0.2s ease;
        }
        nav a:hover {
            background-color: #e2e8f0;
            color: #39a900;
        }
        section h2 {
            color: #1b365d;
            margin-top: 0;
        }
        footer {
            text-align: center;
            font-size: 0.85rem;
            color: #64748b;
        }
    </style>
</head>
<body>

<header>
    <h1>Logotipo Institucional – Soluciones Empresariales Girardot</h1>
    <p>Arquitectura Patrón Modelo-Vista-Controlador (MVC) en PHP 8.x • Aprendiz: Juan Guerrero (Ficha 3317878)</p>
</header>

<!-- Inclusión del módulo de navegación -->
<?php include __DIR__ . '/modules/navegacion.php'; ?>

<!-- Sección dinámica invocada desde el Controlador -->
<section>
    <?php
    $mvc = new MVCController();
    $mvc->enlacesPaginasController();
    ?>
</section>

<footer>
    SENA - Análisis y Desarrollo de Software (ADSO) • Guía de Aprendizaje 09
</footer>

</body>
</html>
