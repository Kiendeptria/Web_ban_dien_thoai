-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 05, 2026 at 02:09 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `phone_store`
--
CREATE DATABASE IF NOT EXISTS `phone_store` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `phone_store`;
-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_cart` (`user_id`,`product_id`),
  KEY `product_id` (`product_id`),
  KEY `idx_cart_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`) VALUES
(19, 5, 302, 1),
(20, 5, 301, 1),
(26, 6, 383, 1),
(27, 6, 385, 1),
(28, 6, 302, 1),
(30, 6, 6, 1),
(31, 6, 81, 1);

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
CREATE TABLE IF NOT EXISTS `category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `name`, `description`) VALUES
(1, 'Điện thoại', 'Các loại điện thoại thông minh'),
(2, 'Sạc dự phòng', 'Phụ kiện điện thoại'),
(3, 'Tai nghe', 'Tai nghe không dây và có dây'),
(4, 'Ốp lưng', 'Ốp lưng và bao da điện thoại');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `fullname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tên người nhận',
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'SĐT người nhận',
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Địa chỉ giao hàng cụ thể',
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `discount_amount` decimal(10,2) DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','shipping','completed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `payment_method` enum('cod','banking','momo') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'cod',
  PRIMARY KEY (`id`),
  KEY `idx_order_user` (`user_id`),
  KEY `idx_order_status` (`status`),
  KEY `idx_order_date` (`order_date`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `fullname`, `phone`, `address`, `order_date`, `discount_amount`, `total_amount`, `status`, `payment_method`) VALUES
(1, 1, 'Lê Trung Kiên', '0916512785', '180 cao lỗ phường 4 quận 8', '2025-12-20 05:18:01', 0.00, 8000000.00, 'pending', 'cod'),
(2, 1, 'Lê Trung Kiên', '0916512785', '180 cao lỗ phường 4 quận 8', '2025-12-20 05:18:13', 0.00, 8000000.00, 'pending', 'cod'),
(3, 1, 'Lê Trung Kiên', '0916512785', '180 cao lỗ phường 4 quận 8', '2025-12-20 05:18:29', 0.00, 8000000.00, 'pending', 'cod'),
(4, 1, 'Lê Trung Kiên', '0916512785', '180 cao lỗ phường 4 quận 8', '2025-12-20 05:19:21', 0.00, 99999999.99, 'pending', 'cod'),
(5, 1, 'Lê Trung Kiên', '0916512785', '180 cao lỗ phường 4 quận 8', '2025-12-20 05:20:47', 0.00, 2000000.00, 'pending', 'cod'),
(6, 1, 'Lê Trung Kiên', '0916512785', '180 cao lỗ phường 4 quận 8', '2025-12-23 20:12:33', 0.00, 27990000.00, 'confirmed', 'cod'),
(7, 1, 'Lê Trung Kiên', '0916512785', '180 cao lỗ phường 4 quận 8', '2025-12-31 09:14:49', 0.00, 28990000.00, 'pending', 'banking'),
(8, 1, 'Lê Trung Kiên', '0916512785', '180 cao lỗ phường 4 quận 8', '2025-12-31 09:41:29', 0.00, 28990000.00, 'cancelled', 'cod'),
(9, 1, 'Lê Trung Kiên', '0916512785', '180 cao lỗ phường 4 quận 8', '2025-12-31 09:51:09', 0.00, 27990000.00, 'completed', 'cod'),
(10, 1, 'Lê Trung Kiên', '0916512785', '180 cao lỗ phường 4 quận 8', '2025-12-31 14:36:10', 0.00, 27990000.00, 'cancelled', 'cod'),
(11, 5, 'Test User Chapter4', '0901234567', '123 Test Street, Hanoi', '2026-01-03 07:54:31', 0.00, 2590000.00, 'completed', 'cod'),
(12, 6, 'Test User', '0901234567', '123 Test St', '2026-01-04 02:49:19', 0.00, 790000.00, 'pending', 'cod'),
(13, 6, 'Test User', '0901234567', '123 Test St', '2026-01-04 03:57:18', 0.00, 3940000.00, 'pending', 'cod'),
(14, 6, 'Test UserTest User', '0123456789', '123 Test St', '2026-01-04 04:15:36', 0.00, 20000000.00, 'pending', 'cod');

--
-- Triggers `orders`
--
DROP TRIGGER IF EXISTS `after_order_cancelled_restore_stock`;
DELIMITER $$
CREATE TRIGGER `after_order_cancelled_restore_stock` AFTER UPDATE ON `orders` FOR EACH ROW BEGIN
    IF NEW.status = 'cancelled' AND OLD.status != 'cancelled' THEN
        -- Cộng lại stock từ các sản phẩm CỤ THỂ của đơn hàng này
        UPDATE product p
        INNER JOIN order_detail od ON p.id = od.product_id
        SET p.stock = p.stock + od.quantity
        WHERE od.order_id = NEW.id;  -- ✅ ĐÃ ĐÚNG nhưng cần thêm FOR EACH ROW
    END IF;
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `after_order_uncancelled_deduct_stock`;
DELIMITER $$
CREATE TRIGGER `after_order_uncancelled_deduct_stock` AFTER UPDATE ON `orders` FOR EACH ROW BEGIN
    IF OLD.status = 'cancelled' AND NEW.status != 'cancelled' THEN
        -- Trừ stock khi khôi phục đơn hàng từ cancelled
        UPDATE product p
        INNER JOIN order_detail od ON p.id = od.product_id
        SET p.stock = p.stock - od.quantity
        WHERE od.order_id = NEW.id
          AND p.stock >= od.quantity;  -- ✅ Thêm kiểm tra đủ hàng
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

DROP TABLE IF EXISTS `order_detail`;
CREATE TABLE IF NOT EXISTS `order_detail` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  `unit_price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_detail`
--

INSERT INTO `order_detail` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`) VALUES
(1, 3, 4, 40, 200000.00),
(2, 4, 3, 20, 5490000.00),
(3, 5, 4, 10, 200000.00),
(4, 6, 1, 1, 27990000.00),
(5, 7, 2, 1, 28990000.00),
(6, 8, 2, 1, 28990000.00),
(7, 9, 1, 1, 27990000.00),
(8, 10, 1, 1, 27990000.00),
(9, 11, 301, 1, 400000.00),
(10, 11, 302, 1, 1590000.00),
(11, 11, 305, 1, 600000.00),
(12, 12, 221, 1, 790000.00),
(13, 13, 311, 3, 580000.00),
(14, 13, 313, 5, 440000.00),
(15, 14, 382, 1, 20000000.00);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_email` (`email`),
  KEY `idx_token` (`token`),
  KEY `idx_expires` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
CREATE TABLE IF NOT EXISTS `product` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL COMMENT 'Giá khuyến mãi nếu có',
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Đường dẫn ảnh đại diện',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Mô tả chi tiết cấu hình',
  `stock` int DEFAULT '0',
  `category_id` int DEFAULT NULL,
  `views` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_product_category` (`category_id`),
  KEY `idx_product_stock` (`stock`)
) ENGINE=InnoDB AUTO_INCREMENT=396 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `name`, `price`, `sale_price`, `image`, `description`, `stock`, `category_id`, `views`, `created_at`) VALUES
(1, 'Motorola G06 POWER 4GB/128GB', 3290000.00, 2990000.00, 'products/DienThoai/product_1.jpg', 'Điện thoại Motorola G06 POWER 4GB/128GB chính hãng, thiết kế thời thượng, hiệu năng ổn định.', 50, 1, 1260, '2026-01-03 02:33:25'),
(2, 'Motorola Moto G35 5G 4GB/128GB', 3990000.00, 3590000.00, 'products/DienThoai/product_2.jpg', 'Điện thoại Motorola Moto G35 5G 4GB/128GB mới nhất, hỗ trợ 5G tốc độ cao.', 50, 1, 431, '2026-01-03 02:33:25'),
(3, 'iPhone 17 Pro Max 256GB', 37990000.00, 35990000.00, 'products/DienThoai/product_3.jpg', 'Siêu phẩm iPhone 17 Pro Max 256GB, chip Apple A19 mạnh mẽ nhất thế giới.', 50, 1, 4513, '2026-01-03 02:33:25'),
(4, 'iPhone 17 Pro 256GB', 34990000.00, 32990000.00, 'products/DienThoai/product_4.jpg', 'iPhone 17 Pro 256GB thiết kế Titan đẳng cấp, camera chụp ảnh đỉnh cao.', 50, 1, 3200, '2026-01-03 02:33:25'),
(5, 'Motorola G86 POWER 5G 8GB/128GB', 7090000.00, 6590000.00, 'products/DienThoai/product_5.jpg', 'Motorola G86 POWER 5G pin khủng, màn hình lớn giải trí cực đã.', 50, 1, 901, '2026-01-03 02:33:25'),
(6, 'Motorola Edge 60 Fusion 5G 8GB/256GB', 8990000.00, 8490000.00, 'products/DienThoai/product_6.jpg', 'Motorola Edge 60 Fusion thiết kế màn hình cong tràn viền, sạc siêu nhanh.', 50, 1, 750, '2026-01-03 02:33:25'),
(7, 'Motorola Razr 60 5G 8GB/256GB', 18990000.00, 17590000.00, 'products/DienThoai/product_7.jpg', 'Điện thoại gập Motorola Razr 60 sành điệu, nhỏ gọn trong lòng bàn tay.', 50, 1, 1500, '2026-01-03 02:33:25'),
(8, 'Samsung Galaxy A17 5G 8GB/128GB', 6190000.00, 5890000.00, 'products/DienThoai/product_8.jpg', 'Samsung Galaxy A17 5G camera sắc nét, pin dùng cả ngày dài.', 50, 1, 2100, '2026-01-03 02:33:25'),
(9, 'Samsung Galaxy S25 FE 5G 8GB/128GB', 14190000.00, 13490000.00, 'products/DienThoai/product_9.jpg', 'Galaxy S25 FE phiên bản Fan Edition, hiệu năng flagship giá tốt.', 50, 1, 2800, '2026-01-03 02:33:25'),
(10, 'OPPO Find X9 Pro 5G 16GB/512GB', 32990000.00, 30990000.00, 'products/DienThoai/product_10.jpg', 'OPPO Find X9 Pro camera Hasselblad, khả năng zoom quang học cực đại.', 50, 1, 1100, '2026-01-03 02:33:25'),
(11, 'OPPO Find X9 5G 12GB/256GB', 22990000.00, 21490000.00, 'products/DienThoai/product_11.jpg', 'OPPO Find X9 thiết kế sang trọng, sạc nhanh SuperVOOC.', 50, 1, 980, '2026-01-03 02:33:25'),
(12, 'Xiaomi 15T Pro 5G 12GB/256GB', 18490000.00, 17990000.00, 'products/DienThoai/product_12.jpg', 'Xiaomi 15T Pro cấu hình quái vật, chiến game mượt mà.', 50, 1, 1450, '2026-01-03 02:33:25'),
(13, 'vivo V60 Lite 5G 8GB/256GB', 10490000.00, 9990000.00, 'products/DienThoai/product_13.jpg', 'vivo V60 Lite chuyên gia selfie, thiết kế mỏng nhẹ thời trang.', 50, 1, 670, '2026-01-03 02:33:25'),
(14, 'Xiaomi 15T 5G 12GB/256GB', 13990000.00, 12990000.00, 'products/DienThoai/product_14.jpg', 'Xiaomi 15T màn hình tần số quét cao, trải nghiệm vuốt chạm mượt mà.', 50, 1, 1300, '2026-01-03 02:33:25'),
(15, 'realme C85 Pro 8GB/128GB', 6490000.00, 5990000.00, 'products/DienThoai/product_15.jpg', 'realme C85 Pro sạc nhanh, pin trâu, thiết kế mặt lưng độc đáo.', 50, 1, 560, '2026-01-03 02:33:25'),
(16, 'vivo V60 5G 12GB/256GB', 15990000.00, 14990000.00, 'products/DienThoai/product_16.jpg', 'vivo V60 5G chụp đêm siêu nét, hiệu năng mạnh mẽ trong tầm giá.', 50, 1, 890, '2026-01-03 02:33:25'),
(17, 'Honor X7d 5G 8GB/256GB', 7090000.00, 6690000.00, 'products/DienThoai/product_17.jpg', 'Honor X7d 5G độ bền cao, chống va đập tốt, pin 6000mAh.', 50, 1, 420, '2026-01-03 02:33:25'),
(18, 'HONOR Magic V5 5G 16GB/512GB', 44990000.00, 42990000.00, 'products/DienThoai/product_18.jpg', 'HONOR Magic V5 điện thoại gập mỏng nhất thế giới, công nghệ bản lề mới.', 50, 1, 350, '2026-01-03 02:33:25'),
(19, 'Tecno Spark Go 2 3GB/64GB', 2290000.00, 2090000.00, 'products/DienThoai/product_19.jpg', 'Tecno Spark Go 2 giá rẻ, loa kép âm thanh lớn, pin bền bỉ.', 50, 1, 1200, '2026-01-03 02:33:25'),
(20, 'Điện thoại định vị trẻ em Masstel Alfa 5', 1390000.00, 1190000.00, 'products/DienThoai/product_20.jpg', 'Masstel Alfa 5 định vị chính xác, giúp cha mẹ an tâm hơn.', 50, 1, 300, '2026-01-03 02:33:25'),
(21, 'iPhone 16 Pro Max 256GB', 30590000.00, 29590000.00, 'products/DienThoai/product_21.jpg', 'iPhone 16 Pro Max viền titan, nút Action Button tiện lợi.', 50, 1, 5023, '2026-01-03 02:33:25'),
(22, 'iPhone 16 128GB', 21290000.00, 20590000.00, 'products/DienThoai/product_22.png', 'iPhone 16 màu sắc mới trẻ trung, Dynamic Island tiện ích.', 50, 1, 4101, '2026-01-03 02:33:25'),
(23, 'Samsung Galaxy A07 4GB/64GB', 3090000.00, 2890000.00, 'products/DienThoai/product_23.jpg', 'Samsung Galaxy A07 giá rẻ, màn hình lớn, phù hợp học sinh sinh viên.', 50, 1, 2500, '2026-01-03 02:33:25'),
(24, 'Samsung Galaxy S25 Ultra 5G 12GB/256GB', 27780000.00, 26780000.00, 'products/DienThoai/product_24.jpg', 'Galaxy S25 Ultra tích hợp bút S-Pen, camera mắt thần bóng đêm.', 50, 1, 4800, '2026-01-03 02:33:25'),
(25, 'OPPO A6 Pro 8GB/128GB', 7490000.00, 6990000.00, 'products/DienThoai/product_25.jpg', 'OPPO A6 Pro thiết kế Reno Glow, camera chân dung AI.', 50, 1, 950, '2026-01-03 02:33:25'),
(26, 'OPPO A6 Pro 5G 12GB/256GB', 9990000.00, 9490000.00, 'products/DienThoai/product_26.jpg', 'OPPO A6 Pro 5G phiên bản nâng cấp bộ nhớ, đa nhiệm mượt mà.', 50, 1, 880, '2026-01-03 02:33:25'),
(27, 'Xiaomi 15T 5G 12GB/512GB Xám', 14990000.00, 14490000.00, 'products/DienThoai/product_27.jpg', 'Xiaomi 15T màu xám sang trọng, dung lượng lưu trữ cực lớn.', 50, 1, 620, '2026-01-03 02:33:25'),
(28, 'Xiaomi 15T Pro 5G 12GB/1TB', 20490000.00, 19990000.00, 'products/DienThoai/product_28.jpg', 'Xiaomi 15T Pro bản 1TB, không lo hết bộ nhớ.', 50, 1, 450, '2026-01-03 02:33:25'),
(29, 'Xiaomi 15T Pro 5G 12GB/512GB Đen', 19490000.00, 18990000.00, 'products/DienThoai/product_29.jpg', 'Xiaomi 15T Pro màu đen mạnh mẽ, hiệu năng top đầu bảng.', 50, 1, 500, '2026-01-03 02:33:25'),
(30, 'vivo X300 5G 12GB/256GB', 19990000.00, 18990000.00, 'products/DienThoai/product_30.jpg', 'vivo X300 hợp tác ZEISS, nhiếp ảnh chuyên nghiệp.', 50, 1, 700, '2026-01-03 02:33:25'),
(31, 'vivo X300 Pro 5G 16GB/512GB', 29990000.00, 28990000.00, 'products/DienThoai/product_31.jpg', 'vivo X300 Pro chip xử lý hình ảnh V3, màn hình 2K sắc nét.', 50, 1, 650, '2026-01-03 02:33:25'),
(32, 'realme C85 5G 8GB/256GB', 7690000.00, 7190000.00, 'products/DienThoai/product_32.jpg', 'realme C85 5G thiết kế lấy cảm hứng từ thiên nhiên, sạc nhanh SuperVOOC.', 50, 1, 550, '2026-01-03 02:33:25'),
(33, 'HONOR 400 Lite 12GB/256GB', 8830000.00, 8330000.00, 'products/DienThoai/product_33.jpg', 'HONOR 400 Lite màn hình bảo vệ mắt, camera 100MP.', 50, 1, 480, '2026-01-03 02:33:25'),
(34, 'iPhone 16e 128GB', 13990000.00, 12990000.00, 'products/DienThoai/product_34.jpg', 'iPhone 16e phiên bản giá rẻ, hiệu năng mạnh mẽ từ Apple.', 50, 1, 2200, '2026-01-03 02:33:25'),
(35, 'Samsung Galaxy Z Fold7 5G 12GB/256GB', 40990000.00, 38990000.00, 'products/DienThoai/product_35.jpg', 'Galaxy Z Fold7 gập mở quyền năng, đa nhiệm như PC.', 50, 1, 1801, '2026-01-03 02:33:25'),
(36, 'Samsung Galaxy A56 5G 12GB/256GB', 11280000.00, 10780000.00, 'products/DienThoai/product_36.jpg', 'Galaxy A56 5G thiết kế Key Island, kháng nước IP67.', 50, 1, 3100, '2026-01-03 02:33:25'),
(37, 'iPhone 15 128GB', 17290000.00, 16590000.00, 'products/DienThoai/product_37.jpg', 'iPhone 15 cổng USB-C tiện lợi, camera 48MP.', 50, 1, 3800, '2026-01-03 02:33:25'),
(38, 'Samsung Galaxy A26 5G 6GB/128GB', 6270000.00, 5970000.00, 'products/DienThoai/product_38.jpg', 'Samsung Galaxy A26 màn hình Super AMOLED rực rỡ.', 50, 1, 2400, '2026-01-03 02:33:25'),
(39, 'Samsung Galaxy A06 5G 6GB/128GB', 3910000.00, 3610000.00, 'products/DienThoai/product_39.jpg', 'Samsung Galaxy A06 5G giá tốt nhất phân khúc, pin 5000mAh.', 50, 1, 2601, '2026-01-03 02:33:25'),
(40, 'Masstel S9 6GB/256GB', 2940000.00, 2740000.00, 'products/DienThoai/product_40.jpg', 'Masstel S9 thương hiệu Việt, cấu hình tốt trong tầm giá.', 50, 1, 300, '2026-01-03 02:33:25'),
(41, 'Xiaomi Redmi Note 14 Pro+ 5G 12GB/512GB', 11160000.00, 10660000.00, 'products/DienThoai/product_41.jpg', 'Redmi Note 14 Pro+ camera 200MP, sạc thần tốc 120W.', 50, 1, 3500, '2026-01-03 02:33:25'),
(42, 'Xiaomi Redmi Note 14 Pro 8GB/256GB', 6650000.00, 6350000.00, 'products/DienThoai/product_42.jpg', 'Redmi Note 14 Pro hiệu năng gaming, màn hình 120Hz.', 50, 1, 3300, '2026-01-03 02:33:25'),
(43, 'OPPO Reno14 F 5G 8GB/256GB Hồng', 10300000.00, 9800000.00, 'products/DienThoai/product_43.jpg', 'OPPO Reno14 F màu hồng nữ tính, chuyên gia chân dung.', 50, 1, 1100, '2026-01-03 02:33:25'),
(44, 'vivo V50 Lite 5G 8GB/256GB', 8810000.00, 8410000.00, 'products/DienThoai/product_44.jpg', 'vivo V50 Lite vòng sáng Aura, chụp ảnh ảo diệu.', 50, 1, 900, '2026-01-03 02:33:25'),
(45, 'OPPO Reno14 F 5G 12GB/256GB', 11290000.00, 10790000.00, 'products/DienThoai/product_45.jpg', 'OPPO Reno14 F bản RAM cao, đa nhiệm không giật lag.', 50, 1, 850, '2026-01-03 02:33:25'),
(46, 'Xiaomi Redmi Note 14 Pro 5G 8GB/256GB', 7920000.00, 7520000.00, 'products/DienThoai/product_46.jpg', 'Redmi Note 14 Pro 5G kết nối siêu tốc, chiến game online cực đã.', 50, 1, 3100, '2026-01-03 02:33:25'),
(47, 'Xiaomi Redmi Note 14 5G 8GB/256GB', 6760000.00, 6360000.00, 'products/DienThoai/product_47.jpg', 'Redmi Note 14 5G quốc dân, ngon bổ rẻ.', 50, 1, 3600, '2026-01-03 02:33:25'),
(48, 'realme 15T 5G 8GB/256GB', 8990000.00, 8490000.00, 'products/DienThoai/product_48.jpg', 'realme 15T 5G thiết kế GT, hiệu năng mạnh mẽ.', 50, 1, 500, '2026-01-03 02:33:25'),
(49, 'HONOR X8c 8GB/256GB', 4800000.00, 4500000.00, 'products/DienThoai/product_49.jpg', 'HONOR X8c mỏng nhẹ, pin trâu, màn hình tràn viền.', 50, 1, 600, '2026-01-03 02:33:25'),
(50, 'iPhone 15 Plus 128GB', 19590000.00, 18890000.00, 'products/DienThoai/product_50.jpg', 'iPhone 15 Plus màn hình lớn 6.7 inch, pin siêu trâu.', 50, 1, 2900, '2026-01-03 02:33:25'),
(51, 'iPhone 13 128GB', 12390000.00, 11890000.00, 'products/DienThoai/product_51.jpg', 'iPhone 13 vẫn rất đáng mua với hiệu năng ổn định và thiết kế đẹp.', 50, 1, 4502, '2026-01-03 02:33:25'),
(52, 'Samsung Galaxy A36 5G 12GB/256GB', 9110000.00, 8610000.00, 'products/DienThoai/product_52.jpg', 'Samsung Galaxy A36 5G thiết kế hiện đại, chống nước bụi.', 50, 1, 2200, '2026-01-03 02:33:25'),
(53, 'Samsung Galaxy S24 5G 8GB/256GB', 16110000.00, 15410000.00, 'products/DienThoai/product_53.jpg', 'Galaxy S24 5G AI Phone, nhỏ gọn nhưng mạnh mẽ.', 50, 1, 3100, '2026-01-03 02:33:25'),
(54, 'Xiaomi Redmi 15 6GB/128GB', 4790000.00, 4490000.00, 'products/DienThoai/product_54.jpg', 'Xiaomi Redmi 15 mặt lưng kính sang trọng, camera 108MP.', 50, 1, 2700, '2026-01-03 02:33:25'),
(55, 'OPPO Reno14 Pro 5G 12GB/512GB', 18650000.00, 17950000.00, 'products/DienThoai/product_55.jpg', 'OPPO Reno14 Pro chân dung chuyên nghiệp, sạc siêu nhanh 80W.', 50, 1, 900, '2026-01-03 02:33:25'),
(56, 'Xiaomi Redmi 15C 6GB/128GB', 3990000.00, 3690000.00, 'products/DienThoai/product_56.jpg', 'Xiaomi Redmi 15C giá rẻ, màn hình lớn giải trí tốt.', 50, 1, 2100, '2026-01-03 02:33:25'),
(57, 'OPPO Reno14 5G 12GB/512GB', 16690000.00, 15990000.00, 'products/DienThoai/product_57.jpg', 'OPPO Reno14 5G thiết kế dòng chảy 3D, camera AI.', 50, 1, 850, '2026-01-03 02:33:25'),
(58, 'realme 15 5G 12GB/256GB', 11490000.00, 10990000.00, 'products/DienThoai/product_58.jpg', 'realme 15 5G hiệu năng hàng đầu phân khúc, màn hình đẹp.', 50, 1, 600, '2026-01-03 02:33:25'),
(59, 'Samsung Galaxy Z Flip7 5G 12GB/256GB', 24990000.00, 23990000.00, 'products/DienThoai/product_59.jpg', 'Galaxy Z Flip7 màn hình phụ lớn hơn, cá tính hơn.', 50, 1, 1600, '2026-01-03 02:33:25'),
(60, 'HONOR X9c Smart 5G 12GB/256GB', 6150000.00, 5850000.00, 'products/DienThoai/product_60.jpg', 'HONOR X9c Smart siêu bền, rơi không vỡ, pin trâu.', 50, 1, 750, '2026-01-03 02:33:25'),
(61, 'Tecno Spark GO 1 3GB/64GB', 2160000.00, 1960000.00, 'products/DienThoai/product_61.jpg', 'Tecno Spark GO 1 thiết kế Dynamic Port thú vị, giá rẻ.', 50, 1, 1100, '2026-01-03 02:33:25'),
(62, 'iPhone 14 128GB', 13990000.00, 13290000.00, 'products/DienThoai/product_62.jpg', 'iPhone 14 thiết kế bền bỉ, quay phim Action Mode.', 50, 1, 3900, '2026-01-03 02:33:25'),
(63, 'OPPO A5 8GB/128GB', 6290000.00, 5990000.00, 'products/DienThoai/product_63.jpg', 'OPPO A5 loa kép âm lượng 300%, pin bền bỉ.', 50, 1, 1300, '2026-01-03 02:33:25'),
(64, 'Samsung Galaxy S25 5G 12GB/256GB', 17190000.00, 16490000.00, 'products/DienThoai/product_64.jpg', 'Samsung Galaxy S25 nâng cấp toàn diện về AI và camera.', 50, 1, 2800, '2026-01-03 02:33:25'),
(65, 'Samsung Galaxy Z Flip7 FE 5G 8GB/128GB', 14590000.00, 13890000.00, 'products/DienThoai/product_65.jpg', 'Galaxy Z Flip7 FE phiên bản gập giá dễ tiếp cận.', 50, 1, 1200, '2026-01-03 02:33:25'),
(66, 'Samsung Galaxy S24 FE 5G 8GB/256GB', 13660000.00, 12960000.00, 'products/DienThoai/product_66.jpg', 'Galaxy S24 FE màn hình lớn, hiệu năng flagship.', 50, 1, 1900, '2026-01-03 02:33:25'),
(67, 'iPhone 17 256GB', 24990000.00, 23990000.00, 'products/DienThoai/product_67.jpg', 'iPhone 17 chip A19, màu sắc mới, camera nâng cấp.', 50, 1, 4000, '2026-01-03 02:33:25'),
(68, 'iPhone Air 256GB', 30990000.00, 29990000.00, 'products/DienThoai/product_68.jpg', 'iPhone Air siêu mỏng, thiết kế đột phá của Apple.', 50, 1, 5505, '2026-01-03 02:33:25'),
(69, 'HONOR X8b 8GB/512GB', 6860000.00, 6360000.00, 'products/DienThoai/product_69.jpg', 'HONOR X8b camera selfie 50MP có đèn flash, mỏng nhẹ.', 50, 1, 600, '2026-01-03 02:33:25'),
(70, 'Xiaomi 14T 5G 12GB/512GB Xanh', 10740000.00, 10240000.00, 'products/DienThoai/product_70.jpg', 'Xiaomi 14T ống kính Leica, chụp ảnh nghệ thuật.', 50, 1, 1500, '2026-01-03 02:33:25'),
(71, 'OPPO A5 Pro 8GB/256GB', 6870000.00, 6470000.00, 'products/DienThoai/product_71.jpg', 'OPPO A5 Pro màn hình cong, thiết kế cao cấp giá tầm trung.', 50, 1, 800, '2026-01-03 02:33:25'),
(72, 'HONOR 400 5G 12GB/256GB Đen', 13250000.00, 12750000.00, 'products/DienThoai/product_72.jpg', 'HONOR 400 5G chip mạnh, camera chụp chân dung chuẩn studio.', 50, 1, 450, '2026-01-03 02:33:25'),
(73, 'realme 15 Pro 5G 12GB/256GB', 14990000.00, 14290000.00, 'products/DienThoai/product_73.jpg', 'realme 15 Pro zoom kính tiềm vọng, thiết kế da sang trọng.', 50, 1, 550, '2026-01-03 02:33:25'),
(74, 'vivo Y04 4GB/128GB', 3430000.00, 3130000.00, 'products/DienThoai/product_74.jpg', 'vivo Y04 giá rẻ, pin trâu, thiết kế bền bỉ.', 50, 1, 1200, '2026-01-03 02:33:25'),
(75, 'OPPO A5i Pro 8GB/128GB', 5290000.00, 4990000.00, 'products/DienThoai/product_75.jpg', 'OPPO A5i Pro màn hình sáng, sạc nhanh.', 50, 1, 950, '2026-01-03 02:33:25'),
(76, 'OPPO Reno13 F 5G 8GB/256GB', 9810000.00, 9310000.00, 'products/DienThoai/product_76.jpg', 'OPPO Reno13 F đèn viền thông báo, thiết kế mỏng nhẹ.', 50, 1, 1100, '2026-01-03 02:33:25'),
(77, 'realme 14T 5G 8GB/256GB', 6840000.00, 6440000.00, 'products/DienThoai/product_77.jpg', 'realme 14T 5G hiệu năng cao, tản nhiệt tốt.', 50, 1, 700, '2026-01-03 02:33:25'),
(78, 'vivo V40 Lite 8GB/256GB', 8340000.00, 7940000.00, 'products/DienThoai/product_78.jpg', 'vivo V40 Lite sạc siêu nhanh 80W, đảm bảo dùng lâu dài.', 50, 1, 800, '2026-01-03 02:33:25'),
(79, 'realme 14 5G 12GB/256GB', 8900000.00, 8500000.00, 'products/DienThoai/product_79.jpg', 'realme 14 5G màn hình 120Hz, camera OIS chống rung.', 50, 1, 650, '2026-01-03 02:33:25'),
(80, 'OPPO Find X8 Pro 5G 16GB/512GB', 22450000.00, 21450000.00, 'products/DienThoai/product_80.jpg', 'OPPO Find X8 Pro đỉnh cao nhiếp ảnh di động.', 50, 1, 1200, '2026-01-03 02:33:25'),
(81, 'OPPO Find N3 Flip 5G 12GB/256GB Hồng', 13990000.00, 12990000.00, 'products/DienThoai/product_81.jpg', 'OPPO Find N3 Flip camera 3 ống kính, màn hình ngoài tiện dụng.', 50, 1, 1500, '2026-01-03 02:33:25'),
(82, 'realme Note 70 4GB/64GB', 3090000.00, 2890000.00, 'products/DienThoai/product_82.jpg', 'realme Note 70 giá rẻ, kháng nước kháng bụi IP54.', 50, 1, 2000, '2026-01-03 02:33:25'),
(83, 'vivo V30e 5G 12GB/256GB', 10300000.00, 9800000.00, 'products/DienThoai/product_83.jpg', 'vivo V30e 5G pin khủng 5500mAh nhưng vẫn mỏng nhẹ.', 50, 1, 900, '2026-01-03 02:33:25'),
(84, 'realme C71 6GB/128GB', 4410000.00, 4110000.00, 'products/DienThoai/product_84.jpg', 'realme C71 thiết kế vân ánh sáng, chụp ảnh đẹp.', 50, 1, 1300, '2026-01-03 02:33:25'),
(85, 'Xiaomi Redmi Note 14 8GB/128GB', 5100000.00, 4800000.00, 'products/DienThoai/product_85.jpg', 'Redmi Note 14 màn hình AMOLED, loa kép stereo.', 50, 1, 2500, '2026-01-03 02:33:25'),
(86, 'OPPO A5x 4GB/64GB', 3630000.00, 3330000.00, 'products/DienThoai/product_86.jpg', 'OPPO A5x pin trâu, màn hình giọt nước.', 50, 1, 1800, '2026-01-03 02:33:25'),
(87, 'Samsung Galaxy A17 4GB/128GB', 4690000.00, 4390000.00, 'products/DienThoai/product_87.jpg', 'Samsung Galaxy A17 bản 4G, hiệu năng ổn định.', 50, 1, 1900, '2026-01-03 02:33:25'),
(88, 'Mobell M539 4G', 690000.00, 650000.00, 'products/DienThoai/product_88.jpg', 'Điện thoại phổ thông Mobell M539 4G, sóng khỏe, pin lâu.', 50, 1, 500, '2026-01-03 02:33:25'),
(89, 'Nokia 105 4G Pro', 690000.00, 650000.00, 'products/DienThoai/product_89.jpg', 'Nokia 105 4G Pro siêu bền, nghe gọi rõ ràng.', 50, 1, 800, '2026-01-03 02:33:25'),
(90, 'Mobell M179', 410000.00, 390000.00, 'products/DienThoai/product_90.jpg', 'Mobell M179 nhỏ gọn, bàn phím dễ bấm.', 50, 1, 400, '2026-01-03 02:33:25'),
(91, 'vivo Y19s Pro 8GB/128GB', 5400000.00, 5100000.00, 'products/DienThoai/product_91.jpg', 'vivo Y19s Pro loa to, pin khủng, sạc nhanh.', 50, 1, 1000, '2026-01-03 02:33:25'),
(92, 'Mobell M331 4G', 540000.00, 500000.00, 'products/DienThoai/product_92.jpg', 'Mobell M331 4G thiết kế nắp gập cổ điển.', 50, 1, 600, '2026-01-03 02:33:25'),
(93, 'Masstel IZI 10 4G Type-C', 430000.00, 400000.00, 'products/DienThoai/product_93.jpg', 'Masstel IZI 10 hỗ trợ 4G VoLTE, cổng sạc Type-C tiện lợi.', 50, 1, 700, '2026-01-03 02:33:25'),
(94, 'Xiaomi Redmi A5 3GB/64GB', 2740000.00, 2540000.00, 'products/DienThoai/product_94.jpg', 'Redmi A5 giá siêu rẻ, chạy Android Go mượt mà.', 50, 1, 2200, '2026-01-03 02:33:25'),
(95, 'Masstel IZI T6 4G', 520000.00, 490000.00, 'products/DienThoai/product_95.jpg', 'Masstel IZI T6 chữ to, loa lớn cho người già.', 50, 1, 450, '2026-01-03 02:33:25'),
(96, 'vivo Y21d 6GB/128GB', 6290000.00, 5990000.00, 'products/DienThoai/product_96.jpg', 'vivo Y21d thiết kế siêu mỏng, chụp đêm siêu đẹp.', 50, 1, 850, '2026-01-03 02:33:25'),
(97, 'vivo Y39 5G 8GB/128GB', 7360000.00, 6960000.00, 'products/DienThoai/product_97.jpg', 'vivo Y39 5G kết nối nhanh, đa nhiệm tốt.', 50, 1, 600, '2026-01-03 02:33:25'),
(98, 'vivo Y21d 4GB/128GB', 5290000.00, 4990000.00, 'products/DienThoai/product_98.jpg', 'vivo Y21d bản RAM 4GB kinh tế hơn.', 50, 1, 900, '2026-01-03 02:33:25'),
(99, 'Mobell F209 4G', 610000.00, 580000.00, 'products/DienThoai/product_99.jpg', 'Mobell F209 nắp gập thời trang, 2 SIM 2 Sóng.', 50, 1, 550, '2026-01-03 02:33:25'),
(100, 'Nokia HMD 105 4G', 640000.00, 600000.00, 'products/DienThoai/product_100.jpg', 'Nokia HMD 105 4G phiên bản mới, bền bỉ trứ danh.', 50, 1, 750, '2026-01-03 02:33:25'),
(101, 'iPhone 16 Pro 128GB', 25590000.00, 24590000.00, 'products/DienThoai/product_101.png', 'iPhone 16 Pro nhỏ gọn, sức mạnh Pro.', 50, 1, 3500, '2026-01-03 02:33:25'),
(102, 'Nokia 3210 4G', 1490000.00, 1390000.00, 'products/DienThoai/product_102.jpg', 'Huyền thoại Nokia 3210 trở lại với kết nối 4G.', 50, 1, 1200, '2026-01-03 02:33:25'),
(103, 'Samsung Galaxy S24 Ultra 5G 12GB/256GB', 22590000.00, 21590000.00, 'products/DienThoai/product_103.jpg', 'Galaxy S24 Ultra khung Titan, AI tích hợp sâu.', 50, 1, 2800, '2026-01-03 02:33:25'),
(104, 'vivo Y29 8GB/128GB', 6380000.00, 5980000.00, 'products/DienThoai/product_104.jpg', 'vivo Y29 sạc siêu tốc, thiết kế ánh kim.', 50, 1, 700, '2026-01-03 02:33:25'),
(105, 'Nokia 220 4G', 980000.00, 930000.00, 'products/DienThoai/product_105.jpg', 'Nokia 220 4G thiết kế cổ điển, màn hình màu.', 50, 1, 600, '2026-01-03 02:33:25'),
(106, 'realme C75x 8GB/128GB', 5200000.00, 4900000.00, 'products/DienThoai/product_106.jpg', 'realme C75x camera AI 50MP, pin 5000mAh.', 50, 1, 800, '2026-01-03 02:33:25'),
(107, 'vivo Y21d 6GB/256GB', 6990000.00, 6590000.00, 'products/DienThoai/product_107.jpg', 'vivo Y21d bản bộ nhớ trong lớn 256GB.', 50, 1, 500, '2026-01-03 02:33:25'),
(108, 'HONOR X5b Plus 4GB/128GB', 2940000.00, 2740000.00, 'products/DienThoai/product_108.jpg', 'HONOR X5b Plus giá rẻ, pin trâu, màn hình lớn.', 50, 1, 950, '2026-01-03 02:33:25'),
(109, 'Honor X7d 8GB/256GB', 5690000.00, 5390000.00, 'products/DienThoai/product_109.jpg', 'Honor X7d bản 4G giá tốt hơn, vẫn bền bỉ.', 50, 1, 400, '2026-01-03 02:33:25'),
(110, 'Nokia 110 4G Pro', 780000.00, 740000.00, 'products/DienThoai/product_110.jpg', 'Nokia 110 4G Pro thiết kế sang trọng hơn, bàn phím êm.', 50, 1, 650, '2026-01-03 02:33:25'),
(111, 'HONOR X6c 6GB/128GB', 4290000.00, 3990000.00, 'products/DienThoai/product_111.jpg', 'HONOR X6c camera 50MP, thiết kế bắt mắt.', 50, 1, 800, '2026-01-03 02:33:25'),
(112, 'Mobell M239 4G', 430000.00, 400000.00, 'products/DienThoai/product_112.jpg', 'Mobell M239 4G giá rẻ nhất phân khúc.', 50, 1, 350, '2026-01-03 02:33:25'),
(113, 'Xiaomi Redmi 13x 6GB/128GB', 3720000.00, 3420000.00, 'products/DienThoai/product_113.jpg', 'Redmi 13x mặt lưng kính, giá bình dân.', 50, 1, 2100, '2026-01-03 02:33:25'),
(114, 'OPPO A60 8GB/128GB', 5400000.00, 5100000.00, 'products/DienThoai/product_114.jpg', 'OPPO A60 siêu bền chuẩn quân đội, kháng nước.', 50, 1, 2300, '2026-01-03 02:33:25'),
(115, 'Masstel Fami 50 4G', 620000.00, 580000.00, 'products/DienThoai/product_115.jpg', 'Masstel Fami 50 thiết kế dành riêng cho người cao tuổi.', 50, 1, 400, '2026-01-03 02:33:25'),
(116, 'HONOR Play 10 3GB/64GB', 1990000.00, 1790000.00, 'products/DienThoai/product_116.jpg', 'HONOR Play 10 smartphone giá rẻ cho học sinh.', 50, 1, 900, '2026-01-03 02:33:25'),
(117, 'realme Note 60x 4GB/64GB', 2540000.00, 2340000.00, 'products/DienThoai/product_117.jpg', 'realme Note 60x cấu hình ổn trong tầm giá 2 triệu.', 50, 1, 1500, '2026-01-03 02:33:25'),
(118, 'Masstel IZI 10 4G', 430000.00, 400000.00, 'products/DienThoai/product_118.jpg', 'Masstel IZI 10 cơ bản, dễ sử dụng.', 50, 1, 500, '2026-01-03 02:33:25'),
(119, 'Samsung Galaxy A06 4GB/64GB', 3140000.00, 2940000.00, 'products/DienThoai/product_119.jpg', 'Samsung Galaxy A06 bản 4GB RAM, đa nhiệm tốt hơn.', 50, 1, 2400, '2026-01-03 02:33:25'),
(120, 'Samsung Galaxy A16 5G 8GB/256GB', 6670000.00, 6270000.00, 'products/DienThoai/product_120.jpg', 'Galaxy A16 5G hỗ trợ cập nhật lâu dài, thiết kế tối giản.', 50, 1, 2600, '2026-01-03 02:33:25'),
(121, 'AirPods 4', 3090000.00, 2890000.00, 'products/TaiNghe/product_1.jpg', 'Tai nghe AirPods 4 thiết kế mới, âm thanh sống động, kết nối tức thì.', 50, 3, 4502, '2026-01-03 04:28:55'),
(122, 'Tai nghe TWS Samsung Galaxy Buds Core R410N', 1190000.00, 1090000.00, 'products/TaiNghe/product_2.jpg', 'Samsung Galaxy Buds Core âm trầm mạnh mẽ, thiết kế nhỏ gọn.', 50, 3, 1200, '2026-01-03 04:28:55'),
(123, 'AirPods Pro 3', 6790000.00, 6490000.00, 'products/TaiNghe/product_3.jpg', 'AirPods Pro 3 chống ồn chủ động đỉnh cao, âm thanh vòm cá nhân hóa.', 50, 3, 3200, '2026-01-03 04:28:55'),
(124, 'Tai nghe TWS Samsung Galaxy Buds3 FE R420N', 2490000.00, 2290000.00, 'products/TaiNghe/product_4.jpg', 'Galaxy Buds3 FE chống ồn, pin trâu, đeo thoải mái cả ngày.', 50, 3, 850, '2026-01-03 04:28:55'),
(125, 'Tai nghe TWS Samsung Galaxy Buds3 Pro R630N', 4990000.00, 4690000.00, 'products/TaiNghe/product_5.jpg', 'Galaxy Buds3 Pro âm thanh Hi-Fi 24bit, thiết kế Blade Lights độc đáo.', 50, 3, 2100, '2026-01-03 04:28:55'),
(126, 'Tai nghe TWS OPPO ENCO Buds 3 ETEG1', 890000.00, 790000.00, 'products/TaiNghe/product_6.jpg', 'OPPO ENCO Buds 3 bass cực căng, pin dùng lâu.', 50, 3, 5600, '2026-01-03 04:28:55'),
(127, 'AirPods 4 (chống ồn)', 4490000.00, 4290000.00, 'products/TaiNghe/product_7.jpg', 'AirPods 4 phiên bản chống ồn chủ động, trải nghiệm âm thanh tĩnh lặng.', 50, 3, 6700, '2026-01-03 04:28:55'),
(128, 'Tai nghe TWS Xiaomi Redmi Buds 6', 980000.00, 890000.00, 'products/TaiNghe/product_8.jpg', 'Xiaomi Redmi Buds 6 khử tiếng ồn hiệu quả, giá tốt trong tầm tay.', 50, 3, 3400, '2026-01-03 04:28:55'),
(129, 'AirPods Pro Gen 2 (USB-C)', 4990000.00, 4790000.00, 'products/TaiNghe/product_9.jpg', 'AirPods Pro Gen 2 cổng sạc USB-C tiện lợi, chống ồn gấp 2 lần.', 50, 3, 8900, '2026-01-03 04:28:55'),
(130, 'Tai nghe Open-Ear OWS Soundcore AeroFit 2 A3874', 1890000.00, 1750000.00, 'products/TaiNghe/product_10.jpg', 'Soundcore AeroFit 2 thiết kế mở, nghe nhạc an toàn khi vận động.', 50, 3, 450, '2026-01-03 04:28:55'),
(131, 'Tai nghe TWS Soundcore P41i A3937', 1390000.00, 1290000.00, 'products/TaiNghe/product_11.jpg', 'Soundcore P41i có kẹp thông minh, âm thanh chi tiết.', 50, 3, 320, '2026-01-03 04:28:55'),
(132, 'Tai nghe Chụp Tai Soundcore Space One Pro A3062', 3290000.00, 3090000.00, 'products/TaiNghe/product_12.jpg', 'Soundcore Space One Pro chống ồn thích ứng, gập gọn tiện lợi.', 50, 3, 550, '2026-01-03 04:28:55'),
(133, 'Tai nghe TWS Soundcore R60i NC D1202', 760000.00, 690000.00, 'products/TaiNghe/product_13.jpg', 'Soundcore R60i NC giá rẻ, chống ồn tốt, bass mạnh.', 50, 3, 900, '2026-01-03 04:28:55'),
(134, 'Tai nghe TWS OPPO ENCO Buds 3 Pro ETEK1', 870000.00, 790000.00, 'products/TaiNghe/product_14.jpg', 'OPPO ENCO Buds 3 Pro thiết kế thời trang, âm thanh chất lượng cao.', 50, 3, 7200, '2026-01-03 04:28:55'),
(135, 'Tai nghe TWS Ugreen HiTune T3 Pro WS206 35725', 590000.00, 540000.00, 'products/TaiNghe/product_15.jpg', 'Ugreen HiTune T3 Pro kết nối ổn định, âm thanh cân bằng.', 50, 3, 400, '2026-01-03 04:28:55'),
(136, 'Tai nghe Chụp Tai Ugreen Studio Max2 HP205', 390000.00, 350000.00, 'products/TaiNghe/product_16.jpg', 'Ugreen Studio Max2 chụp tai êm ái, nghe nhạc liên tục nhiều giờ.', 50, 3, 300, '2026-01-03 04:28:55'),
(137, 'Tai nghe Chụp Tai JBL Tune 520BT', 990000.00, 890000.00, 'products/TaiNghe/product_17.jpg', 'JBL Tune 520BT công nghệ JBL Pure Bass, pin lên đến 57 giờ.', 50, 3, 4100, '2026-01-03 04:28:55'),
(138, 'Tai nghe TWS OPPO Enco X3s ETED1', 2690000.00, 2490000.00, 'products/TaiNghe/product_18.jpg', 'OPPO Enco X3s âm thanh Hi-Res, đồng sáng tạo với Dynaudio.', 50, 3, 150, '2026-01-03 04:28:55'),
(139, 'Tai nghe TWS Ugreen HiTune P3 WS207 45110', 360000.00, 330000.00, 'products/TaiNghe/product_19.jpg', 'Ugreen HiTune P3 nhỏ gọn, độ trễ thấp khi chơi game.', 50, 3, 250, '2026-01-03 04:28:55'),
(140, 'Tai nghe TWS Ugreen EchoBuds Magic WS211 55137', 805000.00, 750000.00, 'products/TaiNghe/product_20.jpg', 'Ugreen EchoBuds Magic chống ồn AI, đàm thoại rõ ràng.', 50, 3, 350, '2026-01-03 04:28:55'),
(141, 'Tai nghe Chụp Tai Ugreen HiTune Max5c HP203', 470000.00, 420000.00, 'products/TaiNghe/product_21.jpg', 'Ugreen HiTune Max5c giá rẻ, phù hợp học tập và làm việc.', 50, 3, 280, '2026-01-03 04:28:55'),
(142, 'Tai nghe Open-Ear TWS Ugreen ClipBuds Magic WS208 55136', 650000.00, 600000.00, 'products/TaiNghe/product_22.jpg', 'Ugreen ClipBuds Magic dạng kẹp tai độc đáo, không đau tai.', 50, 3, 421, '2026-01-03 04:28:55'),
(143, 'Tai nghe TWS SoundPeats Q3 Pro', 490000.00, 450000.00, 'products/TaiNghe/product_23.jpg', 'SoundPeats Q3 Pro âm thanh HD, thiết kế sang trọng.', 50, 3, 600, '2026-01-03 04:28:55'),
(144, 'Tai nghe TWS Rezo Wave', 470000.00, 420000.00, 'products/TaiNghe/product_24.jpg', 'Rezo Wave thiết kế trẻ trung, màu sắc bắt mắt.', 50, 3, 1100, '2026-01-03 04:28:55'),
(145, 'Tai nghe TWS Rezo Wave Pro ANC', 570000.00, 520000.00, 'products/TaiNghe/product_25.jpg', 'Rezo Wave Pro có ANC, giá cực tốt cho sinh viên.', 50, 3, 950, '2026-01-03 04:28:55'),
(146, 'Tai nghe Chụp Tai Sony WH-CH520', 1065000.00, 990000.00, 'products/TaiNghe/product_26.jpg', 'Sony WH-CH520 nâng cấp âm thanh DSEE, pin 50 giờ.', 50, 3, 3800, '2026-01-03 04:28:55'),
(147, 'Tai nghe Open-Ear OWS JBL Soundgear CLIPS', 3490000.00, 3290000.00, 'products/TaiNghe/product_27.jpg', 'JBL Soundgear CLIPS âm thanh mở JBL OpenSound, kẹp tai chắc chắn.', 50, 3, 500, '2026-01-03 04:28:55'),
(148, 'Tai nghe Dây JBL Endurance Run 3', 0.00, 0.00, 'products/TaiNghe/product_28.jpg', 'JBL Endurance Run 3 thiết kế FlipHook, chống mồ hôi.', 50, 3, 200, '2026-01-03 04:28:55'),
(149, 'Tai nghe JBL Endurance Pace', 1990000.00, 1890000.00, 'products/TaiNghe/product_29.jpg', 'JBL Endurance Pace chuyên dụng cho thể thao, không sợ rơi rớt.', 50, 3, 300, '2026-01-03 04:28:55'),
(150, 'Tai nghe Open-Ear OWS JBL Endurance Zone', 3490000.00, 3290000.00, 'products/TaiNghe/product_30.jpg', 'JBL Endurance Zone âm thanh mạnh mẽ, nhận biết môi trường xung quanh.', 50, 3, 400, '2026-01-03 04:28:55'),
(151, 'Tai nghe TWS JBL Wave Beam 2', 1360000.00, 1260000.00, 'products/TaiNghe/product_31.jpg', 'JBL Wave Beam 2 bass sâu, tùy chỉnh EQ qua app.', 50, 3, 1800, '2026-01-03 04:28:55'),
(152, 'Tai nghe Chụp Tai Alpha Works Flex 688', 1090000.00, 990000.00, 'products/TaiNghe/product_32.jpg', 'Alpha Works Flex 688 chống ồn chủ động, thiết kế Retro.', 50, 3, 150, '2026-01-03 04:28:55'),
(153, 'Tai nghe Chụp Tai Gaming Asus ROG PELTA', 3190000.00, 2990000.00, 'products/TaiNghe/product_33.jpg', 'Asus ROG PELTA âm thanh vòm 7.1, mic lọc ồn AI.', 50, 3, 220, '2026-01-03 04:28:55'),
(154, 'Tai nghe Open-Ear OWS SoundPeats Clip 1', 1190000.00, 1090000.00, 'products/TaiNghe/product_34.jpg', 'SoundPeats Clip 1 thiết kế kẹp tai thời thượng, nghe nhạc thoải mái.', 50, 3, 350, '2026-01-03 04:28:55'),
(155, 'Tai nghe TWS Soundpeats Air5 Pro+', 2190000.00, 1990000.00, 'products/TaiNghe/product_35.jpg', 'Soundpeats Air5 Pro+ chuẩn Hi-Res Audio Wireless, codec LDAC.', 50, 3, 400, '2026-01-03 04:28:55'),
(156, 'Tai nghe TWS SoundPeats C30', 690000.00, 640000.00, 'products/TaiNghe/product_36.jpg', 'SoundPeats C30 giá rẻ, kết nối nhanh, pin ổn.', 50, 3, 500, '2026-01-03 04:28:55'),
(157, 'Tai nghe TWS AVA+ FreeGo W30', 270000.00, 250000.00, 'products/TaiNghe/product_37.jpg', 'AVA+ FreeGo W30 giá siêu rẻ, phù hợp nghe tạp.', 50, 3, 8000, '2026-01-03 04:28:55'),
(158, 'Tai nghe TWS AVA+ FreeGo Y60', 370000.00, 340000.00, 'products/TaiNghe/product_38.jpg', 'AVA+ FreeGo Y60 thiết kế trong suốt độc đáo, âm thanh ổn.', 50, 3, 2500, '2026-01-03 04:28:55'),
(159, 'Tai nghe Chụp Tai Baseus Bass BH1', 650000.00, 600000.00, 'products/TaiNghe/product_39.jpg', 'Baseus Bass BH1 đệm tai êm ái, pin trâu 50h.', 50, 3, 600, '2026-01-03 04:28:55'),
(160, 'Tai nghe TWS Marshall Minor IV', 3050000.00, 2850000.00, 'products/TaiNghe/product_40.jpg', 'Marshall Minor IV thiết kế iconic, chất âm Marshall đặc trưng.', 50, 3, 1300, '2026-01-03 04:28:55'),
(161, 'Tai nghe TWS Xiaomi OpenWear Stereo Pro', 4690000.00, 4390000.00, 'products/TaiNghe/product_41.jpg', 'Xiaomi OpenWear Stereo Pro thiết kế mở cao cấp, driver lớn.', 50, 3, 150, '2026-01-03 04:28:55'),
(162, 'Tai nghe Chụp tai Gaming Razer BlackShark V2 X', 1050000.00, 950000.00, 'products/TaiNghe/product_42.jpg', 'Razer BlackShark V2 X âm thanh giả lập 7.1, chuyên game FPS.', 50, 3, 400, '2026-01-03 04:28:55'),
(163, 'Tai nghe Chụp Tai Baseus Bass BH1 NC', 950000.00, 890000.00, 'products/TaiNghe/product_43.jpg', 'Baseus Bass BH1 NC thêm tính năng chống ồn chủ động giá rẻ.', 50, 3, 200, '2026-01-03 04:28:55'),
(164, 'Tai nghe Chụp Tai Alpha Works Lite 660', 720000.00, 680000.00, 'products/TaiNghe/product_44.jpg', 'Alpha Works Lite 660 nhẹ nhàng, gấp gọn dễ dàng di chuyển.', 50, 3, 300, '2026-01-03 04:28:55'),
(165, 'Tai nghe Chụp Tai Gaming Razer Barracuda X Chroma', 3390000.00, 3190000.00, 'products/TaiNghe/product_45.jpg', 'Razer Barracuda X Chroma có đèn LED RGB, kết nối đa nền tảng.', 50, 3, 100, '2026-01-03 04:28:55'),
(166, 'Tai nghe Bluetooth TWS Baseus Bass BP1 Pro PM132', 460000.00, 420000.00, 'products/TaiNghe/product_46.jpg', 'Baseus Bass BP1 Pro bass mạnh, độ trễ thấp 0.06s.', 50, 3, 2100, '2026-01-03 04:28:55'),
(167, 'Tai nghe Bluetooth chụp tai Alpha Works AW LITE 600', 490000.00, 450000.00, 'products/TaiNghe/product_47.jpg', 'Alpha Works AW LITE 600 thiết kế tối giản, giá dễ tiếp cận.', 50, 3, 1900, '2026-01-03 04:28:55'),
(168, 'Tai nghe Chụp Tai Havit H612BT Pro', 450000.00, 410000.00, 'products/TaiNghe/product_48.jpg', 'Havit H612BT Pro có đèn LED, âm thanh vòm sống động.', 50, 3, 700, '2026-01-03 04:28:55'),
(169, 'Tai nghe TWS Huawei T0014 FreeBuds 5i', 790000.00, 740000.00, 'products/TaiNghe/product_49.jpg', 'Huawei FreeBuds 5i đạt chuẩn Hi-Res Audio, chống ồn đa chế độ.', 50, 3, 650, '2026-01-03 04:28:55'),
(170, 'Tai nghe Chụp Tai Sennheiser Accentum ACAEBT', 3290000.00, 3090000.00, 'products/TaiNghe/product_50.jpg', 'Sennheiser Accentum chất âm Đức chuẩn mực, pin 50 giờ.', 50, 3, 150, '2026-01-03 04:28:55'),
(171, 'Tai nghe truyền xương Shokz OPENRUN PRO 2 S820', 4410000.00, 4190000.00, 'products/TaiNghe/product_51.jpg', 'Shokz OPENRUN PRO 2 công nghệ truyền âm qua xương thế hệ 9.', 50, 3, 400, '2026-01-03 04:28:55'),
(172, 'Tai nghe TWS AVA+ Buds Life Air 2 Pro', 390000.00, 350000.00, 'products/TaiNghe/product_52.jpg', 'AVA+ Buds Life Air 2 Pro chống ồn ANC giá rẻ nhất phân khúc.', 50, 3, 9500, '2026-01-03 04:28:55'),
(173, 'Tai nghe TWS Havit LIFE NC01T TW984', 430000.00, 390000.00, 'products/TaiNghe/product_53.jpg', 'Havit LIFE NC01T thiết kế công thái học, đeo êm tai.', 50, 3, 600, '2026-01-03 04:28:55'),
(174, 'Tai nghe Dây Sennheiser IE200', 2995000.00, 2795000.00, 'products/TaiNghe/product_54.jpg', 'Sennheiser IE200 tai nghe in-ear audiophile nhập môn.', 50, 3, 50, '2026-01-03 04:28:55'),
(175, 'Tai nghe TWS Rezo K50', 460000.00, 420000.00, 'products/TaiNghe/product_55.jpg', 'Rezo K50 vỏ kim loại sang trọng, âm thanh chi tiết.', 50, 3, 5200, '2026-01-03 04:28:55'),
(176, 'Tai nghe TWS Havit TW991 Pro', 690000.00, 640000.00, 'products/TaiNghe/product_56.jpg', 'Havit TW991 Pro chống ồn sâu -35dB, đàm thoại rõ.', 50, 3, 100, '2026-01-03 04:28:55'),
(177, 'Tai nghe TWS Havit TW943 Pro', 430000.00, 390000.00, 'products/TaiNghe/product_57.jpg', 'Havit TW943 Pro màu sắc pastel ngọt ngào.', 50, 3, 2300, '2026-01-03 04:28:55'),
(178, 'Tai nghe TWS Realme Buds T200', 790000.00, 740000.00, 'products/TaiNghe/product_58.jpg', 'Realme Buds T200 driver 10mm, bass dynamic.', 50, 3, 800, '2026-01-03 04:28:55'),
(179, 'Tai nghe Dây EP Razer Hammerhead V3 Earbuds', 1250000.00, 1150000.00, 'products/TaiNghe/product_59.jpg', 'Razer Hammerhead V3 tai nghe dây gaming, jack 3.5mm.', 50, 3, 200, '2026-01-03 04:28:55'),
(180, 'Tai nghe Chụp Tai Havit Space S1', 1750000.00, 1650000.00, 'products/TaiNghe/product_60.jpg', 'Havit Space S1 chống ồn Hybrid, chế độ xuyên âm.', 50, 3, 150, '2026-01-03 04:28:55'),
(181, 'Tai nghe TWS Huawei T0013 FreeBuds 5', 1950000.00, 1850000.00, 'products/TaiNghe/product_61.jpg', 'Huawei FreeBuds 5 thiết kế giọt thủy tinh độc bản.', 50, 3, 200, '2026-01-03 04:28:55'),
(182, 'Tai nghe Chụp Tai Havit H661BT', 290000.00, 250000.00, 'products/TaiNghe/product_62.jpg', 'Havit H661BT tai nghe chụp tai giá rẻ nhất.', 50, 3, 6800, '2026-01-03 04:28:55'),
(183, 'Tai nghe TWS Havit TW992', 430000.00, 390000.00, 'products/TaiNghe/product_63.jpg', 'Havit TW992 thiết kế gaming hầm hố, đèn LED RGB.', 50, 3, 500, '2026-01-03 04:28:55'),
(184, 'Tai nghe TWS AVA+ FreeGo W28', 270000.00, 240000.00, 'products/TaiNghe/product_64.jpg', 'AVA+ FreeGo W28 nhỏ gọn, nhiều màu sắc lựa chọn.', 50, 3, 9800, '2026-01-03 04:28:55'),
(185, 'Tai nghe TWS Havit LIFE 04T', 280000.00, 250000.00, 'products/TaiNghe/product_65.jpg', 'Havit LIFE 04T giá sinh viên, nghe nhạc cơ bản ổn.', 50, 3, 600, '2026-01-03 04:28:55'),
(186, 'Tai nghe TWS realme Buds T200 Lite', 480000.00, 440000.00, 'products/TaiNghe/product_66.jpg', 'Realme Buds T200 Lite phiên bản rút gọn, giá tốt hơn.', 50, 3, 3100, '2026-01-03 04:28:55'),
(187, 'Tai nghe Chụp Tai Gaming HP HyperX Cloud Stinger Core II', 750000.00, 690000.00, 'products/TaiNghe/product_67.jpg', 'HyperX Cloud Stinger Core II nhẹ, đeo thoải mái chơi game lâu.', 50, 3, 1200, '2026-01-03 04:28:55'),
(188, 'Tai nghe Dây AVA+ LiveBass E1', 130000.00, 110000.00, 'products/TaiNghe/product_68.jpg', 'AVA+ LiveBass E1 dây chống rối, âm bass tốt.', 50, 3, 8500, '2026-01-03 04:28:55'),
(189, 'Tai nghe Dây Type C Xiaomi', 155000.00, 140000.00, 'products/TaiNghe/product_69.jpg', 'Tai nghe Type C Xiaomi tương thích tốt với điện thoại Android đời mới.', 50, 3, 4500, '2026-01-03 04:28:55'),
(190, 'Tai nghe Open-Ear TWS Havit OWFIT 02A', 530000.00, 490000.00, 'products/TaiNghe/product_70.jpg', 'Havit OWFIT 02A đeo vành tai chắc chắn khi chạy bộ.', 50, 3, 400, '2026-01-03 04:28:55'),
(191, 'Tai nghe TWS Huawei T0019 FreeBuds 6i', 1390000.00, 1290000.00, 'products/TaiNghe/product_71.jpg', 'Huawei FreeBuds 6i khử ồn tần số rộng, âm bass 11mm.', 50, 3, 300, '2026-01-03 04:28:55'),
(192, 'Tai nghe Dây EP Type C Sony IER-EX15C', 520000.00, 480000.00, 'products/TaiNghe/product_72.jpg', 'Sony IER-EX15C chất âm Sony trong trẻo, jack Type-C.', 50, 3, 150, '2026-01-03 04:28:55'),
(193, 'Tai nghe TWS AVA+ FreeGo PT52', 270000.00, 240000.00, 'products/TaiNghe/product_73.jpg', 'AVA+ FreeGo PT52 hộp sạc trong suốt, hiển thị pin kỹ thuật số.', 50, 3, 9000, '2026-01-03 04:28:55'),
(194, 'Tai nghe TWS Xiaomi Redmi Buds 6 Play', 330000.00, 290000.00, 'products/TaiNghe/product_74.jpg', 'Redmi Buds 6 Play siêu nhỏ nhẹ, pin nghe liên tục 36h kèm hộp.', 50, 3, 7500, '2026-01-03 04:28:55'),
(195, 'Tai nghe TWS Xiaomi Redmi Buds 6 Active', 430000.00, 390000.00, 'products/TaiNghe/product_75.jpg', 'Redmi Buds 6 Active driver 14.2mm, âm thanh sống động.', 50, 3, 5400, '2026-01-03 04:28:55'),
(196, 'Tai nghe Dây AVA+ PC-25', 50000.00, 40000.00, 'products/TaiNghe/product_76.jpg', 'AVA+ PC-25 tai nghe dây siêu rẻ, dùng sơ cua.', 50, 3, 9900, '2026-01-03 04:28:55'),
(197, 'Tai nghe Dây EP AVA+ LiveBass E3', 130000.00, 110000.00, 'products/TaiNghe/product_77.jpg', 'AVA+ LiveBass E3 thiết kế in-ear cách âm tốt.', 50, 3, 1800, '2026-01-03 04:28:55'),
(198, 'Tai nghe Dây JBL C200 SIU', 215000.00, 190000.00, 'products/TaiNghe/product_78.jpg', 'JBL C200 SIU âm thanh JBL Signature Sound trứ danh.', 50, 3, 6200, '2026-01-03 04:28:55'),
(199, 'Tai nghe TWS Baseus Bowie E20', 350000.00, 310000.00, 'products/TaiNghe/product_79.jpg', 'Baseus Bowie E20 kháng nước IPX5, kết nối app định vị.', 50, 3, 4100, '2026-01-03 04:28:55'),
(200, 'EarPods jack cắm USB-C', 540000.00, 500000.00, 'products/TaiNghe/product_80.jpg', 'Tai nghe EarPods chính hãng Apple cổng USB-C.', 50, 3, 5600, '2026-01-03 04:28:55'),
(201, 'Tai nghe TWS Xiaomi Redmi Buds 6 Lite', 475000.00, 430000.00, 'products/TaiNghe/product_81.jpg', 'Redmi Buds 6 Lite chống ồn chủ động 40dB, mic kép AI.', 50, 3, 3900, '2026-01-03 04:28:55'),
(202, 'Tai nghe Dây Type C AVA+ LiveBass E2', 150000.00, 130000.00, 'products/TaiNghe/product_82.jpg', 'AVA+ LiveBass E2 cổng Type-C tiện lợi cho máy không có jack 3.5.', 50, 3, 2100, '2026-01-03 04:28:55'),
(203, 'Tai nghe TWS AVA+ Buds Life Air 3', 390000.00, 350000.00, 'products/TaiNghe/product_83.jpg', 'AVA+ Buds Life Air 3 thiết kế giống AirPods Pro, giá rẻ.', 50, 3, 4200, '2026-01-03 04:28:55'),
(204, 'Tai nghe Dây Type C AVA+ LiveBass E4', 150000.00, 130000.00, 'products/TaiNghe/product_84.jpg', 'AVA+ LiveBass E4 dây dù bền bỉ, chống đứt gãy.', 50, 3, 1500, '2026-01-03 04:28:55'),
(205, 'Tai nghe Dây Apple MMTN2', 540000.00, 500000.00, 'products/TaiNghe/product_85.jpg', 'Tai nghe EarPods cổng Lightning cho iPhone đời cũ.', 50, 3, 8900, '2026-01-03 04:28:55'),
(206, 'Tai nghe TWS AVA+ Go P310', 190000.00, 160000.00, 'products/TaiNghe/product_86.jpg', 'AVA+ Go P310 màu pastel dễ thương, nhỏ gọn.', 50, 3, 3400, '2026-01-03 04:28:55'),
(207, 'Tai nghe TWS OPPO ENCO Buds 2 ETE41', 590000.00, 540000.00, 'products/TaiNghe/product_87.jpeg', 'OPPO ENCO Buds 2 điều khiển cảm ứng nhạy, chụp ảnh từ xa.', 50, 3, 9100, '2026-01-03 04:28:55'),
(208, 'Tai nghe TWS AVA+ Go F25', 250000.00, 220000.00, 'products/TaiNghe/product_88.jpg', 'AVA+ Go F25 âm thanh nổi, kết nối Bluetooth 5.3.', 50, 3, 8801, '2026-01-03 04:28:55'),
(209, 'Tai nghe Chụp Tai Havit H662BT', 350000.00, 310000.00, 'products/TaiNghe/product_89.jpg', 'Havit H662BT đệm tai giả da mềm mại, không gây đau tai.', 50, 3, 2200, '2026-01-03 04:28:55'),
(210, 'Tai nghe Dây Baseus Encok HZ20', 130000.00, 110000.00, 'products/TaiNghe/product_90.jpg', 'Baseus Encok HZ20 âm thanh Hi-Res Audio, thiết kế công thái học.', 50, 3, 1100, '2026-01-03 04:28:55'),
(211, 'Tai nghe Open-Ear TWS AVA+ FreeGo OWS800', 550000.00, 500000.00, 'products/TaiNghe/product_91.jpg', 'AVA+ FreeGo OWS800 nghe nhạc nhưng vẫn nghe được tiếng môi trường.', 50, 3, 750, '2026-01-03 04:28:55'),
(212, 'Tai nghe Dây Type C Samsung EO-IC100', 390000.00, 350000.00, 'products/TaiNghe/product_92.jpg', 'Tai nghe AKG Samsung cổng Type-C, chất âm cân bằng.', 50, 3, 400, '2026-01-03 04:28:55'),
(213, 'Tai nghe TWS AVA+ FreeGo Y50', 290000.00, 260000.00, 'products/TaiNghe/product_93.jpg', 'AVA+ FreeGo Y50 pin trâu, nghe nhạc liên tục 4h.', 50, 3, 1800, '2026-01-03 04:28:55'),
(214, 'Tai nghe Dây OPPO MH135', 220000.00, 190000.00, 'products/TaiNghe/product_94.jpg', 'Tai nghe dây OPPO MH135 zin theo máy, bền bỉ.', 50, 3, 3100, '2026-01-03 04:28:55'),
(215, 'Tai nghe Open-Ear TWS AVA+ FreeGo OWS04', 450000.00, 410000.00, 'products/TaiNghe/product_95.jpg', 'AVA+ FreeGo OWS04 thiết kế móc vành tai thể thao.', 50, 3, 900, '2026-01-03 04:28:55'),
(216, 'Tai nghe TWS Havit TW923 Pro', 530000.00, 480000.00, 'products/TaiNghe/product_96.jpg', 'Havit TW923 Pro hộp sạc thiết kế lạ mắt, âm bass sâu.', 50, 3, 600, '2026-01-03 04:28:55'),
(217, 'Tai nghe Chụp Tai Havit H667BT', 380000.00, 340000.00, 'products/TaiNghe/product_97.jpg', 'Havit H667BT phong cách tối giản, phù hợp văn phòng.', 50, 3, 1200, '2026-01-03 04:28:55'),
(218, 'Tai nghe Bluetooth chụp tai Baseus Bass BH1 Lite', 390000.00, 350000.00, 'products/TaiNghe/product_98.jpg', 'Baseus Bass BH1 Lite phiên bản rút gọn, nhẹ hơn.', 50, 3, 500, '2026-01-03 04:28:55'),
(219, 'Tai nghe TWS Havit TW996 Pro', 430000.00, 390000.00, 'products/TaiNghe/product_99.jpg', 'Havit TW996 Pro màn hình LED hiển thị pin trên hộp sạc.', 50, 3, 800, '2026-01-03 04:28:55'),
(220, 'Tai nghe TWS Huawei T0016 FreeBuds SE 2', 490000.00, 450000.00, 'products/TaiNghe/product_100.jpg', 'Huawei FreeBuds SE 2 nhỏ gọn, sạc nhanh 10 phút nghe 3 giờ.', 50, 3, 600, '2026-01-03 04:28:55'),
(221, 'Baseus Comet Pro 30W E0027Y kèm Cáp Lightning và Type C', 850000.00, 790000.00, 'products/SacDuPhong/product_1.jpg', 'Sạc dự phòng Baseus Comet Pro 30W tích hợp sẵn cáp tiện lợi, sạc nhanh đa thiết bị.', 49, 2, 2703, '2026-01-03 04:52:04'),
(222, 'Ugreen 30W PB773 kèm Cáp Type C', 1390000.00, 1290000.00, 'products/SacDuPhong/product_2.jpg', 'Sạc dự phòng Ugreen 30W hỗ trợ sạc không dây từ tính Qi2 mới nhất.', 50, 2, 170, '2026-01-03 04:52:04'),
(223, 'Xmobile 100W JP339', 1290000.00, 1190000.00, 'products/SacDuPhong/product_3.jpg', 'Pin sạc Xmobile 100W dung lượng khủng 15000mAh, sạc laptop cực nhanh.', 50, 2, 120, '2026-01-03 04:52:04'),
(224, 'Xiaomi 33W PB2030MI kèm Cáp Type C', 690000.00, 650000.00, 'products/SacDuPhong/product_4.jpg', 'Xiaomi PB2030MI 20000mAh sạc nhanh 33W, thiết kế bền bỉ.', 50, 2, 5500, '2026-01-03 04:52:04'),
(225, 'Anker 45W A1638 kèm cáp dây rút Type C', 980000.00, 890000.00, 'products/SacDuPhong/product_5.jpg', 'Anker A1638 45W nhỏ gọn, cáp dây rút thông minh chống rối.', 50, 2, 270, '2026-01-03 04:52:04'),
(226, 'Xmobile 20W DS2054B kèm Cáp Type C', 470000.00, 420000.00, 'products/SacDuPhong/product_6.jpg', 'Xmobile DS2054B 10000mAh mỏng nhẹ, sạc nhanh PD 20W.', 50, 2, 1400, '2026-01-03 04:52:04'),
(227, 'Ugreen 30W PB532', 690000.00, 650000.00, 'products/SacDuPhong/product_7.jpg', 'Ugreen PB532 20000mAh dung lượng lớn, sạc cùng lúc nhiều máy.', 50, 2, 900, '2026-01-03 04:52:04'),
(228, 'Ugreen 67W PB550 kèm Cáp Type C', 1050000.00, 990000.00, 'products/SacDuPhong/product_8.jpg', 'Ugreen PB550 công suất 67W mạnh mẽ, sạc được cho MacBook.', 50, 2, 240, '2026-01-03 04:52:04'),
(229, 'Anker Zolo 165W A1695 kèm cáp dây rút Type C', 1490000.00, 1390000.00, 'products/SacDuPhong/product_9.jpg', 'Anker Zolo 165W siêu phẩm sạc nhanh, màn hình hiển thị thông số.', 50, 2, 1000, '2026-01-03 04:52:04'),
(230, 'Xmobile 22.5W H32 kèm Cáp Lightning và Type C', 700000.00, 650000.00, 'products/SacDuPhong/product_10.jpg', 'Xmobile H32 20000mAh tích hợp 2 cáp sạc, không cần mang dây rời.', 50, 2, 3900, '2026-01-03 04:52:04'),
(231, 'Xiaomi 22.5W PB2020MI kèm Cáp Type C', 590000.00, 550000.00, 'products/SacDuPhong/product_11.jpg', 'Xiaomi PB2020MI giá rẻ, hiệu suất cao, vỏ nhựa ABS chống cháy.', 50, 2, 6600, '2026-01-03 04:52:04'),
(232, 'Xmobile 65W DS2294B kèm Cáp Type C', 890000.00, 850000.00, 'products/SacDuPhong/product_12.jpg', 'Xmobile DS2294B 65W sạc laptop và điện thoại siêu tốc.', 50, 2, 450, '2026-01-03 04:52:04'),
(233, 'Ugreen 20W Uno PB764', 790000.00, 750000.00, 'products/SacDuPhong/product_13.jpg', 'Ugreen Uno PB764 thiết kế robot ngộ nghĩnh, sạc từ tính Qi2.', 50, 2, 470, '2026-01-03 04:52:04'),
(234, 'Xmobile 22.5W New Power P11 kèm Cáp Type C', 500000.00, 460000.00, 'products/SacDuPhong/product_14.jpg', 'Xmobile New Power P11 sạc không dây từ tính tiện lợi.', 50, 2, 1300, '2026-01-03 04:52:04'),
(235, 'Xmobile 22.5W F13 kèm Cáp Type C', 430000.00, 390000.00, 'products/SacDuPhong/product_15.jpg', 'Xmobile F13 nhỏ gọn trong lòng bàn tay, sạc nhanh 22.5W.', 50, 2, 890, '2026-01-03 04:52:04'),
(236, 'Xmobile 45W MH803 kèm Cáp Lightning và Type C', 800000.00, 750000.00, 'products/SacDuPhong/product_16.jpg', 'Xmobile MH803 20000mAh sạc nhanh 45W, tương thích nhiều thiết bị.', 50, 2, 13800, '2026-01-03 04:52:04'),
(237, 'Baseus Nomos 45W PPNMS-1030SC kèm Cáp Type C', 845000.00, 790000.00, 'products/SacDuPhong/product_17.jpg', 'Baseus Nomos 45W thiết kế trong suốt, sạc nhanh 2 chiều.', 50, 2, 1000, '2026-01-03 04:52:04'),
(238, 'Anker MagGo 30W A1664', 1190000.00, 1090000.00, 'products/SacDuPhong/product_18.jpg', 'Anker MagGo A1664 chuẩn Qi2 mới, hít nam châm cực mạnh.', 50, 2, 2100, '2026-01-03 04:52:04'),
(239, 'Xmobile 22.5W MH811 kèm Cáp Lightning và Type C', 700000.00, 650000.00, 'products/SacDuPhong/product_19.jpg', 'Xmobile MH811 dung lượng 20000mAh, đi kèm cáp Lightning tiện dụng.', 50, 2, 48600, '2026-01-03 04:52:04'),
(240, 'Xmobile 20W JP331', 500000.00, 460000.00, 'products/SacDuPhong/product_20.jpg', 'Xmobile JP331 sạc không dây MagSafe, giá bình dân.', 50, 2, 41200, '2026-01-03 04:52:04'),
(241, 'Xmobile 22.5W H19 kèm Cáp Lightning và Type C', 470000.00, 430000.00, 'products/SacDuPhong/product_21.jpg', 'Xmobile H19 thiết kế thời trang, có màn hình LED báo pin.', 50, 2, 24200, '2026-01-03 04:52:04'),
(242, 'Xmobile 22.5W YM-672', 550000.00, 500000.00, 'products/SacDuPhong/product_22.jpg', 'Xmobile YM-672 vỏ kim loại sang trọng, tản nhiệt tốt.', 50, 2, 28400, '2026-01-03 04:52:04'),
(243, 'Xmobile 22.5W JP312 kèm Cáp Lightning và Type C', 650000.00, 600000.00, 'products/SacDuPhong/product_23.jpg', 'Xmobile JP312 dung lượng khủng, sạc nhiều lần cho điện thoại.', 50, 2, 11200, '2026-01-03 04:52:04'),
(244, 'Xmobile 55W JP326', 600000.00, 550000.00, 'products/SacDuPhong/product_24.jpg', 'Xmobile JP326 sạc siêu nhanh 55W, tiết kiệm thời gian chờ đợi.', 50, 2, 2800, '2026-01-03 04:52:04'),
(245, 'Xiaomi 33W PB1033MI kèm Cáp Type C', 500000.00, 460000.00, 'products/SacDuPhong/product_25.jpg', 'Xiaomi PB1033MI 10000mAh bỏ túi gọn nhẹ, sạc nhanh 33W.', 50, 2, 10200, '2026-01-03 04:52:04'),
(246, 'Xmobile 22.5W NeoMice GN-82 kèm Cáp Lightning và Type C', 370000.00, 340000.00, 'products/SacDuPhong/product_26.jpg', 'Xmobile NeoMice GN-82 siêu nhỏ gọn, dễ thương.', 50, 2, 2200, '2026-01-03 04:52:04'),
(247, 'Ugreen 20W PB206', 650000.00, 600000.00, 'products/SacDuPhong/product_27.jpg', 'Ugreen PB206 sạc từ tính chắc chắn, lớp phủ silicon mềm mịn.', 50, 2, 6600, '2026-01-03 04:52:04'),
(248, 'Xmobile 22.5W Cookie AX119 kèm Cáp Type C', 430000.00, 390000.00, 'products/SacDuPhong/product_28.jpg', 'Xmobile Cookie AX119 hình bánh quy độc đáo, sạc nhanh PD.', 50, 2, 670, '2026-01-03 04:52:04'),
(249, 'Xmobile 22.5W SnapGo GS-M3 kèm Cáp Lightning và Type C', 550000.00, 500000.00, 'products/SacDuPhong/product_29.jpg', 'Xmobile SnapGo GS-M3 tích hợp chân đế xem phim tiện lợi.', 50, 2, 570, '2026-01-03 04:52:04'),
(250, 'Xmobile 100W M3 tích hợp đèn Pin', 950000.00, 890000.00, 'products/SacDuPhong/product_30.jpg', 'Xmobile M3 27000mAh trạm sạc di động, có đèn pin dã ngoại.', 50, 2, 680, '2026-01-03 04:52:04'),
(251, 'Ugreen 20W PB763', 890000.00, 840000.00, 'products/SacDuPhong/product_31.jpg', 'Ugreen PB763 thiết kế Robot, màn hình biểu cảm khuôn mặt.', 50, 2, 1300, '2026-01-03 04:52:04'),
(252, 'Ugreen 30W PB502', 450000.00, 410000.00, 'products/SacDuPhong/product_32.jpg', 'Ugreen PB502 sạc nhanh 2 chiều, bảo vệ quá dòng an toàn.', 50, 2, 400, '2026-01-03 04:52:04'),
(253, 'Baseus PicoGo 45W PPPG-1W45C kèm Cáp Type C', 590000.00, 550000.00, 'products/SacDuPhong/product_33.jpg', 'Baseus PicoGo 45W nhỏ nhưng có võ, sạc laptop ổn.', 50, 2, 690, '2026-01-03 04:52:04'),
(254, 'Ugreen 22.5W PB505 kèm Cáp Type C', 690000.00, 650000.00, 'products/SacDuPhong/product_34.jpg', 'Ugreen PB505 20000mAh dung lượng thực cao, sạc bền bỉ.', 50, 2, 680, '2026-01-03 04:52:04'),
(255, 'Xmobile 100W GN-100', 790000.00, 740000.00, 'products/SacDuPhong/product_35.jpg', 'Xmobile GN-100 công suất lớn 100W, sạc MacBook Pro cực nhanh.', 50, 2, 530, '2026-01-03 04:52:04'),
(256, 'Baseus 65W Free2Pull PPLSC01-20 kèm cáp Type C', 1090000.00, 990000.00, 'products/SacDuPhong/product_36.jpg', 'Baseus Free2Pull cáp rút tiện lợi, công suất 65W.', 50, 2, 1000, '2026-01-03 04:52:04'),
(257, 'Xiaomi 165W PB1165MI kèm Cáp Type C', 1290000.00, 1190000.00, 'products/SacDuPhong/product_37.jpg', 'Xiaomi PB1165MI sạc siêu nhanh 120W cho điện thoại Xiaomi.', 50, 2, 90, '2026-01-03 04:52:04'),
(258, 'AVA+ 10.5W Q7', 330000.00, 300000.00, 'products/SacDuPhong/product_38.jpg', 'AVA+ Q7 20000mAh giá rẻ vô địch, phù hợp sinh viên.', 50, 2, 317200, '2026-01-03 04:52:04'),
(259, 'AVA+ 10.5W GN-05', 230000.00, 210000.00, 'products/SacDuPhong/product_39.jpg', 'AVA+ GN-05 nhỏ gọn, nhiều màu sắc trẻ trung.', 50, 2, 289100, '2026-01-03 04:52:04'),
(260, 'AVA+ 10.5W G-DX258 kèm Cáp Lightning và Cáp Type C', 450000.00, 410000.00, 'products/SacDuPhong/product_40.jpg', 'AVA+ G-DX258 20000mAh tích hợp sẵn 2 dây sạc.', 50, 2, 105300, '2026-01-03 04:52:04');
INSERT INTO `product` (`id`, `name`, `price`, `sale_price`, `image`, `description`, `stock`, `category_id`, `views`, `created_at`) VALUES
(261, 'AVA+ 12W DS808A', 230000.00, 210000.00, 'products/SacDuPhong/product_41.jpg', 'AVA+ DS808A thiết kế vân sọc chống trầy xước.', 50, 2, 160700, '2026-01-03 04:52:04'),
(262, 'AVA+ 15W JP399', 290000.00, 260000.00, 'products/SacDuPhong/product_42.jpg', 'AVA+ JP399 sạc nhanh 15W qua cổng Type-C.', 50, 2, 294300, '2026-01-03 04:52:04'),
(263, 'AVA+ 15W DS608A', 290000.00, 260000.00, 'products/SacDuPhong/product_43.jpg', 'AVA+ DS608A bền bỉ, an toàn, giá tốt.', 50, 2, 158600, '2026-01-03 04:52:04'),
(264, 'Xmobile 22.5W JP325 kèm Cáp Lightning và Cáp Type C', 470000.00, 430000.00, 'products/SacDuPhong/product_44.jpg', 'Xmobile JP325 thiết kế hiện đại, sạc nhanh QC 3.0.', 50, 2, 61600, '2026-01-03 04:52:04'),
(265, 'Xiaomi 22.5W Lite P16ZM', 400000.00, 370000.00, 'products/SacDuPhong/product_45.jpg', 'Xiaomi Lite P16ZM mỏng nhẹ, dễ dàng mang theo.', 50, 2, 39900, '2026-01-03 04:52:04'),
(266, 'Baseus 22.5W Comet PPMD20 kèm cáp Lightning và Type C', 750000.00, 700000.00, 'products/SacDuPhong/product_46.jpg', 'Baseus Comet PPMD20 có màn hình LED, dây sạc tích hợp.', 50, 2, 97100, '2026-01-03 04:52:04'),
(267, 'Xmobile 22.5W A16', 550000.00, 500000.00, 'products/SacDuPhong/product_47.jpg', 'Xmobile A16 màu xanh bắt mắt, dung lượng cao.', 50, 2, 25600, '2026-01-03 04:52:04'),
(268, 'Baseus Lipow 22.5W PPJP312 kèm Cáp Lightning và Type C', 550000.00, 500000.00, 'products/SacDuPhong/product_48.jpg', 'Baseus Lipow PPJP312 sạc cùng lúc 3 thiết bị.', 50, 2, 17100, '2026-01-03 04:52:04'),
(269, 'AVA+ 10.5W JP311 kèm Cáp Lightning và Type C', 490000.00, 450000.00, 'products/SacDuPhong/product_49.jpg', 'AVA+ JP311 20000mAh nguồn năng lượng dồi dào cho cả ngày.', 50, 2, 2800, '2026-01-03 04:52:04'),
(270, 'Xmobile 22.5W M12-3', 500000.00, 460000.00, 'products/SacDuPhong/product_50.jpg', 'Xmobile M12-3 sạc không dây tiện lợi, có chân chống.', 50, 2, 27600, '2026-01-03 04:52:04'),
(271, 'Hydrus 10.5W K108 kèm Cáp Lightning - Type C - Micro', 230000.00, 210000.00, 'products/SacDuPhong/product_51.jpg', 'Hydrus K108 tích hợp đủ 3 đầu sạc phổ biến nhất.', 50, 2, 10800, '2026-01-03 04:52:04'),
(272, 'AVA+ 12W JP288', 250000.00, 230000.00, 'products/SacDuPhong/product_52.jpg', 'AVA+ JP288 thiết kế nhỏ nhắn, bỏ túi dễ dàng.', 50, 2, 15100, '2026-01-03 04:52:04'),
(273, 'Baseus Qpow 3 Ultra 22.5W PPFLS-2022 kèm Cáp Lightning và Type C', 800000.00, 750000.00, 'products/SacDuPhong/product_53.jpg', 'Baseus Qpow 3 Ultra sạc nhanh, thiết kế dây đeo tiện lợi.', 50, 2, 1600, '2026-01-03 04:52:04'),
(274, 'Baseus 22.5W Comet PPMD10 kèm cáp Lightning và Type C', 550000.00, 500000.00, 'products/SacDuPhong/product_54.jpg', 'Baseus Comet PPMD10 phiên bản 10000mAh gọn nhẹ.', 50, 2, 75700, '2026-01-03 04:52:04'),
(275, 'Baseus 20W Bipow 2 PPBD2-2W20 kèm Cáp Dây Rút Type C', 580000.00, 540000.00, 'products/SacDuPhong/product_55.jpg', 'Baseus Bipow 2 màn hình kỹ thuật số, sạc nhanh 20W.', 50, 2, 14200, '2026-01-03 04:52:04'),
(276, 'Baseus Comet Pro 30W E0027X kèm Cáp Lightning và Type C', 650000.00, 600000.00, 'products/SacDuPhong/product_56.jpg', 'Baseus Comet Pro E0027X sạc nhanh cho iPhone 15 series.', 50, 2, 1100, '2026-01-03 04:52:04'),
(277, 'Xmobile 20W DS2254A kèm Cáp Type C', 470000.00, 430000.00, 'products/SacDuPhong/product_57.jpg', 'Xmobile DS2254A vỏ nhám cầm chắc tay, không bám vân tay.', 50, 2, 2100, '2026-01-03 04:52:04'),
(278, 'Xmobile 20W T156', 430000.00, 390000.00, 'products/SacDuPhong/product_58.jpg', 'Xmobile T156 sạc không dây từ tính giá rẻ.', 50, 2, 53300, '2026-01-03 04:52:04'),
(279, 'Baseus Qpow 3 Ultra 22.5W PPFLS-1022 kèm Cáp Lightning và Type C', 600000.00, 550000.00, 'products/SacDuPhong/product_59.jpg', 'Baseus Qpow 3 Ultra 10000mAh nhỏ gọn, sạc nhanh.', 50, 2, 857, '2026-01-03 04:52:04'),
(280, 'Samsung 25W EB-P3400', 620000.00, 580000.00, 'products/SacDuPhong/product_60.jpg', 'Samsung EB-P3400 làm từ vật liệu tái chế, thân thiện môi trường.', 50, 2, 9000, '2026-01-03 04:52:04'),
(281, 'AVA+ 10.5W G-289 kèm Cáp Lightning - Type C - Micro', 400000.00, 360000.00, 'products/SacDuPhong/product_61.jpg', 'AVA+ G-289 20000mAh sạc thả ga, không lo hết pin.', 50, 2, 22400, '2026-01-03 04:52:04'),
(282, 'Xmobile 22.5W SnapGo R-38 kèm Cáp Lightning và Type C', 410000.00, 370000.00, 'products/SacDuPhong/product_62.jpg', 'Xmobile SnapGo R-38 thiết kế năng động, có dây đeo.', 50, 2, 2600, '2026-01-03 04:52:04'),
(283, 'Innostyle PowerSmart 12W IP12SABLK', 290000.00, 260000.00, 'products/SacDuPhong/product_63.jpg', 'Innostyle PowerSmart siêu mỏng, siêu nhẹ.', 50, 2, 6600, '2026-01-03 04:52:04'),
(284, 'Samsung 45W EB-P4520', 965000.00, 900000.00, 'products/SacDuPhong/product_64.jpg', 'Samsung EB-P4520 công suất 45W sạc nhanh Super Fast Charging 2.0.', 50, 2, 4700, '2026-01-03 04:52:04'),
(285, 'Xmobile 22.5W MH806 kèm Cáp Lightning và Type C', 370000.00, 340000.00, 'products/SacDuPhong/product_65.jpg', 'Xmobile MH806 tích hợp 2 cáp sạc gọn gàng.', 50, 2, 2000, '2026-01-03 04:52:04'),
(286, 'Baseus Qpow 3 Ultra 45W PPFLS-2045 kèm Cáp Lightning và Type C', 900000.00, 850000.00, 'products/SacDuPhong/product_66.jpg', 'Baseus Qpow 3 Ultra 45W sạc laptop và điện thoại cùng lúc.', 50, 2, 84, '2026-01-03 04:52:04'),
(287, 'Baseus 30W PPCXM10T kèm cáp Type C', 675000.00, 630000.00, 'products/SacDuPhong/product_67.jpg', 'Baseus PPCXM10T sạc không dây từ tính, màu sắc pastel.', 50, 2, 11000, '2026-01-03 04:52:04'),
(288, 'Ugreen 20W PB562', 590000.00, 540000.00, 'products/SacDuPhong/product_68.jpg', 'Ugreen PB562 chân đế gập tiện lợi xem phim khi sạc.', 50, 2, 1800, '2026-01-03 04:52:04'),
(289, 'Innostyle PowerMag Switch 2in1 20W IA20PD', 590000.00, 540000.00, 'products/SacDuPhong/product_69.jpg', 'Innostyle PowerMag Switch vừa là sạc dự phòng, vừa là đế sạc.', 50, 2, 1600, '2026-01-03 04:52:04'),
(290, 'Anker 22.5W A110E kèm Cáp Type C', 515000.00, 480000.00, 'products/SacDuPhong/product_70.jpg', 'Anker A110E màn hình hiển thị pin trực quan.', 50, 2, 428, '2026-01-03 04:52:04'),
(291, 'Anker MagGo 27W A1654', 1150000.00, 1050000.00, 'products/SacDuPhong/product_71.jpg', 'Anker MagGo A1654 mỏng nhẹ, đạt chứng nhận Qi2.', 50, 2, 5200, '2026-01-03 04:52:04'),
(292, 'Ugreen 130W PB721', 1390000.00, 1290000.00, 'products/SacDuPhong/product_72.jpg', 'Ugreen PB721 20000mAh công suất khủng 130W, có màn hình TFT.', 50, 2, 901, '2026-01-03 04:52:04'),
(293, 'Innostyle PowerMag Slim 20W IM20PD', 550000.00, 500000.00, 'products/SacDuPhong/product_73.jpg', 'Innostyle PowerMag Slim mỏng nhất thế giới, dính chắc chắn.', 50, 2, 852, '2026-01-03 04:52:04'),
(294, 'Anker Zolo 30W A1688 kèm Cáp Type C', 590000.00, 550000.00, 'products/SacDuPhong/product_74.jpg', 'Anker Zolo 30W cáp bện dù siêu bền, sạc nhanh iPhone 15.', 50, 2, 4800, '2026-01-03 04:52:04'),
(295, 'Ugreen 30W PB535', 550000.00, 500000.00, 'products/SacDuPhong/product_75.jpg', 'Ugreen PB535 10000mAh nhỏ gọn, hoàn thiện cao cấp.', 50, 2, 169, '2026-01-03 04:52:04'),
(296, 'Innostyle PowerSmart 20W IP20G2', 350000.00, 320000.00, 'products/SacDuPhong/product_76.jpg', 'Innostyle PowerSmart 20W kích thước nhỏ hơn thẻ tín dụng.', 50, 2, 1600, '2026-01-03 04:52:04'),
(297, 'Xmobile 22.5W T178BLF tích hợp Adapter sạc', 600000.00, 550000.00, 'products/SacDuPhong/product_77.jpg', 'Xmobile T178BLF cắm trực tiếp ổ điện để sạc lại, cực tiện.', 50, 2, 835, '2026-01-03 04:52:04'),
(298, 'AVA+ 12W DS266C', 230000.00, 210000.00, 'products/SacDuPhong/product_78.jpg', 'AVA+ DS266C giá rẻ, chất lượng ổn định.', 50, 2, 22800, '2026-01-03 04:52:04'),
(299, 'Baseus 30W Qpow 2 PPQD4-10C kèm Cáp Type C', 475000.00, 440000.00, 'products/SacDuPhong/product_79.jpg', 'Baseus Qpow 2 sạc nhanh 30W, tương thích rộng rãi.', 50, 2, 4700, '2026-01-03 04:52:04'),
(300, 'Baseus Qpow 3 Ultra 45W PPFLS-1045 kèm Cáp Lightning và Type C', 650000.00, 600000.00, 'products/SacDuPhong/product_80.jpg', 'Baseus Qpow 3 Ultra 10000mAh sạc nhanh 2 chiều 45W.', 50, 2, 84, '2026-01-03 04:52:04'),
(301, 'Ốp lưng MagSafe iPhone 17 Pro Max PC TPU JINYA', 440000.00, 400000.00, 'products/OpLung/product_1.jpg', 'Ốp lưng JINYA cao cấp, hỗ trợ MagSafe, chống sốc hiệu quả.', 49, 4, 987, '2026-01-03 05:00:38'),
(302, 'Ốp lưng MagSafe iPhone 17 Pro Max TechWoven Apple', 1690000.00, 1590000.00, 'products/OpLung/product_2.jpg', 'Ốp lưng TechWoven chính hãng Apple, chất liệu vải dệt tinh tế.', 49, 4, 1002, '2026-01-03 05:00:38'),
(303, 'Ốp lưng MagSafe iPhone 16 Pro Max Nhựa Trong Apple', 1390000.00, 1290000.00, 'products/OpLung/product_3.jpg', 'Ốp lưng nhựa trong suốt Apple, khoe trọn vẻ đẹp iPhone.', 50, 4, 10601, '2026-01-03 05:00:38'),
(304, 'Ốp lưng iPhone 17 PC TPU UNIQ LIFEPRO XTREME', 312000.00, 290000.00, 'products/OpLung/product_4.jpg', 'UNIQ LIFEPRO XTREME bảo vệ toàn diện, thiết kế mỏng nhẹ.', 50, 4, 57, '2026-01-03 05:00:38'),
(305, 'Ốp lưng iPhone 17 Pro Max Nylon PC TPU ITSKINS Hybrid R', 656000.00, 600000.00, 'products/OpLung/product_5.jpg', 'ITSKINS Hybrid R siêu bền, chống va đập chuẩn quân đội.', 49, 4, 66, '2026-01-03 05:00:38'),
(306, 'Ốp lưng MagSafe iPhone 17 Pro PC TPU JINYA', 440000.00, 400000.00, 'products/OpLung/product_6.jpg', 'Ốp lưng JINYA cho iPhone 17 Pro, viền dẻo dễ tháo lắp.', 50, 4, 142, '2026-01-03 05:00:38'),
(307, 'Ốp lưng MagSafe iPhone 17 Pro PC Super Slim 0.5mm MIPOW SMC17C-WT', 312000.00, 290000.00, 'products/OpLung/product_7.jpg', 'MIPOW Super Slim siêu mỏng 0.5mm, cảm giác như không dùng ốp.', 50, 4, 29, '2026-01-03 05:00:38'),
(308, 'Ốp lưng MagSafe iPhone Air PC TPU JINYA', 440000.00, 400000.00, 'products/OpLung/product_8.jpg', 'Ốp lưng JINYA dành riêng cho iPhone Air, hỗ trợ sạc không dây.', 50, 4, 74, '2026-01-03 05:00:38'),
(309, 'Ốp lưng MagSafe iPhone Air PC TPU SKINARMA SAIDO', 553000.00, 500000.00, 'products/OpLung/product_9.jpg', 'SKINARMA SAIDO phong cách đường phố, cá tính mạnh mẽ.', 50, 4, 6, '2026-01-03 05:00:38'),
(310, 'Ốp lưng iPhone 17 Pro Nylon PC TPU ITSKINS Hybrid R', 574000.00, 520000.00, 'products/OpLung/product_10.jpg', 'ITSKINS Hybrid R bảo vệ tối ưu, mặt lưng nhám chống bám vân tay.', 50, 4, 4, '2026-01-03 05:00:38'),
(311, 'Test Limited Item', 632000.00, 580000.00, 'products/OpLung/product_11.jpg', 'UNIQ IRIDESCIA hiệu ứng màu sắc độc đáo, bắt mắt.', 2, 4, 13, '2026-01-03 05:00:38'),
(312, 'Ốp lưng MagSafe iPhone 17 Pro PU ALU UNIQ MIRELLE', 952000.00, 900000.00, 'products/OpLung/product_12.jpg', 'UNIQ MIRELLE sang trọng với chất liệu da PU và viền nhôm.', 50, 4, 7, '2026-01-03 05:00:38'),
(313, 'Test Normal Item', 483000.00, 440000.00, 'products/OpLung/product_13.jpg', 'Ốp lưng Silicone chính hãng Samsung, mềm mịn êm tay.', 5, 4, 2805, '2026-01-03 05:00:38'),
(314, 'Ốp Lưng Galaxy Z Fold7 Silicone PC SAMSUNG', 1352000.00, 1250000.00, 'products/OpLung/product_14.jpg', 'Ốp lưng Z Fold7 bảo vệ bản lề, kèm dây đeo tiện lợi.', 50, 4, 434, '2026-01-03 05:00:38'),
(315, 'Test OutStock Item', 594000.00, 550000.00, 'products/OpLung/product_15.jpg', 'Ốp lưng Z Flip7 kèm vòng đeo tay thời trang, chắc chắn.', 0, 4, 288, '2026-01-03 05:00:38'),
(316, 'Ốp lưng Galaxy S25 Ultra Silicone PC TPU Samsung', 833000.00, 780000.00, 'products/OpLung/product_16.jpg', 'Ốp lưng đa chất liệu Samsung, bảo vệ toàn diện S25 Ultra.', 50, 4, 784, '2026-01-03 05:00:38'),
(317, 'Ốp lưng Galaxy Z Fold7 SAMSUNG Carbon Shield', 1752000.00, 1650000.00, 'products/OpLung/product_17.jpg', 'Ốp lưng Carbon siêu nhẹ, siêu bền cho Z Fold7.', 50, 4, 169, '2026-01-03 05:00:38'),
(318, 'Ốp lưng Galaxy Z Flip7 PC TPU SAMSUNG Magnet', 654000.00, 600000.00, 'products/OpLung/product_18.jpg', 'Ốp lưng Z Flip7 tích hợp nam châm, tương thích phụ kiện MagSafe.', 50, 4, 87, '2026-01-03 05:00:38'),
(319, 'Ốp lưng MagSafe iPhone 16 Plus Nhựa cứng viền dẻo LAUT Crystal-M', 345000.00, 310000.00, 'products/OpLung/product_19.jpg', 'LAUT Crystal-M trong suốt, chống ố vàng cực tốt.', 50, 4, 447, '2026-01-03 05:00:38'),
(320, 'Ốp lưng Galaxy S25 Edge Silicone PC Samsung', 345000.00, 310000.00, 'products/OpLung/product_20.jpg', 'Ốp lưng Silicone bảo vệ cạnh viền cong của S25 Edge.', 50, 4, 228, '2026-01-03 05:00:38'),
(321, 'Ốp lưng Galaxy S25 Edge PC TPU Samsung', 245000.00, 220000.00, 'products/OpLung/product_21.jpg', 'Ốp lưng PC TPU dẻo dai, ôm sát thân máy.', 50, 4, 198, '2026-01-03 05:00:38'),
(322, 'Ốp lưng Galaxy A17 PC TPU AVA+ JC JCS1601', 100000.00, 80000.00, 'products/OpLung/product_22.jpg', 'Ốp lưng AVA+ giá rẻ, bảo vệ cơ bản cho Galaxy A17.', 50, 4, 38100, '2026-01-03 05:00:38'),
(323, 'Ốp lưng MagSafe iPhone 17 Pro Max PC TPU AVA+ OC Bayer II', 315000.00, 290000.00, 'products/OpLung/product_23.jpg', 'AVA+ OC Bayer II chất liệu cao cấp, không bị ố vàng.', 50, 4, 12800, '2026-01-03 05:00:38'),
(324, 'Ốp lưng Galaxy A07 PC TPU AVA+ OC Pure II', 80000.00, 60000.00, 'products/OpLung/product_24.jpg', 'Ốp lưng trong suốt AVA+ OC Pure II, giá bình dân.', 50, 4, 24300, '2026-01-03 05:00:38'),
(325, 'Ốp lưng Galaxy A56 PC TPU AVA+ JCS1601', 150000.00, 120000.00, 'products/OpLung/product_25.jpg', 'Ốp lưng AVA+ JCS1601 thiết kế đơn giản, hiệu quả.', 50, 4, 53400, '2026-01-03 05:00:38'),
(326, 'Ốp lưng iPhone 13/iPhone 14 Nhựa cứng viền dẻo Jincase JCS1601', 150000.00, 120000.00, 'products/OpLung/product_26.jpg', 'Jincase JCS1601 viền dẻo chống sốc, lưng cứng chống trầy.', 50, 4, 67200, '2026-01-03 05:00:38'),
(327, 'Ốp lưng Galaxy A26 PC TPU AVA+ Pure II', 50000.00, 40000.00, 'products/OpLung/product_27.jpg', 'AVA+ Pure II siêu mỏng, giữ nguyên cảm giác cầm nắm.', 50, 4, 40700, '2026-01-03 05:00:38'),
(328, 'Ốp lưng MagSafe iPhone 16 Pro Max nhựa cứng viền dẻo JM Bayer II X', 280000.00, 250000.00, 'products/OpLung/product_28.jpg', 'JM Bayer II X chống va đập tốt, tương thích sạc không dây.', 50, 4, 21000, '2026-01-03 05:00:38'),
(329, 'Ốp lưng Galaxy A36 PC TPU AVA+ JCS1601', 75000.00, 60000.00, 'products/OpLung/product_29.jpg', 'Ốp lưng giá rẻ cho Galaxy A36, bền bỉ theo thời gian.', 50, 4, 22700, '2026-01-03 05:00:38'),
(330, 'Ốp lưng iPhone 17 Pro Max PC TPU AVA+ OC Bayer II', 225000.00, 200000.00, 'products/OpLung/product_30.jpg', 'AVA+ OC Bayer II bảo vệ camera và màn hình tối ưu.', 50, 4, 6200, '2026-01-03 05:00:38'),
(331, 'Ốp lưng Galaxy A06 5G PC TPU Jincase JCS1601', 30000.00, 25000.00, 'products/OpLung/product_31.jpg', 'Jincase JCS1601 giá siêu rẻ, bảo vệ máy khỏi trầy xước.', 50, 4, 25900, '2026-01-03 05:00:38'),
(332, 'Ốp Lưng iPhone 15 MagSafe PC TPU AVA+ JC JCS003', 120000.00, 100000.00, 'products/OpLung/product_32.jpg', 'Ốp lưng MagSafe giá tốt nhất cho iPhone 15.', 50, 4, 10000, '2026-01-03 05:00:38'),
(333, 'Ốp lưng Galaxy A16 Nhựa cứng viền dẻo Jincase JCS1601', 30000.00, 25000.00, 'products/OpLung/product_33.jpg', 'Jincase JCS1601 mẫu mã đơn giản, dễ sử dụng.', 50, 4, 207800, '2026-01-03 05:00:38'),
(334, 'Ốp lưng MagSafe iPhone 17 Pro Max Nhựa Trong Apple', 1390000.00, 1290000.00, 'products/OpLung/product_34.jpg', 'Ốp lưng nhựa trong Apple chính hãng, khoe màu máy iPhone 17.', 50, 4, 3000, '2026-01-03 05:00:38'),
(335, 'Ốp lưng iPhone 16 Pro Max nhựa cứng viền dẻo JM Bayer II X', 210000.00, 180000.00, 'products/OpLung/product_35.jpg', 'JM Bayer II X thiết kế chống sốc 4 góc.', 50, 4, 12400, '2026-01-03 05:00:38'),
(336, 'Ốp lưng MagSafe iPhone 17 Pro Max PC AVA+ 1.2mm OC Slim Kong', 315000.00, 280000.00, 'products/OpLung/product_36.jpg', 'AVA+ OC Slim Kong siêu mỏng 1.2mm, cầm chắc tay.', 50, 4, 2700, '2026-01-03 05:00:38'),
(337, 'Ốp lưng iPhone 17 Pro Max PC TPU MIPOW Tempered Glass PS17D-CR', 280000.00, 250000.00, 'products/OpLung/product_37.jpg', 'MIPOW Tempered Glass mặt lưng kính cường lực sang trọng.', 50, 4, 1600, '2026-01-03 05:00:38'),
(338, 'Ốp lưng Magsafe iPhone 13/iPhone 14 Nhựa cứng viền dẻo Jincase JCS003', 200000.00, 180000.00, 'products/OpLung/product_38.jpg', 'Jincase JCS003 tích hợp vòng từ tính, sạc nhanh tiện lợi.', 50, 4, 13200, '2026-01-03 05:00:38'),
(339, 'Ốp lưng Galaxy A17 PC TPU có khe đựng thẻ Samsung', 312000.00, 280000.00, 'products/OpLung/product_39.jpg', 'Ốp lưng Samsung tiện lợi với khe đựng thẻ ATM, thẻ thang máy.', 50, 4, 3900, '2026-01-03 05:00:38'),
(340, 'Ốp lưng MagSafe iPhone 17 Pro Max PC TPU MIPOW Tempered Glass MGC17D-CR', 440000.00, 400000.00, 'products/OpLung/product_40.jpg', 'MIPOW MGC17D-CR vừa có kính cường lực, vừa có MagSafe.', 50, 4, 1000, '2026-01-03 05:00:38'),
(341, 'Ốp lưng MagSafe iPhone 15 Plus PC TPU AVA+ JC JCS003', 200000.00, 180000.00, 'products/OpLung/product_41.jpg', 'AVA+ JC JCS003 bảo vệ camera lồi của iPhone 15 Plus.', 50, 4, 2400, '2026-01-03 05:00:38'),
(342, 'Ốp lưng iPhone 15 Plus PC TPU AVA+ JC JCS1601', 150000.00, 120000.00, 'products/OpLung/product_42.jpg', 'AVA+ JC JCS1601 chất liệu cao cấp, không gây trầy xước máy.', 50, 4, 3000, '2026-01-03 05:00:38'),
(343, 'Ốp lưng iPhone 16 Pro Max nhựa cứng viền dẻo Mipow Tempered Glass PS16D-CR', 315000.00, 280000.00, 'products/OpLung/product_43.jpg', 'MIPOW PS16D-CR độ trong suốt tuyệt đối.', 50, 4, 4000, '2026-01-03 05:00:38'),
(344, 'Ốp lưng iPhone 17 Pro Max PC TPU UNIQ LIFEPRO XTREME', 312000.00, 290000.00, 'products/OpLung/product_44.jpg', 'UNIQ LIFEPRO XTREME công nghệ AirLite chống sốc.', 50, 4, 1400, '2026-01-03 05:00:38'),
(345, 'Ốp lưng Galaxy A06 Nhựa cứng viền dẻo Jincase JCS1601', 30000.00, 25000.00, 'products/OpLung/product_45.jpg', 'Jincase JCS1601 rẻ bền đẹp cho Galaxy A06.', 50, 4, 138100, '2026-01-03 05:00:38'),
(346, 'Ốp lưng MagSafe iPhone 17 Pro Max PC TPU AVA+ OC Dim Troy', 405000.00, 370000.00, 'products/OpLung/product_46.jpg', 'AVA+ OC Dim Troy họa tiết mờ ảo, độc đáo.', 50, 4, 1000, '2026-01-03 05:00:38'),
(347, 'Ốp lưng Galaxy S25 FE PC Samsung', 392000.00, 350000.00, 'products/OpLung/product_47.jpg', 'Ốp lưng cứng Samsung bảo vệ S25 FE khỏi va đập mạnh.', 50, 4, 1900, '2026-01-03 05:00:38'),
(348, 'Ốp lưng iPhone 17 Pro Max PC TPU JINYA', 280000.00, 250000.00, 'products/OpLung/product_48.jpg', 'JINYA thiết kế tinh tế, ôm khít từng đường nét máy.', 50, 4, 1000, '2026-01-03 05:00:38'),
(349, 'Ốp lưng Galaxy A56 Silicone PC Samsung', 440000.00, 400000.00, 'products/OpLung/product_49.jpg', 'Ốp lưng Silicone Samsung màu sắc trẻ trung, năng động.', 50, 4, 4200, '2026-01-03 05:00:38'),
(350, 'Ốp lưng MagSafe iPhone 17 Pro PC TPU AVA+ OC Bayer II', 315000.00, 290000.00, 'products/OpLung/product_50.jpg', 'AVA+ OC Bayer II cho iPhone 17 Pro, nam châm hít mạnh.', 50, 4, 1500, '2026-01-03 05:00:38'),
(351, 'Ốp lưng MagSafe iPhone 17 Pro Max JC PC TPU AVA+ KL6501', 495000.00, 450000.00, 'products/OpLung/product_51.jpg', 'AVA+ KL6501 tích hợp chân đế, rảnh tay xem phim.', 50, 4, 934, '2026-01-03 05:00:38'),
(352, 'Ốp lưng Galaxy S25 FE Silicone PC SAMSUNG', 552000.00, 500000.00, 'products/OpLung/product_52.jpg', 'Ốp lưng Silicone PC kết hợp sự mềm mại và cứng cáp.', 50, 4, 1300, '2026-01-03 05:00:38'),
(353, 'Ốp lưng MagSafe iPhone 17 Pro Max JC PC TPU AVA+ KL5320', 495000.00, 450000.00, 'products/OpLung/product_53.jpg', 'AVA+ KL5320 bảo vệ 360 độ, chống rơi vỡ.', 50, 4, 1500, '2026-01-03 05:00:38'),
(354, 'Ốp lưng Galaxy A56 TPU có khe đựng thẻ Samsung', 312000.00, 280000.00, 'products/OpLung/product_54.jpg', 'Ốp lưng TPU dẻo, tích hợp ví đựng thẻ tiện dụng.', 50, 4, 3700, '2026-01-03 05:00:38'),
(355, 'Ốp lưng Galaxy A26 TPU có khe đựng thẻ Samsung', 312000.00, 280000.00, 'products/OpLung/product_55.jpg', 'Phụ kiện chính hãng Samsung cho A26, vừa vặn hoàn hảo.', 50, 4, 3600, '2026-01-03 05:00:38'),
(356, 'Ốp lưng Galaxy S24 FE Nhựa cứng viền dẻo Jincase YF9261', 100000.00, 80000.00, 'products/OpLung/product_56.jpg', 'Jincase YF9261 viền dẻo dễ tháo lắp, không trầy máy.', 50, 4, 14000, '2026-01-03 05:00:38'),
(357, 'Ốp lưng MagSafe iPhone 17 Pro Max Silicone Apple', 1390000.00, 1290000.00, 'products/OpLung/product_57.jpg', 'Ốp lưng Silicone Apple cảm giác cầm nắm êm ái, cao cấp.', 50, 4, 1200, '2026-01-03 05:00:38'),
(358, 'Ốp lưng Galaxy A56 TPU PC Samsung', 273000.00, 240000.00, 'products/OpLung/product_58.jpg', 'Ốp lưng Samsung chính hãng, độ hoàn thiện cao.', 50, 4, 3900, '2026-01-03 05:00:38'),
(359, 'Ốp lưng iPhone 17 Pro PC TPU AVA+ OC Bayer II', 225000.00, 200000.00, 'products/OpLung/product_59.jpg', 'AVA+ OC Bayer II bảo vệ iPhone 17 Pro an toàn tuyệt đối.', 50, 4, 1100, '2026-01-03 05:00:38'),
(360, 'Ốp lưng MagSafe iPhone 17 Pro Max PC UNIQ AIRSUIT', 472000.00, 430000.00, 'products/OpLung/product_60.jpg', 'UNIQ AIRSUIT siêu mỏng, như một lớp da thứ hai.', 50, 4, 780, '2026-01-03 05:00:38'),
(361, 'Ốp lưng Galaxy A17 PC Samsung', 312000.00, 280000.00, 'products/OpLung/product_61.jpg', 'Ốp lưng nhựa cứng Samsung, màu sắc thanh lịch.', 50, 4, 2300, '2026-01-03 05:00:38'),
(362, 'Ốp lưng Galaxy S24 Ultra TPU ARAREE FLEXIELD', 145000.00, 120000.00, 'products/OpLung/product_62.jpg', 'ARAREE FLEXIELD thương hiệu Hàn Quốc, chất lượng cao.', 50, 4, 2400, '2026-01-03 05:00:38'),
(363, 'Ốp lưng Galaxy A56 PC TPU Samsung', 312000.00, 280000.00, 'products/OpLung/product_63.jpg', 'Ốp lưng Samsung chống sốc, bảo vệ camera lồi.', 50, 4, 3100, '2026-01-03 05:00:38'),
(364, 'Ốp lưng MagSafe iPhone 17 Pro Max PC TPU MIPOW Tempered Glass MGB17D-CR', 479000.00, 440000.00, 'products/OpLung/product_64.jpg', 'MIPOW MGB17D-CR viền màu thời trang, lưng kính trong suốt.', 50, 4, 470, '2026-01-03 05:00:38'),
(365, 'Ốp lưng MagSafe iPhone 16 Pro Max nhựa cứng viền dẻo Platinium JM', 360000.00, 320000.00, 'products/OpLung/product_65.jpg', 'Platinium JM thiết kế sang trọng, đẳng cấp.', 50, 4, 6600, '2026-01-03 05:00:38'),
(366, 'Ốp lưng Galaxy A55 Nhựa cứng viền dẻo JM Anti Yellow', 60000.00, 50000.00, 'products/OpLung/product_66.jpg', 'JM Anti Yellow cam kết không ố vàng theo thời gian.', 50, 4, 69000, '2026-01-03 05:00:38'),
(367, 'Ốp lưng MagSafe iPhone 16 Pro Max Nhựa cứng viền dẻo 360 Rotating Jincase KL6501x', 585000.00, 540000.00, 'products/OpLung/product_67.jpg', 'Jincase KL6501x chân đế xoay 360 độ đa năng.', 50, 4, 2300, '2026-01-03 05:00:38'),
(368, 'Ốp lưng MagSafe iPhone 16 Pro Max nhựa cứng PC AVA+ JM Thin 1.2mm', 315000.00, 280000.00, 'products/OpLung/product_68.jpg', 'AVA+ JM Thin siêu mỏng, hỗ trợ MagSafe mạnh mẽ.', 50, 4, 4600, '2026-01-03 05:00:38'),
(369, 'Ốp lưng Galaxy S25 Ultra Nhựa cứng viền dẻo AVA+ YF9261', 200000.00, 170000.00, 'products/OpLung/product_69.jpg', 'AVA+ YF9261 bảo vệ S25 Ultra khỏi mọi va chạm.', 50, 4, 4700, '2026-01-03 05:00:38'),
(370, 'Ốp lưng MagSafe iPhone 16 Pro nhựa cứng viền dẻo JM Bayer II', 210000.00, 180000.00, 'products/OpLung/product_70.jpg', 'JM Bayer II chất liệu nhập khẩu Đức, độ trong suốt cao.', 50, 4, 8200, '2026-01-03 05:00:38'),
(371, 'Ốp lưng iPhone 16 Pro Max MagGo Magnetic 360° Nhựa cứng viền dẻo Anker Ring Stand B2B_A90H1', 385000.00, 350000.00, 'products/OpLung/product_71.jpg', 'Anker Ring Stand tích hợp nhẫn đỡ điện thoại xoay 360 độ.', 50, 4, 5800, '2026-01-03 05:00:38'),
(372, 'Ốp lưng MagSafe iPhone 17 Pro Max PC TPU TPE UNIQ COMBAT', 608000.00, 560000.00, 'products/OpLung/product_72.jpg', 'UNIQ COMBAT cấu trúc 3 lớp bảo vệ tối ưu.', 50, 4, 667, '2026-01-03 05:00:38'),
(373, 'Ốp lưng MagSafe iPhone 16e PC TPU AVA+ OC Pure Pad', 100000.00, 80000.00, 'products/OpLung/product_73.jpg', 'AVA+ OC Pure Pad giá rẻ, chất lượng ổn định.', 50, 4, 1000, '2026-01-03 05:00:38'),
(374, 'Ốp lưng MagSafe iPhone 16 Pro Max nhựa cứng viền dẻo JM Stand Dim Troy X', 450000.00, 410000.00, 'products/OpLung/product_74.jpg', 'JM Stand Dim Troy X có chân đế ẩn tinh tế.', 50, 4, 3300, '2026-01-03 05:00:38'),
(375, 'Ốp lưng iPhone 13/iPhone 14 Nhựa dẻo TPU Jincase JK1171', 200000.00, 170000.00, 'products/OpLung/product_75.jpg', 'Jincase JK1171 nhựa dẻo TPU bền bỉ, không biến dạng.', 50, 4, 4900, '2026-01-03 05:00:38'),
(376, 'Ốp lưng MagSafe iPhone 16 Pro Max Nhựa cứng viền dẻo Jincase JK5318x', 360000.00, 320000.00, 'products/OpLung/product_76.jpg', 'Jincase JK5318x thiết kế hầm hố, cá tính.', 50, 4, 2900, '2026-01-03 05:00:38'),
(377, 'Ốp lưng MagSafe iPhone 16 Pro Max Nhựa cứng viền dẻo KL5320 Jincase 360 Rotating', 540000.00, 500000.00, 'products/OpLung/product_77.jpg', 'Jincase 360 Rotating tiện lợi cho nhu cầu giải trí.', 50, 4, 3900, '2026-01-03 05:00:38'),
(378, 'Ốp lưng Galaxy A36 TPU có khe đựng thẻ Samsung', 195000.00, 170000.00, 'products/OpLung/product_78.jpg', 'Ốp lưng A36 chính hãng, khe thẻ tiện lợi.', 50, 4, 962, '2026-01-03 05:00:38'),
(379, 'Ốp lưng MagSafe iPhone 17 Pro Max PC TPU UNIQ LIFEPRO XTREME', 472000.00, 430000.00, 'products/OpLung/product_79.jpg', 'UNIQ LIFEPRO XTREME phiên bản MagSafe tiện dụng.', 50, 4, 678, '2026-01-03 05:00:38'),
(380, 'Ốp lưng Galaxy A36 PC TPU Samsung', 195000.00, 170000.00, 'products/OpLung/product_80.jpg', 'Ốp lưng Samsung A36 bảo vệ toàn diện, giá hợp lý.', 50, 4, 1200, '2026-01-03 05:00:38');

-- --------------------------------------------------------

--
-- Table structure for table `remember_tokens`
--

DROP TABLE IF EXISTS `remember_tokens`;
CREATE TABLE IF NOT EXISTS `remember_tokens` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_token` (`token`),
  KEY `idx_user` (`user_id`),
  KEY `idx_expires` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

DROP TABLE IF EXISTS `review`;
CREATE TABLE IF NOT EXISTS `review` (
  `review_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `rating` int DEFAULT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('hidden','visible') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'visible',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`review_id`),
  KEY `user_id` (`user_id`),
  KEY `idx_review_product` (`product_id`),
  KEY `idx_review_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`review_id`, `user_id`, `product_id`, `rating`, `comment`, `status`, `created_at`) VALUES
(2, 5, 301, 5, 'Sản phẩm rất tốt, giao hàng nhanh', 'visible', '2026-01-03 08:19:27');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `role` enum('admin','customer') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'customer',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `role`, `created_at`) VALUES
(1, 'Lê Trung Kiên', 'kienkg700@gmail.com', '$2y$10$n0moMXnd6mWcdDMByKdHwO0B0LDxkT/NDURIyj/1GXIuzdWPjiQku', '0916512785', '180 cao lỗ phường 4 quận 8', 'customer', '2025-12-20 05:05:51'),
(4, 'admin', 'admin@example.com', '$2y$10$i4fyG3L/2p.gD0JaTBlvAOfHrVDUUkHY640Kt/eBIkJh62Wqm/fqW', NULL, NULL, 'admin', '2025-12-20 05:33:15'),
(5, 'Test User Chapter4', 'testchapter4@example.com', '$2y$10$xnOmqn308RS1q34ahZ4swesUNpg8ThfuMcPLVJ7qKsxA.CLojmFzG', '0901234567', '', 'customer', '2026-01-03 07:42:49'),
(6, 'Test User', 'test_user_6789@example.com', '$2y$10$5BPPzH8iuVXLpBzEF/hfgOOeuJv3JRxr3B3j6oko4EtmEbd8k4IjK', '0901234567', '123 Test St', 'customer', '2026-01-04 02:47:46'),
(7, '&lt;script&gt;alert(1)&lt;/script&gt;', 'test_xss_1767476961@example.com', '$2y$10$sW/bKJYxB94efuwYgc/SxuBcFfkmOpstgOu5W8u5HKiuZ6e0teKuW', '0909090909', 'Test Addr', 'customer', '2026-01-04 04:49:21'),
(8, 'Long Phone User', 'longphone_1767476962@example.com', '$2y$10$EszGQPC3nHH50krNaccDkejdL4eemROdqbjji0vXCVxp/JGwS5Ovy', '01234567890123456789', '', 'customer', '2026-01-04 04:49:22'),
(9, '&lt;script&gt;alert(1)&lt;/script&gt;', 'test_xss_1767477168@example.com', '$2y$10$FJlhnTxM6vMXV2jZmKKx5ufkmcgZmzMWKB4nq0ng/.TVHnKBGCKKy', '0909090909', 'Test Addr', 'customer', '2026-01-04 04:52:48'),
(10, 'user1', 'user@example.com', '$2y$10$mFFFOIx45xcDf2Bt1e1jkebj6vqKA/hN2lZSmU3TxjTVM398FRHRS', '0123456789', '180 cao lỗ phường 4 quận 8', 'customer', '2026-01-05 08:33:05');

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

DROP TABLE IF EXISTS `vouchers`;
CREATE TABLE IF NOT EXISTS `vouchers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_type` enum('percent','fixed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'fixed',
  `discount_value` decimal(10,2) NOT NULL,
  `min_order_value` decimal(10,2) DEFAULT '0.00',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `usage_limit` int DEFAULT '100',
  `active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`id`, `code`, `discount_type`, `discount_value`, `min_order_value`, `start_date`, `end_date`, `usage_limit`, `active`, `created_at`) VALUES
(1, 'TEST', 'percent', 10.00, 0.00, '2025-12-31', '2026-01-08', 100, 1, '2025-12-31 14:35:00');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_daily_revenue`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_daily_revenue`;
CREATE TABLE IF NOT EXISTS `v_daily_revenue` (
`report_date` date
,`total_orders` bigint
,`completed_orders` decimal(23,0)
,`cancelled_orders` decimal(23,0)
,`revenue` decimal(32,2)
,`total_discount` decimal(32,2)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_monthly_revenue`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_monthly_revenue`;
CREATE TABLE IF NOT EXISTS `v_monthly_revenue` (
`month` varchar(7)
,`year` year
,`month_num` int
,`total_orders` bigint
,`completed_orders` decimal(23,0)
,`revenue` decimal(32,2)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_product_inventory`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_product_inventory`;
CREATE TABLE IF NOT EXISTS `v_product_inventory` (
`id` int
,`name` varchar(150)
,`category_name` varchar(100)
,`stock` int
,`price` decimal(10,2)
,`stock_status` varchar(8)
,`inventory_value` decimal(20,2)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_top_customers`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_top_customers`;
CREATE TABLE IF NOT EXISTS `v_top_customers` (
`id` int
,`name` varchar(100)
,`email` varchar(100)
,`phone` varchar(20)
,`order_count` bigint
,`total_spent` decimal(32,2)
,`last_order_date` datetime
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_top_selling_products`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_top_selling_products`;
CREATE TABLE IF NOT EXISTS `v_top_selling_products` (
`id` int
,`name` varchar(150)
,`price` decimal(10,2)
,`sale_price` decimal(10,2)
,`stock` int
,`image` varchar(255)
,`category_name` varchar(100)
,`total_sold` decimal(32,0)
,`total_revenue` decimal(42,2)
,`order_count` bigint
);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`),
  KEY `idx_wishlist_user` (`user_id`),
  KEY `idx_wishlist_product` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(32, 5, 302, '2026-01-03 07:58:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product`
--
ALTER TABLE `product` ADD FULLTEXT KEY `ft_product_search` (`name`,`description`);

-- --------------------------------------------------------

--
-- Structure for view `v_daily_revenue`
--
DROP TABLE IF EXISTS `v_daily_revenue`;

DROP VIEW IF EXISTS `v_daily_revenue`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_daily_revenue`  AS SELECT cast(`orders`.`order_date` as date) AS `report_date`, count(0) AS `total_orders`, sum((case when (`orders`.`status` = 'completed') then 1 else 0 end)) AS `completed_orders`, sum((case when (`orders`.`status` = 'cancelled') then 1 else 0 end)) AS `cancelled_orders`, sum((case when (`orders`.`status` in ('completed','shipping','confirmed')) then `orders`.`total_amount` else 0 end)) AS `revenue`, sum((case when (`orders`.`status` = 'completed') then `orders`.`discount_amount` else 0 end)) AS `total_discount` FROM `orders` WHERE (`orders`.`status` <> 'cancelled') GROUP BY cast(`orders`.`order_date` as date) ORDER BY `report_date` DESC ;

-- --------------------------------------------------------

--
-- Structure for view `v_monthly_revenue`
--
DROP TABLE IF EXISTS `v_monthly_revenue`;

DROP VIEW IF EXISTS `v_monthly_revenue`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_monthly_revenue`  AS SELECT date_format(`orders`.`order_date`,'%Y-%m') AS `month`, year(`orders`.`order_date`) AS `year`, month(`orders`.`order_date`) AS `month_num`, count(0) AS `total_orders`, sum((case when (`orders`.`status` = 'completed') then 1 else 0 end)) AS `completed_orders`, sum((case when (`orders`.`status` = 'completed') then `orders`.`total_amount` else 0 end)) AS `revenue` FROM `orders` GROUP BY date_format(`orders`.`order_date`,'%Y-%m'), year(`orders`.`order_date`), month(`orders`.`order_date`) ORDER BY `year` DESC, `month_num` DESC ;

-- --------------------------------------------------------

--
-- Structure for view `v_product_inventory`
--
DROP TABLE IF EXISTS `v_product_inventory`;

DROP VIEW IF EXISTS `v_product_inventory`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_product_inventory`  AS SELECT `p`.`id` AS `id`, `p`.`name` AS `name`, `c`.`name` AS `category_name`, `p`.`stock` AS `stock`, `p`.`price` AS `price`, (case when (`p`.`stock` = 0) then 'Hết hàng' when (`p`.`stock` <= 5) then 'Sắp hết' when (`p`.`stock` <= 20) then 'Còn ít' else 'Còn hàng' end) AS `stock_status`, (`p`.`stock` * coalesce(`p`.`sale_price`,`p`.`price`)) AS `inventory_value` FROM (`product` `p` left join `category` `c` on((`p`.`category_id` = `c`.`id`))) ORDER BY `p`.`stock` ASC ;

-- --------------------------------------------------------

--
-- Structure for view `v_top_customers`
--
DROP TABLE IF EXISTS `v_top_customers`;

DROP VIEW IF EXISTS `v_top_customers`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_top_customers`  AS SELECT `u`.`id` AS `id`, `u`.`name` AS `name`, `u`.`email` AS `email`, `u`.`phone` AS `phone`, count(`o`.`id`) AS `order_count`, sum((case when (`o`.`status` = 'completed') then `o`.`total_amount` else 0 end)) AS `total_spent`, max(`o`.`order_date`) AS `last_order_date` FROM (`users` `u` left join `orders` `o` on((`u`.`id` = `o`.`user_id`))) WHERE (`u`.`role` = 'customer') GROUP BY `u`.`id`, `u`.`name`, `u`.`email`, `u`.`phone` ORDER BY `total_spent` DESC ;

-- --------------------------------------------------------

--
-- Structure for view `v_top_selling_products`
--
DROP TABLE IF EXISTS `v_top_selling_products`;

DROP VIEW IF EXISTS `v_top_selling_products`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_top_selling_products`  AS SELECT `p`.`id` AS `id`, `p`.`name` AS `name`, `p`.`price` AS `price`, `p`.`sale_price` AS `sale_price`, `p`.`stock` AS `stock`, `p`.`image` AS `image`, `c`.`name` AS `category_name`, coalesce(sum(`od`.`quantity`),0) AS `total_sold`, coalesce(sum((`od`.`quantity` * `od`.`unit_price`)),0) AS `total_revenue`, coalesce(count(distinct `od`.`order_id`),0) AS `order_count` FROM (((`product` `p` left join `order_detail` `od` on((`p`.`id` = `od`.`product_id`))) left join `orders` `o` on(((`od`.`order_id` = `o`.`id`) and (`o`.`status` = 'completed')))) left join `category` `c` on((`p`.`category_id` = `c`.`id`))) GROUP BY `p`.`id`, `p`.`name`, `p`.`price`, `p`.`sale_price`, `p`.`stock`, `p`.`image`, `c`.`name` ORDER BY `total_sold` DESC ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `remember_tokens`
--
ALTER TABLE `remember_tokens`
  ADD CONSTRAINT `fk_remember_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
