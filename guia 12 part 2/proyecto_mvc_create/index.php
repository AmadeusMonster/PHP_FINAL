<?php
declare(strict_types=1);

/**
 * ARCHIVO: index.php
 * DESCRIPCIÓN: Front Controller / Punto de entrada único con soporte PRG
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */

ob_start();

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Conexion.php';
require_once __DIR__ . '/models/Enlaces.php';
require_once __DIR__ . '/models/UsuarioModel.php';
require_once __DIR__ . '/controllers/FormularioController.php';

$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();

ob_end_flush();
