-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 18, 2024 at 05:36 PM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `buzu`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `administrators`
--

CREATE TABLE `administrators` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `administrators`
--

INSERT INTO `administrators` (`id`, `username`, `password`) VALUES
(1, 'admin', 'password123');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `instructors`
--

CREATE TABLE `instructors` (
  `instructor_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `availability_start` datetime DEFAULT NULL,
  `availability_end` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instructors`
--

INSERT INTO `instructors` (`instructor_id`, `user_id`, `availability_start`, `availability_end`) VALUES
(1, 35, NULL, NULL),
(2, 37, NULL, NULL),
(3, 50, NULL, NULL),
(4, 52, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `judges`
--

CREATE TABLE `judges` (
  `judge_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `judges`
--

INSERT INTO `judges` (`judge_id`, `user_id`) VALUES
(1, 35),
(2, 37),
(3, 50),
(4, 52);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `licenses`
--

CREATE TABLE `licenses` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `license_type` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `licenses`
--

INSERT INTO `licenses` (`id`, `name`, `user_id`, `license_type`) VALUES
(1, '', 52, '1');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `login`
--

CREATE TABLE `login` (
  `login_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `login_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `logout_time` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `owners`
--

CREATE TABLE `owners` (
  `owner_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `owners`
--

INSERT INTO `owners` (`owner_id`, `user_id`) VALUES
(1, 35),
(2, 37),
(3, 50),
(4, 52);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `patents`
--

CREATE TABLE `patents` (
  `patent_id` int(11) NOT NULL,
  `patent_name` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patents`
--

INSERT INTO `patents` (`patent_id`, `patent_name`, `user_id`) VALUES
(1, '', 35),
(2, '', 37),
(3, '', 50),
(4, '', 52);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `pesel` varchar(11) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `parent_names` varchar(255) DEFAULT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `identity_document_number` varchar(255) DEFAULT NULL,
  `birth_place` varchar(255) DEFAULT NULL,
  `education` varchar(255) DEFAULT NULL,
  `address_street` varchar(255) DEFAULT NULL,
  `address_house_number` varchar(10) DEFAULT NULL,
  `address_apartment_number` varchar(10) DEFAULT NULL,
  `address_postal_code` varchar(10) DEFAULT NULL,
  `address_city` varchar(255) DEFAULT NULL,
  `address_province` varchar(255) DEFAULT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `image_consent` tinyint(1) DEFAULT NULL,
  `email_consent` tinyint(1) DEFAULT NULL,
  `data_processing_consent` tinyint(1) DEFAULT NULL,
  `patent` tinyint(1) DEFAULT NULL,
  `license` tinyint(1) DEFAULT NULL,
  `instructor` tinyint(1) DEFAULT NULL,
  `judge` tinyint(1) DEFAULT NULL,
  `confirmed` tinyint(1) DEFAULT 0,
  `activation_code` varchar(255) DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `confirmed_by_admin` tinyint(1) DEFAULT 0,
  `account_status` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `full_name`, `pesel`, `date_of_birth`, `parent_names`, `registration_date`, `identity_document_number`, `birth_place`, `education`, `address_street`, `address_house_number`, `address_apartment_number`, `address_postal_code`, `address_city`, `address_province`, `phone_number`, `image_consent`, `email_consent`, `data_processing_consent`, `patent`, `license`, `instructor`, `judge`, `confirmed`, `activation_code`, `attachment`, `confirmed_by_admin`, `account_status`) VALUES
(1, 'dsa', NULL, NULL, NULL, 'dsa', '0000-00-00', 'sa', '2024-04-15 16:58:23', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 1, 0),
(2, 'ds', NULL, NULL, NULL, 'sd', '0000-00-00', 'd', '2024-04-15 16:58:27', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 1, 0),
(3, '321', '$2y$10$sbCVJ37g75Z4/C1dq9Zo1uRBoN3etMoSURjiQohWojOayn8adE6I6', NULL, NULL, NULL, NULL, NULL, '2024-04-16 10:56:53', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 1, 0),
(4, 'yoloo', '$2y$10$GuXODriYAV.IxmY3aePzJuoaE6l6aidmX69Ttcau5MRuXZcJqBwry', 'vodapoj630@abnovel.com', NULL, NULL, NULL, NULL, '2024-04-17 12:45:53', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0),
(6, 'siuu', NULL, 'tinita8120@abnovel.com', NULL, NULL, NULL, NULL, '2024-04-17 12:52:08', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0),
(7, 'dsdsdsds', NULL, 'mafefi2338@eryod.com', NULL, NULL, NULL, NULL, '2024-04-17 13:26:01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0),
(8, '', NULL, 'keyaw29891@acname.com', NULL, NULL, NULL, NULL, '2024-04-18 11:12:57', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0),
(10, NULL, NULL, 'timitide.ipucojer@jollyfree.com', 't43534', NULL, NULL, NULL, '2024-04-18 11:24:31', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0),
(18, NULL, '8wQIk6RmNO', 'tisofel.fecuhuf@gotgel.org', 't43534ds', NULL, NULL, NULL, '2024-04-18 11:29:50', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0),
(20, NULL, 'LBf8dmm8HE', 'quvanasoj.rifoneju@rungel.net', 'ssdadsadsa', NULL, NULL, NULL, '2024-04-18 14:37:34', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0),
(23, 'd', 'gs1ZR3MB8g', 'sss@SIUUXD', 'ds', '321', '2024-04-05', 'dsadsa323', '2024-04-18 15:01:37', 'ds33', '23', 'dsdds', 'dsadsa', 'dsadas', 'dsa', 'dsads', 'dsa', 'saad', 'dsad', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0),
(32, 'ds32', 'G9eWNO5Jib', 'sss@SIUUXD33', 'ds32', '32132', '2024-04-05', 'dsadsa32332', '2024-04-18 15:04:38', 'ds3332', '2332', 'dsdds32', 'dsadsa32', 'dsadas32', 'dsa32', 'dsads32', 'dsa32', 'saad32', 'dsad32', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0),
(35, 'dsad', 'SyZjxfxFFz', 'swsdwds@gXD', 'dsad', '3213', '2024-04-07', 'dsadsassss', '2024-04-18 15:17:18', '3232', 'd', 'sad', 'dsdsa', 'dsadsa', 'd', 'd', 'sa', 'sad', 'dsad', 0, 0, 0, 0, 1, 0, 0, 0, '', '', 0, 0),
(37, 'dsadfff', 'naCMeMt3GA', 'swsdwds@gXD444', 'dsadfff', '3213fff', '2024-04-07', 'dsadsassssfff', '2024-04-18 15:31:00', '3232ff', 'dff', 'sadff', 'dsdsaff', 'dsadsaff', 'dff', 'dff', 'saff', 'sadff', 'dsadff', 0, 0, 0, 0, 1, 0, 0, 0, '', '', 0, 0),
(50, 'seeerrr', 'UCUPbb2xQ3', 'swsdwds@gXD444ggg', 'seeerrr', '3213fff', '2024-04-07', 'dsadsassssfff', '2024-04-18 15:31:33', '3232ffg', 'dffg', 'sadffg', 'dsdsaffgg', 'dsadsaffgf', 'dffgf', 'dffgg', 'saffgf', 'sadffg', 'dsadffg', 0, 0, 0, 0, 1, 0, 0, 0, '', '', 0, 0),
(52, 'seeerrrfdfdf', 'p1bmF8gNGQ', 'swsdwds@gXD444ggdddddg', 'seeerrrfdfdf', '3213fff', '2024-04-07', 'dsadsassssfff', '2024-04-18 15:33:45', '3232ffg43', 'dffg434', 'sadffg344', 'dsdsaffgg43', 'dsadsaffgf', 'dffgf43', 'dffgg434', 'saffgf4343434', 'sadffg34', 'dsadffg3434', 0, 0, 0, 0, 1, 0, 0, 0, '', '', 0, 0);

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `administrators`
--
ALTER TABLE `administrators`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`instructor_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `judges`
--
ALTER TABLE `judges`
  ADD PRIMARY KEY (`judge_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `licenses`
--
ALTER TABLE `licenses`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`login_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `owners`
--
ALTER TABLE `owners`
  ADD PRIMARY KEY (`owner_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `patents`
--
ALTER TABLE `patents`
  ADD PRIMARY KEY (`patent_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `administrators`
--
ALTER TABLE `administrators`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `instructor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `judges`
--
ALTER TABLE `judges`
  MODIFY `judge_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `licenses`
--
ALTER TABLE `licenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `login_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `owners`
--
ALTER TABLE `owners`
  MODIFY `owner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `patents`
--
ALTER TABLE `patents`
  MODIFY `patent_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `instructors`
--
ALTER TABLE `instructors`
  ADD CONSTRAINT `instructors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `judges`
--
ALTER TABLE `judges`
  ADD CONSTRAINT `judges_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `login`
--
ALTER TABLE `login`
  ADD CONSTRAINT `login_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `owners`
--
ALTER TABLE `owners`
  ADD CONSTRAINT `owners_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `patents`
--
ALTER TABLE `patents`
  ADD CONSTRAINT `patents_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
