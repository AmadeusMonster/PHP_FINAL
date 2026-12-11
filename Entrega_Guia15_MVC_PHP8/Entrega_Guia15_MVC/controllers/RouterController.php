<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Middleware\SessionGuard;
final class RouterController {
 public static function dispatch(): void {
  $accion=$_GET['action']??'';
  switch($accion) {
   case 'validarLogin': (new AuthController())->login(); exit;
   case 'salir': (new AuthController())->logout(); exit;
   case 'borrar':
    SessionGuard::proteger();
    $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
    if(!$id || $id<1){http_response_code(400);exit('Identificador inválido.');}
    (new UsuarioController())->eliminarUsuario((int)$id);
    header('Location: index.php?action=usuarios&estado=eliminado'); exit;
   default: return;
  }
 }
}
