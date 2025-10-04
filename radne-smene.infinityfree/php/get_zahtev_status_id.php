<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['username'])) {
    echo "Niste ulogovani.";
    exit();
}

include_once("db/connect_to_db.php");

function getZahtevStatusID($status_naziv)
{
    $sql = "SELECT ZahtevStatusID FROM zahtevstatus WHERE ZahtevStatus = :statusnaziv";
    $pdo = connectToDBWithPDO();
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['statusnaziv' => $status_naziv]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['ZahtevStatusID'];
}
