<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 07 - Numeral 3.4.3: Actividad 3 (Reto Arquitectura Modular Segura - Script Ejecutable Raíz)
 */

// Inclusión segura de la clase aislada en /clases/
require_once __DIR__ . '/clases/Automovil.php';

echo "<h2>Actividad 3 (3.4.3) - Arquitectura Modular Segura (Flota Girardot)</h2>";

try {
    // Instanciación de tres objetos distintos a partir de la clase encapsulada
    $auto1 = new Automovil("Toyota", "Corolla", "Plateado", 0.0);
    $auto2 = new Automovil("Hyundai", "Accent Vision", "Negro", 15.0);
    $auto3 = new Automovil("Mazda", "Mazda 2", "Rojo Diamante", 30.0);

    // Ejecución de métodos encapsulados
    $auto1->acelerar(45.0);
    $auto2->acelerar(60.0);
    $auto2->frenar();
    $auto3->acelerar(50.0);

    $auto1->mostrar();
    $auto2->mostrar();
    $auto3->mostrar();
} catch (Throwable $e) {
    echo "<p><strong>[ERROR CONTROLADO]:</strong> " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
}
