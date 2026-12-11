<?php
$editing = null;
$selected = [];
if (isset($_GET['editar'])) {
    $editing = null;
    foreach ($profesionales as $item) { if ((int)$item['id'] === (int)$_GET['editar']) { $editing = $item; break; } }
    if ($editing) $selected = $servicioModel->serviciosDeProfesional((int)$editing['id']);
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>ZENITH | Profesionales y servicios</title>
<link rel="stylesheet" href="assets/app.css">
</head>
<body>
<header class="top"><div><span class="brand">ZENITH</span><small>Gestión de citas y flujo de pacientes</small></div><span class="tag">Módulo N:M</span></header>
<main class="wrap">
<section class="intro"><p class="eyebrow">ADMINISTRACIÓN</p><h1>Profesionales y servicios</h1>
<p>Asigne varios servicios a cada profesional. Un servicio también puede estar disponible con varios profesionales.</p></section>
<?php if ($msg = get_flash('ok')): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = get_flash('error')): ?><div class="alert error"><?= e($msg) ?></div><?php endif; ?>

<section class="panel">
<h2><?= $editing ? 'Editar profesional' : 'Registrar profesional' ?></h2>
<form method="post" action="index.php?action=guardar"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf'] ?? '') ?>">
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf'] ?? '') ?>"><input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">
<div class="fields">
<label>Nombre completo<input required name="nombre" maxlength="120" value="<?= e($editing['nombre'] ?? '') ?>"></label>
<label>Documento<input required name="documento" maxlength="30" value="<?= e($editing['documento'] ?? '') ?>"></label>
<label>Teléfono<input name="telefono" maxlength="25" value="<?= e($editing['telefono'] ?? '') ?>"></label>
<label>Correo<input type="email" name="correo" maxlength="150" value="<?= e($editing['correo'] ?? '') ?>"></label>
<label>Especialidad<input name="especialidad" maxlength="120" value="<?= e($editing['especialidad'] ?? '') ?>"></label>
<label>Estado<select name="estado"><option value="activo" <?= ($editing['estado'] ?? '')==='activo'?'selected':'' ?>>Activo</option><option value="inactivo" <?= ($editing['estado'] ?? '')==='inactivo'?'selected':'' ?>>Inactivo</option></select></label>
</div>
<h3>Servicios que puede realizar</h3>
<div class="checks">
<?php foreach ($servicios as $s): ?>
<label class="check"><input type="checkbox" name="servicios[]" value="<?= (int)$s['id'] ?>" <?= in_array((int)$s['id'], $selected, true)?'checked':'' ?>>
<span><b><?= e($s['nombre']) ?></b><small><?= (int)$s['duracion_minima'] ?>–<?= (int)$s['duracion_maxima'] ?> min</small></span></label>
<?php endforeach; ?>
</div>
<div class="actions"><button class="btn" type="submit"><?= $editing ? 'Guardar cambios' : 'Registrar profesional' ?></button>
<?php if ($editing): ?><a class="btn secondary" href="index.php">Cancelar edición</a><?php endif; ?></div>
</form>
</section>

<section class="panel"><div class="section-head"><h2>Profesionales registrados</h2><span class="count"><?= count($profesionales) ?> registros</span></div>
<div class="table-scroll"><table><thead><tr><th>Profesional</th><th>Documento</th><th>Especialidad</th><th>Servicios asignados</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
<?php foreach ($profesionales as $p): ?><tr>
<td><b><?= e($p['nombre']) ?></b><small><?= e($p['correo'] ?? '') ?></small></td><td><?= e($p['documento']) ?></td><td><?= e($p['especialidad'] ?? '—') ?></td><td><?= (int)$p['total_servicios'] ?></td>
<td><span class="state <?= e($p['estado']) ?>"><?= e(ucfirst($p['estado'])) ?></span></td>
<td class="actions-cell"><a href="index.php?editar=<?= (int)$p['id'] ?>">Editar</a>
<form method="post" action="index.php?action=eliminar" onsubmit="return confirm('¿Eliminar este profesional y sus asignaciones?')"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf'] ?? '') ?>"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf'] ?? '') ?>"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="link danger" type="submit">Eliminar</button></form></td>
</tr><?php endforeach; ?>
<?php if (!$profesionales): ?><tr><td colspan="6">No hay profesionales registrados.</td></tr><?php endif; ?>
</tbody></table></div></section>

<section class="panel"><h2>Relaciones profesional–servicio</h2><p class="muted">Vista de las asignaciones guardadas en la tabla pivote.</p>
<div class="table-scroll"><table><thead><tr><th>Profesional</th><th>Servicio</th><th>Fecha de asignación</th></tr></thead><tbody>
<?php foreach ($asignaciones as $a): ?><tr><td><?= e($a['profesional']) ?></td><td><?= e($a['servicio']) ?></td><td><?= e($a['asignado_en']) ?></td></tr><?php endforeach; ?>
<?php if (!$asignaciones): ?><tr><td colspan="3">Aún no existen asignaciones.</td></tr><?php endif; ?>
</tbody></table></div></section>
<footer>ZENITH · Prototipo académico del módulo de asignación de servicios</footer>
</main></body></html>
