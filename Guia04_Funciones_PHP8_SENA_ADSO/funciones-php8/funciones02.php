<?php
declare(strict_types=1);

/**
 * Ejercicio 2: Función con parámetro tipado y retorno void.
 */
function despedida(string $adios): void
{
    echo $adios . "<br>" . PHP_EOL;
}

despedida("chao");
despedida("adiós");
