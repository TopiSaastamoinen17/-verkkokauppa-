<?php

// Tarkistetaan, onko asiakas.php
$sivu = 1;
include "conn.php";
include "index.php";

/* Tietokantayhteys */
$conn = new mysqli($server, $kt, $sa, $db);
// Tarkista yhteys
if ($conn->connect_error) {
    die("Yhteysvirhe: " . $conn->connect_error);
}
 
?>

<form action="osta.php" method="POST">
        <p>
            <label for="asiakas_nimi">Nimi:</label>
            <input type="text" name="asiakas_nimi" id="asiakas_nimi">
        </p>
        <p>
            <label for="sahkoposti">Sähköposti:</label>
            <input type="text" name="sahkoposti" id="sahkoposti">
        </p>
        <p>
            <label for="Puhelin">Puhelinnumero:</label>
            <input type="text" name="puhelin" id="puhelin">
        </p>
        <input type="hidden" name="asiakas_id">

        <input type="submit" value="Osta">
    </form>

<?php

?>
