function getCookie(name) {
  var returnValue = null;
  const cookies = document.cookie.split("; ");
  for (let cookie of cookies) {
    const [key, value] = cookie.split("=");
    if (key === name) returnValue = decodeURIComponent(value);
  }
  return returnValue;
}

function setCookie(name, value, days) {
  let expires = "";
  if (days) {
    const date = new Date();
    date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
    expires = "; expires=" + date.toUTCString();
  }
  document.cookie =
    name + "=" + encodeURIComponent(value) + expires + "; path=/";
}

function getUserAgent() {
  var userAgent = navigator.userAgent;
  if (userAgent.includes("Chrome") && userAgent.indexOf("Edg") == -1) {
    userAgent = "Web browsera Google Chrome";
  }
  if (userAgent.includes("Firefox")) {
    userAgent = "Web browsera Mozilla Firefox";
  }
  if (userAgent.includes("Edg")) {
    userAgent = "Web browsera Microsoft Edge";
  }
  if (userAgent.includes("OPR")) {
    userAgent = "Web browsera Opera";
  }
  if (userAgent.includes("MSIE")) {
    userAgent = "Web browsera Trident";
  }
  return userAgent;
}

function userAgentInfo() {
  var userAgent = "nepoznatog browsera";
  if (getCookie("pristup") !== null) {
    userAgent = getCookie("pristup");
  } else {
    userAgent = getUserAgent();
    setCookie("pristup", userAgent, 30);
  }
  writeUserAgentInfo(getCookie("pristup"));
}

function writeUserAgentInfo(info) {
  $("#test").html("Pristupate preko " + info + ".");
}

userAgentInfo();

function setCookiesFirstNameLastNameBasedOnKorisnikID(korisnikid) {
  // alert(
  //   "Setting firstname and lastname cookies based on korisnikid: " + korisnikid
  // );
  $.ajax({
    type: "post",
    url: "/php/get_fullname_from_db_by_korisnikid.php",
    data: "korisnikid=" + korisnikid,
    success: function (response) {
      //alert("success: " + korisnikid);
      $("#fullname").html(response);
      var name = JSON.parse(response);
      setCookie("firstname", name.firstname, 30);
      setCookie("lastname", name.lastname, 30);
      // //alert("firstname and lastname cookies set");
      // //
      //alert(name.firstname + " " + name.lastname);

      $("#fullname").html("Zdravo, " + name.firstname + " " + name.lastname);
    },
  });
}
