<?php
$back='<script>history.back(-1);</script>';
if (empty($_GET['thread'])){ echo $back; exit(); }

$here = "messages"; $disableAcHeader=true; $js[1]="zepto"; $modProf=true; $messages=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

$acid=mysqli_real_escape_string($accBD, $acid); //porque no alerta de que no existe si el dashboard le hizo unset al acid???

if (!is_numeric(decode($_GET['thread']))){ echo $back; exit(); }
$id=mysqli_real_escape_string($accBD, htmlspecialchars(decode($_GET['thread'])));
$dat=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT emisor_type, emisor, destinatario, f_envio, asunto, mensajes, emisor_info, intervencion, i_solved FROM msg_center WHERE msg_id='$id'"));

#DETERMINACIÓN DEL ASUNTO DEL MENSAJE
if (empty($dat['asunto'])){ $asunto="Sin asunto"; } else{ $asunto=$dat['asunto']; }
$mensajes=json_decode($dat['mensajes'], true, 512, JSON_BIGINT_AS_STRING);

#DETERMINACIÓN DEL ROL
if (!empty($dat)){
    if ($dat['destinatario'] == $acid){ $me=$acid; $he=$dat['emisor']; $rol="to"; }
    elseif ($dat['emisor_type'] == 1 && $dat['emisor'] == $acid){ $me=$acid; $he=$dat['destinatario']; $rol="from"; }
    else{ echo $back; exit(); }
} else{ echo $back; exit(); }
if ($rol == "to"){ $antirol="from"; } else{ $antirol="to"; }

#OBTENER INFORMACIÓN DE LA PERSONA CON LA QUE SE ESTÁ CONVERSANDO
$emisores=json_decode($dat['emisor_info'], true, 512, JSON_BIGINT_AS_STRING);
if (!empty($emisores)){
    foreach ($emisores as $key => $val){ //key pueden ser "from" o "to"
        $sInfo[$key]['id']=$val['id'];
        $sInfo[$key]['name']=$val['nm'];
        $sInfo[$key]['photo']=$val['ph'];
        $sInfo[$key]['fechaStamp']=$val['fs'];
    }

    if (empty($sInfo[$antirol]['name'])){
        if (isset($sInfo[$antirol]['id']) && $sInfo[$antirol]['id'] == 0){
            $emisorName="Desconocido";
            $emisorFoto=null; $disableProfile=true;
        } elseif (!empty($sInfo[$antirol]['id'])){
            $contraparte=getProfileInfo($sInfo[$antirol]['id'], 1);
            $emisorName=profileShowName($contraparte, null, $sInfo[$antirol]['id']);
            $emisorFoto=$contraparte['profile_image']; $emisorId=$sInfo[$antirol]['id'];

            $emisores[$antirol]['nm']=$emisorName; $emisores[$antirol]['ph']=$contraparte['profile_image'];
            $emisores[$antirol]['fs']=$fecha_actual;
        } elseif (!empty($he)){
            $contraparte=getProfileInfo($he, 1);
            $emisorName=profileShowName($contraparte, null, $he);
            $emisorFoto=$contraparte['profile_image']; $emisorId=$he;

            $emisores[$antirol]['nm']=$emisorName; $emisores[$antirol]['ph']=$contraparte['profile_image'];
            $emisores[$antirol]['fs']=$fecha_actual; $emisores[$antirol]['id']=$he;
        } else{
            $emisorName="Desconocido";
            $emisorFoto=null; $disableProfile=true;
        }
    } else{
        $emisorName=@$sInfo[$antirol]['name']; $emisorFoto=@$sInfo[$antirol]['photo'];
        $emisorId=@$sInfo[$antirol]['id'];
    }
} else{ $emisores=array();
    $contraparte=getProfileInfo($he, 1);
    $emisorName=profileShowName($contraparte, null, $he);
    $emisorFoto=$contraparte['profile_image']; $emisorId=$he;

    $emisores[$antirol]['nm']=$emisorName; $emisores[$antirol]['ph']=$contraparte['profile_image'];
    $emisores[$antirol]['fs']=$fecha_actual; $emisores[$antirol]['id']=$he;
}

//Almacenar en "caché" nombre del usuario "contraparte" para no volver a llamarlo en el espacio de la elevación de mensaje (si aplica)
    $names=array(); if (!empty(@$he)){ $names[$he]=$emisorName; }
?>

<!-- CUERPO -->
<div class="mobile-only"><br><br></div>
<div class="medium-container mob-border0-container">
    <div class="grid-x mob-apply-containerv2">
        <div class="large-10 small-12">
            <h2 style="font-family: Titillium-Bold;line-height: 25px;" class="marg-0"><img src="<?=$assetsLink?>images/envelope-open.svg" style="height: 33px;margin-top: -4px;"> <?=$asunto?></h2>
            <h5>Recibido el <?=date("d/m/Y H:i", strtotime($dat['f_envio']))?>hrs.</h5>
        </div>
        <div class="large-2 small-12 centr-centro-pag">
            <a href="../?<?=$bedge_cadena?>" class="button secondary searcherbtns-formato w-100p marg-0" style="border-radius: 30px;">Volver</a>
        </div>
    </div>

    <div class="small-only"><br></div>

    <div class="medium-container mob-modern-pargin grid-x">
        <div class="large-9 medium-12 small-12">
            <div class="grid-x grid-padding-x dark-bg" style="padding-bottom: 13px; padding-top: 9px; border-top-left-radius: 19px; border-top-right-radius: 19px; opacity: .9;">
                <div class="small-1 centr-centro-pag"><a href="../?<?=$bedge_cadena?>"><img src="<?=$assetsLink?>images/chevron-left-white.svg" style="height: 29px;"></a></div>
                <div class="large-1 small-2 center">
                    <?php if (!isset($disableProfile)){ ?><a href="/profile/?id=<?=encode($emisorId)?>"><?php } ?>
                    <img src="<?=$profileImgRoute.$emisorFoto?>" onerror="this.src='<?=$notImgProfile?>';" class="circulo white-bg" style="width: 63px !important; height: 63px !important; border: solid;">
                    <?php if (!isset($disableProfile)){ ?></a><?php } ?>
                </div>
                <div class="large-7 small-9 cell">
                    <h4 class="marg-0 bold"><?=$emisorName?></h4><?php if (!isset($disableProfile)){ ?>
                    <a href="/profile/?id=<?=encode($emisorId)?>" class="white-font wf-hover cursiva h5">[Ver perfil]</a><?php } else{ echo'<span class="white-font cursiva h5">(Sin información)</span>'; } ?>
                </div>
            </div>
            <div class="overflow-x-pinkStyle" id="msgC1" style="background: linear-gradient(326deg, #1a00acf2, #008cac3b)/*linear-gradient(326deg, #00ac61f2/*#4f2a66, #00ac613b)*//*#a46cc6*/;height: 50vh;display: block;overflow-y: auto; opacity: .9; font-size: 1.14em;"><?php $unreaded=0; $cache4me=0; $cache4he=0;

                require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/formatMensajes.php';
                echo $dd;
                //echo formatMensajes($mensajes, $rol);
            ?></div>
            <form id="msgMaker" class="grid-x dark-bg" style="opacity: .9;">
                <div class="small-10"><textarea name="msgWriter" id="msgWriter" style="margin: 0; box-shadow: 0 0 black; border-bottom-left-radius: 10px;" placeholder="Escribe aquí un mensaje" rows="2" autofocus></textarea></div>
                <button type="button" onclick="sendMessage()" class="small-2 marg-0 button primary centr-centro-pag" style="border-bottom-right-radius: 10px;"><img src="<?=$assetsLink?>images/paper-plane.svg" alt="ENVIAR" style="height: 23px;"></button>
            </form>
            <div class="mobile-only-jblock"><div style="height: 23px;">&nbsp;</div></div>
        </div>
        <div class="large-3 medium-12 small-12 semcell-both centr-centro-pag"><?php
            if ($dat['emisor_type'] == 1 && $dat['destinatario'] != 0){ /*solo si el emisor se conoce (tenemos su id de usuario)*/

                if (!empty($dat['intervencion'])){ //mostrar hilo de la intervención (esto puede servir como respaldo en caso de acusaciones judiciales, entre otras cosas)
                    $intv=json_decode($dat['intervencion'], true, 512, JSON_BIGINT_AS_STRING);?>


                    <div class="overflow-x-pinkStyle" id="epa" style="background: #0dbaa5c7;border-radius: 15px;padding: 7px; width: 100%;height: 50vh;display: block;overflow-y: auto; opacity: .9;"><?php $elevationScroll=true; ?>
                        <div id="el1">
                            <center>
                                <p style="line-height: 41px;font-size: 1.55em;margin-bottom: 0; font-family: Titillium-Bold;">Intervención de Walk</p>
                            </center><hr style="margin-top: 0;">

                            <div style="margin-bottom: 14px;">
                                <p style="margin: 0; margin-left: 4px;"><b style="font-family: 'Titillium-Bold';color: darkblue;font-size: 1.1em;">Walk 👽</b> · <em><?=date("d-m-Y", strtotime($intv[0]['dt']))?> a las <?=date("H:i", strtotime($intv[0]['dt']))?>hrs.</em></p>
                                <p style="background: royalblue; border-radius: 7px; padding: 4px 9px; font-size: 1.15em; border-top-left-radius: 1px;">Se ha elevado el mensaje</p>
                            </div><?php

                            unset($intv[0]);
                            foreach ($intv as $intvKey => $intvMov){ $u=$intvMov['u'];
                                if ($u == $acid) {
                                    $names[$u]="Yo";
                                } else{
                                    if (!isset($names[$u])){ $names[$u]=directProfileName($u); }
                                } echo'
                                <div style="margin-bottom: 14px;">
                                    <p style="margin: 0; margin-left: 4px;"><b style="font-family: Titillium-Bold;color: darkblue;font-size: 1.1em;">'.$names[$u].'</b> · <em>'.date("d-m-Y", strtotime($intvMov['dt'])).' a las '.date("H:i", strtotime($intvMov['dt'])).'hrs.</em></p>
                                    <p style="background: royalblue; border-radius: 7px; padding: 4px 9px; font-size: 1.15em; border-top-left-radius: 1px;">'.nl2br(trim($intvMov['mg'])).'</p>
                                </div>';
                            }
                    ?></div><?php

                    if ($dat['i_solved'] == 0){ /*Solo si no se ha cerrado la intervención*/ echo'
                        <form id="intervMessenger" class="grid-x w-100p" style="opacity: .9; margin-top: 45px/*77px*/;">
                            <div class="small-10"><textarea name="msgWriter" id="intvNewMSG" style="margin: 0; box-shadow: 0 0 black; border-bottom-left-radius: 10px; border-top-left-radius: 10px;" placeholder="Escribe aquí una respuesta" rows="1"></textarea></div>
                            <button type="button" onclick="responderIntv()" class="small-2 marg-0 button primary centr-centro-pag" style="border-bottom-right-radius: 10px; border-top-right-radius: 10px;"><img src="'.$assetsLink.'images/paper-plane.svg" alt="ENVIAR" style="height: 23px;"></button>
                        </form>'; $enableIntvSend=true;
                    } ?>

                </div><?php

                } else { ?>
                    <div style="background: #0dbaa5c7;border-radius: 15px;padding: 7px;">
                        <div id="wa">
                            <center>
                                <p style="line-height: 41px;font-size: 1.36em;margin-bottom: 0;">¿Algún problema<!--inconveniente con este asunto-->?</p>
                                <p class="marg-0" style="font-size: 1.5em;font-weight: bold;margin-top: -12px !important;">¡Elevemos la discución!</p>
                            </center>
                            <center style="font-size: 1.11em;">Al elevarlo, Walk Intervendrá para llegar a una solución.</center><!--Si elevas el mensaje, nosotros intervendremos en base a los mensajes y antecedentes adicionales para llegar a una solución en común.-->
                            <center style="margin-top: 15px;"><a onclick="showFormScale()" class="button primary" style="margin-bottom: 7.7px;background: mediumpurple;color: cornsilk;border-radius: 13px;font-weight: bold;font-style: italic;">&nbsp;ELEVAR EL TEMA&nbsp;</a></center>
                            <div id="formEscalarHilo" style="display: none;">
                                <hr>
                                <p class="marg-0" style="font-size: 1.1em;text-align: center;font-weight: bold;line-height: 26px;letter-spacing: .5px;">¡Ok!, por favor explíca con la mayor claridad posible el <u>problema</u> y qué <u>solución</u> propones.</p><center><em>(Considera que tomamos en cuenta la versión de ambas partes)</em></center><br>
                                <form id="acusador" method="post">
                                    <select name="urgencia" class="marg-0" style="border-top-left-radius: 19px;border-top-right-radius: 19px;">
                                        <option value="0">No es urgente</option>
                                        <option value="1">Medianamente urgente</option>
                                        <option value="2">Muy Urgente</option>
                                    </select>
                                    <textarea name="elevatorpitch" id="elevatorpitch" class="marg-0" placeholder="Escribe aquí todos los argumentos..." rows="3" required></textarea>
                                    <button type="button" onclick="popcorn()" style="background: aliceblue;width: 100%;border-bottom-right-radius: 19px;border-bottom-left-radius: 19px;height: 34px;margin-bottom: 6px;cursor: pointer;">CONFIRMAR</button>
                                </form>
                            </div>
                        </div>
                        <div id="cine"></div>
                        <script>
                            function showFormScale(){
                                document.getElementById("formEscalarHilo").removeAttribute("style");
                            }
                        </script>
                    </div><?php
                }

            } ?>
        </div>
    </div>
</div>
<!-- FIN DEL CUERPO -->
</body><div id="portAgency"></div>
<script>
    var element=document.getElementById("msgC1");
    element.scrollTop = element.scrollHeight;<?php

    if (isset($elevationScroll)){ ?>
        var epa=document.getElementById("epa");
        epa.scrollTop = epa.scrollHeight;<?php
    } ?>

    var counter=0; function sendMessage(){
        var msg=document.getElementById("msgWriter").value;
        if (msg == null || msg == undefined || msg == ""){ } else{
            counter++;
            $.ajax({
                type: 'POST', 
                url: 'send.php?code=<?=urlencode(base64_encode(encode($_GET['thread'].";".$rol)))?>&id='+counter,
                data: $('#msgMaker').serialize(),
                beforeSend: function () {
                    var div = document.createElement('div');
                    div.setAttribute('class', 'msg-from-container'); div.setAttribute('id', "msg"+counter);
                    div.innerHTML = '<span class="msg-from-message">Enviando mensaje...</span>';
                    document.getElementById('msgC1').appendChild(div);
                    element.scrollTop = element.scrollHeight;
                },
                success: function (data){
                    $("#portAgency").html(data);
                },
                error: function (data){
                    document.getElementById("msg"+counter).innerHTML='<span class="msg-from-message red-bg">Error al enviar el mensaje</span>';
                }
            });
        }
    } <?php
    if (isset($enableIntvSend)) { ?>
        var counterr=0; function responderIntv(){
            var msg=document.getElementById("intvNewMSG").value;
            if (msg == null || msg == undefined || msg == ""){ } else{ counterr++;
                $.ajax({
                    type: 'POST', 
                    url: 'responderHilo.php?thread=<?=$_GET['thread']?>&id='+counterr,
                    data: { "reply": msg },
                    beforeSend: function () {
                        var div = document.createElement('div');
                        div.setAttribute('class', 'msg-from-container');
                        div.setAttribute('id', "msgIntv"+counterr);
                        div.setAttribute("style", "margin: 0 !important;");
                        div.innerHTML = '<span class="msg-from-message">Enviando mensaje...</span>';
                        document.getElementById('el1').appendChild(div);
                        element.scrollTop = element.scrollHeight;
                    },
                    success: function (data){
                        $("#portAgency").html(data);
                    },
                    error: function (data){
                        document.getElementById("msgIntv"+counterr).innerHTML='<span class="msg-from-message red-bg">Error al enviar el mensaje</span>';
                    }
                });
            }
        }  <?php
    } ?>
</script>
<script>
    function popcorn() {
        var msg=document.getElementById("elevatorpitch").value; var no=0;
        if (msg == null || msg == undefined || msg == ""){ alert("Escribe los argumentos que quieres enviar para continuar."); no=1; }

        if (no == 0) {
            $.ajax({
                type: 'POST',
                url: 'elevarHilo.php?z=<?=htmlspecialchars($_GET['thread'])?>&<?=$bedge_cadena?>',
                data: $('#acusador').serialize(),
                beforeSend: function () {
                    $("#cine").html('<hr><center class="w-100p" style="font-size: 1.6em; font-family: Titillium-Bold; letter-spacing: 1px;"><img src="<?=$assetsLink?>infinity-loader.svg" style="height: 93px;"><p style="margin-top: -34px; padding-bottom: 15px;">Elevando mensaje...</p></center>');
                },
                success: function (data){
                    $("#cine").html(data);
                },
                error: function (data){
                    $("#cine").html("<hr><div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ocurrió un error de conexión a internet, vuelve a intentarlo</h3></div></div>");
                }
            });
        }
    }
</script><?php
$jsonPack=mysqli_real_escape_string($accBD, json_encode($mensajes));
$emisores=mysqli_real_escape_string($accBD, json_encode($emisores));
mysqli_query($accBD, "UPDATE msg_center SET mensajes='$jsonPack', emisor_info='$emisores' WHERE msg_id='$id'"); unset($jsonPack);


#CACHÉ DE AMBAS PARTES
$he=mysqli_real_escape_string($accBD, $he); $me=mysqli_real_escape_string($accBD, $me);
$accBD->autocommit(false);

//$sandia=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cache FROM accounts WHERE wid='$he' FOR UPDATE"));
//$cacheHe=json_decode($sandia['cache'], true, 512, JSON_BIGINT_AS_STRING); unset($sandia);

$sandia=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cache FROM accounts WHERE wid='$me' FOR UPDATE"));
$cacheMe=json_decode($sandia['cache'], true, 512, JSON_BIGINT_AS_STRING); unset($sandia);

//echo @$cache4me."-".@$cache4he."(".$me."-".$he.")".$rol;
if (!empty($cacheMe['msgC'])){ $cacheMe['msgC']-=@$cache4me; }
else{ $cacheMe['msgC']=0; }
if ($cacheMe['msgC'] < 0){ $cacheMe['msgC']=0; }

//if (!empty($cacheHe['msgC'])){ $cacheHe['msgC']-=@$cache4he; }
//else{ $cacheHe['msgC']=0; }
//if ($cacheHe['msgC'] < 0){ $cacheHe['msgC']=0; }

if ($rol == "to"){  }

$jsonMe=mysqli_real_escape_string($accBD, json_encode($cacheMe));
//$jsonHe=mysqli_real_escape_string($accBD, json_encode($cacheHe));
mysqli_query($accBD, "UPDATE accounts SET cache='$jsonMe' WHERE wid='$me'");
//mysqli_query($accBD, "UPDATE accounts SET cache='$jsonHe' WHERE wid='$he'");

mysqli_commit($accBD); $accBD->autocommit(true);

$disableCartBtn=true; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>