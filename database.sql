CREATE DATABASE IF NOT EXISTS legal_evolution CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE legal_evolution;

CREATE TABLE solicitudes_contacto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_solicitud ENUM('contacto', 'reunion') NOT NULL DEFAULT 'contacto',
    idioma ENUM('es', 'en') NOT NULL DEFAULT 'es',
    nombre VARCHAR(150) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    telefono VARCHAR(50) NULL,
    servicio_interes VARCHAR(120) NOT NULL,
    modalidad ENUM('presencial', 'virtual') NULL,
    fecha_preferida DATE NULL,
    hora_preferida TIME NULL,
    duracion_minutos INT NOT NULL DEFAULT 45,
    mensaje TEXT NOT NULL,
    consentimiento_privacidad TINYINT(1) NOT NULL DEFAULT 1,
    estado ENUM('pendiente', 'confirmada', 'rechazada') NOT NULL DEFAULT 'pendiente',
    ip_origen VARCHAR(45) NULL,
    creado_en DATETIME NOT NULL
);

CREATE TABLE admin_usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    creado_en DATETIME NOT NULL
);
