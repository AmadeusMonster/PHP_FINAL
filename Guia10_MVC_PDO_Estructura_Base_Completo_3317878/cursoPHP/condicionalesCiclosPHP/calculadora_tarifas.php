<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 05 - Numeral 3.4.2: Reto de Programación (Calculadora de Descuentos Dinámicos)
 *
 * Simula la facturación en lote de 10 clientes con montos y días variables,
 * aplicando strict_types=1, expresión match() y ciclo for controlado.
 */

/**
 * Calcula la tarifa unitaria con descuento según el día usando match().
 */
function obtenerTarifaPorDia(string $dia): float
{
    $tarifaBase = 0.10;

    return match (strtolower(trim($dia))) {
        'sabado', 'sábado' => $tarifaBase * 0.80,   // 20% descuento
        'domingo' => $tarifaBase * 0.50,            // 50% descuento
        default => $tarifaBase,                     // Lunes a Viernes tarifa plena
    };
}

/**
 * Calcula el detalle completo de facturación de un cliente.
 */
function liquidarCliente(string $nombreCliente, string $dia, int $peticiones): array
{
    $tarifaUnitaria = obtenerTarifaPorDia($dia);
    $subtotal = $peticiones * $tarifaUnitaria;
    $tieneBonoVolumen = $peticiones > 1000;
    $total = $tieneBonoVolumen ? ($subtotal * 0.95) : $subtotal;

    return [
        'cliente' => $nombreCliente,
        'dia' => $dia,
        'peticiones' => $peticiones,
        'tarifa' => $tarifaUnitaria,
        'bono_5' => $tieneBonoVolumen,
        'total' => $total,
    ];
}

// Lote de 10 clientes empresariales con consumos y días variables
$loteClientes = [
    ['nombre' => 'Cliente 01 - Hotel Río Girardot',      'dia' => 'Lunes',     'peticiones' => 850],
    ['nombre' => 'Cliente 02 - Clínica Magdalena',       'dia' => 'Martes',    'peticiones' => 1450],
    ['nombre' => 'Cliente 03 - AgroInsumos Cundinamarca','dia' => 'Miercoles', 'peticiones' => 500],
    ['nombre' => 'Cliente 04 - Supermercados El Sol',    'dia' => 'Jueves',    'peticiones' => 2300],
    ['nombre' => 'Cliente 05 - Transportes Peñalisa',    'dia' => 'Viernes',   'peticiones' => 1000],
    ['nombre' => 'Cliente 06 - Centro Comercial Oasis',  'dia' => 'Sabado',    'peticiones' => 1800],
    ['nombre' => 'Cliente 07 - Resort Campestre Ricaurte','dia' => 'Domingo',  'peticiones' => 3200],
    ['nombre' => 'Cliente 08 - Ferretería La Central',   'dia' => 'Sabado',    'peticiones' => 620],
    ['nombre' => 'Cliente 09 - Distribuidora del Sur',   'dia' => 'Domingo',   'peticiones' => 950],
    ['nombre' => 'Cliente 10 - Constructora Alto Magd.', 'dia' => 'Viernes',   'peticiones' => 4100],
];

$totalLoteFacturado = 0.0;
$totalClientes = count($loteClientes);

echo "<h1>CALCULADORA DE TARIFAS Y DESCUENTOS DINÁMICOS (LOTE 10 CLIENTES)</h1>";
echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; font-family: Arial, sans-serif;'>";
echo "<thead style='background-color: #1B365D; color: #FFFFFF;'>
        <tr>
            <th>#</th>
            <th>Cliente</th>
            <th>Día</th>
            <th>Peticiones</th>
            <th>Tarifa Unit.</th>
            <th>Bono &gt;1.000 (5%)</th>
            <th>Total Facturado</th>
        </tr>
      </thead><tbody>";

// Ciclo for controlado para liquidar los 10 clientes del lote
for ($i = 0; $i < $totalClientes; $i++) {
    $registro = $loteClientes[$i];
    $factura = liquidarCliente($registro['nombre'], $registro['dia'], $registro['peticiones']);
    $totalLoteFacturado += $factura['total'];

    $numeroFila = $i + 1;
    $etiquetaBono = $factura['bono_5'] ? 'Sí (-5%)' : 'No';

    echo "<tr>
            <td>{$numeroFila}</td>
            <td>{$factura['cliente']}</td>
            <td>{$factura['dia']}</td>
            <td align='right'>" . number_format($factura['peticiones']) . "</td>
            <td align='right'>$" . number_format($factura['tarifa'], 3) . "</td>
            <td align='center'>{$etiquetaBono}</td>
            <td align='right'><strong>$" . number_format($factura['total'], 2) . "</strong></td>
          </tr>";
}

echo "</tbody><tfoot>
        <tr style='background-color: #E8EEF5; font-weight: bold;'>
            <td colspan='6' align='right'>TOTAL ACUMULADO DEL LOTE (10 CLIENTES):</td>
            <td align='right'>$" . number_format($totalLoteFacturado, 2) . " USD</td>
        </tr>
      </tfoot></table>";
