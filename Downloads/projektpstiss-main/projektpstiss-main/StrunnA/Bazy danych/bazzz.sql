-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Maj 06, 2024 at 04:57 PM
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
-- Struktura tabeli dla tabeli `attachments`
--

CREATE TABLE `attachments` (
  `attachment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `file_data` longblob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(100, 20, 16, 'tralalala xD', 'lkjljkhlhk', '2024-05-06 12:19:29', NULL),
(106, 21, 16, 'miuuuusdddd', 'lkjljkhlhk', '2024-05-06 14:00:38', NULL),
(107, 21, NULL, 'fdf', 'loilooilo', '2024-05-06 14:44:11', NULL),
(108, 21, NULL, 'lkj', 'loilooilo', '2024-05-06 14:50:56', NULL);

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
(14, 16, '657657', '7', '657', '6576', '765765', '576', '56765', '756', '7567', NULL),
(15, 17, 'lkjl', 'kjl', 'kjlkjl', 'kjl', 'kj', 'ljk', 'l', 'jkl', 'jklj', NULL),
(16, 18, '765765', '65756', '7657', '65765', '7567', '765', '765', '76', '657', NULL);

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
(20, 16, '765', '7657', '65756', NULL, NULL),
(21, 17, 'lkjl', 'kjlk', 'jljk', NULL, NULL),
(22, 18, '76576', '5765', '7657', NULL, NULL);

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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `color` varchar(20) DEFAULT 'green'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`post_id`, `user_id`, `author`, `title`, `content`, `created_at`, `color`) VALUES
(20, 16, 0, ';p\'434XD', '\';l\';434XD', '2024-05-06 12:19:27', 'green'),
(21, 16, 0, 'jejjj', 'ssss', '2024-05-06 12:27:30', 'green'),
(23, 17, 0, ';o;', 'o;o', '2024-05-06 14:45:18', 'green');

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
(14, 16, '7657', '65765', 7657),
(15, 17, 'lkjl', 'kjlkj', 0),
(16, 18, '7657', '6576', 5756);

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
  `country` varchar(255) DEFAULT NULL,
  `has_attachment` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `pesel`, `date_of_birth`, `address_street`, `address_house_number`, `address_apartment_number`, `address_postal_code`, `address_city`, `address_province`, `phone_number`, `image_consent`, `email_consent`, `data_processing_consent`, `patent`, `license`, `instructor`, `judge`, `activation_code`, `attachment`, `confirmed_by_admin`, `account_status`, `registration_date`, `imie`, `nazwisko`, `country`, `has_attachment`) VALUES
(16, 'lkjljkhlhk', 'T2ekeyana7', '9oliuo@y65', '7657657', '2024-05-10', 'hkl', 'hklh', 'khl', 'kh', 'hkl', 'hklh', 'jlh', 0, 0, 0, 0, 0, 0, 0, NULL, NULL, 1, 0, NULL, 'lkjl', 'jkhlhk', 'lhkl', 0),
(17, 'loilooilo', 'YarowB8vq6', 'oiloi', 'l876876', '2024-05-14', 'oiloi', 'iliol', 'lo', 'ili', 'loili', 'oloi', 'loil', 0, 0, 0, 0, 0, 0, 0, NULL, NULL, 1, 0, NULL, 'loilo', 'oilo', 'liol', 0),
(18, ';kl;lk;', 'Hn2MJRjIJT', 'lk;kl;', '4554', '2024-05-02', 'lk;', 'lk;l', 'k;lk', ';lk', ';lk', ';kl', ';lk;', 0, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, NULL, ';kl', ';lk;', 'lk;', 0);

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `administrators`
--
ALTER TABLE `administrators`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indeksy dla tabeli `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`attachment_id`),
  ADD KEY `fk_attachment_user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `attachments`
--
ALTER TABLE `attachments`
  MODIFY `attachment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `firmy`
--
ALTER TABLE `firmy`
  MODIFY `firma_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `instruktor`
--
ALTER TABLE `instruktor`
  MODIFY `instruktor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `sedzia`
--
ALTER TABLE `sedzia`
  MODIFY `sedzia_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attachments`
--
ALTER TABLE `attachments`
  ADD CONSTRAINT `fk_attachment_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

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
