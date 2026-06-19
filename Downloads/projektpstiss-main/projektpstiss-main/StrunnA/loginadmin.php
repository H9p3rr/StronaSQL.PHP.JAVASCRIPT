<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <link rel="stylesheet" href="./CSS/style.css">
    <script src="./Skrypty/skrypty.js"></script>
</head>
<body>
    <?php
    session_start();
    include 'conn.php'; // plik z danymi do połączenia z bazą danych

    // Połączenie z bazą danych
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Funkcja logowania
    function login($username, $password, $conn) {
        $sql = "SELECT * FROM administrators WHERE username='$username' AND password='$password'";
        $result = $conn->query($sql);
        if ($result->num_rows == 1) {
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $username;
            header("Location: admin_panel.php");
        } else {
            echo "Nieprawidłowe dane logowania!";
        }
    }

    // Funkcja wylogowywania
    function logout() {
        session_destroy();
        header("Location: login.php");
    }

    // Funkcja potwierdzania rejestracji użytkownika przez administratora
    function confirmRegistration($userId, $conn) {
        $sql = "UPDATE Users SET confirmed_by_admin = 1 WHERE user_id = $userId";
        if ($conn->query($sql) === TRUE) {
            echo "Rejestracja potwierdzona!";
        } else {
            echo "Błąd podczas potwierdzania rejestracji: " . $conn->error;
        }
    }

    // Sprawdzenie, czy zalogowany
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == true) {
        // Wylogowanie
        if (isset($_GET['action']) && $_GET['action'] == 'logout') {
            logout();
        }

        // Potwierdzenie rejestracji
        if (isset($_GET['action']) && $_GET['action'] == 'confirm' && isset($_GET['user_id'])) {
            confirmRegistration($_GET['user_id'], $conn);
        }

        // Tutaj możesz dodać inne funkcje, takie jak wyświetlanie listy użytkowników, edycja danych itp.

    } else {
        // Logowanie
        if (isset($_POST['login'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];
            login($username, $password, $conn);
        } else {
            // Wyświetlenie formularza logowania
    ?>
    <div class="wrapper">
            <form action="" method="post">
            <input type="text" class="name formEntry" placeholder="Login" name="username"><br>
               <input type="password" class="name formEntry" placeholder="Hasło" name="password"><br>
                <input type="submit" class="submit formEntry" name="login" value="Login">
            </form>
        </div>   
    <?php
        }
    }
    ?>
</body>
</html>
