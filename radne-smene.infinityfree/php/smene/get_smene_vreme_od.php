<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include_once("../db/connect_to_db.php");

$pdo = connectToDBWithPDO();

$oznaka_id = getOznakaID("Radni dan", $pdo);

$sql = "SELECT * FROM vremeod";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// $vremena_od = [];
$svaVremenaUSatu = "";
$sat = "";
echo "<p name='close' class='label-color-normal' style='text-align: right; padding: 0; margin: 0;'>X</p>";
echo "<ul id='tip_dana' class='smene-scroll' ></ul>";
echo "<ul name='sve_smene' class='smene-scroll'>";


foreach ($results as $row) {

    if ($sat == "") {
        $sat = $row["Sat"];
    }

    $satTrenutni = $row["Sat"];

    if ($sat != $satTrenutni) {
        $svaVremenaUSatu = rtrim($svaVremenaUSatu, "<span class='label-color-normal'> | </span>");
        echo "<li name='sati_li' kategorija='sve_smene'>";
        echo $svaVremenaUSatu;
        echo "</li>";
        $svaVremenaUSatu = "";
        $sat = $row["Sat"];
    }

    $reversed = strrev($row["VremeOd"]);
    $vreme = strrev(substr($reversed, 3, strlen($reversed) - 3));
    // array_push($vremena_od, strrev(substr($reversed, 3, strlen($reversed) - 3)));


    //$svaVremenaUSatu = $vreme;


    if ($sat == $satTrenutni) {
        $svaVremenaUSatu .= "<span name='sati_od' 
                            vreme_od_id = '" . $row['VremeOdID'] . "' 
                            oznaka_id='" . $oznaka_id . "'>" . $vreme . "</span>
                            <span class='label-color-normal'> | </span>";
    }
    $sat = $row["Sat"];
}

// flush the last group
if ($svaVremenaUSatu !== "") {
    $svaVremenaUSatu = rtrim($svaVremenaUSatu, "<span class='label-color-normal'> | </span>");
    echo "<li name='sati_li' kategorija='sve_smene'>";
    echo $svaVremenaUSatu;
    echo "</li>";
}

echo "</ul>";


function getOznakaID($naziv_tipa, $pdo)
{
    try {
        //echo "<script>alert('" . $naziv_tipa . "');</script>";
        $sql2 = "SELECT `TipDanaID` FROM tipdana WHERE HEX(NazivTipaDana) = HEX(:nazivdana)";
        $stmt2 = $pdo->prepare($sql2);
        $stmt2->execute(["nazivdana" => $naziv_tipa]);

        $result = $stmt2->fetchColumn();
        //echo "<script>alert('" . $result . "');</script>";
    } catch (Exception $e) {
        echo "<script>alert('" . $e->getMessage() . "');</script>";
    }
    return $result;
}
