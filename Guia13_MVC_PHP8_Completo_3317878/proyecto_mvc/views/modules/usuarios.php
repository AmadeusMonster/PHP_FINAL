<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;
use function Views\e;

$usuarios = UsuarioController::listarUsuarios();
?>
<section class="card">
    <h2>Listado General de Usuarios Registrados</h2>

    <?php if (empty($usuarios)): ?>
        <p>No se encontraron registros de usuarios en la base de datos.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Usuario</th>
                    <th>Correo Electrónico</th>
                    <th>Fecha Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?= e((string) ($usuario['id'] ?? '')) ?></td>
                        <td><?= e((string) ($usuario['usuario'] ?? '')) ?></td>
                        <td><?= e((string) ($usuario['email'] ?? '')) ?></td>
                        <td><?= e((string) ($usuario['fecha_registro'] ?? '')) ?></td>
                        <td>
                            <a href="index.php?action=usuarios&amp;editar=<?= e((string) ($usuario['id'] ?? '')) ?>">Editar</a> |
                            <a href="index.php?action=usuarios&amp;borrar=<?= e((string) ($usuario['id'] ?? '')) ?>">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
