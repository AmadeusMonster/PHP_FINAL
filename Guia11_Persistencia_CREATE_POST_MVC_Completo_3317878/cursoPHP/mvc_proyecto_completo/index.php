<?php
declare(strict_types=1);

/**
 * ARCHIVO: index.php
 * DESCRIPCIÓN: Controlador Frontal / único punto de acceso a la aplicación MVC
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 */

// Requerimos obligatoriamente los archivos del controlador y del modelo
require_once __DIR__ . '/controllers/controller.php';
require_once __DIR__ . '/models/model.php';

// Instanciamos el controlador principal
$mvc = new MVCController();

// Ejecutamos el método que despliega la plantilla base
$mvc->plantilla();
