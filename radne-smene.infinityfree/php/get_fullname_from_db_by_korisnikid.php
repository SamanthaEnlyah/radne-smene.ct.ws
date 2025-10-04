<?php


if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_COOKIE['username'])) {
    header("Location: /index.php");
    exit();
}

include_once("db/connect_to_db.php");

$korisnikid = $_POST["korisnikid"];

$pdo = connectToDBWithPDO();

$sql = "SELECT `Ime`, `Prezime` FROM korisnik WHERE KorisnikID = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(["id" => $korisnikid]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);
if ($result) {
    $firstname = $result["Ime"];
    $lastname = $result["Prezime"];
    echo json_encode(["firstname" => $firstname, "lastname" => $lastname]);
    exit();
} else {
    echo json_encode(["error" => "Korisnik nije pronađen."]);
    exit();
}
