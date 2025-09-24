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

 $ostoskori->naytaTuotteidenNimi();

$sql = "SELECT asiakas_id FROM asiakkaat WHERE asiakas_id = (SELECT MAX(asiakas_id) FROM asiakkaat)";
/* Muista se helvetin where*/

$result = $conn ->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $asiakas_id = $row["asiakas_id"];
    }
}
$tilaus_pvm = date("Y m j");
$kokonaishinta = $ostoskori->naytaTuotteidenHinta();
$sql1 = "INSERT INTO tilaukset (asiakas_id, tilaus_pvm, kokonaishinta) VALUES ('$asiakas_id', '$tilaus_pvm', '$kokonaishinta')";
if(mysqli_query($link, $sql1)) {
    
    echo "Ostettu.";
    echo "<br><a href='index.php'>Takaisin</a>";
} else {
    echo "ERROR:" . mysqli_error($link);
}

// Sulje yhteys
mysqli_close($link);