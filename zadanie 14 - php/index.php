<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body> 
    <form action = "./" method="POST">

    </form>
</body>
</html>

<?php

    session_start(); //zaczyna sesję, jeśli sesja nie istnieje - session_start tworzy nową, jeśli sesja istnieje - session_start dołącza do istniejącej (piaskownica)
    $_SESSION // zmienna superglobalna przechowująca informacje o sesji
    $_SESSION['login'] = "supcio_slupinka" //przypisanie wartosci do tablicy asocjacyjnej
    unset() //usuwa konkretną zmienną z tablicy
    unset($_SESSION['login']);
    session_destroy(); //niszczymy (usuwamy) wszystkie zmienne z sesji
    session_unset(); //uwolnienie zmiennej spod danego klucza


?>