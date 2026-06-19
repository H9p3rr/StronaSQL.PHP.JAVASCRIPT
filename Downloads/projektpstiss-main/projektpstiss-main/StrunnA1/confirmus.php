<?php
session_start();
include 'conn.php'; // plik z danymi do połączenia z bazą danych

// Połączenie z bazą danych
$conn = new mysqli($servername, $username, $password, $dbname);

// Sprawdzenie, czy użytkownik jest zalogowany jako administrator
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || !isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: loginadmin.php");
    exit();
}

// Upewnij się, że został przekazany user_id
if (!isset($_GET['user_id']) || empty($_GET['user_id'])) {
    echo "Nieprawidłowy identyfikator użytkownika.";
    exit();
}

$user_id = $_GET['user_id'];

// Potwierdzenie użytkownika w bazie danych
$sql = "UPDATE users SET confirmed_by_admin = 1 WHERE user_id = $user_id";

if ($conn->query($sql) === TRUE) {
    // Pobranie danych użytkownika
    $sql_user = "SELECT username, password, email FROM users WHERE user_id = $user_id";
    $result_user = $conn->query($sql_user);

    if ($result_user->num_rows > 0) {
        $row_user = $result_user->fetch_assoc();
        $username = $row_user['username'];
        $password = $row_user['password'];
        $email = $row_user['email'];

        // Wyślij dane logowania na e-mail użytkownika
        $subject = "Potwierdzenie rejestracji";
        $message = "Witaj $username,\n\nTwoje konto zostało potwierdzone przez administratora.\n\nTwoje dane logowania:\n\nNazwa użytkownika: $username\nHasło: $password\n\nDziękujemy!";
        $headers = "From: admin@example.com";

        if (mail($email, $subject, $message, $headers)) {
            echo "Użytkownik został potwierdzony. Wiadomość z danymi logowania została wysłana na adres: $email";
        } else {
            echo "Błąd podczas wysyłania wiadomości e-mail.";
        }
    } else {
        echo "Brak danych użytkownika.";
    }
} else {
    echo "Błąd podczas potwierdzania użytkownika: " . $conn->error;
}

$conn->close();
?>
