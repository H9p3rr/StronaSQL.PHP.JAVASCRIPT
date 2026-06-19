<?php
$is_instructor = true; // Załóżmy, że zmienna określająca, czy użytkownik jest instruktorem, jest ustawiona na true

// Połączenie z bazą danych
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bazzz";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Połączenie nieudane: " . $conn->connect_error);
}

// Sprawdzenie czy istnieją instruktorzy z pełnymi danymi w wymaganych kolumnach, którzy nie mają wartości NULL w kolumnach numer_licencji i ktory_wydal
$sql_check = "SELECT COUNT(*) AS total FROM instruktor WHERE rodzaj_licencji_instruktorskiej IS NOT NULL AND numer_licencji IS NOT NULL AND ktory_wydal IS NOT NULL";
$result_check = $conn->query($sql_check);
$row_check = $result_check->fetch_assoc();
$total_rows = $row_check['total'];

// Zapytanie SQL do pobrania danych instruktorów z pełnymi danymi w wymaganych kolumnach, wraz z imieniem i nazwiskiem z tabeli users
$sql = "SELECT u.imie, u.nazwisko, i.status, i.unavailable_dates FROM users u INNER JOIN instruktor i ON u.user_id = i.user_id WHERE i.rodzaj_licencji_instruktorskiej IS NOT NULL AND i.numer_licencji IS NOT NULL AND i.ktory_wydal IS NOT NULL";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel</title>
    <link href='CSS/main.css' rel='stylesheet' />
</head>
<body>

<h2>Panel</h2>

<?php if ($is_instructor && $total_rows > 0): ?>
    <!-- Jeśli użytkownik jest instruktorem i istnieją instruktorzy z pełnymi danymi w wymaganych kolumnach, wyświetl link do strony zmiany dostępności -->
    <?php if ($total_rows > 0 && $is_instructor): ?>
        <a href="panel.php">Zmień dostępność</a>
    <?php endif; ?>
<?php endif; ?>

<h2>Lista Instruktorów</h2>

<input type="text" id="searchInputName" onkeyup="searchByName()" placeholder="Szukaj po imieniu...">
<input type="text" id="searchInputSurname" onkeyup="searchBySurname()" placeholder="Szukaj po nazwisku...">

<table id="instruktorTable">
    <tr>
        <th>Imię</th>
        <th>Nazwisko</th>
        <th>Status</th>
        <th>Niedostępne Daty</th>
    </tr>
    <?php
    if ($total_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["imie"] . "</td>"; // Wyświetlanie imienia z tabeli users
            echo "<td>" . $row["nazwisko"] . "</td>"; // Wyświetlanie nazwiska z tabeli users
            echo "<td>" . $row["status"] . "</td>";
            echo "<td>" . $row["unavailable_dates"] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>Brak danych do wyświetlenia</td></tr>";
    }
    ?>
</table>

<script>
function searchByName() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("searchInputName");
    filter = input.value.toUpperCase();
    table = document.getElementById("instruktorTable");
    tr = table.getElementsByTagName("tr");
    for (i = 0; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td")[0];
        if (td) {
            txtValue = td.textContent || td.innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}

function searchBySurname() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("searchInputSurname");
    filter = input.value.toUpperCase();
    table = document.getElementById("instruktorTable");
    tr = table.getElementsByTagName("tr");
    for (i = 0; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td")[1];
        if (td) {
            txtValue = td.textContent || td.innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}
</script>

</body>
</html>
