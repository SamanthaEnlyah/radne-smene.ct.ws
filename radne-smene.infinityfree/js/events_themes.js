$("body").on("click", "#theme_icon", function() {
    $("#themes_menu").toggle();
});

$("body").on("click", "#theme_purple_gray", function () {
    alert("gray");
    setCookie("theme", "purple_gray", 30);
    changeTheme("purple_gray");
   
});

$("body").on("click", "#theme_purple_vibrant", function () {
    alert("vibrant");
    setCookie("theme", "purple_vibrant", 30);
    changeTheme("purple_vibrant");
   
});


function changeTheme(theme) {
    $("[name='css_theme']").each(function() {
        $(this).attr("href", "css/themes/" + theme + ".css");
    });
    $("#datepicker_theme").attr("href", "css/jquery_ui/datepicker_custom_copilot_" + theme + ".css");
    //location.reload();
}

function setDefaultTheme() {
    $("[name='css_theme']").each(function() {
        $(this).attr("href", "css/themes/default.css");
    });
}