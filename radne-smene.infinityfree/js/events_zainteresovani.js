$("body").on("click", "#arhiva", function () {
  $.ajax({
    type: "post",
    url: "php/zainteresovani/get_zaposleni_korisnici.php",
    data: "",
    success: function (response) {
      $("#zainteresovana_strana_content").load(
        "/html/zainteresovani/zaposleni_smene_arhiva.html",
        function () {
          var odaberi = $("<option>");
          odaberi.attr("value", "-1");
          odaberi.html("Odaberi korisnika");
          $("#korisnici_koji_dele_smene_samnom").empty();
          $("#korisnici_koji_dele_smene_samnom").append(odaberi);

          var json = JSON.parse(response);
          if (json.korisnici) {
            // console.log(json.korisnici);
            var ids = json.korisnici[0];
            var imena = json.korisnici[1];

            for (let i = 0; i < ids.length; i++) {
              //  console.log("for:" + ids[i] + ": " + imena[i]);
              var option = $("<option>");
              option.attr("value", ids[i]);
              option.html(imena[i]);
              $("#korisnici_koji_dele_smene_samnom").append(option);
            }
          }
        }
      );
    },
  });
});

$("body").on("change", "#korisnici_koji_dele_smene_samnom", function () {
  var zaposleniid = $(this).val();
  var todayRawDate = new Date();
  const formattedDate = todayRawDate.toISOString().slice(0, 10);
  var danasnjidatum = JSON.stringify(formattedDate);
  $.ajax({
    type: "post",
    url: "php/zainteresovani/zaposleni_smene_arhiva.php", //prikaz_smena_nedelje_zaposlenog_korisnika_za_zainteresovanu_stranu.php",
    data: "zaposleniid=" + zaposleniid + "&danasnji_datum=" + danasnjidatum,
    success: function (response) {
      // $("#podeljene_smene_trenutna_nedelja").load("/html/zainteresovani/podeljene_smene_trenutna_nedelja.html", function () {

      // });

      $("#podeljene_smene_arhiva").html(response);
      zaokruziDanasArhivaLista();
      zaokruziDanasArhivaTabela();
    },
  });
});

$("body").on("click", "#tabla_zakacenih_smena", function () {
  $("#zainteresovana_strana_content").load(
    "/html/zainteresovani/tabla.html"
  );
  // $.ajax({
  //     type: "post",
  //     url: "",
  //     data: "",
  //     success: function (response) {
  //         $("#zainteresovana_strana_content").html(response);
  //     }
  // });
});

$("body").on("click", "#zahtev_za_deljenje_smena", function () {
  $("#zainteresovana_strana_content").load(
    "/html/zainteresovani/zatrazi_deljenje_smena.html"
  );
});

//brisanje zahteva za smenama zaposlenog korisnika
$("body").on("click", "[name='status_button']", function () {
  var button = $(this);
  $("#dialog_pitanje").load(
    "/html/zainteresovani/poruka_zahtevi.html",
    function () {
      $("#korisnik_ime_prezime").html(
        button.closest("tr").find('td[name="ime_prezime"]').text().trim()
      );
      var zaposleni_id = button.attr("korisnikid");
      $("#da_izbrisi").attr("zaposleni_id", zaposleni_id);
    }
  );
});

$("body").on("click", "#da_izbrisi", function () {
  $("#ukloni_zainteresovane_korisnike_dialog").hide();
});

$("body").on("click", "#ne_izbrisi", function () {
  $("#ukloni_zainteresovane_korisnike_dialog").hide();
});

$("body").on("click", "#prestanak_primanja_smena", function () {
  // $.ajax({
  //     type: "post",
  //     url: "",
  //     data: "",
  //     success: function (response) {
  //         $("#zainteresovana_strana_content").html(response);
  //     }
  // });
});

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

async function getNedeljaIDByDatumOd(datumod, direction) {
  const odabran = $("#korisnici_koji_dele_smene_samnom").val() ?? "";
  const formData = new FormData();
  formData.append("trenutna_nedelja_datum_od", datumod);
  formData.append("direction", direction);
  formData.append("zaposleniid", odabran);

  // If you need cookies/session with same-origin PHP:
  const resp = await fetch(
    "/php/zainteresovani/get_nedelja_id_by_datum_od.php",
    {
      method: "POST",
      body: formData,
      credentials: "same-origin",
    }
  );

  const text = await resp.text(); // for debugging bad JSON
  try {
    const json = JSON.parse(text);
    if (json.nedeljaData) return json.nedeljaData;
    throw new Error(json.error || "Unknown error");
  } catch (e) {
    throw new Error("Invalid JSON: " + text);
  }

  // return new Promise((resolve, reject)=> {

  //     var odabran_zaposleni_korisnik = $("#korisnici_koji_dele_smene_samnom").val();
  //     //alert(odabran_zaposleni_korisnik);
  //     var formData = new FormData();
  //     formData.append("trenutna_nedelja_datum_od", datumod);
  //     formData.append("direction", direction);
  //     formData.append("zaposleniid", odabran_zaposleni_korisnik);

  //     $.ajax({
  //         type: "post",
  //         url: "/php/zainteresovani/get_nedelja_id_by_datum_od.php",
  //         data: formData,
  //         processData: false,
  //         contentType: false,
  //         beforeSend: function(xhr, settings) {
  //             //alert('about to send', settings.type, settings.url);
  //             // Return false here would cancel the request. Ensure nothing global does this.
  //         },
  //         success: function (response) {

  //             //console.log(response);
  //             var json = JSON.parse(response);
  //             //alert(json.error);
  //             if (json.nedeljaData) {
  //                 resolve(json.nedeljaData);
  //             } else {
  //                 reject("ID not found by datum_od: " + json.error);
  //             }
  //         },
  //         error: function (xhr, status, err) {
  //             alert("error:", status, xhr.status, err);
  //         },
  //         complete: function (_xhr, status) {
  //             alert('complete:' + status);
  //         }
  //     });
  //     alert("END PROMISE");
  // });
}

$("body").on("click", "#prethodna_nedelja", async function () {
  console.log("prethodna");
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

      // alert("prethodnaNedeljaDatumOd: " +prethodnaNedeljaDatumOd);
    } catch (error) {
      alert(error);
      return;
    }
  }

  $("#nedeljaid").attr("nedelja_id", prethodnaNedeljaID);
  //$("#nedeljaid").html(prethodnaNedeljaID);

  var ajaxData = new FormData();
  ajaxData.append("ponedeljak_datum", $("#datum_od_lista").html());
  ajaxData.append("nedelja_datum", $("#datum_do_lista").html());
  ajaxData.append("prethodnaNedeljaID", prethodnaNedeljaID);

  $.ajax({
    type: "post",
    url: "/php/zainteresovani/prethodna_nedelja.php",
    data: ajaxData,
    processData: false,
    contentType: false,
    success: function (response) {
      alert("ajax");
      var json = response;
      var arrayVremenaDatumi = JSON.parse(json);

      var vremenaIOznake = arrayVremenaDatumi[0];
      var datumi = arrayVremenaDatumi[1];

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

      refreshArhivaToday();
    },
  });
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
  xmlHttpRequest.open("POST", "php/zainteresovani/sledeca_nedelja.php", true);
  xmlHttpRequest.onreadystatechange = function (event) {
    if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {
      var json = xmlHttpRequest.responseText;
      var arrayVremenaDatumi = JSON.parse(json);
      var vremena = arrayVremenaDatumi[0];
      // var datumOd = arrayVremenaDatumi[1];
      // var datumDo = arrayVremenaDatumi[2];
      var datumi = arrayVremenaDatumi[1];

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

