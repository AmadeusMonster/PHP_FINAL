<?php
declare(strict_types=1);
namespace App\Models;
final class Enlaces {
 private const RUTAS=['index'=>'inicio','login'=>'login','registro'=>'registro',
 'usuarios'=>'usuarios','editar'=>'editar','dashboard'=>'dashboard'];
 public static function obtenerRutaModulo(string $accion): string { return self::RUTAS[$accion]??'404'; }
}
