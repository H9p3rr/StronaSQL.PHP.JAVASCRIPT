<?php
include 'conn.php';

$post_id = $_GET['post_id'];
$sql = "SELECT * FROM comments WHERE post_id = $post_id";
// Pobierz wszystkie komentarze dla danego postu
// Wykonaj zapytanie do bazy danych
// Wyświetl komentarze
?>
