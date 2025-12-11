-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         10.4.32-MariaDB - mariadb.org binary distribution
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para trademaster_db
CREATE DATABASE IF NOT EXISTS `trademaster_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `trademaster_db`;

-- Volcando estructura para tabla trademaster_db.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla trademaster_db.categories: ~4 rows (aproximadamente)
DELETE FROM `categories`;
INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
	(1, 'Computadoras', 'Laptops, PC, All-in-One', '2025-12-04 03:44:21'),
	(2, 'Teléfonos', 'Smartphones y accesorios', '2025-12-04 03:44:21'),
	(3, 'Redes', 'Routers, switches, WiFi', '2025-12-04 03:44:21'),
	(4, 'Accesorios', 'Periféricos y componentes', '2025-12-04 03:44:21');

-- Volcando estructura para tabla trademaster_db.customers
CREATE TABLE IF NOT EXISTS `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(120) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla trademaster_db.customers: ~2 rows (aproximadamente)
DELETE FROM `customers`;
INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `address`, `created_at`) VALUES
	(1, 'Raul Padilla', 'rpadilla60@gmail.com', '85749585', 'Residencial Los Molinos', '2025-12-04 04:49:15'),
	(2, 'Ana Banana', 'anabna@gmail.com', '32587496', 'Colonia Miraflores\r\n', '2025-12-04 04:53:38');

-- Volcando estructura para tabla trademaster_db.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `tax_total` decimal(10,2) NOT NULL,
  `items_total` decimal(10,2) NOT NULL,
  `payment_method` enum('efectivo','tarjeta','transferencia') DEFAULT 'efectivo',
  `status` enum('pendiente','pagado','cancelado') DEFAULT 'pendiente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla trademaster_db.orders: ~0 rows (aproximadamente)
DELETE FROM `orders`;
INSERT INTO `orders` (`id`, `user_id`, `total`, `tax_total`, `items_total`, `payment_method`, `status`, `created_at`) VALUES
	(1, 1, 67850.00, 8850.00, 59000.00, 'efectivo', 'cancelado', '2025-12-04 21:38:41');

-- Volcando estructura para tabla trademaster_db.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `tax_rate` decimal(4,2) DEFAULT 0.15,
  `line_total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla trademaster_db.order_items: ~0 rows (aproximadamente)
DELETE FROM `order_items`;
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`, `tax_rate`, `line_total`) VALUES
	(1, 1, 10, 5, 11800.00, 0.15, 59000.00);

-- Volcando estructura para tabla trademaster_db.payments
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `gateway` varchar(50) DEFAULT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('aprobado','rechazado','pendiente') DEFAULT 'pendiente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla trademaster_db.payments: ~0 rows (aproximadamente)
DELETE FROM `payments`;

-- Volcando estructura para tabla trademaster_db.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `sku` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `tax_rate` decimal(4,2) DEFAULT 0.15,
  `stock` int(11) DEFAULT 0,
  `image_url` varchar(255) DEFAULT 'public/img/no-image.png',
  `status` enum('activo','inactivo') DEFAULT 'activo',
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla trademaster_db.products: ~10 rows (aproximadamente)
DELETE FROM `products`;
INSERT INTO `products` (`id`, `category_id`, `name`, `sku`, `price`, `tax_rate`, `stock`, `image_url`, `status`, `description`, `created_at`) VALUES
	(1, 4, 'Webcam Full HD 1080p', 'SKU-WEB1080', 650.00, 0.15, 12, 'https://m.media-amazon.com/images/I/81-rvqTiJnL.jpg', 'activo', 'Webcam de alta definición', '2025-12-04 03:44:21'),
	(2, 4, 'Mouse Inalámbrico Logitech', 'SKU-MLOG200', 450.00, 0.15, 33, 'https://isitechhn.com/cdn/shop/files/productos34_24475.jpg?v=1738265567', 'activo', 'Mouse ergonómico inalámbrico', '2025-12-04 03:44:21'),
	(3, 4, 'Teclado Mecánico RGB', 'SKU-TKM500', 1250.00, 0.15, 20, 'https://m.media-amazon.com/images/I/71FSIp+tDNL._AC_SL1500_.jpg', 'activo', 'Teclado gamer mecánico RGB', '2025-12-04 03:44:21'),
	(4, 3, 'Switch 8 Puertos Gigabit', 'SKU-SW8G', 1450.00, 0.15, 12, 'https://acosa.com.hn/wp-content/uploads/2024/03/GS108D-4.webp', 'activo', 'Switch de 8 puertos gigabit', '2025-12-04 03:44:21'),
	(5, 3, 'Router TP-Link AC2600', 'SKU-TP2600', 2190.00, 0.15, 8, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR11VCuG1jRfVGVH3gqFInhjR0O9CaTRLYtag&s', 'activo', 'Router banda dual AC2600', '2025-12-04 03:44:21'),
	(6, 2, 'iPhone 13', 'SKU-IP13', 19800.00, 0.15, 5, 'https://www.radioshackla.com/media/catalog/product/4/5/459340600010_2.jpg?optimize=medium&bg-color=255,255,255&fit=bounds&height=700&width=700&canvas=700:700', 'activo', 'Apple iPhone 13 128GB', '2025-12-04 03:44:21'),
	(7, 2, 'Samsung Galaxy A34', 'SKU-SGA34', 8600.00, 0.15, 10, 'https://www.radioshackla.com/media/catalog/product/4/6/463000400018_2.jpg?optimize=medium&bg-color=255,255,255&fit=bounds&height=700&width=700&canvas=700:700', 'activo', 'Samsung Galaxy pantalla AMOLED', '2025-12-04 03:44:21'),
	(8, 1, 'All-in-One Lenovo', 'SKU-AIO2023', 15500.00, 0.15, 4, 'https://smartbusiness.pe/cdn/shop/files/all-in-one-lenovo-ideacentre3-24iap7-23-8-fhd-ips-core-i5-12450h-2-04-4ghz-8gb-ddr4-3200-smart-business-1.jpg?v=1740116593', 'activo', 'Computadora todo en uno', '2025-12-04 03:44:21'),
	(9, 1, 'Laptop Gamer ASUS', 'SKU-ASUSG5', 35400.00, 0.15, 6, 'https://www.asus.com/media/Odin/Websites/global/ProductLine/20200824120814.jpg', 'activo', 'Laptop gamer de alto rendimiento', '2025-12-04 03:44:21'),
	(10, 1, 'Laptop i3 Core 8GB', 'SKU-LAPi3', 11800.00, 0.15, 2, 'https://images-cdn.ubuy.qa/6680373b64e5530812034c5d-hp-15-intel-core-i3-1115-8gb-ram.jpg', 'activo', 'Laptop Intel Core i3 de 10ma gen', '2025-12-04 03:44:21');

-- Volcando estructura para tabla trademaster_db.providers
CREATE TABLE IF NOT EXISTS `providers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla trademaster_db.providers: ~0 rows (aproximadamente)
DELETE FROM `providers`;
INSERT INTO `providers` (`id`, `name`, `phone`, `email`, `address`, `created_at`) VALUES
	(1, 'Tecnocomp', '85749632', 'tcnocomps@gmail.com', NULL, '2025-12-04 04:53:08');

-- Volcando estructura para tabla trademaster_db.purchases
CREATE TABLE IF NOT EXISTS `purchases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `provider_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `tax_total` decimal(10,2) NOT NULL,
  `status` enum('pendiente','pagado','cancelado') DEFAULT 'pendiente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `provider_id` (`provider_id`),
  CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`provider_id`) REFERENCES `providers` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla trademaster_db.purchases: ~1 rows (aproximadamente)
DELETE FROM `purchases`;
INSERT INTO `purchases` (`id`, `provider_id`, `total`, `tax_total`, `status`, `created_at`) VALUES
	(2, 1, 31395.00, 4095.00, 'pendiente', '2025-12-04 04:54:16');

-- Volcando estructura para tabla trademaster_db.purchase_items
CREATE TABLE IF NOT EXISTS `purchase_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_cost` decimal(10,2) NOT NULL,
  `tax_rate` decimal(4,2) DEFAULT 0.15,
  `line_total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_id` (`purchase_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `purchase_items_ibfk_1` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`),
  CONSTRAINT `purchase_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla trademaster_db.purchase_items: ~2 rows (aproximadamente)
DELETE FROM `purchase_items`;
INSERT INTO `purchase_items` (`id`, `purchase_id`, `product_id`, `quantity`, `unit_cost`, `tax_rate`, `line_total`) VALUES
	(1, 2, 10, 1, 11800.00, 0.15, 11800.00),
	(2, 2, 8, 1, 15500.00, 0.15, 15500.00);

-- Volcando estructura para tabla trademaster_db.system_logs
CREATE TABLE IF NOT EXISTS `system_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `system_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla trademaster_db.system_logs: ~0 rows (aproximadamente)
DELETE FROM `system_logs`;

-- Volcando estructura para tabla trademaster_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','cliente','vendedor') DEFAULT 'cliente',
  `status` enum('activo','inactivo') DEFAULT 'inactivo',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla trademaster_db.users: ~3 rows (aproximadamente)
DELETE FROM `users`;
INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `status`, `created_at`) VALUES
	(1, 'Administrador', 'admin@trademaster.com', 'admin123', 'admin', 'activo', '2025-12-04 03:44:20'),
	(2, 'Cliente Demo', 'cliente@trademaster.com', 'cliente123', 'cliente', 'activo', '2025-12-04 03:44:20'),
	(3, 'Vendedor Demo', 'vendedor@trademaster.com', 'vendedor123', 'vendedor', 'activo', '2025-12-04 03:44:20');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
