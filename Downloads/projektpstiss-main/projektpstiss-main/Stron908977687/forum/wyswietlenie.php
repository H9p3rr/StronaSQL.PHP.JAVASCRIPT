<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Strona z postami</title>
    <style>
        .comment-container {
            margin-bottom: 20px;
            border: 1px solid #ccc;
            padding: 10px;
        }
        .comment {
            border: 1px solid #ccc;
            padding: 10px;
            margin-top: 10px;
        }
        .comment-options {
            margin-top: 10px;
            display: none;
        }
        .comments-container {
            border: 1px solid #ccc;
            padding: 10px;
            display: none;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        var loggedInUsername = "<?php echo isset($_SESSION['username']) ? $_SESSION['username'] : ''; ?>";
        
        // Funkcja do obsługi kliknięcia przycisku "Pokaż komentarze"
        function showComments(button, postId) {
            var commentsContainer = $("#comments-container-" + postId);
            var commentForm = $("#comment-form-post-" + postId);
            if (commentsContainer.css("display") === "none") {
                // Pobierz komentarze za pomocą AJAX
                $.ajax({
                    type: "GET",
                    url: "get_comments.php",
                    data: {
                        post_id: postId
                    },
                    success: function(response) {
                        commentsContainer.html(response);
                        commentsContainer.show();
                        commentForm.show();
                        // Pokaż opcje edycji i usuwania komentarzy tylko dla właściciela
                        commentsContainer.find('.comment').each(function() {
                            var commentUsername = $(this).data('username');
                            if (commentUsername === loggedInUsername) {
                                $(this).find('.comment-options').show();
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        alert("Błąd: " + error); // Wyświetl alert z informacją o błędzie AJAX
                    }
                });
            } else {
                commentsContainer.hide();
                commentForm.hide();
            }
        }

        // Funkcja do dodawania komentarzy
        function addComment(postId) {
            var commentContent = $("textarea[name='comment_content-" + postId + "']").val();
            $.ajax({
                type: "POST",
                url: "add_comment.php",
                data: {
                    post_id: postId,
                    comment_content: commentContent
                },
                success: function(response) {
                    // Odśwież komentarze
                    showComments(null, postId);
                    // Usuń tekst z pola tekstowego po dodaniu komentarza
                    $("textarea[name='comment_content-" + postId + "']").val("");
                },
                error: function(xhr, status, error) {
                    alert("Błąd: " + error);
                }
            });
        }

        // Funkcja do edytowania komentarza
        function editComment(commentId) {
            var newContent = prompt("Wprowadź nową treść komentarza:");
            if (newContent !== null && newContent !== "") {
                $.ajax({
                    type: "POST",
                    url: "edit_comment.php",
                    data: {
                        comment_id: commentId,
                        new_content: newContent
                    },
                    success: function(response) {
                        // Odśwież komentarze
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        alert("Błąd: " + error);
                    }
                });
            }
        }

        // Funkcja do usuwania komentarza
        function deleteComment(commentId) {
            var confirmDelete = confirm("Czy na pewno chcesz usunąć ten komentarz?");
            if (confirmDelete) {
                $.ajax({
                    type: "POST",
                    url: "delete_comment.php",
                    data: {
                        comment_id: commentId
                    },
                    success: function(response) {
                        // Odśwież komentarze
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        alert("Błąd: " + error);
                    }
                });
            }
        }

        // Ukryj komentarze i formularze po załadowaniu strony
        $(document).ready(function() {
            $(".comments-container").hide();
            $(".comment-form").hide();
        });
    </script>
</head>
<body>

<a href="dodawaniepostu.php" style="position: absolute; top: 10px; right: 10px;">Dodaj post</a>
<a href="panel.php" style="position: absolute; top: 30px; right: 10px;">Panel zarządzania</a>
<a href="dashboard.php">Powrót do poprzedniej strony</a>

<h1>Lista postów</h1>

<form action="logout.php" method="post">
    <input type="submit" value="Wyloguj">
</form>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "bazzz";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT posts.*, users.imie AS author_name, users.nazwisko AS author_lastname 
        FROM posts 
        LEFT JOIN users ON posts.user_id = users.user_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<div class='comment-container'>";
        echo "<h2>" . $row["title"] . "</h2>";
        echo "<p>" . $row["content"] . "</p>";
        echo "<p>Autor: " . $row["author_name"] . " " . $row["author_lastname"] . "</p>";
        echo "<button onclick='showComments(this, " . $row["post_id"] . ")'>Pokaż komentarze</button>";
        echo "<div class='comments-container' id='comments-container-" . $row["post_id"] . "'></div>";
        echo "<form class='comment-form' style='display:none;' id='comment-form-post-" . $row["post_id"] . "'>";
        echo "<input type='hidden' name='post_id' value='" . $row["post_id"] . "'>";
        echo "<textarea name='comment_content-" . $row["post_id"] . "' placeholder='Dodaj komentarz...' required></textarea><br>";
        echo "<input type='button' value='Dodaj komentarz' onclick='addComment(" . $row["post_id"] . ")'>";
        echo "</form>";
        echo "</div>";
    }
} else {
    echo "Brak postów do wyświetlenia.";
}
?>

</body>
</html>
