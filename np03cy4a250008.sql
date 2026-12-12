-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 12, 2026 at 09:44 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cy4a250008`
--

-- --------------------------------------------------------

--
-- Table structure for table `Categories`
--

CREATE TABLE `Categories` (
  `CatergoryID` int(11) NOT NULL,
  `CategoryName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Categories`
--

INSERT INTO `Categories` (`CatergoryID`, `CategoryName`) VALUES
(1, 'Documentation'),
(2, 'Guide'),
(3, 'Practice');

-- --------------------------------------------------------

--
-- Stand-in structure for view `CourseDetails`
-- (See below for the actual view)
--
CREATE TABLE `CourseDetails` (
`CourseTitle` varchar(150)
,`CategoryName` varchar(100)
,`LevelName` varchar(100)
,`DurationWeeks` int(11)
);

-- --------------------------------------------------------

--
-- Table structure for table `Courses`
--

CREATE TABLE `Courses` (
  `CourseID` int(11) NOT NULL,
  `CourseTitle` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `AltText` varchar(150) DEFAULT NULL,
  `DurationWeeks` int(11) NOT NULL,
  `CategoryID` int(11) DEFAULT NULL,
  `LevelID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Courses`
--

INSERT INTO `Courses` (`CourseID`, `CourseTitle`, `Description`, `Image`, `AltText`, `DurationWeeks`, `CategoryID`, `LevelID`) VALUES
(1, 'Web Development Course', 'Available web Development Course', 'webdev.jpg', 'web development image', 8, 1, 1),
(2, 'Python Course', 'Available python course', 'python.jpg', 'python image', 2, 2, 2),
(3, 'Graphic Designing Course', 'Available graphic designing course', 'graphic designing.jpg', 'graphic designing image', 6, 3, 3),
(4, 'Networking Course', 'Available Networking Course', 'networking.jpg', 'networking image', 3, 1, 1),
(5, 'SQL Course', 'Available SQL course', 'sql.jpg', 'sql image', 8, 2, 2),
(6, 'Digital Forensic Course', 'Available Digital Forensic course', 'digital forensic.jpg', 'digital forensic image', 9, 3, 3);

-- --------------------------------------------------------

--
-- Table structure for table `Customer`
--

CREATE TABLE `Customer` (
  `CustomerID` varchar(10) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `CustomerCity` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customer`
--

INSERT INTO `Customer` (`CustomerID`, `FirstName`, `LastName`, `CustomerCity`) VALUES
('C1', 'Sunita', 'Rai', 'Kathmandu'),
('C2', 'Rajan', 'Thapa', 'Pokhara');

-- --------------------------------------------------------

--
-- Stand-in structure for view `CustomerOrder`
-- (See below for the actual view)
--
CREATE TABLE `CustomerOrder` (
`CustomerID` varchar(10)
,`FirstName` varchar(50)
,`LastName` varchar(50)
,`OrderID` int(11)
,`ProductID` varchar(10)
);

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhone`
--

CREATE TABLE `CustomerPhone` (
  `Phone` varchar(15) NOT NULL,
  `CustomerID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhone`
--

INSERT INTO `CustomerPhone` (`Phone`, `CustomerID`) VALUES
('9841000001', 'C1'),
('9841000009', 'C1'),
('9862000002', 'C2');

-- --------------------------------------------------------

--
-- Table structure for table `Levels`
--

CREATE TABLE `Levels` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Levels`
--

INSERT INTO `Levels` (`LevelID`, `LevelName`) VALUES
(1, 'Beginner'),
(2, 'Intermidiate'),
(3, 'Difficult');

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerID` varchar(10) NOT NULL,
  `ProductID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Orders`
--

INSERT INTO `Orders` (`OrderID`, `CustomerID`, `ProductID`) VALUES
(101, 'C1', 'P1'),
(102, 'C1', 'P2'),
(103, 'C2', 'P1');

-- --------------------------------------------------------

--
-- Table structure for table `Product`
--

CREATE TABLE `Product` (
  `ProductID` varchar(10) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Product`
--

INSERT INTO `Product` (`ProductID`, `ProductName`, `Price`) VALUES
('P1', 'WirelessMouse', 850.00),
('P2', 'USB-C Cable', 350.00);

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ProductImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`, `ProductImage`) VALUES
(1, 'Wireless Mouse', 850.00, NULL),
(2, 'USB-C Cable', 350.00, NULL),
(3, 'Notebook', 120.00, NULL),
(4, 'Water Bottle', 450.00, NULL),
(5, 'Desk Lamp', 1200.00, NULL),
(6, 'Mechanical Keyboard', 4500.00, NULL),
(7, 'Laptop Stand', 1800.00, NULL),
(8, 'Ballpoint Pens (Pack of 10)', 150.00, NULL),
(9, 'Sticky Notes', 90.00, NULL),
(10, 'A4 Printer Paper', 650.00, NULL),
(11, 'Backpack', 2500.00, NULL),
(12, 'Coffee Mug', 300.00, NULL),
(13, 'Wireless Earbuds', 3200.00, NULL),
(14, 'Highlighter Set', 220.00, NULL),
(15, 'Phone Stand', 400.00, NULL),
(16, 'phone', 12.00, NULL),
(17, 'usb', 12.00, NULL),
(18, 'charger', 2.00, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Categories`
--
ALTER TABLE `Categories`
  ADD PRIMARY KEY (`CatergoryID`);

--
-- Indexes for table `Courses`
--
ALTER TABLE `Courses`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `CategoryID` (`CategoryID`),
  ADD KEY `LevelID` (`LevelID`);

--
-- Indexes for table `Customer`
--
ALTER TABLE `Customer`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `CustomerPhone`
--
ALTER TABLE `CustomerPhone`
  ADD PRIMARY KEY (`Phone`),
  ADD KEY `CustomerID` (`CustomerID`);

--
-- Indexes for table `Levels`
--
ALTER TABLE `Levels`
  ADD PRIMARY KEY (`LevelID`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `Product`
--
ALTER TABLE `Product`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Categories`
--
ALTER TABLE `Categories`
  MODIFY `CatergoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Courses`
--
ALTER TABLE `Courses`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `Levels`
--
ALTER TABLE `Levels`
  MODIFY `LevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

-- --------------------------------------------------------

--
-- Structure for view `CourseDetails`
--
DROP TABLE IF EXISTS `CourseDetails`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cy4a250008`@`localhost` SQL SECURITY DEFINER VIEW `CourseDetails`  AS SELECT `Courses`.`CourseTitle` AS `CourseTitle`, `Categories`.`CategoryName` AS `CategoryName`, `Levels`.`LevelName` AS `LevelName`, `Courses`.`DurationWeeks` AS `DurationWeeks` FROM ((`Courses` join `Categories` on(`Courses`.`CategoryID` = `Categories`.`CatergoryID`)) join `Levels` on(`Courses`.`LevelID` = `Levels`.`LevelID`)) ;

-- --------------------------------------------------------

--
-- Structure for view `CustomerOrder`
--
DROP TABLE IF EXISTS `CustomerOrder`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cy4a250008`@`localhost` SQL SECURITY DEFINER VIEW `CustomerOrder`  AS   (select `Customer`.`CustomerID` AS `CustomerID`,`Customer`.`FirstName` AS `FirstName`,`Customer`.`LastName` AS `LastName`,`Orders`.`OrderID` AS `OrderID`,`Orders`.`ProductID` AS `ProductID` from ((`Customer` join `Orders` on(`Customer`.`CustomerID` = `Orders`.`CustomerID`)) join `Product` on(`Orders`.`ProductID` = `Product`.`ProductID`)) where `Customer`.`CustomerCity` = 'Kathmandu')  ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Courses`
--
ALTER TABLE `Courses`
  ADD CONSTRAINT `Courses_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `Categories` (`CatergoryID`),
  ADD CONSTRAINT `Courses_ibfk_2` FOREIGN KEY (`LevelID`) REFERENCES `Levels` (`LevelID`);

--
-- Constraints for table `CustomerPhone`
--
ALTER TABLE `CustomerPhone`
  ADD CONSTRAINT `CustomerPhone_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customer` (`CustomerID`);

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customer` (`CustomerID`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `Product` (`ProductID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
