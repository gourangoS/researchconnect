CREATE DATABASE IF NOT EXISTS researchconnect CHARACTER SET utf8mb4; USE researchconnect;
-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 05:27 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `researchconnect`
--

-- --------------------------------------------------------

--
-- Table structure for table `studies`
--

CREATE TABLE `studies` (
  `id` int(11) NOT NULL,
  `researcher_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `eligibility` text NOT NULL,
  `duration` varchar(50) NOT NULL,
  `participants_needed` int(11) NOT NULL,
  `compensation` varchar(50) DEFAULT NULL,
  `location` varchar(150) NOT NULL,
  `mode` enum('In person','Online') NOT NULL DEFAULT 'In person',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `lead_researcher` varchar(100) DEFAULT NULL,
  `contact_email` varchar(100) NOT NULL,
  `approval` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_comments` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `studies`
--

INSERT INTO `studies` (`id`, `researcher_id`, `title`, `category`, `description`, `eligibility`, `duration`, `participants_needed`, `compensation`, `location`, `mode`, `start_date`, `end_date`, `lead_researcher`, `contact_email`, `approval`, `admin_comments`, `created_at`) VALUES
(1, 2, 'fd', 'dd', 'dfdf f', 'ddf', 'dd', 3, 'ffe', 'ddf', 'In person', '0000-00-00', '0000-00-00', 'dd', 'ff', 'approved', '', '2026-12-20 14:40:38'),
(111, 2, '', 'dd', '', '', 'dd', 3, 'ffe', '', 'In person', '2027-01-05', '2027-01-05', NULL, '', 'pending', NULL, '2026-12-20 14:42:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `studies`
--
ALTER TABLE `studies`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `studies`
--
ALTER TABLE `studies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 05:26 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `researchconnect`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `study_id` int(11) NOT NULL,
  `participant_id` int(11) NOT NULL,
  `status` enum('Pending','Accepted','Rejected','Withdrawn') NOT NULL DEFAULT 'Pending',
  `researcher_remarks` varchar(255) NOT NULL,
  `withdraw_reason` varchar(50) NOT NULL,
  `withdraw_comments` text NOT NULL,
  `applied_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `study_id`, `participant_id`, `status`, `researcher_remarks`, `withdraw_reason`, `withdraw_comments`, `applied_at`) VALUES
(100, 100, 100, 'Pending', 'aa', 'ds', 'swew', '2026-12-19 19:08:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `FK` (`participant_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 05:27 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `researchconnect`
--

-- --------------------------------------------------------

--
-- Table structure for table `registerdinfo`
--

CREATE TABLE `registerdinfo` (
  `email` varchar(100) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `role` varchar(30) NOT NULL,
  `organization` varchar(200) NOT NULL,
  `password` varchar(100) NOT NULL,
  `confirmPassword` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registerdinfo`
--

INSERT INTO `registerdinfo` (`email`, `firstName`, `lastName`, `role`, `organization`, `password`, `confirmPassword`) VALUES
('23-55843-3@student.aiub.edu', 'GOURANGO', 'SARKER', 'researcher', 'AIUB', '$2y$12$3IpHOuj0FMTSX0F991NrWOv/t85vK0l91K.eA5tZVWM5Z0pTqdhvi', ''),
('23-55843@student.aiub.edu', 'gourango', 'sarker', 'researcher', 'AIUB', '12345678', '12345678');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `registerdinfo`
--
ALTER TABLE `registerdinfo`
  ADD PRIMARY KEY (`email`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 05:27 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `researchconnect`
--

-- --------------------------------------------------------

--
-- Table structure for table `studydocuments`
--

CREATE TABLE `studydocuments` (
  `id` int(11) NOT NULL,
  `study_id` int(11) NOT NULL,
  `uploaded_by_id` int(11) DEFAULT NULL,
  `document_title` varchar(200) NOT NULL,
  `document_description` text NOT NULL,
  `doc_type` enum('Abstract','Reference paper','Other') NOT NULL DEFAULT 'Other',
  `file_path` varchar(255) NOT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `reviewer_name` varchar(100) NOT NULL,
  `feedback` text NOT NULL,
  `uploaded_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `studydocuments`
--

INSERT INTO `studydocuments` (`id`, `study_id`, `uploaded_by_id`, `document_title`, `document_description`, `doc_type`, `file_path`, `status`, `reviewer_name`, `feedback`, `uploaded_at`) VALUES
(100, 100, 11, 'eww', 'erre', 'Reference paper', 'eee', 'Pending', '11', 'rr', '2026-12-19 19:56:44'),
(101, 101, 0, 'k', '', 'Reference paper', 'Uploads/1797776646_6b27e50671394.pdf', 'Pending', '', '', '2026-12-20 14:24:06'),
(102, 11, 0, 'fd ss', '', 'Abstract', 'Uploads/1797777256_6b27e768b5bb0.pdf', 'Pending', '', '', '2026-12-20 14:34:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `studydocuments`
--
ALTER TABLE `studydocuments`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `studydocuments`
--
ALTER TABLE `studydocuments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

