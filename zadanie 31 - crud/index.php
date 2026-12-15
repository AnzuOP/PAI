<?php
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "schronisko"; 


    $conn = new mysqli($host, $username, $password, $database);

    if($conn->connect_error){
        die("Połączenie nie powiodło się: " . $conn->connect_error); 
    }
    echo "Połączenie się powiodło";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <header class="header"></header>
        <main class="main">
            <h2>Dodaj zwierzę</h2>
            <form action = "index.php" method = "POST">
                <label> Imię: <input type = "text" name="imie"></label><br> 
                <label> Gatunek: <select name="gatunek">
                                    <option value="pies">Pies</option> 
                                    <option value="kot">Kot</option> 
                                  </select>    
                </label><br>
                <label> Wiek: <input type = "number" name="wiek"></label><br> 
                <button type = "submit"> Dodaj </button>
            </form>      
<?php
    $imie = $_POST["imie"];
    $gatunek = $_POST["gatunek"];
    $wiek = $_POST["wiek"];

    $sql = "INSERT INTO `zwierzeta` (`imie` , `gatunek` , `wiek` , `opis` , `adoptowany`)
            VALUES ('$imie' , '$gatunek' , '$wiek')";

    mysqli_query($conn);
?>
</main>
</body>
</html>