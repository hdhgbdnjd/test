-- Database: software_store

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Table structure for table `products`
--

CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `category` varchar(50) NOT NULL COMMENT 'windows, office, security',
  `stock` int(11) NOT NULL DEFAULT 0,
  `image_icon` varchar(50) NOT NULL DEFAULT 'fas fa-box',
  `is_best_seller` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT IGNORE INTO `products` (`name`, `description`, `price`, `old_price`, `category`, `stock`, `image_icon`, `is_best_seller`) VALUES
('Windows 11 Pro', 'Original License Key for 1 PC. Lifetime Validity.', 15.99, 30.00, 'windows', 145, 'fab fa-windows', 1),
('Office 2021 Pro Plus', 'Bind to Microsoft Account. Online Activation.', 25.99, 45.00, 'office', 4, 'fab fa-microsoft', 1),
('Kaspersky Total Security', '1 Year / 1 Device. Global Key.', 12.00, 15.00, 'security', 500, 'fas fa-shield-alt', 0),
('Windows 10 Home', 'Retail Key. Upgradable to Win 11.', 10.99, 20.00, 'windows', 80, 'fab fa-windows', 0),
('Microsoft 365 Personal', '1 Year Subscription. 1TB OneDrive.', 49.99, 69.99, 'office', 999, 'fas fa-cloud', 0),
('Norton 360 Deluxe', '5 Devices / 1 Year. VPN Included.', 29.99, 89.99, 'security', 50, 'fas fa-shield-virus', 1);

--
-- Table structure for table `orders`
--

CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'completed',
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT IGNORE INTO `orders` (`customer_name`, `product_name`, `amount`, `status`) VALUES
('Ahmed Ali', 'Windows 11 Pro', 15.99, 'completed'),
('Sarah Smith', 'Office 2021', 25.99, 'completed'),
('Khaled Omar', 'Kaspersky', 12.00, 'pending');

--
-- Table structure for table `admins`
--

CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admins`
--

INSERT IGNORE INTO `admins` (`username`, `password`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: password

-- Add image column if not exists (Running this safely)
-- Note: In a real migration we'd use a separate file, but for XAMPP simplified flow:
-- You might need to run this manually in PHPMyAdmin if using the file directly doesn't trigger on existing DB.
-- ALTER TABLE `products` ADD `image` VARCHAR(255) NOT NULL DEFAULT 'assets/img/default_product.png' AFTER `stock`;

COMMIT;
