<?php
session_start();

// Sprawdź, czy żądanie zostało przesłane za pomocą metody POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Dane do połączenia z bazą danych
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "bazzz";

    // Pobierz dane z formularza
    $postID = $_POST['post_id'];
    $content = $_POST['comment_content'];
    
    // Dane użytkownika, możemy pobrać z sesji, jeśli są dostępne
    $author = $_SESSION['username']; // Tutaj zakładam, że nazwa użytkownika jest przechowywana w sesji

    // Utwórz nowe połączenie z bazą danych
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Sprawdź połączenie
    if ($conn->connect_error) {
        die("Połączenie nieudane: " . $conn->connect_error);
    }

    // Zabezpiecz dane przed wstrzykiwaniem SQL
    $postID = mysqli_real_escape_string($conn, $postID);
    $author = mysqli_real_escape_string($conn, $author);
    $content = mysqli_real_escape_string($conn, $content);

    // Zapytanie SQL do dodania komentarza do bazy danych
    $sql = "INSERT INTO comments (post_id, author, content) VALUES ('$postID', '$author', '$content')";

    if ($conn->query($sql) === TRUE) {
        // Komentarz został pomyślnie dodany
        // Tutaj można zwrócić odpowiednią odpowiedź, na przykład informację zwrotną w formie JSON
        // np. echo json_encode(array("success" => true));
        // W tym przykładzie zwracamy pustą odpowiedź, ponieważ nie ma potrzeby dodatkowej akcji po dodaniu komentarza
    } else {
        // W przypadku błędu podczas dodawania komentarza
        // Tutaj również można zwrócić odpowiednią odpowiedź, na przykład informację zwrotną w formie JSON
        // np. echo json_encode(array("success" => false, "message" => "Błąd podczas dodawania komentarza"));
        // W tym przykładzie zwracamy pustą odpowiedź
    }

    // Zakończ połączenie
    $conn->close();
} else {
    // Jeśli żądanie nie zostało przesłane za pomocą metody POST
    // W tym przykładzie nie wykonujemy żadnych działań, ale można zwrócić odpowiednią odpowiedź lub obsłużyć błąd
}
?>
