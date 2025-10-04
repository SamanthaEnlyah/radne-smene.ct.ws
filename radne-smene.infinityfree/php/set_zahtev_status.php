<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['username'])) {
    echo "Niste ulogovani.";
    exit();
}



include_once("db/connect_to_db.php");
include_once("get_zahtev_status_id.php");


$zahtevid = $_POST['zahtevid'];
$status = $_POST['status'];
$statusid = getZahtevStatusID($status);

$sql = "UPDATE zahtevzainteresovanogkorisnika SET FK_ZahtevStatusID = :statusid WHERE ZahtevID = :zahtevid;";
$pdo = connectToDBWithPDO();
$stmt = $pdo->prepare($sql);
$stmt->execute(['statusid' => $statusid, 'zahtevid' => $zahtevid]);
