<?php
declare(strict_types=1);

require_once __DIR__ . "/funciones01.php";
require_once __DIR__ . "/funciones02.php";
require_once __DIR__ . "/funciones03.php";
require_once __DIR__ . "/utilidades.php";
require_once __DIR__ . "/procesamiento.php";
require_once __DIR__ . "/facturacion.php";

$iva = calcularIVA(100000.0);
assert($iva === 19000.0, "Fallo calcularIVA default");

$ivaCustom = calcularIVA(100000.0, 0.05);
assert($ivaCustom === 5000.0, "Fallo calcularIVA custom");

$moneda = formatearMoneda(12500.5);
assert($moneda === "$12,500.50", "Fallo formatearMoneda: got {$moneda}");

$edad = calcularEdad(2000, 2026);
assert($edad === 26, "Fallo calcularEdad: got {$edad}");

$items = [
    ["nombre" => "Libro PHP", "precio" => 50.0, "cantidad" => 2], // 100
    ["nombre" => "Cuaderno", "precio" => 20.0, "cantidad" => 1],  // 20 -> total 120
];
$totalConDescuento = procesarPedido($items, 25.0); // 120 - 30 = 90.0
assert($totalConDescuento === 90.0, "Fallo procesarPedido: got {$totalConDescuento}");

$html = renderizarFacturaHTML($items, 25.0, 0.19);
assert(str_contains($html, "Factura de Venta"), "Fallo renderizarFacturaHTML");

echo "ALL_TESTS_PASSED" . PHP_EOL;
