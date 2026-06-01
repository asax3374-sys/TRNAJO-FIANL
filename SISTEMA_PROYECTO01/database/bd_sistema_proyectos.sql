CREATE DATABASE IF NOT EXISTS bd_sistema_proyectos;
USE bd_sistema_proyectos;

CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL
);

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rol) REFERENCES roles(id_rol)
);

CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    empresa VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    correo VARCHAR(100),
    direccion VARCHAR(200),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE estados_proyecto (
    id_estado INT AUTO_INCREMENT PRIMARY KEY,
    nombre_estado VARCHAR(50) NOT NULL
);

CREATE TABLE proyectos (
    id_proyecto INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_usuario INT NOT NULL,
    id_estado INT NOT NULL,
    nombre_proyecto VARCHAR(100) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATE,
    fecha_fin DATE,
    presupuesto DECIMAL(10,2),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
    FOREIGN KEY (id_estado) REFERENCES estados_proyecto(id_estado)
);

CREATE TABLE prioridades (
    id_prioridad INT AUTO_INCREMENT PRIMARY KEY,
    nombre_prioridad VARCHAR(50) NOT NULL
);

CREATE TABLE estados_tarea (
    id_estado_tarea INT AUTO_INCREMENT PRIMARY KEY,
    nombre_estado VARCHAR(50) NOT NULL
);

CREATE TABLE tareas (
    id_tarea INT AUTO_INCREMENT PRIMARY KEY,
    id_proyecto INT NOT NULL,
    id_usuario INT NOT NULL,
    id_prioridad INT NOT NULL,
    id_estado_tarea INT NOT NULL,
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATE,
    fecha_fin DATE,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_proyecto) REFERENCES proyectos(id_proyecto),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
    FOREIGN KEY (id_prioridad) REFERENCES prioridades(id_prioridad),
    FOREIGN KEY (id_estado_tarea) REFERENCES estados_tarea(id_estado_tarea)
);

CREATE TABLE tipos_reporte (
    id_tipo_reporte INT AUTO_INCREMENT PRIMARY KEY,
    nombre_reporte VARCHAR(100) NOT NULL
);

CREATE TABLE reportes (
    id_reporte INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_tipo_reporte INT NOT NULL,
    fecha_generacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
    FOREIGN KEY (id_tipo_reporte) REFERENCES tipos_reporte(id_tipo_reporte)
);

/***********************/
USE bd_sistema_proyectos;

INSERT INTO roles (nombre_rol) VALUES
('Administrador'),
('Empleado');

INSERT INTO estados_proyecto (nombre_estado) VALUES
('Pendiente'),
('En proceso'),
('Finalizado'),
('Cancelado');

INSERT INTO prioridades (nombre_prioridad) VALUES
('Baja'),
('Media'),
('Alta'),
('Urgente');

INSERT INTO estados_tarea (nombre_estado) VALUES
('Pendiente'),
('En proceso'),
('Completada'),
('Cancelada');

INSERT INTO tipos_reporte (nombre_reporte) VALUES
('Reporte de clientes'),
('Reporte de proyectos'),
('Reporte de tareas');

/* Correo: admin@gmail.com
Contraseña: password */


/* Usuario administrador inicial
   Correo: admin@gmail.com
   Contraseña: 123456
*/
INSERT INTO usuarios (id_rol, nombre, correo, password)
VALUES (
    1,
    'Administrador',
    'admin@gmail.com',
    '$2y$12$jmnOPVWteH8hskGB2cyP0.1qzk6JINS48LB.tR656TSOuXMm.27gi'
);
