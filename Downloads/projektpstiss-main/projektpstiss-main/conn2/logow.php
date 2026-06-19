<?php
session_start();

// Dane do połączenia z bazą danych
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "buzu";

// Utworzenie połączenia z bazą danych
try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        throw new Exception("Błąd połączenia z bazą danych: " . $conn->connect_error);
    }
} catch (Exception $e) {
    die($e->getMessage());
}

// Sprawdzenie, czy formularz został wysłany
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sprawdzenie, czy istnieje połączenie z bazą danych
    if (!$conn) {
        die("Błąd połączenia z bazą danych. Spróbuj ponownie później.");
    }

    // Przygotowanie zapytania SQL
    $stmt = $conn->prepare("SELECT user_id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username_param);

    // Ustawienie parametrów i wykonanie zapytania
    $username_param = $_POST["username"];
    $stmt->execute();

    // Pobranie wyników zapytania
    $result = $stmt->get_result();

    // Sprawdzenie, czy użytkownik istnieje i czy hasło się zgadza
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($_POST["password"], $row["password"])) {
            // Ustawienie zmiennych sesyjnych
            $_SESSION["loggedin"] = true;
            $_SESSION["user_id"] = $row["user_id"];
            $_SESSION["username"] = $row["username"];

            // Przekierowanie użytkownika do panelu sterowania po zalogowaniu
            header("location: dashboard.php");
            exit;
        } else {
            // Komunikat błędu, gdy hasło jest nieprawidłowe
            echo "Nieprawidłowe hasło.";
        }
    } else {
        // Komunikat błędu, gdy użytkownik nie istnieje
        echo "Nie znaleziono użytkownika o podanej nazwie.";
    }

    // Zamknięcie połączenia z bazą danych
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logowanie</title>
</head>
<body>

<h2>Logowanie</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <div>
        <label for="username">Nazwa użytkownika:</label>
        <input type="text" name="username" id="username" required>
    </div>
    <div>
        <label for="password">Hasło:</label>
        <input type="password" name="password" id="password" required>
    </div>
    <div>
        <input type="submit" value="Zaloguj">
    </div>
</form>

</body>
</html>
