<?php $filas = (new \App\Controllers\ProductoController())->listar(); ?>
<h2>Inventario de productos</h2>
<div class="t"><table><tr><th>ID</th><th>Código</th><th>Producto</th><th>Categoría</th><th>Precio</th><th>Stock</th></tr>
<?php foreach ($filas as $f): ?><tr><td><?= e($f['id']) ?></td><td><?= e($f['codigo']) ?></td><td><?= e($f['nombre']) ?></td><td><?= e($f['categoria']) ?></td><td>$<?= number_format((float)$f['precio'], 2) ?></td><td><?= e($f['stock']) ?></td></tr><?php endforeach; ?>
<?php if (!$filas): ?><tr><td colspan="6">No hay productos registrados.</td></tr><?php endif; ?>
</table></div>
