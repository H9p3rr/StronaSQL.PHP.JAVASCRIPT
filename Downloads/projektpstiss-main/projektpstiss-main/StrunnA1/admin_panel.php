<?php
session_start();
include 'conn.php'; // plik z danymi do połączenia z bazą danych

// Połączenie z bazą danych
$conn = new mysqli($servername, $username, $password, $dbname);

// Sprawdzenie, czy użytkownik jest zalogowany jako administrator
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || !isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: loginadmin.php");
    exit();
}

// Sprawdzenie, czy ciasteczko logout jest ustawione, jeśli tak, zakończ sesję
if (isset($_COOKIE['logout']) && $_COOKIE['logout'] == 1) {
    session_start();
    session_destroy();
    setcookie("logout", "", time() - 3600, "/"); // Usuń ciasteczko
    header("Location: index.php"); // Przekierowanie na stronę logowania administratora
    exit(); // Zakończ skrypt PHP
}

// Pobranie niepotwierdzonych użytkowników z bazy danych wraz z danymi z tabel "instruktor", "sedzia" i "firmy"
$sql = "SELECT users.user_id, users.imie, users.nazwisko, users.email, instruktor.rodzaj_licencji_instruktorskiej, instruktor.numer_licencji, instruktor.ktory_wydal, instruktor.status,
        sedzia.nr_licencji_sedziowskiej, sedzia.stopien, sedzia.rok_wydania,
        firmy.nazwa_firmy, firmy.nip_krs, firmy.kraj_firmy, firmy.miejscowosc_firmy, firmy.ulica_firmy, firmy.nr_domu_firmy, firmy.nr_lokalu_firmy,
        firmy.wojewodztwo_firmy, firmy.kod_pocztowy_firmy, firmy.info_o_strzelnicy
        FROM users
        LEFT JOIN instruktor ON users.user_id = instruktor.user_id
        LEFT JOIN sedzia ON users.user_id = sedzia.user_id
        LEFT JOIN firmy ON users.user_id = firmy.user_id
        WHERE users.confirmed_by_admin = 0";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administratora</title>
    <link rel="stylesheet" href="./CSS/style.css">
    <script src="./Skrypty/skrypty.js"></script>
</head>
<body>
<div class="kontenerpotwierdz">

    <h2>Niepotwierdzeni użytkownicy</h2>

    <div class="potwierdzanieuzytkownikow">
    <table>
        <tr>
            <th>Imię</th>
            <th>Nazwisko</th>
            <th>Email</th>
            <th>Dane instruktora</th>
            <th>Dane sędziego</th>
            <th>Dane firmy</th>
            <th>Akcja</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['imie'] . "</td>";
                echo "<td>" . $row['nazwisko'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . $row['rodzaj_licencji_instruktorskiej'] . ", " . $row['numer_licencji'] . ", " . $row['ktory_wydal'] . ", " . $row['status'] . "</td>";
                echo "<td>" . $row['nr_licencji_sedziowskiej'] . ", " . $row['stopien'] . ", " . $row['rok_wydania'] . "</td>";
                echo "<td>" . $row['nazwa_firmy'] . ", " . $row['nip_krs'] . ", " . $row['kraj_firmy'] . ", " . $row['miejscowosc_firmy'] . ", " . $row['ulica_firmy'] . ", " . $row['nr_domu_firmy'] . ", " . $row['nr_lokalu_firmy'] . ", " . $row['wojewodztwo_firmy'] . ", " . $row['kod_pocztowy_firmy'] . ", " . $row['info_o_strzelnicy'] . "</td>";
                echo "<td><a href='confirmus.php?user_id=" . $row['user_id'] . "'>Potwierdź</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>Brak niepotwierdzonych użytkowników.</td></tr>";
        }
        ?>
     
    </table>
    </div>

    <br>
    <a href="logout.php">Wyloguj</a>
    <br>
    <a href="zarzadzanie.php">Zarządzanie użytkownikami</a>
    <a href="nowyadmin.php">Dodanie nowego administratora</a> <!-- Dodany link do zarządzania użytkownikami -->
    <a href="postadmin.php">Zarzadzanie postami</a>
</div>

<script>
    // Ustawienie ciasteczka po załadowaniu strony
    document.cookie = "logout=1; path=/";
</script>

</body>
</html>
