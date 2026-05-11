-- ============================================================
-- SIAA - Sistema Integral de Asistencias y Alumnos
-- Base de datos
-- ============================================================

CREATE DATABASE IF NOT EXISTS siaa;
USE siaa;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','maestro') NOT NULL
);

CREATE TABLE IF NOT EXISTS grupos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  semestre INT NOT NULL,
  UNIQUE KEY grupos_unicos (nombre, semestre)
);

CREATE TABLE IF NOT EXISTS alumnos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  numero_control VARCHAR(100) UNIQUE NOT NULL,
  nombre VARCHAR(200) NOT NULL,
  grupo_id INT,
  celular VARCHAR(30),
  FOREIGN KEY (grupo_id) REFERENCES grupos(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS maestros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(200) NOT NULL,
  usuario_id INT UNIQUE,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS maestros_grupos (
  maestro_id INT NOT NULL,
  grupo_id INT NOT NULL,
  PRIMARY KEY (maestro_id, grupo_id),
  FOREIGN KEY (maestro_id) REFERENCES maestros(id) ON DELETE CASCADE,
  FOREIGN KEY (grupo_id) REFERENCES grupos(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS sesiones_asistencia (
  id INT AUTO_INCREMENT PRIMARY KEY,
  maestro_id INT,
  grupo_id INT,
  inicio DATETIME,
  fin DATETIME,
  estado ENUM('abierta','finalizada') DEFAULT 'abierta',
  FOREIGN KEY (maestro_id) REFERENCES maestros(id),
  FOREIGN KEY (grupo_id) REFERENCES grupos(id)
);

CREATE TABLE IF NOT EXISTS asistencias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sesion_id INT,
  alumno_id INT,
  estado ENUM('Presente','Ausente','justificado') DEFAULT 'Ausente',
  hora_registro TIMESTAMP NULL,
  FOREIGN KEY (sesion_id) REFERENCES sesiones_asistencia(id) ON DELETE CASCADE,
  FOREIGN KEY (alumno_id) REFERENCES alumnos(id) ON DELETE CASCADE
);

-- Usuario admin por defecto (password: admin123)
INSERT IGNORE INTO usuarios (username, password, role)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
