<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    $pripojeni = new mysqli(
        "localhost",
        "root",
        "",
        "php"
    );

    echo "<div><p>";
    $vysledek = $pripojeni->query("select * from newtable");
        while($radek = $vysledek->fetch_assoc()) {
            echo $radek["jmeno"]." ".$radek["prijmeni"];
            echo "<br>";
    }
    
    echo "</p></div>";
?>
</body>
</html>