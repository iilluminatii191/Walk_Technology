<?php
$here = "network"; $deleteHubContainer=true; $js[1]="zepto";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php'; ?>
<!-- CUERPO -->
<div class="medium-container"><?php require "adWays.php"; ?>
    <a href="../?<?=$bedge_cadena?>" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: -3px;">« Volver a la lista</a>
    
    <b class="h5 marg-0" style="font-size: 1.99em; font-family: Titillium-Bold; margin-bottom: 9px !important; display: block;">1. Qué quieres promocionar</b>
    <div class="magic-x-slider-container overflow-x-pinkStyle w-100p" style="border-radius: 10px !important; margin-bottom: 10px !important;"><?php
        foreach ($adWhat[0] as $itId => $value) { $var="itSelected".$itId; echo'
            <input type="radio" id="opWhat-'.$itId.'" name="banana" value="'.$itId.'" required '.@$$var.'>
            <label class="magic-x-slider-element" onclick="iWish(\'loadItemsOfMe\', '.$itId.', 0, 1)" style="width: 25%; line-height: 25px;" for="opWhat-'.$itId.'"><center style="padding-bottom: 6px;">
                <img src="'.$assetsLink.'images/'.$adWhatIco[0][$itId].'.svg" style="height: 40px; /*margin-bottom: -6px;*/ margin-top: 6px; display: block;">
                '.$value.'
            </center></label>';
        }
    ?></div>
    <input type="hidden" id="ad_stock_id" name="ad_stock_id" value="">
    <input type="hidden" name="uploadInput" id="uploadInput" value="">

    <style> /*guiño guiño*/
       .radio-fm{ border-radius: 19px;display: block;padding: 5px 12px !important;color: antiquewhite !important;font-size: 1.15em;margin: 0;margin-bottom: 7px !important;width: 100% !important; }
       /*.radio-fm:active,*/
       input[type=radio]:checked + label.radio-fm{ background: coral !important; font-weight: bolder !important;     font-size: 1.23em !important; }
       /* habrán problemas de colores en daltónicos ?? */
    </style>
    <script>
        function iWish(action, interfaz, dato2, syncId) {
             $.ajax({
                type: 'POST',
                url: 'ask.php?aguita='+action+'&oh='+interfaz+'&dato2='+dato2+'&<?=$bedge_cadena?>',
                data: {"syncId": syncId}, //$('#fulfillmentConfigs').serialize()
                beforeSend: function () {
                    $("#syncSpace"+syncId).html('<center class="w-100p" style="font-size: 1.9em; font-family: Titillium-Bold; letter-spacing: 1px;"><img src="<?=$assetsLink?>infinity-loader.svg" style="height: 93px;"><p style="margin-top: -34px; padding-bottom: 15px;">Cargando...</p></center>');
                },
                success: function (data){ //window.location.hash = '#focusme';
                    $("#syncSpace"+syncId).html(data);
                },
                error: function (data){
                    $("#syncSpace"+syncId).html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
                }
             });
        }

        //iWish(false, false);
    </script>

    <div id="syncSpace1"></div>
    <div id="syncSpace2"></div>
    <div id="syncSpace3"></div>
    <?php
        if (isset($_GET['selected']['post'])){
            if ($_GET['selected']['post']) {
                echo'<script> iWish(\'showItemSelected\', 5, \''.htmlspecialchars($_GET['selected']['post']).'\', 1); </script>';
            } elseif ($_GET['selected']['producto']) {
                echo'<script> iWish(\'showItemSelected\', 1, \''.htmlspecialchars($_GET['selected']['producto']).'\', 1); </script>';
            } elseif ($_GET['selected']['servicio']) {
                echo'<script> iWish(\'showItemSelected\', 2, \''.htmlspecialchars($_GET['selected']['servicio']).'\', 1); </script>';
            } elseif ($_GET['selected']['trabajo']) {
                echo'<script> iWish(\'showItemSelected\', 3, \''.htmlspecialchars($_GET['selected']['trabajo']).'\', 1); </script>';
            }
        }
    ?>

<input type="hidden" id="fuckingBug" value="0">
<script>
    <?php require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/formatNumber.js"; ?>

    function checkNotEmpty4Wish(laWea, action, interfaz, dato2, syncId){
        var laWea2dot0=document.getElementById(laWea).value;

        if (laWea2dot0 === "") {
            alert("Debes escribir en el espacio indicado para continuar.");
        } else{
            iWish(action, interfaz, dato2, syncId);
        }
    }

    function findDory() {
      var input, filter, section, div, h1, i;
      input = document.getElementById("myInput");
      filter = input.value.toUpperCase();
      section = document.getElementById("mySection");
      div = section.getElementsByTagName("div");



      for (i = 0; i < div.length; i++) {
        h1 = div[i].getElementsByTagName("h1")[0];
        if (h1) {
          var palabrasEnFiltro = filter.split(' ');
          var hallado = 0;
          for (var filtro of palabrasEnFiltro) {
            if (h1.innerHTML.toUpperCase().indexOf(filtro) > -1) {
              hallado++;
            }
          }

          if (hallado === palabrasEnFiltro.length) {
            div[i].style.display = "";
          } else {
            div[i].style.display = "none";
          }

        }
      }

    }

    function checkPayConfig(check, pagoMinimo){
        var adAmount=document.getElementById("adAmount").value; adAmount=adAmount.replace(/\./g, '');
        var adAmount=parseInt(adAmount);

        var adDays=document.getElementById("adDays").value; adDays=adDays.replace(/\./g, '');
        var adDays=parseInt(adDays);

        if (check == 1) {
            var presupDiario=(adAmount / adDays);
            if (presupDiario < pagoMinimo) {
                alert("Debes considerar un valor mínimo de "+pagoMinimo+" por día.");

                var correctedAmount=(adDays * pagoMinimo);
                document.getElementById("adAmount").value=formatNumber.new(correctedAmount, "");
                return false;
            } else{
                document.getElementById("adAmount").value=formatNumber.new(adAmount, "");
                return true;
            }        
        } else if (check == 2){
            if (adDays > 90) {
                alert("La extensión del anuncio no debe exceder los 90 días");
                document.getElementById("adDays").value=90;
                return false;
            } else {
                return true;
            }
        }
    }

    function go2review(pagoMinimo){
        if (checkPayConfig(1, pagoMinimo) == true && checkPayConfig(2, pagoMinimo) == true){
            var ad_what=document.getElementsByName("ad_what")[0].value;
            var ad_element_id=document.getElementsByName("ad_element_id")[0].value;
            var ad_stock_id=document.getElementById("ad_stock_id").value;
            var ad_position=document.getElementsByName("ad_position")[0].value; //este es el radio, hay que hacer la lectura del radio, no sirve el value
            var ad_booking=document.getElementById("ad_booking").value;
            var ad_amount=document.getElementsByName("ad_amount")[0].value;
            var ad_days=document.getElementsByName("ad_days")[0].value;
            if (ad_what == 7) {
                var frase2promo=document.getElementById("frase2promo").value;
            } else{ var frase2promo=null; }

            $.ajax({
                type: 'POST',
                url: 'ask.php?aguita=review&oh=1&dato2='+pagoMinimo+'&<?=$bedge_cadena?>',
                data: {"syncId": 31, "ad_what": ad_what, "ad_element_id": ad_element_id, "ad_stock_id": ad_stock_id, "ad_position": ad_position, "ad_booking": ad_booking, "ad_amount": ad_amount, "ad_days": ad_days, "frase2promo": frase2promo},
                beforeSend: function () {
                    $("#syncSpace31").html('<center class="w-100p" style="font-size: 1.9em; font-family: Titillium-Bold; letter-spacing: 1px;"><img src="<?=$assetsLink?>infinity-loader.svg" style="height: 93px;"><p style="margin-top: -34px; padding-bottom: 15px;">Procesando 🤥...</p></center>');
                },
                success: function (data){ //window.location.hash = '#focusme';
                    $("#syncSpace31").html(data);
                },
                error: function (data){
                    $("#syncSpace31").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
                }
            });
        }
    }

    function datingDiv(opt){
        var opcion=opt.options[opt.selectedIndex].value;
        if (opcion == 1) {
            document.getElementById("datingDiv").innerHTML='<input type="hidden" name"ad_booking" id="ad_booking" value="">';
        } else if (opcion == 2) {
            document.getElementById("datingDiv").innerHTML='<input type="date" name="ad_booking" id="ad_booking" style="border-radius: 15px;background: aliceblue;opacity: .85; font-style: italic;">';
        }
    }

    function fileUploader(syncId, aguita, oh, dato2){
        $("#uploader").on("submit", function(e){
            e.preventDefault();
            var f = $(this);

            var bugLever=document.getElementById("fuckingBug").value;
            if (bugLever == 0) {
                var formData = new FormData(document.getElementById("uploader"));
                $.ajax({
                    url: 'ask.php?aguita='+aguita+'&oh='+oh+'&dato2='+dato2+'&<?=$bedge_cadena?>',
                    type: "post",
                    dataType: "html",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    beforeSend: function () {
                        $("#syncSpace"+syncId).html('<center class="w-100p" style="font-size: 1.9em; font-family: Titillium-Bold; letter-spacing: 1px;"><img src="<?=$assetsLink?>infinity-loader.svg" style="height: 93px;"><p style="margin-top: -34px; padding-bottom: 15px;">Cargando...</p></center>');
                    },
                    success: function (data){ //window.location.hash = '#focusme';
                        $("#syncSpace"+syncId).html(data);
                    },
                    error: function (data){
                        $("#syncSpace"+syncId).html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
                    }
                })
            }

            //.done(function(res){
                //$("#mensaje").html("Respuesta: " + res);
            //});
        });
    }

    function finDeLaWea(pagoMinimo){
        if (checkPayConfig(1, pagoMinimo) == true && checkPayConfig(2, pagoMinimo) == true){
            var ad_what=document.getElementsByName("ad_what")[0].value;
            var ad_element_id=document.getElementsByName("ad_element_id")[0].value;
            var ad_stock_id=document.getElementById("ad_stock_id").value;
            var ad_position=document.getElementsByName("ad_position")[0].value; //este es el radio, hay que hacer la lectura del radio, no sirve el value
            var ad_booking=document.getElementById("ad_booking").value;
            var ad_amount=document.getElementsByName("ad_amount")[0].value;
            var ad_days=document.getElementsByName("ad_days")[0].value;
            if (ad_what == 7) {
                var frase2promo=document.getElementById("frase2promo").value;
            } else{ var frase2promo=null; }

            var ok=true;
        } else { var ok=false; }

        var loading='<hr><center class="w-100p" style="font-size: 1.9em; font-family: Titillium-Bold; letter-spacing: 1px;"><img src="<?=$assetsLink?>infinity-loader.svg" style="height: 93px;"><p style="margin-top: -34px; padding-bottom: 15px;">Procesando información...<br><em style="margin-top: -16px !important;display: block;font-family: Titillium-Light;">(puede tardar un poco)</em></p></center>';
        var errorDv="<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error, verifica tu conexión a internet y vuelve a intentarlo</h3></div></div>";
        var url2Do='send.php?letsDo=1&<?=$bedge_cadena?>';

        if (ok == true) {
            var setDo=document.getElementById("uploadInput").value;

            if (setDo == 1) {
                    var formData = new FormData(document.getElementById("uploader"));
                    formData.append('ad_what', ad_what);
                    formData.append('ad_element_id', ad_element_id);
                    formData.append('ad_stock_id', ad_stock_id);
                    formData.append('ad_position', ad_position);
                    formData.append('ad_booking', ad_booking);
                    formData.append('ad_amount', ad_amount);
                    formData.append('ad_days', ad_days);
                    formData.append('frase2promo', frase2promo);

                    $.ajax({
                        url: 'send.php?letsDo=1&<?=$bedge_cadena?>',
                        type: "POST",
                        dataType: "html",
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        enctype: 'multipart/form-data',
                        beforeSend: function () {
                            $("#syncSpace32").html(loading);
                        },
                        success: function (data){
                            $("#syncSpace32").html(data);
                        },
                        error: function (data){
                            $("#syncSpace32").html(errorDv);
                        }
                    })
            } else{
                $.ajax({
                    type: 'POST',
                    url: url2Do,
                    data: {"ad_what": ad_what, "ad_element_id": ad_element_id, "ad_stock_id": ad_stock_id, "ad_position": ad_position, "ad_booking": ad_booking, "ad_amount": ad_amount, "ad_days": ad_days, "frase2promo": frase2promo},
                    beforeSend: function () {
                        $("#syncSpace32").html(loading);
                    },
                    success: function (data){
                        $("#syncSpace32").html(data);
                    },
                    error: function (data){
                        $("#syncSpace32").html(errorDv);
                    }
                });
            }
        }
    }
</script>
</div>
<!-- FIN DEL CUERPO -->
</div> </div> </body>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>