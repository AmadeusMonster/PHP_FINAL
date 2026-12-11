<?php
declare(strict_types=1);
namespace App\Models;
use PDO;
final class Conexion {
 public static function conectar(): PDO {
  $host=getenv('DB_HOST')?:'127.0.0.1'; $db=getenv('DB_NAME')?:'proyecto_mvc';
  $user=getenv('DB_USER')?:'root'; $pass=getenv('DB_PASS')?:'';
  return new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass,[
   PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
   PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
   PDO::ATTR_EMULATE_PREPARES=>false]);
 }
}
