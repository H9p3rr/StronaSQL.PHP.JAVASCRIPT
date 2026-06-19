<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Połączenie z bazą danych
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bazzz";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Połączenie nieudane: " . $conn->connect_error);
}

// Pobranie danych z formularza
$status = $_POST['status'];
$unavailable_dates = $_POST['unavailable_dates'];
$user_id = $_SESSION['user_id']; // Upewniamy się, że user_id jest ustawione w sesji

// Aktualizacja danych w bazie danych dla danego użytkownika
$sql = "UPDATE instruktor SET status='$status', unavailable_dates='$unavailable_dates' WHERE user_id='$user_id'";

if ($conn->query($sql) === TRUE) {
    echo "Dane zostały zaktualizowane pomyślnie.";
} else {
    echo "Wystąpił błąd podczas aktualizacji danych: " . $conn->error;
}

$conn->close();
?>
