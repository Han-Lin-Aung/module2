-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 05, 2026 at 04:47 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `beauty_salon`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `treatments` text NOT NULL,
  `total_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `appointment_date` date NOT NULL,
  `appointment_time` varchar(30) NOT NULL,
  `special_request` text DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `customer_name`, `email`, `phone`, `treatments`, `total_price`, `appointment_date`, `appointment_time`, `special_request`, `status`, `created_at`, `updated_at`) VALUES
(10, 'Han Gyi', 'hangyi@gmail.com', '09782278725', 'Unwind & Restore Ritual', 10000.00, '2026-12-06', '10:30 AM', 'Nothing', 'complete', '2026-12-05 14:53:36', '2026-12-05 15:05:16');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read','replied') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `customer_name`, `email`, `subject`, `message`, `status`, `created_at`) VALUES
(10, 'Kenn', 'kenn@gmail.com', 'Feedback', 'Min May Sap Pat', 'unread', '2026-12-05 04:16:25'),
(11, 'Benjiro', 'benjiro@gmail.com', 'Service Information', 'Which services is good?', 'unread', '2026-12-05 04:25:21');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `firstname` varchar(256) NOT NULL,
  `lastname` varchar(256) NOT NULL,
  `email` varchar(256) NOT NULL,
  `password` varchar(100) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `firstname`, `lastname`, `email`, `password`, `created_date`) VALUES
(1, 'Han', 'Gyi', 'hangyi@gmail.com', '$2y$10$lGJtu4/EcVmcMe1kqAfayOVK254QqkMjt2V8yXruT7v4ogUlJ34im', '2026-10-29 16:53:39'),
(2, 'Zaw', 'Gyi', 'zawgyi@gmail.com', '$2y$10$hJTbb9/GVBkjaIuonFUoeeO7Fmiap//VqjALhMLvh1bz0wm3RCf9G', '2026-10-29 16:59:58'),
(3, 'kg', 'lay', 'kglay@gmail.com', '$2y$10$EKNjjwCDWQQ/VYJppM/mOee5GQH31hpV6zcZVQT5VBDH3IWAr/0Ou', '2026-10-29 17:00:33'),
(4, 'Han Lin', 'Aung', 'hanlinaung@gmail.com', '$2y$10$g26PP9VNc3TVeT6lwnJele1Klh3IzncaNmxN6qxe116cfFLOmbEVe', '2026-12-04 03:09:43'),
(5, 'Han Lin', 'Aung', 'hla@gmail.com', '$2y$10$oGRqfl6Zmso0xv2UHlsYWeQPSwjztovJ2mUUryElj4WCFDT5DNqOe', '2026-12-04 03:10:33'),
(6, 'Han', 'Han', 'hanhan@gmail.com', '$2y$10$yRydHYWzhf5lHev3e4Cay.XNkCEW/fdXKGlVph.1o2L9PSTqMRWhu', '2026-12-04 03:55:53');

-- --------------------------------------------------------

--
-- Table structure for table `customers_reviews`
--

CREATE TABLE `customers_reviews` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `rating` int(11) NOT NULL,
  `review` text NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers_reviews`
--

INSERT INTO `customers_reviews` (`id`, `customer_name`, `rating`, `review`, `created_date`) VALUES
(5, 'Aung Lay', 3, 'Came in for a facial and left feeling completely refreshed. The room was calm, clean, and the therapist explained every step gently.', '2026-12-05 14:36:50'),
(6, 'Kaung Myat', 4, 'Love the soft, relaxing vibe at LUMÈ. My skin felt noticeably smoother and hydrated right after the treatment.', '2026-12-05 14:38:40'),
(7, 'Zin Ko Htoo', 4, 'Very friendly staff and clean space. Booking was smooth and the treatment was relaxing, though I waited a few minutes past my slot.', '2026-12-05 14:39:39'),
(8, 'KT', 4, 'Such a peaceful break from a busy week. Everything felt unhurried and well taken care of from start to finish.', '2026-12-05 14:40:15'),
(9, 'Ko Nay', 4, 'Great attention to detail and gentle hands. Easily one of the nicest places to unwind in town.', '2026-12-05 14:40:43');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `image` varchar(256) NOT NULL,
  `service_name` varchar(256) NOT NULL,
  `category` varchar(256) NOT NULL,
  `price` int(11) NOT NULL,
  `description` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `image`, `service_name`, `category`, `price`, `description`) VALUES
(24, '1796456608_face_tratement.jpg', 'Velvet Glow Facial', 'SKIN & FACIAL', 5000, 'Melt away tension with a gentle facial ritual that deeply cleanses, replenishes moisture, and brings out a soft, luminous complexion.'),
(25, '1796457413_back.jpg', 'Unwind & Restore Ritual', 'SPA & RECOVERY', 10000, 'Ease shoulder and back stress with calming hands-on care designed to release tightness, refresh your skin, and leave you feeling deeply restored.'),
(26, '1796457558_marset.jpg', 'Blossom Body Escape', 'BOTANICAL SPA', 20000, 'Indulge in a serene body treatment crafted to soothe tired muscles, soften the skin, and wrap every moment in quiet, pampering luxury.'),
(27, '1796466195_eyelash.jpg', 'Lash Lift & Brow Sculpt', 'LASH & BROW', 30000, 'Enhance your natural eyes with a long-lasting keratin lash curl and precision brow shaping for effortless daily beauty.'),
(28, '1796466289_facial.jpg', 'HydraFacial Dewy Glow', 'SKIN & FACIAL', 15000, 'Multi-step vortex cleansing, gentle exfoliation, and hydrating serum infusion for instant radiance with zero downtime.'),
(29, '1796466358_hair.jpg', 'Silk Keratin Hair Therapy', 'HAIR & SCALP', 55000, 'Nourishing keratin infusion that tames frizz, repairs dryness, and gives your hair a smooth, glossy finish.'),
(30, '1796466429_nail.jpg', 'Luxury Gel Mani & Pedi', 'NAIL STUDIO', 35000, 'Complete nail shaping, cuticle care, soothing hand-and-foot scrub, and high-shine long-wear gel polish.'),
(31, '1796471325_head.jpg', 'Japanese Head Spa', 'HAIR & SCALP', 20000, 'A deeply calming scalp detox, steam ritual, and acupressure massage that relieves tension and leaves hair silky and refreshed.'),
(32, '1796471378_hotstone.jpg', 'Hot Stone Aroma Massage', 'BODY SPA', 40000, 'Warm basalt stones and calming botanical oils melt away deep muscle tightness and restore full-body balance.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers_reviews`
--
ALTER TABLE `customers_reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `customers_reviews`
--
ALTER TABLE `customers_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
