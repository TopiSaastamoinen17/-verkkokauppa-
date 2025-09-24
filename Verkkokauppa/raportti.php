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

// Hae asiakkaat ja heidän tekemien tilaustensa lukumäärä sekä kokonaisarvo 

$sql = "SELECT asiakkaat.asiakas_id AS id, asiakkaat.nimi AS asiakas_nimi, COUNT(asiakkaat.asiakas_id) AS lukumaara, SUM(tilaukset.kokonaishinta) AS kokonaisarvo FROM asiakkaat, tilaukset WHERE asiakkaat.asiakas_id = tilaukset.asiakas_id GROUP BY asiakas_nimi";
$result = $conn ->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "Asiakas: " . $row["asiakas_nimi"] . "<br> Tilausten määrä: " . $row["lukumaara"] . "<br> Kokonaisarvo: " . $row["kokonaisarvo"] . "<br><br>";
            
        }
    }

    echo "<br><a href='index.php'>Takaisin</a>";

?>