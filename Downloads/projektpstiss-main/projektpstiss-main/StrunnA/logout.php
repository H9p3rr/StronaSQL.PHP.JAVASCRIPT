<?php
session_start();

// Zniszczenie sesji (wylogowanie użytkownika)
session_destroy();

// Przekierowanie użytkownika na stronę logowania
header("Location: loginadmin.php");
exit();
?>
