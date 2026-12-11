-- Base de datos para Guía de Aprendizaje 11: Persistencia CREATE y POST en MVC PHP 8.x
-- Aprendiz: Juan Guerrero | Ficha: 3317878

CREATE DATABASE IF NOT EXISTS `cursophp_adso`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `cursophp_adso`;

CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla del Reto Práctico ADSO (3.4): Entidad principal del proyecto formativo (ej. clientes_girardot)
CREATE TABLE IF NOT EXISTS `clientes_girardot` (
    `id_cliente` INT AUTO_INCREMENT PRIMARY KEY,
    `documento_nit` VARCHAR(25) NOT NULL UNIQUE,
    `nombre_razon_social` VARCHAR(140) NOT NULL,
    `correo_electronico` VARCHAR(120) NOT NULL UNIQUE,
    `telefono` VARCHAR(25) NOT NULL,
    `municipio` VARCHAR(80) NOT NULL DEFAULT 'Girardot',
    `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
