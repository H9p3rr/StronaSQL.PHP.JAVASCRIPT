<?php
session_start();
include 'conn.php';

$conn = new mysqli($servername, $username, $password, $dbname);

function generateRandomPassword($length = 10) {
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $password = '';
    $max = strlen($characters) - 1;
    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[rand(0, $max)];
    }
    return $password;
}

function registerUser($username, $password, $email, $full_name, $pesel, $date_of_birth, $parent_names, $identity_document_number, $birth_place, $education, $address_street, $address_house_number, $address_apartment_number, $address_postal_code, $address_city, $address_province, $phone_number, $image_consent, $email_consent, $data_processing_consent, $patent, $license, $instructor, $judge, $activation_code, $attachment, $confirmed_by_admin, $account_status, $registration_date, $conn) {
    $sql = "INSERT INTO users (username, password, email, full_name, pesel, date_of_birth, parent_names, identity_document_number, birth_place, education, address_street, address_house_number, address_apartment_number, address_postal_code, address_city, address_province, phone_number, image_consent, email_consent, data_processing_consent, patent, license, instructor, judge, activation_code, attachment, confirmed_by_admin, account_status, registration_date) VALUES ('$username', '$password', '$email', '$full_name', '$pesel', '$date_of_birth', '$parent_names', '$identity_document_number', '$birth_place', '$education', '$address_street', '$address_house_number', '$address_apartment_number', '$address_postal_code', '$address_city', '$address_province', '$phone_number', '$image_consent', '$email_consent', '$data_processing_consent', '$patent', '$license', '$instructor', '$judge', '$activation_code', '$attachment', '$confirmed_by_admin', '$account_status', '$registration_date')";
    if ($conn->query($sql) === TRUE) {
        return $conn->insert_id;
    } else {
        return false;
    }
}

function assignRole($userId, $role, $conn) {
    $roleTable = '';
    switch ($role) {
        case 'instruktor':
            $roleTable = 'instructors';
            break;
        case 'właściciel':
            $roleTable = 'owners';
            break;
        case 'sędzia':
            $roleTable = 'judges';
            break;
        case 'patent':
            $roleTable = 'patents';
            break;
    }

    $sql = "INSERT INTO $roleTable (user_id) VALUES ('$userId')";
    return $conn->query($sql);
}

function assignLicense($userId, $license, $conn) {
    $sql = "INSERT INTO licenses (user_id, license_type) VALUES ('$userId', '$license')";
    return $conn->query($sql);
}


if (isset($_POST['register'])) {
    $username = $_POST['full_name']; // Używamy full_name jako username
    $full_name = $_POST['full_name'];
    $pesel = $_POST['pesel'];
    $date_of_birth = $_POST['date_of_birth'];
    $parent_names = $_POST['parent_names'];
    $registration_date = $_POST['registration_date'];
    $identity_document_number = $_POST['identity_document_number'];
    $birth_place = $_POST['birth_place'];
    $education = $_POST['education'];
    $address_street = $_POST['address_street'];
    $address_postal_code = $_POST['address_postal_code'];
    $address_province = $_POST['address_province'];
    $phone_number = $_POST['phone_number'];
    $address_house_number = $_POST['address_house_number'];
    $address_apartment_number = $_POST['address_apartment_number'];
    $address_city = $_POST['address_city'];
    $email = $_POST['email'];
    $role = isset($_POST['role']) ? $_POST['role'] : '';
    $license = isset($_POST['license']) ? $_POST['license'] : '';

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

    $userId = registerUser($username, $password, $email, $full_name, $pesel, $date_of_birth, $parent_names, $identity_document_number, $birth_place, $education, $address_street, $address_house_number, $address_apartment_number, $address_postal_code, $address_city, $address_province, $phone_number, $image_consent, $email_consent, $data_processing_consent, $patent, $license, $instructor, $judge, $activation_code, $attachment, $confirmed_by_admin, $account_status, $registration_date, $conn);

    if ($userId !== false) {
        if (!empty($role)) {
            foreach ($role as $selectedRole) {
                assignRole($userId, $selectedRole, $conn);
            }
        }
        if (!empty($license)) {
            assignLicense($userId, $license, $conn);
        }
        echo "Konto zostało utworzone. Oczekuje na potwierdzenie przez administratora.";
    } else {
        echo "Wystąpił problem podczas rejestracji użytkownika.";
    }
}

?>
