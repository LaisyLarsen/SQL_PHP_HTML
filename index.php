<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    $pripojeni = new mysqli ("localhost",
                             "root",
                             "",
                             "php_databaze");

    $vysledek = $pripojeni->query("select * from uzivatel");

while ($radek = $vysledek->fetch_assoc()) {echo "<p>(".$radek['id'].") ".$radek['jmeno']." <b>".$radek['prijmeni']."</b></p>";}
?>
</body>
</html>