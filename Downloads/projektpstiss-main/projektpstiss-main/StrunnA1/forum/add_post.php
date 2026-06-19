<?php
// Dane do połączenia z bazą danych
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bazzz";

// Rozpoczęcie sesji
session_start();

// Sprawdzanie czy użytkownik jest zalogowany
if (!isset($_SESSION['username'])) {
    // Jeśli użytkownik nie jest zalogowany, przekieruj go do strony logowania
    header("Location: login.php");
    exit();
}

// Pobieranie nazwy użytkownika z sesji
$author = $_SESSION['username'];

// Tworzenie połączenia z bazą danych
$conn = new mysqli($servername, $username, $password, $dbname);

// Sprawdzanie połączenia
if ($conn->connect_error) {
    die("Połączenie nieudane: " . $conn->connect_error);
}

// Sprawdzanie czy dane formularza zostały przesłane
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sprawdzanie czy wszystkie wymagane pola zostały uzupełnione
    if (isset($_POST['titlepost']) && isset($_POST['content'])) {
        // Pobieranie danych z formularza i zabezpieczanie przed atakami SQL injection
        $title = htmlspecialchars($_POST['titlepost']);
        $content = htmlspecialchars($_POST['content']);
        $author = $_SESSION['username'];
        $color = $_POST['color']; // Pobranie wybranego koloru z formularza

        // Pobranie identyfikatora użytkownika z bazy danych na podstawie nazwy użytkownika w sesji
        $sql_user_id = "SELECT user_id FROM users WHERE username = ?";
        $stmt_user_id = $conn->prepare($sql_user_id);
        $stmt_user_id->bind_param("s", $author);
        $stmt_user_id->execute();
        $result_user_id = $stmt_user_id->get_result();
        $user_row = $result_user_id->fetch_assoc();
        $user_id = $user_row['user_id'];

        // Zapytanie SQL do dodawania posta
        $sql = "INSERT INTO posts (title, content, author, user_id, color) VALUES (?, ?, ?, ?, ?)";

        // Przygotowanie zapytania
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            echo "Błąd przy przygotowywaniu zapytania: " . $conn->error;
        } else {
            // Bindowanie parametrów
            $stmt->bind_param("sssis", $title, $content, $author, $user_id, $color);

            // Wykonanie zapytania
            if ($stmt->execute()) {
                echo "Nowy post został dodany pomyślnie.";
                // Przekierowanie użytkownika do pliku wyswietlenie.php po dodaniu postu
                header("Location: wyswietlenie.php");
                exit(); // Upewniamy się, że nie będzie kontynuowana żadna inna operacja po przekierowaniu
            } else {
                echo "Błąd: " . $stmt->error;
            }

            // Zamknięcie zapytania
            $stmt->close();
        }
    } else {
        echo "Nie uzupełniono wszystkich wymaganych pól.";
    }
} else {
    echo "Błąd: Nieprawidłowe żądanie.";
}

// Zamykanie połączenia
$conn->close();
?>
