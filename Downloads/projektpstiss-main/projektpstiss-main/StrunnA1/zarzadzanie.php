<?php
session_start();
include 'conn.php'; // plik z danymi do połączenia z bazą danych

// Połączenie z bazą danych
$conn = new mysqli($servername, $username, $password, $dbname);

// Sprawdzenie, czy użytkownik jest zalogowany jako administrator
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || !isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: loginadmin.php");
    exit();
}

// Zdefiniowanie zmiennej dla wyszukiwania
$search = "";

// Sprawdzenie, czy formularz wyszukiwania został wysłany
if (isset($_POST['search'])) {
    $search = $_POST['search'];
}

// Pobranie wszystkich użytkowników z bazy danych
$sql = "SELECT * FROM users WHERE imie LIKE '%$search%' OR nazwisko LIKE '%$search%'";
$result = $conn->query($sql);

// Usunięcie użytkownika
if (isset($_GET['delete_user_id'])) {
    $delete_user_id = $_GET['delete_user_id'];
    
    // Usunięcie komentarzy użytkownika z tabeli comments
    $delete_comments_sql = "DELETE FROM comments WHERE user_id = $delete_user_id";
    if ($conn->query($delete_comments_sql) === TRUE) {
        // Usunięcie postów użytkownika z tabeli posts
        $delete_posts_sql = "DELETE FROM posts WHERE user_id = $delete_user_id";
        if ($conn->query($delete_posts_sql) === TRUE) {
            // Usunięcie rekordów związanych z użytkownikiem z tabeli instruktor
            $delete_instruktor_sql = "DELETE FROM instruktor WHERE user_id = $delete_user_id";
            if ($conn->query($delete_instruktor_sql) === TRUE) {
                // Usunięcie rekordów związanych z użytkownikiem z tabeli sedzia
                $delete_sedzia_sql = "DELETE FROM sedzia WHERE user_id = $delete_user_id";
                if ($conn->query($delete_sedzia_sql) === TRUE) {
                    // Usunięcie rekordów związanych z użytkownikiem z tabeli firmy
                    $delete_firmy_sql = "DELETE FROM firmy WHERE user_id = $delete_user_id";
                    if ($conn->query($delete_firmy_sql) === TRUE) {
                        // Usunięcie użytkownika z tabeli users
                        $delete_user_sql = "DELETE FROM users WHERE user_id = $delete_user_id";
                        if ($conn->query($delete_user_sql) === TRUE) {
                            echo "<script>alert('Użytkownik został pomyślnie usunięty.')</script>";
                            // Przeładuj stronę, aby odświeżyć widok użytkowników
                            echo "<script>window.location.href = 'zarzadzanie.php';</script>";
                        } else {
                            echo "Błąd usuwania użytkownika: " . $conn->error;
                        }
                    } else {
                        echo "Błąd usuwania rekordów powiązanych z użytkownikiem z tabeli firmy: " . $conn->error;
                    }
                } else {
                    echo "Błąd usuwania rekordów powiązanych z użytkownikiem z tabeli sedzia: " . $conn->error;
                }
            } else {
                echo "Błąd usuwania rekordów powiązanych z użytkownikiem z tabeli instruktor: " . $conn->error;
            }
        } else {
            echo "Błąd usuwania postów użytkownika: " . $conn->error;
        }
    } else {
        echo "Błąd usuwania komentarzy użytkownika: " . $conn->error;
    }
}

// Wylogowanie
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: loginadmin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administratora - Zarządzanie użytkownikami</title>
    <link rel="stylesheet" href="./CSS/style.css">
    <script src="./Skrypty/skrypty.js"></script>
    <style>
        table {
            margin-top: 15px;
            border-collapse: collapse;
            width: 100%;
            padding: 8px;
        }
        th, td {
            border: 1px solid rgb(21, 21, 21);
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: rgb(21, 21, 21);
            color: white;
        }
        .zarzadzanieuzyt{
            margin: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="zarzadzanieuzyt">
    <h2>Zarządzanie użytkownikami</h2>
    <form method="post">
        <input type="text" name="search" placeholder="Wyszukaj po imieniu lub nazwisku" value="<?php echo $search; ?>">
        <button type="submit">Szukaj</button>
    </form>
    <table>
        <tr>
            <th>ID</th>
            <th>Imię</th>
            <th>Nazwisko</th>
            <th>Email</th>
            <th>Login</th>
            <th>Hasło</th>
            <th>Akcja</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['user_id'] . "</td>";
                echo "<td>" . $row['imie'] . "</td>";
                echo "<td>" . $row['nazwisko'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . $row['username'] . "</td>";
                echo "<td>" . $row['password'] . "</td>";
                echo "<td><a href='zarzadzanie.php?delete_user_id=" . $row['user_id'] . "'>Usuń</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>Brak użytkowników do wyświetlenia.</td></tr>";
        }
        ?>
    </table>
    <br>
    <a href="logout.php">Wyloguj</a>
    <br>
    <a href="admin_panel.php">Powrót do panelu administratora</a>
    <a href="nowyadmin.php">Dodanie nowego administratora</a>
    <a href="postadmin.php">Zarzadzanie postami</a>
</div>
</body>
</html>
