<?php
if (empty(@$_GET['wk']) OR empty(@$_GET['id'])){ exit(); }
$here = "network"; $var = "net-wk-pstlacs-pstl";
$extract_get = 0; $extract_post = 0; $extract_order="core"; $js[1]="zepto";
$modulo[1] = "analytics"; $modulo[2] = "security"; $modulo[3] = "accounts";
$modulo[5] = "dates"; $modulo[6] = "zonas"; $modulo[7] = "trabajos"; $modulo[8] = "profiles";
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

$id = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['id'])));
$wk = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['wk'])));
$thisWork=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT cargo, empleador, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato, salario, postulantes FROM trabajos WHERE tid='$wk'"));

if (empty($thisWork)){ exit('<script>alert("Ha ocurrido un error al cargar los datos de la publicación seleccionada."); window.history.back(-1);</script>'); }
$myAcid=accId_BP(@$_GET['bus'], @$_GET['bridge']);
if ($thisWork['empleador'] != $myAcid){ exit('<script>alert("No tienes permiso para interactuar."); window.history.back(-1);</script>'); }

$postulantes=json_decode($thisWork['postulantes'], true, 512, JSON_BIGINT_AS_STRING);
if (!empty($postulantes)){
    $ok=false;
    foreach ($postulantes as $key => $postulante){
        if ($postulante['id'] == $id){
            $ok=true; break;
        }
    }

    if ($ok == true){
        
    } else{
        echo'<script>alert("No se encuentra el postulante seleccionado."); window.history.back(-1);</script>;';
        exit();
    }
} else{
    echo'<script>alert("La oferta de trabajo seleccionada no tiene postulantes."); window.history.back(-1);</script>;';
    exit();
}

require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php'; ?>
<div class="medium-container">
    <a onclick="window.history.back(-1);" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: -5px;">« Volver atrás</a>
    <h1>Detalles de la Postulación</h1>
    <div class="grid-x grid-padding-x">
        <div class="large-6 small-12 cell">
            <h4 class="title">Información General</h4>
            <div class="grid-x" style="margin-bottom: 10px;">
                <div class="large-6 small-12 bold">Número de Postulante</div>
                <div class="large-6 small-12"><?=$key?></div>
                
                <div class="large-6 small-12 bold">Fecha de Postulación</div>
                <div class="large-6 small-12"><?=date("d-m-Y", strtotime($postulante['fp']))?></div>
                
                <div class="large-6 small-12 bold">Estado</div>
                <div class="large-6 small-12"><?=$postulacionEstado[$postulante['st']]?></div>
            </div>
            
            <h4 class="title">Cargo al que Postula</h4>
            <div style="margin-top: -55px !important;">
                <?=jobParser($thisWork, "directNoSeller", decode($_GET['wk']), null, false)?>
            </div><?php
            
            if (!empty($detalles['mensaje_postulante'])) {
                echo'<h4 class="title">Información Adicional</h4>
                <div class="grid-x" style="margin-bottom: 10px;">
                    <div class="large-6 small-12">Mensaje del Postulante</div>
                    <div class="large-6 small-12">' . nl2br($detalles['mensaje_postulante']) . '</div>
                </div>';
            } ?>
        </div>

        <div class="large-6 small-12 cell">
            <h4 class="title">Sobre el Postulante</h4><?php $base=getProfileInfo(decode($_GET['id']), -1); echo'
            <div class="grid-x">
                <div class="large-4 small-12 centr-centro-pag">
                    <img class="sellBox-imgOverview" src="'.profileImg($base).'">
                </div>
                <div class="large-8 small-12" style="padding-left: 10px;">
                    <h4 class="bold marg-0"><a target="_blank" href="/profile/?id='.$_GET['id'].'" class="white-font wf-hover">'.getName(decode($_GET['id']), null).'</a></h4>

                    <div class="grid-x" style="margin-bottom: 10px; margin-top: -7px;">
                        <div class="large-6 small-12 mob-cell-0 mob-marg-bottom-10px" style="padding: 7px; padding-left: 0 !important;">
                            <a onclick="confirmar(true)" class="button primary w-100p bold-hover marg-0" style="padding: 9px 2px;background: #c000ff;"><img src="'.$assetsLink.'images/check.svg" style="height: 19px;margin-top: -4px;"> &nbsp;CONTRATAR</a>
                        </div>
                        <div class="large-6 small-12 mob-cell-0" style="padding: 7px; padding-right: 0 !important;">
                            <a onclick="confirmar(false)" class="button primary w-100p bold-hover marg-0" style="padding: 9px 2px;background: #c000ff;"><img src="'.$assetsLink.'images/times.svg" style="height: 19px;margin-top: -4px;"> &nbsp;RECHAZAR</a>
                        </div>
                    </div>
                    <a onclick="entrevistar()" class="button secondary w-100p bold-hover" style="margin-bottom: 10px; padding: 7px 2px;">Agendar Entrevista</a>
                    <a onclick="mensajear()" class="button secondary w-100p bold-hover marg-0" style="margin-bottom: 10px; padding: 7px 2px;">Contactar</a>
                </div>';
                $dats=json_decode($base['dats'], true, 512, JSON_BIGINT_AS_STRING);
                if (!empty($dats['cf'])){
                     echo'<div class="large-6 small-12" style="padding: 7px; margin-top: 9px;"><a href="'.$curriculum_dir.$dats['cf'].'" class="button warning w-100p marg-0 bold-hover" style="font-size: .95em;"><img src="'.$assetsLink.'images/file-pdf.svg" style="height: 19px; margin-top: -4px;"> &nbsp;Ver Curriculum</a></div>';
                     $nextSize="large-6 small-12";
                } else{ $nextSize="small-12"; } echo'
                
                <div class="'.$nextSize.'" style="padding: 7px; margin-top: 9px;"><a target="_blank" href="/profile/?id='.$_GET['id'].'" style="font-size: .95em;" class="button warning w-100p marg-0 bold-hover"><img src="'.$assetsLink.'images/project-diagram-dark.svg" style="height: 19px; margin-top: -3px;"> &nbsp;Ver Perfil en Walk</a></div>
            </div>'; ?>

            <div id="confirmation" class="invisible">
                <div class="step-alignment">
                    <div class="grid-x grid-padding-x w-100p">
                        <div class="large-9 medium-12 small-12 cell">
                            <span class="stp-title">CONFIRMA TU DECISIÓN</span>
                            <span class="stp-description">Una vez que confirmes, el anuncio de empleo dejará de estar disponible, y, la persona que hayas elegido figurará como tu empleado.</span>
                        </div>
                        <div class="large-3 medium-12 small-12 cell centr-centro-pag">
                            <div class="mobile-only"><br><br><br></div>
                            <input type="submit" class="button secondary searcherbtns-formato w-100p" style="border-radius: 30px; margin-bottom: 0px; font-family: Titillium-Light;" value="CONFIRMAR">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div></div></body>
<script>
    function sendMsg(){
        $.ajax({
            type: 'POST', 
            url: 'sendMessage.php?wk=<?=urlencode($_GET['wk'])?>&id=<?=urlencode($_GET['id'])?>&mr=<?=urlencode($_GET['id'])?>&<?=$bedge_cadena?>',
            data: $('#msgForm').serialize(),
            beforeSend: function () {
                window.location.hash = '#sending';
            },
            success: function (data){
                $("#nepal").html(data);
                window.location.hash = '#';
            },
            error: function (data){ //window.history.back(1);
                alert("Ha ocurrido un error de conexión al intentar enviar el mensaje 😭. Por favor intenta nuevamente más tarde.");
                window.location.hash = '#';
            }
        });
    }

    function confirmar(decision){
        if (decision == true) {
            cc=confirm("Una vez que confirmes la contratación. el anuncio de empleo dejará de estar en circulación, y, la persona que hayas elegido figurará como tu empleado (internamente).\n\n¿Confirmar contratación?");

            if (cc == true) {
                multivacante=confirm("¿Esta era la última vacante del puesto?");
                if (multivacante == true){
                    notifConf=confirm("¿Quieres que notificaremos al resto de los postulantes que el puesto ya no está disponible?");
                } else{
                    var notifConf=false;
                }
                

                $.ajax({
                    type: 'POST', 
                    url: 'confirmacion.php?wk=<?=urlencode($_GET['wk'])?>&id=<?=urlencode($_GET['id'])?>&dc=1&<?=$bedge_cadena?>&ntf='+notifConf,
                    data: null,
                    beforeSend: function () {
                        window.location.hash = '#contratando';
                    },
                    success: function (data){
                        $("#nepal").html(data);
                        window.location.hash = '#';
                    },
                    error: function (data){ //window.history.back(1);
                        alert("Ha ocurrido un error de conexión 😭. Por favor intenta nuevamente más tarde.");
                        window.location.hash = '#';
                    }
                });
            }
        } else {
            cc=confirm("Notificaremos al postulante que no fue seleccionado para el puesto.\n\n¿Confirmar decisión?");

            if (cc == true) {
                $.ajax({
                    type: 'POST', 
                    url: 'confirmacion.php?wk=<?=urlencode($_GET['wk'])?>&id=<?=urlencode($_GET['id'])?>&dc=0&<?=$bedge_cadena?>',
                    data: null,
                    beforeSend: function () {
                        window.location.hash = '#rechazando';
                    },
                    success: function (data){
                        $("#nepal").html(data);
                        window.location.hash = '#';
                    },
                    error: function (data){ //window.history.back(1);
                        alert("Ha ocurrido un error de conexión 😭. Por favor intenta nuevamente más tarde.");
                        window.location.hash = '#';
                    }
                });
            }
        }
    }

    function entrevistar(){
        document.getElementById("msgTT").innerHTML="AGENDAR ENTREVISTA";
        document.getElementById("msgSUB").innerHTML="Indica a continuación los detalles";

        window.location.hash="#sendMessage";
    }

    function mensajear(){
        document.getElementById("msgTT").innerHTML="ENVIAR UN MENSAJE AL POSTULANTE";
        document.getElementById("msgSUB").innerHTML="¿Qué le quieres decir?";

        window.location.hash="#sendMessage";
    }

    function contactForDetails(){
        document.getElementById("msgTT").innerHTML="COORDINAR DETALLES";
        document.getElementById("msgSUB").innerHTML="Acabamos de enviarle una notificación de que fue seleccionado para el puesto, ahora escríbele un mensaje para coordinar";

        window.location.hash="#sendMessage";
    }
</script>
<div id="nepal"></div>

<div class="modal" style="top: 0 !important;" id="contratando">
    <div class="centr-centro-pag">
        <span style="font-family: Titillium-Bold; position: absolute; font-size: 2em;">CONTRATANDO...</span>
        <img src="<?=$assetsLink?>loading.svg" style="width: 30vw;">
    </div>
</div>
<div class="modal" style="top: 0 !important;" id="rechazando">
    <div class="centr-centro-pag">
        <span style="font-family: Titillium-Bold; position: absolute; font-size: 2em;">RECHAZANDO...</span>
        <img src="<?=$assetsLink?>loading.svg" style="width: 30vw;">
    </div>
</div>

<div class="modal" style="top: 0 !important;" id="sending">
    <div class="centr-centro-pag">
        <span style="font-family: Titillium-Bold; position: absolute; font-size: 2em;">ENVIANDO MENSAJE...</span>
        <img src="<?=$assetsLink?>loading.svg" style="width: 30vw;">
    </div>
</div>
<div class="modal modal-centr-centro-pag" style="top: 0 !important;background: rgb(0 8 107 / 81%) !important;" id="sendMessage">
    <div class="content" style="justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; max-height: unset !important; margin-top: 110px;">
        <div class="overflow-x-pinkStyle" style="/* overflow: auto; */height: 100%;">
            <span id="msgTT" style="font-size: 2em; font-family: Titillium-Bold; line-height: 30px; margin-bottom: 15px; display: block;"></span>

            <form id="msgForm" method="post" enctype="multipart/form-data">
                <label id="msgSUB" for="mensaje" class="displayBlock bold" style="font-size: 1.4em;"></label>
                <textarea id="mensaje" name="mensaje" placeholder="Escribe aquí el mensaje" required="" rows="6"></textarea>

                <div class="grid-x grid-padding-x" style="margin-top: 40px !important;">
                    <div class="large-8 small-12 cell">
                        <button onclick="sendMsg()" type="button" class="button primary w-100p" style="font-size: 1.19em; font-family: Titillium-Bold; border: solid 4px; border-radius: 60px;"><img src="<?=$assetsLink?>images/rss.svg" style="height: 17px;margin-top: -7px;"> &nbsp;ENVIAR MENSAJE</button>
                    </div>
                    <div class="large-4 small-12 cell">
                        <a href="#" class="button secondary w-100p" style="font-size: 1.19em; font-family: Titillium-Bold; border: solid 4px; border-radius: 60px;">CANCELAR</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>