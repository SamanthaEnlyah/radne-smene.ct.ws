<?php

include_once("../db/connect_to_db.php");

function getTipKorisnikaID($tip_korisnika_naziv)
{
    $pdo = connectToDBWithPDO();
    $sql = "SELECT TipKorisnikaID FROM tipkorisnika WHERE NazivTipaKorisnika = :tip_korisnika_naziv";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["tip_korisnika_naziv" => $tip_korisnika_naziv]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['TipKorisnikaID'] : null;
}
