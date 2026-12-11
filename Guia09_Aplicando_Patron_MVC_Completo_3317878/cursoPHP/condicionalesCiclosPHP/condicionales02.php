<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 05: Condiciones y Ciclos en PHP 8.x - Ejercicio 2 (Estructura switch)
 */

$dia = 'sabado';

switch ($dia) {
    case 'sabado':
        echo "voy a estudiar PHP";
        break;
    case 'viernes':
        echo "voy a la fiesta";
        break;
    case 'domingo':
        echo "voy a descansar";
        break;
    default:
        echo "voy a la universidad";
        break;
}
