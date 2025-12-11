-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2025 at 05:39 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dawaghor2`
--

-- --------------------------------------------------------

--
-- Table structure for table `baby_care`
--

CREATE TABLE `baby_care` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cream_moisturizer`
--

CREATE TABLE `cream_moisturizer` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cream_moisturizer`
--

INSERT INTO `cream_moisturizer` (`id`, `name`, `image`, `old_price`, `new_price`) VALUES
(1, 'APLB Zinc Niacinamide Facial Cream 55ml', 'uploads/normal-B6WejFQR7oCUyrUNQSo27X7wCnPimt.webp', 1500, 930);

-- --------------------------------------------------------

--
-- Table structure for table `dental_care`
--

CREATE TABLE `dental_care` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `devices`
--

CREATE TABLE `devices` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `diabetic_care`
--

CREATE TABLE `diabetic_care` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `diapers`
--

CREATE TABLE `diapers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exclusive_deals`
--

CREATE TABLE `exclusive_deals` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hair_care`
--

CREATE TABLE `hair_care` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hair_care`
--

INSERT INTO `hair_care` (`id`, `name`, `image`, `old_price`, `new_price`) VALUES
(1, 'Anti Hair Fall Shampoo 200ml', 'uploads/hairfall.jpg', 240, 200),
(2, 'Onion Oil 100ml', 'uploads/onion.jpg', 180, 140);

-- --------------------------------------------------------

--
-- Table structure for table `herbal_medicine`
--

CREATE TABLE `herbal_medicine` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hygiene_freshness`
--

CREATE TABLE `hygiene_freshness` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `items` text DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `items` text DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `phone`, `address`, `items`, `total`, `created_at`) VALUES
(1, '', '', '', '{\"2\":{\"name\":\"Onion Oil 100ml\",\"price\":140,\"image\":\"uploads/onion.jpg\",\"qty\":4},\"1\":{\"name\":\"Anti Hair Fall Shampoo 200ml\",\"price\":200,\"image\":\"uploads/hairfall.jpg\",\"qty\":2}}', 960.00, '2025-12-06 17:28:47');

-- --------------------------------------------------------

--
-- Table structure for table `otc_medicine`
--

CREATE TABLE `otc_medicine` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_care`
--

CREATE TABLE `personal_care` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_care`
--

INSERT INTO `personal_care` (`id`, `name`, `image`, `old_price`, `new_price`) VALUES
(1, 'Divas Secret V Wash 100ml', 'uploads/divas-secret-intimate-brightening-solution-1.webp', 225, 180);

-- --------------------------------------------------------

--
-- Table structure for table `prescription_medicine`
--

CREATE TABLE `prescription_medicine` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category` varchar(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(512) DEFAULT '',
  `old_price` decimal(10,2) DEFAULT 0.00,
  `new_price` decimal(10,2) DEFAULT 0.00,
  `discount` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category`, `name`, `image`, `old_price`, `new_price`, `discount`, `created_at`) VALUES
(1, 'Exclusive Deals', 'Aloe Vera Gel', 'Aloe Vera Gel.webp', 30.00, 25.00, 17, '2025-12-06 16:30:01'),
(2, 'Women\'s Choice', 'Women Serum', 'https://via.placeholder.com/150', 40.00, 35.00, 12, '2025-12-06 16:30:01'),
(3, 'Cream & Moisturizer', 'Moisturizer 1', 'https://via.placeholder.com/150', 35.00, 28.00, 20, '2025-12-06 16:30:01'),
(4, 'Sexual Wellness', 'Condom Pack', 'https://via.placeholder.com/150', 60.00, 50.00, 17, '2025-12-06 16:30:01'),
(5, 'Personal Care', 'Body Wash', 'https://via.placeholder.com/150', 50.00, 42.00, 16, '2025-12-06 16:30:01'),
(6, 'Skin Care', 'Face Cream', 'https://via.placeholder.com/150', 70.00, 60.00, 14, '2025-12-06 16:30:01'),
(7, 'Hair Care', 'Hair Oil', 'https://via.placeholder.com/150', 55.00, 45.00, 18, '2025-12-06 16:30:01'),
(8, 'Dental Care', 'Toothpaste', 'https://via.placeholder.com/150', 40.00, 35.00, 12, '2025-12-06 16:30:01'),
(9, 'Hygiene & Freshness', 'Sanitary Pad', 'https://via.placeholder.com/150', 45.00, 38.00, 15, '2025-12-06 16:30:01'),
(10, 'Diabetic Care', 'Sugar Monitor', 'https://via.placeholder.com/150', 70.00, 60.00, 14, '2025-12-06 16:30:01'),
(11, 'Devices', 'Thermometer', 'https://via.placeholder.com/150', 120.00, 100.00, 17, '2025-12-06 16:30:01'),
(12, 'Supplements', 'Vitamin C', 'https://via.placeholder.com/150', 80.00, 70.00, 13, '2025-12-06 16:30:01'),
(13, 'Diapers', 'Baby Diaper', 'https://via.placeholder.com/150', 60.00, 50.00, 16, '2025-12-06 16:30:01'),
(14, 'Baby Care', 'Baby Oil', 'https://via.placeholder.com/150', 45.00, 38.00, 15, '2025-12-06 16:30:01'),
(15, 'Herbal Medicine', 'Neem Capsules', 'https://via.placeholder.com/150', 40.00, 35.00, 12, '2025-12-06 16:30:01'),
(16, 'Prescription Medicine', 'Antibiotic A', 'https://via.placeholder.com/150', 120.00, 100.00, 17, '2025-12-06 16:30:01'),
(17, 'OTC Medicine', 'Painkiller X', 'https://via.placeholder.com/150', 80.00, 70.00, 13, '2025-12-06 16:30:01');

-- --------------------------------------------------------

--
-- Table structure for table `sexual_wellness`
--

CREATE TABLE `sexual_wellness` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `skin_care`
--

CREATE TABLE `skin_care` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplements`
--

CREATE TABLE `supplements` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `table_name`
--

CREATE TABLE `table_name` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `template_products`
--

CREATE TABLE `template_products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `name` varchar(100) DEFAULT 'User',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `phone`, `name`, `created_at`) VALUES
(1, '01831535870', 'User', '2025-12-06 16:34:14');

-- --------------------------------------------------------

--
-- Table structure for table `womens_choice`
--

CREATE TABLE `womens_choice` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `old_price` float DEFAULT 0,
  `new_price` float DEFAULT 0,
  `discount` float GENERATED ALWAYS AS ((`old_price` - `new_price`) / `old_price` * 100) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `womens_choice`
--

INSERT INTO `womens_choice` (`id`, `name`, `image`, `old_price`, `new_price`) VALUES
(1, 'Freedom Heavy Flow Wings', 'uploads/IMG-20231029-WA0141.webp', 200, 180);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `baby_care`
--
ALTER TABLE `baby_care`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cream_moisturizer`
--
ALTER TABLE `cream_moisturizer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dental_care`
--
ALTER TABLE `dental_care`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `devices`
--
ALTER TABLE `devices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `diabetic_care`
--
ALTER TABLE `diabetic_care`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `diapers`
--
ALTER TABLE `diapers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exclusive_deals`
--
ALTER TABLE `exclusive_deals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hair_care`
--
ALTER TABLE `hair_care`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `herbal_medicine`
--
ALTER TABLE `herbal_medicine`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hygiene_freshness`
--
ALTER TABLE `hygiene_freshness`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `otc_medicine`
--
ALTER TABLE `otc_medicine`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_care`
--
ALTER TABLE `personal_care`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prescription_medicine`
--
ALTER TABLE `prescription_medicine`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sexual_wellness`
--
ALTER TABLE `sexual_wellness`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skin_care`
--
ALTER TABLE `skin_care`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplements`
--
ALTER TABLE `supplements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `table_name`
--
ALTER TABLE `table_name`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `template_products`
--
ALTER TABLE `template_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `womens_choice`
--
ALTER TABLE `womens_choice`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `baby_care`
--
ALTER TABLE `baby_care`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cream_moisturizer`
--
ALTER TABLE `cream_moisturizer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `dental_care`
--
ALTER TABLE `dental_care`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `devices`
--
ALTER TABLE `devices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `diabetic_care`
--
ALTER TABLE `diabetic_care`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `diapers`
--
ALTER TABLE `diapers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exclusive_deals`
--
ALTER TABLE `exclusive_deals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hair_care`
--
ALTER TABLE `hair_care`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `herbal_medicine`
--
ALTER TABLE `herbal_medicine`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hygiene_freshness`
--
ALTER TABLE `hygiene_freshness`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `otc_medicine`
--
ALTER TABLE `otc_medicine`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_care`
--
ALTER TABLE `personal_care`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `prescription_medicine`
--
ALTER TABLE `prescription_medicine`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `sexual_wellness`
--
ALTER TABLE `sexual_wellness`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `skin_care`
--
ALTER TABLE `skin_care`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplements`
--
ALTER TABLE `supplements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `table_name`
--
ALTER TABLE `table_name`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `template_products`
--
ALTER TABLE `template_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `womens_choice`
--
ALTER TABLE `womens_choice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `order_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
