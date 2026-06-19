<?php
session_start();

// Sprawdzanie czy użytkownik jest zalogowany
if (!isset($_SESSION['username'])) {
    // Jeśli użytkownik nie jest zalogowany, przekieruj go do strony logowania
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj nowy post</title>
    <link href='../CSS/main.css' rel='stylesheet' />
</head>
<body>

<div id="formularzpostu">
<h1>Dodaj nowy post</h1>

<form action="add_post.php" method="post">
    <label for="titlepost">Tytuł:</label><br>
    <input type="text" id="titlepost" name="titlepost" required><br>
    <label for="content">Treść:</label><br>
    <textarea id="content" name="content" required></textarea><br>
    <label for="color">Wybierz poziom pytania:</label><br>
    <select id="color" name="color">
        <option value="green">Zielony (Poziom wktórych tematem nie jest zagrożenie)</option>
        <option value="orange">Pomarańczowy (Poziom, który dotyczą poważniejszych spraw, w których nie ma pewności czy zagrożenie występuje)</option>
        <option value="red">Czerwony (Poziom w, którym są najważniejsze sprawy, w którym na pewno występuje zagrożenie)</option>
    </select><br>
    <input type="submit" value="Dodaj post">
</form>
</div>

</body>
</html>
