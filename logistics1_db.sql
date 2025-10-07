-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Generation Time: Oct 07, 2025 at 06:06 AM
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
-- Database: `logistics1_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `alms_assets`
--

CREATE TABLE `alms_assets` (
  `id` int(11) NOT NULL,
  `asset_tag` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `serial_number` varchar(100) DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `purchase_cost` decimal(10,2) DEFAULT NULL,
  `status` enum('Active','In Maintenance','Retired') NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `alms_maintenance`
--

CREATE TABLE `alms_maintenance` (
  `id` int(11) NOT NULL,
  `asset_id` int(11) NOT NULL,
  `task_description` text NOT NULL,
  `due_date` date DEFAULT NULL,
  `completion_date` date DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT 0.00,
  `details` text DEFAULT NULL,
  `status` enum('Scheduled','In Progress','Complete','Cancelled') NOT NULL DEFAULT 'Scheduled'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dtrs_documents`
--

CREATE TABLE `dtrs_documents` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dtrs_records`
--

CREATE TABLE `dtrs_records` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` varchar(50) DEFAULT NULL COMMENT 'Invoice, BOL, Contract, etc.',
  `filename` varchar(255) DEFAULT NULL COMMENT 'Original uploaded file name',
  `storage_path` varchar(255) NOT NULL COMMENT 'Full path on the server filesystem',
  `keywords` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plt_active_projects`
--

CREATE TABLE `plt_active_projects` (
  `id` int(11) NOT NULL,
  `project_name` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plt_shipments`
--

CREATE TABLE `plt_shipments` (
  `id` int(11) NOT NULL,
  `project_name` varchar(150) NOT NULL,
  `origin` varchar(100) DEFAULT NULL,
  `destination` varchar(100) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Scheduled',
  `start_date` date DEFAULT NULL,
  `estimated_delivery` date DEFAULT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plt_tracking_updates`
--

CREATE TABLE `plt_tracking_updates` (
  `id` int(11) NOT NULL,
  `shipment_id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `update_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `psm_purchase_orders`
--

CREATE TABLE `psm_purchase_orders` (
  `id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `date_created` date NOT NULL,
  `date_required` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('Pending','Approved','Ordered','Received','Rejected') NOT NULL DEFAULT 'Pending',
  `created_by_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `psm_requisitions`
--

CREATE TABLE `psm_requisitions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `item_description` text NOT NULL,
  `quantity` int(11) NOT NULL,
  `status` enum('pending','approved','rejected','ordered') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `psm_suppliers`
--

CREATE TABLE `psm_suppliers` (
  `id` int(11) NOT NULL,
  `supplier_name` varchar(100) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sws_inventory`
--

CREATE TABLE `sws_inventory` (
  `id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `unit` varchar(20) DEFAULT NULL,
  `location` varchar(50) DEFAULT NULL COMMENT 'Warehouse aisle/bin/shelf',
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sws_transactions`
--

CREATE TABLE `sws_transactions` (
  `id` int(11) NOT NULL,
  `item_id` int(11) DEFAULT NULL,
  `transaction_type` enum('IN','OUT','ADJ') NOT NULL,
  `quantity_changed` int(11) NOT NULL,
  `transaction_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('Admin','Manager','SWS_User','PLT_User','DTRS_User','ALMS_User') NOT NULL DEFAULT 'SWS_User',
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `role`, `email`, `created_at`) VALUES
(1, 'logistics_admin', '$2y$10$wN9iL6jB0q2vQj5mE8/N6O1gTzU4WjR3xS.D4c7b8/Y0/Y0mD2vY.', 'Admin', NULL, '2025-10-07 02:56:46'),
(2, 'plt_manager', '$2y$10$wN9iL6jB0q2vQj5mE8/N6O1gTzU4WjR3xS.D4c7b8/Y0/Y0mD2vY.', 'Manager', NULL, '2025-10-07 02:56:46'),
(3, 'admin', '$2y$10$....................................', '', NULL, '2025-10-07 03:48:56'),
(4, 'user1', '$2y$10$....................................', '', NULL, '2025-10-07 03:48:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alms_assets`
--
ALTER TABLE `alms_assets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `asset_tag` (`asset_tag`),
  ADD UNIQUE KEY `serial_number` (`serial_number`);

--
-- Indexes for table `alms_maintenance`
--
ALTER TABLE `alms_maintenance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asset_id` (`asset_id`);

--
-- Indexes for table `dtrs_documents`
--
ALTER TABLE `dtrs_documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dtrs_records`
--
ALTER TABLE `dtrs_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `plt_active_projects`
--
ALTER TABLE `plt_active_projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plt_shipments`
--
ALTER TABLE `plt_shipments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plt_tracking_updates`
--
ALTER TABLE `plt_tracking_updates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shipment_id` (`shipment_id`);

--
-- Indexes for table `psm_purchase_orders`
--
ALTER TABLE `psm_purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_id` (`supplier_id`),
  ADD KEY `created_by_user_id` (`created_by_user_id`);

--
-- Indexes for table `psm_requisitions`
--
ALTER TABLE `psm_requisitions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `psm_suppliers`
--
ALTER TABLE `psm_suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `supplier_name` (`supplier_name`);

--
-- Indexes for table `sws_inventory`
--
ALTER TABLE `sws_inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sws_transactions`
--
ALTER TABLE `sws_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alms_assets`
--
ALTER TABLE `alms_assets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `alms_maintenance`
--
ALTER TABLE `alms_maintenance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dtrs_documents`
--
ALTER TABLE `dtrs_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dtrs_records`
--
ALTER TABLE `dtrs_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plt_active_projects`
--
ALTER TABLE `plt_active_projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plt_shipments`
--
ALTER TABLE `plt_shipments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plt_tracking_updates`
--
ALTER TABLE `plt_tracking_updates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `psm_purchase_orders`
--
ALTER TABLE `psm_purchase_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `psm_requisitions`
--
ALTER TABLE `psm_requisitions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `psm_suppliers`
--
ALTER TABLE `psm_suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sws_inventory`
--
ALTER TABLE `sws_inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sws_transactions`
--
ALTER TABLE `sws_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alms_maintenance`
--
ALTER TABLE `alms_maintenance`
  ADD CONSTRAINT `alms_maintenance_ibfk_1` FOREIGN KEY (`asset_id`) REFERENCES `alms_assets` (`id`);

--
-- Constraints for table `dtrs_records`
--
ALTER TABLE `dtrs_records`
  ADD CONSTRAINT `dtrs_records_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `plt_tracking_updates`
--
ALTER TABLE `plt_tracking_updates`
  ADD CONSTRAINT `plt_tracking_updates_ibfk_1` FOREIGN KEY (`shipment_id`) REFERENCES `plt_shipments` (`id`);

--
-- Constraints for table `psm_purchase_orders`
--
ALTER TABLE `psm_purchase_orders`
  ADD CONSTRAINT `psm_purchase_orders_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `psm_suppliers` (`id`),
  ADD CONSTRAINT `psm_purchase_orders_ibfk_2` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `sws_transactions`
--
ALTER TABLE `sws_transactions`
  ADD CONSTRAINT `sws_transactions_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `sws_inventory` (`id`),
  ADD CONSTRAINT `sws_transactions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
