<?php
session_start();

// Sprawdź, czy użytkownik jest zalogowany
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Połączenie z bazą danych
$servername = "localhost";
$username = "root";
$password = "";
$database = "bazzz";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Obsługa edycji komentarza
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['comment_id']) && isset($_POST['new_content'])) {
        $comment_id = $_POST['comment_id'];
        $new_content = $_POST['new_content'];

        // Aktualizuj zawartość komentarza w bazie danych
        $sql = "UPDATE comments SET content = '$new_content' WHERE comment_id = $comment_id";
        if ($conn->query($sql) === TRUE) {
            echo "Komentarz został pomyślnie zaktualizowany.";
        } else {
            echo "Błąd aktualizacji komentarza: " . $conn->error;
        }
    } else {
        echo "Nieprawidłowe żądanie aktualizacji komentarza.";
    }
}

$conn->close();
?>
