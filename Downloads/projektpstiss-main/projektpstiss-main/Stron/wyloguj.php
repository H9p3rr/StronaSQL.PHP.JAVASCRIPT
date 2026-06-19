<?php
session_start();

// Sprawdzenie czy użytkownik jest zalogowany
if(isset($_SESSION['username'])) {
    // Jeśli jest zalogowany, zakończ sesję
    session_unset(); // Usuń wszystkie zmienne sesji
    session_destroy(); // Zniszcz sesję
}

// Przekierowanie użytkownika do strony logowania
header("Location: logowanie.php");
exit();
?>
