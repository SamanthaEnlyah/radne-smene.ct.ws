<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_COOKIE['username'])) {
    echo json_encode(["error" => "Niste ulogovani. Ne možete pristupiti ovoj strani."]);
    exit();
}

include_once("db/connect_to_db.php");
include_once("get_korisnik_id.php");


$korisnikid = getKorisnikID();
$zaintkid = $_POST['zainteresovani_id'];

$sql = "DELETE FROM zainteresovanestrane 
        WHERE FK_ZainteresovaniKorisnikID = :zainteresovanikid
        AND FK_ZaposleniKorisnikID = :korisnikid";
$pdo = connectToDBWithPDO();
$stmt = $pdo->prepare($sql);
$stmt->execute(["zainteresovanikid" => $zaintkid, "korisnikid" => $korisnikid]);
