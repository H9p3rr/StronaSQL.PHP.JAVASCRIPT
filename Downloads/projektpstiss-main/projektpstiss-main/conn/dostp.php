<?php

include 'conn.php';

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Obsługa formularza ustawiania terminów dostępności
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['availability_start']) && isset($_POST['availability_end'])) {
    // Pobranie danych z formularza
    $availability_start = $_POST['availability_start'];
    $availability_end = $_POST['availability_end'];

    // Wstawienie danych do bazy danych
    $sql = "INSERT INTO Instructors (user_id, availability_start, availability_end) VALUES ('$user_id', '$availability_start', '$availability_end')";
    if ($conn->query($sql) === TRUE) {
        echo "Terminy dostępności zostały zaktualizowane!";
    } else {
        echo "Błąd podczas aktualizacji terminów dostępności: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel instruktora</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Panel instruktora - Ustaw terminy dostępności</h2>

    <form action="instruktor_panel.php" method="post">
        <label for="availability_start">Data rozpoczęcia dostępności:</label>
        <input type="datetime-local" id="availability_start" name="availability_start" required><br><br>
        <label for="availability_end">Data zakończenia dostępności:</label>
        <input type="datetime-local" id="availability_end" name="availability_end" required><br><br>
        <input type="submit" value="Zaktualizuj terminy dostępności">
    </form>

</body>
</html>

<?php
$conn->close();
?>
