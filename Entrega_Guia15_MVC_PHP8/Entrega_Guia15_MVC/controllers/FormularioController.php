<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\Enlaces;
final class FormularioController {
 public function cargarPlantilla(): void { require __DIR__.'/../views/template.php'; }
 public function traerPaginaController(): void {
  $accion=$_GET['action']??'index';
  $vista=Enlaces::obtenerRutaModulo($accion);
  $ruta=__DIR__.'/../views/'.$vista.'.php';
  if(!is_file($ruta)){http_response_code(404);$ruta=__DIR__.'/../views/404.php';}
  require $ruta;
 }
}
