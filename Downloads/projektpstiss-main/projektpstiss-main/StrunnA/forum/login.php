<?php
session_start();

// Dane do połączenia z bazą danych
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bazzz";

// Tworzenie połączenia z bazą danych
$conn = new mysqli($servername, $username, $password, $dbname);

// Sprawdzanie połączenia
if ($conn->connect_error) {
    die("Połączenie nieudane: " . $conn->connect_error);
}

// Sprawdzanie czy formularz został przesłany
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pobieranie danych z formularza
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Zapytanie SQL w celu weryfikacji danych logowania
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    // Sprawdzanie wyniku zapytania
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];

        // Przekierowanie po zalogowaniu
        header("Location: dodawaniepostu.php");
        exit();
    } else {
        // Błąd logowania
        $error = "Nieprawidłowa nazwa użytkownika lub hasło.";
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logowanie</title>
</head>
<body>

<h2>Logowanie</h2>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label for="username">Nazwa użytkownika:</label><br>
    <input type="text" id="username" name="username" required><br>
    <label for="password">Hasło:</label><br>
    <input type="password" id="password" name="password" required><br>
    <input type="submit" value="Zaloguj się">
</form>

<?php
// Wyświetlanie komunikatu o błędzie (jeśli istnieje)
if (isset($error)) {
    echo "<p style='color: red;'>$error</p>";
}
?>

</body>
</html>
