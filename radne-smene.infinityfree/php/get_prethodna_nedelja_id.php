<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {

    exit();
}

include_once("db/connect_to_db.php");
include_once("get_korisnik_id.php");

$pdo = connectToDBWithPDO();

$selektovana_nedelja_id = $_POST['selektovana_nedelja'];
$korisnik_id = getKorisnikID();

$sql = "SELECT * FROM nedelja WHERE NedeljaID = :selektovana_nedelja AND FK_KorisnikID_N = :korisnikid";
$stmt = $pdo->prepare($sql);
$stmt->execute(["selektovana_nedelja" => $selektovana_nedelja_id, "korisnikid" => $korisnik_id]);
$result = $stmt->fetch();
$datumod = $result["DatumOd"];
$datumdo = $result["DatumDo"];


$ponedeljak_trenutne_nedelje_datum = $datumod;
//echo $ponedeljak_trenutne_nedelje_datum;
// $ponedeljak_trenutne_nedelje_datum = str_replace("\"", "", $ponedeljak_trenutne_nedelje_datum);
$ponedeljak_trenutne_nedelje_datum_obj = DateTime::createFromFormat('Y-m-d', $ponedeljak_trenutne_nedelje_datum);

$ponedeljak_prethodne_nedelje_datum_obj = clone $ponedeljak_trenutne_nedelje_datum_obj;
$ponedeljak_prethodne_nedelje_datum_obj->modify("-7 day");
$ponedeljak_prethodni = $ponedeljak_prethodne_nedelje_datum_obj->format('Y-m-d');

$nedelja_trenutne_sedmice_datum = $datumdo;
// $nedelja_trenutne_sedmice_datum = str_replace("\"", "", $nedelja_trenutne_sedmice_datum);
$nedelja_trenutne_sedmice_datum_obj = DateTime::createFromFormat('Y-m-d', $nedelja_trenutne_sedmice_datum);

$nedelja_prethodne_sedmice_datum_obj = clone $nedelja_trenutne_sedmice_datum_obj;
$nedelja_prethodne_sedmice_datum_obj->modify("-7 day");
$nedelja_prethodna = $nedelja_prethodne_sedmice_datum_obj->format('Y-m-d');

$sql2 = "SELECT * FROM nedelja 
         WHERE DatumOd = :ponedeljak_prethodni AND DatumDo = :nedelja_prethodna AND FK_KorisnikID_N = :korisnikid";
$stmt = $pdo->prepare($sql2);
$stmt->execute([
    "ponedeljak_prethodni" => $ponedeljak_prethodni,
    "nedelja_prethodna" => $nedelja_prethodna,
    "korisnikid" => $korisnik_id
]);
$result = $stmt->fetch();

if (isset($result["NedeljaID"])) $nedeljaid = $result["NedeljaID"];
else {
    echo json_encode(["debug" => "Nije uneta nedelja."]);
    exit();
}
echo json_encode(["prethodna_nedelja_id" => $nedeljaid]);
exit();
