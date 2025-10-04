<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    echo json_encode(["error" => "Not logged in. Exiting."]);
    exit();
}

include_once("../db/connect_to_db.php");
include_once("../get_korisnik_id.php");


$pdo = connectToDBWithPDO();


$korisnikid = getKorisnikID();

//TODO
$sql = "SELECT * FROM zainteresovanestrane INNER JOIN korisnik ON FK_ZaposleniKorisnikID = KorisnikID
WHERE FK_ZainteresovaniKorisnikID = :korisnikid";
$stmt = $pdo->prepare($sql);
$stmt->execute(["korisnikid" => $korisnikid]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
$html = "";
foreach ($results as $row) {
    $id = $row["KorisnikID"];
    $ime = $row["Ime"];
    $prezime = $row["Prezime"];
    $username = $row["Username"];

    $html .= "<li class='label-color-normal' korisnikid='" . $id . "'>" . $ime . " " . $prezime . ", " . $username .
        "<img name='zaposleni_delete' style='display: inline; margin-left: 30px;' korisnikid='" . $id . "' src='icons/x_purple_2.png' width='25' /></li>"; //minus_purple_2
}

echo json_encode(["html" => $html]);
exit();
