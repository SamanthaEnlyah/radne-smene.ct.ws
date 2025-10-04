<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_COOKIE['username'])) {
    echo json_encode(["error" => "Niste ulogovani."]);
    exit();
}


include_once("db/connect_to_db.php");
include_once("get_korisnik_id.php");
include_once("get_tip_zahtev_status.php");

$korisnikid = getKorisnikID();
$statusid_poslat = getZahtevStatusID("Poslat");
$statusid_vidjen = getZahtevStatusID("Viđen");

//echo json_encode(["debug" => "status id: poslat - " . $statusid_poslat . ", vidjen - " . $statusid_vidjen]);
$pdo = connectToDBWithPDO();

$sql = "SELECT * FROM zahtevzainteresovanogkorisnika 
WHERE FK_ZaposleniKorisnikID = :korisnikid 
AND (FK_ZahtevStatusID = :statusidposlat OR FK_ZahtevStatusID = :statusidvidjen)"; #

$stmt = $pdo->prepare($sql);
$stmt->execute(["korisnikid" => $korisnikid, "statusidposlat" => $statusid_poslat, "statusidvidjen" => $statusid_vidjen]);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
$html = "
        <colgroup>
            <col style='width: 50%;'>
            <col style='width: 25%;'>
            <col style='width: 25%;'>
        </colgroup>


";
foreach ($result as $row) {
    $zahtevid = $row['ZahtevID'];
    $zaposlenikorisnikid = $row['FK_ZaposleniKorisnikID'];
    $zainteresovanikorisnikid = $row['FK_ZainteresovaniKorisnikID'];
    $statusid = $row['FK_ZahtevStatusID'];

    // get ime, prezime, username of zainteresovanikorisnikid
    $sql2 = "SELECT Ime, Prezime, Username FROM korisnik WHERE KorisnikID = :korisnikid";
    $stmt2 = $pdo->prepare($sql2);
    $stmt2->execute(["korisnikid" => $zainteresovanikorisnikid]);
    $result2 = $stmt2->fetch(PDO::FETCH_ASSOC);
    $imeprezimeusername = $result2['Ime'] . " " . $result2['Prezime'] . ", " . $result2['Username'];

    // get status name
    // $sql3 = "SELECT ZahtevStatus FROM zahtevstatus WHERE ZahtevStatusID = :statusid";
    // $stmt3 = $pdo->prepare($sql3);
    // $stmt3->execute(["statusid" => $statusid]);
    // $result3 = $stmt3->fetch(PDO::FETCH_ASSOC);
    // $statusnaziv = $result3['ZahtevStatus'];

    // create html table row with data and buttons to accept or decline the request
    $html .= "<tr name='zahtev'  data-zahtevid='" . $zahtevid . "'>";

    $html .= "<td style='word-wrap: break-word;' class='label-color-normal'>
            <p style='font-size: 18px;'>" . htmlspecialchars($imeprezimeusername) . "<p></td>";
    // $html .= "<td style=''>" . htmlspecialchars($statusnaziv) . "</td>";

    $html .= "<td>
                <button 
                id='prihvati_zahtev_za_deljenje_smena' 
                class='prihvati_zahtev' 
                style='display: inline; width: 100%;' 
                data-zahtevid='" . $zahtevid . "' 
                zainteresovanastranaid='" . $zainteresovanikorisnikid . "'
                >Prihvati</button> 
            </td>
            <td>
                <button 
                id='odbij_zahtev_za_deljenje_smena' 
                class='odbij_zahtev' 
                style='display: inline; width: 100%; ' 
                data-zahtevid='" . $zahtevid . "'
                zainteresovanastranaid='" . $zainteresovanikorisnikid . "'
                >Odbij</button>    
            </td>";
    $html .= "</tr>";



    $sql3 = "UPDATE zahtevzainteresovanogkorisnika SET FK_ZahtevStatusID = :statusid
             WHERE   ";
    // $stmt3 = $pdo->prepare($sql3);
    // $stmt3->execute(["statusid" => $statusid]);
}
echo json_encode(["html" => $html]);
exit();
