<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 02 - Numeral 3.4.1: Taller de Aplicación (Modelamiento de Servicios Empresariales en Girardot)
 */

// 1. Declaración de variables escalares: nombre de empresa (string) y año de fundación (int)
$nombreEmpresa = "EcoTurismo Río Magdalena Girardot S.A.S.";
$anioFundacion = 2019;

// 2. Arreglo asociativo $servicio con llaves obligatorias
$servicio = [
    "nombre" => "Tour Náutico y Avistamiento en el Río Magdalena",
    "precio" => 120000.00,
    "disponible" => true,
    "categoria" => "Turismo Ecológico y Aventura"
];

// 3. Conversión explícita (casting) del arreglo asociativo a objeto stdClass
$servicioObj = (object) $servicio;

// 4. Impresión mediante plantilla HTML consumiendo las propiedades del objeto ($servicioObj->propiedad)
$estadoTexto = $servicioObj->disponible ? "Disponible para reserva inmediata" : "No disponible temporalmente";
$precioFormateado = number_format($servicioObj->precio, 2, ',', '.');

echo "<h2>Ficha Técnica de Servicio Empresarial - Girardot</h2>";
echo "<strong>Empresa Prestadora:</strong> $nombreEmpresa (Fundada en $anioFundacion)<br>";
echo "<hr>";
echo "<strong>Nombre del Servicio:</strong> {$servicioObj->nombre}<br>";
echo "<strong>Categoría:</strong> {$servicioObj->categoria}<br>";
echo "<strong>Tarifa por Persona:</strong> \$$precioFormateado COP<br>";
echo "<strong>Estado Operativo:</strong> $estadoTexto<br>";
