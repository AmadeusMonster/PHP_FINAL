<?php
declare(strict_types=1);
function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

spl_autoload_register(function (string $clase): void {
    $p = explode('\\', $clase);                       // App\Models\X -> models/X.php
    if ($p[0] === 'App') require __DIR__ . '/' . strtolower($p[1]) . "/{$p[2]}.php";
});

ob_start(); // permite redirigir desde las vistas
require 'views/template.php';
