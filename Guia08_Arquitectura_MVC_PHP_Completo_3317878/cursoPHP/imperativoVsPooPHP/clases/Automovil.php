<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 07 - Numeral 3.4.3: Actividad 3 (Reto Arquitectura Modular Segura - Clase Encapsulada)
 * Ubicación: /clases/Automovil.php
 */
class Automovil
{
    private string $marca;
    private string $modelo;
    private string $color;
    private float $velocidad;

    public function __construct(string $marca, string $modelo, string $color = 'Gris', float $velocidadInicial = 0.0)
    {
        $this->setMarca($marca);
        $this->setModelo($modelo);
        $this->setColor($color);
        $this->velocidad = max(0.0, $velocidadInicial);
    }

    public function getMarca(): string
    {
        return $this->marca;
    }

    public function setMarca(string $marca): void
    {
        if (trim($marca) === '') {
            throw new InvalidArgumentException("La marca del vehículo no puede estar vacía.");
        }
        $this->marca = trim($marca);
    }

    public function getModelo(): string
    {
        return $this->modelo;
    }

    public function setModelo(string $modelo): void
    {
        if (trim($modelo) === '') {
            throw new InvalidArgumentException("El modelo del vehículo no puede estar vacío.");
        }
        $this->modelo = trim($modelo);
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function setColor(string $color): void
    {
        if (trim($color) === '') {
            throw new InvalidArgumentException("El color del vehículo no puede estar vacío.");
        }
        $this->color = trim($color);
    }

    public function getVelocidad(): float
    {
        return $this->velocidad;
    }

    public function acelerar(float $incremento): void
    {
        if ($incremento <= 0) {
            throw new InvalidArgumentException("El incremento debe ser positivo.");
        }
        $this->velocidad += $incremento;
    }

    public function frenar(): void
    {
        $this->velocidad = 0.0;
    }

    public function mostrar(): void
    {
        echo "<p>Hola, soy un <strong>{$this->marca}</strong> modelo <strong>{$this->modelo}</strong> (Color: {$this->color} | Velocidad actual: {$this->velocidad} km/h)</p>";
    }
}
