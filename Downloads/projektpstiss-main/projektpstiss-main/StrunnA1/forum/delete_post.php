<?php
session_start();

// Sprawdź, czy użytkownik jest zalogowany
if (!isset($_SESSION['username'])) {
    echo "Niezalogowany użytkownik.";
    exit();
}

// Połączenie z bazą danych
$servername = "localhost";
$username = "root";
$password = "";
$database = "bazzz";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    echo "Błąd połączenia z bazą danych: " . $conn->connect_error;
    exit();
}

// Sprawdź, czy przekazano id posta
if (isset($_POST['post_id'])) {
    $post_id = $_POST['post_id'];
    $username = $_SESSION['username'];

    // Usuń post z bazy danych tylko jeśli został dodany przez aktualnie zalogowanego użytkownika
    $delete_post_sql = "DELETE FROM posts WHERE post_id = ? AND author = ?";
    $stmt = $conn->prepare($delete_post_sql);
    $stmt->bind_param("is", $post_id, $username);

    if ($stmt->execute()) {
        echo "Post został pomyślnie usunięty.";
    } else {
        echo "Błąd usuwania posta: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Nieprawidłowe żądanie usuwania posta.";
}

$conn->close();
?>
