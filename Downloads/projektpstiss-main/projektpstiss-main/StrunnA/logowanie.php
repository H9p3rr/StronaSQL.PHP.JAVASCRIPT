<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Dane do połączenia z bazą danych
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "bazzz";

    // Tworzenie połączenia z bazą danych
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Sprawdzanie połączenia
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Przetwarzanie danych z formularza logowania
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Zabezpieczenie przed SQL injection
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);

    // Zapytanie sprawdzające czy istnieje użytkownik o podanym loginie i haśle
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    // Sprawdzenie czy zapytanie zwróciło dokładnie jeden wiersz
    if (mysqli_num_rows($result) == 1) {
        // Sprawdzanie czy konto jest potwierdzone przez administratora
        $row = mysqli_fetch_assoc($result);
        if ($row['confirmed_by_admin'] == 1) {
            // Zalogowano pomyślnie
            $_SESSION['username'] = $username;
            $_SESSION['logged_in'] = true; // Ustawienie zmiennej sesyjnej na true
            header("Location: dashboard.php"); // Przekierowanie do strony po zalogowaniu
            exit(); // Zakończenie dalszego wykonywania skryptu
        } else {
            // Konto nie jest jeszcze potwierdzone przez administratora
            $login_error = "Twoje konto nie zostało jeszcze potwierdzone przez administratora.";
        }
    } else {
        // Nieprawidłowe dane logowania
        $login_error = "Nieprawidłowy login lub hasło.";
    }

    // Zamykanie połączenia
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pl-PL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logowanie</title>
    <link rel="stylesheet" href="./CSS/style.css">
    <script src="./Skrypty/skrypty.js"></script>
</head>
<body>
    <div id="container">
        <div id="mySidenav" class="sidenav">
            <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
            <a href="index.php">Strona Główna</a>
            <a href="logowanie.php">Zaloguj Się</a>
            <a href="rejestracja.php">Zarejestruj Się</a>
            <a href="regulaminstowarzyszenia.php">Regulamin Stowarzyszenia</a>
            <?php
                // Sprawdź, czy użytkownik jest zalogowany
                if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
                    // Wyświetl dodatkowe opcje dla zalogowanych użytkowników
                    echo '<a href="profil.php">Mój Profil</a>';
                    echo '<a href="wylogowanie.php">Wyloguj Się</a>';
                }
            ?>
        </div>

        <div id="nav-button">
            <span onclick="openNav()" id="open-nav">MENU</span>
        </div>

        <div class="wrapper">
            <form class="form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <input type="text" class="name formEntry" placeholder="Login" name="username" required />
                <input type="password" class="name formEntry" placeholder="Hasło" name="password" required />
                <button class="submit formEntry">Zaloguj Się</button>
                <div class="signup"><a href="rejestracja.php" class="signupHyperLink">Zarejestruj się</a></div> <!-- Dodany link do rejestracji -->
            </form>
            <?php
                if (isset($login_error)) {
                    echo "<div class='error'>$login_error</div>";
                }
            ?>
        </div>

        <div id="bottom">
            <div class="ContactInformation">
                <span class="Contact"><p>Kontakt:</p></span>
                <div class="ContactMailAndPhone">
                    <span class="PhoneNumber"><p>123 456 789</p></span>
                    <span class="Email"><p>pracaniepraca@wp.pl<p></span>
                </div>
            </div>
            <span class="Rules"><a href="regulamin.php" style="text-decoration: none; color: white"><p>Regulamin</p></a></span>
        </div>
    </div>
</body>
</html>
