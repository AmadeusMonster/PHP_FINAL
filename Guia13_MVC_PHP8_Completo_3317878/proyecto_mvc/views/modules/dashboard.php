<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;

$totalUsuarios = count(UsuarioController::listarUsuarios());
?>
<section class="card">
    <h2>Panel Principal - Sistema ADSO (PHP 8.x MVC)</h2>
    <p>Arquitectura desacoplada con lectura multirregistro mediante <code>PDOStatement::fetchAll(PDO::FETCH_ASSOC)</code>, sintaxis alternativa y desinfección XSS.</p>
    <p><strong>Usuarios registrados actualmente:</strong> <?= (int) $totalUsuarios ?></p>
</section>
