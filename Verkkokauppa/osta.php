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
$asiakas_nimi = $_POST["asiakas_nimi"];
$sahkoposti = $_POST["sahkoposti"];
$puhelin = $_POST["puhelin"];
//$asiakas_id = "";

// Tallennetaan tiedot ja siirrytään takaisin uusituote.php sivulle
$sql = "INSERT INTO asiakkaat (nimi, sahkoposti, puhelin) VALUES ('$asiakas_nimi', '$sahkoposti', '$puhelin')";

if(mysqli_query($link, $sql)) {
    echo "Asiakas lisätty.";
    echo "<form method='get' action='ostettu.php'>";
    echo "<br><input type='submit' value='Ostos'>Osta</a>";
    echo "</form>";
    
} else {
    echo "ERROR:" . mysqli_error($link);
}

?>