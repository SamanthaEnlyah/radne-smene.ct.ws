function sendZahtevNotificationToAndroidUsersWithFirebase(formdata_korisnici_ids) {

    formdata_korisnici_ids.append("client_timestamp", Date.now());

    //POSALJI NOTIFIKACIJE ODABRANIM KORISNICIMA
    $.ajax({
        type: "post",
        url: "php/notifications/send_fcm_notification_zahtev.php",
        data: formdata_korisnici_ids,
        processData: false,
        contentType: false,
        success: function (response) {
            var json = JSON.parse(response);
            if (json.error) alert(json.error);
            else { alert("Notifikacije su poslate odabranim korisnicima."); }
        }
    });
}