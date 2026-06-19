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

        // Przygotowanie zapytania SQL z użyciem prepared statement
        $sql = "UPDATE posts SET title = ?, content = ? WHERE post_id = ?";
        $stmt = $conn->prepare($sql);

        // Sprawdzenie, czy przygotowanie zapytania się powiodło
        if ($stmt) {
            // Bindowanie parametrów
            $stmt->bind_param("ssi", $title, $content, $post_id);

            // Wykonanie zapytania
            if ($stmt->execute()) {
                // Przekierowanie użytkownika na stronę wyswietlenie.php po zaktualizowaniu posta
                header("Location: wyswietlenie.php");
                exit();
            } else {
                echo "Błąd wykonania zapytania: " . $stmt->error;
            }
        } else {
            echo "Błąd przygotowania zapytania: " . $conn->error;
        }
    } else {
        echo "Nieprawidłowe dane formularza.";
    }
}

$conn->close();
?>
