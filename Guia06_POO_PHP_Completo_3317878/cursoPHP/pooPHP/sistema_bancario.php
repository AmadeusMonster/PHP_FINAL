<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 06 - Numeral 3.4.1: Taller de Aplicación (Sistema de Gestión Bancaria Modular en PHP 8.x)
 */

// 1. Clase base abstracta CuentaBancaria con propiedades privadas
abstract class CuentaBancaria
{
    private string $numeroCuenta;
    private float $saldo;
    private string $titular;

    public function __construct(string $numeroCuenta, string $titular, float $saldoInicial = 0.0)
    {
        if (trim($numeroCuenta) === '' || trim($titular) === '') {
            throw new InvalidArgumentException('El número de cuenta y el titular son obligatorios.');
        }
        if ($saldoInicial < 0) {
            throw new InvalidArgumentException('El saldo inicial no puede ser negativo.');
        }

        $this->numeroCuenta = $numeroCuenta;
        $this->titular = $titular;
        $this->saldo = $saldoInicial;
    }

    public function getNumeroCuenta(): string
    {
        return $this->numeroCuenta;
    }

    public function getTitular(): string
    {
        return $this->titular;
    }

    public function consultarSaldo(): float
    {
        return $this->saldo;
    }

    protected function actualizarSaldo(float $nuevoSaldo): void
    {
        $this->saldo = $nuevoSaldo;
    }

    public function depositar(float $monto): void
    {
        if ($monto <= 0) {
            throw new InvalidArgumentException('El monto a depositar debe ser mayor a cero.');
        }
        $this->saldo += $monto;
    }

    // Método polimórfico obligatorio para subclases
    abstract public function retirar(float $monto): void;
}

// 2. Clase hija CuentaAhorros (interés mensual del 0.5%)
class CuentaAhorros extends CuentaBancaria
{
    private const TASA_INTERES_MENSUAL = 0.005; // 0.5%

    public function aplicarInteresMensual(): float
    {
        $interes = $this->consultarSaldo() * self::TASA_INTERES_MENSUAL;
        $this->actualizarSaldo($this->consultarSaldo() + $interes);
        return $interes;
    }

    public function retirar(float $monto): void
    {
        if ($monto <= 0) {
            throw new InvalidArgumentException('El monto a retirar debe ser mayor a cero.');
        }
        if ($monto > $this->consultarSaldo()) {
            throw new Exception('Fondos insuficientes en Cuenta de Ahorros.');
        }
        $this->actualizarSaldo($this->consultarSaldo() - $monto);
    }
}

// 3. Clase hija CuentaCorriente (permite sobregiro hasta $500.000)
class CuentaCorriente extends CuentaBancaria
{
    private const LIMITE_SOBREGIRO = 500000.0;

    public function retirar(float $monto): void
    {
        if ($monto <= 0) {
            throw new InvalidArgumentException('El monto a retirar debe ser mayor a cero.');
        }
        $disponibleTotal = $this->consultarSaldo() + self::LIMITE_SOBREGIRO;
        if ($monto > $disponibleTotal) {
            throw new Exception('El retiro excede el saldo más el cupo máximo de sobregiro ($500.000).');
        }
        $this->actualizarSaldo($this->consultarSaldo() - $monto);
    }
}

// Demostración funcional con manejo de excepciones
echo "<h2>Taller 3.4.1 - Sistema de Gestión Bancaria (PHP 8.x POO)</h2>";

try {
    $ahorros = new CuentaAhorros('AHO-1001', 'Juan Guerrero', 1000000.0);
    $ahorros->depositar(200000.0);
    $interesGenerado = $ahorros->aplicarInteresMensual();
    $ahorros->retirar(150000.0);

    echo "<strong>Cuenta de Ahorros ({$ahorros->getNumeroCuenta()}) - Titular: {$ahorros->getTitular()}</strong><br>";
    echo "Interés mensual (0.5%) abonado: $" . number_format($interesGenerado, 2) . " COP<br>";
    echo "Saldo actual: $" . number_format($ahorros->consultarSaldo(), 2) . " COP<br><hr>";

    $corriente = new CuentaCorriente('CTE-2002', 'Empresa Girardot S.A.S.', 300000.0);
    $corriente->retirar(650000.0); // Usa $350.000 del cupo de sobregiro de $500.000

    echo "<strong>Cuenta Corriente ({$corriente->getNumeroCuenta()}) - Titular: {$corriente->getTitular()}</strong><br>";
    echo "Saldo actual (con sobregiro activo): $" . number_format($corriente->consultarSaldo(), 2) . " COP<br>";
} catch (Throwable $e) {
    echo "<strong>[ERROR CONTROLADO]:</strong> " . $e->getMessage() . "<br>";
}
