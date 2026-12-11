<?php
declare(strict_types=1);

/**
 * Aprendiz: Juan Guerrero | Ficha: 3317878
 * Guía 08 - Numeral 3.4.2: Reto de Programación (/controllers/EmpresaController.php)
 */
require_once __DIR__ . '/../models/EmpresaModel.php';

class EmpresaController
{
    public function index(?string $mensajeExito = null, ?string $mensajeError = null): void
    {
        $empresas = [];
        try {
            $model = new EmpresaModel();
            $empresas = $model->listarEmpresas();
        } catch (Throwable $e) {
            $mensajeError = 'Error al cargar el listado de empresas desde la base de datos.';
        }

        require __DIR__ . '/../views/registro_empresa.php';
    }

    public function guardar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->index(null, 'Método HTTP no permitido para esta operación.');
            return;
        }

        // Segundo Filtro (Servidor): Sanitización y validación con filter_var()
        $nitRaw = trim((string) ($_POST['nit'] ?? ''));
        $razonRaw = trim((string) ($_POST['razon_social'] ?? ''));
        $municipioRaw = trim((string) ($_POST['municipio'] ?? 'Girardot'));
        $emailRaw = trim((string) ($_POST['email_contacto'] ?? ''));
        $telefonoRaw = trim((string) ($_POST['telefono'] ?? ''));

        $nit = filter_var($nitRaw, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $razonSocial = filter_var($razonRaw, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $municipio = filter_var($municipioRaw, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $emailValidado = filter_var($emailRaw, FILTER_VALIDATE_EMAIL);
        $telefono = filter_var($telefonoRaw, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        if (
            $nit === false || $nit === '' ||
            $razonSocial === false || mb_strlen($razonSocial) < 3 ||
            $municipio === false || $municipio === '' ||
            $emailValidado === false ||
            $telefono === false || !preg_match('/^[0-9+\-\s]{7,20}$/', $telefonoRaw)
        ) {
            $this->index(null, 'Validación Servidor rechazada: Verifique el formato de NIT, Razón Social, Correo Electrónico y Teléfono.');
            return;
        }

        try {
            $model = new EmpresaModel();
            $model->registrarEmpresa($nit, $razonSocial, $municipio, $emailValidado, $telefono);
            $this->index("Empresa '{$razonSocial}' registrada exitosamente en el sistema.", null);
        } catch (Throwable $e) {
            $this->index(null, $e->getMessage());
        }
    }
}
