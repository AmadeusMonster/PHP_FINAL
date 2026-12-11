<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 05: Condiciones y Ciclos en PHP 8.x - Ejercicio 4 (Ciclo while)
 */

// Caso 1: Echo ANTES de incrementar
$n = 1;
while ($n < 5) {
    echo $n . " "; // Muestra: 1 2 3 4
    $n++;
}

echo "<br>";

// Caso 2: Incrementar ANTES de echo
$n = 1;
while ($n < 5) {
    $n++;
    echo $n . " "; // Muestra: 2 3 4 5
}

echo "<br>";

// Caso 3: Incluyendo el límite con <=
$n = 1;
while ($n <= 5) {
    echo $n . " "; // Muestra: 1 2 3 4 5
    $n++;
}
