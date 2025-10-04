// function saveTokenZaKorisnickiUredjaj(token, korisnikid) {
//   alert(
//     "Setting device token: " +
//       token +
//       " on platform: " +
//       detectPlatform() +
//       " for user: " +
//       korisnikid
//   );
//   $.ajax({
//     type: "POST",
//     url: "/php/notifications/set_device_token.php",
//     data:
//       "token=" +
//       token +
//       "&platforma=" +
//       detectPlatform() +
//       "&korisnikid=" +
//       korisnikid,
//     success: function (response) {
//       alert("Device token set successfully:", response);
//     },
//   });
// }

// function detectPlatform() {
//   const ua = navigator.userAgent;
//   if (/Android/i.test(ua)) return "web_android";
//   if (/iPhone|iPad|iPod/i.test(ua)) return "web_ios";
//   if (/Win/i.test(ua)) return "web_win";
//   if (/Mac/i.test(ua)) return "web_mac";
//   return "web";
// }

//alert(detectPlatform());


function logout() {
  setCookie("username", "", time() - 3600);
  setCookie("firstname", "", time() - 3600);
  setCookie("lastname", "", time() - 3600);
  setCookie("korisnikid", "", time() - 3600);
}

// function removeTokenForThisDeviceAndThisUserFromDB(token, korisnikid) {
//   var formData = new FormData();
//   formData.append("token", token);
//   formData.append("korisnikid", korisnikid);

//   alert("Removing device token: " + token + " for korisnikid: " + korisnikid);

//   $.ajax({
//     type: "POST",
//     url: "/php/notifications/unregister_device_token.php",
//     data: formData,
//     processData: false,
//     contentType: false,
//     success: function (response) {
//       var json = JSON.parse(response);
//       if (json.success) {
//         alert(json.success);
//       }
//     },
//   });
// }

function setCookiesFirstNameLastNameBasedOnKorisnikID(korisnikid) {}
