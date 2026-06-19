<?php
include 'conn.php';

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Obsługa potwierdzania rejestracji przez administratora
if (isset($_GET['confirm']) && isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
    $sql = "UPDATE Users SET confirmed = 1 WHERE user_id = $user_id";
    if ($conn->query($sql) === TRUE) {
        echo "Rejestracja potwierdzona!";
    } else {
        echo "Błąd podczas potwierdzania rejestracji: " . $conn->error;
    }
}

// Pobranie listy niepotwierdzonych rejestracji
$sql = "SELECT * FROM Users WHERE confirmed = 0";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administracyjny</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Panel administracyjny - Potwierdzanie rejestracji</h2>

    <table>
        <thead>
            <tr>
                <th>Użytkownik</th>
                <th>Email</th>
                <th>Akcja</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>".$row["username"]."</td>";
                    echo "<td>".$row["email"]."</td>";
                    echo "<td><a href='confirm_registration.php?user_id=".$row["user_id"]."'>Potwierdź rejestrację</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>Brak niepotwierdzonych rejestracji.</td></tr>";
            }
            ?>

        </tbody>
    </table>
    <?php
$conn->close();
?>
<?php
include 'conn.php';

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
    $sql = "UPDATE Users SET confirmed = 1 WHERE user_id = $user_id";
    if ($conn->query($sql) === TRUE) {
        echo "Rejestracja potwierdzona!";
    } else {
        echo "Błąd podczas potwierdzania rejestracji: " . $conn->error;
    }
} else {
    echo "Nieprawidłowe żądanie.";
}

$conn->close();
?>
</body>
</html>


