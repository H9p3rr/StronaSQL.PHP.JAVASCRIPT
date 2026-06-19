<?php
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $user_id = $_SESSION["user_id"]; // Pobierz ID użytkownika z sesji, który dodaje komentarz

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Błąd połączenia z bazą danych: " . $conn->connect_error);
    }

    $post_id = $_POST["post_id"];
    $comment_content = $_POST["comment_content"];

    $sql = "INSERT INTO Comments (post_id, user_id, comment_content) VALUES ('$post_id', '$user_id', '$comment_content')";

    if ($conn->query($sql) === TRUE) {
        header("Location: posty.html"); // Przekieruj na stronę główną po dodaniu komentarza
    } else {
        echo "Błąd: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
