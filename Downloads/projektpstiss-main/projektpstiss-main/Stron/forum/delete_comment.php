<?php
session_start();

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sprawdź, czy przesłano ID komentarza
    if (isset($_POST['comment_id'])) {
        $comment_id = $_POST['comment_id'];

        // Usuń komentarz z bazy danych
        $delete_query = "DELETE FROM comments WHERE comment_id = '$comment_id'";
        if ($conn->query($delete_query) === TRUE) {
            echo "Komentarz został pomyślnie usunięty.";
        } else {
            echo "Błąd podczas usuwania komentarza: " . $conn->error;
        }
    }
}

$conn->close();
?>
