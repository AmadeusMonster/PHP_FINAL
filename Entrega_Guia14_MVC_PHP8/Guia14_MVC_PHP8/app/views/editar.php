<?php require_once __DIR__ . '/../core/Security.php'; ?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Editar usuario</title>
<style>body{font-family:Arial;background:#f3f4f6;padding:32px;color:#172033}main{max-width:600px;margin:auto;background:white;padding:28px;border-radius:12px}
label{display:block;margin-top:16px}input{width:100%;padding:10px;box-sizing:border-box;margin-top:6px}button,a{display:inline-block;margin-top:20px;padding:10px 14px;background:#166534;color:white;border:0;border-radius:6px;text-decoration:none}</style>
</head><body><main>
<h1>Actualizar usuario</h1>
<form method="post" action="index.php?accion=actualizar">
<input type="hidden" name="id" value="<?= (int)$usuario['id'] ?>">
<input type="hidden" name="csrf_token" value="<?= Security::escapar(Security::csrfToken()) ?>">
<label for="usuario">Nombre de usuario</label>
<input id="usuario" name="usuario" type="text" maxlength="100" required value="<?= Security::escapar($usuario['usuario']) ?>">
<label for="email">Correo electrónico</label>
<input id="email" name="email" type="email" maxlength="150" required value="<?= Security::escapar($usuario['email']) ?>">
<button type="submit">Guardar cambios</button>
<a href="index.php?accion=listar">Cancelar</a>
</form></main></body></html>
