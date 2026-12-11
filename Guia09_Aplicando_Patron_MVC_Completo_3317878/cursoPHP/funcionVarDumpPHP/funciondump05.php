<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 03: Función var_dump() en PHP 8.x - Ejercicio 5 (Asociativo y Casting a Objeto)
 */

// Arreglo asociativo y Casting a Objeto en PHP 8.x
$verduras = ["verdura1" => "lechuga", "verdura2" => "cebolla"];
$frutas = (object) ["fruta1" => "pera", "fruta2" => "manzana"];

echo "Verdura 1 (Array): " . $verduras['verdura1'] . "<br>";
echo "Fruta 1 (Objeto): " . $frutas->fruta1 . "<br>";

var_dump($verduras);
echo "<br>";
var_dump($frutas);
