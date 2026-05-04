-- ============================================================
-- EJERCICIO 1 (GUÍADO): Base de Datos Universidad
-- Crear BD con tabla estudiantes y conectar desde PHP
-- ============================================================

-- 1. Crear la base de datos
CREATE DATABASE IF NOT EXISTS universidad
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE universidad;

-- 2. Crear la tabla estudiantes
CREATE TABLE IF NOT EXISTS estudiantes (
  id INT(11) NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  carrera VARCHAR(100) NOT NULL,
  edad INT(3) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Insertar datos de ejemplo
INSERT INTO estudiantes (nombre, email, carrera, edad) VALUES
('María González', 'maria.gonzalez@ejemplo.cl', 'Ingeniería Informática', 22),
('Carlos Muñoz', 'carlos.munoz@ejemplo.cl', 'Diseño Web', 24),
('Ana Soto', 'ana.soto@ejemplo.cl', 'Ingeniería Informática', 21),
('Pedro Ramírez', 'pedro.ramirez@ejemplo.cl', 'Análisis de Sistemas', 23),
('Lucía Fernández', 'lucia.fernandez@ejemplo.cl', 'Diseño Web', 20);

-- 4. Verificar los datos insertados
SELECT * FROM estudiantes ORDER BY created_at DESC;

INSERT INTO estudiantes (nombre, email, carrera, edad) VALUES
('Sebastián Edwards', 'sebastian.edwards@ejemplo.cl', 'Ingeniería Informática', 48)

DELETE FROM estudiantes WHERE `estudiantes`.`id` = 6;