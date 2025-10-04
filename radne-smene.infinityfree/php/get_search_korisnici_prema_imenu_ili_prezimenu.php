<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include_once("db/connect_to_db.php");
include_once("get_korisnik_id.php");

if (!isset($_SESSION['username'])) {
    echo json_encode(["error" => "Not logged in. Exiting aplication."]);
    exit();
}

$korisnikid = getKorisnikID();

$name = $_POST['first_or_last_name'];

$partname_1 = "";
$partname_2 = "";

$pdo = connectToDBWithPDO();

if (str_contains($name, " ")) {
    // echo json_encode(["debug" => "explode: " . count(explode(" ", $name))]);
    // exit();
    $partname_1 = explode(" ", $name)[0];
    $partname_2 = explode(" ", $name)[1];

    if ($partname_1 == "" && $partname_2 == "") return;
    if ($partname_1 == "" && $partname_2 != "") {

        $sql = "SELECT * FROM korisnik
         WHERE 
            ((LOWER(Ime) LIKE CONCAT('%', LOWER(:partname_2), '%')) OR
            (LOWER(Prezime) LIKE CONCAT('%', LOWER(:partname_2), '%')))
            AND KorisnikID != :korisnikid
            AND KorisnikID NOT IN 
            (SELECT FK_ZaposleniKorisnikID FROM zainteresovanestrane WHERE FK_ZaposleniKorisnikID = :korisnikid)
            AND KorisnikID NOT IN
            (SELECT FK_ZainteresovaniKorisnikID FROM zainteresovanestrane WHERE FK_ZaposleniKorisnikID = :korisnikid)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["partname_2" => $partname_2, "korisnikid" => $korisnikid]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    if ($partname_1 != "" && $partname_2 == "") {

        $sql = "SELECT DISTINCT * FROM korisnik k LEFT JOIN zainteresovanestrane z ON k.KorisnikID = z.FK_ZainteresovaniKorisnikID
        WHERE 
                ((LOWER(Ime) LIKE CONCAT('%', LOWER(:partname_1), '%')) OR
                (LOWER(Prezime) LIKE CONCAT('%', LOWER(:partname_1), '%')))
                 AND KorisnikID != :korisnikid
                AND KorisnikID NOT IN 
                (SELECT FK_ZaposleniKorisnikID FROM zainteresovanestrane WHERE FK_ZaposleniKorisnikID = :korisnikid)
                AND KorisnikID NOT IN
                (SELECT FK_ZainteresovaniKorisnikID FROM zainteresovanestrane WHERE FK_ZaposleniKorisnikID = :korisnikid)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["partname_1" => $partname_1, "korisnikid" => $korisnikid]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    if ($partname_1 != "" && $partname_2 != "") {

        $sql = "SELECT  * FROM korisnik 
        WHERE 
                ((LOWER(Ime) LIKE CONCAT('%', LOWER(:partname_1), '%') AND (LOWER(Prezime) LIKE CONCAT('%', LOWER(:partname_2), '%'))
                OR (LOWER(Ime) LIKE CONCAT('%', LOWER(:partname_2), '%')) AND (LOWER(Prezime) LIKE CONCAT('%', LOWER(:partname_1), '%'))))
                AND KorisnikID != :korisnikid
                AND KorisnikID NOT IN 
                (SELECT FK_ZaposleniKorisnikID FROM zainteresovanestrane WHERE FK_ZaposleniKorisnikID = :korisnikid)
                AND KorisnikID NOT IN
                (SELECT FK_ZainteresovaniKorisnikID FROM zainteresovanestrane WHERE FK_ZaposleniKorisnikID = :korisnikid)
                  ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["partname_1" => $partname_1, "partname_2" => $partname_2, "korisnikid" => $korisnikid]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} else {

    $sqlGetKorisnici = "SELECT KorisnikID, Ime, Prezime, Username FROM korisnik 
        WHERE (LOWER(Ime) LIKE CONCAT('%', LOWER(:name), '%') OR LOWER(Prezime) LIKE CONCAT('%', LOWER(:name), '%'))
        AND KorisnikID != :korisnikid
        AND KorisnikID NOT IN 
        (SELECT FK_ZaposleniKorisnikID FROM zainteresovanestrane WHERE FK_ZaposleniKorisnikID = :korisnikid)
        AND KorisnikID NOT IN
        (SELECT FK_ZainteresovaniKorisnikID FROM zainteresovanestrane WHERE FK_ZaposleniKorisnikID = :korisnikid)

        -- AND KorisnikID != :korisnikid 
        -- AND z.FK_ZaposleniKorisnik_ID = :korisnikid 
        -- AND z.FK_ZainteresovaniKorisnikID <> :korisnikid
        -- AND KorisnikID <> z.ZainteresovaniKorisnikID
        ";
    $stmt = $pdo->prepare($sqlGetKorisnici);
    $stmt->execute(["name" => $name, "korisnikid" => $korisnikid]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$zainteresovaniids = [];
$html = "";
foreach ($results as $row) {

    // $zainteresovaniids[$row['KorisnikID']] = $;

    $html .= "<li class='label-color-normal' name='korisnik' id='" . $row["KorisnikID"] . "'>";
    $html .=  $row['Ime'] . " " . $row['Prezime'] . ", " . $row['Username'];
    $html .=  "<li>";
}

// foreach ($zainteresovaniids as $zainteresovaniid) {
// }

echo json_encode(["html" => $html]);
exit();
