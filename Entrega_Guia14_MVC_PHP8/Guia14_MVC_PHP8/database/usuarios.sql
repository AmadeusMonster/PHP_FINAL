CREATE DATABASE IF NOT EXISTS guia14_mvc
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE guia14_mvc;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    activo TINYINT(1) NOT NULL DEFAULT 1
);

INSERT INTO usuarios (usuario, email) VALUES
('Laura Gómez', 'laura@example.com'),
('Carlos Pérez', 'carlos@example.com')
ON DUPLICATE KEY UPDATE usuario = VALUES(usuario);
