<?php

include_once("../db/connect_to_db.php");

function getZahtevStatusID($zahtev_status)
{
    $pdo = connectToDBWithPDO();
    $sql = "SELECT ZahtevStatusID FROM zahtevstatus WHERE ZahtevStatus = :zahtev_status";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["zahtev_status" => $zahtev_status]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['ZahtevStatusID'] : null;
}


function getZahtevStatusNaziv($zahtev_status_id)
{
    $pdo = connectToDBWithPDO();
    $sql = "SELECT ZahtevStatus FROM zahtevstatus WHERE ZahtevStatusID = :zahtev_status_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["zahtev_status_id" => $zahtev_status_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['ZahtevStatus'] : null;
}
