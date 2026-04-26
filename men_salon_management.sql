-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 04, 2025 at 03:02 PM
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
-- Database: `men_salon_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `a_id` int(11) NOT NULL,
  `Customer_id` int(11) DEFAULT NULL,
  `Service_id` int(11) DEFAULT NULL,
  `a_Date` date DEFAULT NULL,
  `a_Time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`a_id`, `Customer_id`, `Service_id`, `a_Date`, `a_Time`) VALUES
(38, 2, 3, '2025-02-10', '09:00:00'),
(39, 1, 3, '2022-01-01', '12:00:00'),
(41, 1, 3, '3213-12-21', '02:13:00');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `p_id` int(11) NOT NULL,
  `p_Name` varchar(100) DEFAULT NULL,
  `p_Price` int(11) DEFAULT NULL,
  `p_Quantity` int(11) DEFAULT NULL,
  `p_image` varchar(255) DEFAULT NULL,
  `p_Category` int(11) DEFAULT NULL,
  `p_Supplier` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`p_id`, `p_Name`, `p_Price`, `p_Quantity`, `p_image`, `p_Category`, `p_Supplier`) VALUES
(1, 'Cream', 25000, 12, NULL, 2, 2),
(24, 'Fashail2', 12000, 1, '', 2, 1),
(26, 'Cream', 32000, 1, NULL, 2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `p_category`
--

CREATE TABLE `p_category` (
  `c_id` int(11) NOT NULL,
  `c_Name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `p_category`
--

INSERT INTO `p_category` (`c_id`, `c_Name`) VALUES
(1, 'Fashial'),
(2, 'Hair Cutting'),
(4, 'Fashial Kar wa loo!'),
(5, 'Fashial Kar wa loo!'),
(6, 'Fashial Kar wa loo!'),
(7, 'Fashial Kar wa loo!'),
(14, 'Fashial Kar wa loo!');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `s_id` int(11) NOT NULL,
  `s_Name` varchar(100) DEFAULT NULL,
  `s_Price` int(11) DEFAULT NULL,
  `s_Timing` varchar(100) DEFAULT NULL,
  `s_image` varchar(255) DEFAULT NULL,
  `s_Category` int(11) DEFAULT NULL,
  `Quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`s_id`, `s_Name`, `s_Price`, `s_Timing`, `s_image`, `s_Category`, `Quantity`) VALUES
(3, 'Muhammad', 20243, '14:13', NULL, 1, 1),
(7, 'Muhammad', 20243, '14:13', NULL, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `service_category`
--

CREATE TABLE `service_category` (
  `sc_id` int(11) NOT NULL,
  `sc_Name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_category`
--

INSERT INTO `service_category` (`sc_id`, `sc_Name`) VALUES
(1, 'Raza'),
(2, 'Ahmed'),
(3, 'Fashal Lag wa lo'),
(5, 'Baloch');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `st_id` int(11) NOT NULL,
  `st_Name` varchar(100) DEFAULT NULL,
  `st_Email` varchar(100) DEFAULT NULL,
  `st_Password` varchar(100) DEFAULT NULL,
  `st_Contact` varchar(100) DEFAULT NULL,
  `st_Address` varchar(100) DEFAULT NULL,
  `st_Timing` varchar(100) DEFAULT NULL,
  `st_Category` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`st_id`, `st_Name`, `st_Email`, `st_Password`, `st_Contact`, `st_Address`, `st_Timing`, `st_Category`) VALUES
(3, 'uShoaib', 'soiab213@yahoo.com', 'shoaid', '3342', 'Bhaira Town', '1', 2),
(4, 'Arshad', 'arshad@yahoo.com', 'arshad1122', '32332', '11-Nort Karachi', '14:45', 3),
(6, 'Yousf', 'yousf@yahoo.com', 'yousuff123', '3333231231222222222222222222', '11-D Nort Karachi..', '14:23', 3);

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `sup_id` int(11) NOT NULL,
  `sup_Name` varchar(100) DEFAULT NULL,
  `sup_Email` varchar(100) DEFAULT NULL,
  `sup_Contact` varchar(100) DEFAULT NULL,
  `sup_Address` varchar(100) DEFAULT NULL,
  `sup_Company_Name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`sup_id`, `sup_Name`, `sup_Email`, `sup_Contact`, `sup_Address`, `sup_Company_Name`) VALUES
(1, 'Muhammad', 'ahmed@email.com', '1', '123123', '1 Update ho gaya'),
(2, 'Ali Imran', 'imran@email.com', '3434344', 'Ma nahi batu ga', 'Fashial'),
(7, 'Ali', 'aliKhan2423@email.com', '213123-Karachi', '2', 'BEst company'),
(9, 'Asad', 'aliKhan2423@email.com', 'dchgd', '4332', 'rdts');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `u_id` int(11) NOT NULL,
  `u_Name` varchar(100) DEFAULT NULL,
  `u_Email` varchar(100) DEFAULT NULL,
  `u_Password` varchar(100) DEFAULT NULL,
  `u_Address` varchar(100) DEFAULT NULL,
  `u_Role` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`u_id`, `u_Name`, `u_Email`, `u_Password`, `u_Address`, `u_Role`) VALUES
(1, 'uShoaib', 'soiab213@yahoo.com', NULL, 'Bhaira Town', 'Admin'),
(2, 'Ahmed', 'ahmed@gmail.com', 'ahmed12', '11-C Bharia Town', 'Admin'),
(9, 'Ahmed12', 'ahmed12@gmail.com', 'ahmed12', '11-C Bharia', 'Admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`a_id`),
  ADD KEY `Customer_id` (`Customer_id`),
  ADD KEY `Service_id` (`Service_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`p_id`),
  ADD KEY `p_Category` (`p_Category`),
  ADD KEY `p_Supplier` (`p_Supplier`);

--
-- Indexes for table `p_category`
--
ALTER TABLE `p_category`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`s_id`),
  ADD KEY `s_Category` (`s_Category`);

--
-- Indexes for table `service_category`
--
ALTER TABLE `service_category`
  ADD PRIMARY KEY (`sc_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`st_id`),
  ADD KEY `st_Category` (`st_Category`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`sup_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`u_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `a_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `p_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `p_category`
--
ALTER TABLE `p_category`
  MODIFY `c_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `s_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `service_category`
--
ALTER TABLE `service_category`
  MODIFY `sc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `st_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `sup_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `u_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`Customer_id`) REFERENCES `users` (`u_id`),
  ADD CONSTRAINT `appointment_ibfk_2` FOREIGN KEY (`Service_id`) REFERENCES `services` (`s_id`);

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`p_Category`) REFERENCES `p_category` (`c_id`),
  ADD CONSTRAINT `product_ibfk_2` FOREIGN KEY (`p_Supplier`) REFERENCES `supplier` (`sup_id`);

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`s_Category`) REFERENCES `service_category` (`sc_id`);

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_ibfk_1` FOREIGN KEY (`st_Category`) REFERENCES `service_category` (`sc_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
