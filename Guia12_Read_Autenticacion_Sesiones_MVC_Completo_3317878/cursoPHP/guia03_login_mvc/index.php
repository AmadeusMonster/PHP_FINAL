<?php
declare(strict_types=1);

/**
 * ARCHIVO: index.php
 * DESCRIPCIÓN: Front Controller / Punto de entrada único con autenticación y sesiones
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */

ob_start();

// Importar los modelos
require_once __DIR__ . '/models/Conexion.php';
require_once __DIR__ . '/models/Enlaces.php';
require_once __DIR__ . '/models/UsuarioModel.php';

// Importar middleware y controladores
require_once __DIR__ . '/middleware/SessionGuard.php';
require_once __DIR__ . '/controllers/FormularioController.php';
require_once __DIR__ . '/controllers/AuthController.php';

$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();

ob_end_flush();
