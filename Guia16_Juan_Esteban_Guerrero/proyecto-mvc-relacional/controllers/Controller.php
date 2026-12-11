<?php
declare(strict_types=1);
namespace App\Controllers;
use PDOException;

abstract class Controller {
    public string $error = '';
    // Valida, guarda y redirige. SQLSTATE 23000 = duplicado o llave foránea inválida
    protected function guardar(array $datos, callable $registrar, string $destino): void {
        foreach ($datos as $v) {
            if ($v === null || $v === false || $v === '') { $this->error = 'Revise los campos del formulario.'; return; }
        }
        try {
            $registrar($datos);
            header("Location: index.php?action=$destino&msg=ok");
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->error = $e->getCode() === '23000' ? 'Registro duplicado o relación inválida.' : 'No fue posible guardar.';
        }
    }
    protected function texto(string $campo): string { return trim((string)($_POST[$campo] ?? '')); }
    protected function esPost(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
}
