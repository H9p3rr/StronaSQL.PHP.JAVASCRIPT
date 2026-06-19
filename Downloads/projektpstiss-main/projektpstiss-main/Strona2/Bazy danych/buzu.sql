-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 22, 2024 at 07:34 PM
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
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `infoostrzelnicy`
--

CREATE TABLE `infoostrzelnicy` (
  `id` int(11) NOT NULL,
  `info_o_strzelnicy` text DEFAULT NULL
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
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Struktura tabeli dla tabeli `kodpocztowyfirmy`
--

CREATE TABLE `kodpocztowyfirmy` (
  `id` int(11) NOT NULL,
  `kod_pocztowy_firmy` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Struktura tabeli dla tabeli `miejscowoscfirmy`
--

CREATE TABLE `miejscowoscfirmy` (
  `id` int(11) NOT NULL,
  `miejscowosc_firmy` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `nazwafirmy`
--

CREATE TABLE `nazwafirmy` (
  `id` int(11) NOT NULL,
  `nazwa_firmy` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `nipkrs`
--

CREATE TABLE `nipkrs` (
  `id` int(11) NOT NULL,
  `nip_krs` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `nrdomufirmy`
--

CREATE TABLE `nrdomufirmy` (
  `id` int(11) NOT NULL,
  `nr_domu_firmy` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `nrlokalufirmy`
--

CREATE TABLE `nrlokalufirmy` (
  `id` int(11) NOT NULL,
  `nr_lokalu_firmy` varchar(255) NOT NULL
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
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(109, 'fdsfdsad', 'tMnKJ54zsE', 'fsddasd', 'fdsfdsad', 'fsdfdssadas', '2024-04-05', '', '0000-00-00 00:00:00', '', '', '', 'dfsdasd', 'fsdfasdas', 'sdfdasd', '765756756d', 'sdsadsa', 'fsdasdas', 'fsdsa', 0, 0, 0, 0, 0, 0, 0, 0, '', '', 0, 0, '');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `wojewodztwofirmy`
--

CREATE TABLE `wojewodztwofirmy` (
  `id` int(11) NOT NULL,
  `wojewodztwo_firmy` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  ADD KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `infoostrzelnicy`
--
ALTER TABLE `infoostrzelnicy`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `judges`
--
ALTER TABLE `judges`
  ADD PRIMARY KEY (`judge_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `kodpocztowyfirmy`
--
ALTER TABLE `kodpocztowyfirmy`
  ADD PRIMARY KEY (`id`);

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
-- Indeksy dla tabeli `miejscowoscfirmy`
--
ALTER TABLE `miejscowoscfirmy`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `nazwafirmy`
--
ALTER TABLE `nazwafirmy`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `nipkrs`
--
ALTER TABLE `nipkrs`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `nrdomufirmy`
--
ALTER TABLE `nrdomufirmy`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `nrlokalufirmy`
--
ALTER TABLE `nrlokalufirmy`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `user_id` (`user_id`);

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
-- Indeksy dla tabeli `wojewodztwofirmy`
--
ALTER TABLE `wojewodztwofirmy`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `infoostrzelnicy`
--
ALTER TABLE `infoostrzelnicy`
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `judges`
--
ALTER TABLE `judges`
  MODIFY `judge_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `kodpocztowyfirmy`
--
ALTER TABLE `kodpocztowyfirmy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT for table `miejscowoscfirmy`
--
ALTER TABLE `miejscowoscfirmy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nazwafirmy`
--
ALTER TABLE `nazwafirmy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nipkrs`
--
ALTER TABLE `nipkrs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nrdomufirmy`
--
ALTER TABLE `nrdomufirmy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nrlokalufirmy`
--
ALTER TABLE `nrlokalufirmy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ulica`
--
ALTER TABLE `ulica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT for table `wojewodztwofirmy`
--
ALTER TABLE `wojewodztwofirmy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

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
  ADD CONSTRAINT `firmy_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `instructors`
--
ALTER TABLE `instructors`
  ADD CONSTRAINT `instructors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `instruktor`
--
ALTER TABLE `instruktor`
  ADD CONSTRAINT `instruktor_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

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
  ADD CONSTRAINT `sedzia_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
