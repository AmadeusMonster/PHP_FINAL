CREATE DATABASE IF NOT EXISTS zenith_spa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE zenith_spa;

CREATE TABLE IF NOT EXISTS profesionales (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  documento VARCHAR(30) NOT NULL UNIQUE,
  telefono VARCHAR(25) NULL,
  correo VARCHAR(150) NULL,
  especialidad VARCHAR(120) NULL,
  estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS servicios (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL UNIQUE,
  descripcion TEXT NULL,
  duracion_minima SMALLINT UNSIGNED NOT NULL DEFAULT 30,
  duracion_maxima SMALLINT UNSIGNED NOT NULL DEFAULT 60,
  estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT chk_duracion CHECK (duracion_minima > 0 AND duracion_maxima >= duracion_minima)
) ENGINE=InnoDB;

-- Relación N:M: un profesional ofrece varios servicios y un servicio puede
-- ser ofrecido por varios profesionales.
CREATE TABLE IF NOT EXISTS profesional_servicio (
  profesional_id BIGINT UNSIGNED NOT NULL,
  servicio_id BIGINT UNSIGNED NOT NULL,
  asignado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (profesional_id, servicio_id),
  CONSTRAINT fk_ps_profesional FOREIGN KEY (profesional_id)
    REFERENCES profesionales(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_ps_servicio FOREIGN KEY (servicio_id)
    REFERENCES servicios(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Datos de demostración (se insertan solo si no existen).
INSERT IGNORE INTO profesionales(nombre, documento, telefono, correo, especialidad)
VALUES ('Laura Méndez', '10203040', '3001234567', 'laura@zenith.local', 'Masoterapia');
INSERT IGNORE INTO profesionales(nombre, documento, telefono, correo, especialidad)
VALUES ('Carlos Rojas', '20304050', '3017654321', 'carlos@zenith.local', 'Terapia corporal');

INSERT IGNORE INTO servicios(nombre, descripcion, duracion_minima, duracion_maxima)
VALUES ('Masaje relajante', 'Servicio orientado a la relajación muscular.', 30, 60);
INSERT IGNORE INTO servicios(nombre, descripcion, duracion_minima, duracion_maxima)
VALUES ('Masaje terapéutico', 'Atención corporal según valoración.', 45, 90);
INSERT IGNORE INTO servicios(nombre, descripcion, duracion_minima, duracion_maxima)
VALUES ('Drenaje linfático', 'Procedimiento de drenaje linfático.', 30, 60);

INSERT IGNORE INTO profesional_servicio(profesional_id, servicio_id)
SELECT p.id, s.id FROM profesionales p JOIN servicios s
WHERE p.documento='10203040' AND s.nombre IN ('Masaje relajante','Drenaje linfático');
INSERT IGNORE INTO profesional_servicio(profesional_id, servicio_id)
SELECT p.id, s.id FROM profesionales p JOIN servicios s
WHERE p.documento='20304050' AND s.nombre IN ('Masaje terapéutico','Masaje relajante');
