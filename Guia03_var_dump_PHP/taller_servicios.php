<?php
declare(strict_types=1);

// taller_servicios.php - Oferta turística de Girardot

$empresa = "Girardot Travel & Tours";
$fundacion = 2018;

$servicio = [
    "nombre" => "Paseo náutico por el río Magdalena",
    "precio_cop" => 85000.00,
    "disponible" => true,
    "categoria" => "Ecoturismo",
];

// Conversión del arreglo asociativo a un objeto stdClass.
$servicioObj = (object) $servicio;

// Presentación de la ficha del servicio.
echo "<h2>Ficha Técnica del Servicio</h2>";
echo "Empresa: " . htmlspecialchars($empresa) . " (Fundada en " . $fundacion . ")<br>";
echo "Servicio: " . htmlspecialchars($servicioObj->nombre) . "<br>";
echo "Precio COP: $" . number_format($servicioObj->precio_cop, 2, ',', '.') . "<br>";
echo "Categoría: " . htmlspecialchars($servicioObj->categoria) . "<br>";
echo "Estado: " . ($servicioObj->disponible ? "Disponible" : "Agotado") . "<br>";

echo "<h3>Inspección diagnóstica de memoria:</h3>";
var_dump($servicioObj);
