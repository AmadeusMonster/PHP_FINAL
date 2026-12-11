<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 02: Variables en PHP 8.x - Ejercicio 3 (Booleana y var_dump)
 */

# Variable Booleana (Boolean)
$booleana = true;

// Impresión de booleano (true se coerciona a '1', false a cadena vacía)
echo "Esto es una variable booleana: $booleana <br>";

// Inspección técnica de tipo en PHP 8.x
var_dump($booleana); // Muestra: bool(true)
