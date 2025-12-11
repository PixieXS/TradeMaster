
CREATE DATABASE IF NOT EXISTS trademaster_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE trademaster_db;

DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','cliente','vendedor') DEFAULT 'cliente',
    status ENUM('activo','inactivo') DEFAULT 'inactivo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name,email,password_hash,role,status) VALUES
('Administrador','admin@trademaster.com','admin123','admin','activo'),
('Cliente Demo','cliente@trademaster.com','cliente123','cliente','inactivo'),
('Vendedor Demo','vendedor@trademaster.com','vendedor123','vendedor','inactivo');


DROP TABLE IF EXISTS categories;
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (name, description) VALUES
('Computadoras', 'Laptops, PC, All-in-One'),
('Teléfonos', 'Smartphones y accesorios'),
('Redes', 'Routers, switches, WiFi'),
('Accesorios', 'Periféricos y componentes');


DROP TABLE IF EXISTS products;
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    sku VARCHAR(50) NOT NULL UNIQUE,
    price DECIMAL(10,2) NOT NULL,
    tax_rate DECIMAL(4,2) DEFAULT 0.15,
    stock INT DEFAULT 0,
    image_url VARCHAR(255) DEFAULT 'public/img/no-image.png',
    status ENUM('activo','inactivo') DEFAULT 'activo',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO products (category_id, name, sku, price, stock, description) VALUES
(4, 'Webcam Full HD 1080p', 'SKU-WEB1080', 650.00, 12, 'Webcam de alta definición'),
(4, 'Mouse Inalámbrico Logitech', 'SKU-MLOG200', 450.00, 33, 'Mouse ergonómico inalámbrico'),
(4, 'Teclado Mecánico RGB', 'SKU-TKM500', 1250.00, 20, 'Teclado gamer mecánico RGB'),

(3, 'Switch 8 Puertos Gigabit', 'SKU-SW8G', 1450.00, 12, 'Switch de 8 puertos gigabit'),
(3, 'Router TP-Link AC2600', 'SKU-TP2600', 2190.00, 8, 'Router banda dual AC2600'),

(2, 'iPhone 13', 'SKU-IP13', 19800.00, 5, 'Apple iPhone 13 128GB'),
(2, 'Samsung Galaxy A34', 'SKU-SGA34', 8600.00, 10, 'Samsung Galaxy pantalla AMOLED'),

(1, 'All-in-One Lenovo', 'SKU-AIO2023', 15500.00, 4, 'Computadora todo en uno'),
(1, 'Laptop Gamer ASUS', 'SKU-ASUSG5', 35400.00, 6, 'Laptop gamer de alto rendimiento'),
(1, 'Laptop i3 Core 8GB', 'SKU-LAPi3', 11800.00, 7, 'Laptop Intel Core i3 de 10ma gen');


DROP TABLE IF EXISTS customers;
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120),
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


DROP TABLE IF EXISTS providers;
CREATE TABLE providers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(120),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


DROP TABLE IF EXISTS purchases;
CREATE TABLE purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    provider_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    tax_total DECIMAL(10,2) NOT NULL,
    status ENUM('pendiente','pagado','cancelado') DEFAULT 'pendiente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (provider_id) REFERENCES providers(id)
);


DROP TABLE IF EXISTS purchase_items;
CREATE TABLE purchase_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    purchase_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_cost DECIMAL(10,2) NOT NULL,
    tax_rate DECIMAL(4,2) DEFAULT 0.15,
    line_total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (purchase_id) REFERENCES purchases(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);


DROP TABLE IF EXISTS orders;
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    tax_total DECIMAL(10,2) NOT NULL,
    items_total DECIMAL(10,2) NOT NULL,
    payment_method ENUM('efectivo','tarjeta','transferencia') DEFAULT 'efectivo',
    status ENUM('pendiente','pagado','cancelado') DEFAULT 'pendiente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);


DROP TABLE IF EXISTS order_items;
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    tax_rate DECIMAL(4,2) DEFAULT 0.15,
    line_total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

DROP TABLE IF EXISTS payments;
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    gateway VARCHAR(50),
    reference VARCHAR(100),
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('aprobado','rechazado','pendiente') DEFAULT 'pendiente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id)
);

DROP TABLE IF EXISTS system_logs;
CREATE TABLE system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
