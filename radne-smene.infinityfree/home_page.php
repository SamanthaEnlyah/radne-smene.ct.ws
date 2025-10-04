<?php

include_once("php/db/connect_to_db.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
    if (!isset($_SESSION['username'])) {
        header("Location: ./index.php");
    }
}


if (isset($_SESSION['username']) && !empty($_SESSION['username'])) {

    // echo "COOKIE<br>";
    // echo "<pre>";
    // print_r($_COOKIE);
    // echo "</pre>";

    $tip = get_tip_ulogovanog_korisnika();
    $tip = strtolower($tip);
    $stranica = "./home_page_" . $tip . ".php";

    if ($tip === "") {
        $stranica = "./index.php";
        //echo $stranica;
    }
    header("Location: " . $stranica);
    exit();
}


function get_tip_ulogovanog_korisnika()
{
    if (isset($_SESSION['username']) && !empty($_SESSION['username'])) {
        // $firstname = $_SESSION['firstname'];
        // $lastname = $_SESSION['lastname'];
        $username = $_SESSION['username'];

        //echo "username: " . $username;

        $pdo = connectToDBWithPDO();

        $sql = "SELECT FK_TipKorisnikaID FROM korisnik WHERE Username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["username" => $username]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            $tipkorisnikaid = $result["FK_TipKorisnikaID"];

            $sql2 = "SELECT NazivTipaKorisnika FROM tipkorisnika WHERE TipKorisnikaID = :id";
            $stmt2 = $pdo->prepare($sql2);
            $stmt2->execute(["id" => $tipkorisnikaid]);
            $resultnaziv = $stmt2->fetch(PDO::FETCH_ASSOC);
            if ($resultnaziv) {
                $tipkorisnika = $resultnaziv["NazivTipaKorisnika"];
                return $tipkorisnika;
            }
        }
    }
    return "";
}

?>

this is passing page

<script src="js/calls_from_android.js"></script>
<script src="js/cookie_manager.js"></script>

<script>
    // setText(getCookie("passphrase"));

    function getCookie(name) {
        var returnValue = null;
        const cookies = document.cookie.split('; ');
        for (let cookie of cookies) {
            const [key, value] = cookie.split('=');
            if (key === name) returnValue = decodeURIComponent(value);
        }
        return returnValue;
    }


    function setCookie(name, value, days) {
        let expires = "";
        if (days) {
            const date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + encodeURIComponent(value) + expires + "; path=/";
    }
    // function setText(text) {
    //         $("#toast_message_1").html("<div>" + text + "</div>");
    //     }

    // function checkPassphrase() {
    //     var cookiePassphraseValue = getCookie("passphrase");
    //     //setText("check: " + cookiePassphraseValue);
    //     if (!cookiePassphraseValue || cookiePassphraseValue !== "true") {
    //         $.ajax({
    //             type: "get",
    //             url: "/html/authentication/auth_error.html",
    //             success: function(response) {
    //                 $("#sign_up_form_everything").html(response);

    //             }
    //         });

    //     }
    // }

    // function closeToast_1() {
    //     $("#toast_1").hide();
    // }

    // function showToast_1(text) {
    //     $("#toast_1").show();
    //     $("#toast_message_1").html("<div>" + text + "</div>");
    // }


    // function setLocationToCenterScreen() {
    //     var element = $("#toast_dialog_1");
    //     element.css("position", "fixed");
    //     element.css("z-index", "100");
    //     element.css("top", "50%");
    //     element.css("left", "10px");
    // }

    // $("body").on("click", "#close_toast_1", function() {
    //     closeToast_1();
    // });

    // function debugCookieInfo() {
    //     setText("=== COOKIE DEBUG ===" +
    //         "Current URL: " + window.location.href +
    //         ", Domain: " + window.location.hostname +
    //         ", Path: " + window.location.pathname +
    //         ", All cookies: " + document.cookie +
    //         ", Passphrase cookie: " + getCookie("passphrase"));
    // }

    //debugCookieInfo();

    /// checkPassphrase();
</script>