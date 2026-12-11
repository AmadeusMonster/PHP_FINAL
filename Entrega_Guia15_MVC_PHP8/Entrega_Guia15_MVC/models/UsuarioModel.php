<?php
declare(strict_types=1);
namespace App\Models;
final class UsuarioModel {
 public function eliminarUsuario(int $id): bool {
  $sql='UPDATE usuarios SET activo=0 WHERE id=:id AND activo=1';
  $st=Conexion::conectar()->prepare($sql); $st->bindValue(':id',$id,\PDO::PARAM_INT);
  $st->execute(); return $st->rowCount()===1;
 }
}
