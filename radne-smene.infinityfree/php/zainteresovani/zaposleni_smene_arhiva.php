<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    if (!isset($_COOKIE['username'])) {
        header("Location: /index.php");
    }
}

include_once("../db/connect_to_db.php");
include_once("../get_korisnik_id.php");

$danasnji_datum = $_POST["danasnji_datum"];
$danasnji_datum = str_replace("\"", "", $danasnji_datum);
//echo $danasnji_datum;
$datum = date('Y-m-d', strtotime(trim($danasnji_datum)));
//echo $datum;

$zaposleniid = $_POST['zaposleniid'];

$dbdata = getDataFromEnv();

// $dan = $_POST['danas_dan'];
// $mesec = $_POST['danas_mesec'];
// $godina = $_POST['danas_godina'];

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

//$korisnikid = getKorisnikID();

//FINDING THIS WEEK 
// $sql = "SELECT NedeljaID, DatumOd, DatumDo FROM Nedelja WHERE CAST(:date AS DATE) BETWEEN DatumOd AND DatumDo";
$sql = "SELECT NedeljaID, DatumOd, DatumDo FROM nedelja 
        WHERE FK_KorisnikID_N = :id 
        ORDER BY DatumOd DESC Limit 1";
$stmt = $pdo->prepare($sql);
// $stmt->execute(['date' => $datum]);
$stmt->execute(["id" => $zaposleniid]);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
$id = "nothing here";
$datumOd = "";
$datumDo = "";
foreach ($results as $row) {
    //GET NEDELJA ID
    $id = $row["NedeljaID"];
    $datumOd = $row["DatumOd"];
    $datumDo = $row["DatumDo"];
}


if (empty($results)) {
    $datumPonF = "";
    $datumUtoF = "";
    $datumSreF = "";
    $datumCetF = "";
    $datumPetF = "";
    $datumSubF = "";
    $datumNedF = "";
    $vreme_do = "";
    $vreme_od = "";
    $vremena = array();
    for ($i = 0; $i < 7; $i++) {
        $vremena[$i] = "";
    }

    include("../../html/zainteresovani/arhiva_placeholders.html");
    return;
}

$datumPon = DateTime::createFromFormat('Y-m-d', $datumOd);
$datumPonF =  $datumPon->format('d. M');

$datumUto = clone $datumPon;
$datumUto->modify("+1 day");
$datumUtoF = $datumUto->format('d. M');

$datumSre = clone $datumPon;
$datumSre->modify("+2 day");
$datumSreF = $datumSre->format('d. M');

$datumCet = clone $datumPon;
$datumCet->modify("+3 day");
$datumCetF = $datumCet->format('d. M');

$datumPet = clone $datumPon;
$datumPet->modify("+4 day");
$datumPetF = $datumPet->format('d. M');

$datumSub = clone $datumPon;
$datumSub->modify("+5 day");
$datumSubF = $datumSub->format('d. M');


$datumNed = DateTime::createFromFormat('Y-m-d', $datumDo);
$datumNedF =  $datumNed->format('d. M');


$datumOd = date("d/m/Y", strtotime($datumOd));
$datumDo = date("d/m/Y", strtotime($datumDo));

$stmt = null;
//echo $id;

$sqlSmene = "SELECT * FROM smena WHERE FK_NedeljaID = :id ORDER BY Datum";
$stmt2 = $pdo->prepare($sqlSmene);
$stmt2->execute(['id' => $id]);
$smene = $stmt2->fetchAll(PDO::FETCH_ASSOC);

$vremena = array();
$index = 0;
foreach ($smene as $row_smena) {

    if ($row_smena["FK_TipDanaID"] == 1) {
        $vreme_od_object = new DateTime($row_smena["VremeOd"]);
        $vreme_od = $vreme_od_object->format("H:i");

        $vreme_do_object = new DateTime($row_smena["VremeDo"]);
        $vreme_do = $vreme_do_object->format("H:i");
        $vremena[$index] = $vreme_od . " - " . $vreme_do;
    } else {
        $oznaka = getOznaka($row_smena["FK_TipDanaID"], $pdo);
        $vremena[$index] = $oznaka;
    }

    $index++;
    // $off = $row_smena["OFF"];

    // if ($off) {
    //     $vremena[$index] = "OFF";
    // } else {

    //     $vreme_od_object = new DateTime($row_smena["VremeOd"]);
    //     $vreme_od = $vreme_od_object->format("H:i");

    //     $vreme_do_object = new DateTime($row_smena["VremeDo"]);
    //     $vreme_do = $vreme_do_object->format("H:i");
    //     $vremena[$index] = $vreme_od . " - " . $vreme_do;
    // }
}


//Popunjavanje filtera


$sql = "SELECT * FROM danunedelji";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
$dani = [];
$index = 0;
foreach ($result as $row) {
    $dani[$row["DanUNedeljiID"]] = $row["Naziv"];
    switch ($index) {
        case 0: {
                $ponID = $row["DanUNedeljiID"];
                break;
            }
        case 1: {
                $utoID = $row["DanUNedeljiID"];
                break;
            }
        case 2: {
                $sreID = $row["DanUNedeljiID"];
                break;
            }
        case 3: {
                $cetID = $row["DanUNedeljiID"];
                break;
            }
        case 4: {
                $petID = $row["DanUNedeljiID"];
                break;
            }
        case 5: {
                $subID = $row["DanUNedeljiID"];
                break;
            }
        case 6: {
                $nedID = $row["DanUNedeljiID"];
                break;
            }
    }
    $index++;
}


function getOznaka($id, $pdo)
{
    $sql = "SELECT `Oznaka` FROM tipdana WHERE TipDanaID=:tipdanaid";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["tipdanaid" => $id]);
    $result = $stmt->fetch();
    return $result['Oznaka'];
}

//FILTERI
// //ID-jevi svih dana u nedelji
// $naziv = $_POST['dan_naziv'];
// $sql = "SELECT DanUNedeljiID  FROM DanUNedelji WHERE Naziv = :naziv";
// $stmt = $pdo->prepare($sql);
// $stmt->execute(['naziv' => $naziv]);

include("../../html/zainteresovani/arhiva_placeholders.html");
