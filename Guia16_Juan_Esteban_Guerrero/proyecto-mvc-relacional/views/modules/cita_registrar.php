<?php $c = new \App\Controllers\CitaController(); $c->registrar(); ?>
<h2>Registrar cita</h2><p><?= e($c->error) ?></p>
<form method="post">
<label>Cliente<select name="cliente_id" required><option value="">-- Seleccione --</option>
<?php foreach ($c->clientes() as $x): ?><option value="<?= e($x['id']) ?>"><?= e($x['nombre']) ?></option><?php endforeach; ?>
</select></label>
<label>Servicio<input name="servicio" maxlength="100" required></label>
<label>Fecha y hora<input type="datetime-local" name="fecha_hora" required></label>
<button>Guardar cita</button>
</form>
