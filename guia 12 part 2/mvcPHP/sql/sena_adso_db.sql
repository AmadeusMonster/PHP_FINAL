-- Base de datos para Guía de Aprendizaje 08: Arquitectura MVC y POO en PHP 8.x
-- Aprendiz: Juan Guerrero | Ficha: 3317878

CREATE DATABASE IF NOT EXISTS sena_adso_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sena_adso_db;

-- Tabla para Ejercicios de Apropiación (3.3.1 - 3.3.3)
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    rol VARCHAR(50) NOT NULL DEFAULT 'Aprendiz',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO usuarios (id_usuario, nombre, email, rol) VALUES
(105, 'Carlos Gómez', 'carlos.gomez@sena.edu.co', 'Instructor'),
(106, 'Juan Guerrero', 'juan.guerrero@sena.edu.co', 'Aprendiz ADSO')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- Tabla para Reto de Programación 3.4.2: Registro de Empresas Clientes en Girardot
CREATE TABLE IF NOT EXISTS empresas_clientes (
    id_empresa INT AUTO_INCREMENT PRIMARY KEY,
    nit VARCHAR(25) NOT NULL UNIQUE,
    razon_social VARCHAR(150) NOT NULL,
    municipio VARCHAR(80) NOT NULL DEFAULT 'Girardot',
    email_contacto VARCHAR(120) NOT NULL,
    telefono VARCHAR(30) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO empresas_clientes (nit, razon_social, municipio, email_contacto, telefono) VALUES
('900123456-1', 'Logística y Transporte del Alto Magdalena S.A.S.', 'Girardot', 'contacto@altomagdalena.com.co', '3104567890'),
('890654321-4', 'Hotel y Turismo Río Grande Girardot', 'Girardot', 'gerencia@hotelriogrande.co', '3159876543')
ON DUPLICATE KEY UPDATE razon_social = VALUES(razon_social);
