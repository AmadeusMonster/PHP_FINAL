<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 05: Condiciones y Ciclos en PHP 8.x - Ejercicio 1 (if / elseif / else)
 */

// Variables de entrada
$a = 5;
$b = 10;

if ($a > $b) {
    echo "A es mayor que B";
} elseif ($a === $b) {
    echo "A es igual que B";
} else {
    echo "A es menor que B";
}
