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

    // Zapytanie SQL do pobrania user_id na podstawie username
    $sql_user_id = "SELECT user_id FROM users WHERE username = '$author'";
    $result_user_id = $conn->query($sql_user_id);

    if ($result_user_id->num_rows > 0) {
        // Jeśli znaleziono użytkownika o podanej nazwie użytkownika
        $row = $result_user_id->fetch_assoc();
        $userID = $row["user_id"];

        // Zapytanie SQL do dodania komentarza do bazy danych
        $sql = "INSERT INTO comments (post_id, user_id, content, author) VALUES ('$postID', '$userID', '$content', '$author')";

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
    } else {
        // Jeśli nie znaleziono użytkownika o podanej nazwie użytkownika
        // Tutaj możesz obsłużyć błąd, na przykład zwracając odpowiednią odpowiedź lub logując informację o błędzie
    }

    // Zakończ połączenie
    $conn->close();
} else {
    // Jeśli żądanie nie zostało przesłane za pomocą metody POST
    // W tym przykładzie nie wykonujemy żadnych działań, ale można zwrócić odpowiednią odpowiedź lub obsłużyć błąd
}
?>
