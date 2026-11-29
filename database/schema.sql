-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 07:26 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nathisi`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `commentID` int(11) NOT NULL,
  `ticketID` int(11) NOT NULL,
  `councillorID` int(11) DEFAULT NULL,
  `commentText` text NOT NULL,
  `commentDate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dam_levels`
--

CREATE TABLE `dam_levels` (
  `DamID` int(11) NOT NULL,
  `DamName` varchar(50) NOT NULL,
  `CapacityPercent` decimal(4,1) DEFAULT NULL,
  `LastUpdated` datetime DEFAULT NULL,
  `UpdatedBy` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `deleted_users`
--

CREATE TABLE `deleted_users` (
  `DeletedID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `Surname` varchar(50) NOT NULL,
  `DOB` date DEFAULT NULL,
  `Gender` varchar(13) DEFAULT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `EmailAddress` varchar(50) NOT NULL,
  `UserRole` varchar(35) NOT NULL,
  `PhysicalAddress` varchar(255) DEFAULT NULL,
  `ContactNumber` varchar(14) DEFAULT NULL,
  `Ward` int(11) DEFAULT NULL,
  `accountstatus` tinyint(4) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `last_logout` datetime DEFAULT NULL,
  `ProfilePicture` varchar(255) DEFAULT NULL,
  `DeletedByUserID` int(11) DEFAULT NULL,
  `DeletedAt` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `eventID` int(11) NOT NULL,
  `eventTitle` varchar(100) NOT NULL,
  `eventDescription` varchar(255) DEFAULT NULL,
  `eventTime` varchar(10) DEFAULT NULL,
  `eventDate` date DEFAULT NULL,
  `eventLocation` varchar(100) DEFAULT NULL,
  `posterImage` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending',
  `dateposted` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `generalusers`
--

CREATE TABLE `generalusers` (
  `UserID` int(11) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `Surname` varchar(50) NOT NULL,
  `DOB` date DEFAULT NULL,
  `Gender` varchar(13) DEFAULT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `EmailAddress` varchar(50) NOT NULL,
  `UserRole` varchar(35) NOT NULL,
  `PhysicalAddress` varchar(255) DEFAULT NULL,
  `ContactNumber` varchar(14) DEFAULT NULL,
  `Ward` int(11) DEFAULT NULL,
  `accountstatus` tinyint(4) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `last_logout` datetime DEFAULT NULL,
  `ProfilePicture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `municipal_fault_tickets`
--

CREATE TABLE `municipal_fault_tickets` (
  `TicketID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` varchar(500) DEFAULT NULL,
  `DateReported` date NOT NULL,
  `DateResolved` date DEFAULT NULL,
  `Priority` varchar(20) DEFAULT NULL,
  `Location` varchar(255) DEFAULT NULL,
  `WardID_municipal` int(11) NOT NULL,
  `StatusID` int(11) NOT NULL DEFAULT 1,
  `ServiceID` int(11) DEFAULT NULL,
  `ReportedByUserID` int(11) DEFAULT NULL,
  `Picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `municipal_services`
--

CREATE TABLE `municipal_services` (
  `ServiceID` int(11) NOT NULL,
  `ServiceName` varchar(50) NOT NULL,
  `ServiceDescription` varchar(200) DEFAULT NULL,
  `ContactNumber` varchar(14) DEFAULT NULL,
  `EmailAddress` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `noticeID` int(11) NOT NULL,
  `noticeTitle` varchar(100) NOT NULL,
  `noticeContent` text NOT NULL,
  `DatePosted` datetime NOT NULL DEFAULT current_timestamp(),
  `officerID` int(11) DEFAULT NULL,
  `adminID` int(11) DEFAULT NULL,
  `Status` varchar(20) NOT NULL DEFAULT 'Pending',
  `noticeLevel` varchar(20) NOT NULL DEFAULT 'community',
  `ward` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `security_questions`
--

CREATE TABLE `security_questions` (
  `QuestionID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `QuestionKey` varchar(50) NOT NULL,
  `AnswerHash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `status`
--

CREATE TABLE `status` (
  `StatusID` int(11) NOT NULL,
  `StatusName` varchar(35) NOT NULL,
  `StatusDescription` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ward`
--

CREATE TABLE `ward` (
  `WardID` int(11) NOT NULL,
  `WardNumber` varchar(10) NOT NULL,
  `WardName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`commentID`),
  ADD KEY `ticketID` (`ticketID`);

--
-- Indexes for table `dam_levels`
--
ALTER TABLE `dam_levels`
  ADD PRIMARY KEY (`DamID`);

--
-- Indexes for table `deleted_users`
--
ALTER TABLE `deleted_users`
  ADD PRIMARY KEY (`DeletedID`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`eventID`);

--
-- Indexes for table `generalusers`
--
ALTER TABLE `generalusers`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD KEY `Ward` (`Ward`);

--
-- Indexes for table `municipal_fault_tickets`
--
ALTER TABLE `municipal_fault_tickets`
  ADD PRIMARY KEY (`TicketID`),
  ADD KEY `WardID_municipal` (`WardID_municipal`),
  ADD KEY `StatusID` (`StatusID`),
  ADD KEY `ServiceID` (`ServiceID`);

--
-- Indexes for table `municipal_services`
--
ALTER TABLE `municipal_services`
  ADD PRIMARY KEY (`ServiceID`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`noticeID`);

--
-- Indexes for table `security_questions`
--
ALTER TABLE `security_questions`
  ADD PRIMARY KEY (`QuestionID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`StatusID`);

--
-- Indexes for table `ward`
--
ALTER TABLE `ward`
  ADD PRIMARY KEY (`WardID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `commentID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dam_levels`
--
ALTER TABLE `dam_levels`
  MODIFY `DamID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `deleted_users`
--
ALTER TABLE `deleted_users`
  MODIFY `DeletedID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `eventID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `generalusers`
--
ALTER TABLE `generalusers`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `municipal_fault_tickets`
--
ALTER TABLE `municipal_fault_tickets`
  MODIFY `TicketID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `municipal_services`
--
ALTER TABLE `municipal_services`
  MODIFY `ServiceID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `noticeID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `security_questions`
--
ALTER TABLE `security_questions`
  MODIFY `QuestionID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `status`
--
ALTER TABLE `status`
  MODIFY `StatusID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ward`
--
ALTER TABLE `ward`
  MODIFY `WardID` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
