-- ============================================================================
-- FADILLAH STORE
-- Sistem Informasi Manajemen Stok dan Penjualan Toko Pakaian
-- Objek: Toko Fadillah, Lewa-Lewa (Pakaian Khusus Laki-Laki)
-- Target DBMS: MySQL / MariaDB (XAMPP)
-- Normalisasi: 3NF (Third Normal Form)
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+08:00";

-- ----------------------------------------------------------------------------
-- 1. Pembuatan Database
-- ----------------------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `db_toko_baju`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_toko_baju`;

-- Matikan sementara pemeriksaan FK jika dilakukan import ulang bersih
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `sale_details`;
DROP TABLE IF EXISTS `sales`;
DROP TABLE IF EXISTS `stock_movements`;
DROP TABLE IF EXISTS `product_variants`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- 2. Tabel users
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'kasir') NOT NULL DEFAULT 'kasir',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  KEY `idx_users_role_active` (`role`, `is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Tabel categories
-- ----------------------------------------------------------------------------
CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL,
  `description` TEXT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Tabel products
-- ----------------------------------------------------------------------------
CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `product_code` VARCHAR(30) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `clothing_type` ENUM('atasan', 'bawahan') NOT NULL DEFAULT 'atasan',
  `description` TEXT NULL,
  `image` VARCHAR(255) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_products_code` (`product_code`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_name` (`name`),
  KEY `idx_products_active` (`is_active`),
  CONSTRAINT `fk_products_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Tabel product_variants
-- ----------------------------------------------------------------------------
CREATE TABLE `product_variants` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT UNSIGNED NOT NULL,
  `sku` VARCHAR(50) NOT NULL,
  `color` VARCHAR(50) NOT NULL,
  `size` VARCHAR(20) NOT NULL,
  `cost_price` DECIMAL(12,2) NOT NULL,
  `selling_price` DECIMAL(12,2) NOT NULL,
  `stock` INT UNSIGNED NOT NULL DEFAULT 0,
  `minimum_stock` INT UNSIGNED NOT NULL DEFAULT 5,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_variants_sku` (`sku`),
  UNIQUE KEY `uq_product_color_size` (`product_id`, `color`, `size`),
  KEY `idx_variants_product` (`product_id`),
  KEY `idx_variants_color` (`color`),
  KEY `idx_variants_size` (`size`),
  KEY `idx_variants_stock` (`stock`),
  CONSTRAINT `fk_variants_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Tabel stock_movements
-- ----------------------------------------------------------------------------
CREATE TABLE `stock_movements` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `movement_code` VARCHAR(40) NOT NULL,
  `variant_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `movement_type` ENUM('IN', 'OUT', 'ADJUSTMENT') NOT NULL,
  `quantity` INT NOT NULL,
  `stock_before` INT UNSIGNED NOT NULL,
  `stock_after` INT UNSIGNED NOT NULL,
  `notes` VARCHAR(255) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_stock_movements_code` (`movement_code`),
  KEY `idx_movements_variant` (`variant_id`),
  KEY `idx_movements_user` (`user_id`),
  KEY `idx_movements_type` (`movement_type`),
  KEY `idx_movements_created_at` (`created_at`),
  CONSTRAINT `fk_movements_variant`
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT `fk_movements_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. Tabel sales
-- ----------------------------------------------------------------------------
CREATE TABLE `sales` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_number` VARCHAR(40) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `transaction_date` DATETIME NOT NULL,
  `total_amount` DECIMAL(12,2) NOT NULL,
  `cash_received` DECIMAL(12,2) NULL,
  `change_amount` DECIMAL(12,2) NULL,
  `payment_method` ENUM('tunai') NOT NULL DEFAULT 'tunai',
  `payment_status` ENUM('lunas') NOT NULL DEFAULT 'lunas',
  `status` ENUM('selesai', 'dibatalkan') NOT NULL DEFAULT 'selesai',
  `cancelled_by` INT UNSIGNED NULL,
  `cancelled_at` DATETIME NULL,
  `cancel_reason` VARCHAR(255) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sales_invoice` (`invoice_number`),
  KEY `idx_sales_user` (`user_id`),
  KEY `idx_sales_transaction_date` (`transaction_date`),
  KEY `idx_sales_status` (`status`),
  KEY `idx_sales_cancelled_by` (`cancelled_by`),
  CONSTRAINT `fk_sales_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT `fk_sales_cancelled_by`
    FOREIGN KEY (`cancelled_by`) REFERENCES `users` (`id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. Tabel sale_details
-- ----------------------------------------------------------------------------
CREATE TABLE `sale_details` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sale_id` BIGINT UNSIGNED NOT NULL,
  `variant_id` INT UNSIGNED NOT NULL,
  `product_name_snapshot` VARCHAR(150) NOT NULL,
  `sku_snapshot` VARCHAR(50) NOT NULL,
  `color_snapshot` VARCHAR(50) NOT NULL,
  `size_snapshot` VARCHAR(20) NOT NULL,
  `cost_price_snapshot` DECIMAL(12,2) NOT NULL,
  `selling_price_snapshot` DECIMAL(12,2) NOT NULL,
  `quantity` INT UNSIGNED NOT NULL,
  `subtotal` DECIMAL(12,2) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_sale_details_sale` (`sale_id`),
  KEY `idx_sale_details_variant` (`variant_id`),
  CONSTRAINT `fk_sale_details_sale`
    FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT `fk_sale_details_variant`
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DATA AWAL TOKO FADILLAH
-- Catatan Akun Awal (ubah kata sandi melalui menu Manajemen Pengguna):
--   Admin -> username: admin
--   Kasir -> username: kasir
-- Seluruh password disimpan dalam bentuk hash bcrypt yang kompatibel dengan
-- PHP password_verify().
-- ============================================================================

INSERT INTO `users` (`id`, `name`, `username`, `password`, `role`, `is_active`) VALUES
(1, 'Pemilik / Admin Toko', 'admin', '$2y$12$fH/6mYz2Q0RcRqViaYNcgeVSfCXGzhOm1wFfcUOMDE73fEVhvRidO', 'admin', 1),
(2, 'Kasir Utama', 'kasir', '$2y$12$OdV1XUptFVrfvkJdFKKXtOHtd5zQ5Dckj1woIK0N7JQTZGzm8.u6e', 'kasir', 1);

-- 7 Kategori Pakaian Laki-Laki
INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'T-Shirt', 'Kaus polos, sablon, dan kaus oversize berbahan katun combed.'),
(2, 'Polo Shirt', 'Kaus berkerah bahan pique untuk tampilan kasual rapi.'),
(3, 'Kemeja', 'Kemeja formal dan kasual lengan panjang maupun pendek.'),
(4, 'Jaket', 'Outerwear pria meliputi hoodie, bomber, dan jaket denim.'),
(5, 'Celana Panjang', 'Celana chino, jeans, cargo, dan celana bahan pria.'),
(6, 'Celana Pendek', 'Celana pendek santai dan chino pendek harian.'),
(7, 'Baju Koko', 'Busana muslim pria untuk ibadah dan acara resmi.');

-- 11 Produk Awal
INSERT INTO `products` (`id`, `category_id`, `product_code`, `name`, `clothing_type`, `description`, `image`, `is_active`) VALUES
(1, 1, 'KPS001', 'Kaos Polos Premium', 'atasan', 'Kaus polos bahan cotton combed 24s nyaman untuk harian.', NULL, 1),
(2, 1, 'KOS002', 'Kaos Oversize', 'atasan', 'Kaus potongan oversize modern bahan katun tebal.', NULL, 1),
(3, 2, 'PLB003', 'Polo Shirt Basic', 'atasan', 'Kaus kerah lacoste pique dengan kancing depan.', NULL, 1),
(4, 3, 'KMF004', 'Kemeja Formal Lengan Panjang', 'atasan', 'Kemeja formal potongan regular cocok untuk kerja dan acara resmi.', NULL, 1),
(5, 3, 'KMK005', 'Kemeja Kasual Oxford', 'atasan', 'Kemeja bahan oxford adem untuk aktivitas santai.', NULL, 1),
(6, 4, 'HDB006', 'Hoodie Basic Fleece', 'atasan', 'Jaket hoodie bahan cotton fleece hangat dengan saku depan.', NULL, 1),
(7, 4, 'JKD007', 'Jaket Denim Klasik', 'atasan', 'Jaket denim tebal dengan jahitan kuat.', NULL, 1),
(8, 5, 'CLC008', 'Celana Chino Slim Fit', 'bawahan', 'Celana panjang chino bahan twill stretch.', NULL, 1),
(9, 5, 'CLJ009', 'Celana Jeans Reguler', 'bawahan', 'Celana jeans pria potongan lurus.', NULL, 1),
(10, 6, 'CLP010', 'Celana Pendek Chino', 'bawahan', 'Celana pendek di atas lutut dengan saku samping.', NULL, 1),
(11, 7, 'BJK011', 'Baju Koko Lengan Panjang', 'atasan', 'Baju koko kerah shanghai bahan katun toyobo.', NULL, 1);

-- 30 Variasi Produk (stok normal, menipis <= minimum_stock, dan habis = 0)
INSERT INTO `product_variants` (`id`, `product_id`, `sku`, `color`, `size`, `cost_price`, `selling_price`, `stock`, `minimum_stock`) VALUES
(1,  1,  'KPS001-HIT-S',   'Hitam',   'S',   45000.00,  75000.00,  5, 5),
(2,  1,  'KPS001-HIT-M',   'Hitam',   'M',   45000.00,  75000.00, 10, 5),
(3,  1,  'KPS001-HIT-L',   'Hitam',   'L',   45000.00,  75000.00, 15, 5),
(4,  1,  'KPS001-HIT-XL',  'Hitam',   'XL',  45000.00,  75000.00,  8, 5),
(5,  1,  'KPS001-HIT-XXL', 'Hitam',   'XXL', 48000.00,  80000.00,  4, 5),
(6,  1,  'KPS001-NAV-M',   'Navy',    'M',   45000.00,  75000.00,  9, 5),
(7,  1,  'KPS001-PUT-L',   'Putih',   'L',   45000.00,  75000.00,  0, 5),
(8,  2,  'KOS002-ABU-M',   'Abu-abu', 'M',   55000.00,  95000.00, 10, 5),
(9,  2,  'KOS002-HIT-L',   'Hitam',   'L',   55000.00,  95000.00,  3, 5),
(10, 3,  'PLB003-NAV-M',   'Navy',    'M',   65000.00, 110000.00,  8, 4),
(11, 3,  'PLB003-PUT-L',   'Putih',   'L',   65000.00, 110000.00,  6, 4),
(12, 4,  'KMF004-PUT-M',   'Putih',   'M',   95000.00, 155000.00,  7, 4),
(13, 4,  'KMF004-HIT-L',   'Hitam',   'L',   95000.00, 155000.00,  4, 4),
(14, 5,  'KMK005-OLI-L',   'Olive',   'L',   90000.00, 145000.00, 11, 4),
(15, 5,  'KMK005-COK-XL',  'Cokelat', 'XL',  90000.00, 145000.00,  0, 4),
(16, 6,  'HDB006-HIT-L',   'Hitam',   'L',  115000.00, 185000.00,  9, 4),
(17, 6,  'HDB006-ABU-XL',  'Abu-abu', 'XL', 115000.00, 185000.00,  2, 4),
(18, 7,  'JKD007-NAV-L',   'Navy',    'L',  145000.00, 235000.00,  6, 3),
(19, 7,  'JKD007-HIT-XL',  'Hitam',   'XL', 145000.00, 235000.00,  4, 3),
(20, 8,  'CLC008-COK-30',  'Cokelat', '30',  95000.00, 155000.00, 10, 4),
(21, 8,  'CLC008-HIT-32',  'Hitam',   '32',  95000.00, 155000.00,  7, 4),
(22, 8,  'CLC008-OLI-34',  'Olive',   '34',  95000.00, 155000.00,  3, 4),
(23, 9,  'CLJ009-NAV-30',  'Navy',    '30', 110000.00, 175000.00,  9, 4),
(24, 9,  'CLJ009-HIT-32',  'Hitam',   '32', 110000.00, 175000.00,  0, 4),
(25, 9,  'CLJ009-ABU-36',  'Abu-abu', '36', 115000.00, 185000.00,  5, 4),
(26, 10, 'CLP010-COK-28',  'Cokelat', '28',  65000.00, 110000.00,  7, 4),
(27, 10, 'CLP010-HIT-32',  'Hitam',   '32',  65000.00, 110000.00,  6, 4),
(28, 11, 'BJK011-PUT-M',   'Putih',   'M',  105000.00, 170000.00,  8, 4),
(29, 11, 'BJK011-NAV-L',   'Navy',    'L',  105000.00, 170000.00, 10, 4),
(30, 11, 'BJK011-HIT-XL',  'Hitam',   'XL', 105000.00, 170000.00,  2, 4);

-- Data Penjualan Awal (2 Transaksi Selesai)
INSERT INTO `sales` (`id`, `invoice_number`, `user_id`, `transaction_date`, `total_amount`, `cash_received`, `change_amount`, `payment_method`, `payment_status`, `status`) VALUES
(1, 'INV-20261124-0001', 2, '2026-11-24 14:20:00', 305000.00, 310000.00, 5000.00, 'tunai', 'lunas', 'selesai'),
(2, 'INV-20261125-0002', 2, '2026-11-25 10:15:00', 305000.00, 305000.00, 0.00, 'tunai', 'lunas', 'selesai');

INSERT INTO `sale_details` (`sale_id`, `variant_id`, `product_name_snapshot`, `sku_snapshot`, `color_snapshot`, `size_snapshot`, `cost_price_snapshot`, `selling_price_snapshot`, `quantity`, `subtotal`) VALUES
(1, 2,  'Kaos Polos Premium',             'KPS001-HIT-M',  'Hitam', 'M',  45000.00,  75000.00, 2, 150000.00),
(1, 21, 'Celana Chino Slim Fit',          'CLC008-HIT-32', 'Hitam', '32', 95000.00, 155000.00, 1, 155000.00),
(2, 1,  'Kaos Polos Premium',             'KPS001-HIT-S',  'Hitam', 'S',  45000.00,  75000.00, 2, 150000.00),
(2, 13, 'Kemeja Formal Lengan Panjang',   'KMF004-HIT-L',  'Hitam', 'L',  95000.00, 155000.00, 1, 155000.00);

-- Riwayat Pergerakan Stok Awal (IN) dan Penjualan (OUT)
INSERT INTO `stock_movements` (`movement_code`, `variant_id`, `user_id`, `movement_type`, `quantity`, `stock_before`, `stock_after`, `notes`, `created_at`) VALUES
('STK-20261120-0001',  1, 1, 'IN',  7, 0,  7, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0002',  2, 1, 'IN', 12, 0, 12, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0003',  3, 1, 'IN', 15, 0, 15, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0004',  4, 1, 'IN',  8, 0,  8, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0005',  5, 1, 'IN',  4, 0,  4, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0006',  6, 1, 'IN',  9, 0,  9, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0007',  8, 1, 'IN', 10, 0, 10, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0008',  9, 1, 'IN',  3, 0,  3, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0009', 10, 1, 'IN',  8, 0,  8, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0010', 11, 1, 'IN',  6, 0,  6, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0011', 12, 1, 'IN',  7, 0,  7, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0012', 13, 1, 'IN',  5, 0,  5, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0013', 14, 1, 'IN', 11, 0, 11, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0014', 16, 1, 'IN',  9, 0,  9, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0015', 17, 1, 'IN',  2, 0,  2, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0016', 18, 1, 'IN',  6, 0,  6, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0017', 19, 1, 'IN',  4, 0,  4, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0018', 20, 1, 'IN', 10, 0, 10, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0019', 21, 1, 'IN',  8, 0,  8, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0020', 22, 1, 'IN',  3, 0,  3, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0021', 23, 1, 'IN',  9, 0,  9, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0022', 25, 1, 'IN',  5, 0,  5, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0023', 26, 1, 'IN',  7, 0,  7, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0024', 27, 1, 'IN',  6, 0,  6, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0025', 28, 1, 'IN',  8, 0,  8, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0026', 29, 1, 'IN', 10, 0, 10, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261120-0027', 30, 1, 'IN',  2, 0,  2, 'Stok awal gudang', '2026-11-20 09:00:00'),
('STK-20261124-0028',  2, 2, 'OUT', 2, 12, 10, 'Penjualan INV-20261124-0001', '2026-11-24 14:20:00'),
('STK-20261124-0029', 21, 2, 'OUT', 1,  8,  7, 'Penjualan INV-20261124-0001', '2026-11-24 14:20:00'),
('STK-20261125-0030',  1, 2, 'OUT', 2,  7,  5, 'Penjualan INV-20261125-0002', '2026-11-25 10:15:00'),
('STK-20261125-0031', 13, 2, 'OUT', 1,  5,  4, 'Penjualan INV-20261125-0002', '2026-11-25 10:15:00');

COMMIT;
