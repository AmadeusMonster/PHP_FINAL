<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 06: Programación Orientada a Objetos en PHP 8.x - Ejercicio 3 (Garbage Collection y __destruct)
 */
class ConexionBD
{
    private string $host;

    public function __construct(string $host)
    {
        $this->host = $host;
        echo "[CONEXIÓN] Conectado a {$this->host}<br>";
    }

    public function __destruct()
    {
        echo "[DESTRUCTOR] Liberando recurso y cerrando conexión con {$this->host}<br>";
    }
}

function procesarTransaccion(): void
{
    $db = new ConexionBD('localhost');
    // Realizar operaciones de base de datos simuladas...
}
// Al terminar la función, $db pierde sus referencias y el Garbage Collector de PHP ejecuta __destruct()

procesarTransaccion();
echo "[SISTEMA] Fin del script.<br>";
