<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Middleware\SessionGuard;
final class AuthController {
 public function login(): void {
  SessionGuard::iniciarSesion();
  http_response_code(501);
  echo 'Integre aquí el método de autenticación real del proyecto anterior.';
 }
 public function logout(): void {
  SessionGuard::iniciarSesion(); $_SESSION=[];
  if(ini_get('session.use_cookies')) {
   $p=session_get_cookie_params();
   setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']);
  }
  session_destroy(); header('Location: index.php?action=index'); exit;
 }
}
