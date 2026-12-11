<?php
declare(strict_types=1);
session_start();

require __DIR__ . '/../app/config/Database.php';
require __DIR__ . '/../app/models/ProfesionalModel.php';
require __DIR__ . '/../app/models/ServicioModel.php';
require __DIR__ . '/../app/controllers/ProfesionalController.php';

function e(mixed $value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirect(): never {
    header('Location: index.php');
    exit;
}
function flash(string $key, string $value): void { $_SESSION['flash'][$key] = $value; }
function get_flash(string $key): ?string {
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

try {
    $db = Database::connect();
    $profesionalModel = new ProfesionalModel($db);
    $servicioModel = new ServicioModel($db);
    $controller = new ProfesionalController($profesionalModel, $servicioModel);

    $action = $_GET['action'] ?? 'index';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
            http_response_code(403);
            exit('Solicitud no válida. Recargue la página e intente nuevamente.');
        }
        if ($action === 'guardar') $controller->guardar();
        elseif ($action === 'eliminar') $controller->eliminar();
        else http_response_code(404);
    } else {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        $controller->index();
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Error de conexión</h1><p>Configure la base de datos siguiendo README.md.</p>';
}
