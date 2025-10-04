<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    exit();
}

include_once("../db/connect_to_db.php");
include_once("../get_korisnik_id.php");

$pdo = connectToDBWithPDO();

$korisnikid = getKorisnikID();

if (!isset($_POST['date_filter'])) {
    echo json_encode(["error" => "Morate postaviti datum pre nego što zatražite izveštaj."]);
    exit();
}

$broj_smena_prepodne = 0;
$broj_smena_popodne = 0;

if ($_POST['date_filter'] === "datum") {
    $datum_calendar = $_POST['datum'];

    $year = explode("/", $datum_calendar)[2];
    $month = explode("/", $datum_calendar)[1];
    $date = explode("/", $datum_calendar)[0];

    $datum_raw = $year . "-" . $month . "-" . $date;

    $datum_sql = date('Y-m-d', strtotime($datum_raw));

    //prepodnevna smena je ona koja pocinje pre 12 sati
    $sql1 = "SELECT COUNT(*) FROM smena WHERE DATE(Datum) = DATE(:datum) 
            AND HOUR(VremeOd) < 12
            AND FK_KorisnikID_S = :korisnikid";
    $stmt1 = $pdo->prepare($sql1);
    $stmt1->execute(["datum" => $datum_sql, "korisnikid" => $korisnikid]);
    $broj_smena_prepodne = (int)$stmt1->fetchColumn();


    //popodnevna smena je ona koja pocinje od 12 sati ili nakon toga
    $sql2 = "SELECT COUNT(*) FROM smena WHERE DATE(Datum) = DATE(:datum)
            AND HOUR(VremeOd) >= 12
            AND FK_KorisnikID_S = :korisnikid";
    $stmt2 = $pdo->prepare($sql2);
    $stmt2->execute(["datum" => $datum_sql, "korisnikid" => $korisnikid]);
    $broj_smena_popodne = (int)$stmt2->fetchColumn();

    // echo json_encode(["debug" => "datum:" . $datum_raw]);
    // exit();
}

if ($_POST['date_filter'] === "interval") {
    $datumod_calendar = $_POST['datum_od'];
    $datumdo_calendar = $_POST['datum_do'];

    $year = explode("/", $datumod_calendar)[2];
    $month = explode("/", $datumod_calendar)[1];
    $date = explode("/", $datumod_calendar)[0];

    $datumod_raw = $year . "-" . $month . "-" . $date;

    $yeardo = explode("/", $datumdo_calendar)[2];
    $monthdo = explode("/", $datumdo_calendar)[1];
    $datedo = explode("/", $datumdo_calendar)[0];

    $datumdo_raw = $yeardo . "-" . $monthdo . "-" . $datedo;

    $datum_od_sql = date('Y-m-d', strtotime($datumod_raw));
    $datum_do_sql = date('Y-m-d', strtotime($datumdo_raw));

    $sql3 = "SELECT COUNT(*) FROM smena 
            WHERE DATE(Datum) BETWEEN DATE(:datum_od) AND DATE(:datum_do)
            AND HOUR(VremeOd) < 12
            AND FK_KorisnikID_S = :korisnikid";
    $stmt3 = $pdo->prepare($sql3);
    $stmt3->execute(["datum_od" => $datum_od_sql, "datum_do" => $datum_do_sql, "korisnikid" => $korisnikid]);
    $broj_smena_prepodne = (int)$stmt3->fetchColumn();



    $sql4 = "SELECT COUNT(*) FROM smena 
            WHERE DATE(Datum) BETWEEN DATE(:datum_od) AND DATE(:datum_do)
            AND HOUR(VremeOd) >= 12
            AND FK_KorisnikID_S = :korisnikid";
    $stmt4 = $pdo->prepare($sql4);

    $stmt4->execute(["datum_od" => $datum_od_sql, "datum_do" => $datum_do_sql, "korisnikid" => $korisnikid]);

    $broj_smena_popodne = (int)$stmt4->fetchColumn();

    //echo json_encode(["debug" => "interval: " . $broj_smena_prepodne . "/" . $broj_smena_popodne]);
    // echo json_encode(["debug" => "datumod_Db: " . $datum_od_sql . ", datumdo_Db: " . $datum_do_sql]);
    // exit();
}

if ($_POST['date_filter'] === "mesec_godina") {

    $months = array();
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'mesec_') === 0) { //This line is acting as a filter—it checks whether the current key in the $_POST array starts with the string "mesec_", if the position of $key in mesec_ is starting position, that is, $key appears at index 0 of 'mesec_'.
            $index = substr($key, 6); // get the number after 'item_'
            $months[(int)$index] = (int)$value;
        }
    }

    $years = array();

    foreach ($_POST as $key => $value) {
        if (strpos($key, 'godina_') === 0) { //This line is acting as a filter—it checks whether the current key in the $_POST array starts with the string "godina_", if the position of $key in godina_ is starting position, that is, $key appears at index 0 of 'godina_'.
            $index = substr($key, 7); // get the number after 'item_'
            $years[(int)$index] = (int)$value;
        }
    }



    $whereParts = [];
    $params = [];

    foreach ($months as $i => $month) {
        //if (isset($years[$i])) {
        $whereParts[] = "(MONTH(Datum) = :month$i AND YEAR(Datum) = :year$i)";
        $params["month$i"] = $month;
        $params["year$i"] = $years[$i];
        //}
    }
    $where = implode(" OR ", $whereParts); ///spajanje elemenata niza sa prvim argumentom funkcije

    $params["korisnikid"] = $korisnikid;

    //PREPODNE
    $sql5 = "SELECT COUNT(*) FROM smena 
            WHERE " . $where . " AND HOUR(VremeOd) < 12 AND FK_KorisnikID_S = :korisnikid";
    $stmt5 = $pdo->prepare($sql5);
    $stmt5->execute($params);
    $broj_smena_prepodne = (int)$stmt5->fetchColumn();


    //POPODNE
    $sql6 = "SELECT COUNT(*) FROM smena 
            WHERE " . $where . " AND HOUR(VremeOd) >= 12 AND FK_KorisnikID_S = :korisnikid";
    $stmt6 = $pdo->prepare($sql6);
    $stmt6->execute($params);
    $broj_smena_popodne = (int)$stmt6->fetchColumn();
}

$pdo = null;
$stmt1 = null;
$stmt2 = null;
$stmt3 = null;
$stmt4 = null;
$stmt5 = null;
$stmt6 = null;


if ($broj_smena_popodne === 0 &&  $broj_smena_prepodne === 0) {
    echo json_encode(["poruka" => "Nemate unosa za odabrani period."]);
    exit();
}
echo json_encode(["prepodne" => $broj_smena_prepodne, "popodne" => $broj_smena_popodne]);
exit();
