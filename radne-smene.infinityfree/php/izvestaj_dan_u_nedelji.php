<?php
include_once("db/connect_to_db.php");

$dbdata = getDataFromEnv();

$dsn = 'mysql:host=' . $dbdata["host"] . ';dbname=' . $dbdata["dbname"] . '';
$user = $dbdata["username"];
$pass = $dbdata["password"];

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "conn succeeded";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

$sql = "SELECT DanUNedeljiID FROM danunedelji";
$stmt = $pdo->prepare($sql);
$stmt->execute(); //TODO in send id with ajax +
$filtriraniPodaci = $stmt->fetchAll(PDO::FETCH_ASSOC);
$ids = array();
foreach ($filtriraniPodaci as $row_ID) {
    array_push($ids, $row_ID["DanUNedeljiID"]);
}
$ponID = $ids[0];
$utoID = $ids[1];
$sreID = $ids[2];
$cetID = $ids[3];
$petID = $ids[4];
$subID = $ids[5];
$nedID = $ids[6];


include("../html/izvestaji.html");
