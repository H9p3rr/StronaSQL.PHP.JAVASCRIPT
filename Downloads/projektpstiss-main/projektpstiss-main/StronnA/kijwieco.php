<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bazzz";

// Tworzenie połączenia
$conn = new mysqli($servername, $username, $password, $dbname);

// Sprawdzanie połączenia
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Zabezpieczenie przed SQL injection
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);
    
    // Zapytanie sprawdzające czy istnieje użytkownik o podanym loginie i haśle, oraz czy konto jest potwierdzone przez admina
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password' AND confirmed_by_admin = 1";
    $result = mysqli_query($conn, $sql);

    // Debugowanie - wyświetlenie liczby wierszy w wyniku zapytania
    echo "Liczba wierszy w wyniku zapytania: " . mysqli_num_rows($result) . "<br>";

    // Sprawdzenie czy zapytanie zwróciło dokładnie jeden wiersz
    if (mysqli_num_rows($result) == 1) {
        // Zalogowano pomyślnie
        $_SESSION['username'] = $username;
        header("Location: dasbord.php"); // Przekierowanie do strony po zalogowaniu
        exit();
    } else {
        // Sprawdzenie czy istnieje konto o podanym loginie, ale nie jest jeszcze potwierdzone
        $sql_unconfirmed = "SELECT * FROM users WHERE username='$username' AND confirmed_by_admin = 0";
        $result_unconfirmed = mysqli_query($conn, $sql_unconfirmed);
        
        // Debugowanie - wyświetlenie liczby wierszy w wyniku drugiego zapytania
        echo "Liczba wierszy w wyniku drugiego zapytania: " . mysqli_num_rows($result_unconfirmed) . "<br>";
        
        if (mysqli_num_rows($result_unconfirmed) == 1) {
            // Konto nie jest jeszcze potwierdzone
            echo "Twoje konto nie zostało jeszcze potwierdzone przez administratora.";
        } else {
            // Nieprawidłowe dane logowania
            echo "Nieprawidłowy login lub hasło.";
        }
    }
}
?>
