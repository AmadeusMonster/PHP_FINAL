-- Esquema base para pruebas de Guía 13 (MySQL / MariaDB)
CREATE DATABASE IF NOT EXISTS proyecto_adso CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE proyecto_adso;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO usuarios (id, usuario, email, password, fecha_registro) VALUES
(1, 'Ana Gómez', 'ana.gomez@ejemplo.com', '$2y$10$examplehash1', '2026-11-10 09:15:00'),
(2, 'Carlos Ruiz', 'carlos.ruiz@ejemplo.com', '$2y$10$examplehash2', '2026-11-12 14:30:00'),
(3, '<b>Usuario Prueba</b>', 'xss.test@ejemplo.com', '$2y$10$examplehash3', '2026-11-15 11:00:00');
