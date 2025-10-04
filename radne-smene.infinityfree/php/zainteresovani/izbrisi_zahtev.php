<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_COOKIE['username'])) {
    echo json_encode(["error" => "Niste ulogovani. Ne možete pristupiti ovoj strani."]);
    exit();
}

include_once("../db/connect_to_db.php");
include_once("../get_korisnik_id.php");


$zaposleni_id = $_POST['zaposleni_id'];
$zainteresovani_id = getKorisnikID();

$sql = "DELETE FROM zahtevzainteresovanogkorisnika
        WHERE FK_ZainteresovaniKorisnikID = :zainteresovani_id
        AND FK_ZaposleniKorisnikID = :zaposleni_id";
$pdo = connectToDBWithPDO();
$stmt = $pdo->prepare($sql);
$stmt->execute(["zainteresovani_id" => $zainteresovani_id, "zaposleni_id" => $zaposleni_id]);
