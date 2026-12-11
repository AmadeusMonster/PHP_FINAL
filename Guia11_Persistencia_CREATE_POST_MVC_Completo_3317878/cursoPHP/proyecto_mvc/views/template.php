<!-- ARCHIVO: views/template.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Web MVC ADSO - Guía 10</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>
    <header class="encabezado-principal">
        <h1>Plataforma de Gestión MVC – ADSO SENA</h1>
        <p>PHP 8.x • PDO • Lista Blanca • Aprendiz: Juan Guerrero (Ficha 3317878)</p>
    </header>

    <?php include __DIR__ . '/modules/nav.php'; ?>

    <main class="contenedor-principal">
        <?php
        $controller = new \App\Controllers\FormularioController();
        $controller->traerPaginaController();
        ?>
    </main>

    <footer class="pie-principal">
        <p>&copy; <?= date('Y') ?> Programa ADSO SENA – Girardot. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
