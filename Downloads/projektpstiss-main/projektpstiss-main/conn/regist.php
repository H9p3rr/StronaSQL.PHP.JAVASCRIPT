<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gentelman's Shootingclub</title>
    <link rel="icon" type="image/x-icon" href="img/LogoZ.png">
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

<header>
    <a href="index.html">
        <img src="img/Logo.png" alt="Zdjęcie">
    </a>
    <h2>
        GENTLEMEN'S SHOOTING CLUB
    </h2>
</header>

<div id="formularz">

    <div class="blok-formularz">
        <div class="zdj"><img src="img/Logo.png" alt="Zdjęcie">DEKLARACJA CZŁONKOWSKA</div>

        <form action="logoREG.php" method="post" class="formularz">
            <div style="display: flex; flex-direction: column; width: 320px; margin-right: 10px; margin-top: 40px;">
                <input type="text" name="pole1" placeholder="Imie i nazwisko" required>
                <input type="text" name="pole2" placeholder="Pesel" required>
                <input type="text" name="pole3" placeholder="Data urodzenia" required>
                <input type="text" name="pole4" placeholder="Imiona rodziców" required>
            </div>
            <div style="display: flex; flex-direction: column; width: 320px; margin-right: 10px; margin-top: 40px;">
                <input type="text" name="pole5" placeholder="Data zgłoszenia" required>
                <input type="text" name="pole6" placeholder="Numer dokumentu tożsamości" required>
                <input type="text" name="pole7" placeholder="Miejsce urodzenia" required>
                <input type="text" name="pole8" placeholder="Wykształcenie" required>
            </div>

            <div style="display: flex; flex-direction: column; width: 320px; margin-right: 10px; margin-top: 38px;">
                <div class="adres">Adres zamieszkania</div>
                <input type="text" name="pole9" placeholder="Ulica" required>
                <input type="text" name="pole10" placeholder="Kod pocztowy" required>
                <input type="text" name="pole11" placeholder="Województwo" required>
                <input type="text" name="pole12" placeholder="Numer telefonu" required>
            </div>
            <div style="display: flex; flex-direction: column; width: 320px; margin-right: 10px; margin-top: 70px;">
                <input type="text" name="pole13" placeholder="Numer domu" required>
                <input type="text" name="pole14" placeholder="Numer mieszkania" required>
                <input type="text" name="pole15" placeholder="Miejscowość" required>
                <input type="text" name="pole16" placeholder="E-mail" required>
            </div>

            <div class="przyciski">
                <div class="uprawnienia">POSIADANE UPRAWNIENIA</div>
                <div class="blok">
                    <input type="checkbox" name="zaznaczenie1">
                    <div class="span">PATENT</div>
                </div>
                <div class="blok">
                    <input type="checkbox" name="zaznaczenie2">
                    <div class="span">LICENCJA</div>
                </div>
                <div class="blok">
                    <input type="checkbox" name="zaznaczenie3">
                    <div class="span">INSTRUKTOR</div>
                </div>
                <div class="blok">
                    <input type="checkbox" name="zaznaczenie4">
                    <div class="span">SĘDZIA</div>
                </div>
            </div>

            <div class="przyciski">
                <div class="ramka-czerwona">
                    <div class="blok">
                        <input type="checkbox" name="zaznaczenie5" style="transform: scale(2);" required>
                        <span>
                            Wysłanie formularza jest równoznaczne ze złożeniem poniższego oświadczenia:
                            Deklaruję chęć wstąpienia do Stowarzyszenia Gentlemen’s Shooting Club z siedzibą w Chełmie Śląskim, NIP: 6462992401, REGON: 520492390,
                            KRS: 0000933553. Oświadczam, że znane mi są postanowienia Statutu. Zobowiązuje się do przestrzegania przepisów prawnych, regulaminów,
                            Statutu i zawartych w nich ustaleń oraz uchwał Władz Stowarzyszenia. Jednocześnie zobowiązuje się do regularnego opłacania składek
                            członkowskich (numer konta: 92 1140 2004 0000 3102 8203 2366). Oświadczam, że nie jestem karany(a) prawomocnym orzeczeniem sądu.
                            <b>Akceptuję *</b>
                        </span>
                    </div>
                </div>
                <div class="ramka-czerwona">
                    <div class="blok">
                        <input type="checkbox" name="zaznaczenie6" style="transform: scale(2);" required>
                        <span>
                            Wysłanie formularza jest równoznaczne z oświadczeniem, że wszystkie dane podane w deklaracji członkowskiej są prawdziwe i zgodne ze stanem
                            faktycznym oraz, że o każdej zaistniałej zmianie będę informował(a) Zarząd Stowarzyszenia.
                            <b>Akceptuję *</b>
                        </span>
                    </div>
                </div>
                <div class="ramka-czerwona">
                    <div class="blok">
                        <input type="checkbox" name="zaznaczenie7" style="transform: scale(2);" required>
                        <span>
                            Oświadczam, że zapoznałem się z przepisami bezpieczeństwa obowiązującymi w strzelectwie sportowym, przepisami zachowania się na strzelnicy,
                            zasadami obchodzenia się z bronią i akceptuję je oraz zobowiązuję się do ich przestrzegania.
                            <b>Akceptuję *</b>
                        </span>
                    </div>
                </div>
                <div class="ramka-czerwona">
                    <div class="blok">
                        <input type="checkbox" name="zaznaczenie8" style="transform: scale(2);">
                        <span>
                            Oświadczam, że wyrażam zgodę na upowszechnianie mojego wizerunku z wszelkich form działalności organizowanych przez Gentlemen’s Shooting
                            Club w celu umieszczenia ich na stronie stowarzyszenia oraz mediach społecznościowych.
                            <b>Akceptuję *</b>
                        </span>
                    </div>
                </div>
                <div class="ramka-czerwona">
                    <div class="blok">
                        <input type="checkbox" name="zaznaczenie9" style="transform: scale(2);" required>
                        <span>
                            Wysłanie deklaracji członkowskiej jest równoznaczne ze zgodą na otrzymywanie na podany w formularzu adres poczty elektronicznej informacji
                            o imprezach i projektach organizowanych przez Stowarzyszenia Gentlemen’s Shooting Club oraz treści marketingowych w formie newslettera
                            wysyłanych przez Stowarzyszenia Gentlemen’s Shooting Club w imieniu własnym i jego kontrahentów.
                            <b>Akceptuję *</b>
                        </span>
                    </div>
                </div>
                <div class="ramka-czerwona">
                    <div class="blok">
                        <input type="checkbox" name="zaznaczenie10" style="transform: scale(2);" required>
                        <span>
                            Wysłanie formularza jest równoznaczne z wyrażeniem zgody na przetwarzanie moich danych osobowych dla potrzeb niezbędnych do realizacji
                            celów statutowych Stowarzyszenia (zgodnie z ustawą z dnia 10 maja 2018 roku o ochronie danych osobowych (Dz. Ustaw z 2018, poz. 1000 z późn.
                            zm.) oraz zgodnie z Rozporządzeniem Parlamentu Europejskiego i Rady (UE) 2016/679 z dnia 27 kwietnia 2016 r. w sprawie ochrony
                            osób fizycznych w związku z przetwarzaniem danych osobowych i w sprawie swobodnego przepływu takich danych oraz uchylenia dyrektywy
                            95/46/WE (RODO)).
                            <b>Akceptuję *</b>
                        </span>
                    </div>
                </div>
            </div>

            <h3>
                Zgodnie z art. 13 Ogólnego Rozporządzenia Parlamentu Europejskiego i Rady (UE) o ochronie danych osobowych z dnia 27 kwietnia 2016 r.
                (Dz. Urz. UE L 119 z 04.05.2016 z późn. zm.) dalej RODO informujemy, że: 
            </h3>
            <ol>
                <li>Administratorem Pani/Pana danych osobowych jest Stowarzyszenie Gentlemen’s Shooting Club z siedzibą w Chełmie Śląskim (41-403),
                    przy ul. Chełmskiej 9a;</li>
                <li>Kontakt z Inspektorem Ochrony Danych - biuro.gsc@gmail.com;<br>Pani/Pana dane osobowe przetwarzane będą w celu realizacji celów statutowych Stowarzyszenia Gentlemen’s Shooting Club, w związku ze złożoną</li>
                <li>deklaracją przystąpienia i uczestnictwa w w/w Stowarzyszeniu. Dane mogą być również wykorzystywane do celów informacyjnych przy innych
                    wydarzeniach organizowanych przez Stowarzyszenie Gentlemen’s Shooting Club;</li>
                <li>Odbiorcami Pani/Pana danych osobowych będą wyłącznie podmioty uprawnione do uzyskania danych osobowych na podstawie przepisów prawa;</li>
                <li>Pani/Pana dane osobowe przechowywane będą przez okres trwania członkostwa oraz przez okres 5 lat od jego zakończenia;</li>
                <li>Posiada Pani/Pan prawo do żądania od administratora dostępu do danych osobowych, ich sprostowania, usunięcia lub ograniczenia przetwarzania,
                    wniesienia sprzeciwu wobec przetwarzania danych, przenoszenia danych oraz prawo do cofnięcia zgody;</li>
                <li>W sytuacji, gdy uzna Pan/Pani, że przetwarzanie danych osobowych narusza przepisy RODO posiada Pani/ Pan prawo do wniesienia skargi
                    do organu nadzorczego w Polsce;</li>
                <li>Podanie danych osobowych jest wymogiem umownym i ma charakter obowiązkowy. Konsekwencją niepodania danych jest brak możliwości
                    przystąpienia do stowarzyszenia.</li>
            </ol>

            <input type="submit" value="Wyślij" class="wyslij">
        </form>
    </div>
</div>

<footer>
    © Gentlemans Shooting Club | Wszystkie prawa zastrzeżone 
</footer>

</body>
</html>
<?php
include 'instru.php';
?>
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
    $sql = "INSERT INTO nazwa_tabeli (pole1, pole2, pole3, pole4, pole5, pole6, pole7, pole8, pole9, pole10, pole11, pole12, pole13, pole14, pole15, pole16, zaznaczenie1, zaznaczenie2, zaznaczenie3, zaznaczenie4, zaznaczenie5, zaznaczenie6, zaznaczenie7, zaznaczenie8, zaznaczenie9, zaznaczenie10)
    VALUES ('".$_POST["pole1"]."', '".$_POST["pole2"]."', '".$_POST["pole3"]."', '".$_POST["pole4"]."', '".$_POST["pole5"]."', '".$_POST["pole6"]."', '".$_POST["pole7"]."', '".$_POST["pole8"]."', '".$_POST["pole9"]."', '".$_POST["pole10"]."', '".$_POST["pole11"]."', '".$_POST["pole12"]."', '".$_POST["pole13"]."', '".$_POST["pole14"]."', '".$_POST["pole15"]."', '".$_POST["pole16"]."', '".$_POST["zaznaczenie1"]."', '".$_POST["zaznaczenie2"]."', '".$_POST["zaznaczenie3"]."', '".$_POST["zaznaczenie4"]."', '".$_POST["zaznaczenie5"]."', '".$_POST["zaznaczenie6"]."', '".$_POST["zaznaczenie7"]."', '".$_POST["zaznaczenie8"]."', '".$_POST["zaznaczenie9"]."', '".$_POST["zaznaczenie10"]."')";

    if ($conn->query($sql) === TRUE) {
        echo "Nowy rekord został dodany do bazy danych";
    } else {
        echo "Błąd: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
