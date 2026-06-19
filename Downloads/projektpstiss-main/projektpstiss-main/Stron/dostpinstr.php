<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista Instruktorów</title>
    <link href='CSS/main.css' rel='stylesheet' />
    <script>
    // Funkcja do inicjalizacji kalendarza Google
    function initCalendar(calendarId, apiKey) {
        // Utwórz nowy kalendarz
        var calendar = new FullCalendar.Calendar(document.getElementById(calendarId), {
            // Konfiguracja kalendarza
            // Tutaj możesz określić widoki, zakresy czasowe itp.
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: function (fetchInfo, successCallback, failureCallback) {
                // Pobierz wydarzenia z kalendarza Google
                fetch(`https://www.googleapis.com/calendar/v3/calendars/${calendarId}/events?key=${apiKey}`)
                    .then(response => response.json())
                    .then(data => {
                        // Przekształć dane z API Google Calendar na format wydarzeń FullCalendar
                        var events = data.items.map(item => ({
                            title: item.summary,
                            start: item.start.dateTime || item.start.date,
                            end: item.end.dateTime || item.end.date
                        }));
                        // Przekazuje wydarzenia do kalendarza
                        successCallback(events);
                    })
                    .catch(error => {
                        console.error('Wystąpił błąd podczas pobierania wydarzeń z kalendarza Google:', error);
                        failureCallback(error);
                    });
            }
        });
        // Wyświetl kalendarz
        calendar.render();
    }

    // Wywołaj funkcję inicjalizacji dla każdego kalendarza instruktora
    document.addEventListener('DOMContentLoaded', function () {
        // Tutaj dodaj klucze API Google i identyfikatory kalendarzy dla każdego instruktora
        var apiKey = 'TWÓJ_KLUCZ_API';
        var calendarIds = {
            'ID_INSTRUKTORA_1': 'ID_KALENDARZA_1',
            'ID_INSTRUKTORA_2': 'ID_KALENDARZA_2',
            // Dodaj więcej identyfikatorów kalendarzy dla kolejnych instruktorów
        };

        // Iteruj przez każdego instruktora i zainicjalizuj dla nich odpowiednie kalendarze
        for (var instructorId in calendarIds) {
            if (calendarIds.hasOwnProperty(instructorId)) {
                initCalendar('calendar' + instructorId, apiKey);
            }
        }
    });
</script>
</head>
<body>

<h2>Lista Instruktorów</h2>

<!-- Wyszukiwarka po imieniu i nazwisku -->
<input type="text" id="searchInput" onkeyup="searchByName()" placeholder="Szukaj po imieniu i nazwisku...">

<!-- Tabela instruktorów -->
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

// Zapytanie SQL do pobrania instruktorów wraz z ich pełnymi nazwami użytkowników
$sql = "SELECT instruktor.*, users.full_name FROM instruktor INNER JOIN users ON instruktor.user_id = users.user_id";
$result = $conn->query($sql);

if ($result->num_rows > 0): ?>
    <table id="instruktorTable">
        <tr>
            <th>Pełne Imię i Nazwisko</th>
            <th>Kalendarz</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row["full_name"]; ?></td>
                <td>
                    <!-- Przycisk do pokazywania/ukrywania kalendarza -->
                    <button onclick="toggleCalendar('calendar<?php echo $row["user_id"]; ?>')">Pokaż/Ukryj Kalendarz</button>
                    <!-- Kalendarz Google dla instruktora z unikalnym identyfikatorem -->
                    <div id="calendar<?php echo $row["user_id"]; ?>" style="display: none;">
                        <!-- Tutaj umieść kod do wyświetlenia kalendarza Google dla danego instruktora -->
                        <!-- Możesz użyć API Google Calendar do integracji kalendarza -->
                        <!-- Przykładowy kod API Google Calendar do implementacji kalendarza znajdziesz w ich dokumentacji -->
                    </div>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p>Brak danych do wyświetlenia</p>
<?php endif; ?>

<?php $conn->close(); ?>

<script>
    // Funkcja do filtrowania instruktorów po pełnym imieniu i nazwisku
    function searchByName() {
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("searchInput");
        filter = input.value.toUpperCase();
        table = document.getElementById("instruktorTable");
        tr = table.getElementsByTagName("tr");
        for (i = 0; i < tr.length; i++) {
            td = tr[i].getElementsByTagName("td")[0]; // Kolumna z pełnym imieniem i nazwiskiem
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

    // Funkcja do pokazywania lub ukrywania kalendarza
    function toggleCalendar(calendarId) {
        var calendar = document.getElementById(calendarId);
        if (calendar.style.display === "none") {
            calendar.style.display = "block";
            // Tutaj możesz dodać kod do ładowania kalendarza Google dla danego instruktora
        } else {
            calendar.style.display = "none";
        }
    }
</script>

</body>
</html>
