-- Base de datos para Guía de Aprendizaje 10: MVC, Conexión PDO y Estructura Base PHP 8.x
-- Aprendiz: Juan Guerrero | Ficha: 3317878

CREATE DATABASE IF NOT EXISTS cursophp_adso
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE cursophp_adso;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    rol VARCHAR(50) NOT NULL DEFAULT 'Aprendiz',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO usuarios (nombre, email, rol) VALUES
('Juan Guerrero', 'juan.guerrero@sena.edu.co', 'Aprendiz ADSO'),
('Equipo Técnico Girardot', 'soporte.adso@sena.edu.co', 'Administrador')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);
