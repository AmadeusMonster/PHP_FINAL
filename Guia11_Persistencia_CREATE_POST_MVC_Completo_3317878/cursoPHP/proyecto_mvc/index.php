<?php
declare(strict_types=1);

/**
 * ARCHIVO: index.php
 * DESCRIPCIÓN: Front Controller / Punto de entrada único de la aplicación MVC
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Conexion.php';
require_once __DIR__ . '/models/Enlaces.php';
require_once __DIR__ . '/controllers/FormularioController.php';
require_once __DIR__ . '/controllers/PerfilController.php';

$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();
