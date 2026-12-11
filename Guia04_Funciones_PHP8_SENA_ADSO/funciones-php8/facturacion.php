<?php
declare(strict_types=1);

require_once __DIR__ . "/utilidades.php";

/**
 * Calcula el subtotal bruto de una lista de productos.
 * Cada producto debe ser un arreglo asociativo con 'nombre', 'precio' y opcionalmente 'cantidad'.
 *
 * @param array<int, array{nombre: string, precio: int|float, cantidad?: int|float}> $productos
 */
function calcularSubtotalProductos(array $productos): float
{
    $subtotal = 0.0;

    foreach ($productos as $producto) {
        if (!isset($producto["precio"]) || !is_numeric($producto["precio"])) {
            throw new InvalidArgumentException("Cada producto debe incluir un 'precio' numérico válido.");
        }

        $precio = (float) $producto["precio"];
        $cantidad = isset($producto["cantidad"]) && is_numeric($producto["cantidad"])
            ? (float) $producto["cantidad"]
            : 1.0;

        if ($precio < 0.0 || $cantidad <= 0.0) {
            throw new InvalidArgumentException("El precio no puede ser negativo y la cantidad debe ser mayor a cero.");
        }

        $subtotal += $precio * $cantidad;
    }

    return round($subtotal, 2);
}

/**
 * Itera sobre los productos, aplica un porcentaje de descuento (0 a 100) y retorna el total a pagar.
 *
 * @param array<int, array{nombre: string, precio: int|float, cantidad?: int|float}> $productos
 */
function procesarPedido(array $productos, float $descuento = 0.0): float
{
    if ($descuento < 0.0 || $descuento > 100.0) {
        throw new InvalidArgumentException("El descuento debe estar entre 0 y 100.");
    }

    $subtotal = calcularSubtotalProductos($productos);
    $montoDescuento = round($subtotal * ($descuento / 100.0), 2);
    $totalAPagar = max(0.0, round($subtotal - $montoDescuento, 2));

    return $totalAPagar;
}

/**
 * Renderiza la factura HTML completa llamando a procesarPedido() y utilidades de formato/IVA.
 *
 * @param array<int, array{nombre: string, precio: int|float, cantidad?: int|float}> $productos
 */
function renderizarFacturaHTML(array $productos, float $descuento = 0.0, float $tasaIva = 0.19): string
{
    $subtotal = calcularSubtotalProductos($productos);
    $montoDescuento = round($subtotal * ($descuento / 100.0), 2);
    $baseConDescuento = max(0.0, round($subtotal - $montoDescuento, 2));
    $iva = calcularIVA($baseConDescuento, $tasaIva);
    $totalFinal = procesarPedido($productos, $descuento);
    $totalConIva = round($totalFinal + $iva, 2);

    $filasHtml = "";
    foreach ($productos as $producto) {
        $nombre = htmlspecialchars((string) ($producto["nombre"] ?? "Ítem"), ENT_QUOTES, "UTF-8");
        $cantidad = isset($producto["cantidad"]) && is_numeric($producto["cantidad"]) ? (float) $producto["cantidad"] : 1.0;
        $precio = (float) $producto["precio"];
        $importeLinea = round($precio * $cantidad, 2);

        $filasHtml .= "        <tr>
"
            . "          <td>{$nombre}</td>
"
            . "          <td>{$cantidad}</td>
"
            . "          <td>" . htmlspecialchars(formatearMoneda($precio), ENT_QUOTES, "UTF-8") . "</td>
"
            . "          <td>" . htmlspecialchars(formatearMoneda($importeLinea), ENT_QUOTES, "UTF-8") . "</td>
"
            . "        </tr>
";
    }

    return <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Factura - Sistema de Facturación PHP 8.x</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 2rem; color: #1f2937; }
    .factura { max-width: 720px; margin: 0 auto; border: 1px solid #d1d5db; border-radius: 8px; padding: 1.5rem; }
    table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
    th, td { border: 1px solid #e5e7eb; padding: 0.6rem; text-align: left; }
    th { background-color: #f3f4f6; }
    .resumen { margin-top: 1rem; text-align: right; }
    .total { font-weight: bold; font-size: 1.15rem; }
  </style>
</head>
<body>
  <div class="factura">
    <h2>Factura de Venta</h2>
    <p><strong>Descuento aplicado:</strong> {$descuento}% | <strong>IVA configurado:</strong> {$tasaIva}</p>
    <table>
      <thead>
        <tr>
          <th>Producto</th>
          <th>Cantidad</th>
          <th>Precio Unitario</th>
          <th>Subtotal Ítem</th>
        </tr>
      </thead>
      <tbody>
{$filasHtml}      </tbody>
    </table>
    <div class="resumen">
      <p>Subtotal bruto: <strong>{$subtotal}</strong></p>
      <p>Descuento ({$descuento}%): <strong>-{$montoDescuento}</strong></p>
      <p>Total pedido (procesarPedido): <strong>" . htmlspecialchars(formatearMoneda($totalFinal), ENT_QUOTES, "UTF-8") . "</strong></p>
      <p>IVA estimado sobre base: <strong>" . htmlspecialchars(formatearMoneda($iva), ENT_QUOTES, "UTF-8") . "</strong></p>
      <p class="total">Total con IVA: " . htmlspecialchars(formatearMoneda($totalConIva), ENT_QUOTES, "UTF-8") . "</p>
    </div>
  </div>
</body>
</html>
HTML;
}

// Ejecución de prueba cuando el script se ejecuta directamente
if (realpath((string) ($_SERVER["SCRIPT_FILENAME"] ?? "")) === __FILE__) {
    $carritoEjemplo = [
        ["nombre" => "Teclado Mecánico", "precio" => 150.00, "cantidad" => 1],
        ["nombre" => "Mouse Óptico", "precio" => 45.50, "cantidad" => 2],
        ["nombre" => "Cable USB-C", "precio" => 15.00, "cantidad" => 1],
    ];
    echo renderizarFacturaHTML($carritoEjemplo, 10.0, 0.19) . PHP_EOL;
}
