<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 05 - Numeral 3.4.1: Taller de Aplicación (Sistema de Tarifas de Servicio Web)
 *
 * Calcula la tarifa de facturación API según el día de la semana y el volumen acumulado.
 * - Lunes a Viernes: $0.10 por petición.
 * - Sábado: 20% de descuento ($0.08).
 * - Domingo: 50% de descuento ($0.05).
 * - Volumen > 1,000 peticiones: 5% de descuento adicional mediante iteración condicional.
 */

function calcularFacturacionServicioWeb(string $diaSemana, int $peticiones): array
{
    $tarifaBase = 0.10;
    $diaNormalizado = strtolower(trim($diaSemana));

    // Selección estricta de tarifa según día de la semana mediante match (PHP 8.x)
    $tarifaAplicada = match ($diaNormalizado) {
        'sabado', 'sábado' => $tarifaBase * 0.80,   // Descuento 20%
        'domingo' => $tarifaBase * 0.50,            // Descuento 50%
        'lunes', 'martes', 'miercoles', 'miércoles', 'jueves', 'viernes' => $tarifaBase,
        default => $tarifaBase,
    };

    $subtotal = 0.0;
    $descuentoVolumen = false;

    // Iteración controlada por bloques de peticiones para acumular consumo y evaluar umbral
    $contador = 1;
    while ($contador <= $peticiones) {
        $subtotal += $tarifaAplicada;
        if ($contador > 1000 && !$descuentoVolumen) {
            $descuentoVolumen = true;
        }
        $contador++;
    }

    $totalFinal = $descuentoVolumen ? ($subtotal * 0.95) : $subtotal;

    return [
        'dia' => ucfirst($diaNormalizado),
        'peticiones' => $peticiones,
        'tarifa_unitaria' => $tarifaAplicada,
        'subtotal' => $subtotal,
        'aplica_descuento_volumen' => $descuentoVolumen,
        'total_pagar' => $totalFinal,
    ];
}

// Prueba demostrativa del Taller 3.4.1
$resultadoTaller = calcularFacturacionServicioWeb('Sabado', 1250);

echo "<h2>Taller 3.4.1 - Facturación Servicio Web API</h2>";
echo "<strong>Día de Consumo:</strong> " . $resultadoTaller['dia'] . "<br>";
echo "<strong>Peticiones Procesadas:</strong> " . number_format($resultadoTaller['peticiones']) . "<br>";
echo "<strong>Tarifa Unitaria Aplicada:</strong> $" . number_format($resultadoTaller['tarifa_unitaria'], 4) . " USD<br>";
echo "<strong>Subtotal Bruto:</strong> $" . number_format($resultadoTaller['subtotal'], 2) . " USD<br>";
echo "<strong>Descuento por Volumen (>1,000 req - 5%):</strong> " . ($resultadoTaller['aplica_descuento_volumen'] ? "SÍ APLICADO" : "NO APLICA") . "<br>";
echo "<strong>Total Neto a Facturar:</strong> $" . number_format($resultadoTaller['total_pagar'], 2) . " USD<br>";
