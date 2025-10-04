<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    exit();
}

include_once("db/connect_to_db.php");
include_once("get_korisnik_id.php");

$korisnikid = getKorisnikID();

$pdo = connectToDBWithPDO();


$sql = "SELECT DISTINCT YEAR(Datum) FROM smena
        WHERE FK_KorisnikID_S = :korisnikid
        ORDER BY YEAR(Datum) DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(["korisnikid" => $korisnikid]);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($result as $row) {
    echo "<option value='" . $row['YEAR(Datum)'] . "'>" . $row['YEAR(Datum)'] . "</option>";
}

echo "<option value='0'> Sve godine </option>";
