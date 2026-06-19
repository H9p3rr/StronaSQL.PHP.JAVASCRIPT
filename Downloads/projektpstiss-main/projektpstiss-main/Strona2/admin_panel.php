<?php
session_start();
include 'conn.php'; // plik z danymi do połączenia z bazą danych

// Połączenie z bazą danych
$conn = new mysqli($servername, $username, $password, $dbname);

// Sprawdzenie, czy użytkownik jest zalogowany jako administrator
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || !isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Pobranie niepotwierdzonych użytkowników z bazy danych
$sql = "SELECT * FROM users WHERE confirmed_by_admin = 0";
$result = $conn->query($sql);

// Funkcja do wysyłania e-maila z danymi użytkownika
function sendUserDataByEmail($email, $username, $password) {
    $to = $email;
    $subject = 'Dane dostępowe do konta';
    $message = 'Witaj ' . $username . ', Twoje konto zostało potwierdzone przez administratora. Oto Twoje dane dostępowe:' . "\n";
    $message .= 'Nazwa użytkownika: ' . $username . "\n";
    $message .= 'Hasło: ' . $password . "\n";
    $headers = 'From: your_email@example.com' . "\r\n" .
        'Reply-To: your_email@example.com' . "\r\n" .
        'X-Mailer: PHP/' . phpversion();
    mail($to, $subject, $message, $headers);
}

// Potwierdzenie użytkownika przez administratora
if (isset($_GET['user_id'])) {
    $userId = $_GET['user_id'];
    $updateSql = "UPDATE users SET confirmed_by_admin = 1 WHERE user_id = $userId";
    if ($conn->query($updateSql) === TRUE) {
        // Pobranie danych użytkownika
        $getUserSql = "SELECT username, password, email FROM users WHERE user_id = $userId";
        $userDataResult = $conn->query($getUserSql);
        if ($userDataResult->num_rows > 0) {
            $userData = $userDataResult->fetch_assoc();
            $username = $userData['username'];
            $password = $userData['password'];
            $email = $userData['email'];
            // Wywołanie funkcji do wysłania danych użytkownika przez e-mail
            sendUserDataByEmail($email, $username, $password);
            echo "Użytkownik został potwierdzony, a dane zostały wysłane.";
        } else {
            echo "Nie można pobrać danych użytkownika.";
        }
    } else {
        echo "Wystąpił błąd podczas potwierdzania użytkownika.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administratora</title>
</head>
<body>

    <h2>Niepotwierdzeni użytkownicy</h2>
    <table>
        <tr>
            <th>Imie i Nazwisko</th>
            <th>Email</th>
            <th>Akcja</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['full_name'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td><a href='confirmus.php?user_id=" . $row['user_id'] . "'>Potwierdź</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3'>Brak niepotwierdzonych użytkowników.</td></tr>";
        }
        ?>
     
    </table>

    <br>
    <a href="logout.php">Wyloguj</a>

</body>
</html>
