$("body").on("click", ".link", function () {
  removeActiveFromAll();
  $(this).addClass("active");
  showHTML($(this));
});

function removeActiveFromAll() {
  $(".link").removeClass("active");
}

function showHTML(clickedElement) {
  switch (clickedElement.attr("id")) {
    case "unos": {
      var htmlName = "php/get_disabled_datumi.php";
      var ajaxData = "";
      ajaxShowPageUnos(htmlName, ajaxData);

      break;
    }
    case "prikaz": {
      //alert("prikaz");
      var htmlName = "php/prikaz_smena_nedelje.php";
      const todayRawDate = new Date();

      const formattedDate = todayRawDate.toISOString().slice(0, 10);

      var ajaxData = "danasnji_datum=" + JSON.stringify(formattedDate);
      alert(formattedDate);
      ajaxShowPage(htmlName, ajaxData);
      break;
    }
    case "arhiva": {
      const todayRawDate = new Date();
      const formattedDate = todayRawDate.toISOString().slice(0, 10);
      var ajaxData = "danasnji_datum=" + JSON.stringify(formattedDate);

      ajaxShowPage("php/arhiva.php", ajaxData);

      break;
    }
    case "izvestaji": {
      ajaxShowPage("php/izvestaj_dan_u_nedelji.php", "");

      break;
    }
    case "deljenje_korisnicima": {
      ajaxShowPage("html/zaposleni_deljenje_smena.html", "");
      break;
    }
    case "zaposleni_upucuje_zahtev_za_deljenje_smena": {
      ajaxShowPage("html/zaposleni_upucuje_zahtev_za_deljenje_smena.html", "");
      break;
    }
  }
}

function ajaxShowPage(htmlName, ajaxData) {
    $.ajax({
        type: "Post",
        url: htmlName,
        data: ajaxData,
        success: function (response) {
          //alert(response);
          $("#content").html(response);
          //window.scrollTo(0, 500);

          //  $("#content")[0].scrollIntoView({
          //     behavior: "smooth", // or "auto"
          //     block: "start"      // aligns the top of the element with the top of the viewport
          // });
        },
    });
}

function formatDateToDDMMYY(dateStr) {
  const [year, month, day] = dateStr.split("-");
  return day + "/" + month + "/" + year;
}

var disabledDates;
function ajaxShowPageUnos(htmlName, ajaxData) {
  $.ajax({
    type: "Post",
    url: htmlName,
    data: ajaxData,
    success: function (response) {
      var json = JSON.parse(response);
      disabledDates = json.map(function (date) {
        return formatDateToDDMMYY(date.Datum);
      });

      console.log("Disabled Dates:", disabledDates);

      ajaxShowPage("html/unos_forma.html", "");

      $("body").on("click", "#calendar_trigger_date", function () {
        $("#real_input_date")
          .datepicker({
            altField: "#real_input_date",
            altFormat: "dd/mm/yy",
            dateFormat: "dd/mm/yy",
            firstDay: 1,
            monthNames: [
              "Januar",
              "Februar",
              "Mart",
              "April",
              "Maj",
              "Jun",
              "Jul",
              "Avgust",
              "Septembar",
              "Oktobar",
              "Novembar",
              "Decembar",
            ],
            dayNamesMin: ["Ned", "Pon", "Uto", "Sre", "Čet", "Pet", "Sub"],
            beforeShowDay: function (date) {
              const formatted = $.datepicker.formatDate("dd/mm/yy", date);
              return [!disabledDates.includes(formatted)];
            },
            onSelect: function (dateText) {
              var dateForDateObject = parseDMY(dateText);
              var date = new Date(dateForDateObject);

              var monday = getPreviousOrTodayMonday(date);
              var sunday = getNextOrTodaySunday(date);

              postaviDatume(monday);

              $("#calendar_trigger_date_from").text(
                monday.getDate() +
                  "/" +
                  (monday.getMonth() + 1) +
                  "/" +
                  monday.getFullYear()
              );
              $("#calendar_trigger_date_to").text(
                sunday.getDate() +
                  "/" +
                  (sunday.getMonth() + 1) +
                  "/" +
                  sunday.getFullYear()
              );
            },
          })
          .datepicker("show");
      });
    },
  });
}

function getPreviousOrTodayMonday(date) {
  const day = date.getDay(); // 0 = Sunday, 1 = Monday, ..., 6 = Saturday
  const offset = day === 0 ? 6 : day - 1; // Sunday → 6, Monday → 0
  const monday = new Date(date);
  monday.setDate(date.getDate() - offset);
  return monday;
}

function getNextOrTodaySunday(date) {
  const day = date.getDay(); // 0 = Sunday, 1 = Monday, ..., 6 = Saturday
  const offset = day === 0 ? 0 : 7 - day;
  const monday = new Date(date);
  monday.setDate(date.getDate() + offset);
  return monday;
}

function parseDMY(dateText) {
  const [day, month, year] = dateText.split("/");
  return new Date(`${year}-${month}-${day}`);
}

function getNextDate(date) {
  const nextDate = new Date(date);
  nextDate.setDate(nextDate.getDate() + 1);
  return nextDate;
}

function postaviDatume(ponedeljak) {
  var datum = ponedeljak;
  $("[name='datum']").each(function () {
    var prikaz = formatirajDatumZaPrikaz(datum);
    $(this).html(prikaz);
    datum = getNextDate(datum);
  });
}

function formatirajDatumZaPrikaz(datum) {
  var prikaz = datum.getDate() + ". " + toMesecNaSrpskom(datum.getMonth() + 1);
  return prikaz;
}

//CUSTOM DATEPICKER ARROWS
setTimeout(() => {
  $(".ui-datepicker-prev span").html("☾"); // Or use "☾"
  $(".ui-datepicker-next span").html("☽"); // Or use "☽"
}, 0);

//START SMENE

//FUNCTION 1
//PRIKAZIVANJE LISTE SMENA

// var containsNumber = false;
// $("body").on("input", "[name='smena']", function (event) {

//     if (focusedElement.val().endsWith("- ")) {
//         getShiftsListingPM($(this).next());
//     }

//     if ($(this).val().toLowerCase().includes("pr")) {
//         getShiftsListingAM($(this).next());
//         containsNumber = false;
//     }
//     if ($(this).val().toLowerCase().includes("po")) {
//         getShiftsListingPM($(this).next());
//         containsNumber = false;
//     }

//     var str = $(this).val();
//     const hasDigit = /\d/.test(str);
//     const hasColon = str.includes(":");
//     const hasDash = str.includes("-");
//     if (hasDigit || (hasDigit && hasColon) || (hasDigit && hasDash) || (hasDigit && hasColon && hasDash)) {
//         containsNumber = true;
//         getShiftsListingThatContainsNumber( $(this).next() );
//     }

//     if ($(this).val() == "") {
//         containsNumber = false;
//         getShiftsListing($(this).next());
//     }
// });

// function getShiftsListingAM(listaElement) {

//     $.ajax({
//         type: "post",
//         url: "php/prepodnevne_smene.php",
//         data: "",
//         success: function (response) {
//             listaElement.html(response);
//             listaElement.css("display", "block");

//         }
//     });
// }

//FUNCTION 2
//FILTRIRANJE LISTE

//this function should filter original list which is larger than filtered
//comments are kept for purpose to see what problems i had because i forgot that i emptied listaElement completely,
//not just ul inside, so adding couldn't take place.
//this function works now.

// function getShiftsListingPM(listaElement) {
//     //alert("pm start");
//      $.ajax({
//         type: "post",
//         url: "php/popodnevne_smene.php",
//         data: "",
//         success: function (response) {
//             listaElement.html(response);
//             var upisani_sat_sve_smene_pocetak = (focusedElement.val().split(" - ")[0]).split(":")[0];
//             var sat_kraj_smene = parseInt(upisani_sat_sve_smene_pocetak) + 6;
//             var sati = [];
//             listaElement.find("li").each(function(){
//                 if ($(this).attr("hours") == "off" || $(this).attr("hours") >= sat_kraj_smene) {
//                     sati.push($(this)); //inserts current obj into sati
//                 }
//             });

//             listaElement.find("ul").empty();

//             sati.forEach(function (sat) {
//                 //alert($(sat).is("li") );  //returns true, it is li obj
//                 //alert("is jquery: " + (sat instanceof jQuery)); //returns true, it is jquery obj
//                 //alert($(sat).attr("hours")); //returns correct hours value, everything is in the sati array which should be
//                 listaElement.find("ul").append(sat) ; //doesn't append a single sat
//             });
//             listaElement.css("display", "block"); //shows empty list
//         }
//     });
// }

//FUNKCIJA 3
// function getShiftsListingThatContainsNumber(listaElement) {
// //    alert("input: " + listaElement.prev().val());
//     $.ajax({
//         type: "post",
//         url: "php/sve_smene.php",
//         data: "", //"number=" + listaElement.prev().val(),
//         success: function (response) {
//             listaElement.html(response);

//             var number;
//             if (!focusedElement.val().includes("-")) {
//                 number = listaElement.prev().val();
//                 //alert("if: " + number);
//             } else {
//                 let value = listaElement.prev().val();

//                 number =  value.replace(/^.*?-\s*/, "");  // removes everything before and including the first dash
//                 //alert("else: number: " + number);
//             }

//             // listaElement.html($("[name='sve_smene'] li:contains('" + number + "')").html());

//             //this returns all li items that satify a condition
//             var matchedItems = $("[name='sve_smene'] li").filter(function () {
//                 return $(this).text().toLowerCase().includes(number);
//             });

//             //finds ul tag that those li items belonged to
//             let targetList = listaElement.find("ul"); // or select your real <ul> container

//             targetList.empty(); // clears previous shifts
//             matchedItems.each(function () {
//                 targetList.append($(this)); // inserts <li> elements properly inside found ul
//             });

//             listaElement.css("display", "block");

//             // window.scroll({
//             //     top: 200,
//             //     left: 0,
//             //     behavior: "smooth" // or "instant"
//             // });
//         }
//     });
// }

//FUNKCIJA 4
// function getShiftsListing(listaElement) {
//         $.ajax({
//         type: "post",
//         url: "php/sve_smene.php",
//         data: "",
//         success: function (response) {
//             listaElement.html(response);
//             listaElement.css("display", "block");

//             // window.scroll({
//             //     top: 200,
//             //     left: 0,
//             //     behavior: "smooth" // or "instant"
//             // });
//         }
//     });
// }

//FUNKCIJA 5
// var focusedElement;
// $("body").on("focus", "[name='smena']", function () {
//     removeAllListaPonudjenihSmena();
//     focusedElement = $(this);
//     if (focusedElement.val() == "") { //!$(this).val().includes("-")
//         getShiftsListing($(this).next());
//     }

//     if (focusedElement.val().endsWith("- ")) {
//         getShiftsListingPM($(this).next());

//     }

// });

//FUNKCIJA 6
//korisnik bira sate
// $("body").on("click", "[name='sati']", function () {

//     //ako sadrzi broj i ne sadrzi crticu
//     if (containsNumber && !focusedElement.val().includes("-")) {
//         $(this).parent().parent().prev().val("");
//     }

// //    ako sadrzi broj i sadrzi crticu
//     if (containsNumber && focusedElement.val().includes("-")) {
//         let value = $(this).parent().parent().prev().val();
//         //alert("value: " + value);
//         let cleaned = value.replace(/-.*/, "- "); // removes dash and everything after
//         focusedElement.val(cleaned);
//        // alert("cleaned: " + cleaned);

//     }

//     unesiSmenuIzListe($(this));

//     if ($(this).parent().parent().prev().val().includes("OFF")) {
//         focusedElement.val("OFF");
//     }

//     if (focusedElement.val().includes("OFF")) {
//         removeAllListaPonudjenihSmena();
//         return;
//     }

//     if (!focusedElement.val().includes("-")) {
//         unesiCrticu();
//         getShiftsListingPM($(this).parent().parent());
//     }

//     if (focusedElement.val().endsWith("- ")) {
//         getShiftsListingPM($(this).parent().parent());
//     }

//     //removeAllListaPonudjenihSmena();

//     if (focusedElement.val().includes("-") && !focusedElement.val().endsWith("- ")) {
//         removeAllListaPonudjenihSmena();
//     }

// });

//FUNKCIJA 7
// function removeAllListaPonudjenihSmena() {
//     $("[name='vremena']").hide();
// }

//FUNKCIJA 8
// function unesiSmenuIzListe(satiElement) {
//     focusedElement.val(focusedElement.val().replace("Pr", ""));
//     focusedElement.val(focusedElement.val().replace("PR", ""));
//     focusedElement.val(focusedElement.val().replace("pr", ""));
//     focusedElement.val(focusedElement.val().replace("Po", ""));
//     focusedElement.val(focusedElement.val().replace("po", ""));
//     focusedElement.val(focusedElement.val().replace("PO", ""));
//     focusedElement.val(focusedElement.val() + satiElement.html());
// }

//FUNKCIJA 9
// function unesiCrticu(){
//      focusedElement.val(focusedElement.val() + " - ");
// }

//FUNKCIJA 10
// $("body").on("click", "[name='close']", function () {
//     removeAllListaPonudjenihSmena();
// });

//FUNKCIJA 11
// function existsOFFinSmene() {
//     var offExists = false;
//     $("[name='smena']").each(function () {
//         if ($(this).val() == "OFF") {
//             offExists = true;
//         }
//     });
//     return offExists;
// }

//FUNKCIJA 12
// function daLiSuDatumiPostavljeni() {
//     if ($("#calendar_trigger_date_from").html() == "") return false;
//     if ($("#calendar_trigger_date_to").html() == "") return false;
//     return true;
// }

//FUNKCIJA 13
// function daLiSuVremenaPostavljena() {
//     var allSet = true;
//     $("[name='smena']").each(function () {
//         if ($(this).val() == "") {
//             allSet = false;
//         }
//     });
//     return allSet;
// }

//FUNKCIJA 14
// $("body").on("click", "#dodaj_smene", function () {

//     if (!daLiSuDatumiPostavljeni()) {
//         alert("Datumi nisu postavljeni. ");
//         return;
//     }

//     if (!daLiSuVremenaPostavljena()) {
//         alert("Nisu sve smene postavljene.");
//         return;
//     }

//     if (!existsOFFinSmene()) {
//         let result = confirm("Nemaš nijedan OFF dan. Da li je to u redu? ");
//         if (!result) {
//             return;
//         }
//     }

//     var formdata = new FormData();

//     formdata.append("datumOd", $("#calendar_trigger_date_from").html());
//     formdata.append("datumDo", $("#calendar_trigger_date_to").html());

//     formdata.append("vremePon", $("#vremePon").val());
//     formdata.append("vremeUto", $("#vremeUto").val());
//     formdata.append("vremeSre", $("#vremeSre").val());
//     formdata.append("vremeCet", $("#vremeCet").val());
//     formdata.append("vremePet", $("#vremePet").val());
//     formdata.append("vremeSub", $("#vremeSub").val());
//     formdata.append("vremeNed", $("#vremeNed").val());

//     // for (let pair of formdata.entries()) {
//     //     console.log(pair[0]+ ': ' + pair[1]);
//     // }

//     var xmlHttpRequest = new XMLHttpRequest();
//     xmlHttpRequest.onreadystatechange = function () {
//         if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {
//             console.log(xmlHttpRequest.responseText);
//         //     if (xmlHttpRequest.responseText !== null) {
//         //         var responseJson = JSON.parse(xmlHttpRequest.responseText);
//         //         if (responseJson.error) alert(responseJson.error);
//         //         if (responseJson.debug) alert(responseJson.debug);
//         //    }
//             alert("Smene su dodate u bazu.");
//             window.location.reload();
//             // $("[name='smena']").val("");
//             // $("[name='smena']").val("");
//             // $("#real_input_date_from").val("");
//             // $("#real_input_date_to").val("");
//             // $("#calendar_trigger_date_from").html("");
//             // $("#calendar_trigger_date_to").html("");
//         } else {
//             //alert("readystate = " + xmlHttpRequest.readyState);
//         }
//     };
//     xmlHttpRequest.open("POST", "php/dodaj_smene_za_nedelju.php", true  );
//     xmlHttpRequest.send(formdata);

// });

//END SMENE BACKUP

//START SMENE CURRENT

// function getShiftsListing(listaElement) {
//         $.ajax({
//         type: "post",
//         url: "php/sve_smene.php",
//         data: "",
//         success: function (response) {
//             listaElement.html(response);
//             listaElement.css("display", "block");
//         }
//     });
// }

function getShiftsListing(listaElement) {
  $.ajax({
    type: "post",
    url: "php/smene/get_smene_vreme_od.php",
    data: "",
    success: function (response) {
      console.log(response);
      listaElement.html(response);

      var tipovidana;
      $.ajax({
        type: "post",
        url: "php/smene/get_tipovi_dana.php",
        success: function (response) {
          tipovidana = response;
          $("#tip_dana").html(tipovidana);
        },
      });
    },
  });
}

function getShiftsListingDo(listaElement) {
  $.ajax({
    type: "post",
    url: "php/smene/get_smene_vreme_do.php",
    data: "",
    success: function (response) {
      console.log(response);
      listaElement.html(response);
    },
  });
}

//var calledIndex = 0;
$("body").on("click", "[name='smena_od']", function (event) {
  removeAllListaPonudjenihOdSmena();
  removeAllListaPonudjenihDoSmena();
  // calledIndex++;

  var id = $(this).attr("id");

  var dan = id.replaceAll("vreme", "");
  dan = dan.replaceAll("Od", "").toLowerCase();
  var ponudjene_smene = "smene_" + dan + "_od";
  var div = $("#" + ponudjene_smene);
  //alert(p.attr("id"));
  div.css("display", "block");
  //p.css("position", "fixed");
  getShiftsListing(div);
});

function removeAllListaPonudjenihOdSmena() {
  $("[name='vremena_od']").hide();
  $("#tip_dana").remove();
}

function removeAllListaPonudjenihDoSmena() {
  $("[name='vremena_do']").hide();
}

$("body").on("click", "[name='smena_do']", function (event) {
  removeAllListaPonudjenihOdSmena();
  removeAllListaPonudjenihDoSmena();
  // calledIndex++;

  var id = $(this).attr("id");

  var dan = id.replaceAll("vreme", "");
  dan = dan.replaceAll("Do", "").toLowerCase();
  var ponudjene_smene = "smene_" + dan + "_do";
  var div = $("#" + ponudjene_smene);
  div.css("display", "block");
  getShiftsListingDo(div);
});

//removeAllListaPonudjenihOdSmena();

// FUNKCIJA 11
function existsOFFinSmene() {
  var offExists = false;
  $("[name='smena_od']").each(function () {
    if ($(this).val() == "OFF") {
      offExists = true;
    }
  });
  return offExists;
}

// FUNKCIJA 12
function daLiSuDatumiPostavljeni() {
  if ($("#calendar_trigger_date_from").html() == "") return false;
  if ($("#calendar_trigger_date_to").html() == "") return false;
  return true;
}

function isRadniDan(inputElement) {
  alert("oznaka id: " + inputElement.attr("oznaka_id"));
  alert("input je radni dan: " + (inputElement.attr("oznaka_id") == 1));
  return inputElement.attr("oznaka_id") == 1;
}

// FUNKCIJA 13
function daLiSuVremenaPostavljena() {
  var allSet = true;
  $("[name='smena_od']").each(function () {
    if ($(this).val() == "") {
      allSet = false;
    }
  });
  $("[name='smena_do']").each(function () {
    if (
      $(this).val() == "" &&
      isRadniDan($(this).parent().prev().children().first())
    ) {
      allSet = false;
    }
  });
  return allSet;
}

$("body").on("click", "#dodaj_smene", function () {
  if (!daLiSuDatumiPostavljeni()) {
    alert("Datumi nisu postavljeni. ");
    return;
  }

  if (!daLiSuVremenaPostavljena()) {
    alert("Nisu sve smene postavljene.");
    return;
  }

  if (!existsOFFinSmene()) {
    let result = confirm("Nemaš nijedan OFF dan. Da li je to u redu? ");
    if (!result) {
      return;
    }
  }

  var formdata = new FormData();

  formdata.append("datumOd", $("#calendar_trigger_date_from").html());
  formdata.append("datumDo", $("#calendar_trigger_date_to").html());

  $("[name='smena_od']").each(function () {
    const hasDigit = /\d/.test($(this).val());
    if (hasDigit) {
      formdata.append($(this).attr("id"), $(this).val());
    }
    formdata.append(
      $(this).attr("id") + "_oznakaid",
      $(this).attr("oznaka_id")
    );
  });

  $("[name='smena_do']").each(function () {
    const hasDigit = /\d/.test($(this).val());
    if (hasDigit) {
      formdata.append($(this).attr("id"), $(this).val());
    }
  });

  $.ajax({
    type: "post",
    url: "php/dodaj_smene_za_nedelju.php",
    data: formdata,
    processData: false,
    contentType: false,
    success: function (response) {
      ajaxShowPageUnos("php/get_disabled_datumi.php", "");
      var data = 0;
      var responseJson = JSON.parse(response);
      if (responseJson.error) alert(responseJson.error);
      if (responseJson.debug) alert(responseJson.debug);
      if (responseJson.nedeljaid) {
        //alert(responseJson.nedeljaid);
        data = responseJson.nedeljaid;
        insertDeljeneNedeljeZaZainteresovaneKorisnike(data);

        alert("Smene su dodate u bazu.");
        obavestiZainteresovaneKorisnike();
      }
    },
  });
});

function insertDeljeneNedeljeZaZainteresovaneKorisnike(data) {
  alert("data: " + data);

  $.ajax({
    type: "post",
    url: "php/notifications/insert_deljene_nedelje_za_zainteresovane_korisnike.php",
    data: "nedeljaid=" + data,
    success: function (response) {
      // var json = JSON.parse(response);
      // if (json.values) {
      //     alert(json.values);
      //     //return json.values;
      // }
      // if (json.error) {
      //     alert(json.error);
      //    // return null;
      // }
      // if (json.debug) {
      //     alert(json.debug);
      //    // return null;
      // }
    },
  });
}

async function obavestiZainteresovaneKorisnike() {
  const korisnici = await getZainteresovaniKorisnici();

  alert("korisnici: " + korisnici);

  if (korisnici.length == 0) {
    alert("Nema zainteresovanih korisnika.");
    return;
  }
  var hours = new Date().getHours();
  var push_now = hours <= 23 && hours > 6;
  alert(push_now);
  korisnici.forEach((korisnikid, index) => {
    fetch(
      "http://192.168.10.66/php/notifications/send_push_notif_nove_smene.php",
      {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          targetUserId: korisnikid,
          title: "Nove smene su dodate",
          message: "Korisnik je dodao nove smene. Pogledaj ih u aplikaciji.",
          action: "dodateSmene",
          pushNow: push_now,
        }),
      }
    );
  });
}

function getZainteresovaniKorisnici() {
  return new Promise((resolve, reject) => {
    $.ajax({
      type: "post",
      url: "php/notifications/get_zainteresovani_korisnici.php",
      success: function (response) {
        var json = JSON.parse(response);
        korisnici = json.korisnici;
        resolve(); // notify that it's done
      },
      error: function (xhr, status, error) {
        reject(error); // handle failure
      },
    });
  });
}
//     var formdata = new FormData();

//     formdata.append("datumOd", $("#calendar_trigger_date_from").html());
//     formdata.append("datumDo", $("#calendar_trigger_date_to").html());

//     formdata.append("vremePon", $("#vremePon").val());
//     formdata.append("vremeUto", $("#vremeUto").val());
//     formdata.append("vremeSre", $("#vremeSre").val());
//     formdata.append("vremeCet", $("#vremeCet").val());
//     formdata.append("vremePet", $("#vremePet").val());
//     formdata.append("vremeSub", $("#vremeSub").val());
//     formdata.append("vremeNed", $("#vremeNed").val());

//     // for (let pair of formdata.entries()) {
//     //     console.log(pair[0]+ ': ' + pair[1]);
//     // }

//     var xmlHttpRequest = new XMLHttpRequest();
//     xmlHttpRequest.onreadystatechange = function () {
//         if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {
//             console.log(xmlHttpRequest.responseText);
//         //     if (xmlHttpRequest.responseText !== null) {
//         //         var responseJson = JSON.parse(xmlHttpRequest.responseText);
//         //         if (responseJson.error) alert(responseJson.error);
//         //         if (responseJson.debug) alert(responseJson.debug);
//         //    }
//             alert("Smene su dodate u bazu.");
//             window.location.reload();
//             // $("[name='smena']").val("");
//             // $("[name='smena']").val("");
//             // $("#real_input_date_from").val("");
//             // $("#real_input_date_to").val("");
//             // $("#calendar_trigger_date_from").html("");
//             // $("#calendar_trigger_date_to").html("");
//         } else {
//             //alert("readystate = " + xmlHttpRequest.readyState);
//         }
//     };
//     xmlHttpRequest.open("POST", "php/dodaj_smene_za_nedelju.php", true  );
//     xmlHttpRequest.send(formdata);

// });

//END SMENE CURRENT

function toBlackAndWhite(element) {
  var className = "black-white";
  element.addClass(className);
  element.find("*").addClass(className);
}

function backToColors(element) {
  var className = "black-white";
  element.removeClass(className);
  element.find("*").removeClass(className);
}

//TODO REMOVE BORDER FOR PRINTING
function removeTodayBorder() {
  console.log($("[name='prikaz-smena-lista-li']"));
  $("[name='prikaz-smena-lista-li']").removeClass("danas");

  $("[name='prikaz-smena-lista-arhiva-li']").removeClass("danas");

  $(".date-tabela").each(function () {
    var className = "danas-datum-tabela";
    $(this).removeClass(className);
  });

  $("[name='short-date']").each(function () {
    var className = "danas-datum-tabela";
    $(this).removeClass(className);
  });

  $("[name='date-short-tabela-arhiva']").each(function () {
    var className = "danas-datum-tabela";
    $(this).removeClass(className);
  });

  $("[name='vremena_tabela']").each(function () {
    var classNameVreme = "danas-vreme-tabela";
    $(this).removeClass(classNameVreme);
  });
}

function returnBackTodayBorder() {
  zaokruziDanas();
  zaokruziDanasTabela();
  zaokruziDanasArhivaLista();
  zaokruziDanasArhivaTabela();
}

function removeArrows() {
  var left_arrow = $("#prethodna_nedelja");
  var right_arrow = $("#sledeca_nedelja");

  //hide arrows
  if (left_arrow.length > 0 && right_arrow.length > 0) {
    left_arrow.css("display", "none");
    right_arrow.css("display", "none");
  }
}

function returnArrows() {
  var left_arrow = $("#prethodna_nedelja");
  var right_arrow = $("#sledeca_nedelja");

  //bring back arrows
  if (left_arrow.length > 0 && right_arrow.length > 0) {
    left_arrow.css("display", "inline");
    right_arrow.css("display", "inline");
  }
}

$(document).ready(function () {
  $("body").off("click", "#screenshot_list");
  $("body").on("click", "#screenshot_list", function () {
    removeTodayBorder();
    removeArrows();
    var element = document.getElementById("stampanje_lista");

    saveScreenshot(element, false, "lista");

    var smene = $("#stampanje_lista");
    toBlackAndWhite(smene);

    saveScreenshot(element, true, "lista");

    backToColors(smene);
    returnBackTodayBorder();
    returnArrows();
  });
});

$(document).ready(function () {
  $("body").off("click", "#screenshot_tabela");
  $("body").on("click", "#screenshot_tabela", function () {
    removeTodayBorder();
    var left_arrow = $("#prethodna_nedelja_tabela");
    var right_arrow = $("#sledeca_nedelja_tabela");

    //hide arrows
    if (left_arrow.length > 0 && right_arrow.length > 0) {
      left_arrow.css("display", "none");
      right_arrow.css("display", "none");
    }

    var element = document.getElementById("stampanje_tabela");

    saveScreenshot(element, false, "tabela");

    var smene = $("#stampanje_tabela");
    toBlackAndWhite(smene);

    saveScreenshot(element, true, "tabela");

    backToColors(smene);

    //bring back arrows
    if (left_arrow.length > 0 && right_arrow.length > 0) {
      left_arrow.css("display", "inline");
      right_arrow.css("display", "inline");
    }

    returnBackTodayBorder();
  });
});

function saveScreenshot(element, isBlackAndWhite, listaIliTabela) {
  console.log("saveScreenshot called", new Date().toISOString());
  // alert("saveScreenshot start");
  // alert(getCookie('pristup'));
  if (getCookie("pristup").includes("Android")) {
    html2canvas(element).then((canvas) => {
      //alert("saving screenshot from android ");

      var datum = $("#datum_od_" + listaIliTabela)
        .html()
        .replaceAll("/", "_");

      var screenshot_name =
        (isBlackAndWhite ? "bw" : "color") +
        " radne smene " +
        datum +
        " " +
        listaIliTabela +
        ".png";

      var screenshot = canvas.toDataURL("image/png");

      // alert("screenshot name: " + screenshot_name);
      // alert("starting send");

      // $("#test_image").attr("src", screenshot);

      sendScreenshotToAndroid(screenshot, screenshot_name);

      // alert("end send");
    });
  } else {
    if (getCookie("pristup").toLowerCase().includes("web browser")) {
      console.log("saving screenshot from web browser ");
      saveScreenshotWithWebBrowser(element, isBlackAndWhite, listaIliTabela);
    }
  }
}

function saveScreenshotWithWebBrowser(
  element,
  isBlackAndWhite,
  listaIliTabela
) {
  html2canvas(element).then((canvas) => {
    const link = document.createElement("a");
    var screenshot_name = $("#datum_od_" + listaIliTabela).html();
    link.download =
      (isBlackAndWhite ? "bw" : "color") +
      " radne smene " +
      screenshot_name +
      " " +
      listaIliTabela +
      ".png";
    link.href = canvas.toDataURL();
    link.click();
  });
}

// $("body").on("click", "#info", function () {
//     // $("[name='info']").children().each(function () {
//     //     // $(this).fadeIn();
//     //     if ($(this).is(":visible")) anyVisible = true;
//     // });

//     // var anyVisible = false;
//     // $("[name='info']").children().each(function () {
//     //     if ($(this).is(":visible")) anyVisible = true;
//     // });

//     // if (anyVisible) {
//     //     $("[name='info']").children().each(function () {
//     //         $(this).fadeOut();
//     //     });
//     // }
//     // else {
//     //     $("[name='info']").children().each(function () {
//     //         $(this).fadeIn();
//     //     });
//     // }
// });

function toMesecNaSrpskom(mesecBroj) {
  switch (mesecBroj) {
    case 1: {
      return "Jan";
    }
    case 2: {
      return "Feb";
    }
    case 3: {
      return "Mar";
    }
    case 4: {
      return "Apr";
    }
    case 5: {
      return "Maj";
    }
    case 6: {
      return "Jun";
    }
    case 7: {
      return "Jul";
    }
    case 8: {
      return "Avg";
    }
    case 9: {
      return "Sep";
    }
    case 10: {
      return "Okt";
    }
    case 11: {
      return "Nov";
    }
    case 12: {
      return "Dec";
    }
  }
}

function toMesecNaSrpskomText(mesecText) {
  switch (mesecText) {
    case "Jan": {
      return "Jan";
    }
    case "Feb": {
      return "Feb";
    }
    case "Mar": {
      return "Mar";
    }
    case "Apr": {
      return "Apr";
    }
    case "May": {
      return "Maj";
    }
    case "Jun": {
      return "Jun";
    }
    case "Jul": {
      return "Jul";
    }
    case "Aug": {
      return "Avg";
    }
    case "Sep": {
      return "Sep";
    }
    case "Oct": {
      return "Okt";
    }
    case "Nov": {
      return "Nov";
    }
    case "Dec": {
      return "Dec";
    }
  }
}

function getNedeljaIDByDatumOd(datumod, direction) {
  return new Promise((resolve, reject) => {
    var formData = new FormData();
    formData.append("trenutna_nedelja_datum_od", datumod);
    formData.append("direction", direction);
    $.ajax({
      type: "post",
      url: "php/get_nedelja_id_by_datum_od.php",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        console.log(response);
        var json = JSON.parse(response);

        if (json.nedeljaData) {
          resolve(json.nedeljaData);
        } else {
          reject("ID not found by datum_od: " + json.error);
        }
      },
    });
  });
}

$("body").on("click", "#prethodna_nedelja", async function () {


  console.log("Prethodna nedelja clicked");
  var prethodnaNedeljaData;
  var prethodnaNedeljaID;
  var prethodnaNedeljaDatumOd;
  var prethodnaNedeljaDatumDo;

  var datumOd = $("#datum_od_lista").text();

  if ($("#datum_od_lista").text().includes("/")) {
    selektovanaNedeljaDatumOd = $("#datum_od_lista").text();
    let [day, month, year] = datumOd.split("/").map(Number);

    try {
      var datumOdForPHP =
        year +
        "-" +
        (month.toString().length ? "0" + month : month) +
        "-" +
        (day.toString().length === 1 ? "0" + day : day);
      // alert(datumOdForPHP);
      prethodnaNedeljaData = await getNedeljaIDByDatumOd(
        datumOdForPHP,
        "previous"
      );
      prethodnaNedeljaID = prethodnaNedeljaData[0];
      prethodnaNedeljaDatumOd = prethodnaNedeljaData[1];
      prethodnaNedeljaDatumDo = prethodnaNedeljaData[2];

      let [yearOd, monthOd, dayOd] = prethodnaNedeljaDatumOd
        .split("-")
        .map(Number);
      prethodnaNedeljaDatumOd =
        (dayOd.toString().length === 1 ? "0" + dayOd : dayOd) +
        "/" +
        (monthOd.toString().length ? "0" + monthOd : monthOd) +
        "/" +
        yearOd;

      let [yearDo, monthDo, dayDo] = prethodnaNedeljaDatumDo
        .split("-")
        .map(Number);
      prethodnaNedeljaDatumDo =
        (dayDo.toString().length === 1 ? "0" + dayDo : dayDo) +
        "/" +
        (monthDo.toString().length ? "0" + monthDo : monthDo) +
        "/" +
        yearDo;

      //alert("date for js: " + prethodnaNedeljaDatumOd);

      $("#datum_od_lista").html(prethodnaNedeljaDatumOd);
      $("#datum_do_lista").html(prethodnaNedeljaDatumDo);
    } catch (error) {
      //alert(error);
      return;
    }
  }

  $("#nedeljaid").attr("nedelja_id", prethodnaNedeljaID);
  console.log("prethodnaNedeljaID: " + prethodnaNedeljaID);
  //$("#nedeljaid").html(prethodnaNedeljaID);

  var ajaxData = new FormData();
  ajaxData.append("ponedeljak_datum", $("#datum_od_lista").html());
  ajaxData.append("nedelja_datum", $("#datum_do_lista").html());
  ajaxData.append("prethodnaNedeljaID", prethodnaNedeljaID);

  $.ajax({
    type: "post",
    url: "php/prethodna_nedelja.php",
    data: ajaxData,
    processData: false,
    contentType: false,
    success: function (response) {
      var json = response;
      var arrayVremenaDatumi = JSON.parse(json);

      var vremenaIOznake = arrayVremenaDatumi[0];
      var datumOd = arrayVremenaDatumi[1];
      var datumDo = arrayVremenaDatumi[2];
      var datumi = arrayVremenaDatumi[3];
     

      console.log("vremena size: ");
      console.log(vremenaIOznake.length); 

      console.log("vreme ponedeljak: ");
      console.log(vremenaIOznake[0]); 

      $("#vremePon").html(vremenaIOznake[0]);
      $("#vremeUto").html(vremenaIOznake[1]);
      $("#vremeSre").html(vremenaIOznake[2]);
      $("#vremeCet").html(vremenaIOznake[3]);
      $("#vremePet").html(vremenaIOznake[4]);
      $("#vremeSub").html(vremenaIOznake[5]);
      $("#vremeNed").html(vremenaIOznake[6]);

      if (datumi.length > 0) {
        for (let i = 0; i < datumi.length; i++) {
          var datum = new Date(datumi[i]);
          if (isNaN(datum)) {
            for (let i = 0; i < 7; i++) {
              datumi[i] = "";
            }
          } else {
            var dan = datum.getDate();
            var mesec = datum.getMonth() + 1;
            mesec = toMesecNaSrpskom(mesec);

            datumi[i] = dan + ". " + mesec;
          }
        }
      }

      $("#datumPon").html(datumi[0]);
      $("#datumUto").html(datumi[1]);
      $("#datumSre").html(datumi[2]);
      $("#datumCet").html(datumi[3]);
      $("#datumPet").html(datumi[4]);
      $("#datumSub").html(datumi[5]);
      $("#datumNed").html(datumi[6]);

      //
      //DATUM OD
      // var datumOdObj = new Date(datumOd);

      // var danOd = datumOdObj.getDate();
      // var mesecOd = datumOdObj.getMonth() + 1;
      // var godinaOd = datumOdObj.getFullYear();

      // //DATUM DO
      // var datumDoObj = new Date(datumDo);

      // var danDo = datumDoObj.getDate();        // Day of the month (1–31)
      // var mesecDo = datumDoObj.getMonth() + 1; // Month (0–11, so add 1)
      // var godinaDo = datumDoObj.getFullYear();   // Full year (e.g., 2025)

      // $("#datum_od_lista").html(danOd + '/' + mesecOd + '/' + godinaOd);
      // $("#datum_do_lista").html(danDo + '/' + mesecDo + '/' + godinaDo);

      refreshArhivaToday();
    },
  });

  //
  // var xmlHttpRequest = new XMLHttpRequest();
  // xmlHttpRequest.open("POST", "php/prethodna_nedelja.php", true);
  // xmlHttpRequest.onreadystatechange = function (event) {
  //     if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {

  //         var json = xmlHttpRequest.responseText;
  //         var arrayVremenaDatumi = JSON.parse(json);
  //         var vremenaIOznake = arrayVremenaDatumi[0];
  //         var datumOd = arrayVremenaDatumi[1];
  //         var datumDo = arrayVremenaDatumi[2];
  //         var datumi = arrayVremenaDatumi[3];

  //         $("#vremePon").html(vremenaIOznake[0]);
  //         $("#vremeUto").html(vremenaIOznake[1]);
  //         $("#vremeSre").html(vremenaIOznake[2]);
  //         $("#vremeCet").html(vremenaIOznake[3]);
  //         $("#vremePet").html(vremenaIOznake[4]);
  //         $("#vremeSub").html(vremenaIOznake[5]);
  //         $("#vremeNed").html(vremenaIOznake[6]);

  //         if (datumi.length > 0) {
  //             for (let i = 0; i < datumi.length; i++) {

  //                 var datum = new Date(datumi[i]);
  //                 if (isNaN(datum)) {
  //                     for (let i = 0; i < 7; i++) {
  //                         datumi[i] = "";
  //                     }

  //                 } else {
  //                     var dan = datum.getDate();
  //                     var mesec = datum.getMonth() + 1;
  //                     mesec = toMesecNaSrpskom(mesec);

  //                     datumi[i] = dan + '. ' + mesec;
  //                 }
  //             }
  //         }

  //         $("#datumPon").html(datumi[0]);
  //         $("#datumUto").html(datumi[1]);
  //         $("#datumSre").html(datumi[2]);
  //         $("#datumCet").html(datumi[3]);
  //         $("#datumPet").html(datumi[4]);
  //         $("#datumSub").html(datumi[5]);
  //         $("#datumNed").html(datumi[6]);

  //         //DATUM OD
  //         var datumOdObj = new Date(datumOd);

  //         var danOd = datumOdObj.getDate();
  //         var mesecOd = datumOdObj.getMonth() + 1;
  //         var godinaOd = datumOdObj.getFullYear();

  //         //DATUM DO
  //         var datumDoObj = new Date(datumDo);

  //         var danDo = datumDoObj.getDate();        // Day of the month (1–31)
  //         var mesecDo = datumDoObj.getMonth() + 1; // Month (0–11, so add 1)
  //         var godinaDo = datumDoObj.getFullYear();   // Full year (e.g., 2025)

  //         $("#datum_od_lista").html(danOd + '/' + mesecOd + '/' + godinaOd);
  //         $("#datum_do_lista").html(danDo + '/' + mesecDo + '/' + godinaDo);

  //         refreshArhivaToday();
  //     }
  // }
  // xmlHttpRequest.send(ajaxData);
});

$("body").on("click", "#sledeca_nedelja", async function () {
  var sledecaNedeljaData;
  var sledecaNedeljaID;
  var sledecaNedeljaDatumOd;
  var sledecaNedeljaDatumDo;

  var datumOd = $("#datum_od_lista").text();

  if ($("#datum_od_lista").text().includes("/")) {
    selektovanaNedeljaDatumOd = $("#datum_od_lista").text();
    let [day, month, year] = datumOd.split("/").map(Number);

    try {
      var datumOdForPHP =
        year +
        "-" +
        (month.toString().length ? "0" + month : month) +
        "-" +
        (day.toString().length === 1 ? "0" + day : day);
      // alert(datumOdForPHP);
      sledecaNedeljaData = await getNedeljaIDByDatumOd(datumOdForPHP, "next");
      sledecaNedeljaID = sledecaNedeljaData[0];
      sledecaNedeljaDatumOd = sledecaNedeljaData[1];
      sledecaNedeljaDatumDo = sledecaNedeljaData[2];

      let [yearOd, monthOd, dayOd] = sledecaNedeljaDatumOd
        .split("-")
        .map(Number);
      sledecaNedeljaDatumOd =
        (dayOd.toString().length === 1 ? "0" + dayOd : dayOd) +
        "/" +
        (monthOd.toString().length ? "0" + monthOd : monthOd) +
        "/" +
        yearOd;

      let [yearDo, monthDo, dayDo] = sledecaNedeljaDatumDo
        .split("-")
        .map(Number);
      sledecaNedeljaDatumDo =
        (dayDo.toString().length === 1 ? "0" + dayDo : dayDo) +
        "/" +
        (monthDo.toString().length ? "0" + monthDo : monthDo) +
        "/" +
        yearDo;

      //alert("date for js: " + sledecaNedeljaDatumOd);

      $("#datum_od_lista").html(sledecaNedeljaDatumOd);
      $("#datum_do_lista").html(sledecaNedeljaDatumDo);
    } catch (error) {
      //alert(error);
      return;
    }
  }

  $("#nedeljaid").attr("nedelja_id", sledecaNedeljaID);
  //$("#nedeljaid").html(sledecaNedeljaID);

  // var selektovanaNedelja = $("#nedeljaid").attr("nedelja_id");
  // getSledecaNedeljaID(selektovanaNedelja);

  var ajaxData = new FormData();
  ajaxData.append("ponedeljak_datum", $("#datum_od_lista").html());
  ajaxData.append("nedelja_datum", $("#datum_do_lista").html());
  ajaxData.append("sledecaNedeljaID", sledecaNedeljaID);

  var xmlHttpRequest = new XMLHttpRequest();
  xmlHttpRequest.open("POST", "php/sledeca_nedelja.php", true);
  xmlHttpRequest.onreadystatechange = function (event) {
    if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {
      var json = xmlHttpRequest.responseText;
      var arrayVremenaDatumi = JSON.parse(json);
      var vremena = arrayVremenaDatumi[0];
      var datumOd = arrayVremenaDatumi[1];
      var datumDo = arrayVremenaDatumi[2];
      var datumi = arrayVremenaDatumi[3];

      $("#vremePon").html(vremena[0]);
      $("#vremeUto").html(vremena[1]);
      $("#vremeSre").html(vremena[2]);
      $("#vremeCet").html(vremena[3]);
      $("#vremePet").html(vremena[4]);
      $("#vremeSub").html(vremena[5]);
      $("#vremeNed").html(vremena[6]);

      if (datumi.length > 0) {
        for (let i = 0; i < datumi.length; i++) {
          var datum = new Date(datumi[i]);
          if (isNaN(datum)) {
            for (let i = 0; i < 7; i++) {
              datumi[i] = "";
            }
          } else {
            var dan = datum.getDate();
            var mesec = datum.getMonth() + 1;
            mesec = toMesecNaSrpskom(mesec);

            datumi[i] = dan + ". " + mesec;
          }
        }
      }

      $("#datumPon").html(datumi[0]);
      $("#datumUto").html(datumi[1]);
      $("#datumSre").html(datumi[2]);
      $("#datumCet").html(datumi[3]);
      $("#datumPet").html(datumi[4]);
      $("#datumSub").html(datumi[5]);
      $("#datumNed").html(datumi[6]);

      //DATUM OD
      // var datumOdObj = new Date(datumOd);

      // var danOd = datumOdObj.getDate();
      // var mesecOd = datumOdObj.getMonth() + 1;
      // var godinaOd = datumOdObj.getFullYear();

      // //DATUM DO
      // var datumDoObj = new Date(datumDo);

      // var danDo = datumDoObj.getDate();        // Day of the month (1–31)
      // var mesecDo = datumDoObj.getMonth() + 1; // Month (0–11, so add 1)
      // var godinaDo = datumDoObj.getFullYear();   // Full year (e.g., 2025)

      // $("#datum_od_lista").html(danOd + '/' + mesecOd + '/' + godinaOd);
      // $("#datum_do_lista").html(danDo + '/' + mesecDo + '/' + godinaDo);

      refreshArhivaToday();
    }
  };
  xmlHttpRequest.send(ajaxData);
});

function refreshArhivaToday() {
  if (isPortrait()) {
    //alert("portrait");
    $("[name='prikaz-smena-lista-arhiva-li']").removeClass("danas");
  } else {
    //alert("not portrait");
    $("[name='date-short-tabela-arhiva']").removeClass("danas-datum-tabela");
    //("vremena ima klasu danas-vreme-tabela: " +  $("[name='vremena_tabela']").hasClass("danas-vreme-tabela"));
    $("[name='vremena_tabela']").removeClass("danas-vreme-tabela");
  }

  zaokruziDanasArhivaLista();
  zaokruziDanasArhivaTabela();
}

function isPortrait() {
  return window.innerHeight > window.innerWidth;
}

function zaokruziDanasArhivaLista() {
  var danas = new Date();
  //alert("ZAOKRUZUJEM danas:" + danas.toDateString());
  var danDanas = danas.getDate();
  //alert("ZAOKRUZUJEM date:" + danas.getDate());
  var mesecDanas = toMesecNaSrpskom(danas.getMonth() + 1);
  mesecDanas = mesecDanas.substring(0, 3);
  var godinaDanas = danas.getFullYear();

  //alert(danDanas + "/" + mesecDanas + "/" + godinaDanas);

  $("[name='prikaz-smena-lista-arhiva-li'] .date").each(function () {
    var datumDanaUnedelji = $(this).html();
    if (datumDanaUnedelji.startsWith("0")) {
      datumDanaUnedelji = datumDanaUnedelji.replace(/^0/, "");
    }

    var dan = datumDanaUnedelji.split(". ")[0];
    var mesec = datumDanaUnedelji.split(". ")[1];

    //alert("ispisan datum na html: " + datumDanaUnedelji);
    //alert(dan + "/" + mesec);

    if (dan == danDanas && mesec == mesecDanas) {
      //alert("ZAOKRUZUJEM");
      $(this).parent().addClass("danas");
    }
  });
}

function zaokruziDanasArhivaTabela() {
  var danas = new Date();

  var danDanas = danas.getDate();

  var mesecDanas = toMesecNaSrpskom(danas.getMonth() + 1);
  mesecDanas = mesecDanas.substring(0, 3);

  var id = "";
  $("[name='date-short-tabela-arhiva']").each(function () {
    var datumDanaUnedelji = $(this).find("b").html();
    if (datumDanaUnedelji.startsWith("0")) {
      datumDanaUnedelji = datumDanaUnedelji.replace(/^0/, "");
    }
    // alert(datumDanaUnedelji);

    var dan = datumDanaUnedelji.split(". ")[0];
    var mesec = datumDanaUnedelji.split(". ")[1];
    //alert(dan + ". " + mesec);
    if (dan == danDanas && mesec == mesecDanas) {
      $(this).addClass("danas-datum-tabela");
      id = $(this).attr("id");
      //alert(id);
    }
  });

  $("#vreme" + id + "Table").addClass("danas-vreme-tabela");
  //alert("dodata je klasa danas-vreme-tabela na vreme" +id+"Table");
}

//ARHIVA TABELA TRENUTNA NEDELJA

// function trenutnaNedelja() {
//     const todayRawDate = new Date();
//     const formattedDate = todayRawDate.toISOString().slice(0, 10);

//     var ajaxData = new FormData();
//     ajaxData.append("danasnji_datum", JSON.stringify(formattedDate));

//     var xmlHttpRequest = new XMLHttpRequest();
//     xmlHttpRequest.open("POST", "php/arhiva_trenutna_nedelja.php", true);
//     xmlHttpRequest.onreadystatechange = function (event) {
//         if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {

//             var json = xmlHttpRequest.responseText;

//             var arrayVremenaDatumi = JSON.parse(json);
//             var vremena = arrayVremenaDatumi[0];
//             var datumOd = arrayVremenaDatumi[1];
//             var datumDo = arrayVremenaDatumi[2];
//             var datumi = arrayVremenaDatumi[3];

//             $("#vremePonTable").html(vremena[0]);
//             $("#vremeUtoTable").html(vremena[1]);
//             $("#vremeSreTable").html(vremena[2]);
//             $("#vremeCetTable").html(vremena[3]);
//             $("#vremePetTable").html(vremena[4]);
//             $("#vremeSubTable").html(vremena[5]);
//             $("#vremeNedTable").html(vremena[6]);

//             if (datumi.length > 0) {
//                 for (let i = 0; i < datumi.length; i++) {

//                     var datum = new Date(datumi[i]);
//                     if (isNaN(datum)) {
//                         for (let i = 0; i < 7; i++) {
//                             datumi[i] = "";
//                         }

//                     } else {
//                         var dan = datum.getDate();
//                         var mesec = datum.getMonth() + 1;
//                         mesec = toMesecNaSrpskom(mesec);

//                         datumi[i] = dan + '. ' + mesec;
//                     }
//                 }
//                 $("#datumPonTable").html(datumi[0]);
//                 $("#datumUtoTable").html(datumi[1]);
//                 $("#datumSreTable").html(datumi[2]);
//                 $("#datumCetTable").html(datumi[3]);
//                 $("#datumPetTable").html(datumi[4]);
//                 $("#datumSubTable").html(datumi[5]);
//                 $("#datumNedTable").html(datumi[6]);

//             }

//             $("#datum_od_tabela").html(datumOd);
//             $("#datum_do_tabela").html(datumDo);

//             refreshArhivaToday();
//         }
//     }
//     xmlHttpRequest.send(ajaxData);

// }

//ARHIVA TABELA STRELICE POCETAK

$(document).ready(function () {
  $("body").on("click", "#prethodna_nedelja_tabela", async function () {
    var prethodnaNedeljaData;
    var prethodnaNedeljaID;
    var prethodnaNedeljaDatumOd;
    var prethodnaNedeljaDatumDo;

    var datumOd = $("#datum_od_tabela").text();

    if ($("#datum_od_tabela").text().includes("/")) {
      selektovanaNedeljaDatumOd = $("#datum_od_tabela").text();
      let [day, month, year] = datumOd.split("/").map(Number);

      try {
        var datumOdForPHP =
          year +
          "-" +
          (month.toString().length ? "0" + month : month) +
          "-" +
          (day.toString().length === 1 ? "0" + day : day);
        // alert(datumOdForPHP);
        prethodnaNedeljaData = await getNedeljaIDByDatumOd(
          datumOdForPHP,
          "previous"
        );
        prethodnaNedeljaID = prethodnaNedeljaData[0];
        prethodnaNedeljaDatumOd = prethodnaNedeljaData[1];
        prethodnaNedeljaDatumDo = prethodnaNedeljaData[2];

        let [yearOd, monthOd, dayOd] = prethodnaNedeljaDatumOd
          .split("-")
          .map(Number);
        prethodnaNedeljaDatumOd =
          (dayOd.toString().length === 1 ? "0" + dayOd : dayOd) +
          "/" +
          (monthOd.toString().length ? "0" + monthOd : monthOd) +
          "/" +
          yearOd;

        let [yearDo, monthDo, dayDo] = prethodnaNedeljaDatumDo
          .split("-")
          .map(Number);
        prethodnaNedeljaDatumDo =
          (dayDo.toString().length === 1 ? "0" + dayDo : dayDo) +
          "/" +
          (monthDo.toString().length ? "0" + monthDo : monthDo) +
          "/" +
          yearDo;

        //alert("date for js: " + prethodnaNedeljaDatumOd);

        $("#datum_od_tabela").html(prethodnaNedeljaDatumOd);
        $("#datum_do_tabela").html(prethodnaNedeljaDatumDo);
      } catch (error) {
        //alert(error);
        return;
      }
    }

    $("#nedeljaid").attr("nedelja_id", prethodnaNedeljaID);
    //$("#nedeljaid").html(prethodnaNedeljaID);

    var ajaxData = new FormData();
    ajaxData.append("ponedeljak_datum", $("#datum_od_tabela").html());
    ajaxData.append("nedelja_datum", $("#datum_do_tabela").html());
    ajaxData.append("prethodnaNedeljaID", prethodnaNedeljaID);

    var xmlHttpRequest = new XMLHttpRequest();
    xmlHttpRequest.open("POST", "php/prethodna_nedelja.php", true);
    xmlHttpRequest.onreadystatechange = function (event) {
      if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {
        var json = xmlHttpRequest.responseText;

        var arrayVremenaDatumi = JSON.parse(json);
        var vremena = arrayVremenaDatumi[0];
        var datumOd = arrayVremenaDatumi[1];
        var datumDo = arrayVremenaDatumi[2];
        var datumi = arrayVremenaDatumi[3];

        $("#vremePonTable").html(vremena[0]);
        $("#vremeUtoTable").html(vremena[1]);
        $("#vremeSreTable").html(vremena[2]);
        $("#vremeCetTable").html(vremena[3]);
        $("#vremePetTable").html(vremena[4]);
        $("#vremeSubTable").html(vremena[5]);
        $("#vremeNedTable").html(vremena[6]);

        if (datumi.length > 0) {
          for (let i = 0; i < datumi.length; i++) {
            var datum = new Date(datumi[i]);
            if (isNaN(datum)) {
              for (let i = 0; i < 7; i++) {
                datumi[i] = "";
              }
            } else {
              var dan = datum.getDate();
              var mesec = datum.getMonth() + 1;
              mesec = toMesecNaSrpskom(mesec);

              datumi[i] = dan + ". " + mesec;
            }
          }
          $("#datumPonTable").html(datumi[0]);
          $("#datumUtoTable").html(datumi[1]);
          $("#datumSreTable").html(datumi[2]);
          $("#datumCetTable").html(datumi[3]);
          $("#datumPetTable").html(datumi[4]);
          $("#datumSubTable").html(datumi[5]);
          $("#datumNedTable").html(datumi[6]);
        }

        //DATUM OD
        // var datumOdObj = new Date(datumOd);

        // var danOd = datumOdObj.getDate();
        // var mesecOd = datumOdObj.getMonth() + 1;
        // var godinaOd = datumOdObj.getFullYear();

        // //DATUM DO
        // var datumDoObj = new Date(datumDo);

        // var danDo = datumDoObj.getDate();        // Day of the month (1–31)
        // var mesecDo = datumDoObj.getMonth() + 1; // Month (0–11, so add 1)
        // var godinaDo = datumDoObj.getFullYear();   // Full year (e.g., 2025)

        // $("#datum_od_tabela").html(danOd + '/' + mesecOd + '/' + godinaOd);
        // $("#datum_do_tabela").html(danDo + '/' + mesecDo + '/' + godinaDo);

        refreshArhivaToday();
      }
    };
    xmlHttpRequest.send(ajaxData);
  });
});

$("body").on("click", "#sledeca_nedelja_tabela", async function () {
  var sledecaNedeljaData;
  var sledecaNedeljaID;
  var sledecaNedeljaDatumOd;
  var sledecaNedeljaDatumDo;

  var datumOd = $("#datum_od_tabela").text();

  if ($("#datum_od_tabela").text().includes("/")) {
    selektovanaNedeljaDatumOd = $("#datum_od_tabela").text();
    let [day, month, year] = datumOd.split("/").map(Number);

    try {
      var datumOdForPHP =
        year +
        "-" +
        (month.toString().length ? "0" + month : month) +
        "-" +
        (day.toString().length === 1 ? "0" + day : day);
      // alert(datumOdForPHP);
      sledecaNedeljaData = await getNedeljaIDByDatumOd(datumOdForPHP, "next");
      sledecaNedeljaID = sledecaNedeljaData[0];
      sledecaNedeljaDatumOd = sledecaNedeljaData[1];
      sledecaNedeljaDatumDo = sledecaNedeljaData[2];

      let [yearOd, monthOd, dayOd] = sledecaNedeljaDatumOd
        .split("-")
        .map(Number);
      sledecaNedeljaDatumOd =
        (dayOd.toString().length === 1 ? "0" + dayOd : dayOd) +
        "/" +
        (monthOd.toString().length ? "0" + monthOd : monthOd) +
        "/" +
        yearOd;

      let [yearDo, monthDo, dayDo] = sledecaNedeljaDatumDo
        .split("-")
        .map(Number);
      sledecaNedeljaDatumDo =
        (dayDo.toString().length === 1 ? "0" + dayDo : dayDo) +
        "/" +
        (monthDo.toString().length ? "0" + monthDo : monthDo) +
        "/" +
        yearDo;

      //alert("date for js: " + sledecaNedeljaDatumOd);

      $("#datum_od_tabela").html(sledecaNedeljaDatumOd);
      $("#datum_do_tabela").html(sledecaNedeljaDatumDo);
    } catch (error) {
      //alert(error);
      return;
    }
  }

  $("#nedeljaid").attr("nedelja_id", sledecaNedeljaID);
  //$("#nedeljaid").html(sledecaNedeljaID);

  var ajaxData = new FormData();
  ajaxData.append("ponedeljak_datum", $("#datum_od_tabela").html());
  ajaxData.append("nedelja_datum", $("#datum_do_tabela").html());
  ajaxData.append("sledecaNedeljaID", sledecaNedeljaID);

  var xmlHttpRequest = new XMLHttpRequest();
  xmlHttpRequest.open("POST", "php/sledeca_nedelja.php", true);
  xmlHttpRequest.onreadystatechange = function (event) {
    if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {
      var json = xmlHttpRequest.responseText;

      var arrayVremenaDatumi = JSON.parse(json);
      var vremena = arrayVremenaDatumi[0];
      var datumOd = arrayVremenaDatumi[1];
      var datumDo = arrayVremenaDatumi[2];
      var datumi = arrayVremenaDatumi[3];

      $("#vremePonTable").html(vremena[0]);
      $("#vremeUtoTable").html(vremena[1]);
      $("#vremeSreTable").html(vremena[2]);
      $("#vremeCetTable").html(vremena[3]);
      $("#vremePetTable").html(vremena[4]);
      $("#vremeSubTable").html(vremena[5]);
      $("#vremeNedTable").html(vremena[6]);

      if (datumi.length > 0) {
        for (let i = 0; i < datumi.length; i++) {
          var datum = new Date(datumi[i]);
          if (isNaN(datum)) {
            for (let i = 0; i < 7; i++) {
              datumi[i] = "";
            }
          } else {
            var dan = datum.getDate();
            var mesec = datum.getMonth() + 1;
            mesec = toMesecNaSrpskom(mesec);

            datumi[i] = dan + ". " + mesec;
          }
        }
        $("#datumPonTable").html(datumi[0]);
        $("#datumUtoTable").html(datumi[1]);
        $("#datumSreTable").html(datumi[2]);
        $("#datumCetTable").html(datumi[3]);
        $("#datumPetTable").html(datumi[4]);
        $("#datumSubTable").html(datumi[5]);
        $("#datumNedTable").html(datumi[6]);
      }

      //DATUM OD
      // var datumOdObj = new Date(datumOd);

      // var danOd = datumOdObj.getDate();
      // var mesecOd = datumOdObj.getMonth() + 1;
      // var godinaOd = datumOdObj.getFullYear();

      // //DATUM DO
      // var datumDoObj = new Date(datumDo);

      // var danDo = datumDoObj.getDate();        // Day of the month (1–31)
      // var mesecDo = datumDoObj.getMonth() + 1; // Month (0–11, so add 1)
      // var godinaDo = datumDoObj.getFullYear();   // Full year (e.g., 2025)

      // $("#datum_od_tabela").html(danOd + '/' + mesecOd + '/' + godinaOd);
      // $("#datum_do_tabela").html(danDo + '/' + mesecDo + '/' + godinaDo);

      refreshArhivaToday();
    }
  };
  xmlHttpRequest.send(ajaxData);
});

//ARHIVA TABELA STRELICE KRAJ

$("body").on("click", "#dani_u_nedelji", function () {
  $("#dan_u_nedelji").prop("checked", "true");
});

$("body").on("click", "#meseci", function () {
  $("#mesec_godina").prop("checked", "true");
});

$("body").on("click", "#godine", function () {
  $("#mesec_godina").prop("checked", "true");
});

$("body").on("click", "#primeni_filter_dan_u_nedelji", function () {
  $("#datumi_i_vremena").html("");
  var id = $("#dani_u_nedelji").val();

  var ajaxData = new FormData();
  ajaxData.append("id", id);

  //AJAX
  var xmlHttpRequest = new XMLHttpRequest();
  xmlHttpRequest.open("POST", "php/filters/filter_dan_u_nedelji.php", true);

  xmlHttpRequest.onreadystatechange = function (event) {
    if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {
      var response = JSON.parse(xmlHttpRequest.responseText);
      var dan = $("#dani_u_nedelji option:selected")[0].outerHTML;

      $("#filter_dan").html(dan);

      var datumi = response[0];
      var vremena = response[1];

      for (let i = 0; i < datumi.length; i++) {
        var text = datumi[i] + ": " + vremena[i];
        var option = $("<option name='datum'>").text(text);
        $("#datumi_i_vremena").append(option);
      }
    }
  };
  xmlHttpRequest.send(ajaxData);
});

$("body").on("click", "#dodaj_mesec_godina", function () {
  var li = $("<li class='mesec_godina'>").load(
    "/html/izvestaj_mesec_godina.html",
    function () {
      $("#data_mesec_godina").append(li);
      var data_godine = li
        .children()
        .first()
        .children()
        .first()
        .next()
        .children()
        .first();
      alert("id: " + data_godine.attr("id"));
      getAllYearsFromDB(data_godine);
    }
  );
});
function getAllYearsFromDB(data_godine) {
  $.ajax({
    type: "post",
    url: "php/get_years.php",
    data: "",
    success: function (response) {
      console.log(response);
      data_godine.html(response);
    },
  });
}

function getIntervalDatuma() {
  var formData = new FormData();
  if ($("#datum").is(":checked")) {
    formData = new FormData();
    formData.append("date_filter", "datum");
    formData.append("datum", $("#real_input_date").val());
  }

  if ($("#interval").is(":checked")) {
    formData = new FormData();
    formData.append("date_filter", "interval");
    //alert("mesec/godina: " + $("#meseci").val() + "/" + $("#godine").val()  );
    formData.append("datum_od", $("#real_input_date_od").val());
    formData.append("datum_do", $("#real_input_date_do").val());
  }

  if ($("#mesec_godina").is(":checked")) {
    formData = new FormData();
    formData.append("date_filter", "mesec_godina");

    $(".data-meseci").each(function (index, mesec) {
      formData.append("mesec_" + index, $(mesec).val());
    });

    $(".data-godine").each(function (index, godina) {
      formData.append("godina_" + index, $(godina).val());
    });
  }

  // if ($("#dan_u_nedelji").is(":checked")) {
  //     formData = new FormData();
  //     formData.append("date_filter", "datum");
  //     formData.append("datum", $("#real_input_date").val());
  // }
  return formData;
}

$("body").on("click", "#vrati_izvestaj_odnos_pre_posle", function () {
  if (!$("input[type='radio']").is(":checked")) {
    alert("Morate odabrati datume.");
    return;
  }
  var formData = getIntervalDatuma();

  var xmlHttpRequest = new XMLHttpRequest();
  xmlHttpRequest.open("POST", "php/izvestaji/izvestaj_pre_po_podne.php", true);

  xmlHttpRequest.onreadystatechange = function (event) {
    if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {
      var brojeviPreIPoPodne = JSON.parse(xmlHttpRequest.responseText);

      var prepodne = brojeviPreIPoPodne.prepodne;
      var popodne = brojeviPreIPoPodne.popodne;

      $("#smena_pre_po").html(
        "<p>Broj prepodnevnih smena je: " +
          prepodne +
          "</p><p>Broj popodnevnih smena je: " +
          popodne +
          "</p>"
      );

      if (brojeviPreIPoPodne.poruka) {
        $("#smena_pre_po").html(brojeviPreIPoPodne.poruka);
      }

      if (brojeviPreIPoPodne.debug) $("#test").html(brojeviPreIPoPodne.debug);
    }
  };
  xmlHttpRequest.send(formData);
});

$("body").on("click", "#primeni_filter_kraj_smene", function () {
  var xmlHttpRequest = new XMLHttpRequest();
  xmlHttpRequest.open("POST", "php/filters/filter_kraj_smene.php", true);

  xmlHttpRequest.onreadystatechange = function (event) {
    if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {
      var brojSmena_kraj_22_30 = xmlHttpRequest.responseText;
      //alert(brojSmena_kraj_22_30);
      $("#broj_dana_kraj_smene_posle_10").html(
        "Broj smena čiji je kraj bio u 22:30 je " +
          (Number.isNaN(brojSmena_kraj_22_30) ? 0 : brojSmena_kraj_22_30) +
          "."
      );
    }
  };
  xmlHttpRequest.send();
});

//LISTA
function zaokruziDanas() {
  var danas = new Date();
  var danDanas = danas.getDate();

  var mesecDanas = toMesecNaSrpskom(danas.getMonth() + 1);
  mesecDanas = mesecDanas.substring(0, 3);
  var godinaDanas = danas.getFullYear();

  $("[name='prikaz-smena-lista-li'] .date").each(function () {
    var datumDanaUnedelji = $(this).html();
    if (datumDanaUnedelji.startsWith("0")) {
      datumDanaUnedelji = datumDanaUnedelji.replace(/^0/, "");
    }

    var dan = datumDanaUnedelji.split(". ")[0];
    var mesec = datumDanaUnedelji.split(". ")[1];

    if (dan == danDanas && mesec == mesecDanas) {
      $(this).parent().addClass("danas");
      console.log($(this).parent());
    }
  });
}

//TABELA
function zaokruziDanasTabela() {
  var danas = new Date();

  var danDanas = danas.getDate();

  var mesecDanas = toMesecNaSrpskom(danas.getMonth() + 1);
  mesecDanas = mesecDanas.substring(0, 3);
  var godinaDanas = danas.getFullYear();

  var id = "";
  $(".date-tabela").each(function () {
    var datumDanaUnedelji = $(this).html();
    if (datumDanaUnedelji.startsWith("0")) {
      datumDanaUnedelji = datumDanaUnedelji.replace(/^0/, "");
    }

    var dan = datumDanaUnedelji.split(". ")[0];
    var mesec = datumDanaUnedelji.split(". ")[1];

    if (dan == danDanas && mesec == mesecDanas) {
      $(this).addClass("danas-datum-tabela");
      id = $(this).attr("id");
    }
  });

  $("#vreme" + id).addClass("danas-vreme-tabela");
}

$(window).on('scroll', function () {
  $("[name='zahtev']").each(function () {
    const $el = $(this);
    const scrollTop = $(window).scrollTop();
    const windowHeight = $(window).height();
    const elTop = $el.offset().top;
    const elHeight = $el.outerHeight();

    const isVisible = elTop < (scrollTop + windowHeight) && (elTop + elHeight) > scrollTop;

    if (isVisible) {
      var zahtevid = $el.attr("data-zahtevid");
      console.log("Selected:", $("[name='zahtev']").length);
      //ako je vec vidjen ne treba ponovo upisivati u bazu
      $.ajax({
        type: "POST",
        url: "php/get_status_zahteva_by_zahtev_id.php",
        data: "zahtevid=" + zahtevid,
        success: function (response) {
          var json = JSON.parse(response);
          if (json.error) console.log(json.error);
          if (json.status) {
            console.log(json.status);
            if (json.status === "Poslat") {
              //Trigger custom logic here
              console.log('Element is visible:', $el);
              console.log("zahtevid" + zahtevid);
              var status = "Viđen";


              $.ajax({
                type: "POST",
                url: "php/set_zahtev_status.php",
                data: "zahtevid=" + zahtevid + "&status=" + status,
                success: function (response) {
                  console.log("Zahtev " + zahtevid + " je obeležen kao 'Viđen'");
                }
              });
            }
             
          }
        }
      });

      

      
    
    }
  });
});

$("body").on("click", "#prihvati_zahtev_za_deljenje_smena", function () {
  //For data attributes, i can use either jquery function data("data-zahtevid"); or attr("data-zahtevid");
      var element = $(this);
      var zahtevid = element.attr("data-zahtevid");
      console.log("zahtevid: " + zahtevid);
      var status = "Prihvaćen";
      $.ajax({
          type: "POST",
          url: "php/set_zahtev_status.php",
          data: "zahtevid=" + zahtevid + "&status=" + status,
          success: function (response) {
            alert("Zahtev " + zahtevid + " je obeležen kao 'Prihvaćen'");
            
            var zainteresovanastranaid = element.attr("zainteresovanastranaid");
            
            $.ajax({
              type: "POST",
              url: "php/dodaj_zainteresovanu_stranu_u_bazu.php",
              data: "zainteresovanikid=" + zainteresovanastranaid,
              success: function (response) {
                console.log("Zainteresovana strana " + zainteresovanastranaid + " je dodata u bazu.");
              }
            });        
          }
      });
});


$("body").on("click", "#odbij_zahtev_za_deljenje_smena", function () {
  //for data attributes, i can use jquery function data("data-zahtevid") or attr("data-zahtevid");
  var zahtevid = $(this).data("data-zahtevid");
        var status = "Odbijen";
        $.ajax({
          type: "POST",
          url: "php/set_zahtev_status.php",
          data: "zahtevid=" + zahtevid + "&status=" + status,
          success: function (response) {
              alert("Zahtev " + zahtevid + " je obeležen kao 'Odbijen'");
          }
      });
});


