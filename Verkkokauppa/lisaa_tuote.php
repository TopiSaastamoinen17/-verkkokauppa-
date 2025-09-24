<?php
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

<form action="tuote_lisatty.php" method="POST">
        <p>
            <label for="tuote_nimi">Nimi:</label>
            <input type="text" name="tuote_nimi" id="tuote_nimi">
        </p>
        <p>
            <label for="hinta">Hinta:</label>
            <input type="decimal" name="hinta" id="hinta">
        </p>
        <p>
            <label for="kuvaus">Kuvaus:</label>
            <input type="text" name="kuvaus" id="kuvaus">
        </p>
        <input type="hidden" name="tuote_id">

        <input type="submit" value="Lisää">
    </form>

<?php

?>