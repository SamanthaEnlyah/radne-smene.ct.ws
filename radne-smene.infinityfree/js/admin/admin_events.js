$("body").on("click", "#tipovi_korisnika", function () {
    
    ajaxShowPage("php/admin/tipovi_korisnika.php", "");
});

$("body").on("click", "#tipovi_dana", function(){
    
    ajaxShowPage("php/admin/tipovi_dana.php", "");
});

$("body").on("click", "#polovi", function(){
    
    ajaxShowPage("php/admin/polovi.php", "");
});

$("body").on("click", "#vreme_od", function(){
    
    ajaxShowPage("php/admin/vreme_od.php", "");
});

$("body").on("click", "#vreme_do", function(){
    
    ajaxShowPage("php/admin/vreme_do.php", "");
});


$("body").on("click", "#dodaj_tip_korisnika", function () {
    var tip = $("#tipkorisnika").val();
    var opis = $("#opis_tipa_korisnika").val();
    var tipUrlData = "nazivtipa=" + tip + "&opis_tipa=" + opis;
    ajaxDoPHP("php/admin/dodaj_tip_korisnika.php", tipUrlData, function () {
        getTipoviKorisnika();
    });
});

$("body").on("click", "#dodaj_tip_dana", function () {
    var tip = $("#tipdana").val();
    var tipUrlData = "nazivtipa=" + tip;
    ajaxDoPHP("php/admin/dodaj_tip_dana.php", tipUrlData, function () {
        getTipoviDana();
    });   
});

$("body").on("click", "#dodaj_pol", function () {
    var pol = $("#nazivpola").val();
    $("#nazivpola").val("");
    var polUrlData = "nazivpola=" + pol;
    ajaxDoPHP("php/admin/dodaj_pol.php", polUrlData, function () {
        getPolovi();
    });   
});

$("body").on("click", "#dodaj_vreme_od", function () {
    var vremeod = $("#vremeod").val();
    var vremeodUrlData = "vremeod=" + vremeod;
    ajaxDoPHP("php/admin/dodaj_vreme_od.php", vremeodUrlData, function () {
        getVremeOd();
    });   
});


$("body").on("keypress", "#vremeod", function (event) {
    if (event.key === "Enter") {
        var vremeod = $("#vremeod").val();
        var vremeodUrlData = "vremeod=" + vremeod;
        ajaxDoPHP("php/admin/dodaj_vreme_od.php", vremeodUrlData, function () {
            getVremeOd();
        });
    }
});

$("body").on("click", "#dodaj_vreme_do", function () {
    var vremeod = $("#vremedo").val();
    var vremedoUrlData = "vremedo=" + vremeod;
    ajaxDoPHP("php/admin/dodaj_vreme_do.php", vremedoUrlData, function () {
        getVremeDo();
    });   
});

$("body").on("keypress", "#vremedo", function (event) {
    if (event.key === "Enter") {
        var vremeod = $("#vremedo").val();
        var vremedoUrlData = "vremedo=" + vremeod;
        ajaxDoPHP("php/admin/dodaj_vreme_do.php", vremedoUrlData, function () {
            getVremeDo();
        });
    }
});

function getTipoviKorisnika() {
       $.ajax({
        type: "post",
        url: "php/admin/get_tipovi_korisnika.php",
        data: "",
        success: function(response) {
            $("#prikaz_tipova_korisnika").html(response);
        }
    });
}

function getTipoviDana() {
     $.ajax({
        type: "post",
        url: "php/admin/get_tipovi_dana.php",
        data: "",
        success: function(response) {
            $("#prikaz_tipova_dana").html(response);
        }
    });
}

function getPolovi() {
     $.ajax({
        type: "post",
        url: "php/admin/get_polovi.php",
        data: "",
        success: function(response) {
            $("#prikaz_polova").html(response);
        }
    });
}

function getVremeOd() {
     $.ajax({
        type: "post",
        url: "php/admin/get_vreme_od.php",
        data: "",
        success: function(response) {
            $("#prikaz_vreme_od").html(response);
        }
    });
}

function getVremeDo() {
     $.ajax({
        type: "post",
        url: "php/admin/get_vreme_do.php",
        data: "",
        success: function(response) {
            $("#prikaz_vreme_do").html(response);
        }
    });
}

function ajaxDoPHP(htmlName, ajaxData, functionOnSuccess){
 $.ajax({
        type: "post",
        url: htmlName,
        data: ajaxData,
        success: function (response) {     
            functionOnSuccess();
        }
    });
}

function ajaxShowPage(htmlName, ajaxData) {
    $.ajax({
        type: "post",
        url: htmlName,
        data: ajaxData,
        success: function (response) {
            //$("#test").html(response);
            //window.location = "admin_home_page.php";
            $("#admin_content").html(response);
            
        }
    });


}

function ajaxXMLRequestShowPage(htmlName, ajaxData) {
    var xmlHttpRequest = new XMLHttpRequest();
    xmlHttpRequest.onreadystatechange = function(){
        if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {
            // window.location = "admin_home_page.php";
            $("#admin_content").html(this.responseText);
        }
    }
    xmlHttpRequest.open("POST", htmlName, true);
    xmlHttpRequest.send(ajaxData);
}

// $.getScript('js/show_hide.js', function() {
//   console.log('Script loaded successfully!');
// });

$("body").on("click", "#sign_up_admin", function () {
   
    
    
    var formData = new FormData();
    formData.append("admin_username", $("#admin_username_sign").val());
    formData.append("admin_password", $("#admin_password_sign").val());
    formData.append("admin_passphrase", $("#admin_passphrase_sign").val());


   console.log("data: " + $("#admin_username_sign").val() + ", " + $("#admin_password_sign").val() + ", " + $("#admin_passphrase_sign").val());

    var xmlHttpRequest = new XMLHttpRequest();
    xmlHttpRequest.onreadystatechange = function(){
        if (xmlHttpRequest.status == 200 && xmlHttpRequest.readyState == 4) {
            if (xmlHttpRequest.responseText) {
                var responseJSON;
                 try {
                    responseJSON = JSON.parse(xmlHttpRequest.responseText);
                    if (responseJSON && responseJSON.redirect) {
                        window.location.href = responseJSON.redirect;
                    } else {
                        console.log("Redirect key missing or response is malformed:" + responseJSON.error);
                    }
                    if(responseJSON.error){
                    console.log("Error from server: " + responseJSON.error);
                    }
                } catch (error) {
                    console.log("Failed to parse JSON:" + error);
                   //showToast("Original response:", xmlHttpRequest.responseText);
                }
            } else {
               console.log("Request failed or empty response. Status:" + xmlHttpRequest.status);
            }
        }


    }
    xmlHttpRequest.open("POST", "php/admin/admin_sign_up.php");
    xmlHttpRequest.send(formData);


    //  $.ajax({
    //     url: "php/admin/admin_sign_up.php",
    //     method: 'POST',
    //     dataType: 'json',
    //     data: formData,
    //     processData: false,      // Prevent jQuery from processing the data
    //     contentType: false, 
    //      success: function (data) {
    //          console.log("data:" + data);
    //         if (data.redirect) {
    //             window.location.href = data.redirect; //gets response from admin_log_in.php. response is json string that contains url of page to redirect to.
    //         }
    //     },
    //     error: function(xhr, status, error) {
    //         console.error('Logout error:', error);
    //     }
    // });
    

});

$("body").on("click", "#login_admin", function(){
    var formData = new FormData();
    formData.append("admin_username", $("#admin_username_log").val());
    formData.append("admin_password", $("#admin_password_log").val());
    formData.append("admin_passphrase", $("#admin_passphrase_log").val());

   
    $.ajax({
        url: "php/admin/admin_log_in.php",
        method: 'POST',
        dataType: 'json',
        data: formData,
        processData: false,      // Prevent jQuery from processing the data
        contentType: false, 
        success: function(data) {
            if (data.redirect) {
                window.location.href = data.redirect; //gets response from admin_log_in.php. response is json string that contains url of page to redirect to.
            }
        },
        error: function(xhr, status, error) {
            console.error('Logout error:', error);
        }
    });
    
});


$("body").on("click", "#logout_admin", function () {
  
    $.ajax({
    url: "php/admin/admin_log_out.php",
    method: 'GET',
    dataType: 'json',
    success: function(data) {
        if (data.redirect) {
            window.location.href = data.redirect;
        }
    },
    error: function(xhr, status, error) {
        console.error('Logout error:', error);
    }
    });


});