<script
    src="https://code.jquery.com/jquery-3.7.1.js"
    integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>



<div id="log_in_form_everything">
    <!-- <div class="card-view" id="toast_1" style="display: none; position: fixed; top: 10%; left: 5%; box-shadow: 5px 5px 15px black; width: 90%; background-image: linear-gradient(0deg, rgba(120, 74, 188, 1), rgba(188, 151, 243, 1))">
        <div class=" my-toast" id="toast_dialog_1" style="margin: 10px;">
            <div class="my-toast-header">
                <button class="btn label-color" id="close_toast_1" style="float:right; margin-top: -30px; font-size: 20px; line-height: 40px;">X</button>

                <strong class="me-auto label-color" style="line-height: 40px;">Informacije o prijavi</strong>

            </div>
            <div class="toast-body label-color-normal-bright" id="toast_message_1">

            </div>
        </div>
    </div> -->

    <div id="log_in_content">
        <div id="info_card_home" name="info">
            <div id="info_login">
                <p id="close_login" class="label-color-normal" style="float: right; margin: 5px 5px 5px 0 ;">X</p>
                <div class="card-view " style="padding: 10px;">
                    <div class="fs-6 label-color-normal" style="display: inline; ">
                        <h4>Instrukcije</h4>
                        <p>Unesi korisničko ime i lozinku da pristupiš svom nalogu. </p>
                        <p>Opcije koje imaš u aplikaciji će se prikazati u zavisnosti od tipa naloga odabranog prilikom pravljenja naloga.
                            Kada se uloguješ, aplikacija će te držati ulogovanog/ulogovanu godinu dana.
                        </p>
                    </div>
                </div>
            </div>
        </div>


        <div class="form">
            <div class="card-view">
                <h3 style="text-align: center;">Uloguj se na tvoj nalog</h3>

                <div>

                    <fieldset class="" style="margin-bottom: 10px; ">
                        <div>
                            <label for="sign_up_ime" class="label-color d-inline-block" style="margin-left: 20px; float: left; width: 80px"><b>Korisničko ime</b></label>
                            <input type="text" class="form-control d-inline-block" id="log_in_username" style="width: 220px;  float: right; margin-right: 20px;" />
                        </div>
                    </fieldset>

                    <fieldset style="margin-bottom: 10px; ">
                        <div>
                            <label for="sign_up_lozinka" class="label-color d-inline-block" style="margin-left: 20px; float: left; width: 80px"><b>Lozinka</b></label>
                            <input type="text" class="form-control d-inline-block" id="log_in_lozinka" style="width: 220px;  float: right; margin-right: 20px;" />
                        </div>
                    </fieldset>
                    <fieldset>
                        <div class="form-control button purple-button m-auto margin-top" id="uloguj_se">Uloguj se</div>
                    </fieldset>
                    <!-- <fieldset>
                        <div class="form-control button purple-button m-auto margin-top" id="uloguj_se_test">Uloguj se test</div>
                    </fieldset> -->
                </div>

            </div>
        </div>
    </div>
</div>

<div id="test"></div>

<script>
    function getCookie(name) {
        var returnValue = null;
        const cookies = document.cookie.split('; ');
        for (let cookie of cookies) {
            const [key, value] = cookie.split('=');
            if (key === name) returnValue = decodeURIComponent(value);
        }
        return returnValue;
    }

  
</script>