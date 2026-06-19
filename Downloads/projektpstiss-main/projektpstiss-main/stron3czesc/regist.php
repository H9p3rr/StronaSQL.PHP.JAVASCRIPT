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
function registerUser($username, $password, $email, $full_name, $pesel, $date_of_birth, $parent_names, $identity_document_number, $birth_place, $education, $address_street, $address_house_number, $address_apartment_number, $address_postal_code, $address_city, $address_province, $phone_number, $image_consent, $email_consent, $data_processing_consent, $patent, $license, $instructor, $judge, $activation_code, $attachment, $confirmed_by_admin, $account_status, $registration_date, $conn) {
    $sql = "INSERT INTO users (username, password, email, full_name, pesel, date_of_birth, parent_names, identity_document_number, birth_place, education, address_street, address_house_number, address_apartment_number, address_postal_code, address_city, address_province, phone_number, image_consent, email_consent, data_processing_consent, patent, license, instructor, judge, activation_code, attachment, confirmed_by_admin, account_status, registration_date) VALUES ('$username', '$password', '$email', '$full_name', '$pesel', '$date_of_birth', '$parent_names', '$identity_document_number', '$birth_place', '$education', '$address_street', '$address_house_number', '$address_apartment_number', '$address_postal_code', '$address_city', '$address_province', '$phone_number', '$image_consent', '$email_consent', '$data_processing_consent', '$patent', '$license', '$instructor', '$judge', '$activation_code', '$attachment', '$confirmed_by_admin', '$account_status', '$registration_date')";
    if ($conn->query($sql) === TRUE) {
        return $conn->insert_id;
    } else {
        return false;
    }
}
echo $sql;
if ($conn->error) {
    echo "Błąd SQL: " . $conn->error;
}
// Funkcja przypisywania roli użytkownika
function assignRole($userId, $role, $conn) {
    // Sprawdzenie, czy rola już jest przypisana użytkownikowi
    $checkSql = "SELECT COUNT(*) as count FROM user_role WHERE user_id = '$userId' AND role_id = '$role'";
    $result = $conn->query($checkSql);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['count'] > 0) {
            // Rola już jest przypisana, więc nie ma potrzeby wstawiania nowego rekordu
            return true;
        }
    }

    // Rola nie jest jeszcze przypisana, więc wstawiamy nowy rekord
    $sql = "INSERT INTO user_role (user_id, role_id) VALUES ('$userId', '$role')";
    return $conn->query($sql);
}


// Sprawdzenie czy formularz został przesłany
if (isset($_POST['register'])) {
    // Dane z formularza
    $username = $_POST['full_name']; // Używamy full_name jako username
    $full_name = $_POST['full_name'];
    $pesel = $_POST['pesel'];
    $date_of_birth = $_POST['date_of_birth'];
    $parent_names = $_POST['parent_names'];
    $identity_document_number = $_POST['identity_document_number'];
    $birth_place = $_POST['birth_place'];
    $education = $_POST['education'];
    $address_street = $_POST['address_street'];
    $address_house_number = $_POST['address_house_number'];
    $address_apartment_number = $_POST['address_apartment_number'];
    $address_postal_code = $_POST['address_postal_code'];
    $address_city = $_POST['address_city'];
    $address_province = $_POST['address_province'];
    $phone_number = $_POST['phone_number'];
    $email = $_POST['email'];
    $role = isset($_POST['role']) ? $_POST['role'] : [];
    $license = isset($_POST['license']) ? $_POST['license'] : '';
    $sql = "SELECT * FROM `sedzia`;";
    // Generowanie losowego hasła
    $password = generateRandomPassword();

    // Domyślne wartości dla niektórych zmiennych
    $image_consent = 0;
    $email_consent = 0;
    $data_processing_consent = 0;
    $patent = 0;
    $instructor = 0;
    $judge = 0;
    $activation_code = '';
    $attachment = '';
    $confirmed_by_admin = 0;
    $account_status = 0; // Ustawienie statusu konta na "oczekujący na zatwierdzenie"
    
    // Rejestracja użytkownika
    $userId = registerUser($username, $password, $email, $full_name, $pesel, $date_of_birth, $parent_names, $identity_document_number, $birth_place, $education, $address_street, $address_house_number, $address_apartment_number, $address_postal_code, $address_city, $address_province, $phone_number, $image_consent, $email_consent, $data_processing_consent, $patent, $license, $instructor, $judge, $activation_code, $attachment, $confirmed_by_admin, $account_status, $registration_date, $conn);

   
        // Przypisanie roli użytkownikowi
        foreach ($role as $selectedRole) {
            assignRole($userId, $selectedRole, $conn);
        }

      

        // Dodanie danych do tabeli instruktor
        if (isset($_POST['instruktor'])) {
       
            $licencja_instruktorska = $_POST['rodzaj_licencji_instruktorskiej'];
            $numer_licencji = $_POST['numer_licencji'];
            $ktory_wydal = $_POST['ktory_wydal'];
            $sql = "INSERT INTO instruktor (user_id, rodzaj_licencji_instruktorskiej, numer_licencji, ktory_wydal) VALUES ('$userId', '$licencja_instruktorska', '$numer_licencji', '$ktory_wydal')";
            $conn->query($sql);
        }

        // Dodanie danych do tabeli sedzia
        if (isset($_POST['sedzia'])) {
         
            $nr_licencji_sedziowskiej = $_POST['nr_licencji_sedziowskiej'];
            $stopien = $_POST['stopien'];
            $rok_wydania = $_POST['rok_wydania'];
            $sql = "INSERT INTO sedzia (user_id, nr_licencji_sedziowskiej, stopien, rok_wydania) VALUES ('$userId', '$nr_licencji_sedziowskiej', '$stopien', '$rok_wydania')";
            $conn->query($sql);
        }

        // Dodanie danych do tabeli firmy
        if (isset($_POST['firmy'])) {
            $firmy = $_POST['firmy'];
            $nazwa_firmy = $_POST['nazwa_firmy'];
            $nip_krs = $_POST['nip_krs'];
            $kraj_firmy = $_POST['kraj_firmy'];
            $miejscowosc_firmy = $_POST['miejscowosc_firmy'];
            $ulica_firmy = $_POST['ulica_firmy'];
            $nr_domu_firmy = $_POST['nr_domu_firmy'];
            $nr_lokalu_firmy = $_POST['nr_lokalu_firmy'];
            $wojewodztwo_firmy = $_POST['wojewodztwo_firmy'];
            $kod_pocztowy_firmy = $_POST['kod_pocztowy_firmy'];
            $info_o_strzelnicy = $_POST['info_o_strzelnicy'];
            $sql = "INSERT INTO firmy (user_id, nazwa_firmy, nip_krs, kraj_firmy, miejscowosc_firmy, ulica_firmy, nr_domu_firmy, nr_lokalu_firmy, wojewodztwo_firmy, kod_pocztowy_firmy, info_o_strzelnicy) VALUES ('$userId', '$nazwa_firmy', '$nip_krs', '$kraj_firmy', '$miejscowosc_firmy', '$ulica_firmy', '$nr_domu_firmy', '$nr_lokalu_firmy', '$wojewodztwo_firmy', '$kod_pocztowy_firmy', '$info_o_strzelnicy')";
            $conn->query($sql);
        }
        echo "Konto zostało utworzone. Oczekuje na potwierdzenie przez administratora.";
    } else {
        echo "Wystąpił problem podczas rejestracji użytkownika.";
    
}

?>
