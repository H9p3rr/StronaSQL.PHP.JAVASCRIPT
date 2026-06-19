<?php

include 'conn.php';

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Obsługa formularza rejestracji
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pobranie danych z formularza
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    // Pozostałe dane użytkownika

    // Generowanie kodu aktywacyjnego
    $activation_code = md5(uniqid(rand(), true));

    // Wstawienie danych do bazy danych (zakładając, że dane są poprawnie walidowane i hashowane)
    $sql = "INSERT INTO Users (username, password, email, activation_code, ...) VALUES ('$username', '$password', '$email', '$activation_code', ...)";
    if ($conn->query($sql) === TRUE) {
        // Wysłanie maila z kodem aktywacyjnym
        $to = $email;
        $subject = "Potwierdzenie rejestracji";
        $message = "Witaj $username, \n\nDziękujemy za rejestrację w Gentlemen's Shooting Club. Aby aktywować konto, kliknij poniższy link:\n\n";
        $message .= "http://twoja_strona/aktywuj.php?code=$activation_code\n\n";
        $message .= "Jeśli nie rejestrowałeś się na naszej stronie, zignoruj tę wiadomość.";
        $headers = "From: admin@twoja_strona.com";

        mail($to, $subject, $message, $headers);

        echo "Rejestracja zakończona sukcesem! Sprawdź swoją skrzynkę e-mail, aby aktywować konto.";
    } else {
        echo "Błąd podczas rejestracji: " . $conn->error;
    }
}

// Obsługa logowania
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login_username']) && isset($_POST['login_password'])) {
    $login_username = $_POST['login_username'];
    $login_password = $_POST['login_password'];

    $sql = "SELECT * FROM Users WHERE username='$login_username' AND password='$login_password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        // Pomyślne logowanie
        session_start();
        $_SESSION['username'] = $login_username;
        header("Location: welcome.php");
    } else {
        echo "Błędny login lub hasło.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejestracja i logowanie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Rejestracja</h2>
    <form action="reg.php" method="post">
        <!-- Formularz rejestracji -->
    </form>

    <h2>Logowanie</h2>
    <form action="reg.php" method="post">
        <!-- Formularz logowania -->
    </form>

</body>
</html>

<?php
$conn->close();
?>
