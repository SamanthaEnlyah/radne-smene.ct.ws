<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_COOKIE['username'])) {
    echo json_encode(["error" => "Not logged in. Exiting."]);
    exit();
}
include_once("../db/connect_to_db.php");
include_once("../get_korisnik_id.php");
include_once("get_tip_zahtev_status.php");


$pdo = connectToDBWithPDO();
$korisnikid = getKorisnikID();

$sql = "SELECT * FROM korisnik INNER JOIN zahtevzainteresovanogkorisnika ON KorisnikID = FK_ZaposleniKorisnikID
WHERE FK_ZainteresovaniKorisnikID = :korisnikid";
$stmt = $pdo->prepare($sql);
$stmt->execute(["korisnikid" => $korisnikid]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
$html = "";
$html = "  
<colgroup>
    <col style='width: 50%;'>
    <col style='width: 50%;'>
  </colgroup>";

$html .= "<tr>
<th class='label-color' style='text-align: left; padding: 5px; '>Korisnik</th>
<th class='label-color' style='text-align: left; padding: 5px; '>Status zahteva</th>
</tr>";
foreach ($results as $row) {
    $id = $row["KorisnikID"];
    $ime = $row["Ime"];
    $prezime = $row["Prezime"];
    $username = $row["Username"];
    $status = $row["FK_ZahtevStatusID"];
    $tekst_statusa = getZahtevStatusNaziv($status);

    $html .= "<tr class='label-color-normal' >" .
        "<td style='padding: 5px; ' name='ime_prezime'><p style='font-size: 17px;'>" . $ime . " " . $prezime . ", </p><p style='font-size: 17px;'> " . $username . "</p></td>" .
        "<td style='padding: 5px; '><button korisnikid='" . $id . "' name='status_button' class='purple-button' style='width: 100%;'>" . $tekst_statusa . "</button></td>" .
        "</tr>";
}
echo json_encode(["html" => $html]);
exit();
