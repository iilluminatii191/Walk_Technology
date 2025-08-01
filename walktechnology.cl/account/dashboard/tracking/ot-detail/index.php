<?php if (empty($_GET['rq']) OR !is_numeric($_GET['rq'])){ exit("<script>window.location='../?err=violation';</script>"); } $minifier=1; $messages=true;
$here = "request-detail"; $ordetailMode=1; $useOrdersDB=1; $transactions=1; $modProf=1; $js[1]="zepto";
$bsP1='background: linear-gradient(rgb(0 21 64 / 0%), rgb(0 0 0 / 20%)), url(';
$bsP2='images/order-bg.jpg';
$bsP3=');background-size: cover;background-repeat: no-repeat;background-attachment: fixed !important;background-position: center;';
$bodyStyle="imageFix"; //$title="Pedido ".htmlspecialchars($_GET['od']);
//linear-gradient(rgba(24, 6, 46,0),rgba(24, 6, 46,0)), url('.$assetsLink.'images/33164.jpg)
//linear-gradient(rgb(0 2 117 / 40%), rgb(0 0 0 / 20%)), url(https://image.freepik.com/free-photo/night-alps-starry-sky-moonlight-background_107467-1424.jpg)
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php'; $acc=mysqli_real_escape_string($ordersBD, $acid);
$rq=mysqli_real_escape_string($ordersBD, htmlspecialchars($_GET['rq']));

#DECLARAR ESTADOS
    require "conejo_blanco.php";

#DECLARAR FUNCIÓN itemGlosa
    $cart=array(); require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/cartCore.php';
$aditionalQ=null;

#OBTENER DATOS DEL ENVÍO
$r=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT transportista_id, transportista_type, transportista_owner, remitente_id, estado, movimientos, submit_date, est_delivery_date, info, avaluo, avaluo_div, fact_data, tarifa, tarifa_div, files, nota_interna$aditionalQ FROM shippings WHERE track_id='$rq' AND transportista_owner='$acc'"));
if (empty($r)){ exit("<script>window.location='../?msg=Lo sentimos, ha ocurrido un error interno.&".$bedge_cadena."';</script>"); } //, extra_fees
if ($r['transportista_owner'] != $acc){
    exit("<script>window.location='../?msg=Lo sentimos, no tienes permiso para acceder a la información solicitada.&".$bedge_cadena."';</script>"); 
}
$envio=json_decode($r['info'], true, 512, JSON_BIGINT_AS_STRING);
//cambiar qrCheck
//verificar que el privilegio $s sea eliminado

function notacion($valor){ return trim(trim(number_format($valor, 3, ',', ''), 0), ","); }
?><style>input[type=radio]:checked + label, input[type=checkbox]:checked + label, .selector:active, .selected{ background-color: #9a00bf; }
input[type=radio]:checked + label.specialHover, input[type=checkbox]:checked + label.specialHover{ background-color: #6f08ff;/*#6500f2*/ }
input[type=radio]:checked + label.darkHover, input[type=checkbox]:checked + label.darkHover{ background-color: #42019e; }
h6{ margin: 0 !important; }

.mix8-bg{ background: linear-gradient(120deg, #0035d6c9, #0c0072e0); } /*linear-gradient(90deg, #430fffa6, #7e00edbf)*/
/* MEZCLA INTERESANTE... linear-gradient(146deg, #00a1ffa6, #2fed00bf) */
.diff-input{ background-color: rgba(0, 0, 0, .1) !important; color: #ffffff; }
</style><?php

if (@$_GET['iframe'] == "board"){ $styleFixer_Board=" style='margin-top: 0; padding-top: 0;'"; }

?><div class="container mob-apply-containerv2"<?=@$styleFixer_Board?>>
    <!--<div class="fi-type mix9-inv-bg white-font marg-0" style="font-size: 1.5em; border-top-left-radius: 11px; border-top-right-radius: 11px;"></div>-->
    <div style="margin-bottom: 19px;">
        <div class="grid-x w3s-shadow">
            <div onclick="confirmarConfirmacion(true)" class="medium-6 small-12 centr-centro-pag" style="height: 50px; cursor: pointer; background: #03b421; font-size: 1.55em; border-top-left-radius: 7px; border-bottom-left-radius: 7px;">
                <img src="<?=$assetsLink?>images/check.svg" style="height: 27px; margin-top: 1px;">&nbsp; 
                CONFIRMAR ENVÍO
            </div>
            <div onclick="confirmarConfirmacion(false)" class="medium-6 small-12 centr-centro-pag" style="height: 50px; cursor: pointer; background: #c60000/*darkred*/; font-size: 1.55em; border-top-right-radius: 7px; border-bottom-right-radius: 7px;">
                <img src="<?=$assetsLink?>images/times.svg" style="height: 27px; margin-top: 1px;">
                RECHAZAR ENVÍO
            </div>
            <?php //PARA ACTUALIZACIÓN FUTURA: HABILITAR DE NUEVO LA CONFIRMACIÓN INTERMEDIA (ALGUNOS SÍ Y OTROS NO) ?>
        </div>
    </div>
    <script>
        function confirmarConfirmacion(decision){
            if (decision == true){
                var word="CONFIRMAR";
                var phrase="\nAl confirmar, también confirmas que la tarifa es correcta. No podrás pedir cambios (cobros adicionales) una vez confirmado.";
            } else if (decision == false){
                var word="ANULAR";
                var phrase="";
            }
            var f=confirm("Vamos a "+word+" el envío #<?=$rq?>.\nEsta acción no se puede deshacer y es permanente."+phrase+"\n\nPara confirmar oprime Aceptar, si no estás segur@ o cambiaste de idea, oprime Cancelar.");
            if (f == true){ //confirmado, ejecutar acciones (generar bultos, cambiar estado de el/los pedidos si aplica, accionar recarga del board)
                alert("jodiste");
            }
        }
    </script>

    <div class="w3s-shadow mix8-bg white-font" style="padding: 17px; opacity: .95; border-radius: 7px;"><?php $od=$rq; ?>
        <div class="grid-x">
            <div class="large-4 small-12 cell border-leftside-ocDetail" style="padding-right: 14px;">
                <h1 class="marg-0" style="font-family: GlacialIndifference-Regular;"><b>ENVÍO</b> <em>#<?=$rq?></em></h1>
                <p class="marg-0 cursiva" style="margin-top: -4px !important; font-size: 1.16em; letter-spacing: 2.3px;"><?=mb_strtoupper($otEstados[$r['estado']])?></p><?php

                function fillEmpty($var){
                    if (empty($var)){ return "---"; }
                    else{ return trim($var); }
                }
                $origen=$envio['o']; $destino=$envio['d']; ?>
                <hr><?php $base=getProfileInfo($r['remitente_id'], 1); ?>
                <div class="grid-x grid-padding-x" style="margin-bottom: 11px;">
                    <div class="large-3 medium-3 small-12 cell centr-centro-pag">
                        <img src="<?=profileImg($base)?>" style="border-radius: 5px; max-height: 77px;">
                    </div>
                    <div class="large-9 medium-9 small-12 cell centr-centro-pag" style="justify-content: flex-start !important;">
                        <div>
                            <h6 class="marg-0">Remitente</h6>
                            <h5 class="marg-0"><?=profileShowName($base, null, $r['remitente_id']);?></h5>
                        </div>
                    </div>
                </div><hr>

                <div style="padding-left: 7px;">
                    <label style="margin-bottom: -3px;"><b>Fecha de la Solicitud:</b></label>
                    <h6 style="margin-bottom: 13px !important;"><?=date("d-m-Y H:i", strtotime($r['submit_date']))?>hrs.</h6><?php

                    if (!empty(@$r['est_delivery_date'])){ echo'
                        <label style="margin-bottom: -3px;"><b>Fecha Estimada de Entrega:</b></label>
                        <h6 style="margin-bottom: 13px !important;">'.date("d-m-Y", strtotime($r['est_delivery_date'])).'hrs.</h6>';
                    }

                    if ($r['avaluo'] > 0){ echo'
                        <label style="margin-bottom: -3px;"><b>Avalúo de la Carga:</b></label>
                        <h6 style="margin-bottom: 19px !important;">$'.number_format($r['avaluo'], 0, ',', '.').'</h6>';
                    } ?>
                </div><hr>

                <br><div class="acordeon change-Scrolldown" style="border-radius: 15px; position: relative;">
                    <input type="checkbox" name="mapa" id="origen">
                    <label for="origen" class="acordeon-titulo marg-0" style="font-family: Titillium-Bold; position: relative; background: #c000ff/*#ff0075*/; color: #f6f8ff !important; padding: 0 !important; padding: 5px 9px !important; font-size: 1.09em; border-radius: 20px; margin-bottom: 11px !important;">
                        <img src="<?=$assetsLink?>images/asterisk.svg" style="height: 23px; margin-top: -5px;">&nbsp; ORIGEN

                        <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down" style="margin-top: 3px;">
                    </label>
                    <div class="acordeon-content" style="position: relative; border-bottom-right-radius: 15px; border-bottom-left-radius: 15px;">
                        <label style="margin-bottom: -3px;"><b>Remitente:</b></label>
                        <h6 style="margin-bottom: 13px !important;"><?=fillEmpty(@$origen['nm'])?></h6>

                        <label style="margin-bottom: -3px;"><b>Teléfono:</b></label>
                        <h6 style="margin-bottom: 13px !important;"><?=fillEmpty(@$origen['tel'])?></h6>

                        <label style="margin-bottom: -3px;"><b>Dirección:</b></label>
                        <h6 style="margin-bottom: 13px !important;"><?=fillEmpty(@$origen['dir'])?></h6>

                        <label style="margin-bottom: -3px;"><b>Ciudad:</b></label>
                        <h6 style="margin-bottom: 13px !important;"><?=fillEmpty(@$origen['z'])?></h6><?php

                        if (!isset($_GET['iframe'])){ ?>
                            <label style="margin-bottom: -3px;"><b>Cód. Postal:</b></label>
                            <h6 style="margin-bottom: 13px !important;"><?=fillEmpty(@$origen['cp'])?></h6>

                            <label style="margin-bottom: -3px;"><b>E-Mail:</b></label>
                            <h6 style="margin-bottom: 13px !important;"><?=fillEmpty(@$origen['mail'])?></h6><?php
                        } ?>

                        <label style="margin-bottom: -3px;"><b>RUT:</b></label>
                        <h6 style="margin-bottom: 13px !important;"><?=fillEmpty(@$origen['txid'])?></h6>
                    </div>
                </div>

                <div class="acordeon change-Scrolldown" style="border-radius: 15px; position: relative;">
                    <input type="checkbox" name="mapa" id="destino" checked>
                    <label for="destino" class="acordeon-titulo marg-0" style="font-family: Titillium-Bold; position: relative; background: #ef00ff/*#ff0075*/; color: #f6f8ff !important; padding: 0 !important; padding: 5px 9px !important; font-size: 1.09em; border-radius: 20px;">
                        &nbsp;<img src="<?=$assetsLink?>images/map-pin.svg" style="height: 23px; margin-top: -3px;">&nbsp; DESTINO

                        <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down" style="margin-top: 3px;">
                    </label>
                    <div class="acordeon-content" style="position: relative; border-bottom-right-radius: 15px; border-bottom-left-radius: 15px;">
                        <label style="margin-bottom: -3px;"><b>Remitente:</b></label>
                        <h6 style="margin-bottom: 13px !important;"><?=fillEmpty(@$destino['nm'])?></h6>

                        <label style="margin-bottom: -3px;"><b>Teléfono:</b></label>
                        <h6 style="margin-bottom: 13px !important;"><?=fillEmpty(@$destino['tel'])?></h6>

                        <label style="margin-bottom: -3px;"><b>Dirección:</b></label>
                        <h6 style="margin-bottom: 13px !important;"><?=fillEmpty(@$destino['dir'])?></h6>

                        <label style="margin-bottom: -3px;"><b>Ciudad:</b></label>
                        <h6 style="margin-bottom: 13px !important;"><?=fillEmpty(@$destino['z'])?></h6><?php

                        if (!isset($_GET['iframe'])){ ?>
                            <label style="margin-bottom: -3px;"><b>Cód. Postal:</b></label>
                            <h6 style="margin-bottom: 13px !important;"><?=fillEmpty(@$destino['cp'])?></h6>

                            <label style="margin-bottom: -3px;"><b>E-Mail:</b></label>
                            <h6 style="margin-bottom: 13px !important;"><?=fillEmpty(@$destino['mail'])?></h6><?php
                        } ?>

                        <label style="margin-bottom: -3px;"><b>RUT:</b></label>
                        <h6 class="marg-0" style="/*margin-bottom: 13px !important;*/"><?=fillEmpty(@$destino['txid'])?></h6>
                    </div>
                </div><br>

                <hr><?php
                if (!isset($_GET['iframe'])){ //iframe=board, hasta el momento de escribir esto, el único llamado por iframe es para el board ?>
                    <h3 style="border-bottom: 2px solid #fefaff; line-height: 33px; font-family: Titillium-Bold;"><b>Información de Facturación</b></h3>
                    <ul class="chevron2right-list" style="font-size: 1.17em;"><?php
                        $fd=json_decode(@$r['fact_data'], true, 512, JSON_BIGINT_AS_STRING);
                        if (@$fd['tp'] == 0){ //boleta
                            echo'<li style="line-height: 23px;"><b><u>EMITIR:</u></b>&nbsp; BOLETA</li>';
                        } elseif (@$fd['tp'] == 1){ //factura
                            echo'<li style="line-height: 27px;"><b><u>EMITIR:</u></b>&nbsp; FACTURA</li>
                            <li style="line-height: 27px;"><b><u>RUT:</u></b>&nbsp; '.mb_strtoupper($fd['rut']).'</li>
                            <li style="line-height: 27px;"><b><u>RAZÓN SOCIAL:</u></b>&nbsp; '.mb_strtoupper($fd['rs']).'</li>
                            <li style="line-height: 27px;"><b><u>GIROS:</u></b>&nbsp; '.mb_strtoupper($fd['giros']).'</li>
                            <li style="line-height: 27px;"><b><u>TELÉFONO:</u></b>&nbsp; '.mb_strtoupper($fd['tel']).'</li>
                            <li style="line-height: 27px;"><b><u>DIRECCIÓN:</u></b>&nbsp; '.mb_strtoupper($fd['dir']).'</li>
                            <li style="line-height: 27px;"><b><u>COMUNA:</u></b>&nbsp; '.mb_strtoupper($fd['comuna']).'</li>
                            <li style="line-height: 27px;"><b><u>CIUDAD:</u></b>&nbsp; '.mb_strtoupper($fd['ciudad']).'</li>';
                        } else{
                            echo'<li style="line-height: 23px;">Sin información de facturación</li>';
                        }
                    ?></ul>

                    <br><h3 style="border-bottom: 2px solid #fefaff; line-height: 33px; font-family: Titillium-Bold;"><b>Archivos Adjuntos</b></h3><?php
                    $adjuntos=json_decode($r['files'], true, 512, JSON_BIGINT_AS_STRING);
                    if (empty($adjuntos)){ echo '<center><h5>Sin archivos adjuntos...</h5></center>'; } echo '
                    <a href="#upload" class="button secondary w-100p white-font" style="padding: 9px; font-size: 1.09em; border-radius: 20px; font-family: Titillium-Bold; background-color: #370182;"><img src="'.$assetsLink.'images/file-upload.svg" style="height: 23px; margin-top: -4px;">&nbsp; ADJUNTAR ARCHIVOS</a>';

                    if (!empty($adjuntos)){ echo'
                        <div class="grid-x grid-padding-x" style="margin-bottom: 10px;">';
                        foreach ($adjuntos as $key => $dat){ $delete=false;
                            if (isset($dat['s'])){ //"vendedor" dueño del archivo (como en los envíos no hay vendedores, esta utilidad de privilegio (está porque el programa de subida de archivos es el mismo para los 3 dashboard tracking) se puede usar para diferenciar los archivos subidos por el vendedor y los subidos por walk para el mismo envío)
                                if ($dat['s'] != $acc){ continue; } //si el vendedor que subió el archivo no corresponde al que está accediendo ahora, saltar el archivo
                                $delete=true;
                            } //aquí el cliente no tiene arte ni parte, solo puede seguir el envío en el tracking público (igual que el vendedor)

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
                                    <a href="gold.php?action=deleteFile&id='.$od.'&v1='.$s.'&kill='.($key+111).'&'.$bedge_cadena.'" target="_blank" class="white-font wf-hover cursiva" style="display: inline-block;">Eliminar</a>';
                                } echo'
                            </div>';
                        } echo'
                        </div>';
                    }
                }
            ?></div>
            <div class="large-8 small-12 desk-cell" style="padding: 10px;"><?php
                //if ($s == true){ ?>
                    <!--<div style="padding: 14px;background:#ff00af;margin-bottom: 17px;border-radius: 14px;">
                        <span style="font-family: Titillium-Bold;font-size: 1.19em;">RECUERDA:</span>
                        <ul style="line-height: 23px;">
                            <li>Al entregar la carga, <b><u>generar pruebas de entrega</u></b> <em>(tomar los datos del receptor)</em> e ingresarlos al sistema oportunamente. <b>Esto ayudará a resolver conflictos <u>en caso de reclamaciones</u></b>.</li>
                            <li>De ser necesario, <b>puedes reajustar la tarifa a cobrar <em><u>(justificadamente)</u></em></b>. Sin embargo, debes tener en cuenta que es posible que el remitente rechace el recargo y anule la orden de transporte.</li>
                            <li>El abono de la venta se realizará una vez que el destinatario confirme haber recibido la carga, o bien, transcurran 3 días calendario desde que se marcó como entregado (lo que ocurra primero, a menos que una de las partes informe que no ha sido entregado).</li>
                        </ul>
                    </div>--><?php
                //} else{ $killTop='padding-top: 0 !important;'; } ?>

                <form id="reqData" onkeypress="return pulsar(event)" style="padding: 15px; padding-top: 0 !important; <?php //@$killTop ?>"><?php
                    //if (!empty(trim($r['nota_cliente']))){ echo'
                        //<h5 class="marg-0"><b>Observaciones del remitente:</b><br><em>aquí mensaje del cliente (si aplica)</em></h5><hr>';
                    //}
                    ?><?php
                        $mgTop7=" margin-top: 7px !important;";
                        $bH='<button type="button" onclick="'; $bF='" class="button secondary w-100p marg-0" style="padding: 9px; font-size: 1.09em; border-radius: 20px; font-family: Titillium-Bold;';
                        $btnP11=$bH.'sameAjax(\'update\', \'saving\', \'reqData\', false)'.$bF;
                        $btnP12='"><img src="'.$assetsLink.'images/save.svg" style="height: 23px; margin-top: -4px;">&nbsp; ';
                        $btnP13='"><img src="'.$assetsLink.'images/clipboard-check-dark.svg" style="height: 23px; margin-top: -4px;">&nbsp; ';
                        $btnP14=$bH.'sameAjax(\'saveNotes\', \'saving\', \'reqData\', false)'.$bF;
                        $btnP2='</button>';

                    $units[0]="g."; $units[1]="kg.";

                    echo'<h2>Bultos a transportar:</h2>'; $nEnvio=$rq;
                    if (!empty(@$envio['b'])){
                        foreach ($envio['b'] as $bulkId => $bulkDat){ echo'
                            <div class="small-12 cell">
                                <div style="border-radius: 12px; border: solid 1px red; margin-top: 14px;">
                                    <div class="w-100p center" style="color: white; background: red; font-size: 1.12em; height: 36px; font-family: Titillium-Bold; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                                        BULTO '.$bulkId.'
                                    </div>
                                    <div class="grid-x grid-padding-x dark-bg" style="margin-top: -10px; border-top-left-radius: 10px; border-top-right-radius: 10px; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px; padding: 7px 0;">
                                        <div class="medium-6 small-12 cell">
                                            <label><b>Dimensiones:</b></label>';
                                            if (!empty($bulkDat['l']) OR !empty($bulkDat['an']) OR !empty($bulkDat['al'])){
                                                if (empty($bulkDat['l'])){ $bulkDat['l']="--"; }
                                                if (empty($bulkDat['an'])){ $bulkDat['an']="--"; }
                                                if (empty($bulkDat['al'])){ $bulkDat['al']="--"; } echo
                                                $bulkDat['l'].' x '.$bulkDat['an'].' x '.$bulkDat['al'].' cm.';
                                            } else{ echo 'Sin información'; } echo'
                                            <br>
                                        </div>
                                        <div class="medium-6 small-12 cell">
                                            <label><b>Peso:</b></label>';
                                            if (empty($bulkDat['p'])){ echo "Sin información"; }
                                            else{ echo notacion($bulkDat['p']).$units[$bulkDat['pu']]; } echo'
                                            <br>
                                        </div>';
                                        if (!empty($bulkDat['a'])){ echo'
                                            <div class="medium-6 small-12 desk-cell mob-cell">
                                                <label><b>Avalúo Referencial:</b></label>
                                                $'.number_format($bulkDat['a'], 0, ',', '.').'<br>
                                            </div>'; $gotA=true;
                                        }
                                        if (!empty(trim($bulkDat['c']))){
                                            if (isset($gotA)){ $med="medium-6 "; } else{ $med=null; } echo'
                                            <div class="'.$med.'small-12 desk-cell mob-cell">
                                                <label><b>Contenido:</b></label>
                                                '.htmlspecialchars(trim($bulkDat['c'])).'<br>
                                            </div>';
                                        }
                                        if (!empty(trim($bulkDat['n']))){ echo'
                                            <div class="small-12 desk-cell mob-cell">
                                                <label><b>Comentarios:</b></label>
                                                '.nl2br(htmlspecialchars(trim($bulkDat['n']))).'<br>
                                            </div>';
                                        } echo'
                                    </div>';

                                    ##########
                                    #conservar??
                                    ###########
                                    if ($r['estado'] > 0){ echo'
                                        <div class="desk-cell mob-cell">
                                            <label><b>Notas internas:</b></label>
                                            <textarea class="marg-0 diff-input" rows="1" placeholder="Escribe aquí (para uso interno)" style="border-radius: 12px;"></textarea>
                                        </div>

                                        <div class="grid-x" style="margin-top: 3px; margin-bottom: 16px;">
                                            <div class="medium-6 small-12 grid-x desk-cell mob-cell">
                                                <div class="small-12"><label><b>Modificar dimensiones:</b></label></div>
                                                <div class="small-3 cell"><input type="number" class="displayBlock marg-0 center diff-input" style="border-radius: 15px;" name="valores[1][precio]" placeholder="Largo" value="'.$bulkDat['l'].'"></div>
                                                <div class="small-1 cell centr-centro-pag">x</div>
                                                <div class="small-3 cell"><input type="number" class="displayBlock marg-0 center diff-input" style="border-radius: 15px;" name="valores[1][precio]" placeholder="Ancho" value="'.$bulkDat['an'].'"></div>
                                                <div class="small-1 cell centr-centro-pag">x</div>
                                                <div class="small-3 cell"><input type="number" class="displayBlock marg-0 center diff-input" style="border-radius: 15px;" name="valores[1][precio]" placeholder="Alto" value="'.$bulkDat['al'].'"></div>
                                                <div class="small-1 cell centr-centro-pag">cm.</div>
                                            </div>
                                            <div class="medium-6 small-12 grid-x desk-cell mob-cell">
                                                <div class="small-12"><label><b>Modificar peso:</b></label></div>
                                                <div class="medium-4 small-12 cell centr-centro-pag" style="font-size: 1.24em;">Peso</div>
                                                <div class="medium-7 small-12 cell"><input type="text" class="displayBlock marg-0 center diff-input" style="border-radius: 15px;" name="valores[1][cantidad]" value="'.notacion($bulkDat['p']).'"></div>
                                                <div class="small-1 cell centr-centro-pag">'.$units[$bulkDat['pu']].'</div>
                                            </div>
                                        </div>';
                                    } echo'
                                </div>
                            </div>'; if (isset($gotA)){ unset($gotA); }
                        }
                    } else{
                        echo'<center><h3 style="font-family: Titillium-Bold; line-height: 33px; margin-bottom: 17px;">Hmm 🤔, esto es extraño... la orden de transporte parece tener datos corruptos</h3>
                        <h4>Por favor contáctanos si el/los bultos ya están en tránsito, de lo contrario solamente anula la transacción.</h4>
                        <h4>Desde ya nos disculpamos por las molestias ocasionadas</h4></center>';
                    } ?>

                    <!--<h2>Herramientas:</h2>-->
                    <br><br><br><hr><div class="grid-x grid-padding-x">
                        <div class="large-6 medium-4 small-12 cell">
                            <h3 style="margin-bottom: -3px;"><b>Total del Flete</b></h3>
                            <h4>$<?=number_format($r['tarifa'], 0, ',', '.')?></h4>

                            <!-- botón cambiar tarifa -->
                        </div><?php //el cambio de tarifa es posible solamente al confirmar la orden
                        if ($r['estado'] == 0){ echo'
                            <div class="large-6 medium-4 small-12 cell">
                                <h3 style="line-height: 33px;"><b>Cambio de Tarifa</b></h3>
                                <div class="acordeon change-Scrolldown w-100p">
                                    <input type="checkbox" id="cobro">
                                    <label for="cobro" class="acordeon-titulo button primary w-100p" style="border-radius: 25px; font-family: Titillium-Light !important; font-size: 1.05em; padding: 9px;">
                                        &nbsp;<img src="'.$assetsLink.'images/plus.svg" style="height: 20px; margin-top: -3px;">&nbsp; Requerir Pago Adicional
                                    </label>
                                    <div class="acordeon-content marg-0">
                                        <div style="background: blue; border-radius: 9px; padding: 8px; margin-top: 7px !important; margin-bottom: 16px !important;">
                                            Si la tarifa es incorrecta, puedes solicitar un pago adicional:<hr style="margin: 9px;">
                                            <input type="number" class="displayBlock center marg-0" style="border-top-right-radius: 17px; border-top-left-radius: 17px;" placeholder="Escribe aquí el monto ($)">
                                            <input type="text" class="displayBlock center" style="border-bottom-right-radius: 17px; border-bottom-left-radius: 17px;" placeholder="Escribe aquí el motivo">

                                            <button type="button" onclick="openRefundP1()" class="button primary red-bg w-100p marg-0" style="border-radius: 25px; font-family: Titillium-Light !important; font-size: 1.05em; padding: 9px;">CONFIRMAR COBRO</button>
                                            <center><h6><em>(Considera que es posible que el cliente rechace el reajuste de la tarifa y anule la orden)</em></h6></center>
                                        </div>
                                    </div>
                                </div>
                            </div>';
                        } $anulatorAcordeonCt='

                        <div class="acordeon change-Scrolldown w-100p">
                            <input type="checkbox" id="anular">
                            <label for="anular" class="acordeon-titulo button primary w-100p" style="border-radius: 25px; font-family: Titillium-Light !important; font-size: 1.05em; padding: 9px;">
                                &nbsp;<img src="'.$assetsLink.'images/times.svg" style="height: 20px; margin-top: -3px;">&nbsp; Anular Orden
                            </label>
                            <div class="acordeon-content marg-0">
                                <div style="background: blue; border-radius: 9px; padding: 8px; margin-top: 7px !important; margin-bottom: 16px !important;">
                                    Por favor indica el motivo de la anulación para confirmar <b>(Advertencia:</b> &nbsp; <a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                                        <img src="'.$assetsLink.'images/exclamation-triangle-white.svg" style="height: 20px; margin-top: -6px;">
                                        <span class="dark-font tipContent">Si el motivo de la anulación es extravío o hurto de la carga, se generará una retención de fondos en tu cuenta (transportista) del monto del avalúo referencial total y te contactaremos para proceder con la indemnización al cliente afectado.<br><br>La retención es solo con el fin de asegurar que no se produzcan estafas, por lo que una vez acordado entre ambas partes, los fondos serán liberados en base al acuerdo.</span>
                                    </a><b>)</b><hr>
                                    <select class="marg-0" style="border-top-right-radius: 17px; border-top-left-radius: 17px;">
                                        <option value="0">-- SELECCIONA --</option>
                                        <option value="1">Tarifa incorrecta</option>
                                        <option value="2">Ruta origen-destino no disponible</option>
                                        <option value="3">Extravío de la carga</option>
                                        <option value="4">Hurto de la carga</option>
                                        <option value="5">Imposibilidad de cumplir</option>
                                        <option value="6">Carga en mal estado</option>
                                        <option value="7">Otro</option>
                                    </select>
                                    <input type="text" class="displayBlock center" style="border-bottom-right-radius: 17px; border-bottom-left-radius: 17px;" placeholder="¿Algo que quieras agregar?">

                                    <button type="button" onclick="openRefundP1()" class="button primary red-bg w-100p marg-0" style="border-radius: 25px; font-family: Titillium-Light !important; font-size: 1.05em; padding: 9px;">CONFIRMAR ANULACIÓN</button>
                                    <center><h6><em>(Una vez confirmado no se puede deshacer)</em></h6></center>
                                </div>
                            </div>
                        </div>';

                        if ($r['estado'] > 0 && $r['estado'] != 3){ //3=completado
                            echo'<div class="large-6 medium-4 small-12 cell">
                                <h3 style="line-height: 33px;"><b>Generar etiquetas</b></h3>
                                <a type="button" href="http://walktechnology.cl/account/dashboard/pdfGen/shippingLabel.php" target="_blank" class="button primary w-100p" style="border-radius: 25px; font-family: Titillium-Light !important; font-size: 1.05em; padding: 9px; border: 1px solid #ffff;"><img src="'.$assetsLink.'images/file-download-white.svg" style="height: 20px; margin-top: -3px;">&nbsp; Descargar etiquetas</a>
                            </div>';
                        }

                        if ($r['estado'] > 0 && $r['estado'] != 3){ echo'
                            <div class="large-6 medium-4 small-12 cell">
                                <h3 style="line-height: 33px;"><b>Códigos Internos</b></h3>
                                <button type="button" onclick="openRefundP1()" class="button primary w-100p" style="border-radius: 25px; font-family: Titillium-Light !important; font-size: 1.05em; padding: 9px; border: 1px solid #ffff;"><img src="'.$assetsLink.'images/pen.svg" style="height: 20px; margin-top: -3px;">&nbsp; Modificar</button>
                            </div>
                            <div class="large-6 medium-4 small-12 cell">
                                <h3 style="line-height: 33px;"><b>Anulación</b></h3>
                                <!--<button type="button" onclick="openRefundP1()" class="button primary w-100p marg-0" style="border-radius: 25px; font-family: Titillium-Light !important; font-size: 1.05em; padding: 9px;"><img src="'.$assetsLink.'images/times.svg" style="height: 20px; margin-top: -3px;">&nbsp; Anular Orden</button>-->'.

                                @$anulatorAcordeonCt.'
                            </div>
                            <div class="large-6 medium-4 small-12 cell">
                                <!--una vez recolectado-->
                                <h3 style="line-height: 33px;"><b>Fecha est. entrega</b></h3>
                                <input type="date" style="border-radius: 25px;">
                            </div>';
                        }
                    ?></div><?php
                        echo'<textarea onkeyup="btnIntNotes()" name="internalNotes" placeholder="Notas internas" rows="3" class="marg-0" style="border-radius: 9px; background-color: rgb(18 11 132 / 100%) !important; color: #ffffff; margin-top: 17px !important;"></textarea>
                        <div class="invisible" id="notesSaved"><span style="font-size: 1.89em; text-align;text-align: center;width: 100%;display: block;font-family: Titillium-Bold;margin-top: 7px;">👍 Nota interna guardada correctamente</span></div>
                        <div class="invisible" id="general-notes-save-btn">'.$btnP14.$mgTop7.$btnP12.'GUARDAR NOTAS Y OTROS CAMBIOS'.$btnP2.'<br><br></div>'; $btnIntNotes=true;

                        if (@$_GET['iframe'] == "board"){ $hr=explode("?", $_SERVER["REQUEST_URI"]); echo'
                            <hr>
                            <div class="centr-centro-pag">
                                <a href="'.$hr[0].'?rq='.htmlspecialchars($_GET['rq']).'&bus='.htmlspecialchars(@$_GET['bus']).'&bridge='.htmlspecialchars(@$_GET['bridge']).'" target="_blank" class="button primary w-50p mob-w-80p" style="font-size: 1.35em; border-radius: 63px; margin: 0; border: 2px solid yellow; background: chocolate; padding-top: 12px; padding-bottom: 12px;">VER MÁS DETALLES &nbsp;<img src="'.$assetsLink.'images/plus.svg" style="height: 20px; margin-top: -3px;"></a>
                            </div>';
                        }
                    ?>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
<div class="modal" style="top: 0 !important;" id="loading">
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

#UPLOADER PARA ADJUNTAR ARCHIVOS ?>
<div class="modal" id="upload">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; padding: 12px; display: block;">
        <!-- PASO 1 -->
        <div style="overflow: auto; height: 100%;"><form id="uploadForm" method="post" action="gold.php?action=uploadFile&id=<?=$od?>&v1=<?=$s?>&<?=$bedge_cadena?>" enctype="multipart/form-data">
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
</div>
<form onkeypress="return pulsar(event)" id="china"></form>
<div id="portAgency"></div>
<script><?php
if ($r['estado'] == 0){ ?>
    function confActions(n){
        var opt=document.getElementById("selzCookie"+n);
        var Action=opt.options[opt.selectedIndex].value;

        if (Action == 0) {
            document.getElementById("confActions"+n).innerHTML='';
            document.getElementById("confActions"+n).setAttribute("style", "");
        } else if (Action == 1) {
            document.getElementById("confActions"+n).innerHTML='<input name="firstTime['+n+'][dat1]" type="date" value="<?=date("Y-m-d", strtotime($fecha_actual))?>" class="displayBlock center marg-0" style="border-radius: 17px;" value="">';
            document.getElementById("confActions"+n).setAttribute("style", "padding: 8px; margin-top: -13px;");
            //<button type="button" onclick="()" class="button primary w-100p marg-0" style="background: crimson; border-bottom-right-radius: 17px; border-bottom-left-radius: 17px; font-family: Titillium-Light !important; font-size: 1.05em; padding: 9px;"><img src="<?=$assetsLink?>images/check.svg" style="height: 23px; margin-top: -4px;">&nbsp; CONFIRMAR</button>
        } else if (Action == 2) {<?php
            //if ($cantidadEnvios > 1){
                $spAmount='<input type="number" name="firstTime[\'+n+\'][dat3]" class="displayBlock center marg-0" placeholder="Monto a reembolsar ($)">';
            //} ?>
            document.getElementById("confActions"+n).innerHTML='<select name="firstTime['+n+'][dat1]" class="marg-0 center center-center" style="border-top-right-radius: 17px; border-top-left-radius: 17px;"><option value="0">-- SELECCIONA MOTIVO --</option><option value="1">Tarifa incorrecta</option><option value="2">Ruta origen-destino no disponible</option><option value="3">Imposibilidad de cumplir</option><option value="4">Contenido de la carga prohibído</option><option value="5">Otro</option></select><?=@$spAmount?><input type="text" name="firstTime['+n+'][dat2]" class="displayBlock center marg-0" style="border-bottom-right-radius: 17px; border-bottom-left-radius: 17px;" placeholder="¿Algo que quieras agregar?">';
            document.getElementById("confActions"+n).setAttribute("style", "padding: 8px; margin-top: -13px;");
        }
    }
<?php } ?>
function sameAjax(action, hash, formId, setBack){
    $.ajax({
        type: 'POST',
        url: 'gold.php?action='+action+'&id=<?=urlencode($_GET['rq'])?>&<?=$bedge_cadena?>',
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

function bothDo(envio, im){
    let origen=document.getElementById('origen'+envio);
    let destino=document.getElementById('destino'+envio);

    if (im == 1) {
        destino.checked=!destino.checked;
    } else {
        origen.checked=!origen.checked;
    }
}<?php

if (isset($btnIntNotes)){ ?>
    function btnIntNotes(){
        document.getElementById("notesSaved").setAttribute("class", "invisible");
        document.getElementById("general-notes-save-btn").removeAttribute("class");
    }<?php
} ?>

//OTRAS COSAS
function upload(){ sameAjax("uploadFile", "saving", "uploadForm", true); }<?php
echo PHP_EOL; require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/disableSubmitWithEnter.js";
echo PHP_EOL; require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/formatNumber.js"; echo PHP_EOL;
?></script>
<?php $disableCartBtn=true; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>