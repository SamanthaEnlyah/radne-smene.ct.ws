<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_COOKIE['username'])) {
    echo json_encode(["error" => "Ulogujte se."]);
    exit();
}

include_once("../db/connect_to_db.php");
include_once("../get_korisnik_id.php");

$zaposleniid = $_POST['zaposleniid'];

$trenutna_nedelja_datum_od = $_POST['trenutna_nedelja_datum_od'];

$direction = $_POST['direction'];

$pdo = connectToDBWithPDO();

$sql;
if ($direction === "previous") {
    $sql = "SELECT NedeljaID, DatumOd, DatumDo FROM nedelja 
        WHERE DatumOd < :trenutna_nedelja_datum_od AND FK_KorisnikID_N = :userid
        ORDER BY DatumOd DESC 
        LIMIT 1;";
}
if ($direction === "next") {
    $sql = "SELECT NedeljaID, DatumOd, DatumDo FROM nedelja 
        WHERE DatumOd > :trenutna_nedelja_datum_od AND FK_KorisnikID_N = :userid
        ORDER BY DatumOd ASC 
        LIMIT 1;";
}


$stmt = $pdo->prepare($sql);
$stmt->execute(["trenutna_nedelja_datum_od" => $trenutna_nedelja_datum_od, "userid" => $zaposleniid]);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
$json = array();
foreach ($result as $row) {
    array_push($json, $row["NedeljaID"]);
    array_push($json, $row["DatumOd"]);
    array_push($json, $row["DatumDo"]);

    echo json_encode(["nedeljaData" => $json]);
    exit();
}
echo json_encode(["error" => "NO ROWS"]);
exit();
