<?php
declare(strict_types=1);

/**
 * Calcula el valor del IVA a partir de un monto y una tasa decimal (por defecto 19%).
 */
function calcularIVA(float $monto, float $tasa = 0.19): float
{
    if ($monto < 0.0) {
        throw new InvalidArgumentException("El monto no puede ser negativo.");
    }
    if ($tasa < 0.0) {
        throw new InvalidArgumentException("La tasa de impuesto no puede ser negativa.");
    }

    return round($monto * $tasa, 2);
}

/**
 * Formatea una cantidad numérica como moneda con símbolo $ y dos decimales.
 */
function formatearMoneda(float $cantidad): string
{
    $signo = $cantidad < 0.0 ? "-$" : "$";
    return $signo . number_format(abs($cantidad), 2, ".", ",");
}
