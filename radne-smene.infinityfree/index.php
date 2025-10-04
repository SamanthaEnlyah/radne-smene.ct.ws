<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_COOKIE['username']) && !empty($_COOKIE['username'])) {

    // echo "COOKIE<br>";
    // echo "<pre>";
    // print_r($_COOKIE);
    // echo "</pre>";

    $_SESSION['username'] = $_COOKIE['username'];

    header("Location: home_page.php");
    exit();
}

?>

<!-- RELOAD SE NEKI DESAVA i nije kriva gornja skripta - ovo se desava kad nema <link href=''/>. kad je prazan href -->

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src='js/wait_for_page_to_load_before_showing.js'></script>

    <link rel='stylesheet' href="css/bootstrap.css" />
    <link rel='stylesheet' href="css/authentication.css" />
    <link rel='stylesheet' name='css_theme' href='css/themes/purple_gray.css' />
    <link rel='stylesheet' href="css/responsive_1080.css" />
    <script
        src="https://code.jquery.com/jquery-3.7.1.js"
        integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
    <title>Smene Authenticaton</title>
</head>

<body id='index' hidden>
    <script>
        loadPage("index");
    </script>
    <div id="everything">
        <h1 class="label-color" style='display: inline;'>Radne Smene</h1>

        <span id='theme_icon' style='float: right;'><img style='display: inline; margin-bottom: 5px;' src="icons/theme_paint_brush.png" width="35" height="33" /></span>
        <div id='themes_menu' style='display:none; position: absolute; top: 50px; right: 10px; z-index: 100; font-size: 14px; color: white; border: 1px solid purple; width: 100px; height: 50px; background-color:rgba(106, 4, 165, 1);'>
            <ul style='list-style-type: none; padding-left: 5px; margin-top: 5px;'>
                <li id='theme_purple_gray'>Purple Gray</li>
                <li id='theme_purple_vibrant'>Purple Vibrant</li>
            </ul>
        </div>


        <div class="card-view" id="toast_2" style="display: none;">
            <div id="toast_dialog_1" style="margin: 10px;">
                <div class="my-toast-header">
                    <button class="btn label-color-normal" id="close_toast_2" style="float:right;">X</button>
                    <strong class="me-auto label-color">Info Dialog</strong>

                </div>
                <div class="toast-body" id="toast_message_2">
                    starting text
                </div>
            </div>
        </div>

        <nav class="navbar d-flex">
            <div class="center">
                <div>
                    <ul>
                        <li><a id="log_in_form" class="link label-color">Uloguj se</a></li>
                        <li><a id="sign_up_form" class="link label-color">Napravi nalog</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <div id="info_card_welcome" name="info">
            <div id="info_welcome">
                <div class="card-view" style="padding: 10px;">
                    <p id="close_welcome" class="label-color-normal" style="margin: 5px 5px 5px 5px;">
                        <span style="float:left; ">Dobrodošli u aplikaciju "Radne Smene"!</span><span style="float: right; ">X</span>
                    </p>
                    <div style="height: 40px; width: 100%;"></div>
                    <p class="fs-5 label-color-normal" style=" text-align: justify; ">
                        Opis aplikacije</p>
                    <p class="fs-6 label-color-normal" style="line-height: 30px; text-align: justify; ">
                        Ovo je aplikacija za unos i pregled radnih smena zaposlene osobe u nekoj firmi, kao i za deljenje smena sa drugim korisnicima.
                        Zaposleni korisnici mogu da unose svoje radne smene i da ih dele sa drugima, koje u ovoj aplikaciji nazivamo "Zainteresovanim stranama".
                        Zainteresovane strane mogu da prate zaposlene korisnike i da dobijaju obaveštenja kada oni unesu nove smene.
                        Ovo je korisno ako želiš da obavestiš članove porodice ili prijatelje o tvom radnom rasporedu.
                        Najkorisnija je ako si zaposlen/a u firmi gde se radne smene često menjaju.
                    </p>
                    <!-- <p class="fs-6 label-color-normal" style="line-height: 30px; text-align: justify; ">
                        Možeš uneti svoje smene i podeliti ih sa drugima kako bi znali kada ste slobodni ili zauzeti.
                        Možeš pratiti druge korisnike i videti njihove smene kako bi znao/la kada su oni slobodni ili zauzeti.
                    </p> -->
                    <p class="fs-5 label-color-normal" style=" text-align: justify; ">
                        Kako radi aplikacija</p>
                    <p class="fs-6 label-color-normal" style="line-height: 30px; text-align: justify; ">
                        Zaposleni unosi smene za nedelju dana, od ponedeljka do nedelje.
                        Možeš uneti početak i kraj smene za svaki dan u nedelji.
                        Unosi se i slobodan dan, bolovanje, godišnji odmor, praznik i neobavezni praznik.
                        Android aplikacija ima i widget koji možeš postaviti na ekran tvog telefona.
                        Widget prikazuje tvoje smene za danas i sutra i omogućava brz pristup aplikaciji.
                    </p>

                    <p class="fs-5 label-color-normal" style=" text-align: justify; ">
                        Tipovi naloga</p>
                    <p class="fs-6 label-color-normal" style=" text-align: justify; ">
                        Nalog može biti tipa Zaposleni ili tipa Zainteresovana strana.</p>
                    <p class="fs-6 label-color-normal" style=" text-align: justify; ">
                        Korisnik čiji je tip naloga "Zaposleni" može da unosi i pregleda svoje radne smene.
                        Zaposleni može da prati druge korisnike i pregleda njihove smene.</p>
                    </p>
                    <p class="fs-6 label-color-normal" style=" text-align: justify; ">
                        Korisnik čiji je tip naloga "Zainteresovana strana" može da prati korisnike
                        i da dobija obaveštenja kada su oni uneli nove smene za neku nedelju.
                        Zainteresovana strana može da pregleda smene korisnika koje prati.
                        Zainteresovana strana ne može da unosi ili menja smene korisnika koje prati.
                        Zainteresovana strana može da promeni svoj tip naloga u "Zaposleni" ako želi da unosi i menja svoje smene.
                    </p>

                    <p class="fs-5 label-color-normal" style=" text-align: justify; ">
                        Korišćenje i dostupnost</p>
                    <p class="fs-6 label-color-normal" style=" text-align: justify; ">
                        Aplikacija je jednostavna za korišćenje i dostupna je na Andorid uredjajima i u web browseru.
                        Možeš se prijaviti i koristiti aplikaciju besplatno.</p>
                    </p>
                    <p class="fs-6 label-color-normal" style=" text-align: justify; ">
                        Nadamo se da će ti ova aplikacija pomoći u organizaciji tvog radnog vremena i olakšati komunikaciju sa zainteresovanim stranama.
                        Hvala što koristiš našu aplikaciju!
                    </p>
                </div>
            </div>
        </div>


        <main id="authentication_content">

        </main>

        <div id="test" class="card-view label-color" style='padding: 10px; font-size: 14px; font-weight: normal;'></div>
    </div>



    <script
        src="https://code.jquery.com/jquery-3.7.1.js"
        integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
    <script src="js/android_calls.js"></script>
    <script src="js/authentication_events.js"></script>


    <!-- <script src="../../js/parent_functions.js"></script> -->
    <script src="js/navigation_notifier.js"></script>
    <script src="js/cookie_manager.js"></script>
    <script src="js/info.js"></script>
    <script src="js/scroll.js"></script>
    <script src="js/events_themes.js"></script>


    <script src="js/test.js"></script>

    <script>
        if (getCookie("show_info") == null) {
            console.log("nema kolacica");
        }
        //hide_all_info_balloons();
        show_info_balloon("info_card_welcome");
        $("body").on("click", ".link", function() {
            $("#info_card_welcome").hide();
        });

        setCookie("theme", "purple_gray", 30);
        if (getCookie("theme") != "") {
            $("[name='css_theme']").each(function() {
                $(this).attr("href", "css/themes/" + getCookie("theme") + ".css");
            });
        };

        changeTheme("purple_gray");
    </script>

    <script>
        // After initial load
        notifyAndroidOfNavigation("index.php");
    </script>



</body>

</html>