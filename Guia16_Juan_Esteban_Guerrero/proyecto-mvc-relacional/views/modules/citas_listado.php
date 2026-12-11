<?php $filas = (new \App\Controllers\CitaController())->listar(); ?>
<h2>Citas</h2>
<div class="t"><table><tr><th>ID</th><th>Cliente</th><th>Teléfono</th><th>Servicio</th><th>Fecha y hora</th><th>Estado</th></tr>
<?php foreach ($filas as $f): ?><tr><?php foreach ($f as $v): ?><td><?= e($v) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
<?php if (!$filas): ?><tr><td colspan="6">No hay citas registradas.</td></tr><?php endif; ?>
</table></div>
