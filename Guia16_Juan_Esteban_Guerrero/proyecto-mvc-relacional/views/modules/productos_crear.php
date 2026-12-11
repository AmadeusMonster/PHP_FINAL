<?php $c = new \App\Controllers\ProductoController(); $c->registrar(); ?>
<h2>Registrar producto</h2><p><?= e($c->error) ?></p>
<form method="post">
<label>Categoría<select name="categoria_id" required><option value="">-- Seleccione --</option>
<?php foreach ($c->categorias() as $x): ?><option value="<?= e($x['id']) ?>"><?= e($x['nombre']) ?></option><?php endforeach; ?>
</select></label>
<label>Código<input name="codigo" maxlength="50" required></label>
<label>Nombre<input name="nombre" maxlength="150" required></label>
<label>Precio<input type="number" step="0.01" min="0" name="precio" required></label>
<label>Stock<input type="number" min="0" name="stock" required></label>
<button>Guardar producto</button>
</form>
