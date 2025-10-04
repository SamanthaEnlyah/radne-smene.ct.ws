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
    <link rel='stylesheet' id='datepicker_theme' href="css/jquery_ui/datepicker_custom_copilot_default.css" />
    <link rel='stylesheet' href="css/orientation.css" />
    <link rel='stylesheet' href="css/prikaz_smena.css" />
    <link rel='stylesheet' href="css/notifications.css" />
    <link rel='stylesheet' href="css/themes/common.css" />
    <link rel='stylesheet' name='css_theme' href='' />

    <!-- Serbian date picker Localization -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ui-datepicker/i18n/jquery.ui.datepicker-sr.min.js"></script> -->
</head>

<body id="zaint_home_page" hidden>

    <script>
        loadPage("zaint_home_page");
    </script>

    <div id="everything">

        <span class="label-color" id="fullname" style='float: left;'></span>
        <span id='theme_icon' style='float: right;'><img style='display: inline; margin-bottom: 5px;' src="icons/theme_paint_brush.png" width="35" height="33"></span>
        <div id='themes_menu' style='display:none; position: absolute; top: 50px; right: 10px; z-index: 100; font-size: 14px; color: white; border: 1px solid purple; width: 100px; height: 50px; background-color:rgba(106, 4, 165, 1);'>
            <ul style='list-style-type: none; padding-left: 5px; margin-top: 5px;'>
                <li id='theme_purple_gray'>Purple Gray</li>
                <li id='theme_purple_vibrant'>Purple Vibrant</li>
            </ul>
        </div>

        <nav class="navbar" id="navbar_menu_zainteresovani">
            <h3><span id="naziv_firme"></span> Radne Smene</h3>
            <div>
                <div>
                    <ul>
                        <li>
                            <span class="notification-circle" id="notification_circle" style="display: none"><img src="icons/nove_smene_2.png" width="40px"></span>
                            <a id="tabla_zakacenih_smena" class="link" href="#">
                                <b>Smene</b>
                            </a>
                            <div class="gap-x"></div>
                        </li>
                        <li>

                            <a id="arhiva" class="link" href="#">
                                <b>Arhiva</b>
                            </a>
                            <div class="gap-x"></div>
                        </li>
                        <li>
                            <a id="zahtev_za_deljenje_smena" class="link" href="#">
                                <b>Zatraži deljenje smena</b>
                            </a>
                            <div class="gap-x"></div>
                        </li>
                        <li>
                            <a id="prestanak_primanja_smena" class="link" href="#">
                                <b>Zaustavi primanje smena </b>
                            </a>
                            <div class="gap-x"></div>
                        </li>
                    </ul>
                </div>
            </div>

            <ul>
                <li><img src="icons/log_out_4.png" width="40" id="log_out" style="filter: drop-shadow(2px 2px 4px rgba(162, 0, 255, 1));" /></li>
                <li>
                    <img src="icons/save_purple.png" width="40" id="screenshot_list" class="portrait home_page" style="filter: drop-shadow(2px 2px 4px rgba(162, 0, 255, 1));" />
                    <img src="icons/save_purple.png" width="40" id="screenshot_tabela" class="landscape home_page" style="filter: drop-shadow(2px 2px 4px rgba(162, 0, 255, 1));" />
                </li>
                <li>
                    <img src="icons/yes_info_purple.png" width="40" id="info" style="filter: drop-shadow(2px 2px 4px rgba(162, 0, 255, 1));" />
                </li>
                <li>
                    <img src="icons/settings_purple_9.png" width="40" id="info" style="filter: drop-shadow(2px 2px 4px rgba(106, 4, 165, 1));" />
                </li>
            </ul>
        </nav>


        <div id="info_cards" name="info">

        </div>

        <div id="zainteresovana_strana_content">

        </div>





    </div>

    <div id='test' class="card-view label-color margin-l-r" style='padding: 10px; font-size: 14px; font-weight: normal;'></div>

    <footer class="d-flex card-view margin-l-r">
        <div class="label-color center" style="font-family: 'Georgia', 'Segoe UI', serif; font-size: 11px;">
            Copyright Amethyst&copy; 5. Jul, 2025<br>
            Poslednji put ažurirano: 27. Septembar, 2025
        </div>
    </footer>

    <script src="js/navigation_notifier.js"></script>
    <script
        src="https://code.jquery.com/jquery-3.7.1.js"
        integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
    <script src="js/android_calls.js"></script>
    <script src="js/authentication_events.js"></script>
    <script src="js/events_zainteresovani.js"></script>
    <script src="js/info.js"></script>
    <script src="js/cookie_manager.js"></script>
    <script src="js/calls_from_android.js"></script>
    <script src="js/events_themes.js"></script>
    <script src="js/fcm_notifications.js"></script>
    <script>
        notifyAndroidOfNavigation("home_page_zainteresovani.php");
    </script>

    <script>
        function setGreeting() {
            $.ajax({
                type: "post",
                url: "php/get_full_name_from_session.php",
                success: function(response) {
                    var parsed = JSON.parse(response);
                    if (parsed.fullname) {
                        $("#fullname").html("Zdravo, " + parsed.fullname);
                    }
                }
            });
        }

        setGreeting();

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
                    }
                    if (json.value == "false") {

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
            };

            if (getCookie("show_info") == "true") {
                show_info_balloon("info_ikonice");
                $("#info").attr("src", "icons/yes_info_purple.png");
            } else if (getCookie("show_info") == "false") {
                hide_all_info_balloons();
                $("#info").attr("src", "icons/no_info_purple.png");

            }


            if (getCookie("theme") != "") {
                changeTheme(getCookie("theme"));
            };
        });
    </script>

</body>

</html>