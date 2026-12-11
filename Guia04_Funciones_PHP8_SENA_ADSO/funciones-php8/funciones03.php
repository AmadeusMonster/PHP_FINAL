<?php
declare(strict_types=1);

/**
 * Ejercicio 3: Función con parámetro tipado y retorno string.
 */
function retorno(string $retornar): string
{
    return $retornar;
}

echo retorno("retornar");
