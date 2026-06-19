<?php
include 'conn.php';

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, user_id, start_date, end_date, title FROM availability"; // Przykładowe zapytanie pobierające dostępność instruktorów

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $events = array();
    while($row = $result->fetch_assoc()) {
        $event = array(
            'id' => $row['id'],
            'title' => $row['title'],
            'start' => $row['start_date'],
            'end' => $row['end_date'],
            'user_id' => $row['user_id']
        );
        array_push($events, $event);
    }
    echo json_encode($events);
} else {
    echo json_encode(array()); // Zwraca pustą tablicę, jeśli nie ma żadnych dostępnych wydarzeń
}
$conn->close();
?>
