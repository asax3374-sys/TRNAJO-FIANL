USE bd_sistema_proyectos;

-- Correo: admin@gmail.com
-- Contraseña: 123456

INSERT INTO usuarios (id_rol, nombre, correo, password)
VALUES (
    1,
    'Administrador',
    'admin@gmail.com',
    '$2y$12$jmnOPVWteH8hskGB2cyP0.1qzk6JINS48LB.tR656TSOuXMm.27gi'
)
ON DUPLICATE KEY UPDATE
    id_rol = 1,
    nombre = 'Administrador',
    password = '$2y$12$jmnOPVWteH8hskGB2cyP0.1qzk6JINS48LB.tR656TSOuXMm.27gi';
