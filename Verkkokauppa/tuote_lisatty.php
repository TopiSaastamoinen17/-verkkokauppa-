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


// Otetaan parametrit muuttujiin. Huom Virheen korjaus ja tarkistus tehtävä
$tuote_nimi = $_POST["tuote_nimi"];
$hinta = $_POST["hinta"];
$kuvaus = $_POST["kuvaus"];

// Tallennetaan tiedot ja siirrytään takaisin uusituote.php sivulle
$sql = "INSERT INTO tuotteet (nimi, hinta, kuvaus) VALUES ('$tuote_nimi', '$hinta', '$kuvaus')";

if(mysqli_query($link, $sql)) {
    echo "Tuote lisätty.";
    echo "<form method='get' action='index.php'>";
    echo "<br><input type='submit'>Takaisin</a>";
    echo "</form>";
    
} else {
    echo "ERROR:" . mysqli_error($link);
}


?>