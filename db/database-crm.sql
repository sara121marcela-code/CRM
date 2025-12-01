-- Base de datos para CRM Educativo
-- Crear base de datos
CREATE DATABASE IF NOT EXISTS crm_educativo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crm_educativo;

-- Tabla de grupos (roles)
CREATE TABLE IF NOT EXISTS grupos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de permisos
CREATE TABLE IF NOT EXISTS permisos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    grupo_id INT,
    activo TINYINT(1) DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (grupo_id) REFERENCES grupos(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla intermedia para relación muchos a muchos entre grupos y permisos
CREATE TABLE IF NOT EXISTS grupo_permisos (
    grupo_id INT NOT NULL,
    permiso_id INT NOT NULL,
    PRIMARY KEY (grupo_id, permiso_id),
    FOREIGN KEY (grupo_id) REFERENCES grupos(id) ON DELETE CASCADE,
    FOREIGN KEY (permiso_id) REFERENCES permisos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar datos iniciales
INSERT INTO grupos (nombre, descripcion) VALUES 
('Administrador', 'Acceso total al sistema'),
('Usuario', 'Acceso limitado al sistema');

INSERT INTO permisos (nombre, descripcion) VALUES 
('crear_usuarios', 'Permite crear nuevos usuarios'),
('editar_usuarios', 'Permite editar usuarios existentes'),
('eliminar_usuarios', 'Permite eliminar usuarios'),
('ver_usuarios', 'Permite ver la lista de usuarios'),
('gestionar_permisos', 'Permite gestionar permisos y grupos');

-- Asignar todos los permisos al grupo Administrador
INSERT INTO grupo_permisos (grupo_id, permiso_id) 
SELECT 1, id FROM permisos;

-- Asignar solo permiso de ver usuarios al grupo Usuario
INSERT INTO grupo_permisos (grupo_id, permiso_id) VALUES (2, 4);

-- Crear usuario administrador por defecto (password: admin123)
INSERT INTO usuarios (nombre, email, password, grupo_id) VALUES 
('Administrador', 'admin@crm.com', '12345678', 1);
