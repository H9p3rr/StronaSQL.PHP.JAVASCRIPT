<?php
session_start();

if (isset($_SESSION['username'])) {
    if (isset($_GET['post_id'], $_POST['comment_id'])) {
        $post_id = $_GET['post_id'];
        $comment_id = $_POST['comment_id'];

        // Połączenie z bazą danych
        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "bazzz";

        $conn = new mysqli($servername, $username, $password, $database);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $username = $_SESSION['username'];
        $delete_comment_sql = "DELETE FROM comments WHERE comment_id = $comment_id AND post_id = $post_id AND author = '$username'";
        
        if ($conn->query($delete_comment_sql) === TRUE) {
            echo "Komentarz został pomyślnie usunięty.";
        } else {
            echo "Błąd usuwania komentarza: " . $conn->error;
        }

        $conn->close();
    } else {
        echo "Nieprawidłowe dane do usunięcia komentarza.";
    }
} else {
    echo "Użytkownik nie jest zalogowany.";
}
?>
