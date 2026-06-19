<?php
session_start();

// Jeśli użytkownik nie jest zalogowany, przekieruj go na stronę logowania
if(!isset($_SESSION['username'])) {
    header("Location: logowanie.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pl-PL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Polskie Stowarzyszenie Trenerów i Instruktorów Wyszkolenia Strzeleckiego</title>
    <link rel="stylesheet" href="./CSS/style.css">
    <script src="./Skrypty/skrypty.js"></script>
</head>
<body>

    <!-- Kontener zawierający zawartość strony -->
    <div id="container">

        <!-- Tytuł -->
        <span id="title"><h1>Polskie Stowarzyszenie Trenerów i Instruktorów Wyszkolenia Strzeleckiego</h1></span>

        <!-- Menu rozwijane -->
        <div id="mySidenav" class="sidenav">
            <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
            <a href="index.php">Strona Główna</a>
            <a href="regulaminstowarzyszenia.php">Regulamin Stowarzyszenia</a>
            <a href="dostepn/dostp.php">Dostępność Instruktorów</a>
            <a href="forum/wyswietlenie.php">Forum</a>
            <a href="admin_panel.php">Panel Administracyjny</a>
            <a href="wyloguj.php">Wyloguj Się</a>
        </div>

        <!-- Przycisk do otworzenia menu przez skrypt -->
        <div id="nav-button">
            <span onclick="openNav()" id="open-nav">MENU</span>
        </div>

        <!-- Div z opisem stowarzyszenia + tłem -->
        <div id="GroupDescription">

            <img src="./Obrazki/backgroundImage.jpg" alt="backgroundImage" id="GroupDescriptionBackground"/>
            <span class="GroupDescriptionText"><p>Celem Stowarzyszenia jest wypracowanie nowoczesnych norm w procesach jakości obsługi klienta oraz ujednolicenie zasad zarządzania strzelnicą metodą "czarnej skrzynki" mające na celu podniesienie poziomu bezpieczeństwa na strzelnicy. Integracja środowisk strzeleckich w celu wypracowania jednolitego systemu zarządzania. Wysoka jakość to zadowolony i bezpieczny klient !</p></span>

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
