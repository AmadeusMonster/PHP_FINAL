<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 07: Código Imperativo a POO en PHP 8.x - Caso de Estudio 1 (Paradigma Imperativo)
 */

// 1. Declaración de variables de tipo objeto (stdClass genérico)
$automovil1 = (object) ["marca" => "Toyota", "modelo" => "Corolla"];
$automovil2 = (object) ["marca" => "Hyundai", "modelo" => "Accent Vision"];

// 2. Definición de función global con parámetro
function mostrar(object $automovil): void
{
    echo "<p>Hola, soy un {$automovil->marca} modelo {$automovil->modelo}</p>";
}

// 3. Invocación o ejecución de la función reemplazando el parámetro
mostrar($automovil1);
mostrar($automovil2);
