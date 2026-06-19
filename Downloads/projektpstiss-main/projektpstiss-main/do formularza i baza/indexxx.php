<?php
// Połączenie z bazą danych
$servername = "localhost";
$username = "username";
$password = "password";
$dbname = "myDB";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Obsługa formularza rejestracji
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pobranie danych z formularza
    $username = $_POST['username'];
    $password = $_POST['password'];
    // Pozostałe dane użytkownika

    // Wstawienie danych do bazy danych (zakładając, że dane są poprawnie walidowane i hashowane)
    $sql = "INSERT INTO Users (username, password, ...) VALUES ('$username', '$password', ...)";
    if ($conn->query($sql) === TRUE) {
        echo "Rejestracja zakończona sukcesem!";
    } else {
        echo "Błąd podczas rejestracji: " . $conn->error;
    }
}

// Pobranie danych instruktorów z bazy danych
$sql = "SELECT Users.full_name, Instructors.availability_start, Instructors.availability_end FROM Instructors JOIN Users ON Instructors.user_id = Users.user_id";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gentelman's Shootingclub</title>
    <link rel="icon" type="image/x-icon" href="img/LogoZ.png">
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

    <header>
        <a  href="index.html">
            <img src="img/Logo.png" alt="Zdjęcie">
        </a>
        <h2>
            GENTLEMEN'S SHOOTING CLUB
        </h2>
    </header>

    <!-- Formularz rejestracji -->
    <div id="formularz">
        <!-- Tutaj znajduje się kod formularza rejestracji -->
    </div>

    <!-- Wyświetlanie dostępności instruktorów -->
    <div id="availability">
        <h3>Dostępność instruktorów</h3>
        <table>
            <thead>
                <tr>
                    <th>Imię i nazwisko</th>
                    <th>Dostępność</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr><td>".$row["full_name"]."</td><td>".$row["availability_start"]." - ".$row["availability_end"]."</td></tr>";
                    }
                } else {
                    echo "Brak dostępnych instruktorów.";
                }
                ?>
            </tbody>
        </table>
    </div>

    <footer>
        © Gentlemans Shooting Club | Wszystkie prawa zastrzeżone 
    </footer>
</body>
</html>
