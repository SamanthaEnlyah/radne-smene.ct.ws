<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['username'])) {
    if (!isset($_COOKIE['username'])) {
        header("Location: ./index.php");
    } else {
        $_SESSION['username'] = $_COOKIE['username'];
    }
}
?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radne Smene</title>

    <script src="js/wait_for_page_to_load_before_showing.js"></script>

    <link rel='stylesheet' href="css/responsive_max_400.css" />
    <link rel='stylesheet' href="css/bootstrap.css" />
    <link rel='stylesheet' href="css/responsive_1080.css" />
    <link rel='stylesheet' href="css/jquery_ui/jquery-ui.css" />
    <link rel='stylesheet' href="css/jquery_ui/jquery-ui.theme.css" />
    <link rel='stylesheet' href="css/jquery_ui/jquery-ui.structure.css" />

    <!-- datepicker: Ovo bi trebalo da bude ispravna za datepicker -->
    <link rel='stylesheet' id='datepicker_theme' href="css/jquery_ui/datepicker_custom_copilot_default.css" />


    <!-- datepicker: ova radi ali je skroz ljubicasta i ruzna -->
    <!-- <link rel='stylesheet' href="css/jquery_ui/datepicker-custom.css" /> -->

    <link rel='stylesheet' href="css/orientation.css" />
    <link rel='stylesheet' href="css/prikaz_smena.css" />
    <link rel='stylesheet' href="css/notifications.css" />


    <!-- najbitnija tema, ceo sajt -->
    <link rel='stylesheet' href="css/themes/common.css" />
    <link rel='stylesheet' name='css_theme' href="" />

</head>

<body id="home_page" hidden>

    <script>
        loadPage("home_page");
    </script>

    <div class="card-view" id="toast_1" style="display: none; position: fixed; top: 10%; left: 5%; box-shadow: 5px 5px 15px black; width: 90%; background-image: linear-gradient(0deg, rgba(120, 74, 188, 1), rgba(188, 151, 243, 1))">
        <div class=" my-toast" id="toast_dialog_1" style="margin: 10px;">
            <div class="my-toast-header">
                <button class="btn label-color" id="close_toast_1" style="float:right; margin-top: -30px; font-size: 20px; line-height: 40px;">X</button>

                <strong class="me-auto label-color" style="line-height: 40px;">Stranica za Zaposlene informacije</strong>

            </div>
            <div class="toast-body label-color-normal-bright" id="toast_message_1">

            </div>
        </div>
    </div>

    <div id="everything">
        <span class="label-color" id="fullname" style='float: left;'>

        </span>

        <span id='theme_icon' style='float: right;'><img style='display: inline; margin-bottom: 5px;' src="icons/theme_paint_brush.png" width="35" height="33"></span>
        <div id='themes_menu' style='display:none; position: absolute; top: 50px; right: 10px; z-index: 100; font-size: 14px; color: white; border: 1px solid purple; width: 100px; height: 50px; background-color:rgba(106, 4, 165, 1);'>
            <ul style='list-style-type: none; padding-left: 5px; margin-top: 5px;'>
                <li id='theme_purple_gray'>Purple Gray</li>
                <li id='theme_purple_vibrant'>Purple Vibrant</li>
            </ul>
        </div>

        <nav class="navbar" id="navbar_menu">

            <h3><span id="naziv_firme"></span> Radne Smene</h3>
            <div>
                <div>
                    <ul>

                        <li>
                            <a id="unos" class="link" href="#">
                                <b>Unos novih smena</b>
                            </a>
                        </li>
                        <li>
                            <a id="prikaz" class="link" href="#">
                                <b>Prikaz smena za ovu nedelju</b>
                            </a>
                        </li>
                        <li>
                            <a id="arhiva" class="link" href="#">
                                <b>Arhiva</b>
                            </a>
                        </li>

                        <li>
                            <a id="izvestaji" class="link" href="#">
                                <b>Pretraga i izveštaji</b>
                            </a>
                        </li>
                        <li>
                            <a id="deljenje_korisnicima" class="link" href="#">
                                <b>Deljenje tvojih smena i zahtevi</b>
                            </a>
                            <div class="gap-x"></div>
                        </li>
                        <li>
                            <a id="zaposleni_upucuje_zahtev_za_deljenje_smena" class="link" href="#">
                                <b>Zatraži deljenje smena</b>
                            </a>
                            <div class="gap-x"></div>
                        </li>
                        <li>
                            <span class=" notification-circle" id="notification_circle" style="display: none"><img src="icons/nove_smene_2.png" width="35px"></span>
                            <a id="podeljene_samnom" class="link" href="#">
                                <b>Pogledaj smene deljene sa tobom</b>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <span>

                <ul style="display: inline-block;">
                    <li><img src="icons/log_out_4.png" width="40" id="log_out" style="filter: drop-shadow(2px 2px 4px rgba(162, 0, 255, 1));" /></li>
                    <li>
                        <img src="icons/save_purple.png" width="40" id="screenshot_list" class="portrait" style="filter: drop-shadow(2px 2px 4px rgba(162, 0, 255, 1));" />
                        <img src="icons/save_purple.png" width="40" id="screenshot_tabela" class="landscape" style="filter: drop-shadow(2px 2px 4px rgba(162, 0, 255, 1));" />
                    </li>
                    <li>
                        <img src="icons/yes_info_purple.png" width="40" id="info" style="filter: drop-shadow(2px 2px 4px rgba(162, 0, 255, 1));" />
                    </li>
                    <li>
                        <img src="icons/settings_purple_9.png" width="40" id="info" style="filter: drop-shadow(2px 2px 4px rgba(106, 4, 165, 1));" />
                    </li>
                </ul>
            </span>
        </nav>


        <div id="info_cards" name="info">
            <div id="info_ikonice" class="info-ikonice">
                <div class="margin-lr">
                    <p id="close_ikonice" class="fc-white" style="float: right; margin: 5px 5px 5px 0 ;">X</p>
                </div>
                <div class="card-view bg-pink" style="padding: 10px;">
                    <div class="fc-white fs-6" style="display: inline; margin: 5px 5px 5px 0; font-size:small; color: white;">
                        <img src="icons/yes_info_purple.png" width="40" style="filter: drop-shadow(2px 2px 4px rgba(162, 0, 255, 1));" />
                        <p style="text-align: justify;">Ova ikonica služi za prikazivanje ili ukljanjanje informativnih balončića, kao što je ovaj.</p>

                        <img src="icons/save_purple.png" width="40" style="filter: drop-shadow(2px 2px 4px rgba(162, 0, 255, 1));" />
                        <p style="text-align: justify;">Klikom na ovu ikonicu napraviće se dve slike na vašem telefonu u folderu Pictures/Radne Smene, na internoj memoriji. Prikazaće se u Galeriji.
                            Ove slike prikazuju smene za odabranu nedelju.
                            Jedna slika je crno-bela i ona je pogodna za štampanje. Druga je u boji i služi za lak pristup
                            smenama, bez ulaska u aplikaciju.
                            Ova opcija radi u delovima aplikacije "Prikaz smena za ovu nedelju" i "Arhiva".</p>
                        </p>

                        <img src="icons/settings_purple_1.png" width="40" style="filter: drop-shadow(2px 2px 4px rgba(162, 0, 255, 1));" />
                        <p style="text-align: justify;">
                            Ovo su podešavanja.<br>
                            Možete menjati:<br>
                        <ol>
                            <li>Da li će ponuđena vremena za smene biti prikazana na sat vremena ili na pola sata,</li>
                            <li>Koje je najranije vreme za početak smene u ponuđenim vremenima,</li>
                            <li>Nakasniji kraj smene,</li>
                            <li>Najkraću smenu (5 sati, 6 sati,...),</li>
                            <li>Da li da aplikacija računa smenu koja počinje od 12 kao prepodnevnu ili kao popodnevnu smenu.</li>
                        </ol>
                        </p>

                        <img src="icons/log_out_4.png" width="40" style="filter: drop-shadow(2px 2px 4px rgba(162, 0, 255, 1));" />
                        <p style="text-align: justify;">
                            Ovo je odjavljivanje iz aplikacije. Ako kliknete na ovu ikonicu, prikazaće se
                            početna stranica, u kojoj imate opciju za Logovanje i za Pravljenje novog naloga.
                            Kada se odjavite, morate se ponovo Ulogovati da bi ste koristili aplikaciju.

                        </p>
                    </div>
                </div>
            </div>


        </div>


        <!-- <img id="test_image" src='icons/image-placeholder.png' /> -->


        <main id="content">

        </main>
    </div>

    <div id='test' class="card-view label-color margin-l-r" style='padding: 10px; font-size: 14px; font-weight: normal;'></div>
    <script
        src="https://code.jquery.com/jquery-3.7.1.js"
        integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
    <script src="js/jquery-ui.js"></script>


    <footer class="d-flex card-view margin-l-r">
        <div class="label-color center" style="font-family: 'Georgia', 'Segoe UI', serif; font-size: 11px;">
            Copyright Amethyst&copy; 5. Jul, 2025<br>
            Poslednji put ažurirano: 30. Avgust, 2025
        </div>
    </footer>

    <script src="js/cookie_manager.js"></script>
    <script src="js/navigation_notifier.js"></script>
    <script src="js/android_calls.js"></script>
    <script src="js/events.js"></script>
    <script src="js/info.js"></script>
    <script src="js/scroll.js"></script>
    <script src="js/authentication_events.js"></script>
    <script src="js/show_hide.js"></script>
    <script src="js/calls_from_android.js"></script>
    <script src="js/events_themes.js"></script>
    <script src="js/fcm_notifications.js"></script>


    <script>
        notifyAndroidOfNavigation("home_page_zaposleni.php");

        hasNotifications();

        function hasNotifications() {
            $.ajax({
                type: "post",
                url: "php/notifications/user_has_notifications.php",
                data: "",
                success: function(response) {
                    var json = JSON.parse(response);
                    if (json.value == "true") {
                        $("#notification_circle").css("display", "block");
                        $(".gap-x").css("display", "inline-block");
                    }
                    if (json.value == "false") {

                        $(".gap-x").css("display", "none");
                        $("#notification_circle").css("display", "none");
                    }
                    if (json.error) alert(json.error);
                    if (json.debug) alert(json.debug);
                }
            });
            return false;
        }

        $(document).ready(function() {
            if (getCookie("show_info") == null) {
                setCookie("show_info", "true", 100);
                //alert("show info is set automaticaly to true");
            };

            if (getCookie("show_info") == "true") {
                show_info_balloon("info_ikonice");
                $("#info").attr("src", "icons/yes_info_purple.png");
                //alert("show info is: " + getCookie("show_info"));
            } else if (getCookie("show_info") == "false") {
                hide_all_info_balloons();
                $("#info").attr("src", "icons/no_info_purple.png");
                //alert("show info is: " + getCookie("show_info"));
            }


            if (getCookie("theme") != "") {
                changeTheme(getCookie("theme"));
                // $("[name='css_theme']").each(function() {
                //     $(this).attr("href", "css/themes/" + getCookie("theme") + ".css");
                // });
            };
        });

        $("#screenshot_list").addClass("home_page");
        $("#screenshot_tabela").addClass("home_page");

        function setGreeting() {
            $.ajax({
                type: "post",
                url: "/php/get_full_name_from_session.php",
                success: function(response) {

                    var parsed = JSON.parse(response);
                    if (parsed) {
                        if (parsed.fullname) {
                            $("#fullname").html("Zdravo, " + parsed.fullname);
                        }
                        if (parsed.error) {
                            $("#fullname").html(parsed.error);
                        }
                    }
                }
            });
        }

        setGreeting();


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
    </script>
</body>

</html>