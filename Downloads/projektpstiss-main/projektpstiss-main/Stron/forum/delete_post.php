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

// Sprawdź, czy przekazano id posta
if (isset($_GET['post_id'])) {
    $post_id = $_GET['post_id'];
    $username = $_SESSION['username'];

    // Usuń wszystkie komentarze powiązane z usuwanym postem
    $delete_comments_sql = "DELETE FROM comments WHERE post_id = $post_id";

    if ($conn->query($delete_comments_sql) === TRUE) {
        // Usuń post z bazy danych tylko jeśli został dodany przez aktualnie zalogowanego użytkownika
        $delete_post_sql = "DELETE FROM posts WHERE post_id = $post_id AND author = '$username'";
        
        if ($conn->query($delete_post_sql) === TRUE) {
            echo "Post został pomyślnie usunięty.";
        } else {
            echo "Błąd usuwania posta: " . $conn->error;
        }
    } else {
        echo "Błąd usuwania komentarzy: " . $conn->error;
    }
} else {
    echo "Nieprawidłowe żądanie usuwania posta.";
}

$conn->close();
?>
