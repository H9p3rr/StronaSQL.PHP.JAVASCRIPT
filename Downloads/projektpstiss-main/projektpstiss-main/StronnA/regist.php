<?php
session_start();
include 'conn.php';

// Połączenie z bazą danych
$conn = new mysqli($servername, $username, $password, $dbname);

// Funkcja do generowania losowego hasła
function generateRandomPassword($length = 10) {
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $password = '';
    $max = strlen($characters) - 1;
    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[rand(0, $max)];
    }
    return $password;
}

// Funkcja rejestracji użytkownika
function registerUser($username, $password, $email, $pesel, $date_of_birth, $country, $address_street, $address_house_number, $address_apartment_number, $address_postal_code, $address_city, $address_province, $phone_number, $imie, $nazwisko, $conn) {
    $sql = "INSERT INTO users (username, password, email, pesel, date_of_birth, country, address_street, address_house_number, address_apartment_number, address_postal_code, address_city, address_province, phone_number, imie, nazwisko) 
    VALUES ('$username', '$password', '$email', '$pesel', '$date_of_birth', '$country', '$address_street', '$address_house_number', '$address_apartment_number', '$address_postal_code', '$address_city', '$address_province', '$phone_number', '$imie', '$nazwisko')";
    if ($conn->query($sql) === TRUE) {
        return $conn->insert_id;
    } else {
        return false;
    }
}

// Funkcja dodająca dane instruktora
function addInstructorData($userId, $rodzaj_licencji_instruktorskiej, $numer_licencji, $ktory_wydal, $conn) {
    // Sprawdzamy każde pole oddzielnie i jeżeli jest puste, przypisujemy mu wartość NULL
    $numer_licencji = empty($numer_licencji) ? 'NULL' : "'" . $conn->real_escape_string($numer_licencji) . "'";
    $ktory_wydal = empty($ktory_wydal) ? 'NULL' : "'" . $conn->real_escape_string($ktory_wydal) . "'";

    $sql = "INSERT INTO instruktor (user_id, rodzaj_licencji_instruktorskiej, numer_licencji, ktory_wydal) VALUES ('$userId', '$rodzaj_licencji_instruktorskiej', $numer_licencji, $ktory_wydal)";
    return $conn->query($sql);
}

// Funkcja dodająca dane sędziego
function addJudgeData($userId, $nr_licencji_sedziowskiej, $stopien, $rok_wydania, $conn) {
    // Sprawdzamy każde pole oddzielnie i jeżeli jest puste, przypisujemy mu wartość NULL
    $nr_licencji_sedziowskiej = empty($nr_licencji_sedziowskiej) ? 'NULL' : "'" . $conn->real_escape_string($nr_licencji_sedziowskiej) . "'";
    $stopien = empty($stopien) ? 'NULL' : "'" . $conn->real_escape_string($stopien) . "'";
    $rok_wydania = empty($rok_wydania) ? 'NULL' : "'" . $conn->real_escape_string($rok_wydania) . "'";

    $sql = "INSERT INTO sedzia (user_id, nr_licencji_sedziowskiej, stopien, rok_wydania) VALUES ('$userId', $nr_licencji_sedziowskiej, $stopien, $rok_wydania)";
    return $conn->query($sql);
}

// Funkcja dodająca dane firmy
function addCompanyData($userId, $nazwa_firmy, $nip_krs, $kraj_firmy, $miejscowosc_firmy, $ulica_firmy, $nr_domu_firmy, $nr_lokalu_firmy, $wojewodztwo_firmy, $kod_pocztowy_firmy, $info_o_strzelnicy, $conn) {
    // Sprawdzamy każde pole oddzielnie i jeżeli jest puste, przypisujemy mu wartość NULL
    $nr_lokalu_firmy = empty($nr_lokalu_firmy) ? 'NULL' : "'" . $conn->real_escape_string($nr_lokalu_firmy) . "'";
    $info_o_strzelnicy = empty($info_o_strzelnicy) ? 'NULL' : "'" . $conn->real_escape_string($info_o_strzelnicy) . "'";

    $sql = "INSERT INTO firmy (user_id, nazwa_firmy, nip_krs, kraj_firmy, miejscowosc_firmy, ulica_firmy, nr_domu_firmy, nr_lokalu_firmy, wojewodztwo_firmy, kod_pocztowy_firmy, info_o_strzelnicy) VALUES ('$userId', '$nazwa_firmy', '$nip_krs', '$kraj_firmy', '$miejscowosc_firmy', '$ulica_firmy', '$nr_domu_firmy', $nr_lokalu_firmy, '$wojewodztwo_firmy', '$kod_pocztowy_firmy', $info_o_strzelnicy)";
    return $conn->query($sql);
}

// Sprawdzenie czy formularz został przesłany i czy istnieją dane
if (isset($_POST['register']) && !empty($_POST['imie']) && !empty($_POST['nazwisko']) && !empty($_POST['email']) && !empty($_POST['pesel']) && !empty($_POST['date_of_birth']) && !empty($_POST['country']) && !empty($_POST['address_street']) && !empty($_POST['address_house_number']) && !empty($_POST['address_postal_code']) && !empty($_POST['address_city']) && !empty($_POST['address_province']) && !empty($_POST['phone_number'])) {
    // Dane z formularza
    $username = $_POST['imie'] . $_POST['nazwisko']; // Używamy imienia i nazwiska do generowania username
    $password = generateRandomPassword();
    $email = $_POST['email'];
    $pesel = $_POST['pesel'];
    $date_of_birth = $_POST['date_of_birth'];
    $country = $_POST['country'];
    $address_street = $_POST['address_street'];
    $address_house_number = $_POST['address_house_number'];
    $address_apartment_number = isset($_POST['address_apartment_number']) ? $_POST['address_apartment_number'] : '';
    $address_postal_code = $_POST['address_postal_code'];
    $address_city = $_POST['address_city'];
    $address_province = $_POST['address_province'];
    $phone_number = $_POST['phone_number'];
    $imie = $_POST['imie'];
    $nazwisko = $_POST['nazwisko'];

    // Rejestracja użytkownika
    $userId = registerUser($username, $password, $email, $pesel, $date_of_birth, $country, $address_street, $address_house_number, $address_apartment_number, $address_postal_code, $address_city, $address_province, $phone_number, $imie, $nazwisko, $conn);

    if ($userId !== false) {
        echo "Konto zostało utworzone. Oczekuje na potwierdzenie przez administratora.";

        // Sprawdzamy czy instruktor
        if (isset($_POST['rodzaj_licencji_instruktorskiej']) && isset($_POST['numer_licencji']) && isset($_POST['ktory_wydal'])) {
            $rodzaj_licencji_instruktorskiej = $_POST['rodzaj_licencji_instruktorskiej'];
            $numer_licencji = $_POST['numer_licencji'];
            $ktory_wydal = $_POST['ktory_wydal'];
            addInstructorData($userId, $rodzaj_licencji_instruktorskiej, $numer_licencji, $ktory_wydal, $conn);
        }

        // Sprawdzamy czy sędzia
        if (isset($_POST['nr_licencji_sedziowskiej']) && isset($_POST['stopien']) && isset($_POST['rok_wydania'])) {
            $nr_licencji_sedziowskiej = $_POST['nr_licencji_sedziowskiej'];
            $stopien = $_POST['stopien'];
            $rok_wydania = $_POST['rok_wydania'];
            addJudgeData($userId, $nr_licencji_sedziowskiej, $stopien, $rok_wydania, $conn);
        }

        // Sprawdzamy czy firma
        if (isset($_POST['nazwa_firmy']) && isset($_POST['nip_krs']) && isset($_POST['kraj_firmy']) && isset($_POST['miejscowosc_firmy']) && isset($_POST['ulica_firmy']) && isset($_POST['nr_domu_firmy']) && isset($_POST['nr_lokalu_firmy']) && isset($_POST['wojewodztwo_firmy']) && isset($_POST['kod_pocztowy_firmy'])) {
            $nazwa_firmy = $_POST['nazwa_firmy'];
            $nip_krs = $_POST['nip_krs'];
            $kraj_firmy = $_POST['kraj_firmy'];
            $miejscowosc_firmy = $_POST['miejscowosc_firmy'];
            $ulica_firmy = $_POST['ulica_firmy'];
            $nr_domu_firmy = $_POST['nr_domu_firmy'];
            $nr_lokalu_firmy = $_POST['nr_lokalu_firmy'];
            $wojewodztwo_firmy = $_POST['wojewodztwo_firmy'];
            $kod_pocztowy_firmy = $_POST['kod_pocztowy_firmy'];
            $info_o_strzelnicy = isset($_POST['info_o_strzelnicy']) ? $_POST['info_o_strzelnicy'] : '';
            addCompanyData($userId, $nazwa_firmy, $nip_krs, $kraj_firmy, $miejscowosc_firmy, $ulica_firmy, $nr_domu_firmy, $nr_lokalu_firmy, $wojewodztwo_firmy, $kod_pocztowy_firmy, $info_o_strzelnicy, $conn);
        }
    } else {
        echo "Wystąpił problem podczas rejestracji użytkownika.";
    }
} else {
    echo "Wypełnij wszystkie wymagane pola.";
}
?>
