<?php
session_start();

// Sprawdzenie, czy użytkownik jest zalogowany
if (!isset($_SESSION['username'])) {
    // Jeśli użytkownik nie jest zalogowany, przekierowanie na stronę logowania
    header("Location: login.php");
    exit();
}

// Połączenie z bazą danych
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bazzz";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Połączenie nieudane: " . $conn->connect_error);
}

$username = $_SESSION['username']; // Pobranie nazwy zalogowanego użytkownika

// Pobranie user_id na podstawie username z tabeli users
$sql_user = "SELECT user_id FROM users WHERE username = '$username'";
$result_user = $conn->query($sql_user);

if ($result_user->num_rows > 0) {
    $row_user = $result_user->fetch_assoc();
    $user_id = $row_user['user_id']; // Pobranie user_id

    // Pobranie informacji o instruktorze na podstawie user_id
    $sql = "SELECT * FROM instruktor WHERE user_id = $user_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $instruktor_id = $row['instruktor_id']; // Pobranie ID instruktora

        // Sprawdzenie, czy formularz został przesłany
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $status = $_POST['status'];
            $unavailable_dates = $_POST['unavailable_dates'];

            // Aktualizacja statusu dostępności instruktora w bazie danych
            $update_sql = "UPDATE instruktor SET status='$status', unavailable_dates='$unavailable_dates' WHERE instruktor_id=$instruktor_id";
            if ($conn->query($update_sql) === TRUE) {
                $message = "Status dostępności instruktora został zaktualizowany pomyślnie.";
            } else {
                $message = "Błąd podczas aktualizacji statusu dostępności instruktora: " . $conn->error;
            }
        }
    } else {
        // Obsługa przypadku, gdy nie znaleziono instruktora dla podanego user_id
        $message = "Nie znaleziono instruktora dla użytkownika o nazwie $username.";
    }
} else {
    // Obsługa przypadku, gdy nie znaleziono user_id dla podanej nazwy użytkownika
    $message = "Nie znaleziono użytkownika o nazwie $username.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zmiana dostępności instruktora</title>
    <link href='../CSS/main.css' rel='stylesheet' />
    <script src="../Skrypty/skrypty.js"></script>
</head>
<body>
    <div id="mySidenav" class="sidenav">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
        <a href="index.php">Strona Główna</a>
        <a href="logowanie.php">Zaloguj Się</a>
        <a href="rejestracja.php">Zarejestruj Się</a>
        <a href="regulaminstowarzyszenia.php">Regulamin Stowarzyszenia</a>
        <?php
            // Sprawdź, czy użytkownik jest zalogowany
            if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
                // Wyświetl dodatkowe opcje dla zalogowanych użytkowników
                echo '<a href="profil.php">Mój Profil</a>';
                echo '<a href="wylogowanie.php">Wyloguj Się</a>';
            }
        ?>
    </div>

    <div id="nav-button">
        <span onclick="openNav()" id="open-nav">menu</span>
    </div>
    <div id="paneldostepnosci">
    <h2>Zmień swoją dostępność jako instruktor</h2>
    <?php if (isset($message)) echo "<p>$message</p>"; ?>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="status">Nowy status:</label>
        <select name="status" id="status">
            <option value="Dostępny">Dostępny</option>
            <option value="Niedostępny">Niedostępny</option>
        </select>
        <br><br>
        <label for="unavailable_dates">Niedostępne daty:</label>
        <input type="text" name="unavailable_dates" id="unavailable_dates" placeholder="Wprowadź niedostępne daty">
        <br><br>
        <input type="submit" value="Zaktualizuj status">
    </form>
    </div>
</body>
</html>
