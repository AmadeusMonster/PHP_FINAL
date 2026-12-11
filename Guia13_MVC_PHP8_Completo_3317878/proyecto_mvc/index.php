<?php

declare(strict_types=1);

// Importar helper de desinfección XSS
require_once 'views/helpers.php';

// Importar configuración y modelos
require_once 'config/Database.php';
require_once 'models/Conexion.php';
require_once 'models/Enlaces.php';
require_once 'models/UsuarioModel.php';

// Importar middleware y controladores
require_once 'Middleware/SessionGuard.php';
require_once 'controllers/FormularioController.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/UsuarioController.php';

$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();
