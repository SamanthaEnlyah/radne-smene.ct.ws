<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    echo json_encode(["error" => "Niste ulogovani."]);
    exit();
}

include_once("db/connect_to_db.php");
include_once("get_korisnik_id.php");

$nedeljaid = $_POST['nedeljaid'];

//echo "<script>$('#test').html('nedeljaid: " . $nedeljaid . "'); alert('jel se ovo pokrece?');</script>";

$pdo = connectToDBWithPDO();

$korisnikid = getKorisnikID();

$sql1 = "SELECT * FROM nedelja WHERE NedeljaID = :nedeljaid AND FK_KorisnikID_N = :korisnikid";
$stmt = $pdo->prepare($sql1);
$stmt->execute(["nedeljaid" => $nedeljaid, "korisnikid" => $korisnikid]);
$result = $stmt->fetch();
$ponedeljak_datum = $result["DatumOd"];
$nedelja_datum = $result["DatumDo"];


// $ponedeljak_trenutne_nedelje_datum = $ponedeljak_datum;
// // $ponedeljak_trenutne_nedelje_datum = str_replace("\"", "", $ponedeljak_trenutne_nedelje_datum);
// $ponedeljak_trenutne_nedelje_datum_obj = DateTime::createFromFormat('d/m/Y', $ponedeljak_trenutne_nedelje_datum);

// $ponedeljak_sledece_nedelje_datum_obj = clone $ponedeljak_trenutne_nedelje_datum_obj;
// $ponedeljak_sledece_nedelje_datum_obj->modify("+7 day");
// $ponedeljak_sledeci = $ponedeljak_sledece_nedelje_datum_obj->format('Y-m-d');

// $nedelja_trenutne_sedmice_datum = $nedelja_datum;
// // $nedelja_trenutne_sedmice_datum = str_replace("\"", "", $nedelja_trenutne_sedmice_datum);
// $nedelja_trenutne_sedmice_datum_obj = DateTime::createFromFormat('d/m/Y', $nedelja_trenutne_sedmice_datum);

// $nedelja_sledece_sedmice_datum_obj = clone $nedelja_trenutne_sedmice_datum_obj;
// $nedelja_sledece_sedmice_datum_obj->modify("+7 day");
// $nedelja_sledeca = $nedelja_sledece_sedmice_datum_obj->format('Y-m-d');



//Connect to db
// $dbdata = getDataFromEnv();

// $dsn = 'mysql:host=' . $dbdata["host"] . ';dbname=' . $dbdata["dbname"] . '';
// $user = $dbdata["username"];
// $pass = $dbdata["password"];

// try {
//     $pdo = new PDO($dsn, $user, $pass);
//     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//     //echo "conn succeeded";
// } catch (PDOException $e) {
//     echo "Connection failed: " . $e->getMessage();
// }



//Execute statement getting first previous week that has data in smena
$sql = "SELECT DISTINCT * FROM nedelja n INNER JOIN smena s ON n.NedeljaID = s.FK_NedeljaID 
        WHERE DatumOd = :datum_od 
        AND DatumDo = :datum_do 
        AND n.FK_KorisnikID_N = :korisnikid
        ORDER BY n.DatumOd ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute(["datum_od" => $ponedeljak_datum, "datum_do" => $nedelja_datum, "korisnikid" => $korisnikid]);
$sedmica = $stmt->fetchAll(PDO::FETCH_ASSOC);
$dani = array();
$datumi = array();
if (!empty($sedmica)) {
    $index =  0;
    foreach ($sedmica as $row_dan) {

        if ($row_dan["FK_TipDanaID"] == 1) {
            $vreme_od_object = new DateTime($row_dan["VremeOd"]);
            $vreme_od = $vreme_od_object->format("H:i");

            $vreme_do_object = new DateTime($row_dan["VremeDo"]);
            $vreme_do = $vreme_do_object->format("H:i");
            $dani[$index] = $vreme_od . " - " . $vreme_do;
        } else {
            $oznaka = getOznaka($row_dan["FK_TipDanaID"], $pdo);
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

$sedmica = null;

$result = array();
array_push($result, $dani);
array_push($result, $ponedeljak_datum);
array_push($result, $nedelja_datum);
array_push($result, $datumi);


echo json_encode($result);
exit();
