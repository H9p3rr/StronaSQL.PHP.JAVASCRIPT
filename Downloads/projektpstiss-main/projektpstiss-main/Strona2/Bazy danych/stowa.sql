-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Czas generowania: 09 Kwi 2024, 16:27
-- Wersja serwera: 10.4.27-MariaDB
-- Wersja PHP: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Baza danych: `stowa`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `członkowie`
--

CREATE TABLE `członkowie` (
  `ID` int(11) NOT NULL,
  `Imię` varchar(50) DEFAULT NULL,
  `Nazwisko` varchar(50) DEFAULT NULL,
  `Data_urodzenia` date DEFAULT NULL,
  `Adres` varchar(100) DEFAULT NULL,
  `Numer_telefonu` varchar(20) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Data_dołączenia` date DEFAULT NULL,
  `Status` enum('Aktywny','Nieaktywny','Zawieszony') DEFAULT 'Aktywny',
  `Rola` enum('Właściciel','Instruktor','Właściciel_i_Instruktor') DEFAULT 'Właściciel'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `dostępni_instruktorzy`
--

CREATE TABLE `dostępni_instruktorzy` (
  `ID` int(11) NOT NULL,
  `ID_instruktora` int(11) DEFAULT NULL,
  `Data` date DEFAULT NULL,
  `Czy_dostępny` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `instruktorzy`
--

CREATE TABLE `instruktorzy` (
  `ID` int(11) NOT NULL,
  `ID_członka` int(11) DEFAULT NULL,
  `Poziom_doświadczenia` varchar(100) DEFAULT NULL,
  `Certyfikaty_instruktorskie` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `płatności`
--

CREATE TABLE `płatności` (
  `ID` int(11) NOT NULL,
  `ID_członka` int(11) DEFAULT NULL,
  `Data_płatności` date DEFAULT NULL,
  `Kwota` decimal(10,2) DEFAULT NULL,
  `Rodzaj` enum('Składka_miesięczna','Opłata_kursowa') DEFAULT 'Składka_miesięczna'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `właściciele`
--

CREATE TABLE `właściciele` (
  `ID` int(11) NOT NULL,
  `ID_członka` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `członkowie`
--
ALTER TABLE `członkowie`
  ADD PRIMARY KEY (`ID`);

--
-- Indeksy dla tabeli `dostępni_instruktorzy`
--
ALTER TABLE `dostępni_instruktorzy`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `ID_instruktora` (`ID_instruktora`);

--
-- Indeksy dla tabeli `instruktorzy`
--
ALTER TABLE `instruktorzy`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `ID_członka` (`ID_członka`);

--
-- Indeksy dla tabeli `płatności`
--
ALTER TABLE `płatności`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `ID_członka` (`ID_członka`);

--
-- Indeksy dla tabeli `właściciele`
--
ALTER TABLE `właściciele`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `ID_członka` (`ID_członka`);

--
-- AUTO_INCREMENT dla zrzuconych tabel
--

--
-- AUTO_INCREMENT dla tabeli `członkowie`
--
ALTER TABLE `członkowie`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT dla tabeli `dostępni_instruktorzy`
--
ALTER TABLE `dostępni_instruktorzy`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT dla tabeli `instruktorzy`
--
ALTER TABLE `instruktorzy`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT dla tabeli `płatności`
--
ALTER TABLE `płatności`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT dla tabeli `właściciele`
--
ALTER TABLE `właściciele`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ograniczenia dla zrzutów tabel
--

--
-- Ograniczenia dla tabeli `dostępni_instruktorzy`
--
ALTER TABLE `dostępni_instruktorzy`
  ADD CONSTRAINT `dostępni_instruktorzy_ibfk_1` FOREIGN KEY (`ID_instruktora`) REFERENCES `instruktorzy` (`ID`);

--
-- Ograniczenia dla tabeli `instruktorzy`
--
ALTER TABLE `instruktorzy`
  ADD CONSTRAINT `instruktorzy_ibfk_1` FOREIGN KEY (`ID_członka`) REFERENCES `członkowie` (`ID`);

--
-- Ograniczenia dla tabeli `płatności`
--
ALTER TABLE `płatności`
  ADD CONSTRAINT `płatności_ibfk_1` FOREIGN KEY (`ID_członka`) REFERENCES `członkowie` (`ID`);

--
-- Ograniczenia dla tabeli `właściciele`
--
ALTER TABLE `właściciele`
  ADD CONSTRAINT `właściciele_ibfk_1` FOREIGN KEY (`ID_członka`) REFERENCES `członkowie` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
