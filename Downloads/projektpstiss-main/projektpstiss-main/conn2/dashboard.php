<?php
session_start(); // Rozpoczęcie sesji

// Sprawdzenie, czy użytkownik jest zalogowany
if(!isset($_SESSION['user_id'])) {
    header("Location: logow.php"); // Przekierowanie użytkownika do logowania, jeśli nie jest zalogowany
    exit; // Zatrzymanie dalszego wykonywania kodu
}

// Pobranie nazwy użytkownika z bazy danych lub innego źródła
$user_id = $_SESSION['user_id'];
// Pobranie nazwy użytkownika z bazy danych lub innego źródła
include 'conn.php';

$sql = "SELECT login FROM users WHERE user_id = '$user_id'";
$result = $conn->query($sql);
if($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $username = $row['login'];
} else {
    $username = "Nieznany użytkownik";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h2>Witaj, <?php echo $username; ?>!</h2>
    <ul>
        <li><a href="posts.php">Posty</a></li>
        <li><a href="dodaj_post.php">Dodaj post</a></li>
        <!-- Tutaj można dodać inne podstrony -->
    </ul>
    <form action="logout.php" method="post">
        <input type="submit" value="Wyloguj">
    </form>
</body>
</html>
