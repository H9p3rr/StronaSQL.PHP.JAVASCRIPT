<?php
session_start();
include 'conn.php'; // plik z danymi do połączenia z bazą danych

// Połączenie z bazą danych
$conn = new mysqli($servername, $username, $password, $dbname);

// Sprawdzenie połączenia
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sprawdzenie, czy użytkownik jest zalogowany jako administrator
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || !isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: loginadmin.php");
    exit();
}

// Generowanie losowego hasła i nazwy użytkownika
$password = generateRandomString(10); // 10 znaków losowego hasła
$username = generateRandomString(8); // 8 znaków losowej nazwy użytkownika

// Sprawdzenie, czy formularz został wysłany
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $imie = $_POST['imie'];
    $nazwisko = $_POST['nazwisko'];

    // Dodanie nowego administratora do bazy danych
    $insert_admin_sql = "INSERT INTO administrators (imie, nazwisko, email, username, password) VALUES ('$imie', '$nazwisko', '$email', '$username', '$password')";
    if ($conn->query($insert_admin_sql) === TRUE) {
        echo "<script>alert('Nowy administrator został pomyślnie dodany.')</script>";
        // Przeładuj stronę, aby wyczyścić formularz
        echo "<script>window.location.href = 'nowyadmin.php';</script>";
    } else {
        echo "Błąd dodawania administratora: " . $conn->error;
    }
}

// Funkcja do generowania losowego ciągu znaków
function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj nowego administratora</title>
    <link rel="stylesheet" href="./CSS/style.css">
    <script src="./Skrypty/skrypty.js"></script>
    <style>
        .dodanieadmina{
            margin: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="dodanieadmina">
    <h2>Dodaj nowego administratora</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>
        <label for="imie">Imię:</label><br>
        <input type="text" id="imie" name="imie" required><br><br>
        <label for="nazwisko">Nazwisko:</label><br>
        <input type="text" id="nazwisko" name="nazwisko" required><br><br>
        <input type="submit" value="Dodaj administratora">
    </form>
    <br>
    <a href="logout.php">Wyloguj</a>
    <br>
    <a href="admin_panel.php">Powrót do panelu administratora</a>
    <a href="zarzadzanie.php">Zarządzanie użytkownikami</a>
    <a href="postadmin.php">Zarzadzanie postami</a>
</div>
</body>
</html>
