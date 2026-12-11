-- Base de datos para Guía de Aprendizaje 12: Lectura Puntual (READ), Autenticación y Sesiones MVC PHP 8.x
-- Aprendiz: Juan Guerrero | Ficha: 3317878

CREATE DATABASE IF NOT EXISTS `curso_php_mvc`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `curso_php_mvc`;

CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `rol` VARCHAR(20) NOT NULL DEFAULT 'CLIENTE',
    `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuario administrador de prueba (contraseña demo: Password Demo2026!)
-- Hash bcrypt generado con password_hash('Password Demo2026!', PASSWORD_BCRYPT)
INSERT INTO `usuarios` (`usuario`, `email`, `password`, `rol`) VALUES
('jguerrero_admin', 'admin@sena.edu.co', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN')
ON DUPLICATE KEY UPDATE `rol` = VALUES(`rol`);
