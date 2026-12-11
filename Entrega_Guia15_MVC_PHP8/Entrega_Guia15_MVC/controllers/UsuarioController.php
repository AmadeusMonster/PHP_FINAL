<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\UsuarioModel;
final class UsuarioController {
 public function eliminarUsuario(int $id): bool { return (new UsuarioModel())->eliminarUsuario($id); }
}
