<?php
session_start();

if (isset($_SESSION['username'])) {
    if (isset($_GET['post_id'])) {
        $post_id = $_GET['post_id'];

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
        $query_comments = "SELECT * FROM comments WHERE post_id = $post_id AND author = '$username'";
        $result_comments = $conn->query($query_comments);

        if ($result_comments->num_rows > 0) {
            while ($comment = $result_comments->fetch_assoc()) {
                echo "<div>";
                echo "<p>Komentarz: " . $comment['content'] . "</p>";
                echo "<form method='post' action='edit_comment.php?post_id=$post_id'>";
                echo "<input type='hidden' name='comment_id' value='" . $comment['comment_id'] . "' />";
                echo "<textarea name='content'>" . $comment['content'] . "</textarea>";
                echo "<button type='submit'>Zapisz zmiany</button>";
                echo "</form>";
                echo "<form method='post' action='delete_comment.php?post_id=$post_id'>";
                echo "<input type='hidden' name='comment_id' value='" . $comment['comment_id'] . "' />";
                echo "<button type='submit'>Usuń komentarz</button>";
                echo "</form>";
                echo "</div>";
            }
        } else {
            echo "<p>Brak komentarzy do tego posta.</p>";
        }

        $conn->close();
    } else {
        echo "<p>Nieprawidłowe żądanie.</p>";
    }
} else {
    echo "<p>Użytkownik nie jest zalogowany.</p>";
}
?>
