<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


include_once("db/connect_to_db.php");

$conn = connect();
$conn->set_charset("utf8mb4");

$datumPon = $_POST["datumOd"];
$datumNed = $_POST["datumDo"];

$vremena[0] = $_POST["vremePon"];
$vremena[1] = $_POST["vremeUto"];
$vremena[2] = $_POST["vremeSre"];
$vremena[3] = $_POST["vremeCet"];
$vremena[4] = $_POST["vremePet"];
$vremena[5] = $_POST["vremeSub"];
$vremena[6] = $_POST["vremeNed"];

$korisnikid = getKorisnikID();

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

    if ($vremena[$index] != "" && $vremena[$index] != null) {
        $vremeOd = trim(explode("-", $vremena[$index])[0]);
        $vremeDo = trim(explode("-", $vremena[$index])[1]);


        $stmt = $conn->prepare("INSERT INTO smena (`VremeOd`, `VremeDo`, `OFF`, `FK_NedeljaID`, `FK_DanUNedeljiID`, `Datum`, `FK_KorisnikID_S`) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $off = (int)false;
        $stmt->bind_param("ssiiisi", $vremeOd, $vremeDo, $off, $FK_NedeljaID, $FK_danUNedeljiID, $datum, $korisnikid);
        $stmt->execute();
    } else {

        $stmt = $conn->prepare("INSERT INTO smena (`OFF`, `FK_NedeljaID`, `FK_DanUNedeljiID`, `Datum`, `FK_KorisnikID_S`) VALUES (?, ?, ?, ?, ?)");
        $off = (int)true;
        $stmt->bind_param("iiisi", $off, $FK_NedeljaID, $FK_danUNedeljiID, $datum, $korisnikid);
        $stmt->execute();
    }

    $stmt->close();
}

$conn->close();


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
    if (isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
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
            json_encode(["error" => "Username nije postavljen."]);
            exit();
        }
    } else {
        json_encode(["error" => "Sesija nije postavljena, korisnik nije ulogovan."]);
        exit();
    }
}
