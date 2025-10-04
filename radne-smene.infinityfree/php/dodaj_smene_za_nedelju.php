<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_COOKIE['username'])) {
    return; //or exit();
}

include_once("db/connect_to_db.php");

// $conn = connect();
// $conn->set_charset("utf8mb4");

$pdo = connectToDBWithPDO();

$datumPon = $_POST["datumOd"];
$datumNed = $_POST["datumDo"];

//VREMENA OD
if (!empty($_POST["vremePonOd"])) {
    $vremenaOd[0] = $_POST["vremePonOd"];
}
if (!empty($_POST["vremeUtoOd"])) {
    $vremenaOd[1] = $_POST["vremeUtoOd"];
}
if (!empty($_POST["vremeSreOd"])) {
    $vremenaOd[2] = $_POST["vremeSreOd"];
}
if (!empty($_POST["vremeCetOd"])) {
    $vremenaOd[3] = $_POST["vremeCetOd"];
}
if (!empty($_POST["vremePetOd"])) {
    $vremenaOd[4] = $_POST["vremePetOd"];
}
if (!empty($_POST["vremeSubOd"])) {
    $vremenaOd[5] = $_POST["vremeSubOd"];
}
if (!empty($_POST["vremeNedOd"])) {
    $vremenaOd[6] = $_POST["vremeNedOd"];
}

//VREMENA DO
if (!empty($_POST["vremePonDo"])) {
    $vremenaDo[0] = $_POST["vremePonDo"];
}
if (!empty($_POST["vremeUtoDo"])) {
    $vremenaDo[1] = $_POST["vremeUtoDo"];
}
if (!empty($_POST["vremeSreDo"])) {
    $vremenaDo[2] = $_POST["vremeSreDo"];
}
if (!empty($_POST["vremeCetDo"])) {
    $vremenaDo[3] = $_POST["vremeCetDo"];
}
if (!empty($_POST["vremePetDo"])) {
    $vremenaDo[4] = $_POST["vremePetDo"];
}
if (!empty($_POST["vremeSubDo"])) {
    $vremenaDo[5] = $_POST["vremeSubDo"];
}
if (!empty($_POST["vremeNedDo"])) {
    $vremenaDo[6] = $_POST["vremeNedDo"];
}

$oznake_ids = [];

$oznake_ids[0] = $_POST["vremePonOd_oznakaid"];
$oznake_ids[1] = $_POST["vremeUtoOd_oznakaid"];
$oznake_ids[2] = $_POST["vremeSreOd_oznakaid"];
$oznake_ids[3] = $_POST["vremeCetOd_oznakaid"];
$oznake_ids[4] = $_POST["vremePetOd_oznakaid"];
$oznake_ids[5] = $_POST["vremeSubOd_oznakaid"];
$oznake_ids[6] = $_POST["vremeNedOd_oznakaid"];



foreach ($vremenaOd as $vremeOd) {
    if ($vremeOd == "" || $vremeOd == null) {
        echo json_encode(["error" => "Nisu sva početna vremena smena postavljena."]);
        exit();
    }
}

foreach ($vremenaDo as $vremeDo) {
    if ($vremeDo == "" || $vremeDo == null) {
        echo json_encode(["error" => "Nisu sva krajnja vremena smena postavljena."]);
        exit();
    }
}

$korisnikid = getKorisnikID();

$conn = connect();
$conn->set_charset("utf8mb4");

$stmt2 = $conn->prepare("INSERT INTO nedelja (`DatumOd`, `DatumDo`, `FK_KorisnikID_N`) VALUES (?, ?, ?)");

//format date for inserting in mariadb
$datumPon = $_POST['datumOd'];
$dateObjPon = DateTime::createFromFormat('d/m/Y', $datumPon);
$formattedDatumPon = $dateObjPon->format('Y-m-d');

$datumNed = $_POST['datumDo'];
$dateObjNed = DateTime::createFromFormat('d/m/Y', $datumNed);
$formattedDatumNed = $dateObjNed->format('Y-m-d');

//bind parameter after formatting
$stmt2->bind_param("ssi", $formattedDatumPon, $formattedDatumNed, $korisnikid);

$stmt2->execute();

$FK_NedeljaID = $conn->insert_id;
//echo $FK_NedeljaID;

$stmt2->close();

for ($index = 0; $index < 7; $index++) {

    $datum;
    $FK_danUNedeljiID;
    switch ($index) {
        case 0: {
                //echo "ponedeljak" . "<br>";
                $FK_danUNedeljiID = getIDDanUNedelji($conn, "Ponedeljak");
                $datum = $formattedDatumPon;
                break;
            }
        case 1: {
                //echo "utorak" . "<br>";
                $FK_danUNedeljiID = getIDDanUNedelji($conn, "Utorak");
                $formattedDatumUto = clone $dateObjPon;
                $formattedDatumUto->modify("+1 day");
                $datum = $formattedDatumUto->format('Y-m-d');

                break;
            }
        case 2: {
                //echo "sreda" . "<br>";
                $FK_danUNedeljiID = getIDDanUNedelji($conn, "Sreda");

                //echo "FK_danUNedeljiID just before insert: " . $FK_danUNedeljiID . "<br>";

                $formattedDatumSre = clone $dateObjPon;
                $formattedDatumSre->modify("+2 day");
                $datum = $formattedDatumSre->format('Y-m-d');
                break;
            }
        case 3: {
                //echo "cetvrtak" . "<br>";
                $FK_danUNedeljiID = getIDDanUNedelji($conn, "Četvrtak");

                //echo "FK_danUNedeljiID just before insert: " . $FK_danUNedeljiID . "<br>";

                $formattedDatumCet = clone $dateObjPon;
                $formattedDatumCet->modify("+3 day");
                $datum = $formattedDatumCet->format('Y-m-d');
                break;
            }
        case 4: {
                //echo "petak" . "<br>";
                $FK_danUNedeljiID = getIDDanUNedelji($conn, "Petak");
                $formattedDatumPet = clone $dateObjPon;
                $formattedDatumPet->modify("+4 day");
                $datum = $formattedDatumPet->format('Y-m-d');
                break;
            }
        case 5: {
                //echo "subota" . "<br>";
                $FK_danUNedeljiID = getIDDanUNedelji($conn, "Subota");
                $formattedDatumSub = clone $dateObjPon;
                $formattedDatumSub->modify("+5 day");
                $datum = $formattedDatumSub->format('Y-m-d');
                break;
            }
        case 6: {
                //echo "nedelja" . "<br>";
                $FK_danUNedeljiID = getIDDanUNedelji($conn, "Nedelja");
                $datum = $formattedDatumNed;
                break;
            }
    }

    //if (isset($vremenaOd[$index]) && isset($vremenaDo[$index])) {
    if (!isset($vremenaOd[$index])) $vremenaOd[$index] = NULL;
    if (!isset($vremenaDo[$index])) $vremenaDo[$index] = NULL;
    $sql = "INSERT INTO smena (`VremeOd`, `VremeDo`, `Datum`, `FK_TipDanaID`, `FK_NedeljaID`, `FK_DanUNedeljiID`, `FK_KorisnikID_S`)
                            VALUES (:vremeod, :vremedo, :datum, :fk_tipdanaid, :fk_nedeljaid, :fk_danunedelji, :fk_korisnikid_s);";

    $stmt3 = $pdo->prepare($sql);
    $stmt3->execute([
        "vremeod" => $vremenaOd[$index],
        "vremedo" => $vremenaDo[$index],
        "datum" => $datum,
        "fk_tipdanaid" => $oznake_ids[$index],
        "fk_nedeljaid" => $FK_NedeljaID,
        "fk_danunedelji" => $FK_danUNedeljiID,
        "fk_korisnikid_s" => $korisnikid
    ]);
}


function getIDDanUNedelji($conn, $dan)
{
    //echo "getIDDanUNedelji function entered" . "<br>";
    $stmt3 = $conn->prepare("SELECT DanUNedeljiID FROM danunedelji WHERE Naziv = ?");
    $stmt3->bind_param("s", $dan);
    $stmt3->execute();
    //echo "executed get id dan u nedelji" . "<br>";
    $id = -1;
    $result = $stmt3->get_result(); // Fetch result set
    if ($result->num_rows > 0) {
        //echo "found id dan u nedelji" . "<br>";
        $row = $result->fetch_assoc(); // Get single row as associative array
        $id = $row["DanUNedeljiID"];
        // echo "id dan u nedelji = " . $id . "<br>";
    } else {
        echo json_encode(["error" => "No match found for: " . $dan . "<br>"]);
        exit();
    }
    $stmt3->close();
    return $id;
}


function getKorisnikID()
{
    // echo "KORISNIK: " . $_SESSION['username'];
    if (isset($_COOKIE['username'])) {
        $username = $_COOKIE['username'];
        //echo $username;
        if (!empty($username)) {
            $conn2 = connect();
            $sql = "SELECT KorisnikID FROM korisnik WHERE Username = ?";
            $stmt = $conn2->prepare($sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result(); // Fetch result set
            if ($result->num_rows > 0) {

                //echo "num rows > 0, ";
                $row = $result->fetch_assoc();
                $id = $row["KorisnikID"];

                //echo "id = " . $id;
                $stmt->close();
                $conn2->close();
                return $id;
            }
        } else {
            echo json_encode(["error" => "Username nije postavljen."]);
            exit();
        }
    } else {
        echo json_encode(["error" => "Sesija nije postavljena, korisnik nije ulogovan."]);
        exit();
    }
}



$stmt3 = null;
$pdo = null;
$conn->close();



echo json_encode(["nedeljaid" => $FK_NedeljaID]);
exit();
