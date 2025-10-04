<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_COOKIE['username'])) {
    echo json_encode(["error" => "Niste ulogovani."]);
    exit();
}


include_once("db/connect_to_db.php");
include_once("get_korisnik_id.php");

$zaposlenikid = getKorisnikID();
$zainteresovanikid = $_POST['zainteresovanikid'];

$sql = "INSERT INTO zainteresovanestrane (`FK_ZainteresovaniKorisnikID`, `FK_ZaposleniKorisnikID`) 
        VALUES (:zainteresovanikid, :zaposenikid)";
$pdo = connectToDBWithPDO();
$stmt = $pdo->prepare($sql);
$stmt->execute(["zainteresovanikid" => $zainteresovanikid, "zaposenikid" => $zaposlenikid]);
echo json_encode(["status" => "Korisnik dodat na listu zaposlenih koji dele smene."]);
exit();
