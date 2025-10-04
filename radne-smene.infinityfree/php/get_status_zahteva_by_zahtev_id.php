<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['username'])) {
    echo "Niste ulogovani.";
    exit();
}

include_once("db/connect_to_db.php");
include_once("get_tip_zahtev_status.php");
include_once("log.php");

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
});


try {
    $zahtevid = $_POST['zahtevid'];


    $sql = "SELECT FK_ZahtevStatusID FROM zahtevzainteresovanogkorisnika WHERE ZahtevID = :zahtevid";
    $pdo = connectToDBWithPDO();
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['zahtevid' => $zahtevid]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $statusid = $result["FK_ZahtevStatusID"];

    $pdo = null;
    $stmt = null;
} catch (Exception $e) {
    my_log("Exception: " . $e->getMessage(), "logsdb");
}

$status = getZahtevStatusNaziv($statusid);

echo json_encode(['status' => $status]);
exit();
