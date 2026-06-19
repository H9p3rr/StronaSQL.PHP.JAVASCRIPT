-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Maj 01, 2024 at 12:43 AM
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
-- Database: `bazzz`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `administrators`
--

CREATE TABLE `administrators` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `imie` varchar(255) DEFAULT NULL,
  `nazwisko` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `administrators`
--

INSERT INTO `administrators` (`admin_id`, `username`, `password`, `email`, `imie`, `nazwisko`, `created_at`) VALUES
(1, 'admin', 'admin123', NULL, NULL, NULL, '2024-04-29 12:18:29'),
(2, 'gRVQW3hF', 'jfMTpLFw08', 'keyaw29891@acname.com', 'tjytj', 'jtyjtyjy', '2024-04-30 10:33:09');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `author` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `author_lastname` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `post_id`, `user_id`, `content`, `author`, `created_at`, `author_lastname`) VALUES
(58, 10, 14, 'kiu', 'maksss3cccc', '2024-04-30 15:33:29', NULL),
(60, 10, 14, 'OI', 'maksss3cccc', '2024-04-30 15:33:38', NULL),
(63, 10, 14, 'siuff', 'maksss3cccc', '2024-04-30 15:57:23', NULL),
(64, 10, 14, 'siuff', 'maksss3cccc', '2024-04-30 15:57:26', NULL),
(65, 10, 14, '', 'maksss3cccc', '2024-04-30 15:59:46', NULL),
(66, 10, 14, '', 'maksss3cccc', '2024-04-30 15:59:49', NULL),
(68, 10, 14, 'gdf', 'maksss3cccc', '2024-04-30 15:59:59', NULL),
(70, 10, 14, 'hf', 'maksss3cccc', '2024-04-30 16:04:40', NULL),
(72, 10, 14, 'gfd', 'maksss3cccc', '2024-04-30 16:06:32', NULL),
(73, 10, 14, '123', 'maksss3cccc', '2024-04-30 16:10:18', NULL),
(75, 9, 14, 'DZIALA', 'maksss3cccc', '2024-04-30 16:26:14', NULL),
(76, 10, 14, 'siuuuu', 'maksss3cccc', '2024-04-30 16:26:20', NULL),
(77, 9, 14, 'gf', 'maksss3cccc', '2024-04-30 16:28:32', NULL),
(78, 9, 14, '123', 'maksss3cccc', '2024-04-30 16:28:35', NULL),
(79, 10, 14, '543', 'maksss3cccc', '2024-04-30 16:28:39', NULL),
(80, 9, 14, 'gf', 'maksss3cccc', '2024-04-30 16:32:17', NULL),
(81, 10, 14, 'h54', 'maksss3cccc', '2024-04-30 16:32:24', NULL),
(82, 9, 14, 'cc', 'maksss3cccc', '2024-04-30 16:33:53', NULL),
(83, 9, 14, 'hfh', 'maksss3cccc', '2024-04-30 16:33:59', NULL),
(84, 9, 14, '8', 'maksss3cccc', '2024-04-30 16:35:27', NULL),
(85, 9, 14, '654', 'maksss3cccc', '2024-04-30 16:37:44', NULL),
(86, 9, 14, '', 'maksss3cccc', '2024-04-30 16:37:45', NULL),
(87, 9, 14, '45', 'maksss3cccc', '2024-04-30 16:37:46', NULL),
(88, 9, 14, '5', 'maksss3cccc', '2024-04-30 16:37:49', NULL),
(89, 9, 14, '', 'maksss3cccc', '2024-04-30 16:37:50', NULL),
(90, 9, 14, 'jh', 'maksss3cccc', '2024-04-30 16:37:51', NULL),
(91, 10, 14, '54', 'maksss3cccc', '2024-04-30 16:37:53', NULL),
(92, 10, 14, 'hg', 'maksss3cccc', '2024-04-30 16:37:54', NULL),
(93, 9, 14, 'jj', 'maksss3cccc', '2024-04-30 16:38:03', NULL),
(94, 10, 14, 'uu', 'maksss3cccc', '2024-04-30 16:38:13', NULL),
(95, 9, 14, 'p', 'maksss3cccc', '2024-04-30 16:40:05', NULL),
(96, 9, 14, '', 'maksss3cccc', '2024-04-30 16:40:11', NULL),
(98, 9, 13, 'TEST123124', 'fdsfds4', '2024-04-30 22:04:51', NULL),
(99, 9, 13, '3213działalalaaaa!!!!', 'fdsfds4', '2024-04-30 22:09:11', NULL);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `firmy`
--

CREATE TABLE `firmy` (
  `firma_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nazwa_firmy` varchar(255) DEFAULT NULL,
  `nip_krs` varchar(255) DEFAULT NULL,
  `kraj_firmy` varchar(255) DEFAULT NULL,
  `miejscowosc_firmy` varchar(255) DEFAULT NULL,
  `ulica_firmy` varchar(255) DEFAULT NULL,
  `nr_domu_firmy` varchar(10) DEFAULT NULL,
  `nr_lokalu_firmy` varchar(10) DEFAULT NULL,
  `wojewodztwo_firmy` varchar(255) DEFAULT NULL,
  `kod_pocztowy_firmy` varchar(10) DEFAULT NULL,
  `info_o_strzelnicy` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `firmy`
--

INSERT INTO `firmy` (`firma_id`, `user_id`, `nazwa_firmy`, `nip_krs`, `kraj_firmy`, `miejscowosc_firmy`, `ulica_firmy`, `nr_domu_firmy`, `nr_lokalu_firmy`, `wojewodztwo_firmy`, `kod_pocztowy_firmy`, `info_o_strzelnicy`) VALUES
(9, 10, 'dsad', 'sad', 'sad', 'dsa', 'dsa', 'dsa', 'sa', 'adsa', 'dsad', ''),
(10, 12, '', '', '', '', '', '', NULL, '', '', NULL),
(11, 13, '432', '4324', '324', '32432', '432', '43243', '24', '432', '324', NULL),
(12, 14, '321', '1321', '3213', '123', '213', '3213', '321321', '21321', '321', NULL);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `instruktor`
--

CREATE TABLE `instruktor` (
  `instruktor_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `rodzaj_licencji_instruktorskiej` varchar(255) DEFAULT NULL,
  `numer_licencji` varchar(255) DEFAULT NULL,
  `ktory_wydal` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `unavailable_dates` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instruktor`
--

INSERT INTO `instruktor` (`instruktor_id`, `user_id`, `rodzaj_licencji_instruktorskiej`, `numer_licencji`, `ktory_wydal`, `status`, `unavailable_dates`) VALUES
(12, 12, '', NULL, NULL, NULL, NULL),
(16, 13, '432', '2432', '432', NULL, NULL),
(18, 14, '3123', '21321', '321', 'Niedostępny', '03.05.2024-06.05.2025');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `posts`
--

CREATE TABLE `posts` (
  `post_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `author` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`post_id`, `user_id`, `author`, `title`, `content`, `created_at`) VALUES
(9, 10, 0, 'muchasss67565XDD', '3232ghhXDDsiuuu', '2024-04-30 15:33:18'),
(10, 10, 0, 'gdfg', 'gdgfd', '2024-04-30 15:33:22'),
(11, 10, 0, '87', 'jh', '2024-04-30 22:13:23'),
(12, 10, 0, '87', 'iu', '2024-04-30 22:18:12'),
(13, 10, 0, '654', '654', '2024-04-30 22:20:26'),
(14, 10, 0, 'juhuhu', '1234', '2024-04-30 22:25:56'),
(15, 12, 0, '876', '876', '2024-04-30 22:32:14'),
(16, 12, 0, 'o98', 'oi8', '2024-04-30 22:35:23'),
(17, NULL, 0, '098', ';o;', '2024-04-30 22:37:00'),
(18, 13, 0, '876kuik', '7ikuik', '2024-04-30 22:40:02');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `sedzia`
--

CREATE TABLE `sedzia` (
  `sedzia_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nr_licencji_sedziowskiej` varchar(255) DEFAULT NULL,
  `stopien` varchar(255) DEFAULT NULL,
  `rok_wydania` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sedzia`
--

INSERT INTO `sedzia` (`sedzia_id`, `user_id`, `nr_licencji_sedziowskiej`, `stopien`, `rok_wydania`) VALUES
(10, 12, NULL, NULL, NULL),
(11, 13, '324', '324', 32432),
(12, 14, '321321', '321', 3213);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `pesel` varchar(11) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address_street` varchar(255) DEFAULT NULL,
  `address_house_number` varchar(10) DEFAULT NULL,
  `address_apartment_number` varchar(10) DEFAULT NULL,
  `address_postal_code` varchar(10) DEFAULT NULL,
  `address_city` varchar(255) DEFAULT NULL,
  `address_province` varchar(255) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `image_consent` tinyint(1) DEFAULT 0,
  `email_consent` tinyint(1) DEFAULT 0,
  `data_processing_consent` tinyint(1) DEFAULT 0,
  `patent` tinyint(1) DEFAULT 0,
  `license` tinyint(1) DEFAULT 0,
  `instructor` tinyint(1) DEFAULT 0,
  `judge` tinyint(1) DEFAULT 0,
  `activation_code` varchar(255) DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `confirmed_by_admin` tinyint(1) DEFAULT 0,
  `account_status` tinyint(1) DEFAULT 0,
  `registration_date` date DEFAULT NULL,
  `imie` varchar(255) NOT NULL,
  `nazwisko` varchar(255) NOT NULL,
  `country` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `pesel`, `date_of_birth`, `address_street`, `address_house_number`, `address_apartment_number`, `address_postal_code`, `address_city`, `address_province`, `phone_number`, `image_consent`, `email_consent`, `data_processing_consent`, `patent`, `license`, `instructor`, `judge`, `activation_code`, `attachment`, `confirmed_by_admin`, `account_status`, `registration_date`, `imie`, `nazwisko`, `country`) VALUES
(10, 'dsa3233fd43fsd', 'v5mpGo3qx1', 'fdes@!@fdfdsf', '4332fds', '2024-04-05', 'dsffds', 'dsfdsfds', 'fds', 'fdsfdsfds', 'fdsfds', 'fdssdf', 'fsdfdsf', 0, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, NULL, 'dsa3233fd', '43fsd', 'fdsffds'),
(12, 'dsadsad', '0akdpSY7eg', 'dds@ff', '433543', '2024-04-03', 'adsad', 'sad', 'sad', 'dsadsa', 'sa', 'd', 'sad', 0, 0, 0, 0, 0, 0, 0, NULL, NULL, 1, 0, NULL, 'dsad', 'sad', 'asds'),
(13, 'fdsfds4', 'PnFED8bskF', 'dsad@fdfed', '4343234', '2024-04-06', 'fds', 'fds', 'fdfds', 'dsf', 'fds', 'dsfds', 'fdsfds', 0, 0, 0, 0, 0, 0, 0, NULL, NULL, 1, 0, NULL, 'fds', 'fds4', 'fsd'),
(14, 'maksss3cccc', 'it9YptWpzC', '!ft@hgh', '4324234', '2024-04-01', 'tr', '65', 'rteg', 'ey', ',.jkl', 'teytetre', '765765', 0, 0, 0, 0, 0, 0, 0, NULL, NULL, 1, 0, NULL, 'maksss3', 'cccc', '445tretre');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `administrators`
--
ALTER TABLE `administrators`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indeksy dla tabeli `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `fk_comment_post_id` (`post_id`),
  ADD KEY `fk_comment_user_id` (`user_id`);

--
-- Indeksy dla tabeli `firmy`
--
ALTER TABLE `firmy`
  ADD PRIMARY KEY (`firma_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `instruktor`
--
ALTER TABLE `instruktor`
  ADD PRIMARY KEY (`instruktor_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `fk_post_user_id` (`user_id`);

--
-- Indeksy dla tabeli `sedzia`
--
ALTER TABLE `sedzia`
  ADD PRIMARY KEY (`sedzia_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `administrators`
--
ALTER TABLE `administrators`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `firmy`
--
ALTER TABLE `firmy`
  MODIFY `firma_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `instruktor`
--
ALTER TABLE `instruktor`
  MODIFY `instruktor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `sedzia`
--
ALTER TABLE `sedzia`
  MODIFY `sedzia_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `fk_comment_post_id` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`),
  ADD CONSTRAINT `fk_comment_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `firmy`
--
ALTER TABLE `firmy`
  ADD CONSTRAINT `firmy_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `instruktor`
--
ALTER TABLE `instruktor`
  ADD CONSTRAINT `instruktor_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `fk_post_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `sedzia`
--
ALTER TABLE `sedzia`
  ADD CONSTRAINT `sedzia_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
