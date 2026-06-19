<?php
// Dane do połączenia z bazą danych
$servername = "localhost";
$usernameDB = "root";
$passwordDB = "";
$dbname = "bazzz";

// Utwórz nowe połączenie z bazą danych
$conn = new mysqli($servername, $usernameDB, $passwordDB, $dbname);

// Sprawdź połączenie
if ($conn->connect_error) {
    die("Połączenie nieudane: " . $conn->connect_error);
}

// Pobierz id posta z parametrów GET
$postID = $_GET['post_id'];

// Zapytanie SQL do pobrania komentarzy dla danego posta
$sql = "SELECT * FROM comments WHERE post_id = $postID";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Wyświetlanie komentarzy
    while ($row = $result->fetch_assoc()) {
        echo "<p>" . $row["content"] . "</p>";
        echo "<p>Autor: " . $row["author"] . "</p>";
    }
} else {
    echo "<p>Brak komentarzy.</p>";
}

// Zakończ połączenie
$conn->close();
?>
