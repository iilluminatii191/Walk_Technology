<?php if (empty($_GET['s']) OR empty($_GET['rq']) OR !is_numeric($_GET['rq'])){ exit("<script>window.location='../?err=violation';</script>"); } $minifier=1; $messages=true;
$here = "request-detail"; $ordetailMode=1; $useOrdersDB=1; $transactions=1; $modProf=1; $js[1]="zepto";
$bsP1='background: linear-gradient(rgb(0 21 64 / 0%), rgb(0 0 0 / 20%)), url(';
$bsP2='images/order-bg.jpg';
$bsP3=');background-size: cover;background-repeat: no-repeat;background-attachment: fixed !important;background-position: center;';
$bodyStyle="imageFix"; //$title="Pedido ".htmlspecialchars($_GET['od']);
//linear-gradient(rgba(24, 6, 46,0),rgba(24, 6, 46,0)), url('.$assetsLink.'images/33164.jpg)
//linear-gradient(rgb(0 2 117 / 40%), rgb(0 0 0 / 20%)), url(https://image.freepik.com/free-photo/night-alps-starry-sky-moonlight-background_107467-1424.jpg)
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php'; $acc=mysqli_real_escape_string($ordersBD, $acid);
//if (empty(decode(decode($_GET['od'])))){ exit("Acceso inválido"); } //cod
$rq=mysqli_real_escape_string($ordersBD, htmlspecialchars($_GET['rq']));
$tp=mysqli_real_escape_string($ordersBD, htmlspecialchars($_GET['d'])); $tp++;

#DECLARAR ESTADOS
    require "conejo_blanco.php";

#DECLARAR FUNCIÓN itemGlosa
    $cart=array(); require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/cartCore.php';

#OBTENER PEDIDO
$r=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT customer, seller, seller_name, estado, content, valores, message_link, files, submit_date FROM requests WHERE req_id='$rq' AND tipo='$tp'"));
if (empty($r)){ exit("<script>window.location='../?msg=Lo sentimos, ha ocurrido un error interno.&".$bedge_cadena."';</script>"); }
$content=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING);

if ($tp == 2){ $nm="COTIZACIÓN"; } else{ $nm="NEGOCIACIÓN"; }

#COTEJAR PARTICIPACIÓN EN EL PEDIDO (SEGÚN EL PTO. DE VISTA REQUERIDO)
if ($_GET['s'] == "s"){ //lado vendedor (sALES)
    if ($r['seller'] != $acc){
        exit("<script>window.location='../?err=violation&".$bedge_cadena."';</script>");
    } $s=1;
} elseif ($_GET['s'] == "c"){ //lado Cliente
    if ($r['customer'] != $acc){ exit("<script>window.location='../?".$bedge_cadena."';</script>"); }
    $s=0;
} else{ exit("<script>window.location='../?err=violation&".$bedge_cadena."';</script>"); } ?>
<style>input[type=radio]:checked + label, input[type=checkbox]:checked + label, .selector:active, .selected{ background-color: #9a00bf; }
input[type=radio]:checked + label.specialHover, input[type=checkbox]:checked + label.specialHover{ background-color: #6f08ff;/*#6500f2*/ }
input[type=radio]:checked + label.darkHover, input[type=checkbox]:checked + label.darkHover{ background-color: #42019e; }
h6{ margin: 0 !important; }

.mix8-bg{ background: linear-gradient(120deg, #0035d6c9, #0c0072e0); } /*linear-gradient(90deg, #430fffa6, #7e00edbf)*/
</style><?php

if (@$_GET['iframe'] == "board"){ $styleFixer_Board=" style='margin-top: 0; padding-top: 0;'"; }

?><div class="container mob-apply-containerv2"<?=@$styleFixer_Board?>>
    <div class="fi-type mix9-inv-bg white-font" style="margin-bottom:12px; font-size: 1.7em; border-radius: 1px;"><?=reqStatus($r['estado'])?></div>
    <div class="shadow mix8-bg white-font" style="padding: 17px; opacity: .95; border-radius: 1px;">

        <h1 style="font-family: GlacialIndifference-Regular;"><b><?=$nm?></b> <em>#<?=$rq?></em></h1>
        <hr style="margin-top: 4px;">

        <div class="grid-x">
            <div class="large-3 small-12 cell border-leftside-ocDetail" style="padding-right: 14px;">
                <label><b>Fecha de la Solicitud:</b></label>
                <?=date("d-m-Y H:i", strtotime($r['submit_date']))?>hrs.<br><br>

                <!--<a href="" class="button secondary w-100p" style="padding: 9px;font-size: 1.09em;border-radius: 20px;font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/pen-dark.svg" style="height: 23px; margin-top: -4px;">&nbsp; EDITAR PEDIDO</a>-->
                <?php if ($s == true OR $tp == 2){ echo'
                    <a href="#gallinaHen" class="button secondary w-100p white-font" style="padding: 9px; font-size: 1.09em; border-radius: 20px; font-family: Titillium-Bold; background: #ff0075;"><img src="'.$assetsLink.'images/asterisk.svg" style="height: 23px; margin-top: -4px;">&nbsp; GENERAR PEDIDO</a>';
                } // && $r['estado'] < 2

                echo'<a href="#upload" class="button secondary w-100p white-font" style="padding: 9px; font-size: 1.09em; border-radius: 20px; font-family: Titillium-Bold; background-color: #370182;"><img src="'.$assetsLink.'images/file-upload.svg" style="height: 23px; margin-top: -4px;">&nbsp; ADJUNTAR ARCHIVOS</a>';

                $adjuntos=json_decode($r['files'], true, 512, JSON_BIGINT_AS_STRING);
                if (!empty($adjuntos)){ echo'
                    <h3 style="border-bottom: 2px solid #fefaff; line-height: 33px; font-family: Titillium-Bold;"><b>Archivos Adjuntos</b></h3>
                    <div class="grid-x grid-padding-x" style="margin-bottom: 10px;">';
                    foreach ($adjuntos as $key => $dat){ $delete=false;
                        if ($s == true){ //vista vendedor
                            if (isset($dat['s'])){
                                if ($dat['s'] != $acc){ continue; } //si el vendedor que subió el archivo no corresponde al que está accediendo ahora, saltar el archivo
                                $delete=true;
                            } //si no tiene dat['s'] lo subió el cliente, por lo que sí puede ver el archivo (en algún futuro: elegir que vendedor puede ver el archivo)
                        } elseif ($s == false){ //vista cliente
                            if (!isset($dat['s'])){ $delete=true; }
                             //solo puede borrar los archivos subidos como cliente
                        } else{ continue; }

                        $link=$reqAttchs_dir.$dat['file']; echo'
                        <div class="small-3 centr-centro-pag" style="margin-bottom: 10px;">
                            <a href="'.$link.'" target="_blank"><img src="'.$assetsLink.'images/file.svg" style="height: 40px;"></a>
                        </div>
                        <div class="small-9">
                            <p class="bold marg-0" style="font-size: 1.15em; line-height: 20px;">
                               <a href="'.$link.'" target="_blank" class="white-font">'.@$dat['sourceNm'].'</a>
                            </p>
                            <a href="'.$link.'" target="_blank" class="white-font wf-hover cursiva" style="display: inline-block;">Descargar</a>';

                            if ($delete == true){ echo'
                                &nbsp; / &nbsp;
                                <a href="gold.php?action=deleteFile&id='.$od.'&v1='.$_GET['s'].'&kill='.($key+111).'&'.$bedge_cadena.'" target="_blank" class="white-font wf-hover cursiva" style="display: inline-block;">Eliminar</a>';
                            } echo'
                        </div>';
                    } echo'
                    </div>';
                }
            ?></div>
            <div class="large-9 small-12 desk-cell" style="padding: 10px;"><?php
                if ($s == true){ ?>
                    <div style="padding: 14px;background:#ff00af;margin-bottom: 17px;border-radius: 14px;">
                        <span style="font-family: Titillium-Bold;font-size: 1.19em;">RECUERDA:</span>
                        <ul style="line-height: 23px;">
                            <li>Puedes modificar los valores tantas veces como quieras.</li>
                            <li>Cada vez que guardas cambios, <b>enviamos una notificación al cliente</b> con los nuevos valores.</li>
                            <li><b>Puedes comunicarte mediante mensajería interna</b> con el cliente si es necesario.</li>
                            <li>Si el cliente está conforme con los precios, <b>puedes convertir la solicitud en un pedido</b> (el cliente también podrá hacerlo si lo desea).</li>
                            <li><b>Es importante informar al cliente sobre posibles gastos de envío</b><!-- (puedes usar el sistema de)-->.</li>
                            <li><b>Las cantidades no deben tener punto (.) ni coma (,) si son números enteros</b> <em>(1, 2, 3, etc.)</em>. Si la cantidad es decimal, puedes usar punto o coma.</li>
                        </ul>
                    </div><?php
                }

                $cc=1; $seller=$r['seller'];
                function icoLoc($ico){ global $assetsLink; return $assetsLink.'images/'.$ico.'.svg'; }

                $snm=$r['seller_name'];
                if (empty($snm)){ $snm=mb_strtoupper(directProfileName($seller)); } ?>

                <div class="h4" style="font-family: Titillium-Regular; letter-spacing: .2px; padding: .5px 15px; border-top-left-radius: 11px; border-top-right-radius: 11px; margin-bottom: 0; width: fit-content; z-index: 999; /*position: relative;*/ background: #f1004d; border-bottom-right-radius: 9px;"><a target="_blank" href="/profile/?id=<?=encode($seller)?>" class="white-font wf-hover"><?=$snm?></a></div>

                <div class="dark-bg" style="border-top-right-radius: 11px; border-bottom-right-radius: 11px; border-bottom-left-radius: 11px;">
                    <form id="reqData" onkeypress="return pulsar(event)" style="padding: 15px;"><?php

                        foreach ($content as $key => $cont){ echo'
                            <div class="acordeon change-Scrolldown" style="margin-bottom: 10px;">
                                <input type="checkbox" name="items" id="it'.$key.'-seller'.$cc.'">
                                <label for="it'.$key.'-seller'.$cc.'" class="acordeon-titulo specialHover marg-0" style="padding: 0 !important; border-radius: 7px;">
                                    <div class="grid-x grid-padding-x">
                                        <div class="medium-2 small-3 cell centr-centro-pag"><img src="'.imageSrcMaker($cont['cont']['itmType'], $cont['cont']['itmImag']).'" style="border-radius: 5px; max-height: 60px; max-width: 100%;" alt="IMG" onerror="this.src=\''.$errImg_link.'\';"></div>
                                        <div class="large-8 medium-7 small-9" style="padding: .9375rem 0;">
                                            <a href="'.linkMaker($cont['cont']['itmType'], $cont['cont']['itmNumb']).'" target="_blank" class="white-font wf-hover"><span class="ellipsis-break" style="display: block; line-height: 19px; font-size: 1.3em;font-family: Titillium-Bold;">'.mb_strtoupper($cont['cont']['itmName']).'</span></a>';
                                            $valores=json_decode($r['valores'], true, 512, JSON_BIGINT_AS_STRING);
                                            if (!empty(@$valores[$key]) OR isset($cont['cont']['dealPrice']) OR isset($cont['cont']['unitPri'])){ $cant=null;
                                                if (!empty(@$valores[$key])){
                                                    $precio=$valores[$key]['p'];
                                                    $cant=$valores[$key]['c'];
                                                } else{
                                                    if (isset($cont['cont']['dealPrice'])){
                                                       $precio=$cont['cont']['dealPrice'];
                                                    } else{ $precio=$cont['cont']['unitPri']; }
                                                    $cant=@$cont['cont']['quantit'];
                                                }

                                                if (!empty($cant)){
                                                    $pc[$key]=$cant;
                                                    $cant=" x ".$cant." = $".number_format(($precio*$cant), 0, ',', '.');
                                                } $pv[$key]='

                                                <b>Último Valor:</b> <span class="green" id="status'.$key.'">$'.number_format($precio, 0, ',', '.').$cant.'</span>';
                                            } else{
                                                if ($s == true) {
                                                    $pv[$key]='<span class="green cursiva">Registrar valores</span>';
                                                } else{
                                                    $pv[$key]='<span class="green cursiva">Sin valores todavía</span>';
                                                }
                                            } echo $pv[$key].'
                                        </div>
                                        <div class="large-2 medium-3 small-12 cell small-centr-centro-pag" style="display: flex; justify-content: flex-end; align-items: center;">
                                            <div>
                                                <!--<span style="float: right; margin-left: 5px;">Ver Detalle</span>-->
                                                <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                                            </div>
                                        </div>
                                    </div>
                                </label>

                                <div class="acordeon-content grid-x grid-padding-x">';
                                    if ($s == false){
                                        if ($tp == 2){
                                            $dtSize="small-12"; $disableOpts=true;
                                        } else{
                                            $dtSize="large-4 medium-5 small-12"; $disableOpts=false;
                                        }
                                    } else{
                                        $dtSize="large-4 medium-5 small-12"; $disableOpts=false;
                                    } echo'
                                    <div class="'.$dtSize.'">
                                        <fieldset style="border: solid;">
                                            <legend style="font-size: 1.23em; padding: 0 3px; margin: 0; font-family: Titillium-Bold;">Detalles</legend>

                                            <ul class="marg-0" style="list-style: none !important;">';
                                                if (isset($cont['cont']['dealPrice'])){
                                                    echo'<li><b>Oferta inicial:</b> $'.number_format($cont['cont']['dealPrice'], 0, ',', '.').'</li>';
                                                }
                                                itemGlosa($cont['cont']); echo'
                                            </ul>
                                        </fieldset>
                                    </div>';

                                    if ($disableOpts == false){ echo'
                                        <div class="large-8 medium-7 small-12 cell small-cell-0">
                                            <fieldset style="border: solid;">
                                                <legend style="font-size: 1.23em; padding: 0 3px; margin: 0; font-family: Titillium-Bold;"><img src="'.$assetsLink.'images/cog.svg" style="height: 27px;">&nbsp; Opciones</legend>
                                                <div class="grid-x">
                                                    <!--Item-->
                                                        <div class="medium-6 small-12 cell centr-centro-pag" style="font-size: 1.24em; font-family: Titillium-Bold;">Precio ($)</div>
                                                        <div class="medium-6 small-12 cell"><input type="text" class="displayBlock marg-0 center" style="border-radius: 15px;" name="valores['.$key.'][precio]" value="'.number_format(@$precio, 0, ',', '.').'"></div>
                                                    <!--/Item-->';
                                                    if (!empty($cont['cont']['quantit'])){ echo'
                                                    <div class="small-12" style="margin-bottom: 7px;"></div>
                                                    <!--Item-->
                                                        <div class="medium-6 small-12 cell centr-centro-pag" style="font-size: 1.24em; font-family: Titillium-Bold;">Cantidad&nbsp; 
                                                            <a class="tipDoor" style="font-size: 0.89em !important;">
                                                                <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 23px; margin-top: -6px;">
                                                                <span class="dark-font tipContent"><b>Las cantidades no deben tener punto (.) ni coma (,) si son números enteros</b> <em>(1, 2, 3, etc.)</em>. Si la cantidad es decimal, puedes usar punto o coma.</span>
                                                            </a>
                                                        </div>
                                                        <div class="medium-6 small-12 cell"><input type="text" class="displayBlock marg-0 center" style="border-radius: 15px;" name="valores['.$key.'][cantidad]" value="'.$cont['cont']['quantit'].'"></div>
                                                    <!--/Item-->';
                                                    } echo'
                                                    <!--
                                                        <div class="medium-6 small-12 cell centr-centro-pag" style="font-size: 1.24em; font-family: Titillium-Bold;">Envío</div>
                                                        <div class="medium-6 small-12 cell" style="line-height: 17px; padding: 3px; text-align: center;">Lo puedes modificar al generar el envío</div>
                                                    -->

                                                    <!--<div class="small-12 centr-centro-pag" style="padding: 2% 3%;">
                                                        <button onclick="" class="button secondary w-100p marg-0" style="padding: 9px;font-size: 1.09em;border-radius: 20px;font-family: Titillium-Bold;"><img src="'.$assetsLink.'images/save.svg" style="height: 23px; margin-top: -4px;">&nbsp; GUARDAR CAMBIOS</button>
                                                    </div>-->
                                                </div>

                                            </fieldset>
                                        </div>';
                                    } echo'
                                </div>
                            </div>';
                            if (isset($varName)){ unset($$varName); }
                        }

                        if ($s == true OR $tp == 3){
                            if ($tp == 3){ //si es negociación
                                if ($r['estado'] == 2){ //si está finalizada
                                    if ($s == false){ //deshabilitar botón para guardar al cliente
                                        $hideBtn=true;
                                    }
                                }

                                if ($r['estado'] < 2 && $s == true){ echo'
                                    <br><div class="grid-x grid-padding-x">
                                        <div class="large-6 small-12 cell">
                                            <button type="button" onclick="endNeg()" class="button secondary w-100p marg-0" style="padding: 9px;font-size: 1.09em;border-radius: 20px;font-family: Titillium-Bold;"><img src="'.$assetsLink.'images/handshake-slash.svg" style="height: 23px; margin-top: -4px;">&nbsp; TERMINAR NEGOCIACIÓN</button>
                                        </div>
                                        <div class="large-6 small-12 cell">'; $endDiv=true; ?>
                                        <script>
                                            function endNeg(){
                                                banana=confirm("¿Estás segur@ que quieres dar por finalizada la negociación?.\nSi lo haces, el cliente no podrá volver a proponer un nuevo precio.")
                                                if (banana == true) {
                                                    sameAjax('finishNeg', 'loading', 'reqData', false);
                                                }
                                            }
                                        </script><?php
                                }
                            } elseif ($tp == 2){ //si es cotización (??; no debería llegar a esta parte por el filtro de arriba, aunque sea redundante no está demás)
                                if ($s == false){ //deshabilitar botón al cliente
                                    $hideBtn=true;
                                }
                            }

                            if (!isset($hideBtn)){
                                if (!isset($endDiv)){ echo'<br>'; } echo'
                                <button type="button" onclick="sameAjax(\'updateValues\', \'saving\', \'reqData\', false)" class="button secondary w-100p marg-0" style="padding: 9px;font-size: 1.09em;border-radius: 20px;font-family: Titillium-Bold;"><img src="'.$assetsLink.'images/save.svg" style="height: 23px; margin-top: -4px;">&nbsp; GUARDAR CAMBIOS</button>';
                            }

                            if (isset($endDiv)){ echo'</div></div>'; }
                        } ?>
                    </form>
                </div>

                <br><div style="padding: 0; padding-top: 13px;"><!-- class="medium-container"-->
                    <div class="small-only"><br></div>
                    <div class="small-centr-centro-pag"><h4 class="marg-0"><img src="<?=$assetsLink?>images/envelope.svg" style="height: 33px; margin-top: -4px; margin-bottom: 6px;">&nbsp; <b>Mensajes</b></h4></div>
                    <div class="overflow-x-pinkStyle" id="msgC<?=@$cc?>" style="border-radius: 10px; border-bottom-left-radius: 0; border-bottom-right-radius: 0; background: #a46cc6; height: 90px;display: block; overflow-y: auto;">
                        <div class="centr-centro-pag" style="height: 100%;" id="loadingMsg<?=@$cc?>"><img src="<?=$assetsLink?>infinity-loader.svg" style="height: 85%;"></div>
                    </div>
                    <div class="grid-x">
                        <div class="small-10"><textarea id="msgInput<?=@$cc?>" style="margin: 0; box-shadow: 0 0 black; border-bottom-left-radius: 10px;" placeholder="Escribe aquí un mensaje" rows="1"></textarea></div>
                        <button type="button" onclick='sendMessage(<?=@$cc?>)' class="small-2 marg-0 button primary centr-centro-pag" style="border-bottom-right-radius: 10px;"><img src="<?=$assetsLink?>images/paper-plane.svg" alt="ENVIAR" style="height: 23px;"></button>
                    </div>
                    <script>var element=document.getElementById("msgC<?=@$cc?>");
                    element.scrollTop = element.scrollHeight; 
                    </script>
                </div>
                    <?php?>
            </div>
        </div>
    </div>
</div>
</body>
<form onkeypress="return pulsar(event)" id="msgSendingBase">
    <input type="hidden" name="orderId" value="<?=@$_GET['rq']?>">
    <input type="hidden" name="s" value="<?=@$_GET['s']?>">
    <input type="hidden" name="message" id="jsMessage" value="" required>
</form> <?php
    $sellerName=mysqli_real_escape_string($ordersBD, $snm);
    mysqli_query($ordersBD, "UPDATE requests SET seller_name='$sellerName' WHERE req_id='$rq'");

?><div class="modal" style="top: 0 !important;" id="loading">
    <div class="centr-centro-pag">
        <span style="font-family: Titillium-Bold;position: absolute;font-size: 2em;">CARGANDO...</span>
        <img src="<?=$assetsLink?>loading.svg" style="width: 30vw;">
    </div>
</div>
<div class="modal" style="top: 0 !important;" id="saving">
    <div class="centr-centro-pag">
        <span style="font-family: Titillium-Bold;position: absolute;font-size: 2em;">GUARDANDO...</span>
        <img src="<?=$assetsLink?>loading.svg" style="width: 30vw;">
    </div>
</div>
<div class="modal" id="error">
    <div style='height: 115px;'>
        <div class='centr-centro-pag'>
            <h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Oh no 😱!</h1>
        </div>
        <div class='centr-centro-pag' style='margin-top: -13px;'>
            <h3 class='marg-0'>Ocurrió un error</h3>
        </div>
    </div>
</div><?php

#UPLOADER PARA ADJUNTAR ARCHIVOS
//if ($s == true){ ?>
<div class="modal" id="upload">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; padding: 12px; display: block;">
        <!-- PASO 1 -->
        <div style="overflow: auto; height: 100%;"><form id="uploadForm" method="post" action="gold.php?action=uploadFile&id=<?=$od?>&v1=<?=$_GET['s']?>&<?=$bedge_cadena?>" enctype="multipart/form-data">
            <div style="margin: 17px;" id="ups">
                <h3>Selecciona uno o más archivos y oprime el botón "SUBIR ARCHIVO/S" para adjuntarlos al pedido.</h3>
                <div class="centr-centro-pag">
                    <div class="grid-x grid-padding-x">
                        <div class="small-12 cell centr-centro-pag">
                            <input type="file" name="imagenes[]" required multiple>
                            <input type="hidden" name="pet" value="puddle">
                        </div>
                        <div class="small-12 cell centr-centro-pag">
                            <button type="submit" class="button primary bold-hover w-100p magr-0" style="font-size: 1.5em; padding: 7px 9px; border-radius: 15px; border: solid #fefaff;"><img src="<?=$assetsLink?>images/upload.svg" style="height: 25px; margin-top: -7px;">&nbsp; Subir Archivo/s</button><!-- onclick="upload()"-->
                        </div>
                    </div>
                </div>
            </div>
        </form></div>
    </div>
</div><?php
//} ?>
<!--Pollito Chicken-->
<div class="modal modal-centr-centro-pag" style="top: 0 !important; background: rgb(25 96 255 / 88%) !important;" id="gallinaHen" style="overflow: auto;">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; max-height: unset !important; margin-top: 110px;">
        <div class="overflow-x-pinkStyle" style="overflow: auto; height: 100%;">
            <form action="gold.php?action=placeOrder&id=<?=urlencode($_GET['rq'])?>&d=<?=$_GET['d']?>&v1=<?=$_GET['s']?>&<?=$bedge_cadena?>" onkeypress="return pulsar(event)" method="post">
                <!--<div style="position: fixed;display: contents;"></div>-->
                <div class="grid-x">
                    <div class="large-9 small-12">
                        <h1 class="marg-0" style="font-family: Titillium-Bold;">GENERAR PEDIDO</h1>
                        <h3>Selecciona los artículos a agregar al pedido.</h3>
                    </div>
                    <div class="large-3 small-12 centr-centro-pag"><button type="submit" class="button primary w-100p marg-0 mob-marg-bottom-15px" style="border: solid; padding: 7px; border-radius: 23px;"><h4 class="marg-0">CONFIRMAR &nbsp;<img src="<?=$assetsLink?>images/check-solid.svg" style="margin-top: -4px; height: 21px;"></h4></button></div>
                </div><hr><?php

                foreach ($content as $key => $cont){ echo'
                    <div class="acordeon change-Scrolldown">
                        <input type="checkbox" name="acFixer" id="f'.$key.'" disabled>
                        <label for="f'.$key.'" class="acordeon-titulo darkHover" style="padding:0!important;border-radius:7px;">
                            <div class="grid-x grid-padding-x usecheckbox">
                                <div class="small-1 centr-centro-pag">
                                    <input type="checkbox" name="items[]" value="'.$key.'" id="item'.$key.'-checker">
                                    <label for="item'.$key.'-checker"></label>
                                </div>
                                <div class="medium-2 small-3 cell centr-centro-pag">
                                    <img src="'.imageSrcMaker($cont['cont']['itmType'], $cont['cont']['itmImag']).'" style="border-radius:5px;max-height:80px;max-width:100%;" alt="IMG">
                                </div>
                                <div class="medium-8 small-8" style="padding:.9375rem 0;">
                                    <a href="'.linkMaker($cont['cont']['itmType'], $cont['cont']['itmNumb']).'" target="_blank" class="ellipsis-break white-font wf-hover" style="display: block; font-size: 1.3em; font-family: Titillium-Bold; margin: 0 !important; line-height: 33px;">'.mb_strtoupper($cont['cont']['itmName']).'</a>
                                    <!--<span class="ellipsis-break white-font" style="display:block;line-height:30px;font-size:1.3em;font-family:Titillium-Bold;">CÁMARA IP PARA EXTERIOR</span>-->
                                    <span class="displayBlock w-100p cursiva" style="line-height:27px;">'.$pv[$key].'</span>
                                </div>
                                <!--<div class="medium-2 small-12 centr-centro-pag">
                                    <div class="grid-x w-100p">
                                        <div class="center medium-12 small-4">Cantidad <em>(opcional)</em></div>
                                        <div class="medium-12 small-8">
                                            <input type="number" class="displayBlock w-100p marg-0" style="border-radius:3px;" name="itemCant['.$key.']" placeholder="Escribe aquí la cantidad" value="'.@$pc[$key].'">
                                        </div>
                                    </div>
                                </div>-->
                            </div>
                        </label>
                    </div><br>';
                }
            ?></form>
        </div>
    </div>
</div>
<form onkeypress="return pulsar(event)" id="china"></form>
<div id="portAgency"></div>
<script>
function sameAjax(action, hash, formId, setBack){
    $.ajax({
        type: 'POST',
        url: 'gold.php?action='+action+'&id=<?=urlencode($_GET['rq'])?>&d=<?=$_GET['d']?>&v1=<?=$_GET['s']?>&<?=$bedge_cadena?>',
        data: $('#'+formId).serialize(),
        beforeSend: function () {
            window.location.hash = '#'+hash;
        },
        success: function (banana){ //window.location.hash = '#focusme';
            if (setBack == true){ window.history.back(1); }
            $("#portAgency").html(banana);
        },
        error: function (data){
            window.history.back(1);
            window.location.hash = '#error';
        }
    });
}

//MENSAJERÍA
    var counter=0; function sendMessage(id){
        var msg=document.getElementById("msgInput"+id).value;
        if (msg == null || msg == undefined || msg == ""){ } else{
            counter++; document.getElementById("jsMessage").value=msg;
            $.ajax({
                type: 'POST',
                url: 'pikmin.php?id='+id+'&counter='+counter+'&<?=http_build_query($_GET)?>',
                data: $('#msgSendingBase').serialize(),
                beforeSend: function () {
                    var div = document.createElement('div');
                    div.setAttribute('class', 'msg-from-container'); div.setAttribute('id', "msg"+id+"-"+counter);
                    div.innerHTML = '<span class="msg-from-message">Enviando mensaje...</span>';
                    document.getElementById('msgC'+id).appendChild(div);
                    element.scrollTop = element.scrollHeight;
                },
                success: function (data){
                    $("#portAgency").html(data);
                },
                error: function (data){
                    document.getElementById("msg"+id+"-"+counter).innerHTML='<span class="msg-from-message red-bg">Error al enviar el mensaje</span>';
                }
            });
        }
    }

//OTRAS COSAS
function upload(){ sameAjax("uploadFile", "saving", "uploadForm", true); }<?php
echo PHP_EOL; require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/disableSubmitWithEnter.js";
echo PHP_EOL; require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/formatNumber.js"; echo PHP_EOL;

#MENSAJERÍA
    $cc=1;
    $msgs=json_decode($r['message_link'], true, 512, JSON_BIGINT_AS_STRING);
    if (!empty($msgs)){ $query=null;
        $p=0; foreach ($msgs as $sellerId => $msgId){
            if (!empty($msgId)){ $p++;
                if ($p > 1){ $coma=", "; } else{ $coma=null; }
                $query.=$coma.$msgId;
            }
        }

        $get=mysqli_query($accBD, "SELECT msg_id, emisor_type, emisor, destinatario, mensajes FROM msg_center WHERE msg_id IN ($query)");
        while ($data=mysqli_fetch_assoc($get)){
            foreach ($msgs as $sellerId => $msgId){
                if ($msgId == $data['msg_id']){ $gotMessage[$sellerId]=true; break; }
            }

            if ($data['destinatario'] == $acid){ $me=$acid; $he=$data['emisor']; $rol="to"; }
            elseif ($data['emisor_type'] == 1 && $data['emisor'] == $acid){ $me=$acid; $he=$data['destinatario']; $rol="from"; }
            else{ exit(); }
            $mensajes=json_decode($data['mensajes'], true, 512, JSON_BIGINT_AS_STRING);

            $unreaded=0; $cache4me=0; $cache4he=0;
            include dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/formatMensajes.php'; //formatMensajes($msg, $rol)
            echo PHP_EOL.'document.getElementById("msgC'.$cc.'").innerHTML=\''.minify_html($dd).'\';';
        }
    } else{ echo'
        document.getElementById("msgC'.$cc.'").innerHTML="";';
    } echo'

    document.getElementById("msgC'.$cc.'").scrollTop = document.getElementById("msgC'.$cc.'").scrollHeight;';

?></script>
<?php $disableCartBtn=true; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>