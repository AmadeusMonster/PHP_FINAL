<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 07 - Numeral 3.4.2: Actividad 2 (Taller de Aplicación con Métodos acelerar y frenar)
 */
class AutomovilAvanzado
{
    public string $marca;
    public string $modelo;
    public string $color;
    public float $velocidadInicial;
    private float $velocidadActual;

    public function __construct(string $marca, string $modelo, string $color, float $velocidadInicial = 0.0)
    {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->color = $color;
        $this->velocidadInicial = max(0.0, $velocidadInicial);
        $this->velocidadActual = $this->velocidadInicial;
    }

    public function mostrar(): void
    {
        echo "<p>Vehículo: <strong>{$this->marca} {$this->modelo}</strong> | Color: {$this->color} | Velocidad Inicial: {$this->velocidadInicial} km/h</p>";
    }

    public function acelerar(float $incremento): void
    {
        if ($incremento <= 0) {
            throw new InvalidArgumentException("El incremento de velocidad debe ser mayor a 0 km/h.");
        }
        $this->velocidadActual += $incremento;
        echo "<p>[ACELERANDO] El {$this->marca} {$this->modelo} ({$this->color}) incrementó {$incremento} km/h. Nueva velocidad alcanzada: <strong>{$this->velocidadActual} km/h</strong>.</p>";
    }

    public function frenar(): void
    {
        $this->velocidadActual = 0.0;
        echo "<p>[FRENADO] El {$this->marca} {$this->modelo} ({$this->color}) redujo su velocidad a {$this->velocidadActual} km/h y se ha detenido completamente.</p>";
    }
}

echo "<h2>Actividad 2 (3.4.2) - Simulación de Velocidad Automovil</h2>";
$vehiculo = new AutomovilAvanzado("Toyota", "Corolla", "Blanco Perlado", 20.0);
$vehiculo->mostrar();
$vehiculo->acelerar(35.0);
$vehiculo->acelerar(25.0);
$vehiculo->frenar();
