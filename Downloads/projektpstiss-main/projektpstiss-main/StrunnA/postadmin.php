<?php
session_start();

// Sprawdź, czy użytkownik jest zalogowany jako administrator
if (!isset($_SESSION['username']) || !isAdmin($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Funkcja sprawdzająca, czy użytkownik jest administratorem
function isAdmin($username) {
    // Połączenie z bazą danych
    $servername = "localhost";
    $db_username = "root";
    $db_password = "";
    $database = "bazzz";

    $conn = new mysqli($servername, $db_username, $db_password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Sprawdź, czy użytkownik jest administratorem
    $query = "SELECT * FROM administrators WHERE username = '$username'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        // Użytkownik jest administratorem
        return true;
    } else {
        // Użytkownik nie jest administratorem
        return false;
    }

    $conn->close();
}

// Funkcja usuwająca posty wraz z komentarzami
function deletePostWithComments($post_id) {
    // Połączenie z bazą danych
    $servername = "localhost";
    $db_username = "root";
    $db_password = "";
    $database = "bazzz";

    $conn = new mysqli($servername, $db_username, $db_password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Usuń komentarze powiązane z danym postem
    $sql_delete_comments = "DELETE FROM comments WHERE post_id = $post_id";
    $conn->query($sql_delete_comments);

    // Usuń post
    $sql_delete_post = "DELETE FROM posts WHERE post_id = $post_id";
    if ($conn->query($sql_delete_post) === TRUE) {
        echo "Post został pomyślnie usunięty.";
    } else {
        echo "Błąd podczas usuwania posta: " . $conn->error;
    }

    $conn->close();
}

// Funkcja usuwająca komentarz
function deleteComment($comment_id) {
    // Połączenie z bazą danych
    $servername = "localhost";
    $db_username = "root";
    $db_password = "";
    $database = "bazzz";

    $conn = new mysqli($servername, $db_username, $db_password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Usuń komentarz
    $sql_delete_comment = "DELETE FROM comments WHERE comment_id = $comment_id";
    if ($conn->query($sql_delete_comment) === TRUE) {
        echo "Komentarz został pomyślnie usunięty.";
    } else {
        echo "Błąd podczas usuwania komentarza: " . $conn->error;
    }

    $conn->close();
}

// Obsługa usuwania posta lub komentarza
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === "delete_post") {
            if (isset($_POST['post_id'])) {
                $post_id = $_POST['post_id'];
                deletePostWithComments($post_id);
            } else {
                echo "Nieprawidłowe dane formularza.";
            }
        } elseif ($_POST['action'] === "delete_comment") {
            if (isset($_POST['comment_id'])) {
                $comment_id = $_POST['comment_id'];
                deleteComment($comment_id);
            } else {
                echo "Nieprawidłowe dane formularza.";
            }
        }
    }
}

// Funkcja pobierająca i wyświetlająca posty wraz z komentarzami
function displayPosts() {
    // Połączenie z bazą danych
    $servername = "localhost";
    $db_username = "root";
    $db_password = "";
    $database = "bazzz";

    $conn = new mysqli($servername, $db_username, $db_password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Pobierz posty z bazy danych, sortując je od najnowszych do najstarszych
    $sql_posts = "SELECT * FROM posts ORDER BY created_at DESC";
    $result_posts = $conn->query($sql_posts);

    if ($result_posts->num_rows > 0) {
        // Wyświetl posty wraz z komentarzami
        while($row = $result_posts->fetch_assoc()) {
            echo "<h2>".$row["title"]."</h2>";
            echo "<p><strong>Kolor:</strong> ";
            switch($row["color"]) {
                case "red":
                    echo "Czerwony";
                    break;
                case "blue":
                    echo "Niebieski";
                    break;
                case "green":
                    echo "Zielony";
                    break;
                default:
                    echo "Brak";
            }
            echo "</p>";
            echo "<p><strong>Treść:</strong> ".$row["content"]."</p>";

            // Wyświetl komentarze dla danego posta
            $post_id = $row["post_id"];
            $sql_comments = "SELECT * FROM comments WHERE post_id = $post_id";
            $result_comments = $conn->query($sql_comments);

            if ($result_comments->num_rows > 0) {
                echo "<h3>Komentarze:</h3>";
                echo "<table border='1'>";
                echo "<tr><th>ID</th><th>Autor</th><th>Treść</th><th>Akcja</th></tr>";
                while($comment_row = $result_comments->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>".$comment_row["comment_id"]."</td>";
                    echo "<td>".$comment_row["author"]."</td>";
                    echo "<td>".$comment_row["content"]."</td>";
                    echo "<td><form action='' method='POST'><input type='hidden' name='action' value='delete_comment'><input type='hidden' name='comment_id' value='".$comment_row["comment_id"]."'><input type='submit' value='Usuń'></form></td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>Brak komentarzy.</p>";
            }

            // Formularz do usuwania posta
            echo "<form action='' method='POST'><input type='hidden' name='action' value='delete_post'><input type='hidden' name='post_id' value='".$row["post_id"]."'><input type='submit' value='Usuń post'></form>";
        }
    } else {
        echo "<p>Brak postów do wyświetlenia.</p>";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administratora</title>
    <link rel="stylesheet" href="./CSS/style.css">
    <style>
        table{
            border-collapse: collapse;
            margin-left: auto;
            margin-right: auto;
        }
        th{
            background-color: rgb(21,21,21);
            color: white;
        }
        .zarzadzaniepost{
            margin: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="zarzadzaniepost">
    <h1>Zarządzanie postami</h1>
    <br>
    <a href="logout.php">Wyloguj</a>
    <br>
    <a href="admin_panel.php">Powrót do panelu administratora</a>
    <a href="nowyadmin.php">Dodanie nowego administratora</a>
    <a href="zarzadzanie.php">Zarządzanie użytkownikami</a>
    <?php displayPosts(); ?>
</div>
</body>
</html>
