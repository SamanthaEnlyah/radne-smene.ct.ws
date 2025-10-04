$("body").on("click", "#close_rotiranje", function () {
     $("#info_rotiranje").fadeOut();
});


$("body").on("click", "#close_info_izvestaji", function () {
     $("#info_izvestaji").fadeOut();
});

$("body").on("click", "#close_instructions", function () {
     $("#info_instructions").fadeOut();
});

$("body").on("click", "#close_notifikacije_odabrani", function () {
     $("#info_notifikacije_odabrani").fadeOut();
});

$("body").on("click", "#close_ikonice", function () {
     $("#info_ikonice").fadeOut();
});

$("body").on("click", "#close_ikonice_2", function () {
     $("#info_ikonice_2").fadeOut();
});


$("body").on("click", "#close_zainteresovani_baza", function () {
     $("#info_zainteresovani_baza").fadeOut();
});

$("body").on("click", "#close_oznake", function () {
     $("#info_oznake").fadeOut();
});

$("body").on("click", "#close_welcome", function () {
     $("#info_welcome").fadeOut();
});

$("body").on("click", "#close_pin", function () {
     $("#info_pin").fadeOut();
});

$("body").on("click", "#close_zaokruzeni_dan", function () {
     $("#info_zaokruzeni_dan").fadeOut();
});

$("body").on("click", "#close_info_screenshot", function () {
     $("#info_screenshot").fadeOut();
});


$("body").on("click", "#info", function () {

     const src = $(this).attr("src");
     if (src.endsWith("icons/yes_info_purple.png")) {
          hide_all_info_balloons();
          $(this).attr("src", "icons/no_info_purple.png");
          setCookie("show_info", "false", 100);
          return;
     }
     if (src.endsWith("no_info_purple.png")) {
          show_all_info_balloons();
          $(this).attr("src", "icons/yes_info_purple.png");
          setCookie("show_info", "true", 100);
          return;
     }


     
});

//EVERY PAGE HAS IT'S OWN INFO BALLOONS. Pass id of balloon in this function.
function show_info_balloon(id) {
     $("#" + id).fadeIn();
}

function show_info_balloon_callback(id, callback) {
     $("#" + id).fadeIn();
     if (callback) callback();
}

function hide_info_balloon(id) {
     $("#" + id).fadeOut();
}

function hide_info_balloon_callback(id, callback) {
  $("#" + id).fadeOut("fast", function() {
    if (callback) callback();
  });
}

function hide_all_info_balloons() {
     $('[name="info"]').fadeOut();
}

function show_all_info_balloons() {
     $('[name="info"]').fadeIn();
}

function hide_all_info_balloons_callback(callback) {
     $('[name="info"]').fadeOut(function () {
          if (callback) callback();
     });
     
}