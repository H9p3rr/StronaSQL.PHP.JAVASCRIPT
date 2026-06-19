<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Strona z postami</title>
    <link href='../CSS/main.css' rel='stylesheet' />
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
        /* Stylowanie kolorów dla różnych poziomów */
        .level-1 {
            background-color: #C8E6C9; /* Zielony */
        }
        .level-2 {
            background-color: #FFE082; /* Pomarańczowy */
        }
        .level-3 {
            background-color: #FFCDD2; /* Czerwony */
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        var loggedInUserId = "<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ''; ?>";

        function addComment(postId) {
            var commentContent = $("textarea[name='comment_content-" + postId + "']").val();
            $.ajax({
                type: "POST",
                url: "add_comment.php",
                data: {
                    post_id: postId,
                    comment_content: commentContent,
                    user_id: loggedInUserId
                },
                success: function(response) {
                    showComments(null, postId);
                    $("textarea[name='comment_content-" + postId + "']").val("");
                },
                error: function(xhr, status, error) {
                    alert("Błąd: " + error);
                }
            });
        }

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
                            var commentUserId = $(this).data('user-id');
                            if (commentUserId === loggedInUserId) {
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

        // Pozostała część twojego JavaScriptu
    </script>
</head>
<body>
<a href="/StrunnA/dashboard.php" id="pow" style=" background-color: orange;
    color: black;
    cursor: pointer;
    padding: 16px 32px;
    
    font-size: 20px;">Powrót do strony głównej</a>

<a href="dodawaniepostu.php" id="pew" style="position: absolute; top: 10px; right: 10px; text-decoration: none; background-color: orange;
    color: black;
    cursor: pointer;
    padding: 16px 32px;
    font-size: 20px;">Dodaj post</a>
<a href="panel.php" id="poee" style="position: absolute; top: 30px; right: 10px; text-decoration: none; orange;
    color: black;
    cursor: pointer;
    padding: 16px 32px;
    margin-top: 0.5cm;
    font-size: 20px;">Panel zarządzania</a>


<h1>Lista postów</h1>

<form action="logout.php" method="post">
  
</form>

<!-- Formularz do sortowania po kolorze -->
<form action="wyswietlenie.php" method="get" style="margin: 15px; font-size: 20px;">
    <label for="color">Sortuj po poziomie:</label>
    <select id="color" name="color">
        <option value="green">Zielony</option>
        <option value="orange">Pomarańczowy</option>
        <option value="red">Czerwony</option>
    </select>
    <input type="submit" value="Sortuj">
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

// Dodajemy zapytanie do sortowania po kolorze, jeśli kolor został wybrany
if (isset($_GET['color'])) {
    $color = $_GET['color'];
    $sql = "SELECT posts.*, users.imie AS author_name, users.nazwisko AS author_lastname 
            FROM posts 
            LEFT JOIN users ON posts.user_id = users.user_id
            WHERE posts.color = '$color'
            ORDER BY posts.post_id DESC";
} else {
    // Domyślne zapytanie, jeśli kolor nie został wybrany
    $sql = "SELECT posts.*, users.imie AS author_name, users.nazwisko AS author_lastname 
            FROM posts 
            LEFT JOIN users ON posts.user_id = users.user_id
            ORDER BY posts.post_id DESC";
}

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Określenie klasy CSS na podstawie koloru
        $colorClass = '';
        switch ($row['color']) {
            case 'green':
                $colorClass = 'level-1';
                break;
            case 'orange':
                $colorClass = 'level-2';
                break;
            case 'red':
                $colorClass = 'level-3';
                break;
            default:
                $colorClass = ''; // Domyślna wartość, jeśli kolor nie został określony
        }

        echo "<div class='comment-container $colorClass'>";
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
