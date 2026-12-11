<?php
require_once __DIR__ . '/../core/Security.php';
$estado = $_GET['estado'] ?? '';
$avisos = [
    'actualizado' => 'Usuario actualizado correctamente.',
    'eliminado' => 'Usuario desactivado correctamente (borrado lógico).',
    'no_encontrado' => 'No se encontró un usuario activo para desactivar.'
];
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Administración de usuarios</title>
<style>
body{font-family:Arial,sans-serif;background:#f3f4f6;margin:0;padding:32px;color:#172033}
main{max-width:900px;margin:auto;background:white;padding:28px;border-radius:12px}
table{width:100%;border-collapse:collapse;margin-top:18px}th,td{padding:12px;border-bottom:1px solid #ddd;text-align:left}
a,.btn{display:inline-block;padding:8px 12px;border-radius:6px;background:#166534;color:white;text-decoration:none;border:0;cursor:pointer}
form{display:inline}.delete{background:#991b1b}.notice{padding:12px;background:#dcfce7;border-radius:6px}
</style>
</head>
<body><main>
<h1>Usuarios activos</h1>
<?php if (isset($avisos[$estado])): ?><p class="notice"><?= Security::escapar($avisos[$estado]) ?></p><?php endif; ?>
<table><thead><tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Registro</th><th>Acciones</th></tr></thead><tbody>
<?php foreach ($usuarios as $u): ?>
<tr>
<td><?= Security::escapar($u['id']) ?></td>
<td><?= Security::escapar($u['usuario']) ?></td>
<td><?= Security::escapar($u['email']) ?></td>
<td><?= Security::escapar($u['fecha_registro']) ?></td>
<td>
<a href="index.php?accion=editar&id=<?= (int)$u['id'] ?>">Editar</a>
<form method="post" action="index.php?accion=eliminar" onsubmit="return confirm('¿Desea desactivar este usuario?');">
<input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
<input type="hidden" name="csrf_token" value="<?= Security::escapar(Security::csrfToken()) ?>">
<button class="btn delete" type="submit">Eliminar</button>
</form>
</td></tr>
<?php endforeach; ?>
<?php if (!$usuarios): ?><tr><td colspan="5">No hay usuarios activos.</td></tr><?php endif; ?>
</tbody></table>
</main></body></html>
