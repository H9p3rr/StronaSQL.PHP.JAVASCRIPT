<!DOCTYPE html>
<html lang="pl-PL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./CSS/style.css">
    <script src="./Skrypty/skrypty.js"></script>
</head>
<body>
    <!-- Kontener zawierajacy zawartosc strony -->
    <div id="container">

        <!-- Menu rozwijane -->
        <div id="mySidenav" class="sidenav">
            <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
            <a href="index.php">Strona Główna</a>
            <a href="logowanie.php">Zaloguj Się</a>
            <a href="regulaminstowarzyszenia.php">Regulamin Stowarzyszenia</a>
        </div>

        <!-- Przycisk do otworzenia menu przez skrypt -->
        <div id="nav-button">
            <span onclick="openNav()" id="open-nav">menu</span>
        </div>

        <div id="formularz">

            <div class="blok-formularz">
                <div class="zdj"><h1>Rejestracja w Stowarzyszeniu</h1></div>

                <form action="nwm.php" method="post" class="formularz">
                    <div style="display: flex; flex-direction: column; width: 70%; margin-right: 10px; margin-top: 40px;">
                        <input type="text" name="imie" placeholder="Imie" required>
                        <input type="text" name="nazwisko" placeholder="Nazwisko" required>
                        <input type="text" name="krajzamieszkania" placeholder="Kraj" required>
                        <input type="text" name="ulica" placeholder="Ulica" required>
                        <input type="text" name="nrdomu" placeholder="Numer domu" required>
                        <input type="text" name="nrmieszkania" placeholder="Numer mieszkania">
                        <input type="text" name="miejscowosc" placeholder="Miejscowość" required>
                        <input type="text" name="kodpocztowy" placeholder="Kod pocztowy" required>
                        <input type="text" name="wojewodztwo" placeholder="Województwo" required>
                        <input type="text" name="nrtel" placeholder="Numer telefonu" required>
                        <input type="text" name="email" placeholder="E-mail" required>
                        <input type="text" name="pesel" placeholder="Pesel" required>
                        <input type="text" name="dataurodzenia" placeholder="Data urodzenia" required>
                    </div>

                    <div class="przyciski" style="display: flex; flex-direction: column; width: 70%; margin-right: 10px; margin-top: 10px; text-align: center;">
                        <div class="blok">
                            <div class="span"><h3>INSTRUKTOR</h3></div>
                            <input type="checkbox" name="instruktor" id="checkinst" style="transform: scale(2);" onclick="pokazDaneDlaInstruktora()">
                            <div id="daneInstruktora" style="display: none; flex-direction: column; margin-right: 10px; text-align: center;" >
                                <input type="text" id="textinst1" name="rodzajlicencjiinstruktorskiej" placeholder="Rodzaj licencji instruktorskiej">
                                <input type="text" id="textinst2" name="numerlicencji" placeholder="Numer Licencji">
                                <input type="text" id="textinst3" name="ktowydal" placeholder="Wydana przez:">
                            </div>
                        </div>
                        <div class="blok">
                            <div class="span"><h3>SĘDZIA</h3></div>
                            <input type="checkbox" name="sedzia" id="checksedz" style="transform: scale(2);" onclick="pokazDaneDlaSedzi()">
                            <div id="daneSedzi" style="display: none; flex-direction: column; margin-right: 10px; text-align: center;">
                                <input type="text" id="textsedz1" name="nrlicencjisedziowskiej" placeholder="Numery licencji sędziowskiej">
                                <input type="text" id="textsedz2" name="stopien" placeholder="Stopień licencji">
                                <input type="text" id="textsedz3" name="rokwydania" placeholder="Rok wydania">
                            </div>
                        </div>
                        <div class="blok">
                            <div class="span"><h3>WŁAŚCICIEL STRZELNICY</h3></div>
                            <input type="checkbox" name="wlascicielstrzelnicy" style="transform: scale(2);" id="checkwlas" onclick="pokazDaneDlaWlasciciela()">
                            <div id="daneWlasciciela" style="display: none; flex-direction: column; margin-right: 10px; text-align: center;">
                                <input type="text" id="textwlas1" name="nazwafirmy" placeholder="Nazwa Firmy">
                                <input type="text" id="textwlas2" name="nipkrs" placeholder="NIP lub KRS">
                                <input type="text" id="textwlas3" name="krajfirmy" placeholder="Kraj firmy">
                                <input type="text" id="textwlas4" name="miejscowoscfirmy" placeholder="Miejscowość firmy">
                                <input type="text" id="textwlas5" name="Ulica" placeholder="Ulica firmy">
                                <input type="text" id="textwlas6" name="nrdomufirmy" placeholder="Numer domu firmy">
                                <input type="text" id="textwlas7" name="nrlokalufirmy" placeholder="Numer lokalu firmy">
                                <input type="text" id="textwlas8" name="wojewodztwofirmy" placeholder="Województwo firmy">
                                <input type="text" id="textwlas9" name="kodpocztowyfirmy" placeholder="Kod Pocztowy firmy">
                                <input type="text" id="textwlas10" name="numerfirmy" placeholder="Numer telefonu firmy">
                                <input type="text" id="textwlas11" name="emailfirmy" placeholder="E-Mail firmy">
                                <input type="text" id="textwlas12" name="infoostrzelnicy" style="height: 300px;" placeholder="Informacje o strzelnicy: (Opcjonalne)">
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; width: 70%; margin-right: 10px; margin-top: 40px; align-items: center;">
                        <input type="file" id="file" name="zalaczniki" placeholder="Załączniki" accept="image/*" style="opacity: 0;" multiple required>
                        <label for="file" class="przyciskzalacznik" style="background-color: rgb(21, 21, 21); color: white; padding: 15px; border-radius: 6px; cursor: pointer; margin: 15px; position: absolute; margin-top: -15px;">
                            Załącz obrazki
                        </label>
                    </div>

                    <div class="przyciski">
                        <div class="ramka-czerwona">
                            <div class="blok">
                                <input type="checkbox" name="zaznaczenie5" style="transform: scale(2);" required>
                                <span>
                                    Wysłanie formularza jest równoznaczne ze złożeniem poniższego oświadczenia:
                                    Deklaruję chęć wstąpienia do Polskiego Stowarzyszenia Trenerów i Instruktorów Wyszkolenia Strzeleckiego z siedzibą w Chełmie Śląskim, NIP: , REGON: ,
                                    KRS: . Oświadczam, że znane mi są postanowienia Statutu. Zobowiązuje się do przestrzegania przepisów prawnych, regulaminów,
                                    Statutu i zawartych w nich ustaleń oraz uchwał Władz Stowarzyszenia. Jednocześnie zobowiązuje się do regularnego opłacania składek
                                    członkowskich (numer konta: ). Oświadczam, że nie jestem karany(a) prawomocnym orzeczeniem sądu.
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
                                    Oświadczam, że wyrażam zgodę na upowszechnianie mojego wizerunku z wszelkich form działalności organizowanych przez Polskiego Stowarzyszenia Trenerów i Instruktorów Wyszkolenia
                                    Strzeleckiego w celu umieszczenia ich na stronie stowarzyszenia oraz mediach społecznościowych.
                                    <b>Akceptuję *</b>
                                </span>
                            </div>
                        </div>
                        <div class="ramka-czerwona">
                            <div class="blok">
                                <input type="checkbox" name="zaznaczenie9" style="transform: scale(2);" required>
                                <span>
                                    Wysłanie deklaracji członkowskiej jest równoznaczne ze zgodą na otrzymywanie na podany w formularzu adres poczty elektronicznej informacji
                                    o imprezach i projektach organizowanych przez Polskiego Stowarzyszenia Trenerów i Instruktorów Wyszkolenia
                                    Strzeleckiego oraz treści marketingowych w formie newslettera
                                    wysyłanych przez Polskiego Stowarzyszenia Trenerów i Instruktorów Wyszkolenia
                                    Strzeleckiego w imieniu własnym i jego kontrahentów.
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
                        <li>Administratorem Pani/Pana danych osobowych jest Polskie Stowarzyszenie Trenerów i Instruktorów Wyszkolenia Strzeleckiego z siedzibą w Chełmie Śląskim (41-403),
                            przy ul. Chełmskiej 9a;</li>
                        <li>Kontakt z Inspektorem Ochrony Danych - (email);<br>Pani/Pana dane osobowe przetwarzane będą w celu realizacji celów statutowych Polskiego Stowarzyszenia Trenerów i Instruktorów Wyszkolenia
                                    Strzeleckiego, w związku ze złożoną</li>
                        <li>deklaracją przystąpienia i uczestnictwa w w/w Stowarzyszeniu. Dane mogą być również wykorzystywane do celów informacyjnych przy innych
                            wydarzeniach organizowanych przez Polskie Stowarzyszenie Trenerów i Instruktorów Wyszkolenia Strzeleckiego;</li>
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

        <!-- Stopka -->
        <div id="bottom">

            <!-- Informacje kontaktowe -->
            <div class="ContactInformation">

                <span class="Contact"><p>Kontakt:</p></span>

                <div class="ContactMailAndPhone">

                    <span class="PhoneNumber"><p>123 456 789</p></span>
                    <span class="Email"><p>pracaniepraca@wp.pl<p></span>
                    
                </div>

            </div>

            <!-- Regulamin strony -->
            <span class="Rules"><a href="regulaminstrony.php" style="text-decoration: none; color: white;"><p>Regulamin Strony</p></a></span>

        </div>

    </div>
</body>
</html>