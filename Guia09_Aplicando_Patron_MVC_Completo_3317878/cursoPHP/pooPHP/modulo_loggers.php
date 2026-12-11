<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 06 - Numeral 3.4.2: Reto de Programación (Módulo de Registro de Logs Múltiples con Interfaces)
 */

// 1. Contrato mediante Interfaz
interface LoggerInterface
{
    public function log(string $mensaje): void;
}

// 2. Implementación 1: FileLogger (escribe en archivo de texto local)
class FileLogger implements LoggerInterface
{
    private string $rutaArchivo;

    public function __construct(string $rutaArchivo = 'sistema_eventos.log')
    {
        $this->rutaArchivo = $rutaArchivo;
    }

    public function log(string $mensaje): void
    {
        $linea = '[' . date('Y-m-d H:i:s') . '] [FILE] ' . $mensaje . PHP_EOL;
        file_put_contents($this->rutaArchivo, $linea, FILE_APPEND);
        echo "<strong>[FileLogger]</strong> Evento guardado en <code>{$this->rutaArchivo}</code>: {$mensaje}<br>";
    }
}

// 3. Implementación 2: ConsoleLogger (imprime directamente en salida estándar/pantalla)
class ConsoleLogger implements LoggerInterface
{
    public function log(string $mensaje): void
    {
        echo "<strong>[ConsoleLogger]</strong> [" . date('H:i:s') . "] &gt;&gt; {$mensaje}<br>";
    }
}

// 4. Implementación 3: DatabaseLogger (simula inserción en tabla de auditoría BD)
class DatabaseLogger implements LoggerInterface
{
    private string $tabla;

    public function __construct(string $tabla = 'auditoria_logs')
    {
        $this->tabla = $tabla;
    }

    public function log(string $mensaje): void
    {
        $mensajeSanitizado = htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8');
        echo "<strong>[DatabaseLogger]</strong> SQL Ejecutado: <code>INSERT INTO {$this->tabla} (evento, fecha) VALUES ('{$mensajeSanitizado}', NOW());</code><br>";
    }
}

/**
 * 5. Función receptora polimórfica que procesa un arreglo de loggers
 *
 * @param LoggerInterface[] $loggers
 * @param string $evento
 */
function difundirEventoSistema(array $loggers, string $evento): void
{
    foreach ($loggers as $logger) {
        if ($logger instanceof LoggerInterface) {
            $logger->log($evento);
        }
    }
}

// Ejecución y demostración de polimorfismo
$canalesLog = [
    new FileLogger(__DIR__ . '/auditoria_app.log'),
    new ConsoleLogger(),
    new DatabaseLogger('logs_transacciones_girardot'),
];

echo "<h2>Reto 3.4.2 - Módulo de Registro de Logs Múltiples (Polimorfismo)</h2>";
difundirEventoSistema($canalesLog, 'Inicio de sesión exitoso del usuario admin@sena.edu.co');
