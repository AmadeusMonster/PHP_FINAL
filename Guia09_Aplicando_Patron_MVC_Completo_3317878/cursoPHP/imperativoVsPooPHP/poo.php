<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 07: Código Imperativo a POO en PHP 8.x - Caso de Estudio 2 (Refactorización POO)
 */

// 1. Declaración de la Clase (Modelo / Plantilla)
class Automovil
{
    // Propiedades: Características de la entidad
    public string $marca = '';
    public string $modelo = '';

    // Método: Algoritmo interno que opera con las propiedades mediante $this
    public function mostrar(): void
    {
        echo "<p>Hola, soy un {$this->marca} modelo {$this->modelo}</p>";
    }
}

// 2. Instanciación del Primer Objeto (Toyota Corolla)
$a = new Automovil();
$a->marca = "Toyota";
$a->modelo = "Corolla";
$a->mostrar();

// 3. Instanciación del Segundo Objeto (Hyundai Accent Vision)
$b = new Automovil();
$b->marca = "Hyundai";
$b->modelo = "Accent Vision";
$b->mostrar();

// 4. Instanciación de un Tercer Objeto (Demostración de Abstracción)
$c = new Automovil();
$c->marca = "Mazda";
$c->modelo = "Mazda 2";
$c->mostrar();
