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

// Pobierz ID użytkownika
$username = $_SESSION['username'];
$userQuery = "SELECT user_id FROM users WHERE username = '$username'";
$userResult = $conn->query($userQuery);
$userRow = $userResult->fetch_assoc();
$user_id = $userRow['user_id'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posty i komentarze</title>
    <style>
        .container {
            display: flex;
        }

        .posts {
            flex: 1;
            padding-right: 20px;
        }

        .comments {
            flex: 1;
            padding-left: 20px;
            border-left: 1px solid #ccc;
        }

        .comment-options form {
            margin-right: 5px;
        }

        .post-comments {
            margin-bottom: 20px;
        }
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            // Obsługa usuwania komentarza
            $('.delete-comment').click(function(e){
                e.preventDefault();
                var comment_id = $(this).data('comment-id');
                var confirmation = confirm("Czy na pewno chcesz usunąć ten komentarz?");
                if (confirmation) {
                    $.ajax({
                        type: 'POST',
                        url: 'delete_comment.php',
                        data: {comment_id: comment_id},
                        success: function(response){
                            alert(response);
                            // Odświeżenie komentarzy po usunięciu
                            // Tutaj możesz dodać kod do odświeżenia komentarzy na stronie bez konieczności przeładowywania całej strony
                        },
                        error: function(xhr, status, error){
                            console.error(xhr.responseText);
                        }
                    });
                }
            });

            // Obsługa edycji komentarza
            $('.edit-comment').click(function(e){
                e.preventDefault();
                var comment_id = $(this).data('comment-id');
                var new_content = prompt("Edytuj komentarz:", $(this).closest('.comment').find('.comment-content').text());
                if (new_content !== null) {
                    $.ajax({
                        type: 'POST',
                        url: 'edit_comment.php',
                        data: {comment_id: comment_id, new_content: new_content},
                        success: function(response){
                            alert(response);
                            // Odświeżenie komentarzy po edycji
                            // Tutaj możesz dodać kod do odświeżenia komentarzy na stronie bez konieczności przeładowywania całej strony
                        },
                        error: function(xhr, status, error){
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        });
    </script>
</head>
<body>

<div class='container'>

    <!-- Wyświetlanie postów -->
    <div class='posts'>
        <?php
        // Pobierz posty użytkownika
        $postQuery = "SELECT * FROM posts WHERE user_id = '$user_id'";
        $postResult = $conn->query($postQuery);

        if ($postResult->num_rows > 0) {
            while ($postRow = $postResult->fetch_assoc()) {
                echo "<div>";
                echo "<h2>" . $postRow['title'] . "</h2>";
                echo "<p>" . $postRow['content'] . "</p>";
                echo "<a href='editpost.php?post_id=" . $postRow['post_id'] . "'>Edytuj post</a>";
                echo "</div>";
            }
        } else {
            echo "<p>Brak postów.</p>";
        }
        ?>
    </div>

    <!-- Wyświetlanie komentarzy -->
    <div class='comments'>
        <?php
        // Pobierz komentarze użytkownika
        $commentQuery = "SELECT * FROM comments WHERE user_id = '$user_id'";
        $commentResult = $conn->query($commentQuery);

        if ($commentResult->num_rows > 0) {
            echo "<div class='post-comments'>";
            while ($commentRow = $commentResult->fetch_assoc()) {
                echo "<div class='comment'>";
                echo "<p class='comment-content'>" . $commentRow['content'] . "</p>";
                echo "<span class='comment-options'>";
                echo "<button class='edit-comment' data-comment-id='" . $commentRow['comment_id'] . "'>Edytuj</button>";
                echo "<button class='delete-comment' data-comment-id='" . $commentRow['comment_id'] . "'>Usuń</button>";
                echo "</span>";
                echo "</div>";
            }
            echo "</div>";
        } else {
            echo "<p>Brak komentarzy.</p>";
        }
        ?>
    </div>

</div>

<br>
<a href="logout.php">Wyloguj się</a>

</body>
</html>
