<?php
session_start();

// Sprawdź, czy użytkownik jest zalogowany
if (!isset($_SESSION['username'])) {
    header("Location: loginadmin.php");
    exit();
}

// Sprawdź, czy zalogowany użytkownik jest administratorem
$admin_username = $_SESSION['username'];
$servername = "localhost";
$username = "root";
$password = "";
$database = "bazzz";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Obsługa formularza wyszukiwania
if (isset($_POST['search'])) {
    $search_query = $_POST['search_query'];
    $search_query = mysqli_real_escape_string($conn, $search_query);
    $sql = "SELECT posts.post_id, posts.title, posts.content, posts.created_at, comments.comment_id, comments.content AS comment_content, comments.created_at AS comment_created_at
            FROM posts
            LEFT JOIN comments ON posts.post_id = comments.post_id
            WHERE posts.title LIKE '%$search_query%' OR posts.content LIKE '%$search_query%' OR comments.content LIKE '%$search_query%'
            ORDER BY posts.created_at DESC, comments.created_at DESC";
    $result = $conn->query($sql);
} else {
    // Pobierz wszystkie posty i komentarze
    $sql = "SELECT posts.post_id, posts.title, posts.content, posts.created_at, comments.comment_id, comments.content AS comment_content, comments.created_at AS comment_created_at
            FROM posts
            LEFT JOIN comments ON posts.post_id = comments.post_id
            ORDER BY posts.created_at DESC, comments.created_at DESC";
    $result = $conn->query($sql);
}

// Funkcja usuwania posta
if (isset($_POST['delete_post'])) {
    $post_id = $_POST['post_id'];
    
    // Usuń najpierw komentarze przypisane do tego posta
    $delete_comments_sql = "DELETE FROM comments WHERE post_id = $post_id";
    if ($conn->query($delete_comments_sql) === TRUE) {
        // Następnie usuń post
        $delete_post_sql = "DELETE FROM posts WHERE post_id = $post_id";
        if ($conn->query($delete_post_sql) === TRUE) {
            header("Location: ".$_SERVER['PHP_SELF']); // Przekierowanie do tej samej strony
            exit();
        } else {
            echo "Błąd podczas usuwania posta: " . $conn->error;
        }
    } else {
        echo "Błąd podczas usuwania komentarzy: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administratora - Zarządzanie postami i komentarzami</title>
    <style>
        /* Style CSS */
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        // Skrypty JavaScript
    </script>
</head>
<body>

<h1>Panel administratora - Zarządzanie postami i komentarzami</h1>

<!-- Formularz wyszukiwania -->
<form action="" method="POST">
    <input type="text" name="search_query" placeholder="Wyszukaj posty i komentarze">
    <button type="submit" name="search">Szukaj</button>
</form>

<!-- Wyświetlanie wszystkich postów i komentarzy -->
<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div>";
        echo "<h2>Post #" . $row['post_id'] . ": " . $row['title'] . "</h2>";
        echo "<p>" . $row['content'] . "</p>";
        echo "<p>Utworzono: " . $row['created_at'] . "</p>";

        if (!is_null($row['comment_id'])) {
            echo "<div>";
            echo "<p>Komentarz #" . $row['comment_id'] . ": " . $row['comment_content'] . "</p>";
            echo "<p>Utworzono: " . $row['comment_created_at'] . "</p>";
            echo "</div>";
        }

        // Formularz usuwania posta
        echo "<form action='' method='POST'>";
        echo "<input type='hidden' name='post_id' value='" . $row['post_id'] . "'>";
        echo "<button type='submit' name='delete_post'>Usuń post</button>";
        echo "</form>";

        // Formularz usuwania komentarza
        if (!is_null($row['comment_id'])) {
            echo "<form action='' method='POST'>";
            echo "<input type='hidden' name='comment_id' value='" . $row['comment_id'] . "'>";
            echo "<button type='submit' name='delete_comment'>Usuń komentarz</button>";
            echo "</form>";
        }

        echo "</div>";
    }
} else {
    echo "Brak postów i komentarzy.";
}
?>

<br>
<button onclick="window.history.back();">Cofnij</button>

</body>
</html>
