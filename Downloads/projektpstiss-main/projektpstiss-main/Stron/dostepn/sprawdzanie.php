<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Użytkownika</title>
    <link href='CSS/main.css' rel='stylesheet' />
</head>
<body>

<h2>Witaj, <?php echo $_SESSION['username']; ?>!</h2>

<!-- Formularz do edycji dostępności -->
<form action="update_availability.php" method="POST">
    <label for="status">Status:</label>
    <select name="status" id="status">
        <option value="Dostępny">Dostępny</option>
        <option value="Niedostępny">Niedostępny</option>
    </select>
    <br>
    <label for="unavailable_dates">Niedostępne daty:</label>
    <input type="text" name="unavailable_dates" id="unavailable_dates" placeholder="Wprowadź daty niedostępności">
    <br>
    <input type="submit" value="Aktualizuj">
</form>

</body>
</html>
