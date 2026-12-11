<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 05: Condiciones y Ciclos en PHP 8.x - Ejercicio 3 (Expresión match)
 */

// Sintaxis moderna PHP 8.x con match (comparación estricta === y retorno directo)
$dia = 'sabado';

$resultado = match ($dia) {
    'sabado' => 'voy a estudiar PHP',
    'viernes' => 'voy a la fiesta',
    'domingo' => 'voy a descansar',
    default => 'voy a la universidad',
};

echo $resultado;
