<?php
include 'conn.php';

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
    $sql = "UPDATE Users SET confirmed = 1 WHERE user_id = $user_id";
    if ($conn->query($sql) === TRUE) {
        echo "Rejestracja potwierdzona!";
    } else {
        echo "Błąd podczas potwierdzania rejestracji: " . $conn->error;
    }
} else {
    echo "Nieprawidłowe żądanie.";
}

$conn->close();
?>
