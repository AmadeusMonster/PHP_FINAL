<?php
\App\Middleware\SessionGuard::iniciarSesion();
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>MVC refactorizado</title></head>
<body><h1>Proyecto MVC refactorizado</h1>
<nav><a href="index.php?action=index">Inicio</a> | <a href="index.php?action=login">Login</a> | <a href="index.php?action=usuarios">Usuarios</a></nav>
<main><?php (new \App\Controllers\FormularioController())->traerPaginaController(); ?></main></body></html>
