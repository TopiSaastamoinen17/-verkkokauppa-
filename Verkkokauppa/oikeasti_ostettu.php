<?php

$sivu = 1;
include "conn.php";
include "index.php";

// Yhteys tietokantaan
$link = mysqli_connect($server, $kt, $sa, $db);

// Tarkista yhteys
if ($link === false) {
    die("ERROR: Ei voi yhdistää. " . mysqli_connect_error());
}

//$sql1 = "INSERT INTO ostoskori (tilaus_id, tuote_id, maara, hinta) VALUES ('$tuote_id', '$tilaus_id', '$maara' '$hinta') WHERE ";
if(mysqli_query($link, $sql1)) {
    echo "Ostettu.";
    echo "<br><a href='index.php'>Takaisin</a>";
} else {
    echo "ERROR:" . mysqli_error($link);
}