<?php

include_once("../db/connect_to_db.php");
include_once("../get_korisnik_id.php");

// $ponedeljak_trenutne_nedelje_datum = $_POST["ponedeljak_datum"];
// $ponedeljak_trenutne_nedelje_datum = str_replace("\"", "", $ponedeljak_trenutne_nedelje_datum);
// $ponedeljak_trenutne_nedelje_datum_obj = DateTime::createFromFormat('d/m/Y', $ponedeljak_trenutne_nedelje_datum);

// $ponedeljak_prethodne_nedelje_datum_obj = clone $ponedeljak_trenutne_nedelje_datum_obj;
// $ponedeljak_prethodne_nedelje_datum_obj->modify("-7 day");
// $ponedeljak_prethodni = $ponedeljak_prethodne_nedelje_datum_obj->format('Y-m-d');

// $nedelja_trenutne_sedmice_datum = $_POST["nedelja_datum"];
// $nedelja_trenutne_sedmice_datum = str_replace("\"", "", $nedelja_trenutne_sedmice_datum);
// $nedelja_trenutne_sedmice_datum_obj = DateTime::createFromFormat('d/m/Y', $nedelja_trenutne_sedmice_datum);

// $nedelja_prethodne_sedmice_datum_obj = clone $nedelja_trenutne_sedmice_datum_obj;
// $nedelja_prethodne_sedmice_datum_obj->modify("-7 day");
// $nedelja_prethodna = $nedelja_prethodne_sedmice_datum_obj->format('Y-m-d');

$prethodna_nedelja_id = $_POST['prethodnaNedeljaID'];

//Connect to db
$dbdata = getDataFromEnv();

$dsn = 'mysql:host=' . $dbdata["host"] . ';dbname=' . $dbdata["dbname"] . '';
$user = $dbdata["username"];
$pass = $dbdata["password"];

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "conn succeeded";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

$sql = "SELECT * FROM smena s 
         WHERE s.FK_NedeljaID = :nedeljaid ORDER BY s.Datum";

$stmt = $pdo->prepare($sql);

$stmt->execute(["nedeljaid" => $prethodna_nedelja_id]);
$sedmica = $stmt->fetchAll(PDO::FETCH_ASSOC);
$dani = array();
$datumi = array();
if (!empty($sedmica)) {
    $index =  0;
    foreach ($sedmica as $row_dan) {


        if ($row_dan["FK_TipDanaID"] == getTipDanaID("Radni dan", $pdo)) {
            $vreme_od_object = new DateTime($row_dan["VremeOd"]);
            $vreme_od = $vreme_od_object->format("H:i");

            $vreme_do_object = new DateTime($row_dan["VremeDo"]);
            $vreme_do = $vreme_do_object->format("H:i");
            $dani[$index] = $vreme_od . " - " . $vreme_do;
        } else {
            $oznaka = getOznaka($row_dan["FK_TipDanaID"], $pdo);
            //echo $oznaka;
            $dani[$index] = $oznaka;
        }

        $datumi[$index] = $row_dan['Datum'];

        $index++;
    }
} else {
    $vreme_do = "";
    $vreme_od = "";
    for ($i = 0; $i < 7; $i++) {
        $dani[$i] = "";
        $datumi[$i] = "";
    }
}


function getOznaka($id, $pdo)
{
    $sql = "SELECT `Oznaka` FROM tipdana WHERE TipDanaID=:tipdanaid";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["tipdanaid" => $id]);
    $result = $stmt->fetch();
    return $result['Oznaka'];
}

function getTipDanaID($naziv, $pdo)
{
    $sql = "SELECT `TipDanaID` FROM tipdana WHERE NazivTipaDana =:naziv";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["naziv" => $naziv]);
    $result = $stmt->fetch();
    return $result['TipDanaID'];
}


if ($prethodna_nedelja_id == -1) {

    for ($i = 0; $i < 7; $i++) {
        $dani[$i] = "";
        $datumi[$i] = "";
    }
}


$result = array();
array_push($result, $dani);
// array_push($result, $ponedeljak_prethodni);
// array_push($result, $nedelja_prethodna);
array_push($result, $datumi);


echo json_encode($result);
exit();
