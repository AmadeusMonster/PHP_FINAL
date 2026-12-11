<?php
declare(strict_types=1);

// funciondump05.php - Arreglo asociativo y casting a objeto en PHP 8.x

$verduras = [
    "verdura1" => "lechuga",
    "verdura2" => "cebolla",
];

$frutas = (object) [
    "fruta1" => "pera",
    "fruta2" => "manzana",
];

echo "Verdura 1 (Array): " . $verduras["verdura1"] . "<br>";
echo "Fruta 1 (Objeto): " . $frutas->fruta1 . "<br>";

echo "<h3>Inspección del arreglo:</h3>";
var_dump($verduras);

echo "<h3>Inspección del objeto:</h3>";
var_dump($frutas);
