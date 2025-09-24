<?php
session_start();

include "conn.php";

// Tarkistetaan, onko index.php
if (isset($sivu)) {
    $sivu = 1;
} else {
    $sivu = 0;
}

/* Tietokantayhteys */
$conn = new mysqli($server, $kt, $sa, $db);
// Tarkista yhteys
if ($conn->connect_error) {
    die("Yhteysvirhe: " . $conn->connect_error);
}

class Ostoskori {
    
    public function lisaaTuote($id, $nimi, $hinta, $kuvaus) {
        $_SESSION['ostoskori'][$id] = array(
            //'id' => $id,
            'nimi' => $nimi,
            'hinta' => $hinta,
            'kuvaus' => $kuvaus,
            'maara' => (isset($_SESSION['ostoskori'][$id]['maara']) ? $_SESSION['ostoskori'][$id]['maara'] : 0) + 1,
            'kokonaishinta' => (isset($_SESSION['ostoskori'][$id]['kokonaishinta']) ? $_SESSION['ostoskori'][$id]['kokonaishinta'] : 0) + $hinta,
            
        );
    }
    
    public function poistaTuote($id) {
        if(isset($_SESSION['ostoskori'][$id])) {
            
            $_SESSION['ostoskori'][$id]['maara']--;
            $_SESSION['ostoskori'][$id]['kokonaishinta'] -= $_SESSION['ostoskori'][$id]['hinta']; //
            if($_SESSION['ostoskori'][$id]['maara'] <= 0) {
                unset($_SESSION['ostoskori'][$id]);
            }
        }
    }

    public function naytaTuotteidenMaara() {
        $maara = 0;
        if(isset($_SESSION['ostoskori']) && is_array($_SESSION['ostoskori'])) {
            foreach($_SESSION['ostoskori'] as $tuote) {
                if(isset($tuote['maara']) && is_numeric($tuote['maara'])) {
                    $maara += $tuote['maara'];
                }
            }
        }
        return $maara;
    }

    public function naytaTuotteidenHinta() {
        $kokonaishinta = 0;
        if(isset($_SESSION['ostoskori']) && is_array($_SESSION['ostoskori'])) {
            foreach($_SESSION['ostoskori'] as $tuote) {
                if(isset($tuote['kokonaishinta']) && is_numeric($tuote['kokonaishinta'])) {
                    $kokonaishinta += $tuote['kokonaishinta'];
                }
            }
        }
        return $kokonaishinta;
    }

    public function naytaTuotteidenNimi() {
        if(isset($_SESSION['ostoskori']) && is_array($_SESSION['ostoskori'])) {
            foreach($_SESSION['ostoskori'] as $tuote) {
                echo $tuote['nimi'] . '; ';
                echo $tuote['hinta'] . '€; ';
                echo $tuote['kuvaus'] . '<br>';
            }
        }
    }

    public function tallennaOstoskori() {
        global $conn;
        foreach ($_SESSION['ostoskori'] as $id => $tuote) {
            for($i = 0; $i < $tuote['maara']; $i++)  {
                $sql = "INSERT INTO ostoskori (tuote_id) VALUES ('".$id."')";
                if ($conn->query($sql) !== TRUE) {
                    echo "Virhe: " . $sql . "<br>" . $conn->error;
                }
            }
        }
    }
}

$ostoskori = new Ostoskori();
if ($sivu == 0) {
    // Tuotteiden haku tietokannasta
    $sql = "SELECT tuote_id, nimi FROM tuotteet";
    $result = $conn ->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<a href="?add=' . $row["tuote_id"] . '">Lisää ' . $row["nimi"] . '</a> ';
            echo '<a href="?remove=' . $row["tuote_id"] . '">Poista ' . $row["nimi"] . '</a><br>';
        }
    }

    // Tuotteen lisääminen ostoskoriin
    if(isset($_GET['add'])) {
        // Hae tuotteen nimi tietokannasta
        $sql = "SELECT nimi, hinta, kuvaus FROM tuotteet WHERE tuote_id=" . $_GET['add'];
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $ostoskori->lisaaTuote($_GET['add'], $row["nimi"], $row["hinta"], $row["kuvaus"]);
            }
        }
        $sql = "UPDATE varasto SET maara=maara-1 WHERE tuote_id = " . $_GET['add'];
        $result = $conn ->query($sql);
    }

    // Tuotteen poistaminen ostoskorista
    if(isset($_GET['remove'])) {
        $ostoskori->poistaTuote($_GET['remove']);
        $sql = "UPDATE varasto SET maara=maara+1 WHERE tuote_id = " . $_GET['remove'];
        $result = $conn ->query($sql);
    }

    // Ostoskorin tallennus tietokantaan
    if(isset($_GET['checkout'])) {
        $ostoskori->tallennaOstoskori();
    }

    echo '<br>Ostoskorissa on ' . $ostoskori->naytaTuotteidenMaara() . ' tuotetta.<br>';
    echo 'Hinta: ' . $ostoskori->naytaTuotteidenHinta() . '€<br><br>';

    $ostoskori->naytaTuotteidenNimi();

    echo "<br><form method='get' action='asiakas.php'>";
    echo "<input type='submit' value='Ostoskori'></form>";

    // Tuotteiden haku tietokannasta
    $sql = "SELECT tuotteet.nimi, varasto.maara FROM tuotteet, varasto WHERE tuotteet.tuote_id = varasto.tuote_id ORDER BY varasto.maara";
    $result = $conn ->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            if ($row["maara"] < 5) {
                echo '<p>' . $row["nimi"] . ': ' . $row["maara"] . ' kpl</p> ';
            }
            
        }
    }

    // Raportti
    echo "<br><form method='get' action='raportti.php'><input type='submit' value='Raportti'></form>";
    echo "<br><form method='get' action='lisaa_tuote.php'><input type='submit' value='Lisää tuote'></form>";

}

?>