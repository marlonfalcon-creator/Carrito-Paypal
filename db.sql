DROP DATABASE IF EXISTS tienda_paypal;
CREATE DATABASE tienda_paypal;
USE tienda_paypal;

-- Tabla de productos con columna STOCK
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0, -- Nueva columna para el inventario
    imagen VARCHAR(255) DEFAULT 'https://via.placeholder.com/150'
);

-- Tabla para registrar las ventas
CREATE TABLE IF NOT EXISTS ventas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_transaccion VARCHAR(100) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado VARCHAR(50) NOT NULL
);

-- Insertar productos de prueba con un stock inicial de 10 unidades cada uno
INSERT INTO productos (nombre, descripcion, precio, stock, imagen) VALUES
('Laptop HP Pavillion', 'Procesador Ryzen 5, 16GB RAM, 512GB SSD.', 650.00, 10, 'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=300'),
('Audífonos Sony WH-1000XM4', 'Cancelación de ruido activa inalámbricos.', 250.00, 10, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=300'),
('Mouse Logi MX Master 3S', 'Mouse ergonómico inalámbrico de alta precisión.', 100.00, 10, 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=300');