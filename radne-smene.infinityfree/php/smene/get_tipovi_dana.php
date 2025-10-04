<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    echo json_encode(["error" => "You are not logged in"]);
    exit();
}

include_once("../db/connect_to_db.php");

$pdo = connectToDBWithPDO();

$sql = "SELECT * FROM tipdana WHERE Oznaka <> ''";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
$index = 0;
$red = "";
foreach ($results as $row) {
    $index++;
    $oznaka = $row['Oznaka'];
    $red .= "<span name='oznaka' tip_dana_id = '" . $row['TipDanaID'] . "'>" . $oznaka . "</span>" . "&nbsp;&nbsp;<span class='label-color-normal'>|</span>&nbsp;&nbsp;";
    if ($index % 2 == 0) {
        $red = rtrim($red, "&nbsp;&nbsp;<span class='label-color-normal'>|</span>&nbsp;&nbsp;");
        echo "<li class='underline'>" . $red . "</li>";
        $red = "";
    }
}
echo "<li class='underline'>" . $red . "</li>";
