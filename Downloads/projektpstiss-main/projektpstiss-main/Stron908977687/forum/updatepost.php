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

// Obsługa edycji posta
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['post_id']) && isset($_POST['title']) && isset($_POST['content'])) {
        $post_id = $_POST['post_id'];
        $title = $_POST['title'];
        $content = $_POST['content'];

        // Aktualizuj dane posta w bazie danych
        $sql = "UPDATE posts SET title = '$title', content = '$content' WHERE post_id = $post_id";
        if ($conn->query($sql) === TRUE) {
            // Przekieruj użytkownika na stronę wyswietlenie.php po zaktualizowaniu posta
            header("Location: wyswietlenie.php");
            exit();
        } else {
            echo "Błąd aktualizacji posta: " . $conn->error;
        }
    } else {
        echo "Nieprawidłowe dane formularza.";
    }
}

$conn->close();
?>
