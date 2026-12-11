<?php $c = new \App\Controllers\CategoriaController(); $c->registrar(); ?>
<h2>Registrar categoría</h2><p><?= e($c->error) ?></p>
<form method="post">
<label>Nombre<input name="nombre" maxlength="100" required></label>
<label>Descripción<input name="descripcion" required></label>
<button>Guardar categoría</button>
</form>
