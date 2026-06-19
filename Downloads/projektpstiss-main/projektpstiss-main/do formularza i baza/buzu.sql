-- Tworzenie bazy danych
CREATE DATABASE IF NOT EXISTS myDB;
USE myDB;

-- Tworzenie tabeli użytkowników
CREATE TABLE IF NOT EXISTS Users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) UNIQUE,
    password VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    full_name VARCHAR(255),
    pesel VARCHAR(11),
    date_of_birth DATE,
    parent_names VARCHAR(255),
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    identity_document_number VARCHAR(255),
    birth_place VARCHAR(255),
    education VARCHAR(255),
    address_street VARCHAR(255),
    address_house_number VARCHAR(10),
    address_apartment_number VARCHAR(10),
    address_postal_code VARCHAR(10),
    address_city VARCHAR(255),
    address_province VARCHAR(255),
    phone_number VARCHAR(15),
    image_consent BOOLEAN,
    email_consent BOOLEAN,
    data_processing_consent BOOLEAN,
    patent BOOLEAN,
    license BOOLEAN,
    instructor BOOLEAN,
    judge BOOLEAN
);

-- Tworzenie tabeli logowania
CREATE TABLE IF NOT EXISTS Login (
    login_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    login_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    logout_time TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(user_id)
);

-- Tworzenie tabeli instruktorów
CREATE TABLE IF NOT EXISTS Instructors (
    instructor_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE,
    availability_start DATETIME,
    availability_end DATETIME,
    FOREIGN KEY (user_id) REFERENCES Users(user_id)
);
