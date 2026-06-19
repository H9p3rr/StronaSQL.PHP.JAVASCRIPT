<?php
// Sprawdzenie, czy formularz został wysłany
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  include 'conn.php';

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Sprawdzenie połączenia
    if ($conn->connect_error) {
        die("Błąd połączenia z bazą danych: " . $conn->connect_error);
    }

    // Przygotowanie zapytania SQL
    $sql = "INSERT INTO instruktorzy (pole1, pole2, pole3, pole4, pole5, pole6, pole7, pole8, pole9, pole10, pole11, pole12, pole13, pole14, pole15, pole16, zaznaczenie1, zaznaczenie2, zaznaczenie3, zaznaczenie4, zaznaczenie5, zaznaczenie6, zaznaczenie7, zaznaczenie8, zaznaczenie9, zaznaczenie10)
    VALUES ('".$_POST["pole1"]."', '".$_POST["pole2"]."', '".$_POST["pole3"]."', '".$_POST["pole4"]."', '".$_POST["pole5"]."', '".$_POST["pole6"]."', '".$_POST["pole7"]."', '".$_POST["pole8"]."', '".$_POST["pole9"]."', '".$_POST["pole10"]."', '".$_POST["pole11"]."', '".$_POST["pole12"]."', '".$_POST["pole13"]."', '".$_POST["pole14"]."', '".$_POST["pole15"]."', '".$_POST["pole16"]."', '".$_POST["zaznaczenie1"]."', '".$_POST["zaznaczenie2"]."', '".$_POST["zaznaczenie3"]."', '".$_POST["zaznaczenie4"]."', '".$_POST["zaznaczenie5"]."', '".$_POST["zaznaczenie6"]."', '".$_POST["zaznaczenie7"]."', '".$_POST["zaznaczenie8"]."', '".$_POST["zaznaczenie9"]."', '".$_POST["zaznaczenie10"]."')";

    if ($conn->query($sql) === TRUE) {
        echo "Nowy rekord został dodany do tabeli instruktorzy w bazie danych";
    } else {
        echo "Błąd: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
