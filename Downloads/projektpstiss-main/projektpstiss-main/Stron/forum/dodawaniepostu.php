<?php
session_start();

// Sprawdź, czy użytkownik jest zalogowany
if (!isset($_SESSION['username'])) {
    // Przekieruj użytkownika na stronę logowania, jeśli nie jest zalogowany
    header("Location: login.php");
    exit();
}

// Pobierz nazwę użytkownika z sesji
$author = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj nowy post</title>
</head>
<body>

<h1>Dodaj nowy post</h1>

<form action="add_post.php" method="post">
    <label for="title">Tytuł:</label><br>
    <input type="text" id="title" name="title" required><br>
    <label for="content">Treść:</label><br>
    <textarea id="content" name="content" required></textarea><br>
    <!-- Przekazanie nazwy użytkownika do pola ukrytego -->
    <input type="hidden" name="author" value="<?php echo $author; ?>">
    <input type="submit" value="Dodaj post">
</form>

</body>
</html>
