
CREATE DATABASE IF NOT EXISTS db_phpnative CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_phpnative;


CREATE TABLE IF NOT EXISTS `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE IF NOT EXISTS `product` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE IF NOT EXISTS `order` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `user` (`nama`, `email`, `password`, `role`) VALUES
('Admin', 'admin@toko.com', MD5('admin123'), 'admin'),
('Akhtar Abdillah', 'akhtar@email.com', MD5('akhtar123'), 'customer'),
('Customer', 'customer@email.com', MD5('customer123'), 'customer');


INSERT INTO `product` (`nama_produk`, `harga`, `deskripsi`, `gambar`) VALUES
('Laptop Gaming ASUS ROG', 15000000, 'Laptop gaming performa tinggi dengan RTX 4060, RAM 16GB, SSD 512GB. Cocok untuk gaming dan editing.', 'laptop-asus.jpg'),
('Smartphone Samsung S24', 12000000, 'Ponsel flagship terbaru dengan kamera 200MP, layar AMOLED 6.2 inci, dan baterai 4000mAh.', 'samsung-s24.jpg'),
('Headphone Sony WH-1000XM5', 4500000, 'Headphone noise cancelling terbaik dengan suara jernih dan nyaman dipakai seharian.', 'sony-headphone.jpg'),
('Keyboard Mechanical Keychron K2', 1200000, 'Keyboard mechanical compact dengan switch Cherry MX Brown, backlit RGB, kompatibel Windows & Mac.', 'keyboard-keychron.jpg'),
('Mouse Logitech MX Master 3', 950000, 'Mouse ergonomis untuk produktivitas tinggi dengan sensor 4000 DPI dan scroll wheel elektromagnetik.', 'mouse-logitech.jpg'),
('Monitor LG UltraWide 34 inch', 8500000, 'Monitor 34 inci 21:9 dengan resolusi WQHD 3440x1440, panel IPS, refresh rate 144Hz.', 'monitor-lg.jpg');


INSERT INTO `order` (`user_id`, `product_id`, `qty`) VALUES
(2, 1, 1),
(2, 3, 2),
(3, 2, 1),
(3, 4, 1);
