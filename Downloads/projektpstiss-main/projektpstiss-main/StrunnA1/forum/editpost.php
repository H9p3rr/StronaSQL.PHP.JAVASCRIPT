<?php
session_start();

// Sprawdź, czy użytkownik jest zalogowany
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Połączenie z bazą danych
$servername = "localhost";
$username = "root";
$password = "";
$database = "bazzz";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Pobierz identyfikator posta z parametru GET
if (isset($_GET['post_id'])) {
    $post_id = $_GET['post_id'];
} else {
    echo "Nie podano identyfikatora posta.";
    exit();
}

// Pobierz informacje o poście z bazy danych
$query = "SELECT * FROM posts WHERE post_id = $post_id";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    // Wyświetl formularz edycji posta
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edytuj post</title>
    </head>
    <body>
        <h1>Edytuj post</h1>
        <form action="updatepost.php" method="POST">
            <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
            <label>Tytuł:</label><br>
            <input type="text" name="title" value="<?php echo $row['title']; ?>"><br>
            <label>Treść:</label><br>
            <textarea name="content"><?php echo $row['content']; ?></textarea><br>
            <input type="submit" value="Zapisz zmiany">
        </form>
    </body>
    </html>
    <?php
} else {
    echo "Post o podanym identyfikatorze nie istnieje.";
}

$conn->close();
?>
