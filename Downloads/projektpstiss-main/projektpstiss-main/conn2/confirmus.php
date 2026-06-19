<?php
session_start();
include 'conn.php'; // plik z danymi do połączenia z bazą danych

// Połączenie z bazą danych
$conn = new mysqli($servername, $username, $password, $dbname);

// Sprawdzenie, czy użytkownik jest zalogowany jako administrator
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || !isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Sprawdzenie, czy parametr user_id został przekazany
if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
    $user_id = $_GET['user_id'];

    // Potwierdzenie użytkownika w bazie danych
    $sql = "UPDATE users SET confirmed_by_admin = 1 WHERE user_id = $user_id";
    if ($conn->query($sql) === TRUE) {
        echo "Użytkownik został pomyślnie potwierdzony!";
    } else {
        echo "Błąd podczas potwierdzania użytkownika: " . $conn->error;
    }
} else {
    echo "Brak parametru user_id.";
}
?>
