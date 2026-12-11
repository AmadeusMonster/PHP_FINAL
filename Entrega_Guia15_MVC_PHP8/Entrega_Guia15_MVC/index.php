<?php
declare(strict_types=1);
require_once __DIR__.'/helpers/helpers.php';
require_once __DIR__.'/models/Conexion.php';
require_once __DIR__.'/models/Enlaces.php';
require_once __DIR__.'/models/UsuarioModel.php';
require_once __DIR__.'/middleware/SessionGuard.php';
require_once __DIR__.'/controllers/FormularioController.php';
require_once __DIR__.'/controllers/AuthController.php';
require_once __DIR__.'/controllers/UsuarioController.php';
require_once __DIR__.'/controllers/RouterController.php';
\App\Controllers\RouterController::dispatch();
$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();
