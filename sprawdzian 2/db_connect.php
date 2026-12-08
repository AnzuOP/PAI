<?php
    $host = "localhost";
    $user = "username";
    $password = "";
    $database = "serwis";

    $conn = mysqli_connect ($host, $user, $password, $database);

    if ($conn -> mysqli_error){
        echo "Błąd: " . mysqli_error($conn);
    } else {
        echo "Połączenie się udało";
    }
?>