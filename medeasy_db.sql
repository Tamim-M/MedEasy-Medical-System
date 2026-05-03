SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `id` int(11) NOT NULL,
  `medicine_name` varchar(255) NOT NULL,
  `dosage` varchar(50) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`id`, `medicine_name`, `dosage`, `category`, `expiry_date`, `quantity`, `status`) VALUES
(2, 'Panadol', NULL, 'Antibiotics', '2025-12-22', 3, 'verified'),
(5, 'Vitamin C', NULL, 'Vitamins', '2025-12-22', 1, 'verified'),
(6, 'Ibuprofen', NULL, 'Painkillers', '2025-12-22', 1, 'verified'),
(7, 'Azithromycin', NULL, 'Antibiotics', '2025-12-22', 1, 'verified'),
(9, 'Panadol', NULL, 'Antibiotics', '2025-12-01', 1, 'verified'),
(10, 'Paracetamol', NULL, 'Antibiotics', '2025-12-16', 2, 'verified'),
(11, 'Centrum', 'Adult Formula', 'Vitamins', '2027-02-02', 3, 'verified'),
(12, 'Metformin', '500mg', 'Painkillers', '2027-07-06', 3, 'available'),
(13, 'Multivitamin', 'Daily Formula', 'Vitamins', '2026-07-08', 5, 'verified'),
(14, 'B-Complex', 'High Potency', 'Vitamins', '2026-10-28', 10, 'available'),
(15, 'Azithromycin', '250mg', 'Antibiotics', '2027-03-09', 7, 'verified'),
(16, 'Clarithromycin', '500mg', 'Antibiotics', '2026-12-25', 15, 'available'),
(17, 'Naproxen', '500mg', 'Painkillers', '2024-06-20', 12, 'available'),
(18, 'Augmentin', '625mg', 'Antibiotics', '2026-11-18', 6, 'verified');

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `recipient_name` varchar(255) NOT NULL,
  `medicine_name` varchar(255) NOT NULL,
  `quantity_taken` int(11) NOT NULL,
  `request_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'Pending',
  `reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `recipient_name`, `medicine_name`, `quantity_taken`, `request_date`, `status`, `reason`) VALUES
(4, 'Abdullah', 'Amoxicillin', 1, '2025-12-23 13:30:52', 'Completed', 'Can\'t afford the medicine'),
(5, 'Qasim Ali', 'Azithromycin', 5, '2025-12-23 16:14:28', 'Approved', 'Local clinic is experiencing a stock-out of Z-Paks for treating community-acquired pneumonia.'),
(6, 'Humayun', 'Centrum', 1, '2025-12-23 16:40:10', 'Pending', 'Requesting for an elderly patient at the local community shelter who is suffering from micronutrient deficiency and cannot afford daily supplements');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('donor','recipient','admin') NOT NULL DEFAULT 'donor'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
(1, 'admin', 'admin@medeasy.com', 'admin123', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;