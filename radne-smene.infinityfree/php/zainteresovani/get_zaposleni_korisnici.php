<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_COOKIE['username'])) {
    echo json_encode(["error" => "Niste ulogovani."]);
    exit();
}


include_once("../db/connect_to_db.php");
include_once("../get_korisnik_id.php");
$korisnikid = getKorisnikID();

$pdo = connectToDBWithPDO();

$sql = "SELECT `KorisnikID`, `Ime`, `Prezime`, `Username` FROM korisnik k LEFT JOIN zainteresovanestrane z ON k.KorisnikID = z.FK_ZaposleniKorisnikID
WHERE FK_ZainteresovaniKorisnikID = :korisnikid";

$stmt = $pdo->prepare($sql);
$stmt->execute(["korisnikid" => $korisnikid]);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

$ids = [];
$zaposleni = [];
foreach ($result as $row) {
    $data = $row['Ime'] . " " . $row['Prezime'] . ", " . $row['Username'];
    array_push($zaposleni, $data);
    array_push($ids, $row['KorisnikID']);
}

$korisnici = [];
array_push($korisnici, $ids);
array_push($korisnici, $zaposleni);

echo json_encode(["korisnici" => $korisnici]);
exit();

//include("../../html/zainteresovani/smene.html");
