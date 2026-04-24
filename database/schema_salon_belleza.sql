CREATE DATABASE IF NOT EXISTS appsalon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE appsalon;

DROP TABLE IF EXISTS citas_servicios;
DROP TABLE IF EXISTS citas;
DROP TABLE IF EXISTS servicios;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NULL,
    apellido VARCHAR(100) NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20) NULL,
    admin TINYINT(1) NOT NULL DEFAULT 0,
    confirmado TINYINT(1) NOT NULL DEFAULT 1,
    token VARCHAR(255) NULL,
    rol ENUM('admin', 'cliente') NOT NULL DEFAULT 'cliente',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE servicios (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE citas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    servicio_id BIGINT UNSIGNED NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    estado ENUM('pendiente', 'confirmada', 'cancelada') NOT NULL DEFAULT 'pendiente',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_citas_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_citas_servicio FOREIGN KEY (servicio_id) REFERENCES servicios(id) ON DELETE CASCADE
);

CREATE TABLE citas_servicios (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cita_id BIGINT UNSIGNED NOT NULL,
    servicio_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_citas_servicios_cita FOREIGN KEY (cita_id) REFERENCES citas(id) ON DELETE CASCADE,
    CONSTRAINT fk_citas_servicios_servicio FOREIGN KEY (servicio_id) REFERENCES servicios(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cita_servicio (cita_id, servicio_id)
);

INSERT INTO servicios (nombre, precio, created_at, updated_at) VALUES
('Corte de Cabello Mujer', 90.00, NOW(), NOW()),
('Corte de Cabello Hombre', 80.00, NOW(), NOW()),
('Peinado Mujer', 80.00, NOW(), NOW()),
('Peinado Hombre', 60.00, NOW(), NOW()),
('Corte de Cabello Nino', 60.00, NOW(), NOW()),
('Corte de Barba', 60.00, NOW(), NOW()),
('Tinte', 300.00, NOW(), NOW()),
('Unas', 400.00, NOW(), NOW()),
('Lavado de Cabello', 50.00, NOW(), NOW()),
('Tratamiento Capilar', 150.00, NOW(), NOW());

INSERT INTO users (name, nombre, apellido, email, password, telefono, admin, confirmado, token, rol, created_at, updated_at) VALUES
('Admin Salon', 'Admin', 'Salon', 'admin@salon.com', '$2y$10$pjeEOp/5NLvEj/dNFmpEmec5M6997yLFpYfuhedtiZXfgom8W6yGS', '3000000001', 1, 1, NULL, 'admin', NOW(), NOW()),
('Cliente Demo', 'Cliente', 'Demo', 'cliente@salon.com', '$2y$10$rpSbN1fQU3B6sgXwfR74KOvoQi8s.j3dxVrStlsrnqOHQycyLFtsm', '3000000002', 0, 1, NULL, 'cliente', NOW(), NOW());
