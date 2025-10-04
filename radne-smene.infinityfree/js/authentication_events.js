$("body").on("click", "#log_in_form", function () {
  $("#authentication_content").load("html/authentication/log_in_form.php");
});

$("body").on("click", "#sign_up_form", function () {
  $("#authentication_content").load("html/authentication/sign_up_form.php");
});

$("body").on("click", "#close_signup", function () {
  $("#info_signup").fadeOut();
});

// var index = 0;

// $("body").off("click", "#napravi_nalog");
$("body").on("click", "#napravi_nalog", function () {
  // alert("signing up");

  //alert(++index);

  var formdata = new FormData();

  formdata.append("firstname", $("#sign_up_ime").val().trim());
  formdata.append("lastname", $("#sign_up_prezime").val().trim());
  formdata.append("username", $("#sign_up_username").val().trim());
  formdata.append("password", $("#sign_up_lozinka").val().trim());
  formdata.append("usertype", $("input[name='tip_naloga']:checked").val());
  formdata.append("polid", $("input[name='pol']:checked").val());

  if (daLiSuSviPodaciUneti()) {
    var xmlHttpRequest = new XMLHttpRequest();

    xmlHttpRequest.onreadystatechange = function () {
      //alert("status=" + xmlHttpRequest.status + " , readystate =" + xmlHttpRequest.readyState);

      if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {
        var parsed = JSON.parse(xmlHttpRequest.responseText);
        if (parsed) {
          if (parsed.debug) alert(parsed.debug);
          if (parsed.error) alert(parsed.error);
          if (parsed.redirect) {
            console.log("Nalog napravljen, redirect to: " + parsed.redirect);

            $("#sign_up_ime").val("");
            $("#sign_up_prezime").val("");
            $("#sign_up_username").val("");
            $("#sign_up_lozinka").val("");
            $("input[name='tip_naloga']:checked").prop("checked", false);
            $("input[name='pol']:checked").prop("checked", false);
            notifyAndroidAppAboutLogin();
            $("#everything").load(parsed.redirect);
          }
        } else {
          alert("Json nije ispravno formiran.");
        }
      }
    };
    xmlHttpRequest.open(
      "POST",
      "/php/authentication/sign_up.php",
      true
    );
    xmlHttpRequest.send(formdata);
  } else {
    alert("Unesi sve podatke.");
  }
});

function daLiSuSviPodaciUneti() {
  var returnValue = false;
  if (
    $("#sign_up_ime").val() != "" &&
    $("#sign_up_prezime").val() != "" &&
    $("#sign_up_username").val() &&
    $("#sign_up_lozinka").val() != "" &&
    $('[name="tip_naloga"]:checked').length > 0
  ) {
    returnValue = true;
  }
  //alert("Unesite sve podatke.");
  return returnValue;
}

// $("body").on("", "", function(){

// });

$("body").on("click", "#close_login", function () {
  $("#info_login").fadeOut();
});

$("body").off("click", "#uloguj_se");
$("body").on("click", "#uloguj_se", function () {
  var username = $("#log_in_username").val();
  var password = $("#log_in_lozinka").val();

  var formdata = new FormData();
  formdata.append("username", username);
  formdata.append("password", password);

  var xmlHttpRequest = new XMLHttpRequest();
  xmlHttpRequest.onreadystatechange = function () {
    // showToast_1("status: " + xmlHttpRequest.status + ", readystate: " + xmlHttpRequest.readyState);
    if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {
      //showToast_1(xmlHttpRequest.responseText);
      var jsonResponse = JSON.parse(xmlHttpRequest.responseText);
      //alert(jsonResponse.redirect);
      if (jsonResponse.error) alert(jsonResponse.error);
      if (jsonResponse.debug) alert(jsonResponse.debug);
      if (jsonResponse.redirect) {
        //alert(jsonResponse.redirect);
        notifyAndroidAppAboutLogin();
        console.log("Android notified");
        window.location.href = jsonResponse.redirect;
        
        if (getCookie("theme") != "") {
             $("[name='css_theme']").each(function() {
                  $(this).attr("href", "css/themes/" + getCookie("theme") + ".css");
              });
        } else {
          setCookie("theme", "purple_vibrant", 30);
           $("[name='css_theme']").each(function() {
              $(this).attr("href", "css/themes/purple_vibrant.css");
          });
        }
        
      }
      // if (jsonResponse.error) showToast_1(jsonResponse.error);
      // if (jsonResponse.response) showToast_1(jsonResponse.response);
    }
  };
  xmlHttpRequest.open(
    "POST",
    "php/authentication/log_in.php",
    true
  );
  xmlHttpRequest.send(formdata);
});

$("body").on("click", "#log_out", function () {
  $.ajax({
    type: "post",
    url: "php/authentication/log_out.php",
    success: function (response) {
      notifyAndroidAppAboutLogout();
      console.log("Android notified about logout");
      window.location.href = "/index.php";
    },
  });
});

//  $("body").on("click", "#uloguj_se_test", function () {
//     //showToast_1("ajax");

//     var username = $("#log_in_username");

//     var formdata = new FormData();
//     formdata.append("username", username);

//     var xmlHttpRequest = new XMLHttpRequest();
//     xmlHttpRequest.onreadystatechange = function () {
//        // showToast_1("status: " + xmlHttpRequest.status + ", readystate: " + xmlHttpRequest.readyState);
//         if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {
//             $("#test").html(xmlHttpRequest.responseText);
//         }
//     };
//     xmlHttpRequest.open("POST", "/test.php", true);
//     xmlHttpRequest.send(formdata);
// });

// $("body").on("click", "#", function(){
//     var xmlHttpRequest = new XMLHttpRequest();
//     xmlHttpRequest.onreadystatechange = function () {
//         if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {

//         }
//     };
//     xmlHttpRequest.open("POST", "/....php", true);
//     xmlHttpRequest.send(formdata);
// });

// function checkPassphraseJS() {
//     //showToast("?");
//     var cookiePassphraseValue = getCookie("passphrase");
//     showToast_1(cookiePassphraseValue);

//     //$("#toast").html(cookiePassphraseValue);
//     // if (!cookiePassphraseValue) {
//     //     window.location.href = "auth_error.html";
//     // }
// }

// function setCookie(name, value, days) {
//   let expires = "";
//   if (days) {
//     const date = new Date();
//     date.setTime(date.getTime() + (days*24*60*60*1000));
//     expires = "; expires=" + date.toUTCString();
//   }
//   document.cookie = name + "=" + encodeURIComponent(value) + expires + "; path=/";
// }

// function getCookie(name) {
//   const cookies = document.cookie.split('; ');
//   for (let cookie of cookies) {
//     const [key, value] = cookie.split('=');
//     if (key === name) return decodeURIComponent(value);
//   }
//   return null;
// }
