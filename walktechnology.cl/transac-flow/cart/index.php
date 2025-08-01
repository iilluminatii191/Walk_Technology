<?php
$extract_get=0; $extract_post=0; $extract_order="core"; $modulo[1]="security"; $modulo[2]="accounts";
$modulo[3]="transactions"; $modulo[4]="dates"; $modulo[5]="zonas"; $modulo[6]="dinero";
$modulo[7]="sell-items"; $modulo[8]="profiles"; $modulo[9]="categories"; $modulo[10]="address";
$modulo[11]="analytics"; $searchead=true;
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; unset($estados);

if (checkCookie() == true){
    if (session_logged($_COOKIE['walker_session'])){
        $acid=mysqli_real_escape_string($accBD, getAccountId());
        $get=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cart FROM accounts WHERE wid='$acid'"));
        $cart=json_decode(@$get['cart'], true, 512, JSON_BIGINT_AS_STRING);
    } else{
        $visitorId=mysqli_real_escape_string($accBD, getWalkerId());
        $get=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT content FROM temp_carts WHERE walker_id='$visitorId'"));
        $cart=json_decode(@$get['content'], true, 512, JSON_BIGINT_AS_STRING);
    }

    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/cartCore.php';

    if (!isset($reloadMode)){
        $section = "cart"; $title="Carro de Compras"; $js[1]="zepto";
        require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';
    }
} else{ header("Location: /"); }
?>
<?php if (!isset($reloadMode)){ ?>
<body style="/*background: linear-gradient(30deg, #e80061, #ad55c1) !important;background: url(https://image.freepik.com/free-photo/aurora-borealis-northern-lights_131985-264.jpg);*/background: linear-gradient(rgb(24 6 46 / 4%),rgba(24, 6, 46,0.4)), url(<?=$assetsLink?>images/12400.jpg);/* para el que lea esto, cuál queda mejor?: el que ya está, https://image.freepik.com/free-photo/deep-sky-astrophoto_146671-12399.jpg o https://image.freepik.com/free-photo/fantastic-winter-meteor-shower-snow-capped-mountains_146671-12398.jpg ??*/; background-size: cover; background-repeat: no-repeat; background-attachment: fixed !important;"><!-- class="mix2-inv-bg"-->
	<!-- STARTING BREADCRUMB -->
		<div class="breadcrumb desktop-only">
			Estás en: &nbsp; <a href="/" class="white-font wf-hover bold">INICIO</a> &nbsp; > &nbsp; MI CARRO
		</div>
	<!-- /end BREADCRUMB -->
    <div class="mobile-only"><br><br><br></div><?php
    
    if (@$_GET['msg'] == 2){ echo'
        <div class="w-100p white-bg dark-font centr-centro-pag" style="padding: 18px; font-family: Titillium-Bold; margin-top: 13px; margin-bottom: -12px;">
            <img src="'.$assetsLink.'images/exclamation-circle-dark.svg" style="height: 24px; margin-top: 3px; margin-right: 7px;"> &nbsp;Lo sentimos, no es posible crear transacciones en las que el vendedor sea el comprador. Selecciona ítems válidos para continuar.
        </div>';
    }

    ?><div class="small-container mob-apply-containerv2">
        <h1 style="margin: 0; font-family: Titillium-Bold;">MI CARRO</h1>
        <hr style="margin: 0; margin-bottom: 23px; min-width: 100% !important;"><?php } ?>
        <form action="/transac-flow/checkout/review/" id="cart" method="post" onkeypress="return pulsar(event)"><div class="grid-x grid-padding-x" style="width: 100%;"><?php
            $next="small-12";
            if (@$subtotalPr > 0 OR @$subtotalSv > 0 OR @$subtotalShipping > 0 OR @$subtotal_SRecs > 0){ echo'
            <div class="large-3 medium-12 cell">
                <div class="sumside-cart">
                    <div class="in-pargin">';
                        if ($subtotalPr > 0){ echo'
                            <h5 class="marg-0"><b>Productos:</b> $'.number_format($subtotalPr,0,',','.').'</h5>';
                        }
                        if ($subtotalSv > 0){ echo'
                            <h5 class="marg-0"><b>Servicios:</b> $'.number_format($subtotalSv,0,',','.').'</h5>';
                        } echo'

                        <h5 class="marg-0"><b>Envío:</b> $'.number_format($subtotalShipping,0,',','.').'</h5>';
                        if ($subtotal_SRecs > 0){ echo'
                            <h5 class="marg-0"><b>Recargos:</b> $'.number_format($subtotal_SRecs,0,',','.').'</h5>';
                        }

                        $total = $subtotalPr + $subtotalSv + $subtotalShipping + $subtotal_SRecs; echo'
                        <h3 style="font-family: Titillium-Bold;">TOTAL: <span class="subrayado">$'.number_format($total,0,',','.').'</span>.-</h3>
                    </div>
                    <input type="submit" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font bold ff-Tt-Bold-hover w-100p marg-0" style="font-size: 1.24em;" value="FINALIZAR PEDIDO">
                </div>
                <hr style="margin: 11px auto;">
                <div style="margin: 0 8px;">
                    <a onclick=\'sameAjax("refresh", null, null)\' class="button hollow primary bold w-100p" style="font-size: 1.07em; line-height: 9px;">ACTUALIZAR</a>
                </div>
            </div>'; $next="large-9 medium-12";
            } elseif (!empty($carro)){ echo'
                <div class="large-3 medium-12 cell">
                    <div class="sumside-cart">
                        <input type="submit" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font bold ff-Tt-Bold-hover w-100p marg-0" style="font-size: 1.24em;" value="FINALIZAR SOLICITUD">
                    </div>
                    <hr style="margin: 11px auto;">
                    <div style="margin: 0 8px;">
                        <a onclick=\'sameAjax("refresh", null, null)\' class="button hollow primary bold w-100p" style="font-size: 1.07em; line-height: 9px;">ACTUALIZAR</a>
                    </div>
                </div>'; $next="large-9 medium-12";
            }
            ?><div class="<?=$next?> cell"><?php
            if (!empty($carro)){ $v="lookatMe".@$focusOn; $$v="autofocus";
                #Recorrer el carro y obtener medios de entrega seleccionados. Acoplar los que tengan el mismo medio y calcular precio.
                //Los que estén sin medio de entrega, quedan solitos (sin agrupador de medio de envío)
                #Recorrer array que contiene el carro formateado e imprimir datos.
                foreach ($carro as $sellerId => $data){
                    foreach ($data as $shipWay => $infinf){
                        foreach ($infinf as $shipId => $infer){
                            foreach ($infer as $origenAdrId => $infur){
                                ################################################
                                ### agregar argumento del origen del ítem??? ###
                                ################################################

                                $toCounter=count($infur);
                                foreach ($infur as $destAdrId => $inf){
                                    $shippingLabel=null; $ship404=null;
                                    $p=@$inf[0]['price']; $envioPor="<b>ENVÍO POR:</b> ";
                                    if ($p > 0){ $pNote=" <em>($".number_format($p,0,',','.').")</em>"; } else{ $pNote=null; }

                                    if ($shipWay == "rt"){ $shipNm="Retiro en Tienda ".$inf[0]['name'].@$pNote; $envioPor=null; }
                                    elseif ($shipWay == "rtx"){ $shipNm="En punto de encuentro".@$pNote; $envioPor=null; }
                                    elseif ($shipWay == "dig"){ $shipNm="A distancia (digital)".@$pNote; $envioPor=null; }
                                    elseif ($shipWay == "wd"){ $shipNm="Walk Delivery".@$pNote; } // && $p > 0
                                    elseif ($shipWay == "ws"){ $shipNm="Walk Shipping".@$pNote; } // && $p > 0
                                    elseif ($shipWay == "ss"){ $shipNm=$inf[0]['name'].@$pNote; } // && $p > 0
                                    elseif ($shipWay == "ts"){ $shipNm=$inf[0]['name'].@$pNote; } // && $p > 0
                                    elseif ($shipWay == "ac"){ $shipNm="A acordar".@$pNote; $envioPor=null; }
                                    elseif ($shipWay == "delivery"){ $shipNm="Delivery del vendedor".@$pNote; }
                                    else{ $ship404=true; }

                                    //si el destino es más de 1 (se contabiliza antes de entrar a la iteración del destino), agregar argumento de dirección a la que se dirije
                                    if ($toCounter > 1){
                                        if (!isset($adrCache[$destAdrId])) {
                                            $adrCache[$destAdrId]=adrNameV2($destAdrId);
                                        } else{
                                            if (empty($adrCache[$destAdrId])){
                                                $adrCache[$destAdrId]=getZoneNameById($adrCache[$destAdrId]);
                                                if (empty($adrCache[$destAdrId])){
                                                    $skipArg=true;
                                                }
                                            }
                                        }

                                        if (isset($skipArg)){ unset($skipArg); continue; }
                                        else{
                                            if (empty($adrCache[$destAdrId])){ $arg=null; }
                                            else{ $arg=" · A ".$adrCache[$destAdrId]; }
                                        }
                                    } else{ $arg=null; }

                                    //finalizar shipping label
                                    if (!isset($ship404)){ $shippingLabel=' · '.$envioPor.$shipNm.$arg; } echo'

                                    <div style="margin-bottom: 20px !important; opacity: .9;">
                                        <div class="h4 dark-bg" style="/*box-shadow: 0px -10px 17px 2px rgb(255 255 255 / 18%);*/ font-family: Titillium-Regular; letter-spacing: .2px; padding: .5px 15px; border-top-left-radius: 11px; border-top-right-radius: 11px; margin-bottom: 0; width: fit-content; z-index: 999; position: relative;     border-bottom-right-radius: 9px;"><a href="/profile/?id='.encode($sellerId).'" class="white-font wf-hover">'.$seller[$sellerId].'</a>'.$shippingLabel.'</div>
                                        <div class="grid-x dark-bg cart-shadow" style="border-top-right-radius: 11px; border-bottom-right-radius: 11px;  border-bottom-left-radius: 11px;">';

                                            #MOSTRAR ALERTAS RELACIONADAS A PRODUCTOS
                                            foreach ($inf[1] as $x => $cont){
                                                #BUSCAR ALERTAS NO STOCK (AGOTADO)
                                                if (isset($ALERTA_NOSTOCK[$cont['cartKey']])){
                                                    if (!isset($alertaOpened)){ echo'<div class="small-12 cell">'; $borderTOP='border-top-right-radius: 11px;'; } else{ $borderTOP=null; } echo '

                                                    <div style="padding: 11px 8px; padding-left: 19px !important; background: #0000d6/*darkblue*/;'.@$borderTOP.' font-family: GlacialIndifference-Regular; font-size: 1.29em/*larger*/;">
                                                        <img src="'.$assetsLink.'images/exclamation-triangle-white.svg" style="height: 24px; margin: 0 3px; margin-top: -3px !important;">
                                                        <strong><u style="font-family: GlacialIndifference-Bold;">PRODUCTO SIN STOCK:</u></strong> <em>'.$cont['itmName'].'</em>
                                                    </div>';

                                                    $alertaOpened=true; $nostockMSG=true;
                                                }

                                                if (isset($ALERTA_QUANT_SUP_STOCK[$cont['cartKey']])){ //CANTIDAD SUPERA AL STOCK
                                                    if (!isset($alertaOpened)){ echo'<div class="small-12 cell">'; $borderTOP='border-top-right-radius: 11px;'; } else{ $borderTOP=null; } echo '

                                                    <div style="padding: 11px 8px; padding-left: 19px !important; background: #0000d6/*darkblue*/;'.@$borderTOP.' font-family: GlacialIndifference-Regular; font-size: 1.29em/*larger*/;">
                                                        <img src="'.$assetsLink.'images/exclamation-triangle-white.svg" style="height: 24px; margin: 0 3px; margin-top: -3px !important;">
                                                        <strong><u style="font-family: GlacialIndifference-Bold;">STOCK <!--DEL VENDEDOR -->INSUFICIENTE <em>(</u></strong>'.$cont['itmName'].'<strong><u>)</em>:</u></strong> Para este método de entrega o destino hay <b>'.$ALERTA_QUANT_SUP_STOCK[$cont['cartKey']]['mxS'].' '.$unit[$ALERTA_QUANT_SUP_STOCK[$cont['cartKey']]['unit']].'</b><!--&nbsp;

                                                        <a class="tipDoor" style="font-size: 0.89em !important;">
                                                            <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 21px; margin-top: -3px;">
                                                            <span class="dark-font tipContent">
                                                                <u><b>PUEDES CONTINUAR SI CONVERSASTE CON EL VENDEDOR</b></u> y este puede soportar l@s '.$ALERTA_QUANT_SUP_STOCK[$cont['cartKey']]['cant'].' '.$unit[$ALERTA_QUANT_SUP_STOCK[$cont['cartKey']]['unit']].' que quieres comprar.<br><br>En caso contrario, lo más probable es que el <b>VENDEDOR ANULE EL PEDIDO</b> y/o hayan periodos de <u>espera muy largos</u>.
                                                            </span>
                                                        </a>-->
                                                    </div>';

                                                    $alertaOpened=true; //$MSG=true;
                                                }

                                                if (isset($ALERT_FLOAT_QUANT[$cont['cartKey']])) {
                                                    if (!isset($alertaOpened)){ echo'<div class="small-12 cell">'; $borderTOP='border-top-right-radius: 11px;'; } else{ $borderTOP=null; } echo '

                                                    <div style="padding: 11px 8px; padding-left: 19px !important; background: #0000d6/*darkblue*/;'.@$borderTOP.' font-family: GlacialIndifference-Regular; font-size: 1.29em/*larger*/;">
                                                        <img src="'.$assetsLink.'images/exclamation-triangle-white.svg" style="height: 24px; margin: 0 3px; margin-top: -3px !important;">
                                                        <strong><u style="font-family: GlacialIndifference-Bold;">AVISO <em>(</u></strong>'.$cont['itmName'].'<strong><u>)</em>:</u></strong> <b>La cantidad indicada es decimal</b>

                                                        <a class="tipDoor" style="font-size: 0.89em !important;">
                                                            <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 21px; margin-top: -3px;">
                                                            <span class="dark-font tipContent">
                                                                Si estás comprando <b>UNIDADES (ENTERAS)</b> DEBES <b>BORRAR EL <u>PUNTO</u> O <u>COMA</u></b>.<br><br><!--Por el contrario, -->Si estás comprando algo <b>A GRANEL <em>O SIMILAR</em></b> (por ejemplo 1,4 kilos de limones, SOLO IGNORA ESTE MENSAJE).<br><br>NOTA: 1,1 o 1.1 son considerados iguales (ambos son decimales, independiente si usan punto o coma).
                                                            </span>
                                                        </a>
                                                    </div>';

                                                    $alertaOpened=true;
                                                }
                                                
                                                ########################################################
                                                #### AQUÍ PONER OTRAS ALERTAS (EJ. REQUIERE X COSA) ####
                                                ########################################################
                                            }

                                            if (isset($alertaOpened)){ echo'</div>'; unset($alertaOpened); }
                                            if (isset($alertaOpened)){ //unset($alertaOpened);
                                                if (isset($nostockMSG)){
                                                    //echo'<span style="padding: 11px 5px;">No puedes comprar de ofertas sin stock</span>';
                                                }
                                            }
                                                

                                            #LISTAR ÍTEMS
                                            $s=0; foreach ($inf[1] as $x => $cont){ $s++;
                                                #if (parOimpar($s) == 0){ //Impar $border="border-bottom-left-radius: 7px;"; } else{ //Par $border="border-bottom-right-radius: 7px;"; }
                                                echo'
                                                <div class="large-6 medium-12 cell">
                                                    <div class="card shadow-oneside hov-theme-hover cart-card white-font" style="background-image: url('.$assetsLink.'cartItmCover.svg), url('.imageSrcMaker($cont['itmType'], $cont['itmImag']).'); border-radius: 7px;">
                                                        <div class="ccart-style ie-ccart-patch">
                                                            <a onclick="deleteItem('.$cont['cartKey'].')" class="delete wf-hover"><span class="desktop-only white-font">Eliminar</span><img src="'.$assetsLink.'images/trash-alt.svg"></a>
                                                            <div class="grid-x">
                                                                <div class="large-1 medium-2 small-2 centr-centro-pag usecheckbox">';
                                                                    if ($cont['mark'] == -1){ $chk=null; $v='no'; } else{ $chk="checked"; $v="yes"; } echo'
                                                                    <input type="checkbox" onclick=\'sameAjax("checker", '.$cont['cartKey'].', "'.$v.'")\' id="k'.$x.'" '.$chk.'>
                                                                    <label for="k'.$x.'"></label>
                                                                </div>
                                                                <div class="large-11 medium-10 small-10 centr-centro-pag">
                                                                    <h4 class="bold name"><a href="'.linkMaker($cont['itmType'], $cont['itmNumb']).'" class="white-font wf-hover">'.$cont['itmName'].'</a></h4>
                                                                </div>';
                                                                if ($cont['vMethod']==="now" OR $cont['vMethod']==="cart"){
                                                                    if ($cont['quantit'] > 0){ echo'
                                                                        <div class="large-4 medium-5 small-5 mg-9 centr-centro-pag">
                                                                            <center><h5 class="cursiva marg-0" style="display: inline-block;">$'.number_format($cont['unitPri'],0,',','.').'</h5>&nbsp;
                                                                                <a class="tipDoor" style="font-size: 0.89em !important;">
                                                                                    <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 21px; margin-top: -9px;">
                                                                                    <span class="dark-font tipContent">
                                                                                        El precio se calcula tomando en cuenta los descuentos y disponibilidad.';
                                                                                        if (!empty($cont['sellDat']['unit'])){
                                                                                             echo'Su venta es por '.mb_strtolower($cont['sellDat']['unit']);
                                                                                        } echo'
                                                                                    </span>
                                                                                </a>
                                                                            </center>
                                                                        </div>
                                                                        <div class="small-1 centr-centro-pag mg-9">
                                                                            <h5>x</h5>
                                                                        </div>
                                                                        <div class="large-3 medium-5 small-5 centr-centro-pag mg-9">'; $fName="lookatMe".$cont['cartKey']; echo'
                                                                            <input onchange="updateQuantity('.$cont['cartKey'].', this)" class="marg-0 white-font ie-black-patch ie-whitefont-patch" style="background: rgb(0,0,7,0.3);" type="number" step="any" placeholder="Cantidad" value="'.$cont['quantit'].'" '.@$$fName.'>
                                                                        </div>
                                                                        <div class="small-1 centr-centro-pag mg-9">
                                                                            <h5>=</h5>
                                                                        </div>
                                                                        <div class="large-3 medium-12 small-12 centr-centro-pag mg-9">
                                                                            <h4 class="cursiva bold">$'.number_format($cont['totalPr'],0,',','.').'</h4>
                                                                        </div>';
                                                                    } elseif (@$cont['unitPri'] > 0){ echo'
                                                                        <div class="small-12 centr-centro-pag mg-9">
                                                                            <h4 class="cursiva">$'.number_format($cont['unitPri'],0,',','.').'</h4>
                                                                        </div>';
                                                                    } else{
                                                                        echo'<div class="small-12 centr-centro-pag mg-9">
                                                                            <h5 class="cursiva">Sin información del precio</h5>
                                                                        </div>';
                                                                    }
                                                                } elseif ($cont['vMethod'] === "quotation"){
                                                                    echo'<div class="large-8 small-6 centr-centro-pag mg-9">
                                                                        <h4 class="cursiva">Cotizar</h4>
                                                                    </div>
                                                                    <div class="small-1 centr-centro-pag mg-9">
                                                                        <h5>x</h5>
                                                                    </div>
                                                                    <div class="large-3 medium-5 small-5 centr-centro-pag mg-9">'; $fName="lookatMe".$cont['cartKey']; echo'
                                                                        <input onchange="updateQuantity('.$cont['cartKey'].', this)" class="marg-0 white-font ie-black-patch ie-whitefont-patch" style="background: rgb(0,0,7,0.3);" type="number" step="any" placeholder="Cantidad" value="'.$cont['quantit'].'" '.@$$fName.'>
                                                                    </div>';
                                                                } else{ //"trade"
                                                                    echo'
                                                                    <div class="small-1 centr-centro-pag mg-9"><img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 23px;"></div>
                                                                    <div class="large-3 small-5 mg-9 centr-centro-pag">
                                                                        <input onchange="updateDealOffer('.$cont['cartKey'].', this)" class="marg-0 white-font ie-black-patch ie-whitefont-patch" style="background: rgb(0,0,7,0.3);" type="text" placeholder="Ofertar" value="'.number_format($cont['dealPrice'],0,',','.').'" '.@$$fName.'>
                                                                    </div>
                                                                    <div class="small-1 centr-centro-pag mg-9">
                                                                        <h5>x</h5>
                                                                    </div>
                                                                    <div class="large-3 small-5 centr-centro-pag mg-9">'; $fName="lookatMe".$cont['cartKey']; echo'
                                                                        <input onchange="updateQuantity('.$cont['cartKey'].', this)" class="marg-0 white-font ie-black-patch ie-whitefont-patch" style="background: rgb(0,0,7,0.3);" type="number" step="any" placeholder="Cantidad" value="'.$cont['quantit'].'" '.@$$fName.'>
                                                                    </div>
                                                                    <div class="large-3 small-12 centr-centro-pag mg-9">
                                                                        <h4 class="cursiva">Por negociar</h4>
                                                                    </div>';
                                                                } echo'
                                                            </div>
                                                            
                                                            <hr>

                                                            <div class="overflow-x-pinkStyle" style="min-height: 84px; max-height: 84px; overflow-y: auto; overflow-x: hidden;">';

                                                            if (!empty($cont['sellDat']['pComment'])){
                                                                echo'<center><span style="font-size: 1.13em;"><em>'.$cont['sellDat']['pComment'].'</em></span></center>';
                                                                unset($cont['sellDat']['pComment']);
                                                            } echo'

                                                            <ul>'; itemGlosa($cont); echo'</ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>';
                                            } echo'

                                            <div class="large-6 medium-12 cell">
                                                <div class="card shadow-oneside hov-theme-hover white-font desktop-only" style="border-radius: 7px; height: 230px; background-color: #7100ff /*#006dff*/; margin: 7px;">
                                                    <a href="/profile/?id='.encode($sellerId).'" class="ccart-style ie-ccart-patch centr-centro-pag white-font" style="height: 190px;"><center style="font-family: Titillium-Bold; font-size: 1.36em; letter-spacing: .01em; line-height: 33px;">
                                                        <img src="'.$assetsLink.'images/plus.svg" style="height: 77px; display: block;">
                                                        COMPRAR MÁS COSAS DE ESTE VENDEDOR
                                                    </center></a>
                                                </div>
                                                <div class="card shadow-oneside hov-theme-hover white-font mobile-only w-100p" style="border-radius: 7px; background-color: #7100ff; margin: 0; padding: 2%;">
                                                    <a href="/profile/?id='.encode($sellerId).'" class="white-font grid-x grid-padding-x">
                                                        <div class="medium-4 small-3 centr-centro-pag"><img src="'.$assetsLink.'images/plus.svg" style="height: 49px;"></div>
                                                        <div class="medium-8 small-9 cell centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1.36em; letter-spacing: .001em; line-height: 24px;">COMPRAR MÁS COSAS DE ESTE VENDEDOR</div>
                                                    </center></a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>';
                                }
                            }
                        }
                    }
                } //print_r($cart); echo "<br>"; print_r($carro);
            } else{
                echo'<center><h2 style="margin-bottom: 70vh;">Tu carrito está vacío. <a href="/" class="white-font wf-hover" style="font-family: Titillium-Bold;">¡Vamos a llenarlo!</a></h2></center>';
            }
            ?></div>
        </div></form><?php if (!isset($reloadMode)){ ?>
    </div>

<div class="modal" id="loading">
    <div class="centr-centro-pag">
        <span style="font-family: Titillium-Bold;position: absolute;font-size: 2em;">CARGANDO...</span>
        <img src="<?=$assetsLink?>loading.svg" style="width: 30vw;">
    </div>
</div>
</body><?php } ?>

<?php if (!isset($reloadMode)){
    $disableCartBtn=true; ?>
    <script>
        function sameAjax(action, id, val1){
            $.ajax({
                type: 'POST', 
                url: 'dog.php?action='+action+'&id='+id+'&v1='+val1,
                data: null, //$('#fulfillmentConfigs').serialize()
                beforeSend: function () {
                    window.location.hash = '#loading';
                },
                success: function (data){ //window.location.hash = '#focusme';
                    $("#cart").html(data); window.history.back(1);
                },
                error: function (data){
                    window.history.back(1);
                    $("#cart").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
                }
            });
        }

        <?php require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/disableSubmitWithEnter.js"; ?>

        function updateQuantity(id, cantidad){ cantidad=cantidad.value; sameAjax("update", id, cantidad); }
        function updateDealOffer(id, deal){ deal=deal.value; sameAjax("updateDeal", id, deal); }
        function deleteItem(id){ sameAjax("delete", id, null); }
    </script><?php
    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; 
} ?>