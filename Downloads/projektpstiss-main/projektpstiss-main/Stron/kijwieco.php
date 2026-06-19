<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bazzz";

// Tworzenie połączenia
$conn = new mysqli($servername, $username, $password, $dbname);

// Sprawdzanie połączenia
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Zabezpieczenie przed SQL injection
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);
    // Zapytanie sprawdzające czy istnieje użytkownik o podanym loginie i haśle
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    // Sprawdzenie czy zapytanie zwróciło dokładnie jeden wiersz
    if (mysqli_num_rows($result) == 1) {
        // Zalogowano pomyślnie
        $_SESSION['username'] = $username;
        header("Location: dasbord.php"); // Przekierowanie do strony po zalogowaniu
        exit();
    } else {
        // Nieprawidłowe dane logowania
        echo "Nieprawidłowy login lub hasło.";
    }
}
?>
