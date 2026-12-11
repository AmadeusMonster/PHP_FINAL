<?php
declare(strict_types=1);
namespace App\Middleware;
final class SessionGuard {
 public static function iniciarSesion(): void { if(session_status()!==PHP_SESSION_ACTIVE) session_start(); }
 public static function proteger(): void {
  self::iniciarSesion();
  if(empty($_SESSION['usuario_id'])) {http_response_code(401);exit('Debe iniciar sesión.');}
 }
}
