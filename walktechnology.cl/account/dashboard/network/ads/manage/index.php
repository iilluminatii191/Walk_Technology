<?php
$here = "network"; $var = "net-ads-wlk"; $js[1] = "sorttable"; $deleteHubContainer=true; $useAdsDB=true; $notExtract=true; $modProf=true; $trabajos=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';
?><!-- CUERPO -->
<div class="medium-container">
    <a href="../?<?=$bedge_cadena?>" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: -3px;">« Volver al menú</a>

    <div class="grid-x" style="margin-bottom: 39px;">
        <div class="large-8 small-12">
            <h2 style="font-family: Titillium-Bold;">Anuncios en Walk</h2>
        </div>
        <div class="large-4 small-12 centr-centro-pag">
            <a href="new/?<?=$bedge_cadena?>" class="button secondary searcherbtns-formato w-100p marg-0 bold-hover" style="border-radius: 30px;font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/plus-dark.svg" style="height: 23px; margin-top: -4px;">&nbsp; Crear Nuevo Anuncio</a>
        </div>
    </div><?php
    //$thisAccid = accId_BP($bus, $bridge);
    $get = mysqli_query($adsBD, "SELECT ad_id, user_driver, estado, fecha_submit, what, element_id, stock_id, position, booking, amount, days, frase2promo, themoney FROM ads WHERE user='$account' ORDER BY ad_id DESC");

    if (!mysqli_num_rows($get)){
        echo '<br><center><h3><b>No tienes direcciones registradas aún 🙁</b></h3></center>';
    } else{ ?>
        <style>
            .bigger{ font-family: Titillium-Bold; font-size: 1.57em; line-height: 22px !important; }
            .little{ font-size: 1.13em; margin-bottom: -2px !important; }
            .little-focus{ font-size: 2em/*.24*/; font-weight: bold; margin-top: -14px !important; font-family: Titillium-Bold; }
            .mgm29{ margin-top: -29px !important; }
        </style>
        <div class="grid-x grid-padding-x"><?php $names=array();
            while ($ad = mysqli_fetch_assoc($get)){ ?>
                <div class="medium-6 small-12 card white-font marg-0 centr-centro-pag" style=" padding: 12.5px !important;">
                    <div class="w-100p" style="border-radius: 13px; background: #00008bd6;">

                        <div class="grid-x grid-padding-x" style="padding: 20px; padding-bottom: 0 !important;">
                            <div class="large-4 small-12 cell centr-centro-pag">
                                <div class="w-100p">
                                    <p class="marg-0 little" style="margin-bottom: 9px !important;">Anuncio N°</p>
                                    <p class="marg-0 little-focus" style="line-height: 25px !important;"><?=$ad['ad_id']?></p>
                                </div>
                            </div>
                            <div class="large-8 small-12 cell centr-centro-pag">
                                <div class="grid-x w-100p"><?php
                                    if ($ad['estado'] == -4){ //pausado 
                                        $estado="PAUSADO"; $color="darkseagreen"; $stIco="icicles";

                                    } elseif ($ad['estado'] == -3){ //cancelado
                                        $estado="CANCELADO"; $color="red"; $stIco="times";

                                    } elseif ($ad['estado'] == -2){ //objetado 
                                        $estado="CUESTIONADO <em>(REVISIÓN)</em>"; $color="orange"; $stIco="ellipsis-h";

                                    } elseif ($ad['estado'] == -1){ //rechazado 
                                        $estado="RECHAZADO"; $color="red"; $stIco="skull-crossbones";

                                    } elseif ($ad['estado'] == 0){ //pendiente pago
                                        $estado="PENDIENTE DE PAGO"; $color="red"; $stIco="coins";
                                        $money=json_decode($ad['themoney'], true, 512, JSON_BIGINT_AS_STRING);
                                        $lastK=array_key_last($money);
                                        $split=true; $inSplit='<a href="/s?pl='.encode($money[$lastK]['pl']).'" style="color: greenyellow; font-family: Titillium-Bold;">Ir a Pagar &nbsp;<img src="'.$assetsLink.'images/external-link-square-alt.svg" style="height: 23px; margin-top: -3px;"></a>';
                                        $splitStyleSup="font-size:  1.2em;"; $splitStyleInf="font-size:  1.27em;";

                                    } elseif ($ad['estado'] == 1){ //pagado y en revisión
                                        $estado="EN REVISIÓN"; $color="dodgerblue"; $stIco="ellipsis-h";

                                    } elseif ($ad['estado'] == 2){ //aprobado y en circulación
                                        $estado="EN CIRCULACIÓN"; $color="greenyellow"; $stIco="check";

                                    } elseif ($ad['estado'] == 3){ //finalizado por el sistema
                                        $estado="FINALIZADO"; $color="lightgray"; $stIco="hourglass-end";

                                    } else{ $estado="??"; $color="white;"; $stIco="question"; }

                                    if (!isset($split)){
                                        $compareBooking=strtotime($ad['booking']); $compareFActual=strtotime($fecha_actual);

                                        if ($compareBooking >= $compareFActual){ $split=true;
                                            $inSplit="<span>PROGRAMADO PARA EL ".date("d/m/Y", strtotime($ad['booking'])).'</span>';
                                        } //$inSplit="<span>CIRCULANDO DESDE EL ".date("d/m/Y", strtotime($ad['booking'])).'</span>';
                                        $splitStyleSup="font-size: 1.4em;margin-bottom: 4px !important;";
                                        $splitStyleInf="font-size: 1em;font-style: italic;font-family: Titillium-Light;line-height: 19px !important;";
                                    }
                                    ?>
                                    <div class="small-3 centr-centro-pag"><img src="<?=$assetsLink?>images/<?=$stIco?>.svg" style="height: 40px;"></div>
                                    <div class="small-9">
                                        <p class="marg-0 little">Estado</p><?php
                                        if (!isset($split)){ ?>
                                            <p class="marg-0 bigger" style="color: <?=$color?>;"><?=$estado?></p><?php
                                        } else{ ?>
                                            <p class="marg-0 bigger" style="color: <?=$color?>;<?=$splitStyleSup?>"><?=$estado?></p>
                                            <p class="marg-0 bigger" style="<?=$splitStyleInf?>"><?=$inSplit?></p>
                                            <?php unset($split); unset($inSplit); unset($splitStyleSup); unset($splitStyleInf);
                                        } ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <center class="centr-centro-pag" style="min-height: 170px;background: #d3d3d357;margin: 25px 0; padding: 25px;">
                            <div class="w-100p"><?php //copiado del ask (con modificaciones)
                                if ($ad['what'] == 1){ //producto
                                    $sPros=array(); $thisPr=$ad['element_id'];
                                    $pr=productInfo($thisPr, 0);
                                    $sPros[$thisPr]['nombre']=htmlspecialchars($pr['nombre'], ENT_QUOTES);
                                    $sPros[$thisPr]['img']=pr1stImage($pr['images']);
                                    $sPros[$thisPr]['priceRank']=null; //el precio de la oferta promocionada se obtiene mediante esta misma fc
                                    $sPros[$thisPr]['return']=true;
                                    $sPros[$thisPr]['blank']=true;
                                    $sPros[$thisPr]['promocionado']=$ad['stock_id'];

                                    $gui=sPros_UI_parser($thisPr, $sPros, null, null);
                                    if ($gui == false){ echo "Ocurrió un error al generar la vista previa"; }
                                    else{ echo $gui; }
                                } elseif ($ad['what'] == 2){ //servicio
                                    $cid=$ad['element_id'];
                                    $svInf = serviceInfo($cid, 0); $cat=array();
                                    $cat['etiqueta'] = htmlspecialchars($svInf['etiqueta'], ENT_QUOTES);
                                    $cat['imagen']=htmlspecialchars($svInf['imagen'], ENT_QUOTES);
                                    $cat['blank']=true; $cat['promocionado']=true;

                                    svGral_UI_parser($cid, $cat, null, null);
                                } elseif ($ad['what'] == 3){ //trabajo
                                    echo adJobParser($ad['element_id'], true, "mgm29", false);
                                } elseif ($ad['what'] == 4){ //banner
                                    echo '<img src="'.$banner_dir.$ad['frase2promo'].'" alt="Banner">';
                                } elseif ($ad['what'] == 5){ //publicación
                                    $parametros['blank']=true; $parametros['promocionado']=true; echo

                                    singlePost_GUI(decode($_POST['ad_element_id']), null, "margin-top: 40px; display: block;", $parametros);
                                } elseif ($ad['what'] == 6){ //agrupador de ítems
                                    $cid=$ad['element_id'];
                                    $svInf = serviceInfo($cid, 0); $cat=array();
                                    $cat['etiqueta'] = htmlspecialchars($svInf['etiqueta'], ENT_QUOTES);
                                    $cat['imagen']=htmlspecialchars($svInf['imagen'], ENT_QUOTES);
                                    $cat['blank']=true; $cat['promocionado']=true;

                                    catHomeGUI($cid, $cat, null, null);
                                } elseif ($ad['what'] == 7){ //frase de inicio
                                    echo '<img src="previews/home.jpeg" style="height: 184.51px !important;">
                                    <p style="margin-top: -106px;text-align: center;font-size: .7em;">'.htmlspecialchars($ad['frase2promo']).'</p>';
                                } elseif ($ad['what'] == 8){ //perfil
                                    echo profileCard(null, $ad['element_id'], "ok", null, "margin-bottom: -25px;", true);
                                } elseif ($ad['what'] == 9){ //marca
                                    echo marcaParser_MINI(true, $ad['element_id'], true, true, null, null, null, null);
                                }
                        ?></div>
                        </center>

                        <div class="grid-x grid-padding-x" style="padding: 20px; padding-top: 0 !important;">
                            <div class="large-6 small-12 centr-centro-pag">
                                <div class="grid-x w-100p">
                                    <div class="small-4 centr-centro-pag"><img src="<?=$assetsLink?>images/clock-white.svg" style="height: 40px;"></div>
                                    <div class="small-8">
                                        <p class="marg-0 little">Estará activo por</p>
                                        <p class="marg-0 bigger"><?=$ad['days']?> DÍAS</p>
                                    </div>
                                </div>
                            </div>
                            <div class="large-6 small-12 centr-centro-pag">
                                <div class="grid-x w-100p">
                                    <div class="small-4 centr-centro-pag"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 40px;"></div>
                                    <div class="small-8">
                                        <p class="marg-0 little">Costó en total</p>
                                        <p class="marg-0 bigger"><?=number_format($ad['amount'], 0, ',', '.')?> PESOS</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="padding: 20px; padding-top: 0 !important;">
                            <div class="grid-x cursiva" style="margin-top: 14px/*30px*/;color: lightgray;border-top: solid 1px lightgray;padding-top: 3px;">
                                <div class="large-6 small-12"><?php
                                    $driver=$ad['user_driver'];
                                    if (!isset($names[$driver])){ $names[$driver]=directProfileName($driver); }
                                    ?><!--<img src="<?=$assetsLink?>images/user.svg" style="height: 23px; margin-top: -4px;">&nbsp; -->Publicado por <?=$names[$driver]?>
                                </div>
                                <div class="large-6 small-12 centr-centro-pag" style="justify-content: flex-end !important;">
                                    <!--<img src="<?=$assetsLink?>images/calendar-alt.svg" style="height: 23px; margin-top: -4px;">&nbsp; -->Ingresado el <?=date("d/m/Y", strtotime($ad['fecha_submit']))?>
                                </div>
                            </div>
                        </div>

                    </div>
                </div><?php
            } ?>
        </div><?php
    } ?>
</div>
<!-- FIN DEL CUERPO -->
</div> </div> </body>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>