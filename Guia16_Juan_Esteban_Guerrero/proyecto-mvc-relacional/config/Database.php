<?php
declare(strict_types=1);
namespace App\Config;
use PDO;

class Database {
    private static ?PDO $pdo = null;
    public static function conectar(): PDO {
        // Ajuste usuario y clave si su MySQL es diferente (XAMPP: root sin clave)
        return self::$pdo ??= new PDO('mysql:host=localhost;dbname=guia16;charset=utf8mb4', 'root', '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
}
