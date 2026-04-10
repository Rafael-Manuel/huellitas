-- 1. Crear y usar la base de datos
CREATE DATABASE IF NOT EXISTS huellitas;
USE huellitas;

-- 2. Tabla de Usuarios (Actualizada con el rol)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('usuario', 'admin') DEFAULT 'usuario'
);

-- Insertar SOLO el administrador por defecto (Contraseña: admin123)
INSERT INTO usuarios (email, password, rol) 
VALUES ('admin@huellitas.com', '$2y$10$YwF.eM1q.u6/5M2h9M9yIeT5Z/K.h/H8wH1gV/J8/X1.U/H.J/J/u', 'admin');


-- 3. Tabla de Animales (Actualizada con la imagen)
CREATE TABLE IF NOT EXISTS animales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    edad INT NOT NULL,
    descripcion TEXT NOT NULL,
    imagen VARCHAR(255) DEFAULT 'sin-foto.jpg'
);S


-- 4. Tabla de Adopciones (Conecta usuarios y animales)
CREATE TABLE IF NOT EXISTS adopciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    animal_id INT NOT NULL,
    usuario_id INT NOT NULL,
    vivienda ENUM('piso', 'casa', 'finca') NOT NULL,
    otros_animales TEXT,
    motivo TEXT NOT NULL,
    estado ENUM('pendiente', 'aprobada', 'rechazada') DEFAULT 'pendiente',
    fecha_solicitud TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (animal_id) REFERENCES animales(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);


-- 5. Tabla de Contactos (Para los mensajes de la web)
CREATE TABLE IF NOT EXISTS contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    leido TINYINT(1) DEFAULT 0
);