<?php
session_start(); // Rozpoczęcie sesji (jeśli nie została jeszcze rozpoczęta)

// Sprawdzenie, czy użytkownik jest zalogowany
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Przekierowanie użytkownika do strony logowania, jeśli nie jest zalogowany
    exit();
}

// Pobranie nazwy autora z danych zalogowanego użytkownika
$author_name = $_SESSION['user_name']; // Zakładając, że nazwa użytkownika jest przechowywana w sesji

// Połączenie z bazą danych
include 'conn.php';

// Obsługa formularza dodawania postów
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];

    // Dodanie posta z nazwą autora
    $sql = "INSERT INTO posts (title, content, author) VALUES ('$title', '$content', '$author_name')";

    if ($conn->query($sql) === TRUE) {
        echo "Post został dodany pomyślnie.";
    } else {
        echo "Błąd: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj post</title>
</head>
<body>
    <h2>Dodaj nowy post</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="title">Tytuł:</label><br>
        <input type="text" id="title" name="title" required><br>
        <label for="content">Treść:</label><br>
        <textarea id="content" name="content" rows="4" cols="50" required></textarea><br>
        <input type="submit" value="Dodaj post">
    </form>
</body>
</html>
