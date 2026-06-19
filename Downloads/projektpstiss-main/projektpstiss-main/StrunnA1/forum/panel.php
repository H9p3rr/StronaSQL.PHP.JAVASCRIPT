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

// Pobierz ID aktualnie zalogowanego użytkownika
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
    <link href='../CSS/main.css' rel='stylesheet' />
    <style>
        .container {
            display: flex;
            margin: 20px;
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
                            // Usunięcie komentarza z widoku po pomyślnym usunięciu z bazy danych
                            $('#comment_' + comment_id).remove();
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
                var current_content = $('#comment_' + comment_id + ' .comment-content').text(); // Pobierz aktualną treść komentarza
                var new_content = prompt("Edytuj komentarz:", current_content);
                if (new_content !== null) {
                    $.ajax({
                        type: 'POST',
                        url: 'edit_comment.php',
                        data: {comment_id: comment_id, new_content: new_content},
                        success: function(response){
                            alert(response);
                            // Zaktualizowanie treści komentarza na stronie po pomyślnej edycji
                            $('#comment_' + comment_id + ' .comment-content').text(new_content);
                        },
                        error: function(xhr, status, error){
                            console.error(xhr.responseText);
                        }
                    });
                }
            });

            // Obsługa usuwania posta
            $('.delete-post').click(function(e){
                e.preventDefault();
                var post_id = $(this).data('post-id');
                var confirmation = confirm("Czy na pewno chcesz usunąć ten post?");
                if (confirmation) {
                    $.ajax({
                        type: 'POST',
                        url: 'delete_post.php',
                        data: {post_id: post_id},
                        success: function(response){
                            alert(response);
                            // Usunięcie posta z widoku po pomyślnym usunięciu z bazy danych
                            $('#post_' + post_id).remove();
                        },
                        error: function(xhr, status, error){
                            console.error(xhr.responseText);
                        }
                    });
                }
            });

            // Przenoszenie do edycji posta
            $('.edit-post').click(function(e){
                e.preventDefault();
                var post_id = $(this).data('post-id');
                window.location.href = 'editpost.php?post_id=' + post_id;
            });
        });
    </script>
</head>
<body>

<div class='container'>

    <!-- Wyświetlanie postów -->
    <div class='posts'>
        <?php
        // Pobierz posty aktualnie zalogowanego użytkownika
        $postQuery = "SELECT * FROM posts WHERE user_id = '$user_id'";
        $postResult = $conn->query($postQuery);

        if ($postResult->num_rows > 0) {
            while ($postRow = $postResult->fetch_assoc()) {
                echo "<div class='post' id='post_" . $postRow['post_id'] . "'>";
                echo "<h2>" . $postRow['title'] . "</h2>";
                echo "<p class='post-content'>" . $postRow['content'] . "</p>";
                echo "<button class='edit-post' data-post-id='" . $postRow['post_id'] . "'>Edytuj post</button>"; // Przycisk edycji posta
                echo "<button class='delete-post' data-post-id='" . $postRow['post_id'] . "'>Usuń post</button>"; // Przycisk usuwania posta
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
        // Pobierz komentarze aktualnie zalogowanego użytkownika
        $commentQuery = "SELECT comments.*, posts.title AS post_title FROM comments JOIN posts ON comments.post_id = posts.post_id WHERE comments.user_id = '$user_id'";
        $commentResult = $conn->query($commentQuery);

        if ($commentResult->num_rows > 0) {
            echo "<div class='post-comments'>";
            while ($commentRow = $commentResult->fetch_assoc()) {
                $comment_id = $commentRow['comment_id'];
                echo "<div class='comment' id='comment_$comment_id'>";
                echo "<h3>Komentarz do posta: " . $commentRow['post_title'] . "</h3>";
                echo "<p class='comment-content'>" . $commentRow['content'] . "</p>";
                echo "<span class='comment-options'>";
                echo "<button class='edit-comment' data-comment-id='$comment_id'>Edytuj</button>";
                echo "<button class='delete-comment' data-comment-id='$comment_id'>Usuń</button>";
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

</body>
</html>
