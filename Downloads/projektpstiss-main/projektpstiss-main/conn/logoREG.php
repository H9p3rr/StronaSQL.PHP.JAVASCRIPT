<?php
session_start();

// Połączenie z bazą danych
include 'conn.php';
// Sprawdzenie, czy formularz logowania został przesłany
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sprawdzenie poprawności danych logowania
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $conn = new mysqli($servername, $username, $password, $dbname);
        
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        
        // Pobranie danych z formularza logowania
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        // Zabezpieczenie przed atakami SQL Injection
        $username = mysqli_real_escape_string($conn, $username);
        $password = mysqli_real_escape_string($conn, $password);
        
        // Zapytanie sprawdzające poprawność danych logowania
        $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $result = $conn->query($sql);
        
        if ($result->num_rows == 1) {
            // Zalogowano pomyślnie, ustawienie sesji
            $_SESSION['username'] = $username;
            header("Location: panel_admin.php");
            exit();
        } else {
            // Błąd logowania
            $login_error = "Nieprawidłowa nazwa użytkownika lub hasło.";
        }
        
        $conn->close();
    }
}

// Sprawdzenie, czy użytkownik jest zalogowany
if (isset($_SESSION['username'])) {
    header("Location: panel_admin.php");
    exit();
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
    <?php if (isset($login_error)) echo "<p>$login_error</p>"; ?>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="username">Nazwa użytkownika:</label><br>
        <input type="text" id="username" name="username" required><br>
        <label for="password">Hasło:</label><br>
        <input type="password" id="password" name="password" required><br><br>
        <input type="submit" value="Zaloguj">
    </form>
</body>
</html>
