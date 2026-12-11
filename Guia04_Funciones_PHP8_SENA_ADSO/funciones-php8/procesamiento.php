<?php
declare(strict_types=1);

/**
 * Imprime un mensaje de bienvenida en mayúsculas concatenado con <br>.
 */
function mostrarBienvenida(string $nombreCompleto): void
{
    $limpio = trim($nombreCompleto);
    $mayusculas = function_exists("mb_strtoupper")
        ? mb_strtoupper($limpio, "UTF-8")
        : strtoupper($limpio);

    echo "BIENVENIDO/A, " . $mayusculas . "<br>" . PHP_EOL;
}

/**
 * Calcula la edad a partir del año de nacimiento y retorna un entero (int).
 */
function calcularEdad(int $anioNacimiento, ?int $anioActual = null): int
{
    $anioReferencia = $anioActual ?? (int) date("Y");

    if ($anioNacimiento > $anioReferencia) {
        throw new InvalidArgumentException("El año de nacimiento no puede ser mayor al año actual.");
    }

    return $anioReferencia - $anioNacimiento;
}
