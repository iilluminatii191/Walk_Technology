<?php if (empty($_GET['s']) OR empty($_GET['od']) OR !is_numeric($_GET['od'])){ exit("<script>window.location='../?err=violation';</script>"); } $minifier=1; $messages=true;
$here = "order-detail"; $ordetailMode=1; $useOrdersDB=1; $transactions=1; $modProf=1; $js[1]="zepto";

$bsP1='background: linear-gradient(rgb(0 21 64 / 0%), rgb(0 0 0 / 20%)), url(';
$bsP2='images/order-bg.jpg';
$bsP3=');background-size: cover;background-repeat: no-repeat;background-attachment: fixed !important;background-position: center/*top*/;';
$bodyStyle="imageFix"; $bodyjs='onhashchange="bulksguiFix()"'; //$title="Pedido ".htmlspecialchars($_GET['od']);

require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php'; $acc=mysqli_real_escape_string($ordersBD, $acid);
//if (empty(decode(decode($_GET['od'])))){ exit("Acceso inválido"); } //cod
$od=mysqli_real_escape_string($ordersBD, htmlspecialchars($_GET['od']));

#DECLARAR ESTADOS
    require "conejo_blanco.php";

#DECLARAR FUNCIÓN itemGlosa
    $cart=array(); require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/cartCore.php';

#OBTENER PEDIDO
$r=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT customer, auth_by, estado, content, seller_names, message_link, fact_data, refund_log, files, extra_fees, fulfillment_data, tracking_data, submit_date FROM pedidos WHERE order_id='$od'"));
if (empty($r)){ exit("<script>window.location='../?msg=Lo sentimos, ha ocurrido un error interno.&".$bedge_cadena."';</script>"); }
$content=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING);
$snm=json_decode($r['seller_names'], true, 512, JSON_BIGINT_AS_STRING);
$ok2ship=getItemsEnviables($r);

#COTEJAR PARTICIPACIÓN EN EL PEDIDO (SEGÚN EL PTO. DE VISTA REQUERIDO)
if ($_GET['s'] == "s"){ //lado vendedor (sALES)
    foreach ($content as $key => $value){ if ($value['vend'] == $acc){ $auth=true; break; } }
    if (!isset($auth)){ exit("<script>window.location='../?err=violation&".$bedge_cadena."';</script>"); } $s=1;
} elseif ($_GET['s'] == "c"){ //lado Cliente
    if ($r['customer'] != $acc){ exit("<script>window.location='../?".$bedge_cadena."';</script>"); } $s=0;
} else{ exit("<script>window.location='../?err=violation&".$bedge_cadena."';</script>"); } ?>
<style>input[type=radio]:checked + label, input[type=checkbox]:checked + label, .selector:active, .selected{ background-color: #9a00bf; }
input[type=radio]:checked + label.specialHover, input[type=checkbox]:checked + label.specialHover{ background-color: #6f08ff;/*#6500f2*/ }
input[type=radio]:checked + label.darkHover, input[type=checkbox]:checked + label.darkHover{ background-color: #42019e; }
h6{ margin: 0 !important; }

.mix8-bg{ background: linear-gradient(120deg, #0035d6c9, #0c0072e0); }
</style><?php

if (@$_GET['iframe'] == "board"){ $styleFixer_Board=" style='margin-top: 0; padding-top: 0;'"; }

?><div class="container mob-apply-containerv2"<?=@$styleFixer_Board?>>
    <script>
        if (location.hash == "#createShpRq-p1"){
            window.location.hash="#";
        }
    </script>
    <div class="fi-type mix9-inv-bg white-font" style="margin-bottom:12px; font-size: 1.7em; border-radius: 1px;"><?=orderStatus($r['estado'])?></div>
    <div class="shadow mix8-bg white-font" style="padding: 17px; opacity: .95; border-radius: 1px;">

        <h1 style="font-family: GlacialIndifference-Regular;"><b>PEDIDO</b> <em>#<?=$od?></em></h1>
        <hr style="margin-top: 4px;"><?php

        if ($r['estado'] > 0){ $zonasOpts=CitiesSelectOpts();
            $shippingRqs=json_decode($r['fulfillment_data'], true, 512, JSON_BIGINT_AS_STRING);
            if (!empty($shippingRqs)){
                #COMPILACIÓN DE OTS A OBTENER PARA CARGAR EL ESTADO ACTUAL
                //$c=0; $shipIn=null; $coma=null;
                foreach ($shippingRqs as $ot => $dat){
                    if ($s == true){ if ($dat['su'] != $acc){ unset($shippingRqs[$ot]); continue; } }
                    
                    //$c++; if ($c > 1){ $coma=", "; }
                    //$shipIn.=$coma.$ot;
                } //$coma=null;

                #DESPLEGAR INTERFAZ
                if (!empty($shippingRqs)){ echo'<div>
                    <h4 class="bold">Ordenes de Tranporte</h4>
                    <div class="magic-x-slider-container overflow-x-pinkStyle w-100p" style="margin-bottom: 25px;">';
                    if ($s == false){ $authCadena='&extAuth='.base64_encode("odC"); }

                    //obtener los estados genéricos ot
                    require_once $_SERVER['DOCUMENT_ROOT'] . '/account/dashboard/tracking/ot-detail/conejo_blanco.php';

                    //bucle de las ordenes de envío
                    $didShip=array();
                    foreach ($shippingRqs as $ot => $dat){ echo'
                        <div class="w3s-shadow magic-x-slider-element mob-w-100p dark-bg grid-x" style="width: 50%;line-height: 23px;border-radius: 19px;margin-right: 13px;margin-bottom: 5px;padding: 13px;height: fit-content; background-color: dodgerblue;">
                            <div class="large-3 medium-6 small-12 center" style="font-size: 1.19em;">
                                <span class="bold">N° O.T.</span><br>
                                <span>#'.$ot.'</span>
                            </div>
                            <div class="large-5 medium-6 small-12" style="font-size: 1.07em;padding: 0 5px;">
                                <p class="bold marg-0 center" style="line-height: 23px; margin-bottom: -3px !important;">Estado actual</p>
                                <p class="center marg-0 ellipsis-break">'.$otEstados[$dat['st']].'
                                <!--Pendiente de Confirmación--></p>
                            </div>
                            <div class="large-4 medium-12 small-12 centr-centro-pag">
                                <a href="../ot-detail/?rq='.$ot.'&'.$bedge_cadena.@$authCadena.'" target="_blank" class="button primary w-80p marg-0" style="border: solid #fefaff;padding: 5px;border-radius: 15px;font-size: 1.09em;">Rastrear</a>
                            </div>
                            <div class="small-12"><hr style="margin: 10px;margin-left: 0;" class="w-100p"></div>
                            <div class="small-12" style="display: none;"><center>
                                <img src="'.$assetsLink.'infinity-loader.svg" style="display: block; height: 90px;">
                                <p style="margin-top: -19px;" class="h5">Obteniendo detalles del envío...</p>
                            </center></div>';

                            //si el vendedor es el transportista, habilitar este botón
                            if (isset($dat['b']) && $dat['su'] == $acc){ echo'
                                <div class="small-12 acordeon change-Scrolldown">
                                    <input type="checkbox" onclick="window.location.href=\'../ot-detail/?rq='.$ot.'&'.$bedge_cadena.'\';" name="items" id="shipping'.$ot.'-stateAc">
                                    <label for="shipping'.$ot.'-stateAc" class="acordeon-titulo specialHover" style="margin: 0; border-radius: 7px; margin-bottom: 7px;">Cambiar estado del envío <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down"></label>
                                    <div class="acordeon-content marg-0"></div>
                                </div>'; $disableShippingBtns=true;
                            } echo'

                            <div class="small-12 acordeon change-Scrolldown">
                                <input type="checkbox" name="items" id="shipping'.$ot.'-contentAc">
                                <label for="shipping'.$ot.'-contentAc" class="acordeon-titulo specialHover marg-0" style="border-radius: 7px;">Ver contenido del envío <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down"></label>
                                <div class="acordeon-content">';
                                    foreach ($dat['items'] as $itemKey => $cantidad){
                                        //compilar ítems para desparecerlos del mapa de cumplimiento
                                        if ($s == true){ @$didShip[$itemKey]+=$cantidad; }

                                        #generar interfaz que muestra el ítem
                                        $ct=$content[$itemKey]['cont']; echo'
                                        <div class="grid-x grid-padding-x" style="border-radius: 5px; background-color: #0f49d2; margin-bottom: 3px;">
                                            <div class="medium-2 small-3 cell centr-centro-pag"><img src="'.imageSrcMaker($ct['itmType'], $ct['itmImag']).'" onerror="this.src=\''.$errImg_link.'\';" style="border-radius: 5px; max-height: 60px; max-width: 100%;" alt="IMG"></div>
                                            <div class="medium-10 small-9" style="padding: .9375rem 0;">
                                                <a href="'.linkMaker($ct['itmType'], $ct['itmNumb']).'" target="_blank" class="white-font wf-hover"><span class="ellipsis-break" style="display: block; line-height: 19px; font-size: 1.3em; font-family: Titillium-Bold;">'; //$ct['quantit']
                                                    if (!empty($cantidad)){ echo'
                                                        <span class="cursiva" style="font-family: Titillium-Light;">(x'.$cantidad.')</span> &nbsp;';
                                                    } echo mb_strtoupper($ct['itmName']).'
                                                </span></a>
                                                <!--<b>Variables</b> --><span class="green ellipsis-break">'.itemGlosaComas($ct).'</span>
                                            </div>
                                        </div>';
                                    } echo'
                                </div>
                            </div>';

                            if (!isset($disableShippingBtns)){
                                if ($s == true){ //si es el vendedor
                                    $nextSizes=6; $padding4TheFirst="margin-right: 3px;";
                                } else{ $nextSizes=12; } echo'

                                <div class="medium-'.$nextSizes.' small-12 acordeon change-Scrolldown">
                                    <div class="mob-cardnomargin" style="'.@$padding4TheFirst.'">
                                        <input type="checkbox" name="shippingBtns" id="shippingBtns'.$ot.'-1">
                                        <label for="shippingBtns'.$ot.'-1" class="acordeon-titulo specialHover" style="margin: 0; border-radius: 7px; margin-top: 7px;">Transportista <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down"></label>
                                        <div class="acordeon-content marg-0">
                                            banana
                                        </div>
                                    </div>
                                </div>'; if (isset($padding4TheFirst)){ unset($padding4TheFirst); }

                                if ($s == true){ echo'
                                    <div class="medium-'.$nextSizes.' small-12" style="padding-left: 3px;">
                                        <input type="checkbox" name="shippingBtns" onclick="window.open(\'/account/dashboard/pdfGen/shippingLabel.php\', \'_blank\');" id="shippingBtns'.$ot.'-2">
                                        <label for="shippingBtns'.$ot.'-2" class="acordeon-titulo" style="margin: 0; border-radius: 7px; margin-top: 7px;">Imprimir etiqueta/s <img src="'.$assetsLink.'images/print.svg" class="ac-lab-down"></label>
                                    </div>';
                                }
                            } else{ unset($disableShippingBtns); } echo'
                        </div>';
                    } echo'

                    </div></div>';
                }
                ############ PARA CARGA ASÍNCRONA ##############
                #$getter=mysqli_query($ordersBD, "SELECT rq_id, estado FROM shipping_rqs WHERE rq_id IN ($shipIn)");
                #if (@mysqli_num_rows($getter)){ while ($ot=mysqli_fetch_assoc($getter)){aw} }
                #################################################
            }
        }

        if ($r['estado'] > 0 && $s == true){
            if ($r['estado'] == 1 OR $r['estado'] == 2 OR $r['estado'] == 4){ $chk="checked"; } //si está pagado, en proceso o parcialmente anulado, se podría ver el mapa

            if ($r['estado'] != 5){ echo'
                <div style="margin-bottom: 26px; background: indigo; border-radius: 15px;">
                    <div class="acordeon change-Scrolldown" style="border-radius: 15px; position: relative;">
                        <input type="checkbox" name="mapa" id="mapa-cumplimiento" '.@$chk.'>
                        <label for="mapa-cumplimiento" class="acordeon-titulo specialHover" style="border-radius: 7px; font-family: Titillium-Bold; margin: 0; position: relative; background: linear-gradient(33deg, #9e59ff, #8800ff); color: #f6f8ff !important;"><img src="'.$assetsLink.'images/map.svg" style="height: 23px;margin-top: -5px;">&nbsp; MAPA DE CUMPLIMIENTO <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down"></label>
                        <div class="acordeon-content" style="position: relative; /*background: darkslateblue;*/ border-bottom-right-radius: 15px; border-bottom-left-radius: 15px;">
                            <!--<div style="margin-top: 15px;"></div>-->';

                $daddyCounter=0; echo'<script>var fMap = new Array();</script>';
                $cEnvio=0; $cRT=0; $cRTX=0; $cDIG=0; $cAc=0; //print_r($content['shipping'][$acc]);
                foreach ($content['shipping'][$acc] as $shipWay => $bananas){
                    foreach ($bananas as $shipId => $infer){
                        foreach ($infer as $originAdrid => $infur) {
                            foreach ($infur as $destinationAdrid => $inff) {

                                #precompilar ítems a desaparecer (en base a los envíos)
                                if (!empty($didShip)){
                                    foreach ($inff['items'] as $key => $itemKey){
                                        if (@$didShip[$itemKey] >= @$ok2ship[$itemKey]){
                                            unset($inff['items'][$key]);
                                            $skipFMAP[$itemKey]=true;
                                        }
                                    } if (empty($inff['items'])){ continue; }
                                }

                                #definir nombre del tipo de envio
                                if ($shipWay == "wd" OR $shipWay == "ws" OR $shipWay == "ss" OR $shipWay == "ts" OR $shipWay == "delivery"){
                                    $shipWayNm="Envío"; $cEnvio++; $counterVar="cEnvio";
                                } elseif ($shipWay == "rt"){ $shipWayNm="Retiro en Tienda"; $cRT++; $counterVar="cRT"; }
                                elseif ($shipWay == "rtx"){ $shipWayNm="Ir a punto de encuentro"; $cRTX++; $counterVar="cRTX"; }
                                elseif ($shipWay == "dig"){ $shipWayNm="Cumplimiento a Distancia"; $cDIG++; $counterVar="cDIG"; $hideDetails=true; }
                                else{ $shipWayNm="Por acordar"; $cAc++; $counterVar="cAc"; $hideDetails=true; }

                                #Mostrar recordatorio
                                if (@$cEnvio == 1){
                                    echo'<div style="border-radius: 23px;background: blueviolet;padding: 2%;margin-bottom: 10px;">
                                        <p style="font-family: Titillium-Bold;font-size: 1.09em;margin: 0;"><img src="'.$assetsLink.'images/lightbulb-regular.svg" style="height: 19px;margin-top: -3px;"> RECUERDA</p>
                                        <div style="padding: 0 1%;"><b>Los envíos deben ser generados <u>con el botón "GENERAR ENVÍOS"</u></b>, ya que el dinero será liberado directamente al transportista<!-- y las tarifas solo serán respetadas dentro de la plataforma-->.</div>
                                    </div>'; //podrán ser respetadas si generas el envío dentro de la plataforma
                                }

                                #GENERAR INTERFAZ
                                $daddyCounter++; echo'
                                <div style="margin-bottom: 15px;" id="mapFather'.$daddyCounter.'">
                                    <div class="h4 white-font" style="font-family: Titillium-Regular; letter-spacing: .2px; padding: .5px 15px; border-top-left-radius: 11px; border-top-right-radius: 11px; margin-bottom: 0; width: fit-content; z-index: 999; position: relative; background: #f1004d; border-bottom-right-radius: 9px;">'.$shipWayNm.' '.$$counterVar.'</div>
                                    <div class="lightdark-bg" style="border-top-right-radius: 11px; border-bottom-right-radius: 11px; border-bottom-left-radius: 11px;">
                                        <div class="medium-container" style="padding: 0; padding-bottom: 13px;">';
                                            if (!isset($hideDetails)){ echo'
                                                <div class="grid-x" style="padding-top: 9px;">
                                                    <div class="medium-9 small-12">
                                                        <div class="small-only"><br></div>
                                                        <div class="small-centr-centro-pag">
                                                            <h4 class="marg-0"><img src="'.$assetsLink.'images/info-circle.svg" style="height: 29px;margin-top: 1px;margin-bottom: 6px;">&nbsp; <b>Información</b></h4>
                                                        </div>
                                                        <hr class="marg-0" style="margin-right: 5px !important;">
                                                        <div class="grid-x" style="font-size: 1.08em;">';
                                                            if (@$inff['inf0']['type'] == "rt"){ $medio="Tienda Seleccionada"; }
                                                            elseif (@$inff['inf0']['type'] == "rtx"){ $medio="Encontrarse en"; }
                                                            else{ $medio="Transportista Seleccionado"; $loadD=1; }

                                                            if (empty(@$inff['inf0']['name'])){
                                                                $inff['inf0']['name']="Delivery del vendedor";
                                                            } echo'

                                                            <div class="large-6 medium-4 small-12" style="padding: 5px;">
                                                                <div class="bold">'.$medio.'</div>
                                                                <div class="cursiva">'.@$inff['inf0']['name'].'</div>
                                                            </div>';

                                                            if (!isset($loadD)){ echo'
                                                                <div class="large-6 medium-4 small-12" style="padding: 5px;">
                                                                    <div class="bold">Nombre del comprador<!-- &nbsp;<a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                                                                        <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 23px; margin-top: -6px;">
                                                                        <span class="dark-font tipContent">Revisa los mensajes del comprador, en ocasiones puede que otra persona sea la que vaya a retirar y dejó un mensaje.</span>
                                                                    </a>--></div>
                                                                    <div class="cursiva">'.ucwords(mb_strtolower(getName($r['customer'], null))).'</div>
                                                                </div>';
                                                            }

                                                            if (isset($loadD)){ //Mostrar datos de la entrega
                                                                $ruta=@$inff['address'];
                                                                if (!empty($ruta)){ echo'
                                                                    <div class="large-6 medium-4 small-12" style="padding: 5px;">
                                                                        <div class="bold">Destinatario</div>
                                                                        <div class="cursiva">'.@$ruta['destinatario'].'</div>
                                                                    </div>
                                                                    <div class="large-6 medium-4 small-12" style="padding: 5px;">
                                                                        <div class="bold">Dirección</div>
                                                                        <div class="cursiva">'.@$ruta['direccion'].', '.$zonasOpts[@$ruta['zona']].'</div>
                                                                    </div>';
                                                                    if (!empty(@$ruta['cod_postal'])){ echo'
                                                                        <div class="large-6 medium-4 small-12" style="padding: 5px;">
                                                                            <div class="bold">Código Postal</div>
                                                                            <div class="cursiva">'.@$ruta['cod_postal'].'</div>
                                                                        </div>';
                                                                    } echo'
                                                                    <div class="large-6 medium-4 small-12" style="padding: 5px;">
                                                                        <div class="bold">Teléfono</div>
                                                                        <div class="cursiva">'.@$ruta['tel'].'</div>
                                                                    </div>';
                                                                }
                                                            } echo'

                                                        </div>
                                                    </div>
                                                    <div class="medium-3 small-12">
                                                        <div class="small-centr-centro-pag">
                                                            <h4 class="marg-0"><img src="'.$assetsLink.'images/receipt.svg" style="height: 29px;margin-top: 1px;margin-bottom: 6px;">&nbsp; <b>Costos</b></h4>
                                                        </div>
                                                        <hr class="marg-0">
                                                        <div style="font-size: 1.08em; padding: 5px;"><b>Tarifa:</b> $'.number_format(@$inff['inf0']['price'], 0, ',', '.').'<br></div>
                                                    </div>
                                                </div>';
                                                $nxP="margin-top: 10px !important;";
                                            } else{ $nxP="padding-top: 9px;"; unset($hideDetails); } echo'

                                            <h4 class="marg-0" style="'.$nxP.'"><img src="'.$assetsLink.'images/dice-d20.svg" style="height: 29px;margin-top: 1px;margin-bottom: 6px;">&nbsp; <b>Contenido</b></h4>
                                            <hr class="marg-0">
                                            <div class="grid-x" style="border-radius: 17px;">';

                                $itC=0;
                                foreach ($inff['items'] as $key => $itemKey){ $cont=$content[$itemKey]; $itC++; echo'
                                    <script>var mapItem'.$itemKey.'Father='.$daddyCounter.';</script>
                                    <div class="large-6 medium-12 cell" id="mapItem'.$itemKey.'">
                                        <div class="card shadow-oneside hov-theme-hover cart-card white-font" style="background-image: url('.$assetsLink.'cartItmCover.svg), url('.imageSrcMaker($cont['cont']['itmType'], $cont['cont']['itmImag']).'); border-radius: 7px;">
                                            <div class="ccart-style ie-ccart-patch">
                                                <div class="grid-x">
                                                    <div class="small-12 centr-centro-pag">
                                                        <h4 class="bold name"><a href="'.linkMaker($cont['cont']['itmType'], $cont['cont']['itmNumb']).'" class="white-font wf-hover">'.mb_strtoupper($cont['cont']['itmName']).'</a></h4>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="overflow-x-pinkStyle" style="min-height: 84px; max-height: 84px; overflow-y: auto; overflow-x: hidden;">
                                                    <ul>';
                                                        //if (!empty($cont['cont']['quantit'])){ echo'<li><h6><b>Cantidad:</b> '.$cont['cont']['quantit'].'</h6></li>'; }
                                                        if (is_numeric(@$ok2ship[$itemKey])){
                                                            echo'<li><h6><b>Cantidad pendiente:</b> '.$ok2ship[$itemKey].'</h6></li>';
                                                        }
                                                        itemGlosa($cont['cont']); echo'
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>';
                                } echo'

                                <script>fMap['.$daddyCounter.']='.$itC.';</script>
                                </div></div></div></div>';
                            }
                        }
                    }
                }

                if ($daddyCounter == 0){ echo'
                    <script>
                        let urgent=document.getElementById(\'mapa-cumplimiento\'); urgent.checked = !urgent.checked;
                    </script>
                    <center>
                        <h3 class="marg-0"><b>¡Excelente 🎉!</b></h3>
                        <h4 class="marg-0">Al parecer no queda nada pendiente 👏👌
                        <h5 class="cursiva" style="margin-bottom: 20px;">(Si tienes cosas que terminar o despachar, debes hacerlo)</h5></h4>
                    </center>';
                }

                echo'</div></div></div>';
            }
        } ?>

        <?php if ($s == false){ //solo el cliente puede ver los reembolsos pendientes
            $rfLog=json_decode($r['refund_log'], true, 512, JSON_BIGINT_AS_STRING);
            if (!empty($rfLog)){ echo'
                <div id="div-reembolsos">
                    <h4 class="bold">Reembolsos pendientes</h4>
                    <div class="magic-x-slider-container overflow-x-pinkStyle w-100p" style="margin-bottom: 25px;">';
                    foreach ($rfLog as $refundRqId => $inf){
                        if (isset($inf['st'])){ //si se actualizó el caché del estado hubo movimientos
                            continue;
                        }
                        if (@$inf['s'] == false){ $cm="Reembolso completo"; }
                        else{
                            $vendedor=@$snm[@$inf['s']];
                            if (empty($vendedor)){ $vendedor="un vendedor"; }
                            $cm="Emitido por ".$vendedor;
                        } echo'
                        <div class="w3s-shadow magic-x-slider-element mob-w-50p small-w-100p dark-bg" style="width: 25%; line-height: 23px; border-radius: 19px; margin-right: 13px; margin-bottom: 5px; background-color: dodgerblue;">
                            <p style="font-family: Titillium-Bold; font-size: 1.43em;" class="center marg-0">$'.number_format(@$inf['am'], 0, ',', '.').'</p>
                            <p class="center ellipsis-break marg-0 bold" style="margin-top: -4px !important; margin-bottom: 5px !important; margin-right: 3px; margin-left: 3px;">'.$cm.'</p>

                            <a onclick="refundOps('.$refundRqId.')" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font marg-0" style="font-family: Titillium-Bold; font-size: 1.3em;border-bottom-left-radius: 19px; border-bottom-right-radius: 19px; padding: 9px;">REVISAR</a>
                        </div>'; $fcRefunds=true;
                    }
                    if (!isset($fcRefunds)){ echo'
                        <script>document.getElementById("div-reembolsos").setAttribute("style", "display: none;");</script>';
                    } echo'
                    </div>
                </div>';
            }
                
        }

        $extraFees=json_decode($r['extra_fees'], true, 512, JSON_BIGINT_AS_STRING);
        if (!empty($extraFees)){
            $conceptos[0]="Envío"; $conceptos[1]="Otro";
            $i=0; foreach ($extraFees as $xfKey => $data){
                if (@$data['estado'] != 0){ continue; } $i++;
                if ($i == 1){ echo'<div><h4 class="bold">Pagos adicionales pendientes</h4><div class="magic-x-slider-container overflow-x-pinkStyle w-100p" style="margin-bottom: 25px;">'; } echo'

                <div class="w3s-shadow magic-x-slider-element mob-w-50p small-w-100p dark-bg" style="width: 25%; line-height: 23px; border-radius: 19px; margin-right: 13px; margin-bottom: 5px; height: fit-content; background-color: dodgerblue;">
                    <p style="font-family: Titillium-Bold;font-size: 1.43em;" class="center marg-0">$'.number_format(@$data['monto'], 0, ',', '.').'</p>
                    <p class="center ellipsis-break marg-0 bold" style="margin-top: -4px !important; margin-bottom: 5px !important; margin-right: 3px; margin-left: 3px;">Para '.@$snm[$data['sellr']].'</p>
                    <p class="w-100p center marg-0" style="background: crimson;">Concepto: '.@$conceptos[$data['ctype']].'</p>';
                    if (!empty(@$data['comsg'])){ echo'
                        <p class="center" style="margin: 5px 3px; margin-top: 3px;">'.$data['comsg'].'</p>';
                    } echo'
                    <a href="//walktechnology.cl/s?pl='.encode($data['payId']).'" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font marg-0" style="font-family: Titillium-Bold;font-size: 1.3em;border-bottom-left-radius: 19px;border-bottom-right-radius: 19px;padding: 9px;">IR A PAGAR</a>
                </div>';
            }
            if ($i > 0){ echo'</div></div>'; }
        }
        ?>

        <div class="grid-x">
            <div class="large-3 small-12 cell border-leftside-ocDetail" style="padding-right: 14px;">
                <label><b>Fecha del Pedido:</b></label>
                <?=date("d-m-Y H:i", strtotime($r['submit_date']))?>hrs.<br><br>

                <!--<a href="" class="button secondary w-100p" style="padding: 9px;font-size: 1.09em;border-radius: 20px;font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/pen-dark.svg" style="height: 23px; margin-top: -4px;">&nbsp; EDITAR PEDIDO</a>-->
                <?php if ($s == true && $r['estado'] > 0 && $r['estado'] < 5){ echo'
                    <a href="#createShpRq-p1" class="button secondary w-100p white-font" style="padding: 9px; font-size: 1.09em; border-radius: 20px; font-family: Titillium-Bold; background: #ff0075;"><img src="'.$assetsLink.'images/dolly-white.svg" style="height: 23px; margin-top: -4px;">&nbsp; GENERAR ENVÍOS</a>';
                }

                if ($s == false && (($r['estado'] > 0 && $r['estado'] < 3) OR $r['estado'] == 4)){ echo'
                    <a onclick="feedback(true)" class="button secondary w-100p white-font" style="padding: 9px; font-size: 1.09em; border-radius: 20px; font-family: Titillium-Bold; background: #ff0075;"><img src="'.$assetsLink.'images/check-solid.svg" style="height: 23px; margin-top: -4px;">&nbsp; CONFIRMAR RECEPCIÓN CONFORME</a>
                    <a onclick="feedback(false)" class="button secondary w-100p white-font" style="padding: 9px; font-size: 1.09em; border-radius: 20px; font-family: Titillium-Bold; background: #e80000;"><img src="'.$assetsLink.'images/thumbs-down.svg" style="height: 23px; margin-top: -4px;">&nbsp; TENGO PROBLEMAS CON EL PEDIDO</a>';
                }

                //if ($s == true){ //solo los vendedores pueden subir archivos
                    echo'<a href="#upload" class="button secondary w-100p white-font" style="padding: 9px; font-size: 1.09em; border-radius: 20px; font-family: Titillium-Bold; background-color: #370182;"><img src="'.$assetsLink.'images/file-upload.svg" style="height: 23px; margin-top: -4px;">&nbsp; ADJUNTAR ARCHIVOS</a>';
                //}
                
                if (($s == false && $r['estado'] == 1) OR ($s == true && $r['estado'] > 0 && $r['estado'] < 5)){ //para futura versión, cuando el pedido no está pagado aún, este botón (disponible solo para el vendedor) pondrá el pedido en estado de anulado (y cancelará las solicitudes de pago)
                    if ($r['estado'] == 1){ $fc="anularPedido()"; } //pagado
                    else{ $fc="openRefundP1()"; }
                    echo'<button type="button" onclick="'.$fc.'" class="button primary w-100p white-font" style="padding: 9px; font-size: 1.09em; border-radius: 20px; font-family: Titillium-Bold;"><img src="'.$assetsLink.'images/times.svg" style="height: 23px; margin-top: -4px;">&nbsp; ANULAR TODO EL PEDIDO</button>'; unset($fc);
                }

                ?><h3 style="border-bottom: 2px solid #fefaff; line-height: 33px; font-family: Titillium-Bold;"><b>Información de Facturación</b></h3>
                <ul class="chevron2right-list" style="font-size: 1.17em;"><?php
                    $fd=json_decode($r['fact_data'], true, 512, JSON_BIGINT_AS_STRING);
                    if (@$fd['tp'] == 0){ //boleta
                        echo'<li style="line-height: 27px;"><b><u>EMITIR:</u></b>&nbsp; BOLETA</li>';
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
                ?></ul><?php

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

                        $link=$orderAttchs_dir.$dat['file']; echo'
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
                if ($s == true){ $bindSeller=$acc; ?>
                    <div style="padding: 14px;background:#ff00af;margin-bottom: 17px;border-radius: 14px;">
                        <span style="font-family: Titillium-Bold;font-size: 1.19em;">RECUERDA:</span>
                        <ul style="line-height: 23px;">
                            <li>Para saber como cumplir con el pedido, <b>revisa el mapa de cumplimento</b>.</li>
                            <li><b><u>Cambiar el estado del pedido</u></b> cuando comienzes a procesar el pedido <em>(los ítems marcados como "<?=$estados[0]?>" pueden ser cancelados en cualquier momento por el cliente)</em>.</li>
                            <li><b>Generar los envíos <u>lo más pronto posible</u></b> par evitar cargos inesperados al despachar.</li>
                            <li><b>Si vas a facturar o emitir boleta, <u>NO DEBES INCLUIR LOS GASTOS DE ENVÍO</u> (a menos que tú realices la entrega)</b>.</li>
                            <li>Las cantidades enteras <em>(1, 2, 3, etc.)</em> <b>NO DEBEN TENER PUNTOS NI COMAS</b>. Si tiene punto o coma, el número es decimal.</li>
                        </ul>
                    </div><?php
                }

                function icoLoc($ico){ global $assetsLink; return $assetsLink.'images/'.$ico.'.svg'; }
                $display=makeDisplay($content, @$bindSeller);
                $refunds=json_decode($r['refund_log'], true, 512, JSON_BIGINT_AS_STRING);
                $history=json_decode($r['tracking_data'], true, 512, JSON_BIGINT_AS_STRING);

                $bgPrs=0; $bgSvs=0; $bgShps=0; $bgExp=0; $bgRfs=0; $bgRec=0;

                if (empty($snm) && $s == false){ $updSellerNames=true; }
                $cc=0; foreach ($display as $seller => $ct){ $cc++;
                    $sellers[$seller]=$cc; //array sellers es para el js para mostrar los mensajes
                    if (empty($snm[$seller])){ $snm[$seller]=mb_strtoupper(directProfileName($seller)); }
                    if ($cc > 1){ $top=' style="margin-top: 24px;"'; }

                    if ($s == true && @$_GET['iframe'] == "board"){ $id4board=" id='soldItems'"; }
                    ?><div<?=@$top?><?=@$id4board?>>
                        <div class="h4" style="font-family: Titillium-Regular; letter-spacing: .2px; padding: .5px 15px; border-top-left-radius: 11px; border-top-right-radius: 11px; margin-bottom: 0; width: fit-content; z-index: 999; /*position: relative;*/ background: #f1004d; border-bottom-right-radius: 9px;"><a target="_blank" href="/profile/?id=<?=encode($seller)?>" class="white-font wf-hover"><?=$snm[$seller]?></a></div>

                        <div class="dark-bg" style="border-top-right-radius: 11px; border-bottom-right-radius: 11px; border-bottom-left-radius: 11px;">
                            <div style="padding: 15px;"><?php
                                $productos=0; $servicios=0; $envio=0; $reembolsos=0; $extraCharges=0;
                                foreach ($ct as $key => $cont){
                                    #REVISAR ESTADO
                                    $thisEstado=0; $historyy="Sin movimientos"; $historyClass="centr-centro-pag";
                                    if (!empty($history)) {
                                        foreach ($history as $keyY => $regs){ $ok=false;
                                            if ($key != $keyY){ continue; } //buscar el ítem actual en el historial
                                            foreach ($display as $sllr => $nxtArr){ //buscar que el ítem esté en el display
                                                foreach ($nxtArr as $keyCf => $ddd){
                                                    if ($keyCf == $keyY){ $ok=true; break 2; }
                                                }
                                            }
                                            if ($ok == true){
                                                $lastK=array_key_last($regs); $thisEstado=$regs[$lastK]['st']; //aceder al último movimiento

                                                if ($s == true){
                                                    $varName="stChk".$thisEstado; $$varName="checked=''";

                                                    #en estado 5 el mapa se oculta, por lo que el js lanzaría errores de que no existen
                                                    if ($thisEstado == -1 && $r['estado'] != 5){
                                                        if (isset($skipFMAP[$key])){ continue; } echo'
                                                        <script>
                                                            document.getElementById("mapItem'.$key.'").setAttribute("class", "invisible");
                                                            fMap[mapItem'.$key.'Father]-=1;
                                                            if (fMap[mapItem'.$key.'Father] == 0){
                                                                document.getElementById("mapFather"+mapItem'.$key.'Father).setAttribute("class", "invisible");
                                                            }
                                                        </script>';
                                                    }
                                                } else{
                                                    $thisHistory=null; krsort($regs);
                                                    foreach ($regs as $ky => $ct){
                                                        $estadoActual=@$estados[$ct['st']];
                                                        if (!empty($ct['cm'])){ $comment=" <em>(".htmlentities($ct['cm'], ENT_QUOTES).")</em>"; } else{ $comment=null; }
                                                        $fecha=date("d / m / Y", strtotime($ct['dt']))." a las ".date("H:i", strtotime($ct['dt']))."hrs.";

                                                        $thisHistory.='<span class="w-100p displayBlock"><b>'.$fecha.'</b> | '.$estadoActual.$comment.'</span>';
                                                    }
                                                    if (!is_null($thisHistory)){
                                                        $historyClass=null;
                                                        $historyy=minify_html($thisHistory);
                                                        unset($thisHistory);
                                                    } else{ $historyClass=null; $historyy=null; }
                                                }
                                            } else{
                                                $thisEstado=0; $historyy="Sin movimientos";
                                                $historyClass="centr-centro-pag";
                                            }
                                        }
                                    }

                                    #GENERAR UI
                                    echo'
                                    <div class="acordeon change-Scrolldown" style="margin-bottom: 10px;">
                                        <input type="radio" name="items" id="it'.$key.'-seller'.$cc.'">
                                        <label for="it'.$key.'-seller'.$cc.'" class="acordeon-titulo specialHover marg-0" style="padding: 0 !important; border-radius: 7px;">
                                            <div class="grid-x grid-padding-x">
                                                <div class="medium-2 small-3 cell centr-centro-pag"><img src="'.imageSrcMaker($cont['cont']['itmType'], $cont['cont']['itmImag']).'" style="border-radius: 5px; max-height: 60px; max-width: 100%;" alt="IMG" onerror="this.src=\''.$errImg_link.'\';"></div>
                                                <div class="large-6 medium-7 small-9" style="padding: .9375rem 0;">
                                                    <a href="'.linkMaker($cont['cont']['itmType'], $cont['cont']['itmNumb']).'" target="_blank" class="white-font wf-hover"><span class="ellipsis-break" style="display: block; line-height: 19px; font-size: 1.3em;font-family: Titillium-Bold;">'.mb_strtoupper($cont['cont']['itmName']).'</span></a>
                                                    <b>Estado:</b> <span class="green" id="status'.$key.'">'.$estados[$thisEstado].'</span>
                                                </div>
                                                <div class="large-4 medium-3 small-12 cell small-centr-centro-pag" style="display: flex; justify-content: flex-end; align-items: center;">
                                                    <div>
                                                        <span style="float: right; margin-left: 5px;">Ver Detalle</span>
                                                        <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                                                    </div>
                                                </div>
                                            </div>
                                        </label>';
                                    $details='
                                    <b>Precio:</b> $'.number_format($cont['cont']['unitPri'], 0, ',', '.').'<br>';
                                    if (!empty($cont['cont']['quantit'])){ $details.='<b>Cantidad Comprada:</b> '.$cont['cont']['quantit'].'<br>'; } $details.='
                                    <b>Subtotal:</b> $'.number_format($cont['cont']['totalPr'], 0, ',', '.');

                                    #VERIFICAR REEMBOLSOS DEL ÍTEM
                                    if (!empty($refunds)){ $thisItemRefs=0;
                                        foreach ($refunds as $refundId => $refCont){
                                            if (isset($refCont['ct'][$key])){
                                                $am=@$refCont['ct'][$key]['am'];
                                                
                                                $reembolsos+=$am;
                                                $thisItemRefs+=$am;
                                            }
                                        }
                                        if (@$thisItemRefs > 0){ $details.='
                                            <br><b>Reembolsos:</b> -$'.number_format($thisItemRefs, 0, ',', '.');
                                            unset($am);
                                        }
                                    }

                                    #INFO DE ENVÍO
                                    if (!empty($cont['inf0']['price'])){
                                        if (isset($cont['inf0']['type'])){ $nm="Retiro en"; }
                                        else{ $nm="Envío"; }

                                        if (empty(@$cont['inf0']['name'])){ //if similar al de arriba (transportista seleccionado)
                                            $cont['inf0']['name']="Delivery del vendedor";
                                        } $details.='<br>

                                        <b>'.$nm.':</b> '.mb_strtoupper(@$cont['inf0']['name']); //.' ($'.number_format($cont['inf0']['price'], 0, ',', '.').')'//$envio+=$cont['inf0']['price'];
                                    }

                                    if ($cont['cont']['itmType'] == 1){
                                        $productos+=$cont['cont']['totalPr'];
                                    } else{
                                        $servicios+=$cont['cont']['totalPr'];
                                    }

                                    if ($s == false){ //VISTA CLIENTE
                                        echo'<div class="acordeon-content grid-x grid-padding-x">
                                                <div class="small-2 centr-centro-pag">
                                                    <img src="'.icoLoc($estIco[$thisEstado]).'" style="height: 53px;" id="ico'.$key.'">
                                                </div>
                                                <div class="small-10">
                                                    <h5 class="marg-0" style="font-family: Titillium-Bold;">Estado</h5>
                                                    <h3 style="margin-top: -9px;" id="stMayusLabel'.$key.'">'.mb_strtoupper($estados[$thisEstado]).'</h3>
                                                </div>

                                                <div class="large-4 medium-5 small-12">
                                                    <fieldset style="border: solid;">
                                                        <legend style="font-size: 1.23em; padding: 0 3px; margin: 0; font-family: Titillium-Bold;">Detalles</legend>'.
                                                        $details
                                                        .'<ul class="marg-0" style="list-style: none !important;">'; itemGlosa($cont['cont']); echo'</ul>
                                                    </fieldset>
                                                </div>
                                                <div class="large-8 medium-7 small-12 cell small-cell-0">
                                                    <fieldset style="border: solid; height: 100%;">
                                                        <legend style="font-size: 1.23em; padding: 0 3px; margin: 0; font-family: Titillium-Bold;"><img src="'.$assetsLink.'images/angle-double-right.svg" style="height: 33px;">&nbsp; Historial de Movimientos</legend>
                                                        <div class="'.$historyClass.'" style="height: 100%;">'.$historyy.'</div>
                                                    </fieldset>
                                                </div>
                                            </div>';
                                    } else{ //VISTA VENDEDOR
                                        echo'<div class="acordeon-content grid-x grid-padding-x">
                                                <div class="small-12">';
                                                $detailDivSizes="large-4 medium-5 small-12";
                                                if ($r['estado'] == 5 OR $thisEstado == -1){ //anulado
                                                    echo'</div>
                                                    <div class="small-2 centr-centro-pag">
                                                        <img src="'.icoLoc($estIco[-1]).'" style="height: 53px;">
                                                    </div>
                                                    <div class="small-10">
                                                        <h5 class="marg-0" style="font-family: Titillium-Bold;">Estado</h5>
                                                        <h3 style="margin-top: -9px;">'.$estados[-1].'</h3>';
                                                        $detailDivSizes="small-12";
                                                } elseif ($r['estado'] > 0 && $r['estado'] < 5){ //Solo si ya está pagado y no está anulado (5; ítem anulado=-1)
                                                    echo'<h5 class="marg-0 center" style="font-family: Titillium-Bold;">CAMBIAR ESTADO A...</h5>
                
                                                    <div class="magic-x-slider-container overflow-x-pinkStyle w-100p" style="border-top-left-radius: 30px !important;border-top-right-radius: 30px !important;">

                                                        <input type="radio" onclick="changeEstado(0, '.$key.')" id="estSelectorItem'.$key.'-0" name="method'.$key.'" required disabled '.@$stChk0.'>
                                                        <label class="magic-x-slider-element mob-w-30p small-w-45p dark-bg invisible" style="width: 20%;line-height: 23px;" for="estSelectorItem'.$key.'-0"><center>
                                                            <img src="'.icoLoc($estIco[0]).'" style="height: 40px; margin-top: 6px; display: block;">
                                                            '.$estados[0].'
                                                        </center></label>

                                                        <input type="radio" onclick="changeEstado(1, '.$key.')" id="estSelectorItem'.$key.'-1" name="method'.$key.'" required '.@$stChk1.'>
                                                        <label class="magic-x-slider-element mob-w-30p small-w-45p" style="width: 20%;" for="estSelectorItem'.$key.'-1"><center>
                                                            <img src="'.icoLoc($estIco[1]).'" style="height: 40px; margin-bottom: -6px; margin-top: 6px; display: block;">
                                                            '.$estados[1].'
                                                        </center></label>';

                                                        //if ($cont['cont']['itmType'] != 2){ //si no es servicio
                                                            echo'<input type="radio" onclick="changeEstado(2, '.$key.')" id="estSelectorItem'.$key.'-2" name="method'.$key.'" required '.@$stChk2.'>
                                                            <label class="magic-x-slider-element mob-w-30p small-w-45p" style="width: 20%;" for="estSelectorItem'.$key.'-2"><center>
                                                                <img src="'.icoLoc($estIco[2]).'" style="height: 40px; margin-bottom: -6px; margin-top: 6px; display: block;">
                                                                '.$estados[2].'
                                                            </center></label>
                    
                                                            <input type="radio" onclick="window.location.hash=\'#createShpRq-p1\'" id="estSelectorItem'.$key.'-3" name="method'.$key.'" required '.@$stChk3.'>
                                                            <label class="magic-x-slider-element mob-w-30p small-w-45p" style="width: 20%;" for="estSelectorItem'.$key.'-3"><center>
                                                                <img src="'.icoLoc($estIco[3]).'" style="height: 40px; margin-bottom: -6px; margin-top: 6px; display: block;">
                                                                '.$estados[3].'
                                                            </center></label>';
                                                        //}
                                                        echo'

                                                        <input type="radio" onclick="changeEstado(4, '.$key.')" id="estSelectorItem'.$key.'-4" name="method'.$key.'" required '.@$stChk4.'>
                                                        <label class="magic-x-slider-element mob-w-30p small-w-45p" style="width: 20%;" for="estSelectorItem'.$key.'-4"><center>
                                                            <img src="'.icoLoc($estIco[4]).'" style="height: 40px; margin-bottom: -6px; margin-top: 6px; display: block;">
                                                            '.$estados[4].'
                                                        </center></label>';

                                                        //if ($cont['cont']['itmType'] != 2){ //si no es servicio
                                                            echo'<input type="radio" onclick="changeEstado(5, '.$key.')" id="estSelectorItem'.$key.'-5" name="method'.$key.'" required '.@$stChk5.'>
                                                            <label class="magic-x-slider-element mob-w-30p small-w-45p" style="width: 20%;line-height: 23px;" for="estSelectorItem'.$key.'-5"><center>
                                                                <img src="'.icoLoc($estIco[5]).'" style="height: 40px;/* margin-bottom: -6px; */margin-top: 6px;display: block;">
                                                                '.$estados[5].'
                                                            </center></label>

                                                            <input type="radio" onclick="changeEstado(6, '.$key.')" id="estSelectorItem'.$key.'-6" name="method'.$key.'" required '.@$stChk6.'>
                                                            <label class="magic-x-slider-element mob-w-30p small-w-45p" style="width: 20%;line-height: 23px;" for="estSelectorItem'.$key.'-6"><center>
                                                                <img src="'.icoLoc($estIco[6]).'" style="height: 40px;/* margin-bottom: -6px; */margin-top: 6px;display: block;">
                                                                '.$estados[6].'
                                                            </center></label>';
                                                        //}
                                                        echo'
                                                    </div>
                
                                                    <input class="displayBlock" type="text" placeholder="Más detalles... (opcional)" id="chgStInput'.$key.'" style="border-bottom-left-radius: 15px; border-bottom-right-radius: 15px;">

                                                    <div class="centr-centro-pag w-100p marg-bottom-35px" style="display: none !important;" id="button'.$key.'Div">
                                                        <button type="button" id="buttonChgSt'.$key.'" class="button primary marg-0" style="padding: 9px 70px; font-size: 1.29em; border-radius: 50px; font-family: Titillium-Bold; border: solid 3pt;"><img src="'.$assetsLink.'images/save-white.svg" style="height: 23px; margin-top: -4px;">&nbsp; GUARDAR CAMBIOS</button>
                                                    </div>';
                                                } else{
                                                    echo'<h5 class="marg-0 center" style="font-family: Titillium-Bold;">UNA VEZ QUE EL PEDIDO ESTÉ PAGADO PODRÁS CAMBIAR EL ESTADO AQUÍ</h5>';
                                                } echo'
                                                </div>

                                                <div class="'.$detailDivSizes.'">
                                                    <fieldset style="border: solid;">
                                                        <legend style="font-size: 1.23em; padding: 0 3px; margin: 0; font-family: Titillium-Bold;">Detalles</legend>
                                                        '.$details.'
                                                    </fieldset>
                                                </div>';

                                                if ($r['estado'] == 5 OR $thisEstado == -1){ } //solo si el pedido no está anulado ni el ítem tampoco7
                                                else{
                                                    echo'<div class="large-8 medium-7 small-12 cell small-cell-0">
                                                        <fieldset style="border: solid;">
                                                            <legend style="font-size: 1.23em; padding: 0 3px; margin: 0; font-family: Titillium-Bold;"><img src="'.$assetsLink.'images/cog.svg" style="height: 27px;">&nbsp; Opciones</legend>';

                                                            if ($r['estado'] > 0 && !isset($skipFMAP[$key])){ echo'
                                                                <!--<div class="acordeon change-Scrolldown" style="margin-bottom: 10px;">
                                                                    <input type="checkbox" name="item-mod-ac" id="it1-seller0-ac">
                                                                    <label for="it1-seller0-ac" class="acordeon-titulo center marg-0" style="border-radius: 23px;"><img src="'.$assetsLink.'images/pen.svg" style="height: 23px; margin-top: -4px;">&nbsp; Modificar Detalles</label>
                                                                    <form onkeypress="return pulsar(event)" class="acordeon-content grid-x theme-hub" style="/* margin: 0; padding: 9px 7px; */border-radius: 5px;">

                                                                            <div class="medium-6 small-12 cell centr-centro-pag" style="font-size: 1.24em; font-family: Titillium-Bold;">Precio</div>
                                                                            <div class="medium-6 small-12 cell"><input type="text" class="displayBlock marg-0 center" name="" value="'.number_format($cont['cont']['unitPri'], 0, ',', '.').'"></div>';

                                                                        if (!empty($cont['cont']['quantit'])){ echo'

                                                                            <div class="medium-6 small-12 cell centr-centro-pag" style="font-size: 1.24em; font-family: Titillium-Bold;">Cantidad</div>
                                                                            <div class="medium-6 small-12 cell"><input type="text" class="displayBlock marg-0 center" name="" value="'.number_format($cont['cont']['quantit'], 0, ',', '.').'"></div>'; } echo'


                                                                            <div class="medium-6 small-12 cell centr-centro-pag" style="font-size: 1.24em; font-family: Titillium-Bold;">Envío</div>
                                                                            <div class="medium-6 small-12 cell" style="line-height: 17px; padding: 3px; text-align: center;">Lo puedes modificar al generar el envío</div>


                                                                        <div class="small-12 centr-centro-pag" style="padding: 2% 3%;">
                                                                            <button onclick="" type="button" class="button secondary w-100p marg-0" style="padding: 9px;font-size: 1.09em;border-radius: 20px;font-family: Titillium-Bold;"><img src="'.$assetsLink.'images/save.svg" style="height: 23px; margin-top: -4px;">&nbsp; GUARDAR CAMBIOS</button>
                                                                        </div>
                                                                    </form>
                                                                </div>-->
                                                                <div class="grid-x grid-padding-x">
                                                                    <div class="medium-6 small-12 cell">
                                                                        <button type="button" onclick="partialRefund('.$key.')" class="button secondary w-100p marg-0 small-marg-bottom-10px" style="border-radius: 33px;font-family: Titillium-Light;padding: 5px;font-size: 1.06em;"><img src="'.$assetsLink.'images/hand-holding-usd-dark.svg" style="height: 23px;margin-top: -4px;">&nbsp; Reembolso Parcial</button>
                                                                    </div>
                                                                    <div class="medium-6 small-12 cell">
                                                                        <button type="button" onclick="anularItem('.$key.')" class="button secondary w-100p marg-0" style="border-radius: 33px;font-family: Titillium-Light;padding: 5px;font-size: 1.06em;"><img src="'.$assetsLink.'images/times-dark.svg" style="height: 23px;margin-top: -4px;">&nbsp; Anular Ítem</button>
                                                                    </div>
                                                                </div>';
                                                            } elseif (isset($skipFMAP[$key])){ echo'
                                                                <h5 class="marg-0 center cursiva">Hay un envío vinculado a este ítem, por lo que las opciones están deshabilitadas.</h5>';
                                                            } else{ echo'
                                                                <h5 class="marg-0 center cursiva">Debes esperar que el cliente pague el pedido para modificarlo.</h5>';
                                                            } echo'
                                                        </fieldset>
                                                    </div>';
                                                } echo'
                                            </div>';
                                    }
                                    echo'</div>';
                                    if (isset($varName)){ unset($$varName); }
                                }
                            ?></div>
                            <div class="medium-container" style="padding: 0; padding-bottom: 13px;">
                                <div class="grid-x">
                                    <div class="medium-3 small-12">
                                        <div class="small-centr-centro-pag"><h4 class="marg-0"><img src="<?=$assetsLink?>images/poll.svg" style="height: 33px; margin-top: -4px; margin-bottom: 6px;">&nbsp; <b>Resumen</b></h4></div><?php

                                        #SUMAR EL REEMBOLSO DE ENVÍO AL REEMBOLSO
                                        if (!empty($refunds)){
                                            foreach ($refunds as $refundId => $refCont){
                                                if (isset($refCont['ct'][-1])){
                                                    $reembolsos+=@$refCont['ct'][-1]['am'];
                                                }
                                            }
                                        }

                                        if ($productos > 0){ echo'<b>Productos:</b> $'.number_format($productos, 0, ',', '.').'<br>'; }
                                        if ($servicios > 0){ echo'<b>Servicios:</b> $'.number_format($servicios, 0, ',', '.').'<br>'; }
                                        $shpVals=getShippingPresupuestoOriginal($r, $seller);
                                        $envio=$shpVals[0]; $recargo=$shpVals[1];
                                        if ($envio > 0){
                                            //if ($envio == 0){
                                            //    if ($s == false){ $thisEnvio="GRATIS"; $hideRecargoEnvio[$seller]=true; } //si es el cliente el que está viendo...
                                            //    else { $thisEnvio="GRATIS PARA EL CLIENTE"; } //si es el vendedor
                                            //} else{
                                                $thisEnvio='$'.number_format($envio, 0, ',', '.');
                                            //}

                                            echo'<b>Envío:</b> '.$thisEnvio.'<br>';
                                            #####################################
                                            #### DEBIDO A QUE ES POSIBLE QUE SOLO SEAN SERVICIOS, NO TIENE SENTIDO UN AVISO DICIENDO "ENVÍO: GRATIS" AL FINAL NI AQUÍ, POR LO QUE AUNQUE SE VERÍA BIEN (EN EL CASO DE HABER COMPRADO PRODUCTOS O ELEMENTOS QUE INVOLUCREN FLETE), NO ES FACTIBLE ESA CARACTERÍSTICA
                                            #### SI SE PRETENDE AGREGAR ESTA CARACTERÍSTICA, ANALIZAR EN PROFUNDIDAD LAS CONESCUENCIAS LÓGICAS QUE ESTO TRAERÁ
                                            #####################################
                                        }
                                        if ($recargo > 0){
                                            echo'<b>Recargo Envío:</b> $'.number_format($recargo, 0, ',', '.').'<br>';
                                            $refundRech[$seller]=$recargo;
                                        }
                                        $subt=$productos+$servicios+$envio+$recargo; echo'
                                        <b>Subtotal: $'.number_format($subt, 0, ',', '.').'</b>
                                        <hr class="marg-0" style="width: 90%;">';
                                        if (!empty($extraFees)){
                                            foreach ($extraFees as $xfKey => $data){
                                                if (@$data['sellr'] == $seller && @$data['estado'] == true){
                                                    if (@$data['ctype'] == 0){ //envío
                                                        $envio+=@$data['monto'];
                                                    } else{
                                                        $extraCharges+=@$data['monto'];
                                                    }
                                                    
                                                }
                                            }
                                        } echo'
                                        <b>Cargos Extra:</b> $'.number_format($extraCharges, 0, ',', '.').'<br>
                                        <b>Reembolsos:</b> -$'.number_format($reembolsos, 0, ',', '.').'';

                                        $bgPrs+=$productos; $bgSvs+=$servicios; $bgShps+=$envio;
                                        $bgExp+=$extraCharges; $bgRfs+=$reembolsos;
                                        $bgRec+=$recargo; $extraCharges=0;
                                    ?></div>
                                    <div class="medium-9 small-12">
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
                                </div><?php

                                if($s == true && $r['estado'] > 0){ ?>
                                    <div class="small-centr-centro-pag" style="margin-top: 19px;"><h4 class="marg-0"><img src="<?=$assetsLink?>images/tools.svg" style="height: 33px; margin-top: -4px; margin-bottom: 6px;">&nbsp; <b>Herramientas</b></h4></div>
                                    <div class="grid-x grid-padding-x">
                                        <div class="medium-6 small-12 cell">
                                            <button onclick="window.location.hash='#extraFee'" class="button primary w-100p" style="border-radius: 25px; font-family: Titillium-Light !important; font-size: 1.05em; padding: 9px;"><img src="<?=$assetsLink?>images/plus.svg" style="height: 20px; margin-top: -3px;">&nbsp; Cobros Adicionales</button>
                                        </div>
                                        <div class="medium-6 small-12 cell">
                                            <button type="button" onclick="openRefundP1()" class="button primary w-100p" style="border-radius: 25px; font-family: Titillium-Light !important; font-size: 1.05em; padding: 9px;"><img src="<?=$assetsLink?>images/hand-holding-usd.svg" style="height: 20px; margin-top: -3px;">&nbsp; Reembolsos</button>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div><?php
                } ?>

                <br>
                <h2 class="right-align" style="margin: -7px;">
                    <div class="grid-x"><?php
                        if ($bgPrs > 0){ $okHere=true; echo'
                            <div class="small-8">Productos:</div>
                            <div class="small-4">$'.number_format($bgPrs, 0, ',', '.').'</div>';
                        }

                        if ($bgSvs > 0){ $okHere=true;
                            if (isset($okHere)){ $mgTop=' style="margin-top: -11px;"'; } else{ $mgTop=null; } echo'
                            <div class="small-8">Servicios:</div>
                            <div class="small-4">$'.number_format($bgSvs, 0, ',', '.').'</div>';
                        }

                        if ($bgShps > 0){ $okHere=true;
                            if (isset($okHere)){ $mgTop=' style="margin-top: -11px;"'; } else{ $mgTop=null; } echo'
                            <div class="small-8">Envío:</div>
                            <div class="small-4">$'.number_format($bgShps, 0, ',', '.').'</div>';
                        }

                        if ($bgRec > 0){ $okHere=true;
                            if (isset($okHere)){ $mgTop=' style="margin-top: -11px;"'; } else{ $mgTop=null; } echo'
                            <div class="small-8">Recargos del Envío:</div>
                            <div class="small-4">$'.number_format($bgRec, 0, ',', '.').'</div>';
                        }

                        if ($bgExp > 0){ $okHere=true;
                            if (isset($okHere)){ $mgTop=' style="margin-top: -11px;"'; } else{ $mgTop=null; } echo'
                            <div class="small-8">Cargos Adicionales:</div>
                            <div class="small-4">$'.number_format($bgExp, 0, ',', '.').'</div>';
                        }

                        if ($bgRfs > 0){ $okHere=true;
                            if (isset($okHere)){ $mgTop=' style="margin-top: -11px;"'; } else{ $mgTop=null; } echo'
                            <div class="small-8">Reembolsos:</div>
                            <div class="small-4">-$'.number_format($bgRfs, 0, ',', '.').'</div>';
                        }

                        $total=$bgPrs+$bgSvs+$bgShps+$bgRec+$bgExp-$bgRfs;
                    ?></div>
                </h2>
                <h1 class="right-align" style="margin-top: 4px;"><b>
                    <div class="grid-x">
                        <div class="small-8">TOTAL:</div>
                        <div class="small-4">$<?=number_format($total, 0, ',', '.')?></div>
                    </div>
                </b></h1>
            </div>
        </div>
    </div>
</div>
</body>
<form onkeypress="return pulsar(event)" id="msgSendingBase">
    <input type="hidden" name="orderId" value="<?=@$_GET['od']?>">
    <input type="hidden" name="s" value="<?=@$_GET['s']?>">
    <input type="hidden" name="message" id="jsMessage" value="" required>
</form>
<?php $newSellerNames=mysqli_real_escape_string($ordersBD, json_encode($snm)); mysqli_query($ordersBD, "UPDATE pedidos SET seller_names='$newSellerNames' WHERE order_id='$od'"); ?>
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
//}

#FEEDBACK CLIENTE (SI QUEDÓ CONFORME O NO)
if ($s == false && (($r['estado'] > 0 && $r['estado'] < 3) OR $r['estado'] == 4)){ ?>
<script>
    function feedback(tp){
        if (tp == true) {
            document.getElementById("jsFeedback").value=true;
        } else {
            document.getElementById("jsFeedback").value=false;
        }

        window.location.hash="#feedback";
    }
</script>
<div class="modal modal-centr-centro-pag" style="top: 0 !important; background: rgb(25 96 255 / 88%) !important/*rgb(0,0,0,.78)*/;" id="feedback" style="overflow: auto;">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; max-height: unset !important; margin-top: 110px;">
        <div class="overflow-x-pinkStyle" style="overflow: auto; height: 100%;">
            <!--<div style="position: fixed;display: contents;"></div>-->
            <div class="grid-x">
                <div class="large-9 small-12">
                    <h1 class="marg-0" style="font-family: Titillium-Bold;">¡EXCELENTE 😄!</h1>
                    <h3>Por favor indícanos los ítems con los que quedaste conforme.</h3>
                </div>
                <div class="large-3 small-12 centr-centro-pag"><button type="button" onclick="pRefp1()" class="button primary w-100p marg-0 mob-marg-bottom-15px" style="border: solid; padding: 7px; border-radius: 23px;"><h4 class="marg-0">CONFIRMAR &nbsp;<img src="<?=$assetsLink?>images/chevron-right-white.svg" style="margin-top: -4px; height: 21px;"></h4></button></div>
            </div><hr>

            <form onkeypress="return pulsar(event)" id="feedbackForm" method="post">
                <input type="hidden" name="feedback" id="jsFeedback" value=""><?php
                $canBeShipped=$ok2ship; unset($ok2ship);
                foreach ($display as $sllr => $nxtArr){

                    foreach ($nxtArr as $keyCf => $ddd){
                        if (!isset($canBeShipped[$keyCf])){ continue; }

                        $q=$ddd['cont']['quantit'];
                        if (is_numeric($q)){ $cantidad='<li><b>Cantidad</b>: '.$q.'</li>'; } else{ $cantidad=null; }
                        echo PHP_EOL.'
                        <div class="grid-x usecheckbox" style="padding: 9px;background: #4b00b5;border-radius: 10px;margin-bottom: 10px;">
                            <div class="small-1 centr-centro-pag">
                                <input type="checkbox" name="feedbackItems[]" value="'.$keyCf.'" id="feedbackItemF1-'.$keyCf.'">
                                <label for="feedbackItemF1-'.$keyCf.'"></label>
                            </div>
                            <div class="small-2 centr-centro-pag"><img src="'.imageSrcMaker($ddd['cont']['itmType'], $ddd['cont']['itmImag']).'" style="border-radius: 5px; max-height: 80px; max-width: 100%;" alt="IMG"></div>
                            <div class="small-9" style="heigh: 80px; max-height: 80px; overflow: auto;">
                                <div class="ellipsis-break w-100p h3 marg-0" style="font-family: Titillium-Bold;line-height: 35px;">'.mb_strtoupper($ddd['cont']['itmName']).'</div>
                                <div class="w-100p marg-0 green">
                                    <ul class="marg-0">'.$cantidad;
                                        itemGlosa($ddd['cont']); echo'
                                    </ul>
                                </div>
                            </div>
                        </div>';
                    }
                } ?>
            </form>
        </div>
    </div>
</div>
<?php }

#GENERADOR DE ENVÍOS
if ($s == true && $r['estado'] > 0){ $zonasOpts=CitiesSelectOpts(); ?>
<div class="modal modal-centr-centro-pag" style="top: 0 !important; background: rgb(25 96 255 / 88%) !important;" id="createShpRq-p1" style="overflow: auto;">
    <div class="content" style="justify-content: flex-start; align-items: flex-start; /*padding: 12px;*/ display: block; max-height: unset !important; /*margin-top: 110px;*/"><!-- mod-pad-10-->
        <div class="overflow-x-pinkStyle" style="overflow: auto; height: 100%;">
            <script>
                odirsZ = new Array();<?php
                $adrCompuesto=addressList("encoded", @$_GET['bus'], @$_GET['bridge'], null, "byType-odirs");

                $sellerAddress=$adrCompuesto['dirs'];
                $opts=optReload4Return($sellerAddress, null, "valueFormat");

                foreach ($adrCompuesto['z'] as $adrid => $zz){
                    echo PHP_EOL.'odirsZ[\''.$adrid.'\'] = '.$zz.';'; //definir array con zonas de cada dirección
                    //para que al cambiar de transportista se detecte correctamente la zona de origen (js)
                } echo PHP_EOL.PHP_EOL; ?>

                var adrOpt='<option value="0" disabled selected>-- SELECCIONA DIRECCIÓN --</option><?=$opts?><option value="-1">Otra dirección</option>';
            </script>
            <!--<div style="position: fixed;display: contents;"></div>-->
            <br><br><br>
            <div class="grid-x">
                <div class="large-9 small-12">
                    <h1 class="marg-0" style="font-family: Titillium-Bold;">PASO 1</h1>
                    <h3>Configura el envío.</h3>
                </div>
                <div class="large-3 small-12 centr-centro-pag">
                    <center class="w-100p">
                        <button type="button" onclick="pGenShpP1()" class="button primary w-100p marg-0" style="border: solid; padding: 7px; border-radius: 23px;"><h4 class="marg-0">CONTINUAR &nbsp;<img src="<?=$assetsLink?>images/chevron-right-white.svg" style="margin-top: -4px; height: 21px;"></h4></button>
                        <a href="#" class="w-80p button secondary white-font mob-marg-bottom-15px" style="background-color: blueviolet; border-radius: 6px; padding: 6px 13px; margin-top: 7px;"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px;">&nbsp; CANCELAR</a>
                    </center>
                </div>
            </div><hr style="margin-bottom: -50px;">

            <div id="tips" style="padding: 14px; background:#ff00af; margin-bottom: 17px; border-radius: 14px; margin-top: 45px;">
                <span style="font-family: Titillium-Bold;font-size: 1.19em;">CONSEJOS:</span>
                <ul style="line-height: 23px;">
                    <li>Intenta <b>enviar todo en la <u>menor cantidad de bultos posible</u></b>.</li>
                    <li><b><u>Evitar espacios sobrantes</u></b> en cada paquete. El sobredimensionamiento supone un valor de envío más alto.</li>
                    <li><b><u>Utiliza el medio de entrega seleccionado por el cliente</u></b> siempre que esté disponible. Seleccionar otro transportista puede tener tarifas más altas que la seleccionada.</li>
                    <li><b>Verificar los detalles de <u>origen y destino</u></b> antes de confirmar el envío.</li>
                    <li>Recuerda declarar la mercancía peligrosa <em>(si aplica)</em> para evitar conflictos y/o rechazos por parte de los transportistas.<!-- No declararla (en caso de ser "peligrosa") puede conllevar acciones legales por parte de las compañías de transporte.--></li>
                    <li>Automáticamente ordenamos la información según cómo deberías realizar los envíos, sin embargo, tienes total libertad para modificarlo. Si quieres volver a la configuración original, solo recarga la página.</li>
                    <li>Dependiendo del producto y el destino, no será necesario que agregues dimensiones ni peso del bulto. Ya que si por ejemplo vas a enviar tomates o un sandwich, no tendría sentido indicar esta información.</li>
                    <li><b>Si modificas la configuración predeterminada de los bultos, cotizaremos todos los envíos nuevamente</b> (las tarifas podrían variar respecto a las pagadas originalmente por el cliente).</li>
                </ul>

                <center><button type="button" onclick="javascript:document.getElementById('tips').setAttribute('style', 'display: none !important;')" class="button secondary marg-0" style="border-radius: 50px; font-size: .93em; padding: 9px; font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/dark-check-solid.svg" style="height: 23px; margin-top: -4px;">&nbsp; ENTENDIDO</button></center>
            </div>

            <form onkeypress="return pulsar(event)" id="bulks" method="post"><?php $bulkId=0;
                //Obtener la información del remitente (completación automática)
                    $fromInfo=getAccInfo($acid);

                //Generar bultos
                if (!empty(@$content['shipping'][$acc])){ $wdNameFix=array(); $fixKey=0;
                    foreach ($content['shipping'][$acc] as $shipWay => $bananas){ //ECHO $shipWay;
                        if ($shipWay === "wd" OR $shipWay === "ws" OR $shipWay === "ss" OR $shipWay === "ts" OR $shipWay === "delivery"){
                            foreach ($bananas as $shipId => $infer){ //BULTO SE BASA EN LAS VARIABLES SHIPWAY Y SHIPID
                                foreach ($infer as $originAdrid => $infur) {
                                    foreach ($infur as $destinationAdrid => $inff) {
                                        foreach ($inff['items'] as $key => $itemKey) {
                                            if (isset($skipFMAP[$itemKey])){
                                                unset($inff['items'][$key]);
                                            }
                                        } if (empty($inff['items'])){ continue; }

                                        if ($bulkId >= 1){ $stopBigCheck=true; }
                                        $fromInside=true; $bulkId++; $mom=true; require "newBulk.php";
                                    }
                                }
                            }
                        }
                    }
                } else{
                    $fromInside=true; $bulkId=1;
                    require "newBulk.php";
                }

                if ($bulkId == 0){ $bulkId='0'; } ?>
            </form>
            <div class="centr-centro-pag" style="padding-top: 16px;">
                    <button type="button" onclick="addBulk()" class="button secondary w-100p w-50p mob-w-80p" style="border-radius: 15px; font-size: 1.07em; padding: 9px; font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/plus-dark.svg" style="height: 23px; margin-top: -3px;">&nbsp; AGREGAR OTRO BULTO</button>
            </div>
            <form id="bulkOrderData"><?php //DATOS DE LOS ÍTEMS DEL PEDIDO (PARA NO VOLVER A CONSULTARLOS INNECESARIAMENTE A LA BD)
                foreach ($display as $sllr => $nxtArr){
                    foreach ($nxtArr as $keyCf => $data){
                        if (!isset($ok2ship[$keyCf])){ continue; }
                        if ($ok2ship[$keyCf] != "ok" && is_numeric($ok2ship[$keyCf])){ $data['cont']['quantit']=$ok2ship[$keyCf]; }

                        //DEFINICIÓN DEL $MEASURES
                        if (isset($data['offerSs']['shipping_configs'])){
                            $conf=json_decode($data['offerSs']['shipping_configs'], true, 512, JSON_BIGINT_AS_STRING);
                            $conf=$conf[-1];

                            if (!empty($conf['largo']) OR !empty($conf['ancho']) OR !empty($conf['alto'])) {
                                $medidas=$conf['largo'].'x'.$conf['ancho'].'x'.$conf['alto'].'cm.';
                            } else{ $medidas="N/A"; }

                            if ($conf['peso'] > 0){
                                $peso=$conf['peso'].'kg.';
                            } else{ $peso="N/A"; }

                            $measures='
                            <span class="displayBlock w-100p" style="line-height: 27px;"><b>Dimensiones:</b> <span class="green cursiva">'.$medidas.'</span></span>
                            <span class="displayBlock w-100p" style="line-height: 27px;"><b>Peso:</b> <span class="green cursiva">'.$peso.'</span></span>';
                        } else{
                            $measures='<span class="displayBlock w-100p cursiva" style="line-height: 27px;">Sin información de dimensiones ni peso</span>';
                        }

                        #DEJAR "MIGAS"
                        //$data['cont']['quantit']
                        if (is_numeric(@$ok2ship[$keyCf]) && @$ok2ship[$keyCf] > 0){
                            $cantidad=@$ok2ship[$keyCf];
                        } else{ $cantidad=null; } echo'

                        <input type="hidden" name="nom" value="'.@$fromInfo['nombre'].'">
                        <input type="hidden" name="tel" value="'.@$fromInfo['fono'].'">
                        <input type="hidden" name="id" value="'.@$fromInfo['rur'].'">
                        <input type="hidden" name="mail" value="'.@$fromInfo['email'].'">

                        <input type="hidden" name="item['.$keyCf.'][imagen]" value="'.imageSrcMaker($data['cont']['itmType'], $data['cont']['itmImag']).'">
                        <input type="hidden" name="item['.$keyCf.'][nombre]" value="'.mb_strtoupper($data['cont']['itmName']).'">
                        <input type="hidden" name="item['.$keyCf.'][cantidad]" value="'.$cantidad.'">
                        <input type="hidden" name="item['.$keyCf.'][dimensiones]" value="'.@$medidas.'">
                        <input type="hidden" name="item['.$keyCf.'][peso]" value="'.@$peso.'">

                        <input type="hidden" name="item['.$keyCf.'][precio]" value="'.number_format($data['cont']['unitPri'], 0, ',', '.').'">
                        <input type="hidden" name="item['.$keyCf.'][subtotal]" value="'.number_format($data['cont']['totalPr'], 0, ',', '.').'">
                        <input type="hidden" name="item['.$keyCf.'][measures]" value=\''.$measures.'\'>';
                        if (!empty(@$data['inf0']['price'])){
                            echo'<input type="hidden" name="item['.$keyCf.'][envio]" value="'.mb_strtoupper(@$data['inf0']['name']).' ($'.number_format($data['inf0']['price'], 0, ',', '.').')">';
                        }
                    }
                }
            ?></form>
        </div>
    </div>
</div>
<div class="modal modal-centr-centro-pag" style="top: 0 !important; background: rgb(25 96 255 / 88%) !important;" id="createShpRq-p2" style="overflow: auto;">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; max-height: unset !important; margin-top: 110px;">
        <div class="overflow-x-pinkStyle" style="overflow: auto; height: 100%;">
            <!--<div style="position: fixed;display: contents;"></div>-->
            <div class="grid-x">
                <div class="large-8 small-12">
                    <h1 class="marg-0" style="font-family: Titillium-Bold;">PASO 2</h1>
                    <h4>Verifica que todo esté correcto. Una vez confirmado, el saldo del envío quedará retenido hasta la entrega o anulación del transporte<!--no podrás enviar un nuevo requerimiento para los ítems que seleccionaste--><!-- para incluir en los bultos-->.</h4>
                </div>
                <div class="large-4 small-12 centr-centro-pag">
                    <div class="w-100p">
                        <center><button type="button" onclick="pGenShpP2()" class="button secondary w-100p marg-0" style="padding: 7px; border-radius: 23px; margin-bottom: 10px !important;"><h4 class="marg-0">CONFIRMAR &nbsp;<img src="<?=$assetsLink?>images/dark-check-solid.svg" style="margin-top: -4px; height: 21px;"></h4></button></center>
                        <center><button type="button" onclick="window.location.hash='#createShpRq-p1'" class="button primary w-100p marg-0 mob-marg-bottom-15px" style="border: solid; padding: 7px; border-radius: 23px;"><h4 class="marg-0">VOLVER Y EDITAR &nbsp;<img src="<?=$assetsLink?>images/pen.svg" style="margin-top: -4px; height: 21px;"></h4></button></center>
                    </div>
                </div>
            </div><hr>

            <form onkeypress="return pulsar(event)" id="shippingForm2" method="post"></form>
        </div>
    </div>
</div>
<div class="modal modal-centr-centro-pag" style="top: 0 !important; background: rgb(25 96 255 / 88%) !important;" id="createShpRq-xd">
    <a href="<?=$_SERVER["REQUEST_URI"]?>" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; max-height: unset !important; margin-top: 110px;">
        <div class="overflow-x-pinkStyle" style="overflow: auto; height: 100%; overflow-x: hidden !important;" id="xdCt"></div>
    </div>
</div>
<?php }

#CARGOS ADICIONALES
if ($s == true && $r['estado'] > 0 && $r['estado'] < 5){ ?>
<div class="modal" id="extraFee">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; padding: 12px; display: block;">
        <!-- PASO 1 -->
        <div style="overflow: auto; height: 100%;"><form id="extraFeeForm">
            <div style="margin: 17px;">
                <h1 class="marg-0" style="font-family: Titillium-Bold;">CARGOS ADICIONALES</h1>
                <h3>Especifíca el cobro que vas a solicitar</h3><br>
                <div class="grid-x grid-padding-x">
                    <div class="large-4 medium-6 small-12 cell center">
                        <h4 class="marg-0 bold">CONCEPTO</h4>
                        <select name="conceptype" class="marg-0 w-100p" style="border-top-left-radius: 10px; border-top-right-radius: 10px;">
                            <option value="1">Otro</option>
                            <option value="0">Envío</option>
                        </select>
                        <textarea style="border-bottom-left-radius: 10px; border-bottom-right-radius: 10px;" name="comentario" placeholder="Escribe aquí un mensaje (opcional)"></textarea>
                    </div>
                    <div class="large-4 medium-6 small-12 cell center">
                        <h4 class="marg-0 bold">MONTO A COBRAR (*)</h4>
                        <input type="text" class="displayBlock w-100p marg-0" name="amount" style="border-radius: 10px;" placeholder="22.444" required>
                        (*) Haremos el descuento de una comisión del 3,65% del monto a cobrar.
                    </div>
                    <div class="large-4 medium-12 small-12 cell centr-centro-pag">
                        <button type="button" class="button primary bold-hover w-100p magr-0" onclick="confirmCargoExtra()" style="font-size: 1.5em; padding: 7px 9px; border-radius: 15px; border: solid #fefaff;"><img src="<?=$assetsLink?>images/money-check-alt.svg" style="height: 25px; margin-top: -7px;">&nbsp; CONFIRMAR SOLICITUD</button>
                    </div>
                </div>
                <h6 class="cursiva">Si generas un cargo adicional por concepto de envío, el dinero solo podrá ser usado para cubrir las tarifas de los transportistas (no podrás "tocar" ese dinero a no ser que tú seas quien maneje uno o más envíos).</h6>
            </div>
        </form></div>
    </div>
</div>
<div class="modal" id="extraFeeResult">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; padding: 12px; display: block;">
        <!-- PASO 1 -->
        <div style="overflow: auto; height: 100%;"><form>
            <div style="margin: 17px;">
                <h1 style="font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/check-circle.svg" style="height: 57px;margin-top: -5px;">&nbsp;¡LISTO!</h1>
                <hr style="min-width: 100% !important; background: #fefaff;">

                <div style="padding: 19px;" id="extraFeeResultJS"></div>
            </div>
        </form></div>
    </div>
</div><?php
}

#REEMBOLSOS
if (@$fcRefunds == true){ ?>
<div class="modal modal-centr-centro-pag" style="top: 0 !important; background: rgb(13 0 86 / 88%)/*rgb(5 0 78 / 80%)*/ !important;" id="refund-options" style="overflow: auto;">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; max-height: unset !important; margin-top: 110px;">
        <div class="overflow-x-pinkStyle" style="overflow-y: auto; height: 100%; overflow-x: hidden;">
            <form id="refundConform">
                <h1 class="marg-0" style="font-family: Titillium-Bold;">CONFIRMACIÓN DEL REEMBOLSO</h1><h4>
                <?php $ref_gui=true; require "refund-gui.php"; echo ref_gui(); unset($ref_gui); ?>
                </h4>
            </form>
        </div>
    </div>
</div><?php
}

if ($r['estado'] < 5 && ( ($s == false && $r['estado'] == 1) OR ($s == true) ) ){ ?>
<div class="modal modal-centr-centro-pag" style="top: 0 !important; background: rgb(25 96 255 / 88%)/*rgb(5 0 78 / 80%)*/ !important;" id="refund-p1" style="overflow: auto;">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; max-height: unset !important; margin-top: 110px;">
        <div class="overflow-x-pinkStyle" style="overflow: auto; height: 100%;">
            <!--<div style="position: fixed;display: contents;"></div>-->
            <div class="grid-x">
                <div class="large-9 small-12">
                    <h1 class="marg-0" style="font-family: Titillium-Bold;">PASO 1</h1>
                    <h3>Selecciona los ítems que quieres reembolsar.</h3>
                </div>
                <div class="large-3 small-12 centr-centro-pag"><button type="button" onclick="pRefp1()" class="button primary w-100p marg-0 mob-marg-bottom-15px" style="border: solid; padding: 7px; border-radius: 23px;"><h4 class="marg-0">CONTINUAR &nbsp;<img src="<?=$assetsLink?>images/chevron-right-white.svg" style="margin-top: -4px; height: 21px;"></h4></button></div>
            </div><hr>

            <form onkeypress="return pulsar(event)" id="refundForm1" method="post"><?php
                $canBeShipped=$ok2ship; unset($ok2ship);
                foreach ($display as $sllr => $nxtArr){

                    foreach ($nxtArr as $keyCf => $ddd){
                        if (!isset($canBeShipped[$keyCf])){ continue; }
                        $maxQ=$canBeShipped[$keyCf];
                        if (is_numeric($maxQ)){ $cantidad='<li><b>Cantidad disponible para reembolso</b>: '.$maxQ.'</li>'; } else{ $cantidad=null; }
                        echo PHP_EOL.'
                        <div class="grid-x usecheckbox" style="padding: 9px;background: #4b00b5;border-radius: 10px;margin-bottom: 10px;">
                            <div class="small-1 centr-centro-pag">
                                <input type="checkbox" name="refundItems[]" value="'.$keyCf.'" id="refundItemF1-'.$keyCf.'">
                                <label for="refundItemF1-'.$keyCf.'"></label>
                            </div>
                            <div class="small-2 centr-centro-pag"><img src="'.imageSrcMaker($ddd['cont']['itmType'], $ddd['cont']['itmImag']).'" style="border-radius: 5px; max-height: 80px; max-width: 100%;" alt="IMG"></div>
                            <div class="small-9" style="heigh: 80px; max-height: 80px; overflow: auto;">
                                <div class="ellipsis-break w-100p h3 marg-0" style="font-family: Titillium-Bold;line-height: 35px;">'.mb_strtoupper($ddd['cont']['itmName']).'</div>
                                <div class="w-100p marg-0 green">
                                    <ul class="marg-0">'.$cantidad;
                                        itemGlosa($ddd['cont']); echo'
                                    </ul>
                                </div>
                            </div>
                        </div>';
                    }
                } ?>
                <div class="grid-x usecheckbox" style="padding: 9px;background: #4b00b5;border-radius: 10px;margin-bottom: 10px;">
                    <div class="small-1 centr-centro-pag"><input type="checkbox" name="refundItems[]" value="-1" id="refundItemF1--1">
                    <label for="refundItemF1--1"></label></div>
                    <div class="small-2 centr-centro-pag"><img src="<?=$assetsLink?>images/shipping-fast.svg" style="border-radius: 5px; max-height: 60px; max-width: 100%; margin: 10px 0; " alt="IMG"></div>
                    <div class="small-9">
                        <div class="ellipsis-break w-100p h3 marg-0" style="font-family: Titillium-Bold;line-height: 35px;/*font-size: 1.29em;*/">GASTOS DE ENVÍO</div>
                    </div>
                </div><?php
                //if (!empty($refundRech)){
                //    foreach ($refundRech as $slId => $recargo){ echo'
                //        <div class="grid-x usecheckbox" style="padding: 9px;background: #4b00b5;border-radius: 10px;margin-bottom: 10px;">
                //            <div class="small-1 centr-centro-pag"><input type="checkbox" name="refundRecargos[]" value="'.$slId.'" id="recargoF1-'.$slId.'">
                //            <label for="recargoF1-'.$slId.'"></label></div>
                //            <div class="small-2 centr-centro-pag"><img src="'.$assetsLink.'images/coins.svg" style="border-radius: 5px; max-height: 60px; max-width: 100%; margin: 10px 0; " alt="IMG"></div>
                //            <div class="small-9">
                //                <div class="ellipsis-break w-100p h3 marg-0" style="font-family: Titillium-Bold;line-height: 35px;/*font-size: 1.29em;*/">RECARGOS DEL VENDEDOR</div>
                //                <div class="w-100p marg-0 green">
                //                    <ul class="marg-0" style="list-style-type: none;">
                //                        <li><b>Vendedor:</b> <em>'.$snm[$slId].'</em></li>
                //                        <!--<li><b>Monto disponible:</b> <em>'.number_format($recargo, 0, ',', '.').'</em></li>-->
                //                    </ul>
                //                </div>
                //            </div>
                //        </div>';
                //    }
                //}
            ?></form>
        </div>
    </div>
</div>
<div class="modal modal-centr-centro-pag" style="top: 0 !important; background: rgb(25 96 255 / 88%)/*rgb(5 0 78 / 80%)*/ !important;" id="refund-p2" style="overflow: auto;">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; max-height: unset !important; margin-top: 110px;">
        <div class="overflow-x-pinkStyle" style="overflow: auto; height: 100%;">
            <!--<div style="position: fixed;display: contents;"></div>-->
            <div class="grid-x">
                <div class="large-9 small-12">
                    <h1 class="marg-0" style="font-family: Titillium-Bold;">PASO 2</h1>
                    <h3>Especifíca el monto a reembolsar de cada ítem.</h3>
                </div>
                <div class="large-3 small-12 centr-centro-pag"><button type="button" onclick="pRefp2()" class="button primary w-100p marg-0 mob-marg-bottom-15px" style="border: solid; padding: 7px; border-radius: 23px;"><h4 class="marg-0">CONTINUAR &nbsp;<img src="<?=$assetsLink?>images/chevron-right-white.svg" style="margin-top: -4px; height: 21px;"></h4></button></div>
            </div><hr>

            <form onkeypress="return pulsar(event)" id="refundForm2" method="post"></form>
        </div>
    </div>
</div>
<div class="modal modal-centr-centro-pag" style="top: 0 !important; background: rgb(25 96 255 / 88%)/*rgb(5 0 78 / 80%)*/ !important;" id="refund-p3" style="overflow: auto;">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; max-height: unset !important; margin-top: 110px;">
        <div class="overflow-x-pinkStyle" style="overflow: auto; height: 100%;">
            <!--<div style="position: fixed;display: contents;"></div>-->
            <div class="grid-x">
                <div class="large-9 small-12">
                    <h1 class="marg-0" style="font-family: Titillium-Bold;">PASO 3</h1>
                    <h3>Para confirmar el reembolso, oprime el botón "ENVIAR CÓDIGO"<!--verifica tu identidad-->.</h3>
                </div>
                <div class="large-3 small-12 centr-centro-pag"><button type="button" onclick="pRefp3()" id="sendCodeBtn" class="button primary w-100p marg-0 mob-marg-bottom-15px" style="border: solid; padding: 7px; border-radius: 23px;"><h4 class="marg-0">ENVIAR CÓDIGO &nbsp;<img src="<?=$assetsLink?>images/envelope.svg" style="margin-top: -4px; height: 21px;"></h4></button></div>
            </div><hr>

            <form onkeypress="return pulsar(event)" method="post" id="refundForm3">
                <div class="grid-x grid-padding-x" id="refund3-codesp" style="display: none !important;">
                    <div class="small-12 h5 center" style="margin-top: 9px; margin-bottom: 4px;"><b>Hemos enviado un código temporal generado aleatoriamente a tu correo electrónico.</b><br>Los números que recibas debes indicarlos a continuación y oprimir el botón "CONFIRMAR REEMBOLSO".</div>
                    <div class="large-6 medium-4 small-12 cell"><input type="number" name="verifCode" id="verifCode" style="border-radius: 9px; letter-spacing: 3pt; text-align: center;" placeholder="12345678"><input type="hidden" name="auth" id="authInput"></div>
                    <div class="large-6 medium-8 small-12 cell"><button type="button" class="button secondary marg-0 w-100p" onclick="check3()" id="confirmBtn" style="border-radius: 50px;font-size: 1.10em;padding: 10px;font-family: 'Titillium-Bold';">CONFIRMAR REEMBOLSO</button></div>
                    <div class="small-12 cell invisible" id="codeSendingMsg"></div>
                    <div class="small-12 cell center" id="codeApprovalMsg" style="margin-bottom: 15px;"></div>
                </div>
                <input type="hidden" id="authId" name="authId">
                <div id="refundForm3-content" style="padding-bottom: 40px;"></div>
            </form>
        </div>
    </div>
</div>
<div class="modal modal-centr-centro-pag" style="top: 0 !important; background: rgb(25 96 255 / 88%)/*rgb(5 0 78 / 80%)*/ !important;" id="refund-success" style="overflow: auto;">
    <a href="<?=$_SERVER["REQUEST_URI"]?>" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; max-height: unset !important; margin-top: 110px;">
        <div class="overflow-x-pinkStyle" style="overflow-y: auto; height: 100%; overflow-x: hidden;">
            <!--<div style="position: fixed;display: contents;"></div>-->
            <h1 class="marg-0" style="font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/check-circle.svg" style="height: 45px;">&nbsp; ¡LISTO!</h1>
            <h3>Hemos recibido tu solicitud exitosamente.</h3>
            <hr>
            <h4 id="successRefund-Msg"></h4>
        </div>
    </div>
</div>
<div class="modal modal-centr-centro-pag" style="top: 0 !important; background: rgb(25 96 255 / 88%)/*rgb(5 0 78 / 80%)*/ !important;" id="refund-confirming">
    <div class="content" style="justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; max-height: unset !important; margin-top: 110px;">
        <div class="centr-centro-pag" style="overflow: auto; height: 100%;">
            <div>
                <center><img src="<?=$assetsLink?>infinity-loader.svg" style="margin-bottom: -15px;"></center>
                <h1 class="marg-0 center" style="font-family: Titillium-Bold;">PROCESANDO REEMBOLSO...</h1>
                <h3 class="center">Por favor espera (esto podría tardar un momento)</h3>
            </div>
        </div>
    </div>
</div><?php } ?>
<form onkeypress="return pulsar(event)" id="china"></form>
<div id="portAgency"></div>
<script>
    function sameAjax(extraDat, action, hash, formId, setBack){
        $.ajax({
            type: 'POST', 
            url: 'gold.php?action='+action+'&id=<?=$od?>&v1=<?=$_GET['s']?>&xd='+extraDat+'&<?=$bedge_cadena?>',
            data: $('#'+formId).serialize(),
            beforeSend: function () {
                window.location.hash = '#'+hash;
                if (setBack == -500){ document.getElementById("sendCodeBtn").setAttribute("disabled", ""); }
                else if (setBack == -600){ document.getElementById("confirmBtn").setAttribute("disabled", ""); }
            },
            success: function (banana){ //window.location.hash = '#focusme';
                if (setBack == true){ window.history.back(1); }
                if (setBack == -500){
                    document.getElementById("sendCodeBtn").setAttribute("disabled", "");
                    setTimeout(function(){
                        document.getElementById("sendCodeBtn").removeAttribute("disabled");
                    }, 45000);
                }
                $("#portAgency").html(banana);
            },
            error: function (data){
                window.history.back(1);
                window.location.hash = '#error';
                if (setBack == -500){ document.getElementById("sendCodeBtn").removeAttribute("disabled"); }
                else if (setBack == -600){ document.getElementById("confirmBtn").removeAttribute("disabled"); }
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
<?php

if ($s == true && $r['estado'] > 0){ //habilitado solo en la vista vendedor ?>
//ENVÍOS
    function pGenShpP1(){ sameAjax(null, "proccessShippingC-1", "loading", "bulks", false); }
    function pGenShpP2(){ sameAjax("sure-c2", "proccessShippingC-1", "loading", "bulks", false); } //shippingForm2
    function xdSolver(opt){
        if (opt == 0) {
            sameAjax("sure-c2-A", "proccessShippingC-1", "loading", "bulks", false);
        } else if (opt == 1) {
            sameAjax("sure-c2-B", "proccessShippingC-1", "loading", "bulks", false);
        } else {
            alert("Lo sentimos, ha ocurrido un error 😝");
        }
    }

    ///////////  VESTIGIO /////////////
    function loveBoat(action, form, banana){
        $.ajax({
            type: 'POST',
            url: 'boat.php?action='+action+'&banana='+banana,
            data: $('#'+form).serialize(),
            success: function (data){
                $("#portAgency").html(data);
            },
            error: function (data){ alert("Ha ocurrido un error, por favor intenta nuevamente."); }
        });
    }
    ///////////////////////////////////

    function killMe(nomDiv){
        var padre = document.getElementById("bulks");
        var matarA = document.getElementById(nomDiv);
        padre.removeChild(matarA);
    }

    function kill(nomDiv, papa){
        var padre = document.getElementById(papa);
        var matarA = document.getElementById(nomDiv);
        padre.removeChild(matarA);
    }

    function checkQuantLimits(input, inputId, max){
        var actual=input.value;
        if (actual > max) {
            
            var conf=confirm('La cantidad a enviar no debe exceder la cantidad comprada.\n\n* Si enviaste parte de la cantidad total de este ítem anteriormente, solo deberías enviar la cantidad restante.\n\nSi realmente deseas enviar una cantidad mayor a la comprada y/o pagada, oprime aceptar. De lo contrario oprime cancelar.'); //\n* Si necesitas modificar la cantidad: en el detalle del pedido selecciona el ítem y oprime "Modificar detalles".
            if (conf == true){
                document.getElementById("inputQuant"+inputId).value=actual;
            } else{
                document.getElementById("inputQuant"+inputId).value=max;
            }
        } else if (actual < 0) {
            document.getElementById("inputQuant"+inputId).value=max;
            alert('La cantidad a enviar no puede ser menor a 0.\n\n* Si necesitas modificar la cantidad: en el detalle del pedido selecciona el ítem y oprime "Modificar detalles".');
        }
    }

    var transportistaZeroOpt='<option value="0">SELECCIONA UN MEDIO DE ENTREGA</option>';
    function changeZona(bulkId){
        var from=document.getElementById("bulk"+bulkId+"-origin-zone");
        var fromZ=from.options[from.selectedIndex].value;

        var to=document.getElementById("bulk"+bulkId+"-destination-zone");
        var toZ=to.options[to.selectedIndex].value;

        if (fromZ == toZ){
            var wd='<option value="2">WALK DELIVERY (despachos dentro de la misma ciudad)</option>';
        } else{ var wd=null; }

        document.getElementById("bulk"+bulkId+"-shippingWays").innerHTML='<option value="-1">-- SELECCIONAR --</option><option value="1">WALK SHIPPING</option>'+wd+'<option value="3">MIS MEDIOS DE DESPACHO</option><option value="4">MEDIOS DE TRANSPORTE DE TERCEROS</option>';
        //document.getElementById("bulk"+bulkId+"-transportista").style="display: none;";
        document.getElementById("bulk"+bulkId+"-transportista-opts").innerHTML=transportistaZeroOpt;
        document.getElementById("bulk"+bulkId+"-transportista-opts").removeAttribute("onclick");
    }
    //al cambiar la zona hace que los medios de entrega sean lógicos. borra los transportistas.

    function askTransportistas(bulkId, fix){
        document.getElementById("bulk"+bulkId+"-transportista-opts").innerHTML=transportistaZeroOpt;

        //obtener medio de entrega
        var shippingWayOpts=document.getElementById("bulk"+bulkId+"-shippingWays");
        var medioEntrega=shippingWayOpts.options[shippingWayOpts.selectedIndex].value; //ship way

        //obtener zonas
        var from=document.getElementById("bulk"+bulkId+"-origin-zone");
        var fromZ=from.options[from.selectedIndex].value;

        var to=document.getElementById("bulk"+bulkId+"-destination-zone");
        var toZ=to.options[to.selectedIndex].value;

        //preparar formulario
        document.getElementById("china").innerHTML='<input type="hidden" name="shpW" value="'+medioEntrega+'"><input type="hidden" name="from" value="'+fromZ+'"><input type="hidden" name="to" value="'+toZ+'"><input type="hidden" name="bulk" value="'+bulkId+'">'; //medio entrega zonas from y to

        //quitar el reloadtransportistas
        document.getElementById("bulk"+bulkId+"-transportista-opts").removeAttribute("onclick");

        //consultar y mostrar transportistas
        //loveBoat("getTransportitstas", "china", null);
        sameAjax(fix, "getTransportistas", "createShpRq-p1", "china", false);
    }

    function attachDifferentOrder(bulkId){
        var order=document.getElementById("bulk"+bulkId+"-extOrderInput").value;
        document.getElementById("china").innerHTML='<input type="hidden" name="order" value="'+order+'"><input type="hidden" name="bulk" value="'+bulkId+'">';
        
        document.getElementById("bulk"+bulkId+"-attachOrderBtn").setAttribute("disabled", "");
        document.getElementById("bulk"+bulkId+"-attachOrderBtn").innerHTML="CARGANDO...";

        sameAjax(null, "searchOrder4Shipping", "createShpRq-p1", "china", false);

        document.getElementById("bulk"+bulkId+"-attachOrderBtn").removeAttribute("disabled");
        document.getElementById("bulk"+bulkId+"-attachOrderBtn").innerHTML="ACEPTAR";
    }
</script><script>
    function setZones(bulkId){
        var zonas='<?php echo minify_html(str_replace("'", "\'", optReload4Return($zonasOpts, null, null))); ?>';

        document.getElementById("bulk"+bulkId+"-origin-zone").innerHTML=zonas;
        document.getElementById("bulk"+bulkId+"-destination-zone").innerHTML=zonas;
    }
</script><script>

    var lastBulk=<?=@$bulkId?>;
    function addBulk(){ lastBulk++;
        $.ajax({
            type: 'POST',
            url: 'newBulk.php?lastBulk='+lastBulk+'&od=<?=$od?>',
            data: $('#bulkOrderData').serialize(),
            success: function (data){
                var div = document.createElement('div');
                div.setAttribute("id", "bulkDiv"+lastBulk);
                div.innerHTML = data;
                //div.setAttribute("style", "margin-bottom: 15px;");
                document.getElementById('bulks').appendChild(div);
                document.getElementById("adr"+lastBulk).innerHTML=adrOpt;
                setZones(lastBulk);
            },
            error: function (data){ alert("Ha ocurrido un error, por favor intenta nuevamente."); }
        });
    }

    function doAdr(bulkId){
        var selected=document.getElementById("adr"+bulkId);
        var selected=selected.options[selected.selectedIndex].value;

        if (selected == -1) {
            document.getElementById("customAdr"+bulkId).setAttribute("style", "margin-top: 6px;");
        } else {
            document.getElementById("customAdr"+bulkId).setAttribute("style", "display: none;");
            $("#bulk"+bulkId+"-origin-zone option[value='"+odirsZ[selected]+"']").attr("selected",true);
        }

        if (selected == 0){
            alert("Debes seleccionar una dirección de origen, de lo contrario no podrás continuar");
        }
    }

    function reloadTransportistas(bulkId, shippingKey, shippingName, fix){
        //changeZona(bulkId); //rectifica que las selecciones de las zonas sean válidas
        //no chequear zonas (se reinicia el select del medio de entrega)
        document.getElementById("bulk"+bulkId+"-transportista-opts").innerHTML='<option value="0">CARGANDO...</option>';

        askTransportistas(bulkId, fix); //hacer algo para que no aparezca el mismo transportista duplicado

        setTimeout(function(){
            //var gotOpts=document.getElementById("bulk"+bulkId+"-transportista-opts").innerHTML;
            //document.getElementById("bulk"+bulkId+"-transportista-opts").innerHTML='<option value="'+shippingKey+'">'+shippingName+'</option>'+gotOpts;
            $("#bulk"+bulkId+"-transportista-opts option[value='"+shippingKey+"']").attr("selected",true);
        }, 350);
    }

//NAME FIX
    function bulksguiFix(){
        if (location.hash == "#createShpRq-p1"){<?php

            if (!empty($wdNameFix)){
                foreach ($wdNameFix as $fixkey => $pins){
                    echo PHP_EOL.'reloadTransportistas('.$pins['bulkId'].', \''.$pins['shippingKey'].'\', \''.$pins['shippingName'].'\', \''.$pins['fix'].'\');'.PHP_EOL;
                }
            }

        ?>}
    }

//CARGOS ADICIONALES
    function confirmCargoExtra(){ sameAjax(null, "createExtraFee", "loading", "extraFeeForm", false); }
<?php } ?>
//REEMBOLSOS
<?php
    if (@$fcRefunds == true){ 
        $scripts=true; require "refund-gui.php"; unset($scripts);
    }
?>
    function cleanRefundForm1(){
        document.getElementById("refundItemF1--1").checked=0;<?php
        foreach ($display as $sllr => $nxtArr){
            foreach ($nxtArr as $keyCf => $ddd){
                if (!isset($canBeShipped[$keyCf])){ continue; }
                echo PHP_EOL.'document.getElementById("refundItemF1-'.$keyCf.'").checked=0;';
            }
        }
    ?>}
    function openRefundP1(){ cleanRefundForm1(); window.location.hash='#refund-p1'; }
    function pRefp1(){ var ok=false;
        if (document.getElementById("refundItemF1--1").checked == true){ ok=true; }<?php //Chequear que al menos un checkbox fue marcado
        foreach ($display as $sllr => $nxtArr){
            $ccc=0; foreach ($nxtArr as $keyCf => $ddd){
                if (!isset($canBeShipped[$keyCf])){ continue; } $ccc++;
                if ($ccc > 1){ $else="else "; } else{ $else=null; }
                echo PHP_EOL.$else.'if (document.getElementById("refundItemF1-'.$keyCf.'").checked == true){ ok=true; }';
            }
        } ?>

        if (ok == true){ sameAjax(null, "proccessRefund1", "loading", "refundForm1", false); }
        else { alert("Debes seleccionar al menos un ítem a reembolsar para continuar"); }
    }
    function pRefp2(){
        sameAjax(null, "proccessRefund2", "loading", "refundForm2", false);
        document.getElementById("sendCodeBtn").removeAttribute("disabled");
        document.getElementById("confirmBtn").removeAttribute("disabled");
        document.getElementById("verifCode").value="";
        document.getElementById("authId").value="";
        document.getElementById("authInput").value="";
        document.getElementById("codeSendingMsg").innerHTML="";
        document.getElementById("codeApprovalMsg").innerHTML="";
        document.getElementById("refund3-codesp").setAttribute("style", "display: none !important;");
    }
    function pRefp3(){
        sameAjax(null, "proccessRefund3", "refund-p3", "refundForm3", -500);
        document.getElementById("confirmBtn").removeAttribute("disabled");
    }
    function check3(){ sameAjax(null, "checkRefundCode", "refund-p3", "refundForm3", -600); }
    function checkLimitAmount(tope, id){
        //Pasar valor a numérico
            var kiwi = document.getElementById('refAm'+id).value;
            kiwi = kiwi.replace(/\$/g,'');
            kiwi = kiwi.replace(/\./g,''); kiwi = kiwi.replace(/\,/g,'');
            kiwi = (kiwi == null || kiwi == undefined || kiwi == "" || kiwi == "...") ? 0 : kiwi;

        //Validar que no exceda tope
            if (kiwi > tope){
                alert("El monto a reembolsar no puede exceder el monto pagado.");
                document.getElementById("refAm"+id).value=tope;
                kiwi=tope;
            }
            //if (kiwi < 1){ kiwi=1; }
            if (kiwi < 1){ kiwi=""; }

        //Formatear el monto ingresado
            document.getElementById("refAm"+id).value=formatNumber.new(kiwi, "");
    }
    function checkLimitRefundQ(tope, id){
        //Validar que no exceda tope
            var kiwi = document.getElementById('refAm'+id+'-q').value;
            if (kiwi > tope){
                alert("La cantidad a reembolsar no puede exceder la disponible para reembolsar.");
                document.getElementById("refAm"+id+"-q").value=tope;
                kiwi=tope;
            }
            if (kiwi < 0){ kiwi=0.1; }

        //Formatear el monto ingresado
            document.getElementById("refAm"+id+"-q").value=kiwi;
    }

    //FUNCIONES DEDICADAS
    function partialRefund(item){<?php //no se incluye el valor de envío ?>
        cleanRefundForm1(); //LIMPIAR SELECCIONES PREVIAS
        document.getElementById("refundItemF1-"+item).checked=1; //Autoseleccionar el ítem solicitado
        pRefp1(); //ENVIAR AL PASO 2
    }
    function anularItem(item){
        partialRefund(item); window.location.hash = "#loading";
        setTimeout(function(){ pRefp2(); }, 350);
    }
    function anularPedido(){<?php //SE INCLUYE el valor de envío (en base a lo que quede de saldo disponible) ?>
        document.getElementById("refundItemF1--1").setAttribute("checked", "");<?php
        foreach ($display as $sllr => $nxtArr){
            foreach ($nxtArr as $keyCf => $ddd){
                echo PHP_EOL.'document.getElementById("refundItemF1-'.$keyCf.'").setAttribute("checked", "");';
            }
        } ?>
        pRefp1(); window.location.hash = "#loading";
        setTimeout(function(){ pRefp2(); }, 350);
    }

//OTRAS COSAS
function upload(){ sameAjax(null, "uploadFile", "saving", "uploadForm", true); }<?php
echo PHP_EOL; require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/disableSubmitWithEnter.js";
echo PHP_EOL; require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/formatNumber.js"; echo PHP_EOL;

if ($s == true){ #FUNCIONES JS HABILITADAS EN EL MODO VENDEDOR ?>
    function changeEstado(estado, key){
        document.getElementById("button"+key+"Div").style="";
        document.getElementById("buttonChgSt"+key).setAttribute("onclick", "applyEstado("+estado+", "+key+")");
    }

    function applyEstado(estado, key){
        //OBTENER DATOS
            var detail=document.getElementById("chgStInput"+key).value;

        //GENERAR FORMULARIO TEMPORAL
            var tempForm='<input type="hidden" name="estado" value="'+estado+'"><input type="hidden" name="glosa" value="'+detail+'"><input type="hidden" name="key" value="'+key+'">';
            document.getElementById("china").innerHTML=tempForm;

        //APLICAR CAMBIOS
            sameAjax(null, "changeItmStatus", "saving", "china", true);

        //LIMPIAR FORMULARIO
            document.getElementById("china").innerHTML="";
    }
<?php
}

#TRACKING
   #if (!empty($history)){
   #    #OBTENER EL ÚLTIMO MOVIMIENTO DE CADA ÍTEM Y ACTUALIZAR EL ESTADO (status$x)
   #        foreach ($history as $key => $regs){ $ok=false;
   #            foreach ($display as $sllr => $nxtArr){
   #                foreach ($nxtArr as $keyCf => $ddd){
   #                    if ($keyCf == $key){ $ok=true; break 2; }
   #                }
   #            }
   #            if ($ok == true){
   #                $lastK=array_key_last($regs); $thisEstado=$regs[$lastK]['st'];
   #                echo PHP_EOL.'document.getElementById("status'.$key.'").innerHTML="'.$estados[$thisEstado].'";';
   #                if ($s == false){
   #                    echo PHP_EOL.'document.getElementById("ico'.$key.'").setAttribute("src", "'.icoLoc($estIco[$thisEstado]).'");';
   #                    echo PHP_EOL.'document.getElementById("stMayusLabel'.$key.'").innerHTML="'.mb_strtoupper($estados[$thisEstado]).'";';
   #                } else{
   #                    echo PHP_EOL.'document.getElementById("estSelectorItem'.$key.'-0").removeAttribute("checked", "");';
   #                    echo PHP_EOL.'document.getElementById("estSelectorItem'.$key.'-'.$thisEstado.'").setAttribute("checked", "");';
   #                }
   #            }
   #        }

   #    #FORMATEAR EL HISTORIAL Y ACTUALIZAR EL trackingHistory$x
   #    if ($s == false){
   #        foreach ($history as $key => $regs){
   #            $thisHistory=null; krsort($regs);
   #            foreach ($regs as $ky => $ct){
   #                $estadoActual=$estados[$ct['st']];
   #                if (!empty($ct['cm'])){ $comment=" <em>(".htmlentities($ct['cm'], ENT_QUOTES).")</em>"; } else{ $comment=null; }
   #                $fecha=date("d / m / Y", strtotime($ct['dt']))." a las ".date("H:i", strtotime($ct['dt']))."hrs.";

   #                $thisHistory.='<span class="w-100p displayBlock"><b>'.$fecha.'</b> | '.$estadoActual.$comment.'</span>';
   #            }
   #            if (!is_null($thisHistory)){
   #                echo PHP_EOL.'document.getElementById("trackingHistory'.$key.'").setAttribute("class", "");';
   #                echo PHP_EOL.'document.getElementById("trackingHistory'.$key.'").innerHTML=\''.minify_html($thisHistory).'\';';
   #            }
   #        }
   #    }
   #}

#MENSAJERÍA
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
            if (@$sellers[$sellerId]){
                if ($data['destinatario'] == $acid){ $me=$acid; $he=$data['emisor']; $rol="to"; }
                elseif ($data['emisor_type'] == 1 && $data['emisor'] == $acid){ $me=$acid; $he=$data['destinatario']; $rol="from"; }
                else{ exit(); }
                $mensajes=json_decode($data['mensajes'], true, 512, JSON_BIGINT_AS_STRING);

                $unreaded=0; $cache4me=0; $cache4he=0;
                include dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/formatMensajes.php'; //formatMensajes($msg, $rol)
                echo PHP_EOL.'document.getElementById("msgC'.@$sellers[$sellerId].'").innerHTML=\''.minify_html($dd).'\';';
            }
        }

        foreach ($sellers as $sellerId => $cc){
            if (!@$gotMessage[$sellerId]){ echo 'document.getElementById("msgC'.$cc.'").innerHTML="";'; }
        }
    } else{
        foreach ($sellers as $sellerId => $cc){ echo'
            document.getElementById("msgC'.$cc.'").innerHTML="";';
        }
    }

    foreach ($sellers as $sellerId => $cc){ echo'
        document.getElementById("msgC'.$cc.'").scrollTop = document.getElementById("msgC'.$cc.'").scrollHeight;';
    }

?></script>
<?php $disableCartBtn=true; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>