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

        <!-- Tytuł -->
        <span id="title"><h1>Regulamin Stowarzyszenia</h1></span>

        <!-- Menu rozwijane -->
        <div id="mySidenav" class="sidenav">
            <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
            <a href="dashboard.php">Strona Główna</a>
            <a href="regulamin2.php">Regulamin Stowarzyszenia</a>
            <a href="dostepn/dostp.php">Dostępność Instruktorów</a>
            <a href="forum/wyswietlenie.php">Forum</a>
            <a href="admin_panel.php">Panel Administracyjny</a>
            <a href="wyloguj.php">Wyloguj Się</a>
        </div>

        <!-- Przycisk do otworzenia menu przez skrypt -->
        <div id="nav-button">
            <span onclick="openNav()" id="open-nav">MENU</span>
        </div>

        <p style="margin-left: 15px; margin-right: 15px;">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsam quibusdam laborum, officia voluptate doloribus suscipit atque neque eligendi non, architecto dignissimos, cum ad voluptatibus debitis quasi quod tenetur quia! Qui?</p>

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