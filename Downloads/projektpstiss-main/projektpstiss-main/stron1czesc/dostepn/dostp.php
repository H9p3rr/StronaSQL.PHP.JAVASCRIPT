<?php
// Połączenie z bazą danych
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "buzu";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Połączenie nieudane: " . $conn->connect_error);
}

// Zapytanie SQL do pobrania danych instruktorów wraz z ich pełnymi nazwami użytkowników, statusem i niedostępnymi datami
$sql = "SELECT u.full_name, i.status, i.unavailable_dates FROM users u INNER JOIN instruktor i ON u.user_id = i.user_id";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista Instruktorów</title>
    <link href='CSS/main.css' rel='stylesheet' />
</head>
<body>

<h2>Lista Instruktorów</h2>

<input type="text" id="searchInput" onkeyup="searchByName()" placeholder="Szukaj po imieniu i nazwisku...">

<table id="instruktorTable">
    <tr>
        <th>Pełne Imię i Nazwisko</th>
        <th>Status</th>
        <th>Niedostępne Daty</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["full_name"] . "</td>";
            echo "<td>" . $row["status"] . "</td>";
            echo "<td>" . $row["unavailable_dates"] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='3'>Brak danych do wyświetlenia</td></tr>";
    }
    $conn->close();
    ?>
</table>

<script>
function searchByName() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("searchInput");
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
</script>

</body>
</html>
