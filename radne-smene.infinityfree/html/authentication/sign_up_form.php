<script
    src="https://code.jquery.com/jquery-3.7.1.js"
    integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>
<script src="js/bootstrap.min.js"></script>
<!-- <script src="js/authentication_events.js"></script> -->
<script src="js/parent_functions.js"></script>

<!-- <script src="../../js/show_hide.js"></script> -->




<div id="sign_up_form_everything">


    <div id="sign_up_content">
        <div id="info_card_home" name="info">
            <div id="info_signup">
                <p id="close_signup" class="label-color-normal" style="float: right; margin: 5px 5px 5px 0 ;">X</p>
                <div class="card-view bg-pink " style="padding: 10px;">
                    <div class="fs-6 label-color-normal" style="display: inline; ">
                        <h4>Uputstvo</h4>
                        <p>Unesi pravo ime i prezime. Ime i prezime služe da možeš da prepoznaš ostale korisnike kada deliš sa njima
                            informacije o svojim smenama i da možeš da vidiš ko je podelio smenu sa tobom. Kada deliš smene, prikazaće se lista svih korisnika za odabir sa kime hoćeš da podeliš.
                            #TODO: Ime i prezime se čuvaju šifrovani u bazi.</p>
                        <p>Unesi i username. Username i lozinka služe za log in.
                            Username služi i za razlikovanje kada dva korisnika imaju isto ime i prezime.
                            Prikazuje se pored imena i prezimena prilikom deljenja smena na nalogu zaposlenog.
                        </p>
                        <p>Kada se uloguješ, aplikacija će te držati ulogovanog/ulogovanu godinu dana. </p>
                    </div>
                </div>
            </div>
        </div>


        <div class="form">
            <div class="card-view">
                <h3 style="text-align: center;">Napravi nalog</h3>

                <div>
                    <fieldset class="" style="margin-bottom: 10px; ">

                        <div>
                            <label for="sign_up_ime" class="label-color d-inline-block" style="margin-left: 20px; float: left; width: 80px"><b>Ime</b></label>
                            <input type="text" class="form-control d-inline-block" id="sign_up_ime" style="width: 220px;  float: right; margin-right: 20px;" />
                        </div>
                    </fieldset>

                    <fieldset style="margin-bottom: 10px; ">
                        <div>
                            <label for="sign_up_prezime" class="label-color d-inline-block" style="margin-left: 20px; float: left; width: 80px"><b>Prezime</b></label>
                            <input type="text" class="form-control d-inline-block" id="sign_up_prezime" style="width: 220px; float: right; margin-right: 20px;" />
                        </div>
                    </fieldset>


                    <fieldset class="" style="margin-bottom: 10px; ">
                        <div>
                            <label for="sign_up_ime" class="label-color d-inline-block" style="margin-left: 20px; float: left; width: 80px"><b>Username</b></label>
                            <input type="text" class="form-control d-inline-block" id="sign_up_username" style="width: 220px;  float: right; margin-right: 20px;" />
                        </div>
                    </fieldset>

                    <fieldset style="margin-bottom: 10px; ">
                        <div>
                            <label for="sign_up_lozinka" class="label-color d-inline-block" style="margin-left: 20px; float: left; width: 80px"><b>Lozinka</b></label>
                            <input type="text" class="form-control d-inline-block" id="sign_up_lozinka" style="width: 220px;  float: right; margin-right: 20px;" />
                        </div>
                    </fieldset>
                </div>

                <label class="label-color" style="margin-bottom: 10px; margin-top: 10px; margin-left: 20px;">Obeleži koji si tip korisnika:</label><br>

                <div id="tipovi_korisnika" style="margin-left: 20px;">

                </div>


                <label class="label-color" style="margin-bottom: 10px; margin-top: 10px; margin-left: 20px;">Koji je tvoj pol:
                </label><br>
                <label class="fs-6 label-color-normal" style="line-height: 30px; margin-left: 20px;"><i>Ovo služi za prikazivanje glagola u tvom polu, uglavnom u notifikacijama.</i></label>
                <br><br>
                <div id="polovi" style="margin-left: 20px;">

                </div>
                <fieldset>
                    <div class="form-control button purple-button m-auto margin-top" id="napravi_nalog">Napravi nalog</div>
                </fieldset>
            </div>
        </div>
    </div>


    <div id="test"></div>

</div>


<script>
    $.ajax({
        type: "post",
        url: "/php/get_tipovi_korisnika_user.php",
        success: function(response) {
            $("#tipovi_korisnika").html(response);

        }
    });

    $.ajax({
        type: "post",
        url: "/php/get_polovi_user.php",
        success: function(response) {
            $("#polovi").html(response);

        }
    });

    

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