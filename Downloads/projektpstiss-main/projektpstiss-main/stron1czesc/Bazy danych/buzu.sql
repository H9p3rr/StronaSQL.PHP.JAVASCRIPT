-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 24, 2024 at 05:09 PM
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
-- Struktura tabeli dla tabeli `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment_content` text NOT NULL,
  `date_commented` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `firmy`
--

CREATE TABLE `firmy` (
  `id` int(11) NOT NULL,
  `nazwa_firmy` varchar(255) NOT NULL,
  `nip_krs` varchar(255) NOT NULL,
  `kraj_firmy` varchar(255) NOT NULL,
  `miejscowosc_firmy` varchar(255) NOT NULL,
  `ulica_firmy` varchar(255) NOT NULL,
  `nr_domu_firmy` varchar(255) NOT NULL,
  `nr_lokalu_firmy` varchar(255) NOT NULL,
  `wojewodztwo_firmy` varchar(255) NOT NULL,
  `kod_pocztowy_firmy` varchar(255) NOT NULL,
  `info_o_strzelnicy` text DEFAULT NULL,
  `firmy_user_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(4, 52, NULL, NULL),
(5, 54, NULL, NULL),
(6, 55, NULL, NULL),
(7, 56, NULL, NULL),
(8, 58, NULL, NULL),
(9, 60, NULL, NULL),
(10, 62, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `instruktor`
--

CREATE TABLE `instruktor` (
  `id` int(11) NOT NULL,
  `rodzaj_licencji_instruktorskiej` varchar(255) DEFAULT NULL,
  `numer_licencji` varchar(100) DEFAULT NULL,
  `ktory_wydal` varchar(255) DEFAULT NULL,
  `instruktor_user_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `unavailable_dates` text DEFAULT NULL,
  `status` enum('dostepny','niedostepny') NOT NULL DEFAULT 'dostepny'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instruktor`
--

INSERT INTO `instruktor` (`id`, `rodzaj_licencji_instruktorskiej`, `numer_licencji`, `ktory_wydal`, `instruktor_user_id`, `user_id`, `unavailable_dates`, `status`) VALUES
(1, 'fdsf', 'd3443', 'dasads', 290, 290, NULL, 'dostepny'),
(2, 'jaks', '3', 'dsads', 306, 306, NULL, 'dostepny');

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
(4, 52),
(5, 54),
(6, 56),
(7, 58),
(8, 60),
(9, 62);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `krajfirmy`
--

CREATE TABLE `krajfirmy` (
  `id` int(11) NOT NULL,
  `kraj_firmy` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(1, '', 52, '1'),
(2, '', 54, '1'),
(3, '', 55, '1'),
(4, '', 56, '1'),
(5, '', 58, '1'),
(6, '', 60, '1'),
(7, '', 62, '1');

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
(4, 52),
(5, 54),
(6, 55),
(7, 56),
(8, 58),
(9, 60),
(10, 62);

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
(4, '', 52),
(5, '', 54),
(6, '', 55),
(7, '', 56),
(8, '', 58),
(9, '', 60),
(10, '', 62);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `posts`
--

CREATE TABLE `posts` (
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `date_posted` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `sedzia`
--

CREATE TABLE `sedzia` (
  `id` int(11) NOT NULL,
  `nr_licencji_sedziowskiej` varchar(255) DEFAULT NULL,
  `stopien` varchar(100) DEFAULT NULL,
  `rok_wydania` int(11) DEFAULT NULL,
  `sedzia_user_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sedzia`
--

INSERT INTO `sedzia` (`id`, `nr_licencji_sedziowskiej`, `stopien`, `rok_wydania`, `sedzia_user_id`, `user_id`) VALUES
(6, 'ds', 'ds', 0, NULL, 261);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `ulica`
--

CREATE TABLE `ulica` (
  `id` int(11) NOT NULL,
  `ulica_firmy` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `account_status` int(11) DEFAULT 0,
  `country` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `full_name`, `pesel`, `date_of_birth`, `parent_names`, `registration_date`, `identity_document_number`, `birth_place`, `education`, `address_street`, `address_house_number`, `address_apartment_number`, `address_postal_code`, `address_city`, `address_province`, `phone_number`, `image_consent`, `email_consent`, `data_processing_consent`, `patent`, `license`, `instructor`, `judge`, `confirmed`, `activation_code`, `attachment`, `confirmed_by_admin`, `account_status`, `country`) VALUES
(1, 'dsa', NULL, NULL, NULL, 'dsa', '0000-00-00', 'sa', '2024-04-15 16:58:23', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 1, 0, ''),
(2, 'ds', NULL, NULL, NULL, 'sd', '0000-00-00', 'd', '2024-04-15 16:58:27', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 1, 0, ''),
(3, '321', '$2y$10$sbCVJ37g75Z4/C1dq9Zo1uRBoN3etMoSURjiQohWojOayn8adE6I6', NULL, NULL, NULL, NULL, NULL, '2024-04-16 10:56:53', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, 1, 0, ''),
(4, 'yoloo', '$2y$10$GuXODriYAV.IxmY3aePzJuoaE6l6aidmX69Ttcau5MRuXZcJqBwry', 'vodapoj630@abnovel.com', NULL, NULL, NULL, NULL, '2024-04-17 12:45:53', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0, ''),
(6, 'siuu', NULL, 'tinita8120@abnovel.com', NULL, NULL, NULL, NULL, '2024-04-17 12:52:08', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0, ''),
(7, 'dsdsdsds', NULL, 'mafefi2338@eryod.com', NULL, NULL, NULL, NULL, '2024-04-17 13:26:01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0, ''),
(8, '', NULL, 'keyaw29891@acname.com', NULL, NULL, NULL, NULL, '2024-04-18 11:12:57', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0, ''),
(10, NULL, NULL, 'timitide.ipucojer@jollyfree.com', 't43534', NULL, NULL, NULL, '2024-04-18 11:24:31', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0, ''),
(18, NULL, '8wQIk6RmNO', 'tisofel.fecuhuf@gotgel.org', 't43534ds', NULL, NULL, NULL, '2024-04-18 11:29:50', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0, ''),
(20, NULL, 'LBf8dmm8HE', 'quvanasoj.rifoneju@rungel.net', 'ssdadsadsa', NULL, NULL, NULL, '2024-04-18 14:37:34', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0, ''),
(23, 'd', 'gs1ZR3MB8g', 'sss@SIUUXD', 'ds', '321', '2024-04-05', 'dsadsa323', '2024-04-18 15:01:37', 'ds33', '23', 'dsdds', 'dsadsa', 'dsadas', 'dsa', 'dsads', 'dsa', 'saad', 'dsad', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 1, 0, ''),
(32, 'ds32', 'G9eWNO5Jib', 'sss@SIUUXD33', 'ds32', '32132', '2024-04-05', 'dsadsa32332', '2024-04-18 15:04:38', 'ds3332', '2332', 'dsdds32', 'dsadsa32', 'dsadas32', 'dsa32', 'dsads32', 'dsa32', 'saad32', 'dsad32', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 1, 0, ''),
(35, 'dsad', 'SyZjxfxFFz', 'swsdwds@gXD', 'dsad', '3213', '2024-04-07', 'dsadsassss', '2024-04-18 15:17:18', '3232', 'd', 'sad', 'dsdsa', 'dsadsa', 'd', 'd', 'sa', 'sad', 'dsad', 0, 0, 0, 0, 1, 0, 0, 0, '', '', 1, 0, ''),
(37, 'dsadfff', 'naCMeMt3GA', 'swsdwds@gXD444', 'dsadfff', '3213fff', '2024-04-07', 'dsadsassssfff', '2024-04-18 15:31:00', '3232ff', 'dff', 'sadff', 'dsdsaff', 'dsadsaff', 'dff', 'dff', 'saff', 'sadff', 'dsadff', 0, 0, 0, 0, 1, 0, 0, 0, '', '', 1, 0, ''),
(50, 'seeerrr', 'UCUPbb2xQ3', 'swsdwds@gXD444ggg', 'seeerrr', '3213fff', '2024-04-07', 'dsadsassssfff', '2024-04-18 15:31:33', '3232ffg', 'dffg', 'sadffg', 'dsdsaffgg', 'dsadsaffgf', 'dffgf', 'dffgg', 'saffgf', 'sadffg', 'dsadffg', 0, 0, 0, 0, 1, 0, 0, 0, '', '', 1, 0, ''),
(52, 'seeerrrfdfdf', 'p1bmF8gNGQ', 'swsdwds@gXD444ggdddddg', 'seeerrrfdfdf', '3213fff', '2024-04-07', 'dsadsassssfff', '2024-04-18 15:33:45', '3232ffg43', 'dffg434', 'sadffg344', 'dsdsaffgg43', 'dsadsaffgf', 'dffgf43', 'dffgg434', 'saffgf4343434', 'sadffg34', 'dsadffg3434', 0, 0, 0, 0, 1, 0, 0, 0, '', '', 1, 0, ''),
(54, 'lololololddddddddd', 'zRIxWvdVfB', 'dsddede@fffffff', 'lololololddddddddd', '5654', '2024-04-21', 'fdgd', '2024-04-19 11:58:00', 'dfsdf', 'dfs', 'df', 'dfs', 'dfs', 'dfs', 'dfs', 'dsf', 'dfs', 'dfs', 0, 0, 0, 0, 1, 0, 0, 0, '', '', 1, 0, ''),
(55, 'bbbbgbgb', 'zn0FY2hMoC', 'malalal@lululul', 'bbbbgbgb', '45324', '2024-04-12', 'gff', '2024-04-19 12:01:39', '434', 'ddsss', 'sss22', 'ss', '323', '323', '23', '232', 'dsds', 'dsds', 0, 0, 0, 0, 1, 0, 0, 0, '', '', 1, 0, ''),
(56, 'blrblrrrr', 'uQZOfwCAoY', 'michiiiii@XD', 'blrblrrrr', '33242342', '2024-04-09', 'FFFFF', '2024-04-03 22:00:00', '323', 'sss', 'jakis', 'mrelelee', '33', '2', 'dddd', 'mlessss', 'majazz', '32355555', 0, 0, 0, 0, 1, 0, 0, 0, '', '', 1, 0, ''),
(58, 'blrblrrrrttttt', 'JWil9BZSgR', 'bumanajuva@jollyfree.com', 'blrblrrrrttttt', '33242342434', '2024-04-09', 'FFFFF', '2024-04-03 22:00:00', '323433443', 'sss43', 'jakis43', 'mrelelee43', '3343', '243', 'dddd43', 'mlessss43', 'majazz43', '3235555543', 0, 0, 0, 0, 1, 0, 0, 0, '', '', 1, 0, ''),
(60, 'blrblrrrrttttttret', 'HyxXtINsDA', 'bumanajuva@jollyfree.comtertertreterte', 'blrblrrrrttttttret', '33242342434', '2024-04-09', 'FFFFFrtter', '2024-04-03 22:00:00', '323433443terte', 'sss43tre', 'jakis43tert', 'mrelelee43tert', '3343trete', '243tert', 'dddd43erte', 'mlessss43reter', 'majazz43ter', '3235555543tert', 0, 0, 0, 0, 1, 0, 0, 0, '', '', 1, 0, ''),
(62, 'blrblrrrrttttttretfdsfds', '1bHeM7vS8K', 'bumanajuva@jollyfree.comtertertretertefdsf', 'blrblrrrrttttttretfdsfds', '33242342434', '2024-04-09', 'FFFFFrtterdsf', '2024-04-03 22:00:00', '323433443terte', 'sss43trefds', 'jakis43tertds', 'mrelelee43tertfds', '3343tretef', '243tertfs', 'dddd43erte', 'mlessss43reterrds', 'majazz43terfds', '3235555543tertd', 0, 0, 0, 0, 1, 0, 0, 0, '', '', 1, 0, ''),
(99, 'test_user', '$2y$10$Ct2UjvWp8Og2Bp3PV82LkuZbS1idHrQvnjntnWvhjL3Vx.Pv9k1ZC', 'test@example.com', 'Test User', '12345678901', '1990-01-01', NULL, '2024-04-22 11:01:06', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Test City', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 1, 0, ''),
(100, 'niewiem', 'rqCMYXFGFR', 'XD@XDFFFFFFF', 'niewiem', '432423', '2024-04-06', '', '0000-00-00 00:00:00', '', '', '', 'sdds', 'jakis', '', '78', 'jakasmajokas', 'hhh', '5454', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 1, 0, ''),
(101, 'Moje imie tralalla', '29eYUIXFFu', 'eewwe', 'Moje imie tralalla', '32132', '2024-04-04', '', '0000-00-00 00:00:00', '', '', '', 'mllleeee', '3223', '33', '2111', '3', 'sss', '32321', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(102, 'Moje imie tralallafdfd', 'ZDZIxE8dUs', 'eewwed', 'Moje imie tralallafdfd', '32132fdfdf', '2024-04-04', '', '0000-00-00 00:00:00', '', '', '', 'mllleeeef', '3223dffddf', '33df', '2111fdfd', '3fd', 'sssfd', '32321fd', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(103, 'tryht', 'BZYvwBdMlu', 'tyr', 'tryht', 'tyrtyrt', '2024-04-21', '', '0000-00-00 00:00:00', '', '', '', 'ytr', 'ytr', '', 'yrtyt', 'ytr', 'rtyr', 'rtyr', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(105, 'tryhtuy', 'pcr7v9eIEb', 'tyruy', 'tryhtuy', 'tyrtyrtuyuy', '2024-04-21', '', '0000-00-00 00:00:00', '', '', '', 'ytryuy', 'ytruy', 'uyu', 'yrtytyu', 'ytryu', 'rtyryu', 'rtyry', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 1, 0, ''),
(106, 'fdsf', 'bgjLCKuVoL', 'fsd', 'fdsf', 'fsdfds', '2024-04-05', '', '0000-00-00 00:00:00', '', '', '', 'dfsd', 'fsdf', 'sdf', '765756756', 'sd', 'fsd', 'fs', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(109, 'fdsfdsad', 'tMnKJ54zsE', 'fsddasd', 'fdsfdsad', 'fsdfdssadas', '2024-04-05', '', '0000-00-00 00:00:00', '', '', '', 'dfsdasd', 'fsdfasdas', 'sdfdasd', '765756756d', 'sdsadsa', 'fsdasdas', 'fsdsa', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(110, 'MeinName', 'bFnasxJ3EF', 'mleko@czekoladowe', 'MeinName', '32132143312', '2024-04-15', '', '0000-00-00 00:00:00', '', '', '', 'dd213213', '123dsfds', '213dsf', '323', 'Schlesien', 'sss', '3231', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(112, 'lololoddd', 'gigffGS0SW', 'ew3@gdfgfdgdf', 'lololoddd', '543545345', '2024-04-06', '', '0000-00-00 00:00:00', '', '', '', 'dd213213', 'hgf', 'hfg', '6y75', 'hfg', '65', '6', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(119, 'mluuuuu3123', 'W0hLGN3Zgl', 'miuuu@xxxx', 'mluuuuu3123', '32132', '2024-04-06', '', '0000-00-00 00:00:00', '', '', '', 'dd213213', '123dsfds', '213dsf', '321fds', '321dfsf', 'dsa', '213df', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(120, 'mniamxxdd', 'Lu20qQDtCl', 'mlakamba@ggg', 'mniamxxdd', '4324', '2024-04-13', '', '0000-00-00 00:00:00', '', '', '', 'dd213213', '123dsfds', '213dsf', '321fds', '321dfsf', 'dsa', '54354', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(121, 'miausss', '82AwmscHwv', 'dsadssadds@gmsdsadds', 'miausss', '3213fff', '2024-04-05', '', '0000-00-00 00:00:00', '', '', '', 'dd213213', '123dsfds', '213dsf', '321fds', '321dfsf', 'dsa', '321', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(123, 'gdfgtret43545', 'rlFFzE5M3n', 'gd@gggggg', 'gdfgtret43545', 'gd', '2024-04-04', '', '0000-00-00 00:00:00', '', '', '', 'gdfg', 'dfg', 'dfg', 'gdf', 'gdf', 'gdf', 'gd', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(124, 'ik67uk', 'An5zKJmUHI', 'ii88ii88i7z2jyjthjhjhy', 'ik67uk', '655654', '2024-04-06', '', '0000-00-00 00:00:00', '', '', '', '788ii8', 'i88i', '8i8i', '8i', '78i78i8i', '87i88i', 'i787i887i78', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(125, 'mallooo', 'Q7OFvV2scs', '23554@gfgfdgfgr', 'mallooo', '54', '2024-04-05', '', '0000-00-00 00:00:00', '', '', '', '453', '5425', '42354235', '423543', '25425', '3', '425', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(126, 'juytttt', '06I7KxpYma', 'uu@ffdfssfdsf', 'juytttt', '4232434324', '2024-04-06', '', '0000-00-00 00:00:00', '', '', '', 'utyu', 'tyu', 'ty', '4324324', 'uyt', 'yt', 'uty43232423423', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(127, 'jdasinds@@Dws', 'aQZk72t6OQ', 'dweffwef@ghfhgfhfghf', 'jdasinds@@Dws', 'g4324324234', '2024-04-04', '', '0000-00-00 00:00:00', '', '', '', 'wfwer', 'ferf', 'efee', '423443', 'f', 'erf', 'erfefer', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(128, 'iu778i', '4yUX0bVbLG', '768', 'iu778i', '876876', '2024-04-11', '', '0000-00-00 00:00:00', '', '', '', '6', '878u', 'u87687', '7868', 'u67', '68u76', '87687@grgrgrt', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(140, 'iu778i543543fcbvc', 'DkUQXqdt4L', '768bcbcb', 'iu778i543543fcbvc', '876876cbv', '2024-04-11', '', '0000-00-00 00:00:00', '', '', '', '6grddgd', '878ubcv', 'u87687', '7868', 'u67bc', '68u76', '87687@grgrgrt', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(152, 'fdsfsdt43545', 'I1omxu0K0M', '5435453@gmdsadsd', 'fdsfsdt43545', '4324432', '2024-04-19', '', '0000-00-00 00:00:00', '', '', '', '45', 'tg', '4356', '432', '432432432', '435', '345', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(181, 'dsf4343', '1r9qFgMUB0', 'dsafs!@fdghdhgf', 'dsf4343', 'hgdfhgd', '2024-04-06', '', '0000-00-00 00:00:00', '', '', '', 'fsd', 'fds', 'fsd', 'fdsf', 'f', 'dsf', 'sdfdsfsd', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(188, 'dsf4343fdasf', 'BcgQOZ8HAX', 'dsafs!@fdghdhgfgfdgdrgrdrdd', 'dsf4343fdasf', 'hgdfhgd', '2024-04-06', '', '0000-00-00 00:00:00', '', '', '', 'fsdfsf', 'fdsdsf', 'fsd', 'fdsf', 'f', 'dsf', 'sdfdsfsd', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(189, 'fdsfdsgdfhgdggf', 'wMbVW5bFuz', 'gsdgz32231@$fdsfdhh', 'fdsfdsgdfhgdggf', 'gsfgdgdfgdf', '2024-04-13', '', '0000-00-00 00:00:00', '', '', '', 'gsdfgfh', 'gshgdhhgdh', 'sgshgd', 'gsdgh', 'sg', 'dsfgfhg', 'sdgdsfggdh', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(195, 'fdsfdsgdfhgdggfgdsfg', 'xZ6Q1LJDv3', 'gsdgz32231@$fdsfdhhsggsdfgdfgsdfgsd', 'fdsfdsgdfhgdggfgdsfg', 'gsfgdgdfgdf', '2024-04-13', '', '0000-00-00 00:00:00', '', '', '', 'gsdfgfhgfsd', 'gshgdhhgdh', 'sgshgdgsd', 'gsdghgsfd', 'sg', 'dsfgfhggs', 'sdgdsfggdh', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(197, 'fdsfdsgdfhgdggfgdsfggfsdg', 'RDWr1p8kCf', 'gsdgz32231@$fdsfdhhsggsdfgdfgsdfgsddsa', 'fdsfdsgdfhgdggfgdsfggfsdg', 'gsfgdgdfgdf', '2024-04-13', '', '0000-00-00 00:00:00', '', '', '', 'gsdfgfhgfsdgdfg', 'gshgdhhgdh', 'sgshgdgsdd', 'gsdghgsfdg', 'sgdgd', 'dsfgfhggsdfg', 'sdgdsfggdh', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(200, 'fdsfdsgdfhgdggfgdsfggfsdgdsa', 'Va3bZAbzIp', 'gsdgz32231@$fdsfdhhsggsdfgdfgsdfgsddsaasd', 'fdsfdsgdfhgdggfgdsfggfsdgdsa', 'gsfgdgdfgdf', '2024-04-13', '', '0000-00-00 00:00:00', '', '', '', 'gsdfgfhgfsdgdfgsad', 'gshgdhhgdh', 'sgshgdgsdd', 'gsdghgsfdg', 'sgdgddsa', 'dsfgfhggsdfgdasd', 'sdgdsfggdhsad', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(201, 'fdsfdsgdfhgdggfgdsfggfsdgdsafds', 'u9RnZEiOUO', 'gsdgz32231@$fdsfdhhsggsdfgdfgsdfgsddsaasdsdfdsf', 'fdsfdsgdfhgdggfgdsfggfsdgdsafds', 'gsfgdgdfgdf', '2024-04-13', '', '0000-00-00 00:00:00', '', '', '', 'gsdfgfhgfsdgdfgsadfds', 'gshgdhhgdh', 'sgshgdgsdd', 'gsdghgsfdg', 'sgdgddsads', 'dsfgfhggsdfgdasddsf', 'sdgdsfggdhsadds', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(202, 'gfdgdfgdfgd', 'i2lnH4wL8m', 'fgddf@ffdsdfg', 'gfdgdfgdfgd', 'gd543543543', '2024-04-11', '', '0000-00-00 00:00:00', '', '', '', 'dfg', 'dfgdfgd', 'fgdfgdfg', 'gdfgdf', 'dfgdf', 'gdfg', 'dfgd', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(205, 'gfdgdfgdfgdfdsaf', 'Nt7csRIf6G', 'fgddf@ffdsdfgdfasfas', 'gfdgdfgdfgdfdsaf', 'gd543543543', '2024-04-11', '', '0000-00-00 00:00:00', '', '', '', 'dfgfdafdsafdas', 'dfgdfgd', 'fgdfgdfg', 'gdfgdf', 'dfgdf', 'gdfg', 'dfgd', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(206, 'fdsfdsf', 'KLxZF9q4WT', 'dsadafds@gfrgregr', 'fdsfdsf', '4324324', '2024-04-20', '', '0000-00-00 00:00:00', '', '', '', 'fdsfds', 'fds', 'fds', 'sdfsd', 'fdsf', 'fsd', 'fdsfdfs', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(208, 'fds', 'KBcj3wKqxm', 'dsadafds@gfrgregrdffdsdf', 'fds', '4324324', '2024-04-20', '', '0000-00-00 00:00:00', '', '', '', 'fdsfdsf', 'fds', 'fdssfd', 'sdfsd', 'fdsf', 'fsdsdf', 'fdsfdfssfddf', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(210, 'fdsfdsaf', 'Irr3LS4zUO', 'dsadafds@gfrgregrdffdsdfafdasfdsafadsds', 'fdsfdsaf', '4324324', '2024-04-20', '', '0000-00-00 00:00:00', '', '', '', 'fdsfdsf', 'fds', 'fdssfd', 'sdfsd', 'fdsf', 'fsdsdf', 'fdsfdfssfddf', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(213, 'fdsfdsafgdsfg', 'ljR3micrNT', 'dsadafds@gfrgregrdffdsdfafdasfdsafadsggsdfssfg', 'fdsfdsafgdsfg', 'sg', '2024-04-20', '', '0000-00-00 00:00:00', '', '', '', 'fdsfdsf', 'fds', 'fdssfd', 'sdfsd', 'fdsf', 'fsdsdf', 'fdsfdfssfddfdsf', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(214, 'fdsfdsafgdsfgdsaf', 'zfGmMcdm1P', 'dsadafds@gfrgregrdffdsdfafdasfdsafadsggsdfssfgfadsfdas', 'fdsfdsafgdsfgdsaf', 'sg', '2024-04-20', '', '0000-00-00 00:00:00', '', '', '', 'fdsfdsf', 'fds', 'fdssfd', 'sdfsdasfd', 'fdsf', 'fsdsdf', 'fdsfdfssfddfdsf', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(217, 'fdsfdsafgdsfgdsaffdsaf', 'EwpTY4KG3m', 'dsadafds@gfrgregrdffdsdfafdasfdsafadsggsdfssfgfadsfdasfad', 'fdsfdsafgdsfgdsaffdsaf', 'sg', '2024-04-20', '', '0000-00-00 00:00:00', '', '', '', 'fdsfdsffdas', 'fdsfdsfas', 'fdssfd', 'sdfsdasfd', 'fdsf', 'fsdsdffadsfasf', 'fdsfdfssfddfdsf', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(218, 'fdsfdsafgdsfgdsaffdsafdsad', 'zx7amDTu60', 'dsadafds@gfrgregrdffdsdfafdasfdsafadsggsdfssfgfadsfdasfadds', 'fdsfdsafgdsfgdsaffdsafdsad', 'sg', '2024-04-20', '', '0000-00-00 00:00:00', '', '', '', 'fdsfdsffdasdsa', 'fdsfdsfasd', 'fdssfddsa', 'sdfsdasfdd', 'fdsfdas', 'fsdsdffadsfasfdsads', 'fdsfdfssfddfdsf', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(220, 'fdsfdsafgdsfgdsaffdsafdsaddsad', 'cCfG401loI', 'dsadafds@gfrgregrdffdsdfafdasfdsafadsggsdfssfgfadsfdasfaddsdsadsa', 'fdsfdsafgdsfgdsaffdsafdsaddsad', 'sg', '2024-04-20', '', '0000-00-00 00:00:00', '', '', '', 'fdsfdsffdasdsada', 'fdsfdsfasd', 'fdssfddsa', 'sdfsdasfdd', 'fdsfdas', 'fsdsdffadsfasfdsads', 'fdsfdfssfddfdsf', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(221, 'fdsfdsafgdsfgdsaffdsafdsaddsaddsad', 'ItazCyF3Kk', 'dsadafds@gfrgregrdffdsdfafdasfdsafadsggsdfssfgfadsfdasfaddsdsdsadsadadsa', 'fdsfdsafgdsfgdsaffdsafdsaddsaddsad', 'sg', '2024-04-20', '', '0000-00-00 00:00:00', '', '', '', 'fdsfdsffdasdsada', 'fdsfdsfasd', 'fdssfddsa', 'sdfsdasfdd', 'fdsfdas', 'fsdsdffadsfasfdsads', 'fdsfdfssfddfdsf', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(222, 'fdsfdsafgdsfgdsaffdsafdsaddsaddsadgfsdg', 'RuFfifQjXY', 'dsadafds@gfrgregrdffdsdfafdasfdsafadsggsdfssfgfadsfdagsdfgsdgsfaddsdsdsadsadadsa', 'fdsfdsafgdsfgdsaffdsafdsaddsaddsadgfsdg', 'sg', '2024-04-20', '', '0000-00-00 00:00:00', '', '', '', 'fdsfdsffdasdsada', 'fdsfdsfasd', 'fdssfddsa', 'sdfsdasfdd', 'fdsfdas', 'fsdsdffadsfasfdsads', 'fdsfdfssfddfdsf', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(223, 'fdsfdsafgdsfgdsaffdsafdsaddsaddsadgfsdgdsad', '0HIAQrpzbt', 'dsadafds@gfrgregrdffdsdfafdasfdsafadsggsdfssfgdsadsadfadsfdagsdfgsdgsfaddsdsdsadsadadsa', 'fdsfdsafgdsfgdsaffdsafdsaddsaddsadgfsdgdsad', 'sg', '2024-04-20', '', '0000-00-00 00:00:00', '', '', '', 'fdsfdsffdasdsada', 'fdsfdsfasd', 'fdssfddsa', 'sdfsdasfdd', 'fdsfdas', 'fsdsdffadsfasfdsads', 'fdsfdfssfddfdsf', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(224, 'fdsfdsafgdsfgdsaffdsafdsaddsaddsadgfsdgdsadtrwet', 'RhdPiWPssq', 'dsadafds@gfrgregrdffdsdfafdasfdsafadsggsdfssfgdstrwtradsadfadsfdagsdfgsdgsfaddsdsdsadsadadsa', 'fdsfdsafgdsfgdsaffdsafdsaddsaddsadgfsdgdsadtrwet', 'sg', '2024-04-20', '', '0000-00-00 00:00:00', '', '', '', 'fdsfdsffdasdsada', 'fdsfdsfasd', 'fdssfddsa', 'sdfsdasfdd', 'fdsfdas', 'fsdsdffadsfasfdsads', 'fdsfdfssfddfdsf', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(226, 'gsgsdfgtr5465465645', 'UAdy3X43RJ', 'yteh@gfhh', 'gsgsdfgtr5465465645', 'hgfhytrytrt', '2024-04-21', '', '0000-00-00 00:00:00', '', '', '', 'tr', 'gegtrg', 'rteg', 'ey', 'etgte', 'teyte', 'yte', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(227, 'gsgsdfgtr5465465645gdf', 'BEjMDdRpol', 'yteh@gfhhgfdgs', 'gsgsdfgtr5465465645gdf', 'hgfhytrytrt', '2024-04-21', '', '0000-00-00 00:00:00', '', '', '', 'tr', 'gegtrg', 'rteg', 'ey', 'etgte', 'teyte', 'yte', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(228, 'gsgsdfgtr5465465645gdffdsafd', 'eGBv8Rk7s8', 'yteh@gfhhgfdgsfdas', 'gsgsdfgtr5465465645gdffdsafd', 'hgfhytrytrt', '2024-04-21', '', '0000-00-00 00:00:00', '', '', '', 'tr', 'gegtrg', 'rteg', 'ey', 'etgte', 'teyte', 'yte', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(229, 'gsgsdfgtr5465465645gdffdsafdrewqrqwe', '1Od4iLJQbH', 'yteh@gfhhgfdgsfdasrqer', 'gsgsdfgtr5465465645gdffdsafdrewqrqwe', 'hgfhytrytrt', '2024-04-21', '', '0000-00-00 00:00:00', '', '', '', 'tr', 'gegtrg', 'rteg', 'ey', 'etgte', 'teyte', 'yte', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(235, 'gsgsdfgtr5465465645gdffdsafdrewqrqwetgret', 'fUPnjjSgOD', 'yteh@gfhhgfdgsfdasrqertertre', 'gsgsdfgtr5465465645gdffdsafdrewqrqwetgret', 'hgfhytrytrt', '2024-04-21', '', '0000-00-00 00:00:00', '', '', '', 'tr', 'gegtrg', 'rteg', 'ey', 'etgte', 'teytetre', 'yte', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(236, 'gsgsdfgtr5465465645gdffdsafdrewqrqwetgretgfh', 'LskIFRewZM', 'yteh@gfhhgfdgsfdasrqertertrehfdh', 'gsgsdfgtr5465465645gdffdsafdrewqrqwetgretgfh', 'hgfhytrytrt', '2024-04-21', '', '0000-00-00 00:00:00', '', '', '', 'tr', 'gegtrg', 'rteg', 'ey', 'etgte', 'teytetre', 'yte', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(237, 'gsgsdfgtr5465465645gdffdsafdrewqrqwetgretgfhgf', 'wHasQTIbq6', 'yteh@gfhhgfdgsfdasrqertertrehfdhgf', 'gsgsdfgtr5465465645gdffdsafdrewqrqwetgretgfhgf', 'hgfhytrytrt', '2024-04-21', '', '0000-00-00 00:00:00', '', '', '', 'tr', 'gegtrg', 'rteg', 'ey', 'etgte', 'teytetre', 'yte', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(239, 'gs542', '9ZWWjsC3Jl', 'yteh@gfhhgfdgsfdasrqertertrehfdhgfjytjt', 'gs542', 'hgfhytrytrt', '2024-04-21', '', '0000-00-00 00:00:00', '', '', '', 'tr', 'gegtrg', 'rteg', 'ey', 'etgte', 'teytetre', 'yte', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(241, 'Maslas ssss', 'rZzKknXZ1K', 'yteh@gfhhgfdgsfdasrqertertrehfdhgfjytjt65', 'Maslas ssss', 'hgfhytrytrt', '2024-04-21', '', '0000-00-00 00:00:00', '', '', '', 'tr', 'gegtrg', 'rteg', 'ey', 'etgte', 'teytetre', 'yte', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(242, 'fd44', 'JS2QRyKa8e', 'gdf@ght', 'fd44', '5345435', '2024-04-05', '', '0000-00-00 00:00:00', '', '', '', '5t4', 'tr', 'fdgdf', 'fgdf', 'g', 'dfgg', 'gdfg', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(243, 'fd44dsa', 'K0dQsCJEDd', 'gdf@ghtdsa', 'fd44dsa', '5345435', '2024-04-05', '', '0000-00-00 00:00:00', '', '', '', '5t4', 'tr', 'fdgdf', 'fgdf', 'g', 'dfgg', 'gdfg', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(244, 'fd44dsadas', 'JX95JLmwOj', 'gdf@ghtdsads', 'fd44dsadas', '5345435', '2024-04-05', '', '0000-00-00 00:00:00', '', '', '', '5t4', 'tr', 'fdgdf', 'fgdf', 'g', 'dfgg', 'gdfg', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(245, 'fd44dsadasiuy', 'PdPqQ95Wzl', 'gdf@ghtdsadsiuy', 'fd44dsadasiuy', '5345435', '2024-04-05', '', '0000-00-00 00:00:00', '', '', '', '5t4', 'tr', 'fdgdf', 'fgdf', 'g', 'dfgg', 'gdfg', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(247, 'fd44dsadasiuyiuy', 'Xc3wHK7J8K', 'gdf@ghtdsadsiuyiyu', 'fd44dsadasiuyiuy', '5345435', '2024-04-05', '', '0000-00-00 00:00:00', '', '', '', '5t4', 'tr', 'fdgdf', 'fgdf', 'g', 'dfgg', 'gdfg', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(248, 'fd44dsadasiuyiuyyut', 'yTly8dF3fP', 'gdf@ghtdsadsiuyiyuuty', 'fd44dsadasiuyiuyyut', '5345435', '2024-04-05', '', '0000-00-00 00:00:00', '', '', '', '5t4', 'tr', 'fdgdf', 'fgdf', 'g', 'dfgg', 'gdfg', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(256, 'gfsdgfgdsfhfg', 'lVicxEUbLS', 'sdgds@dsfhgdf', 'gfsdgfgdsfhfg', 'fgsdf', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfg', 'dsfgsdg', 'sdfgsdfg', 'g', 'gsdfg', 'sdfgsd', 'gdsfg', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(257, 'gfsdgfgdsfhfgdsa', 'QSR3av5JnB', 'sdgds@dsfhgdfds', 'gfsdgfgdsfhfgdsa', 'fgsdf', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfg', 'dsfgsdg', 'sdfgsdfg', 'g', 'gsdfg', 'sdfgsd', 'gdsfg', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(258, 'gfsdgfgdsfhfgdsadsf', '2fXUpDFzHT', 'sdgds@dsfhgdfdsfds', 'gfsdgfgdsfhfgdsadsf', 'fgsdf', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfg', 'dsfgsdg', 'sdfgsdfg', 'gfds', 'gsdfgdfs', 'sdfgsd', 'gdsfg', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(260, 'gfsdgfgdsfhfgdsadsfgdf', '2qoafwvoVb', 'sdgds@dsfhgdfdsfdsgdf', 'gfsdgfgdsfhfgdsadsfgdf', 'fgsdfgdf', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdf', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdf', 'gsdfgdfsdgfgdf', 'sdfgsdgd', 'gdsfggd', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(261, 'gfsdgfgdsfhfgdsadsfgdfgdf', 'JJEnbttWmj', 'sdgds@dsfhgdfdsfdsgdfgdf', 'gfsdgfgdsfhfgdsadsfgdfgdf', 'fgsdfgdf', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdf', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdf', 'gsdfgdfsdgfgdf', 'sdfgsdgd', 'gdsfggd', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(262, 'gfsdgfgdsfhfgdsadsfgdfgdfds', 'gTlGMlQj8d', 'sdgds@dsfhgdfdsfdsgdfgdfdsds', 'gfsdgfgdsfhfgdsadsfgdfgdfds', 'fgsdfgdf', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdfdsds', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfds', 'gsdfgdfsdgfgdf', 'sdfgsdgdds', 'gdsfggdds', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(263, 'gfsdgfgdsfhfgdsadsfgdfgdfdsdsaoiu', 'Q8lg6SJzcn', 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgf', 'gfsdgfgdsfhfgdsadsfgdfgdfdsdsaoiu', 'fgsdfgdfoui', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdfdsdsdsaoiuoiuo', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiu', 'sdfgsdgddsuioo', 'gdsfggddsiuou', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(264, NULL, NULL, 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgfdsadsadsa', 'gfsdgfgdsfhfgdsadsfgdfgdfdsdsaoiudsa', 'fgsdfgdfoui', '2024-04-10', NULL, '2024-04-23 19:57:26', NULL, NULL, NULL, 'gsdfggdfdsdsdsaoiuoiuodsa', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsa', 'sdfgsdgddsuioodsa', 'gdsfggddsiuouds', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, 'dgdfsfdsgdfdsdsdsaoiuiuoudsa'),
(265, NULL, NULL, 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgfdsadsadsasfdhgrthgtr', '43243t45rtgrt5hyhty', 'fgsdfgdfoui', '2024-04-10', NULL, '2024-04-23 19:58:31', NULL, NULL, NULL, 'gsdfggdfdsdsdsaoiuoiuodsafds', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafds', 'sdfgsdgddsuioodsafds', 'gdsfggddsiuouds', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, 'dgdfsfdsgdfdsdsdsaoiuiuoudsadfs'),
(267, '43243t45rtgrt5hyhtygfdgds', 'konbVkUTbQ', 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgfdsadsadsasfdhgrthgtrgsd', '43243t45rtgrt5hyhtygfdgds', 'fgsdfgdfoui', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdfdsdsdsaoiuoiuodsafdsdg', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafds', 'sdfgsdgddsuioodsafdsgsdf', 'gdsfggddsiuouds', 0, 0, 0, 0, 0, 1, 1, 0, '', '', 0, 0, ''),
(269, '43243t45rtgrt5hyhtygfdgdsdasd', NULL, 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgfdsadsdadsasfdhgrthgtrgsd', '43243t45rtgrt5hyhtygfdgdsdasd', 'fgsdfgdfoui', '2024-04-10', '', '2024-04-23 20:05:01', '', '', '', 'gsdfggdfdsdsdsaoiuoiuodsafdsdgdsa', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafdsdsadsa', 'sdfgsdgddsuioodsafdsgsdfdsa', 'gdsfggddsiuouds', NULL, NULL, NULL, 0, 0, NULL, NULL, 0, NULL, NULL, 0, 0, ''),
(276, '43243t45rtgrt5hyhtygfdgdsdasddsa', NULL, 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgfdsadsdadsasfdhgrthgtrgsddsas', '43243t45rtgrt5hyhtygfdgdsdasddsa', 'fgsdfgdfoui', '2024-04-10', '', '2024-04-23 20:05:44', '', '', '', 'gsdfggdfdsdsdsaoiuoiuodsafdsdgdsa', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafdsdsadsa', 'sdfgsdgddsuioodsafdsgsdfdsa', 'gdsfggddsiuouds', NULL, NULL, NULL, 0, 0, NULL, NULL, 0, NULL, NULL, 0, 0, ''),
(283, '43243t45rtgrt5hyhtygfdgdsdasddsadsa', 'wS9WQeUpGs', 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgfdsadsdadsasfdhgrthgtrgsdddsadsadsasas', '43243t45rtgrt5hyhtygfdgdsdasddsadsa', 'fgsdfgdfoui', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdfdsdsdsaoiuoiuodsafdsdgdsadsad', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafdsdsadsa', 'sdfgsdgddsuioodsafdsgsdfdsa', 'gdsfggddsiuouds', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(284, '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyut', 'TW7WhfdOfS', 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgfdsadsdadsasfutyutydhgrthgtrgsdddsadsadsasas', '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyut', 'fgsdfgdfoui', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdfdsdsdsaoiuoiuodsafdsdgdsadsad', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafdsdsadsa', 'sdfgsdgddsuioodsafdsgsdfdsa', 'gdsfggddsiuouds', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(287, '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyutdsa', 'cJwvth87mK', 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgfdsadsdadsasfutyutdsdsydhgrthgtrgsdddsadsadsasas', '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyutdsa', 'fgsdfgdfoui', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdfdsdsdsaoiuoiuodsafdsdgdsadsaddsa', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafdsdsadsadas', 'sdfgsdgddsuioodsafdsgsdfdsadsa', 'gdsfggddsiuouds', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(288, '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyutdsadsa', 'hFFXoqBvUf', 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgfdsadsdadsasfutyutdsdsyddsahgrthgtrgsdddsadsadsasas', '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyutdsadsa', 'fgsdfgdfoui', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdfdsdsdsaoiuoiuodsafdsdgdsadsaddsadsa', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafdsdsadsadasdsa', 'sdfgsdgddsuioodsafdsgsdfdsadsadsa', 'gdsfggddsiuouds', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(290, '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyutdsadsadsa', 'XojFAmdNsr', 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgfdsadsdadsasfutyutdsadsadsdsyddsahgrthgtrgsdddsadsadsasas', '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyutdsadsadsa', 'fgsdfgdfoui', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdfdsdsdsaoiuoiuodsafdsdgdsadsaddsadsa', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafdsdsadsadasdsa', 'sdfgsdgddsuioodsafdsgsdfdsadsadsa', 'gdsfggddsiuouds', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(291, '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyutdsadsadsdasa', 'AQ3ZxnCGWv', 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgfdsadsdadsadsadsasfutyutdsadsadsdsyddsahgrthgtrgsdddsadsadsasas', '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyutdsadsadsdasa', 'fgsdfgdfoui', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdfdsdsdsaoiuoiuodsafdsdgdsadsaddsadsa', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafdsdsadsadasdsa', 'sdfgsdgddsuioodsafdsgsdfdsadsadsa', 'gdsfggddsiuouds', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(293, '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyutdsadsadsdasadsa', 'SJB94emfCU', 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgfdsadsdaddssadsadsasfutdasyutdsadsadsdsyddsahgrthgtrgsdddsadsadsasas', '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyutdsadsadsdasadsa', 'fgsdfgdfoui', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdfdsdsdsaoiuoiuodsafdsdgdsadsaddsadsa', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafdsdsadsadasdsa', 'sdfgsdgddsuioodsafdsgsdfdsadsadsa', 'gdsfggddsiuouds', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(295, '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyutdsadsadsdfdsasadsa', 'j0byuxX1mg', 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgfdsadsdaddssadsaddsasasfutdasyutdsadsadsdsyddsahgrthgtrgsdddsadsadsasas', '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyutdsadsadsdfdsasadsa', 'fgsdfgdfoui', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdfdsdsdsaoiuoiuodsafdsdgdsadsaddsadsadsa', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafdsdsadsadasdsa', 'sdfgsdgddsuioodsafdsgsdfdsadsadsa', 'gdsfggddsiuouds', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(297, '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyutdsadsadsadsadsdfdsasadsa', 'o0bi84nbOd', 'sdgds@dsfhgdfdsfdsgdfgdfdsdsihgfdsadsdaddssaddsadsaddsasasfutdasyutdsadsadsdsyddsahgrthgtrgsdddsadsadsasas', '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutyutdsadsadsadsadsdfdsasadsa', 'fgsdfgdfoui', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdfdsdsdsaoiuoiuodsafdsdgdsadsaddsadsadsa', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafdsdsadsadasdsa', 'sdfgsdgddsuioodsafdsgsdfdsadsadsa', 'gdsfggddsiuouds', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(299, '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutydsutdsadsadsadsadsdfdsasadsa', 'vDKG5GGZKj', 'sdgds@dsfhgdfdsfdsgdfgdfdsdsidshgfdsadsdaddssaddsadsaddsasasfutdasyutdsadsadsdsyddsahgrthgtrgsdddsadsadsasas', '43243t45rtgrt5hyhtygfdgdsdasddsadsauytutydsutdsadsadsadsadsdfdsasadsa', 'fgsdfgdfoui', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdfdsdsdsaoiuoiuodsafdsdgdsadsaddsadsadsa', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafdsdsadsadasdsa', 'sdfgsdgddsuioodsafdsgsdfdsadsadsa', 'gdsfggddsiuouds', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(300, '43243t45rtgrt5hyhtygfdgdsdasddsadsaddsauytutydsutdsdsaadsadsadsadsdfdsasadsa', 'gvRCwlGrgY', 'sdgds@dsfhgdfdsfdsgdfgdfdsdsidshgfdsadssadaddssadsaddsadsaddsasasfutdasyutdsadsadsdsyddsahgrthgtrgsdddsadsadsasas', '43243t45rtgrt5hyhtygfdgdsdasddsadsaddsauytutydsutdsdsaadsadsadsadsdfdsasadsa', 'fgsdfgdfoui', '2024-04-10', '', '0000-00-00 00:00:00', '', '', '', 'gsdfggdfdsdsdsaoiuoiuodsafdsdgdsadsaddsadsadsa', 'dsfgsdggdf', 'sdfgsdfggd', 'gfdsgdfdso', 'gsdfgdfsdgfgdfoiudsafdsdsadsadasdsa', 'sdfgsdgddsuioodsafdsgsdfdsadsadsa', 'gdsfggddsiuouds', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(301, 'muala', '67lED5Mt9w', '1ull@gddsd', 'muala', '3213213', '2024-04-05', '', '0000-00-00 00:00:00', '', '', '', '32', '32', '21', '21', '21', '21', '21213', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(302, 'kjebbb', 'oRt3h53Xqw', 'kleeekk@DIESZZ', 'kjebbb', '4323', '2024-04-08', '', '0000-00-00 00:00:00', '', '', '', '32', '32', '32', '3232', '3232', '4324', '321', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(303, '5gggvv', 'JTuevFY56T', 'gd@xdff', '5gggvv', '54543', '2024-04-04', '', '0000-00-00 00:00:00', '', '', '', 'gdf', 'gdf', 'gfd', 't54', 'gfd', 'gdf', 'gfd', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(304, '5gggvvdsds', 'iCqx94xjHp', 'gd@xdffdsds', '5gggvvdsds', '54543', '2024-04-04', '', '0000-00-00 00:00:00', '', '', '', 'gdf', 'gdf', 'gfd', 't54', 'gfd', 'gdf', 'gfd', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(306, '5gggvvdsdsdsa', 'TNQKsJ7DRc', 'gd@xdffdsdsds', '5gggvvdsdsdsa', '54543', '2024-04-04', '', '0000-00-00 00:00:00', '', '', '', 'gdf', 'gdf', 'gfd', 't54', 'gfd', 'gdf', 'gfd', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, ''),
(307, 'uyrtu', 'aydDSWeoY6', 'uy@yhyyu', 'uyrtu', '54356546', '2024-04-04', '', '0000-00-00 00:00:00', '', '', '', 'yrtu', 'rytur', 'uryt', 'urt', 'ur', 'uru', 'ur', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, '');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `user_role`
--

CREATE TABLE `user_role` (
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_role`
--

INSERT INTO `user_role` (`user_id`, `role_id`, `created_at`, `updated_at`) VALUES
(0, 0, '2024-04-23 21:05:15', '2024-04-23 21:05:15'),
(257, 0, '2024-04-23 18:32:24', '2024-04-23 18:32:24'),
(258, 0, '2024-04-23 18:32:46', '2024-04-23 18:32:46'),
(260, 0, '2024-04-23 18:35:38', '2024-04-23 18:35:38'),
(261, 0, '2024-04-23 19:21:25', '2024-04-23 19:21:25'),
(262, 0, '2024-04-23 19:33:33', '2024-04-23 19:33:33'),
(263, 0, '2024-04-23 19:52:08', '2024-04-23 19:52:08'),
(264, 0, '2024-04-23 19:57:26', '2024-04-23 19:57:26'),
(265, 0, '2024-04-23 19:58:31', '2024-04-23 19:58:31'),
(267, 0, '2024-04-23 20:00:35', '2024-04-23 20:00:35'),
(276, 0, '2024-04-23 20:05:44', '2024-04-23 20:05:44'),
(283, 0, '2024-04-23 20:06:12', '2024-04-23 20:06:12'),
(284, 0, '2024-04-23 20:36:14', '2024-04-23 20:36:14'),
(287, 0, '2024-04-23 20:38:40', '2024-04-23 20:38:40'),
(288, 0, '2024-04-23 20:45:22', '2024-04-23 20:45:22'),
(290, 0, '2024-04-23 20:47:56', '2024-04-23 20:47:56'),
(291, 0, '2024-04-23 20:56:48', '2024-04-23 20:56:48'),
(293, 0, '2024-04-23 21:00:42', '2024-04-23 21:00:42'),
(295, 0, '2024-04-23 21:02:01', '2024-04-23 21:02:01'),
(297, 0, '2024-04-23 21:03:26', '2024-04-23 21:03:26'),
(299, 0, '2024-04-23 21:05:09', '2024-04-23 21:05:09'),
(300, 0, '2024-04-23 21:05:36', '2024-04-23 21:05:36'),
(301, 0, '2024-04-24 09:38:10', '2024-04-24 09:38:10'),
(302, 0, '2024-04-24 09:57:08', '2024-04-24 09:57:08'),
(303, 0, '2024-04-24 10:01:10', '2024-04-24 10:01:10'),
(304, 0, '2024-04-24 10:03:43', '2024-04-24 10:03:43'),
(306, 0, '2024-04-24 10:05:10', '2024-04-24 10:05:10'),
(307, 0, '2024-04-24 11:13:07', '2024-04-24 11:13:07');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `administrators`
--
ALTER TABLE `administrators`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `firmy`
--
ALTER TABLE `firmy`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_firmy_user_id` (`user_id`),
  ADD KEY `firmy_ibfk_1` (`firmy_user_id`);

--
-- Indeksy dla tabeli `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`instructor_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `instruktor`
--
ALTER TABLE `instruktor`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_instruktor_user_id` (`user_id`),
  ADD KEY `user_id` (`instruktor_user_id`);

--
-- Indeksy dla tabeli `judges`
--
ALTER TABLE `judges`
  ADD PRIMARY KEY (`judge_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `krajfirmy`
--
ALTER TABLE `krajfirmy`
  ADD PRIMARY KEY (`id`);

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
-- Indeksy dla tabeli `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `sedzia`
--
ALTER TABLE `sedzia`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_sedzia_user_id` (`user_id`),
  ADD KEY `user_id` (`sedzia_user_id`);

--
-- Indeksy dla tabeli `ulica`
--
ALTER TABLE `ulica`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeksy dla tabeli `user_role`
--
ALTER TABLE `user_role`
  ADD PRIMARY KEY (`user_id`,`role_id`),
  ADD UNIQUE KEY `unique_user_role` (`user_id`,`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `administrators`
--
ALTER TABLE `administrators`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `firmy`
--
ALTER TABLE `firmy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `instructor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `instruktor`
--
ALTER TABLE `instruktor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `judges`
--
ALTER TABLE `judges`
  MODIFY `judge_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `krajfirmy`
--
ALTER TABLE `krajfirmy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `licenses`
--
ALTER TABLE `licenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `login_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `owners`
--
ALTER TABLE `owners`
  MODIFY `owner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `patents`
--
ALTER TABLE `patents`
  MODIFY `patent_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sedzia`
--
ALTER TABLE `sedzia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `ulica`
--
ALTER TABLE `ulica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=308;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`),
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `firmy`
--
ALTER TABLE `firmy`
  ADD CONSTRAINT `firmy_ibfk_1` FOREIGN KEY (`firmy_user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `instructors`
--
ALTER TABLE `instructors`
  ADD CONSTRAINT `instructors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `instruktor`
--
ALTER TABLE `instruktor`
  ADD CONSTRAINT `instruktor_ibfk_1` FOREIGN KEY (`instruktor_user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `instruktor_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user_role` (`user_id`);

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

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `sedzia`
--
ALTER TABLE `sedzia`
  ADD CONSTRAINT `sedzia_ibfk_1` FOREIGN KEY (`sedzia_user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `sedzia_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user_role` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
