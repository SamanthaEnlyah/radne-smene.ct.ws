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
include_once("get_tip_zahtev_status.php");

$pdo = connectToDBWithPDO();

$zaposleniids = [];
foreach ($_POST as $key => $value) {
    if (strpos($key, 'item_') === 0) {
        $index = substr($key, 5); // get the number after 'item_'
        $zaposleniids[(int)$index] = (int)$value;
    }
}

$zainteresovaniid = getKorisnikID();
$statusid = getZahtevStatusID("Poslat");

$sql =

    "INSERT INTO zahtevzainteresovanogkorisnika (FK_ZainteresovaniKorisnikID,   FK_ZaposleniKorisnikID, FK_ZahtevStatusID)
SELECT :zainteresovaniid, :zaposleniid, :statusid
WHERE NOT EXISTS (
    SELECT 1 FROM zahtevzainteresovanogkorisnika 
    WHERE FK_ZainteresovaniKorisnikID = :zainteresovaniid AND FK_ZaposleniKorisnikID = :zaposleniid
);";


$stmt = $pdo->prepare($sql);

$pdo->beginTransaction();
foreach ($zaposleniids as $zaposleniid) {
    $stmt->execute([
        "zainteresovaniid" => $zainteresovaniid,
        "zaposleniid" => $zaposleniid,
        "statusid" => $statusid
    ]);
}
$pdo->commit();
