<?php
declare(strict_types=1);

// reto_inventario.php - Sistema backend de inventario para Girardot

/**
 * Calcula el valor total del inventario de un producto.
 */
function calcularValorStock(int $cantidad, float $precioUnitario): float
{
    return $cantidad * $precioUnitario;
}

$producto = [
    "sku" => "PROD-GIR-104",
    "descripcion" => "Aire acondicionado inverter 12000 BTU",
    "stock" => 15,
    "precio_costo" => 1450000.50,
    "activo" => true,
];

// Validación básica de los tipos recibidos.
if (
    !is_string($producto["sku"]) ||
    !is_string($producto["descripcion"]) ||
    !is_int($producto["stock"]) ||
    !is_float($producto["precio_costo"]) ||
    !is_bool($producto["activo"])
) {
    throw new InvalidArgumentException("Los datos del producto no tienen los tipos esperados.");
}

// Conversión explícita del arreglo asociativo a stdClass.
$productoObj = (object) $producto;

// Cálculo del valor total del stock.
$totalStock = calcularValorStock($productoObj->stock, $productoObj->precio_costo);

// Reporte del inventario.
echo "<h1>REPORTE DE INVENTARIO - SUCURSAL GIRARDOT</h1>";
echo "SKU: " . htmlspecialchars($productoObj->sku) . "<br>";
echo "Producto: " . htmlspecialchars($productoObj->descripcion) . "<br>";
echo "Unidades en stock: " . $productoObj->stock . "<br>";
echo "Precio unitario: $" . number_format($productoObj->precio_costo, 2, ',', '.') . " COP<br>";
echo "Valor total del stock: $" . number_format($totalStock, 2, ',', '.') . " COP<br>";
echo "Estado: " . ($productoObj->activo ? "Activo" : "Inactivo") . "<hr>";

echo "<h3>Auditoría de memoria del objeto:</h3>";
var_dump($productoObj);
