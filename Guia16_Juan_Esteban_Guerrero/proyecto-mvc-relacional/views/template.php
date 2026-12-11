<?php
declare(strict_types=1);
$accion = is_string($_GET['action'] ?? null) ? $_GET['action'] : 'inicio';
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Guía 16 - Relación 1:N</title>
<style>
body{font-family:system-ui,sans-serif;max-width:850px;margin:auto;padding:1rem;color:#222}
nav a{display:inline-block;margin:0 .8rem .5rem 0;color:#17603a}
input,select,button{display:block;width:100%;max-width:400px;padding:.5rem;margin:.2rem 0 .8rem;box-sizing:border-box}
table{border-collapse:collapse;width:100%}th,td{border:1px solid #ccc;padding:.4rem;text-align:left}.t{overflow-x:auto}
</style></head><body>
<nav><a href="index.php">Inicio</a><a href="?action=categoria_registrar">Categorías</a><a href="?action=productos_crear">Nuevo producto</a><a href="?action=productos">Productos</a><a href="?action=cita_registrar">Nueva cita</a><a href="?action=citas">Citas</a></nav>
<?php if (($_GET['msg'] ?? '') === 'ok'): ?><p><strong>Registro guardado correctamente.</strong></p><?php endif; ?>
<?php require \App\Models\Enlaces::ruta($accion); ?>
</body></html>
