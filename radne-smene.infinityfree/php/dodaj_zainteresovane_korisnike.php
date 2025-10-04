<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    echo json_encode(["error" => "Not logged in. Exiting."]);
    exit();
}

include_once("db/connect_to_db.php");
include_once("get_korisnik_id.php");

$pdo = connectToDBWithPDO();

$zainteresovaniids = [];
foreach ($_POST as $key => $value) {
    if (strpos($key, 'item_') === 0) {
        $index = substr($key, 5); // get the number after 'item_'
        $zainteresovaniids[(int)$index] = (int)$value;
    }
}

$zaposleniid = getKorisnikID();


$sql =

    "INSERT INTO zainteresovanestrane (FK_ZainteresovaniKorisnikID, FK_ZaposleniKorisnikID)
SELECT :zainteresovaniid, :zaposleniid
WHERE NOT EXISTS (
    SELECT 1 FROM zainteresovanestrane 
    WHERE FK_ZainteresovaniKorisnikID = :zainteresovaniid_check AND FK_ZaposleniKorisnikID = :zaposleniid_check
);";


$stmt = $pdo->prepare($sql);

$pdo->beginTransaction();
foreach ($zainteresovaniids as $zainteresovaniid) {
    $stmt->execute([
        "zainteresovaniid" => $zainteresovaniid,
        "zaposleniid" => $zaposleniid,
        "zainteresovaniid_check" => $zainteresovaniid,
        "zaposleniid_check" => $zaposleniid
    ]);
}
$pdo->commit();
