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

        <div class="wrapper">
            <form class="form" action="kijwieco.php" method="post">
                <input type="text" class="name formEntry" placeholder="Login" name="username" />
                <input type="text" class="email formEntry" placeholder="Hasło" name="password"/>
                <div class="signup"><a href="rejestracja.php" class="signupHyperLink">Zarejestruj Się </a></div>
                <button class="submit formEntry" onclick="thanks()">Zaloguj Się</button>
            </form>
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

            <!-- Regulamin -->
            <span class="Rules"><a href="regulamin.php" style="text-decoration: none; color: white"><p>Regulamin</p></a></span>

        </div>

    </div>
</body>
</html>