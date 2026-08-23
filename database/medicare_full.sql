-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 05, 2026 at 04:50 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `medicare_full`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `icon` varchar(60) DEFAULT 'fa-pills',
  `description` text DEFAULT NULL,
  `medicine_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `icon`, `description`, `medicine_count`) VALUES
(1, 'Cardiology', 'fa-heartbeat', 'Heart and cardiovascular medicines', 142),
(2, 'Allergy', 'fa-allergies', 'Allergy treatment medicines', 87),
(3, 'Neurology', 'fa-brain', 'Neurological disorder medicines', 63),
(4, 'Antibiotics', 'fa-capsules', 'Various antibiotic medicines', 210),
(5, 'Vitamins', 'fa-apple-alt', 'Vitamins and supplements', 95),
(6, 'Respiratory', 'fa-lungs', 'Respiratory tract medicines', 74),
(7, 'Orthopedic', 'fa-bone', 'Bone and joint medicines', 58),
(8, 'Eye Care', 'fa-eye', 'Eye care medicines', 42),
(9, 'Paracetamol', 'fa-capsules', NULL, 0),
(10, 'Gastroenterologist', 'fa-capsules', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `delivery_men`
--

CREATE TABLE `delivery_men` (
  `delivery_man_id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `vehicle` varchar(60) DEFAULT NULL,
  `area` varchar(150) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `medicine_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `company_name` varchar(100) DEFAULT NULL,
  `generic_name` varchar(150) DEFAULT NULL,
  `company` varchar(100) DEFAULT NULL,
  `drug_class` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `indications` text DEFAULT NULL,
  `dosage` text DEFAULT NULL,
  `side_effects` text DEFAULT NULL,
  `contraindications` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `type` enum('OTC','Prescription') DEFAULT 'OTC',
  `dosage_form` varchar(60) DEFAULT NULL,
  `strength` varchar(60) DEFAULT NULL,
  `image` varchar(255) DEFAULT 'assets/images/default.png',
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`medicine_id`, `category_id`, `name`, `company_name`, `generic_name`, `company`, `drug_class`, `description`, `indications`, `dosage`, `side_effects`, `contraindications`, `price`, `stock`, `type`, `dosage_form`, `strength`, `image`, `is_featured`, `created_at`) VALUES
(46, 1, 'ecosprin', NULL, 'asprin', 'acmi', 'Antihistamine (2nd gen)', NULL, NULL, NULL, NULL, NULL, 33.00, 12, 'OTC', NULL, NULL, 'assets/images/med_46_1784512195.webp', 0, '2026-07-19 23:49:54'),
(47, NULL, 'Calboral-D', NULL, 'Calcium Carbonate [Elemental] + Vitamin D3', 'Square Pharmaceuticals PLC.', NULL, NULL, NULL, NULL, NULL, NULL, 444.00, 6, 'OTC', NULL, NULL, 'assets/images/med_47_1784512389.webp', 0, '2026-07-19 23:53:09'),
(48, 1, 'Abecab', NULL, 'Amlodipine + Olmesartan Medoxomil', 'ACI Limited', NULL, NULL, NULL, NULL, NULL, NULL, 55.00, 6, 'OTC', NULL, NULL, 'assets/images/med_48_1784512525.webp', 0, '2026-07-19 23:55:25'),
(49, 7, 'ostocal GX', NULL, 'Calcium Carbonate [Elemental] + Vitamin D3', 'Eskayef Bangladesh Ltd.', NULL, NULL, NULL, NULL, NULL, NULL, 160.00, 5, 'Prescription', NULL, NULL, 'assets/images/med_49_1784512607.webp', 0, '2026-07-19 23:56:47'),
(50, 10, 'Sergel', NULL, 'Esomeprazole Magnesium Trihydrate', 'Healthcare Pharmaceuticals Ltd.', NULL, NULL, NULL, NULL, NULL, NULL, 65.00, 46, 'OTC', NULL, NULL, 'assets/images/med_50_1784512658.webp', 0, '2026-07-19 23:57:38'),
(51, 10, 'loactil', NULL, 'Omeprazole', 'Eskayef Bangladesh Ltd.', NULL, NULL, NULL, NULL, NULL, NULL, 45.00, 6, 'OTC', NULL, NULL, 'assets/images/med_51_1784512755.webp', 0, '2026-07-19 23:59:15'),
(52, 9, 'Napa', NULL, 'paracetamol', 'Beximco Pharma', NULL, NULL, NULL, NULL, NULL, NULL, 12.00, 12, 'OTC', NULL, NULL, 'assets/images/med_52_1784512815.webp', 0, '2026-07-20 00:00:15'),
(53, 9, 'Napa Extra', NULL, 'paracetamol', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 30.00, 14, 'OTC', NULL, NULL, 'assets/images/med_53_1784512900.webp', 0, '2026-07-20 00:01:40'),
(54, 7, 'coralcal D', NULL, 'Calcium Carbonate [Elemental] + Vitamin D3', 'Renata Limited', NULL, NULL, NULL, NULL, NULL, NULL, 160.00, 7, 'OTC', NULL, NULL, 'assets/images/med_54_1784512972.webp', 0, '2026-07-20 00:02:52'),
(55, 1, 'lopirel plus', NULL, 'Clopidogrel + Aspirin', 'Incepta Pharmaceuticals Ltd.', NULL, NULL, NULL, NULL, NULL, NULL, 120.00, 16, 'Prescription', NULL, NULL, 'assets/images/med_55_1784513149.webp', 0, '2026-07-20 00:05:49'),
(56, 8, 'Optimox', NULL, 'Moxifloxacin Hydrochloride', 'Aristopharma Ltd.', NULL, NULL, NULL, NULL, NULL, NULL, 180.00, 6, 'Prescription', NULL, NULL, 'assets/images/med_56_1784513294.webp', 0, '2026-07-20 00:08:14'),
(57, 8, 'Moxibac', NULL, 'Moxifloxacin Hydrochloride', 'Popular Pharmaceuticals Ltd.', NULL, NULL, NULL, NULL, NULL, NULL, 160.00, 9, 'OTC', NULL, NULL, 'assets/images/med_57_1784513403.webp', 0, '2026-07-20 00:10:03'),
(58, 2, 'Alatrol', NULL, 'Cetirizine HCl', 'Square Pharmaceuticals PLC.', NULL, NULL, NULL, NULL, NULL, NULL, 30.00, 12, 'OTC', NULL, NULL, 'assets/images/med_58_1784513529.webp', 0, '2026-07-20 00:12:09'),
(59, 2, 'bilastin', NULL, 'Bilastine', 'Popular Pharmaceuticals Ltd.', NULL, NULL, NULL, NULL, NULL, NULL, 160.00, 17, 'Prescription', NULL, NULL, 'assets/images/med_59_1784513617.webp', 0, '2026-07-20 00:13:37'),
(60, 4, 'zimax', NULL, 'azithomycin', 'Square Pharmaceuticals PLC.', NULL, NULL, NULL, NULL, NULL, NULL, 190.00, 17, 'Prescription', NULL, NULL, 'assets/images/med_60_1784513778.webp', 0, '2026-07-20 00:16:18'),
(61, 4, 'orcef', NULL, 'cefixime', 'Radiant Pharmaceuticals Ltd.', NULL, NULL, NULL, NULL, NULL, NULL, 300.00, 6, 'Prescription', NULL, NULL, 'assets/images/med_61_1784513876.webp', 0, '2026-07-20 00:17:56'),
(62, 3, 'Trihexy', NULL, 'Trihexyphenidyl Hydrochloride', 'Incepta Pharmaceuticals Ltd.', NULL, NULL, NULL, NULL, NULL, NULL, 55.00, 5, 'Prescription', NULL, NULL, 'assets/images/med_62_1784513981.webp', 0, '2026-07-20 00:19:41'),
(63, 3, 'Valex', NULL, 'Sodium Valproate', 'Incepta Pharmaceuticals Ltd.', NULL, NULL, NULL, NULL, NULL, NULL, 50.00, 4, 'Prescription', NULL, NULL, 'assets/images/med_63_1784514067.webp', 0, '2026-07-20 00:21:07'),
(64, 6, 'Monas 10', NULL, 'Montelukast', 'ACME Laboratories Ltd.', NULL, NULL, NULL, NULL, NULL, NULL, 270.00, 18, 'Prescription', NULL, NULL, 'assets/images/med_64_1784514160.webp', 0, '2026-07-20 00:22:40'),
(65, 6, 'Montair', NULL, 'Montelukast', 'Incepta Pharmaceuticals Ltd.', NULL, NULL, NULL, NULL, NULL, NULL, 160.00, 10, 'OTC', NULL, NULL, 'assets/images/med_65_1784514280.webp', 0, '2026-07-20 00:24:40'),
(66, 5, 'Atoz Senior', NULL, 'Multivitamin + Multimineral A-Z silver preparation', 'Radiant Pharmaceuticals Ltd.', NULL, NULL, NULL, NULL, NULL, NULL, 120.00, 12, 'OTC', NULL, NULL, 'assets/images/med_66_1784514500.webp', 0, '2026-07-20 00:28:20'),
(67, 5, 'Filwel Gold', NULL, 'Multivitamin + Multimineral A-Z gold preparation', 'Square Pharmaceuticals PLC.', NULL, NULL, NULL, NULL, NULL, NULL, 330.00, 44, 'OTC', NULL, NULL, 'assets/images/med_67_1784514617.webp', 0, '2026-07-20 00:30:16');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(2, '2026_01_01_000001_create_categories_table', 1),
(3, '2026_01_01_000002_create_medicines_table', 1),
(4, '2026_01_01_000003_create_users_table', 1),
(5, '2026_01_01_000004_create_orders_tables', 1),
(6, '2026_01_01_000005_create_prescriptions_table', 1),
(7, '2026_01_02_000001_create_delivery_men_table', 1),
(8, '2026_01_02_000002_create_settings_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `order_id`, `message`, `is_read`, `created_at`) VALUES
(1, 3, 6, 'আপনার অর্ডার #6 এখন Delivered অবস্থায় আছে।', 0, '2026-04-30 04:31:14'),
(2, 3, 6, 'আপনার অর্ডার #6 এখন Delivered অবস্থায় আছে।', 0, '2026-04-30 04:31:38'),
(3, 1, 5, 'আপনার অর্ডার #5 এখন Pending অবস্থায় আছে।', 0, '2026-04-30 04:31:54'),
(4, 3, 6, 'আপনার অর্ডার #6 এখন Delivered অবস্থায় আছে।', 0, '2026-04-30 04:32:35'),
(5, 3, 6, 'আপনার অর্ডার #6 এখন Delivered অবস্থায় আছে।', 0, '2026-04-30 04:33:07'),
(6, 3, 6, 'আপনার অর্ডার #6 এখন Delivered অবস্থায় আছে।', 0, '2026-04-30 04:34:07'),
(7, 3, 6, 'আপনার অর্ডার #6 এখন Delivered অবস্থায় আছে।', 0, '2026-04-30 04:35:13'),
(8, 3, 6, 'আপনার অর্ডার #6 এখন Delivered অবস্থায় আছে।', 0, '2026-04-30 04:43:23'),
(9, 3, 6, 'আপনার অর্ডার #6 এখন Delivered অবস্থায় আছে।', 0, '2026-04-30 04:44:39'),
(10, 3, 6, 'আপনার অর্ডার #6 এখন Delivered অবস্থায় আছে।', 0, '2026-04-30 05:00:39'),
(11, 3, 6, 'আপনার অর্ডার #6 এখন Delivered অবস্থায় আছে।', 0, '2026-04-30 05:06:00'),
(12, 3, 6, 'আপনার অর্ডার #6 এখন Delivered অবস্থায় আছে।', 0, '2026-04-30 05:06:15'),
(13, 4, 10, 'আপনার অর্ডার #10 এখন Pending অবস্থায় আছে।', 0, '2026-04-30 07:18:55');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `delivery_address` text NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `payment_method` varchar(20) DEFAULT 'cod',
  `payment_note` varchar(255) DEFAULT '',
  `notes` text DEFAULT NULL,
  `payment` varchar(20) DEFAULT 'cod',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `delivery_man_id` int(11) DEFAULT NULL,
  `is_seen` tinyint(1) DEFAULT 0,
  `name` varchar(100) NOT NULL DEFAULT '',
  `address` text DEFAULT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `delivery_status` enum('not_assigned','assigned','picked_up','on_the_way','delivered','failed') NOT NULL DEFAULT 'not_assigned',
  `delivered_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `total_amount`, `status`, `delivery_address`, `phone`, `payment_method`, `payment_note`, `notes`, `payment`, `created_at`, `delivery_man_id`, `is_seen`, `name`, `address`, `total`, `delivery_status`, `delivered_at`) VALUES
(1, 1, 201.00, 'pending', 'narayangong', '01826236725376', 'cod', 'Cash on Delivery', NULL, 'cod', '2026-04-27 03:27:17', NULL, 0, '', NULL, 0.00, 'not_assigned', NULL),
(2, 1, 365.00, 'pending', 'akdjal', '565675757', 'cod', 'Cash on Delivery', NULL, 'cod', '2026-04-29 04:34:21', NULL, 0, '', NULL, 0.00, 'not_assigned', NULL),
(3, 1, 300.00, 'pending', 'dhaka', '33509509', 'cod', 'Cash on Delivery', NULL, 'cod', '2026-04-29 04:44:48', NULL, 0, '', NULL, 0.00, 'not_assigned', NULL),
(4, 1, 300.00, 'pending', 'fgfg', '33509509', 'cod', 'Cash on Delivery', NULL, 'cod', '2026-04-29 04:47:27', NULL, 0, '', NULL, 0.00, 'not_assigned', NULL),
(5, 1, 75.00, 'pending', 'dfdf', '33509509', 'cod', 'Cash on Delivery', NULL, 'cod', '2026-04-29 05:01:00', NULL, 0, '', NULL, 0.00, 'not_assigned', NULL),
(6, 3, 40.00, 'delivered', 'noakhali', '01331227670', 'cod', 'Cash on Delivery', NULL, 'cod', '2026-04-29 05:05:30', NULL, 0, '', NULL, 0.00, 'not_assigned', NULL),
(7, 1, 300.00, 'pending', 'sahadat', '1223343434', 'bkash', 'bKash: 01825505973 | TXN: 12233', NULL, 'cod', '2026-04-30 06:04:30', NULL, 0, '', NULL, 0.00, 'not_assigned', NULL),
(8, 1, 360.00, 'pending', 'gfdgfdg', '1223343434', 'cod', 'Cash on Delivery', NULL, 'cod', '2026-04-30 06:14:34', NULL, 0, '', NULL, 0.00, 'not_assigned', NULL),
(9, 4, 81.00, 'pending', 'dfgfgf', 'ytytyttyt', 'cod', 'Cash on Delivery', NULL, 'cod', '2026-04-30 06:18:37', NULL, 0, '', NULL, 0.00, 'not_assigned', NULL),
(10, 4, 60.00, 'pending', 'cvbbvb', '24343454354', 'cod', 'Cash on Delivery', NULL, 'cod', '2026-04-30 06:47:16', NULL, 0, '', NULL, 0.00, 'not_assigned', NULL),
(16, 1, 0.00, 'pending', '', '01827653739', 'cod', '', 'dfdfd', 'cod', '2026-06-20 15:04:06', NULL, 0, 'kamal', 'narayangonj', 55.00, 'not_assigned', NULL),
(17, 1, 0.00, 'pending', '', '01827505973', 'cod', '', 'hhjh', 'cod', '2026-06-30 15:42:58', NULL, 0, 'kamal', 'jhhj', 300.00, 'not_assigned', NULL),
(18, 1, 170.00, 'pending', 'Siddhirgonj, Narayanganj', '01827505973', 'cod', '', 'huhjhjh', 'cod', '2026-07-29 03:50:43', NULL, 0, 'jjjjhj', 'Siddhirgonj, Narayanganj', 170.00, 'not_assigned', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `medicine_id` int(10) UNSIGNED DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `name` varchar(150) NOT NULL DEFAULT '',
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `qty` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `order_id`, `medicine_id`, `quantity`, `unit_price`, `name`, `price`, `qty`) VALUES
(1, 1, 18, 1, 120.00, '', 0.00, 1),
(2, 1, 23, 1, 81.00, '', 0.00, 1),
(3, 2, 32, 1, 65.00, '', 0.00, 1),
(4, 2, 41, 1, 300.00, '', 0.00, 1),
(5, 3, 41, 1, 300.00, '', 0.00, 1),
(6, 4, 41, 1, 300.00, '', 0.00, 1),
(7, 5, 36, 1, 75.00, '', 0.00, 1),
(8, 6, 29, 1, 40.00, '', 0.00, 1),
(9, 7, 39, 1, 300.00, '', 0.00, 1),
(10, 8, 18, 3, 120.00, '', 0.00, 1),
(11, 9, 23, 1, 81.00, '', 0.00, 1),
(12, 10, 30, 1, 60.00, '', 0.00, 1),
(20, 16, 28, 0, 0.00, 'Seclo', 55.00, 1),
(21, 17, 39, 0, 0.00, 'Aquafresh', 300.00, 1),
(22, 18, 66, 1, 120.00, 'Atoz Senior', 120.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `patient_name` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `location` text DEFAULT NULL,
  `lat` decimal(10,8) DEFAULT NULL,
  `lng` decimal(11,8) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `status` enum('pending','reviewed','approved','rejected') DEFAULT 'pending',
  `admin_note` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `user_id`, `patient_name`, `phone`, `location`, `lat`, `lng`, `duration`, `notes`, `image_url`, `status`, `admin_note`, `created_at`, `updated_at`) VALUES
(1, 6, 'rony', '01827606988', 'dhaka', NULL, NULL, '7 দিন', 'gfgfgf', 'http://localhost/medicare-backend/uploads/prescriptions/rx_1781534383_8820.png', 'reviewed', '', '2026-06-15 20:39:43', '2026-06-15 20:41:17'),
(2, 6, 'rony', '01331227670', 'dhaka', NULL, NULL, '10 দিন', 'fjkdfjdkfjdk', 'http://localhost/medicare-backend/uploads/prescriptions/rx_1781590069_4694.png', 'pending', NULL, '2026-06-16 12:07:49', '2026-06-16 12:07:49'),
(3, 6, 'rony', '01827505973', 'fhkjghkjf', NULL, NULL, '10 দিন', 'fgfgfg', 'http://localhost/medicare-backend/uploads/prescriptions/rx_1781926395_5994.png', 'pending', NULL, '2026-06-20 09:33:15', '2026-06-20 09:33:15'),
(4, 7, 'kamal', '01876505973', 'dhaka', NULL, NULL, '15 দিন', 'dfdfdfdf', 'http://localhost/medicare-backend/uploads/prescriptions/rx_1781967620_4368.png', 'pending', NULL, '2026-06-20 21:00:20', '2026-06-20 21:00:20'),
(5, 7, 'kamal', '01827505973', 'hghgh', NULL, NULL, '15 দিন', 'ryhyg', 'http://localhost/medicare-backend/uploads/prescriptions/rx_1782111185_8573.png', 'pending', NULL, '2026-06-22 12:53:05', '2026-06-22 12:53:05');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`key`, `value`, `updated_at`) VALUES
('bkash_enabled', '1', '2026-07-26 14:50:12'),
('bkash_number', '01827505973', '2026-07-26 14:50:12'),
('cod_enabled', '1', '2026-07-26 14:50:12'),
('delivery_areas', 'Dhaka\nNarayanganj\nGazipur', '2026-07-26 14:50:12'),
('delivery_charge', '60', '2026-07-26 14:50:12'),
('free_delivery_threshold', '500', '2026-07-26 14:50:12'),
('nagad_enabled', '1', '2026-07-26 14:50:12'),
('nagad_number', '01827505973', '2026-07-26 14:50:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `phone`, `address`, `role`, `created_at`) VALUES
(1, 'Admin', 'wizsahadat@gmail.com', '$2y$12$x7A8Z8hFGnhjiqCBW/25iux6959HNA2O9HyRw0Ot4r7xG1Sdgij.O', '01827505973', NULL, 'admin', '2026-03-10 17:07:51'),
(3, 'rizon', 'rizon666@gmail.com', '$2y$10$QWPQDYZmf1IBIwR9RmIaweioq1yOgSZ8xIgpio0LotvrmpR5vW2by', '01331227670', NULL, 'user', '2026-04-29 05:04:24'),
(4, 'ovi', 'ovihossain@gmail.com', '$2y$10$9.BGAbkAxferfYu9h9S2j.Od46.FJI/b359KJvDRks8YxyRiiPVjq', '01331227670', NULL, 'user', '2026-04-30 03:18:00'),
(10, 'korim', 'korimhossain@gmail.com', '$2y$12$ObEM550BwtPVorzwVep4leElhpWgxX7AXhc1ORYTA.KaDN2nmmWn6', '01827505973', NULL, 'user', '2026-07-29 03:18:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `delivery_men`
--
ALTER TABLE `delivery_men`
  ADD PRIMARY KEY (`delivery_man_id`);

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`medicine_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `idx_name` (`name`),
  ADD KEY `idx_generic` (`generic_name`),
  ADD KEY `idx_type` (`type`),
  ADD KEY `idx_featured` (`is_featured`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `medicine_id` (`medicine_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `delivery_men`
--
ALTER TABLE `delivery_men`
  MODIFY `delivery_man_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `medicine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `medicines`
--
ALTER TABLE `medicines`
  ADD CONSTRAINT `medicines_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
