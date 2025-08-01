<?php $useOrdersDB=true;
    require dirname($_SERVER['DOCUMENT_ROOT'], 1).'/paylink.walktechnology.com' . '/core.php';

    $encpid=$_GET['payId'];
    $payId = mysqli_real_escape_string($accBD, htmlspecialchars(decode($_GET['payId'])));
    $basis = mysqli_fetch_assoc(mysqli_query($moneyBD, "SELECT account, amount, divisa, creation_way, single2id, order_id, estado_final, fecha_creacion, fecha_expiracion FROM pay_requests WHERE pay_id='$payId' AND pais='1'"));
    if (empty($basis) OR empty($payId)){ header("Location: //www.walktechnology.com/"); }
    if ($basis['estado_final'] == 2){ header("Location: //www.walktechnology.com/"); }

    if ($basis['fecha_expiracion'] != null && strtotime($fecha_actual) >= strtotime($basis['fecha_expiracion'])) {
        $error=6;
    } else{
        $hereURL=urlencode(base64_encode($urlBase.$_SERVER['REQUEST_URI']));
        $hereURLj=$urlBase.$_SERVER['REQUEST_URI'];

        if (isset($_COOKIE['walker_session']) && session_logged()){
            $myid=getAccountId(); $acids='
            <select onchange="refreshAccount(this)" id="paops" style="margin-bottom: 18px !important; font-size: 1.23rem; box-shadow: none; border-color: #fefaff; height: 49px; border-bottom-left-radius: 3px; border-bottom-right-radius: 3px;" class="dark-font white-bg">
                <option value="default">Pagar como '.ucwords(mb_strtolower(getName($myid,null))).'</option>';
                $lookup = mysqli_query($accBD, "SELECT edge_id, cta_child, privilegios, estado FROM accounts_edge WHERE cta_padre='$myid'");
                while ($edge = mysqli_fetch_assoc($lookup)){ $pack=array(); if ($edge['cta_child'] <= 0){ continue; }
                    $pack["bus"] = encode($edge['cta_child']);
                    $pack["bridge"] = encode($edge['edge_id']); $acids.='
                    <option value="'.urlencode(base64_encode(json_encode($pack))).'">Pagar como '.ucwords(mb_strtolower(getName($edge['cta_child'], null))).'</option>';
                } $acids.='
                <option value="logout">Cerrar sesión y cambiar de cuenta</option>
            </select>';
        } else{ 
            $acids='<select onchange="location = this.value" style="margin-bottom: 18px !important; font-size: 1.23rem; box-shadow: none; border-color: #fefaff; height: 49px; border-bottom-left-radius: 3px; border-bottom-right-radius: 3px;" class="dark-font white-bg">
                <option value="'.$hereURLj.'">Pagar como invitado*</option>
                <option value="//www.walktechnology.cl/account/?redir_to='.$hereURL.'">Iniciar Sesión</option>
            </select>
            * IMPORTANTE: Al pagar como invitado es fundamental que guardes el comprobante de pago, ya que de exisitir algún inconveniente podremos corroborar rápidamente la procedencia de los fondos.';
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Zona de Pago | Walk Technology</title>
    <meta name="viewport" content="user-scalable=no, width=device-width, initial-scale=1">
    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>
    <link rel="shortcut icon" href="<?=$assetsLink?>ico/120x120.ico" type="image/vnd.microsoft.icon" />
    <link rel="apple-touch-icon" sizes="120x120" href="<?=$assetsLink?>ico/120x120.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?=$assetsLink?>ico/32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?=$assetsLink?>ico/16x16.png">
    <meta name="theme-color" content="#5F00E5">
    <meta name="keywords" content="">
    <meta name="author" content="Hannss Pusch">
    <link rel="stylesheet" type="text/css" href="<?=$assetsLink?>css/foundation.css">
    <link rel="stylesheet" type="text/css" href="<?=$assetsLink?>css/matrix.css">
    <script src="<?=$assetsLink?>js/zepto.min.js"></script>
    <script><?php
        echo PHP_EOL; require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/formatNumber.js"; echo PHP_EOL;
    ?></script>
    <style>
        @font-face { font-family: Titillium-Light; src: url(../fonts/Titillium-Light.otf); font-display: fallback; }
        @font-face { font-family: Titillium-Bold; src: url(../fonts/Titillium-Bold.otf); font-display: fallback; }
    </style>
</head>

<header class="desktop-only" style="background-color: transparent;">
    <div class="side-x">
        <label for="mobile-button" style="visibility: hidden;"><img class="mobile-nav-open" src="<?=$assetsLink?>images/bars.svg" alt="MENÚ" style="height: 45px;"></label>
        <input type="checkbox" id="mobile-button" class="button-controller"/>
        <div class="mobile-navcontent white-background"></div>
    </div>
    <div class="side-a mobile-center">
        <div class="logo-label" style="background-color: #5F00E5 !important;"></div>
        <a href="https://www.walktechnology.com/"><img src="<?=$assetsLink?>logo/logo.png"></a>
    </div>
</header>
<div class="head-margin mobile-only-flex" style="visibility: hidden;"><div class="sombra" style="height: 22px; width: 100%; opacity: 0.45; position: absolute;"></div></div>

<header class="mobile-only-flex" style="background-color: transparent;">
    <div class="side-x">
        <label for="mobile-button" style="visibility: hidden;"><img class="mobile-nav-open" src="<?=$assetsLink?>images/bars.svg" alt="MENÚ" style="height: 45px;"></label>
        <input type="checkbox" id="mobile-button" class="button-controller"/>
        <div class="mobile-navcontent white-background"></div>
    </div>
    <div class="side-a mobile-center">
        <div class="logo-label" style="background-color: #5F00E5 !important;"></div>
        <a href="https://www.walktechnology.com/"><img src="<?=$assetsLink?>logo/logo.png"></a>
    </div>
</header><?php
if (isset($error)){ $h=" height: 100vh !important;"; }
?><body style="background: linear-gradient(rgba(24, 6, 46, .3),rgba(24, 6, 46, .3)), url(<?=$assetsLink?>images/12401.jpg); background-repeat: no-repeat; background-size: cover; min-height: 100vh;<?=@$h?>">
	<div class="breadcrumb desktop-only" style="visibility: hidden;"></div>
    <div class="mobile-only"><span style="margin-bottom: 100px !important;display: block;visibility: hidden;">fgdsg</span></div>
    <input type="hidden" id="ignorador" value="0">

    <div class="mob-border0-container" style="margin: 0% 9% 0% 9%; padding: 30px;" id="base-load">
        <div class="grid-x" style="background: #450085d6/*#7000d7d6*/;padding: 22px 15%;border-radius: 20px;border: solid;box-shadow: 0 0 13px 12px #9c05ff;margin-top: 15%;margin-bottom: 15%;">
            <div class="large-3 medium-4 small-12 centr-centro-pag">
                <img src="<?=$assetsLink?>loading.svg" style="width: 178px;">
            </div>
            <div class="large-9 medium-8 small-12 centr-centro-pag">
                <div class="w-100p">
                    <span class="mob-center" style="font-family: Titillium-Bold;font-size: 2.7em;display: block;line-height: 39px;letter-spacing: 1px;margin-bottom: 14px;">Por favor espera un momento</span>
                    <span style="font-family: 'Titillium-Light';font-size: 2em;display: block;font-style: italic; line-height: 34px;" class="mob-center">Estamos verificando algunas cosas :)</span>
                </div>
            </div>
        </div>
    </div>

    <?php
    #VERIFICACIONES PREVIAS
        //check(0);
        #FC. DESHABILITADA. AUN NO TERMINADA
    ###########################################################
    #####################
    ############
    ##########  TERMINAR DESARROLLO DE LA FUNCIÓN CHECK!! #####
    ############
    #####################
    ###########################################################

    ?><script>
        document.getElementById("base-load").innerHTML="";
        document.getElementById("base-load").removeAttribute("style");
        document.getElementById("base-load").removeAttribute("class");
    </script>
    <div style="margin: 0% 9% 0% 9%; padding: 30px;" class="mob-border0-container"><?php
        if (isset($error)){ $_GET['error']=$error; $kill=true; }


        if (@$_GET['error'] > 0){ $error=$_GET['error'];
            echo'<div class="w-100p" style="font-size: 1.12em; background-color: #00008bd6/*#800080ed*//*purple*/; color: #fefaff; padding: 15px; margin-bottom: 46px; border-radius: 12px; border: solid; box-shadow: 0 0 13px 12px #05fbff;" id="bananon">';
            if ($error == 1) {
                $msg = "<h4 class='marg-0'><b>Lo sentimos, ha ocurrido un error interno.</b></h4>
                <b>Por favor intenta nuevamente.</b><br>
                Si se ha descontado dinero de tu cuenta, debería devolverse automáticamente en 72 horas hábiles. Si pasa más tiempo y el dinero no ha sido devuelto, por favor contáctanos para solucionar el inconveniente.";
            } elseif ($error == 2) {
                $msg = "<h4 class='marg-0'><b>Lo sentimos, existen irregularidades en la información para proceder con el pago.</b></h4>Por favor cierra completamente el navegador y vuelve a intentar ejecutar el pago.<br>Si el problema persiste, por favor <a href='https://www.walktechnology.cl/contacto/' class='white-font wf-hover bold-hover'>contáctanos</a>.";
            } elseif ($error == 3) {
                $msg = "<h4 class='marg-0'><b>Lo sentimos, el pago ha sido declinado...</b></h4>
                Las posibles causas de este rechazo son:<br>
                * Error en el ingreso de los datos de su tarjeta de Crédito o Débito (fecha y/o código de seguridad).<br>
                * Su tarjeta de Crédito o Débito no cuenta con saldo suficiente.<br>
                * Tarjeta aún no habilitada en el sistema financiero.";
            } elseif ($error == 4) {
                $msg = "<h4 class='marg-0'><b>Lo sentimos, el saldo de la cuenta es insuficiente.</b></h4>
                Para continuar con la transacción, selecciona otro medio de pago.<br>
                Recuerda que si tienes saldo disponible en tu Walk Wallet, puedes pagar el monto restante con otro medio de pago.";
            } elseif ($error == 5) {
                $msg = "<h4><b>Ha ocurrido un problema al finalizar el pago.</b></h4>
                Revisa tu cartola; si el monto fue descontado, debería devolverse automáticamente en 72 horas hábiles. Si pasa más tiempo y el dinero no ha sido devuelto, por favor contáctanos para solucionar el inconveniente.";
            } elseif ($error == 6) {
                $msg = "<h4><b>Ups, este enlace de pago expiró</b></h4>
                Este enlance de pago ya expiró, por lo que no podrás proceder con el pago.";
            } elseif ($error == 7) {
                $msg = "<h4 class='marg-0'><b>Ha ocurrido un problema al completar el pago.</b></h4>
                El saldo de tu Walk Wallet es insuficiente para completar el monto restante de la transacción, o bien, la billetera rechazó el movimiento por motivos de seguridad, por lo que hemos anulado el pago hecho con el otro medio de pago seleccionado.<br><br>
                Por favor revisa tu cartola bancaria, si el monto fue descontado, debería devolverse automáticamente en 72 horas hábiles. Si pasa más tiempo y el dinero no ha sido devuelto, por favor contáctanos para solucionar el inconveniente.";
            } elseif ($error == 8) {
                $msg = "<h4 class='marg-0'><b>Lo sentimos, el Walk Wallet de la cuenta pagadora no tiene saldo suficiente para continuar con la transacción.</b></h4>
                Para continuar, por favor selecciona otro medio de pago.";
            } elseif ($error == 9) {
                $msg = "<h4 class='marg-0'><b>¡Muy bien, revisaremos el pago!.</b></h4>Una vez que verifiquemos el pago, notificaremos por correo a quién efectuó el pago (si iniciaste sesión).";
            } elseif ($error == 10) {
                $msg = "<h4 class='marg-0'><b>Lo sentimos, ha ocurrido un error interno 😥</b></h4>
                <b style='font-size: 1.5em;margin-top: -10px !important;display: block;font-family: Titillium-Bold;color: /*deepskyblue*/orange;'><u style='font-size: 1.3em;'>NO</u> INTENTES NUEVAMENTE</b>
                Revisa si se ha descontado dinero de tu/s cuenta/s; de ser afirmativo CONTÁCTANOS INMEDIATAMENTE. Lamentamos sinceramente todos los inconvenientes que esto pueda ocasionar.";
            } elseif ($error == 11) {
                $msg='<h4 class="marg-0"><b>Oh no 😭<!--, tardaste mucho--><!-- en llegar--></b></h4>
                <b style="font-size: 1.5em;margin-top: -10px !important;display: block;font-family: Titillium-Bold;color: /*#ffae1a*/orange;">Se agotó el stock de uno o más productos<!-- de uno de los pedidos que ibas a pagar-->, por lo que ANULAMOS EL/LOS PEDIDO/S. Este es el detalle:</b>

                <ul style="font-size: 1.19em;margin: 11px;background: #7fffd4b8;border-radius: 5px;padding: 19px;list-style-type: disclosure-open;padding-left: 32px;color: darkblue;line-height: 31px;">
                    <li><b>Pedido #9143</b>
                        <ul style="font-family: Titillium-Bold;font-size: 1.2em;list-style-type: circle;margin-left: 25px;line-height: 27px;">
                            <li><b style="color: #0048ff;">AGOTADO:</b> <em style="color: #000cde;">Cámara Ip Para Exterior</em> <em style="font-size: .85em;">(x1 unidades)</em></li>
                            <li><b style="color: #0048ff;">STOCK INSUFICIENTE:</b> <em style="color: #000cde;">Pendrive de Vidrio</em> <em style="font-size: .85em;">(x100 unidades)</em></li>
                        </ul>
                    </li>
                </ul>

                <div style="font-size: 1.11em;color: aliceblue;margin-left: 4px;margin-bottom: 5px;letter-spacing: .09px;">
                    <p style="margin-bottom: 0;color: antiquewhite; font-weight: bold;">Para comprar los ítems que siguen disponibles, oprime este botón para generar un nuevo pedido: <a href="">IR AL CARRO</a><!--vuelve a agregarlos al carro y genera un nuevo pedido-->.<!-- <em style="font-size: .9em;font-weight:normal;">(No podemos permitir que pagues por algo que no recibirás, por eso anulamos)</em>--></p>
                    <p style="margin-bottom: 0;">Si necesitas ayuda, no dudes en contactarnos o directamente a tu ejecutivo de cuentas 😉.</p>
                </div>';
            } elseif ($error == 12) {
                $msg = "<h4 class='marg-0'><b>Hmm, esto es extraño... 🤔</b></h4>";
                if (@$_GET['extraMSG'] == 1){ $msg.="No pudimos encontrar el pedido que ibas a pagar"; }
                elseif (@$_GET['extraMSG'] == 2){ $msg.="Pareciera que el pedido ya fue pagado... Si presentas algun inconveniente o problemas con los cargos"; }
                elseif (@$_GET['extraMSG'] == 3){ $msg.="Pareciera que el pedido fuese solo un borrador... En este caso no podemos permitir que continúes con el pago; si crees que se trata de un error"; }
                elseif (@$_GET['extraMSG'] == 4){ $msg.="El pedido se encuentra en un estado inválido"; }
                elseif (@$_GET['extraMSG'] == 5){ $msg.="Pareciera que una de las ofertas del pedido que ibas a pagar <em><u><b>ya no se encuentra activa</b></u></em>"; }
                elseif (@$_GET['extraMSG'] == 6){ $msg.="Ocurrió un error al consultar el stock disponible de uno de los ítems que ibas a comprar"; }
                elseif (@$_GET['extraMSG'] == 7){ $msg.="No pudimos determinar el contenido del pedido... contáctanos para revisar qué sucede, o bien intenta crear otro pedido"; }
                $msg.=", por favor contáctanos para revisar que sucedió.";
            } elseif ($error == 13 && isset($mu)){
                $msg = '<h4 class="marg-0 center" style="margin-top: 19px !important;">Antes de continuar... 👇🏻</h4>
                <center><h3 style="font-family: Titillium-Bold; margin-bottom: 42px;">El <u>STOCK</u> de uno o más productos en este instánte es <u>INSUFICIENTE</u></h3></center>

                <!--<p style="font-size: 1.29em;"><b>Opción 1:</b> Si eliges comprar solo lo disponible, te enviaremos a generar un nuevo pedido que incluya solo los ítems disponibles.</p>
                <p style="font-size: 1.29em;"><b>Opción 2:</b> Si continuas de todas formas y NO HAS HABLADO CON EL VENDEDOR, lo más probable es que el o los pedidos sean anulados o bien, <b>se generen grandes <u>RETRASOS</u> en la entrega</b>.</p>-->

                <center>
                    <button type="button" onclick="if (confirm(\'Si eliges comprar solo lo que se encuentra disponible, te enviaremos a generar un nuevo pedido que incluya solo los ítems disponibles.\n\nOPRIME ACEPTAR PARA CONTINUAR SOLO CON LO DISPONIBLE\') == true) { document.getElementById(\'ignorador\').value=1; initPayment(-1); }" class="button secondary w-50p bg-pan-right bg-gradient-hor white-font displayBlock" style="font-family: Titillium-Bold; font-size: 1.3em; border-radius: 50px;">COMPRAR SOLO LO DISPONIBLE</button>
                    <a onclick="if (confirm(\'Si continuas de todas formas y NO HAS HABLADO CON EL VENDEDOR, lo más probable es que el o los pedidos sean anulados o bien, se generen grandes RETRASOS en la entrega debido a la falta de stock.\n\nOPRIME ACEPTAR PARA CONTINUAR CON EL PAGO DE TODAS FORMAS\') == true) { document.getElementById(\'ignorador\').value=2; initPayment(-1); }" class="displayBlock wf-hover" style="color: aliceblue;font-style: italic;">Continuar y pagar de todas formas</a>
                <!--<div class="grid-x grid-padding-x">
                    <div class="large-6 small-12 cell">
                        <button type="button" class="button primary w-100p" style="font-size: 1.3em;border-radius: 50px;">CONTINUAR Y PAGAR DE TODAS FORMAS</button>
                    </div>
                    <div class="large-6 small-12 cell">
                        <button type="button" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font" style="font-family: Titillium-Bold; font-size: 1.3em; border-radius: 50px;">COMPRAR SOLO LO DISPONIBLE</button>
                    </div>
                </div>-->

                <h5 class="right-align">
                    <a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                        <span style="color: burlywood; display: inline-block;">¿Por qué preguntamos esto?</span>&nbsp;
                        <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 21px; margin-top: -4px;">
                        <span class="dark-font tipContent" style="border-radius: 4px;">En algunos casos existe la posibilidad de que un vendedor tenga stock adicional o en camino que no ha subido a la plataforma pero ya estaba previamente acordado con el cliente. Si bien esto ocurre muy raramente, preferimos dar la posibilidad de hacerlo en vez de limitar las opciones.</span>
                    </a>
                </h5>
                ';
            } else{
                echo'<script>document.getElementById("bananon").setAttribute("style", "display: none;");</script>';
            }
            echo @$msg . "</div>";
        }

        if (isset($kill)){ exit(); }

        ?><h1 class="mobmarg-0" style="font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/laugh-wink.svg" class="mobile-only" style="height: 40px; margin-top: -9px; padding: 0 8px !important;">¡YA CASI TERMINAS <img class="desktop-only" src="<?=$assetsLink?>images/laugh-wink.svg"style="height: 40px; margin-top: -9px;">!</h1>
        <div class="grid-x">
            <div class="large-3 small-12 mobile-only"><br>
                <style>.card-boring:hover{ transform: none; }</style>
                <div class="card card-boring white-bg dark-font" style="margin: 0; /*border-top-left-radius: 3px; border-top-right-radius: 3px;*/">
                    <span style="font-size: 1.5625rem; display: block;" class="marg-0">Vas a pagar:</span>
                    <span id="showAmount1" style="font-family: Titillium-Bold; margin-top: -8px; font-size: 1.9375rem; display: block;">$<?=number_format($basis['amount'], 0, ',', '.');?> pesos</span>
                </div>
                <?=$acids?>
            </div>
            <div class="large-9 small-12">
                <span class="marg-0" style="margin-top: 9px !important; font-size: 1.5625rem; display: block;">&nbsp;&nbsp;&nbsp;Indícanos cómo quieres pagar:</span>
                
                <div class="grid-x grid-padding-x">
                    <!-- ITEM --><div class="large-4 medium-6 small-12 cell card">
                        <div class="dark-bg shadow white-font" style="margin: 0; padding-bottom: 1px; padding-top: 20px; opacity: .86; border-top-left-radius: 7px; border-top-right-radius: 7px;"><center>
                            <img src="<?=$assetsLink?>images/money-bill-wave-white.svg" style="height: 77px;">
                            <span style="display: block; font-size: 1.5625rem !important;"><b>Efectivo</b></span>
                            <p style="line-height: 19px; font-size: 1.1em;">Deposita en efectivo a nuestra cuenta bancaria.</p>
                        </center></div>
                        <a onclick="prepareMessage(1)" href="#manual-pay" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font" style="font-family: Titillium-Bold; font-size: 1.3em; margin: 0; padding: 14px; border-bottom-left-radius: 7px; border-bottom-right-radius: 7px;">ELEGIR MEDIO DE PAGO</a>
                    </div>
                    <!-- ITEM --><div class="large-4 medium-6 small-12 cell card">
                        <div class="dark-bg shadow white-font" style="margin: 0; padding-bottom: 1px; padding-top: 20px; opacity: .86; border-top-left-radius: 7px; border-top-right-radius: 7px;"><center>
                            <img src="<?=$assetsLink?>images/laptop.svg" style="height: 77px; margin-bottom: 2.1px;">
                            <span style="display: block; font-size: 1.5625rem !important; line-height: 26.4px;"><b>Transferencia Electrónica de Fondos</b></span>
                            <p style="line-height: 19px; font-size: 1.1em;">Transfiera desde su banco.</p>
                        </center></div>
                        <a onclick="prepareMessage(2)" href="#manual-pay" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font" style="font-family: Titillium-Bold; font-size: 1.3em; margin: 0; padding: 14px; border-bottom-left-radius: 7px; border-bottom-right-radius: 7px;">ELEGIR MEDIO DE PAGO</a>
                    </div>
                    <!-- WALK Wallet --><div class="large-4 medium-6 small-12 cell card" id="walkWallet" style="display: none;">
                        <div class="dark-bg shadow white-font" style="margin: 0; padding-bottom: 1px; padding-top: 20px; opacity: .86; border-top-left-radius: 7px; border-top-right-radius: 7px;"><center>
                            <img src="<?=$assetsLink?>logo/logo.png" style="height: 77px;">
                            <span style="display: block; font-size: 1.5625rem !important;"><b>Walk Wallet</b></span>
                            <p style="line-height: 19px; font-size: 1.1em;" id="wwMessage"></p><!--Utiliza tu saldo para abonar parte o la totalidad del monto a pagar (puedes seleccionarlo junto a otro medio de pago al mismo tiempo).-->
                        </center></div>
                        <a class="button secondary w-100p bg-pan-right bg-gradient-hor white-font" style="font-family: Titillium-Bold; font-size: 1.3em; margin: 0; padding: 14px; border-bottom-left-radius: 7px; border-bottom-right-radius: 7px;" id="wcBtn">SELECCIONAR</a>
                    </div>
                    <!-- ITEM --><div class="large-4 medium-6 small-12 cell card">
                        <div class="dark-bg shadow white-font" style="margin: 0; padding-bottom: 1px; padding-top: 20px; opacity: .86; border-top-left-radius: 7px; border-top-right-radius: 7px;"><center>
                            <img src="<?=$assetsLink?>images/webpay-logo.png" style="height: 77px;">
                            <span style="display: block; font-size: 1.5625rem !important;"><b>WebPay</b></span>
                            <p style="line-height: 19px; font-size: 1.1em;">Paga con  tarjetas de débito y crédito nacionales y extranjeras.</p>
                        </center></div>
                        <a onclick="initPayment(3)" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font" style="font-family: Titillium-Bold; font-size: 1.3em; margin: 0; padding: 14px; border-bottom-left-radius: 7px; border-bottom-right-radius: 7px;">PAGAR AHORA</a>
                    </div>
                    <!-- ITEM --><div class="large-4 medium-6 small-12 cell card">
                        <div class="dark-bg shadow white-font" style="margin: 0; padding-bottom: 1px; padding-top: 20px; opacity: .86; border-top-left-radius: 7px; border-top-right-radius: 7px;"><center>
                            <img src="<?=$assetsLink?>images/bancoestado.png" style="/*margin-top: 4.545px;*/ margin-bottom: 2px;/*margin-top: 9.5px; margin-bottom: 9.5px;*/">
                            <span style="display: block; font-size: 1.5625rem !important;"><b>BancoEstado</b></span>
                            <p style="line-height: 19px; font-size: 1.1em;">Paga directamente desde tu cuenta Empresa o Persona.</p>
                        </center></div>
                        <a onclick="initPayment(4)" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font" style="font-family: Titillium-Bold; font-size: 1.3em; margin: 0; padding: 14px; border-bottom-left-radius: 7px; border-bottom-right-radius: 7px;">PAGAR AHORA</a>
                    </div>
                </div>
            </div>
            <div class="large-3 small-12 desktop-only" style="margin-top: 55px;">
                <div class="card card-boring white-bg dark-font marg-0" style="border-top-left-radius: 3px; border-top-right-radius: 3px;">
                    <h4 class="marg-0">Vas a pagar:</h4>
                    <h3 id="showAmount2" style="font-family: Titillium-Bold; margin-top: -8px;">$<?=number_format($basis['amount'], 0, ',', '.');?> pesos</h3>
                </div>
                <?=$acids?>
            </div>
        </div>
        
        <hr style="border-color: aliceblue; opacity: .87;">
        
        <h4>Esto es lo que vas a pagar:</h4>
        <div class="grid-x grid-padding-x" style="width: 100%;"><?php
            if ($basis['creation_way'] == 0){ //pedido
                echo'
                <div class="large-6 medium-12 cell" style="opacity: .9;">
                    <div class="card shadow hov-theme-hover dark-bg white-font" style="border-radius: 5px;">
                        <div class="grid-x grid-padding-x">
                            <div class="large-4 small-6 cell">
                                <h6 style="margin: 0;"><b>N° Pedido:</b><br> '.$basis['order_id'].'</h6>
                            </div>
                            <div class="large-4 small-6 cell">
                                <h6 style="margin: 0;"><b>Monto Total:</b><br> $'.number_format($basis['amount'], 0, ',', '.').'</h6>
                            </div>
                            <div class="large-4 medium-6 small-12 cell small-centr-centro-pag">
                                <h6 style="margin: 0;"><b>Fecha de Ingreso:</b><br class="desktop-only"> '.date('d-m-Y', strtotime($basis['fecha_creacion'])).'</h6>
                            </div>
                        </div>
                        <div class="fi-type theme-hover white-font" style="margin-top:12px;">PENDIENTE DE PAGO</div>
                        <hr style="margin: 19px 7px 7px 7px; padding: 0;">
                        <ul style="list-style-type: square; margin-bottom: 0 !important;">';
                            $od=mysqli_real_escape_string($ordersBD, htmlspecialchars($basis['order_id']));
                            $g=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT content FROM pedidos WHERE order_id='$od'"));
                            $ct=json_decode($g['content'], true, 512, JSON_BIGINT_AS_STRING);
                            foreach ($ct as $key => $cont){
                                if (!isset($cont['cont']['itmName'])){ continue; }
                                echo'<li><h5 class="marg-0"><b>'.mb_strtoupper($cont['cont']['itmName']).'</b>';
                                    if (!empty($cont['cont']['quantit'])){
                                        echo' <em>x'.$cont['cont']['quantit'].'</em>';
                                    }
                                echo'</h5></li>';
                            } echo'
                        </ul>
                    </div>
                </div>';
            } elseif ($basis['creation_way'] == 1){ //paylink
                echo'
                <div class="large-6 medium-12 cell" style="opacity: .9;">
                    <div class="card shadow hov-theme-hover dark-bg white-font" style="border-radius: 5px;">
                        <div class="grid-x grid-padding-x">
                            <div class="large-4 small-12 cell dsktpOnly-centr-centro-pag">
                                <h6 style="margin: 0;"><b>Monto Solicitado:</b> $'.number_format($basis['amount'], 0, ',', '.').'</h6>
                            </div>
                            <div class="large-8 small-12 cell dsktpOnly-centr-centro-pag">
                                <div class="fi-type theme-hover white-font" style="width: 100%;">PENDIENTE</div>
                            </div>
                        </div>
                        
                        <hr style="margin: 19px 7px 7px 7px; padding: 0;">
                        <ul style="list-style-type:square;">
                            <li>
                                <h5 style="margin:0;">Enlace de Pago</h5>
                                <ul style="list-style-type: none;">
                                    <li><b>Destinatario:</b> '.profileShowName(null, $basis['single2id']).'</li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>';
            } elseif ($basis['creation_way'] == 2){ //pago extra pedido
                echo'
                <div class="large-6 medium-12 cell" style="opacity: .9;">
                    <div class="card shadow hov-theme-hover dark-bg white-font" style="border-radius: 5px;">
                        <div class="grid-x grid-padding-x">
                            <div class="large-3 small-12 cell">
                                <h6 style="margin: 0;"><b>Monto:</b><br>$'.number_format($basis['amount'], 0, ',', '.').'</h6>
                            </div>
                            <div class="large-9 small-12 cell dsktpOnly-centr-centro-pag">
                                <div class="fi-type theme-hover white-font" style="width: 100%;">PENDIENTE DE PAGO</div>
                            </div>
                        </div>
                        
                        <hr style="margin: 19px 7px 7px 7px; padding: 0;">
                        <ul style="list-style-type:square;">
                            <li>
                                <h5 style="margin:0;"><b>Pedido #'.$basis['order_id'].'</b> <em>(pago adicional)</em></h5>
                            </li>
                        </ul>
                    </div>
                </div>';
            } elseif ($basis['creation_way'] == 3){ //recarga a la cuenta
                echo'
                <div class="large-6 medium-12 cell" style="opacity: .9;">
                    <div class="card shadow hov-theme-hover dark-bg white-font" style="border-radius: 5px;">
                        <div class="grid-x grid-padding-x">
                            <div class="large-3 small-12 cell dsktpOnly-centr-centro-pag">
                                <h6 style="margin: 0;"><b>Recargar:</b> $'.number_format($basis['amount'], 0, ',', '.').'</h6>
                            </div>
                            <div class="large-9 small-12 cell dsktpOnly-centr-centro-pag">
                                <div class="fi-type theme-hover white-font" style="width: 100%;">PENDIENTE</div>
                            </div>
                        </div>
                        
                        <hr style="margin: 19px 7px 7px 7px; padding: 0;">
                        <ul style="list-style-type:square;">
                            <li>
                                <h5 style="margin:0;">Recarga de saldo</h5>
                                <ul style="list-style-type: none;">
                                    <li><b>Cuenta a recargar:</b> '.profileShowName(null, $basis['account']).'</li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>';
            } elseif ($basis['creation_way'] == 4){ //anuncio
                echo'
                <div class="large-6 medium-12 cell" style="opacity: .9;">
                    <div class="card shadow hov-theme-hover dark-bg white-font" style="border-radius: 5px;">
                        <div class="grid-x grid-padding-x">
                            <div class="large-3 small-12 cell">
                                <h6 style="margin: 0;"><b>Monto:</b><br>$'.number_format($basis['amount'], 0, ',', '.').'</h6>
                            </div>
                            <div class="large-9 small-12 cell dsktpOnly-centr-centro-pag">
                                <div class="fi-type theme-hover white-font" style="width: 100%;">PENDIENTE DE PAGO</div>
                            </div>
                        </div>
                        
                        <hr style="margin: 19px 7px 7px 7px; padding: 0;">
                        <ul style="list-style-type:square;">
                            <li>
                                <h5 style="margin:0;"><b>Anuncio #'.$basis['order_id'].'</b></h5>
                            </li>
                        </ul>
                    </div>
                </div>';
            } else{

            }
            ?><!--<div class="large-6 medium-12 cell" style="opacity: .9;">
                <div class="card shadow hov-theme-hover dark-bg white-font">
                    <div class="grid-x grid-padding-x">
			            <div class="large-3 small-12 cell dsktpOnly-centr-centro-pag">
                            <h6 style="margin: 0;"><b>Monto Total:</b> $15.990</h6>
                        </div>
                        <div class="large-9 small-12 cell dsktpOnly-centr-centro-pag">
                            <div class="fi-type theme-hover white-font" style="width: 100%;">ACTUALIZANDO SUSCRIPCIÓN</div>
                        </div>
                    </div>
                    
                    <hr style="margin: 19px 7px 7px 7px; padding: 0;">
                    <ul style="list-style-type:square;">
                        <li>
                            <h5 style="margin:0;">Actualización de Suscripción</h5>
                            <ul style="list-style-type: none;">
                                <li>(*) DE: Plan Walker</li>
                                <li>(+) A: Plan Illuminati (+$15.990 /mensual)</li>
                            </ul>
                        </li>
                    </ul>
                    --<div class="resume-gallery">
                        <img src="https://image.freepik.com/free-photo/well-grilled-meat-pieces-vegetables-grill-charcoal_23-2148167549.jpg">
                    </div>--
                </div>
			</div>-->
        </div>
    </div>
</body>

<input type="hidden" id="amount" value="<?=$basis['amount']?>">
<input type="hidden" id="useSaldo" value="limon">
<input type="hidden" id="payAs" value="default">
<div id="sandbox">
    <?php $_GET['go']=1; $_GET['data']="default"; $_GET['id']=$_GET['payId']; include "bee.php"; unset($_GET); ?>
</div>

<div class="modal" style="top: 0 !important;" id="loading">
    <div class="centr-centro-pag">
        <span style="font-family: Titillium-Bold;position: absolute;font-size: 2em;">CARGANDO...</span>
        <img src="<?=$assetsLink?>loading.svg" style="width: 30vw;">
    </div>
</div>
<div class="modal modal-centr-centro-pag" style="top: 0 !important; background: rgba(24,6,46,0.8) !important;" id="manual-pay" style="overflow: auto;">
    <style>table tr td{ padding: 5px; }</style>
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; max-height: unset !important; margin-top: 110px;">
        <div class="overflow-x-pinkStyle" style="overflow: auto; height: 100%;">
            <span style="font-size: 2em; font-family: Titillium-Bold; line-height: 30px; margin-bottom: 15px; display: block;">Para continuar, debes <span id="lb1">depositar</span> <span id="manualPayAmount"></span> a nuestra cuenta bancaria:</span>
            <table class="pt-fs" style="font-size: 1.45em; line-height: 27px;">
                <tr>
                    <td class="bold" style="padding-left: .5%;">Banco</td>
                    <td>Estado</td>
                </tr>
                <tr>
                    <td class="bold" style="padding-left: .5%;">Tipo de Cuenta</td>
                    <td>Cuenta Vista</td>
                </tr>
                <tr>
                    <td class="bold" style="padding-left: .5%;">N° de Cuenta</td>
                    <td>16</td>
                </tr>
                <tr>
                    <td class="bold" style="padding-left: .5%;">Nombre</td>
                    <td>WALK TECHNOLOGY LIMITADA</td>
                </tr>
                <tr>
                    <td class="bold" style="padding-left: .5%;">RUT</td>
                    <td>77.130.117-7</td>
                </tr>
                <tr>
                    <td class="bold" style="padding-left: .5%;">E-Mail</td>
                    <td>pagos@walktechnology.cl</td>
                </tr>
                <!--<tr>
                    <td class="bold" style="padding-left: .5%;">Comentario</td>
                    <td>Pago <?=urldecode($encpid)?></td>
                </tr>-->
            </table>

            <form id="manualPayForm" method="post" enctype="multipart/form-data">
                <span id="lb2" class="invisible"></span>
                <!--<span class="exclude-small" style="font-size: 1.6em; line-height: 33px; margin-bottom: 15px; display: block; margin-top: 50px;">Una vez que <span id="lb2">deposites</span>, <b>sube el comprobante y oprime el botón "CONFIRMAR PAGO"</b>. Si oprimes el botón, pero no adjuntas el comprobante, es posible que tardemos mucho más tiempo en verificar el pago.</span>-->
                <span class="small-only" style="font-size: 1.4em; line-height: 33px; margin-bottom: 15px; display: block; margin-top: 50px;">Una vez que <span id="lb2-2">deposites</span>, <b>sube el comprobante y oprime el botón "CONFIRMAR PAGO"</b>.</span>
                <div class="grid-x grid-padding-x" style="background: #000ee4d1; border-radius: 50px; padding: 25px; margin-bottom: 10px;">
                    <div class="large-4 medium-6 small-12">
                        <span style="font-size: 2em; line-height: 30px; margin-bottom: 15px; display: block;">Sube el comprobante aquí:</span>
                        <input type="file" class="marg-0">
                    </div>
                    <div class="large-8 medium-6 small-12 centr-centro-pag">
                        <a onclick="initPayment(1)" id="manualBtn" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font mob-marg-top-20px" style="font-family: Titillium-Bold; font-size: 1.3em; margin: 0; padding: 14px; border-radius: 15px;">CONFIRMAR PAGO</a>
                    </div>
                </div>
                <h6 style="margin-bottom: 35px; padding: 0 25px;">Las transferencias o depósitos deben ser cotejados manualmente (algunas veces no se reflejan inmediatamente), por lo que <b>la verificación del pago puede tardar más de 24 horas hábiles</b> en algunos casos, y dependiendo del monto, el tiempo puede ser mayor. <b>Si estás comprando productos con stock limitado, <u>las unidades serán reservadas mientras dure la verificación</u>.</b></h6>
            </form>
        </div>
    </div>
</div>
<div class="modal modal-centr-centro-pag" style="top: 0 !important;/* background: rgba(24,6,46,0.8) !important; */" id="put-pass">
    <div class="content" style="display: block !important;justify-content: unset;align-items: unset;">
        <div class="overflow-x-pinkStyle" style="overflow: auto; height: 100%;">
            <div style="background: #450085d6/*#7000d7d6; */;padding: 3% 4%;border-radius: 20px;border: solid;box-shadow: 0 0 13px 12px #9c05ff;margin: 3% 17%;margin-bottom: 3%;">
                <div class="w-100p">
                    <span class="center" style="font-family: Titillium-Bold;font-size: 2.7em;display: block;line-height: 39px;letter-spacing: 1px;margin-bottom: 14px;">¡Casi listos!</span>
                    <span class="center" style="font-family: 'Titillium-Light';font-size: 2em;display: block;font-style: italic; line-height: 34px;">Para autorizar el pago con el saldo de Walk Wallet, escribe el PIN de la cuenta pagadora</span>

                    <center>
                        <input name="wwPIN" type="password" maxlength="4" placeholder="7711" style="border-radius: 24px;text-align: center;font-size: 2.7em;letter-spacing: 14px;margin-top: 23px;height: 54px;width: 39%;background: mediumspringgreen;color: blue;font-family: 'GlacialIndifference-Bold' !important;">

                        <button type="button" class="df-hover" style="background: #24bd3c;height: 60px;width: 50%;font-family: 'Titillium-Bold';font-size: 1.79em;color: #1a00b8;border-radius: 4px;letter-spacing: 1.9px;box-shadow: 0px 4px 9px 4px #bbff60;display: block;cursor: pointer;">PAGAR</button>
                        <a href="#" class="wf-hover" style="display: block;color: #f0ffffbd;margin-top: 15px;font-style: italic;">Volver y elegir otro medio de pago</a>
                    </center>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function prepareMessage(type){
        if (type == 1) {
            document.getElementById("lb1").innerHTML="depositar";
            document.getElementById("lb2").innerHTML="deposites";
            document.getElementById("lb2-2").innerHTML="deposites";
        } else if(type == 2){
            document.getElementById("lb1").innerHTML="transferir";
            document.getElementById("lb2").innerHTML="transfieras";
            document.getElementById("lb2-2").innerHTML="transfieras";
        }
        var tTotal=document.getElementById("showAmount2").innerHTML;
        document.getElementById("manualPayAmount").innerHTML=tTotal;
        document.getElementById("manualBtn").setAttribute("onclick", "initPayment("+type+")");
    }

    function refreshAccount(info){
        var selectedOption = info.options[info.selectedIndex].value;

        if (selectedOption === "logout") {
            window.location.href="//www.walktechnology.cl/account/logout/?redir_to=<?=urlencode(base64_encode("/account/?redir_to=".$hereURL))?>";
        } else{
            document.getElementById("payAs").value=selectedOption;
            $.ajax({
                type: 'POST', 
                url: 'bee.php?go=1&id=<?=urlencode($encpid)?>&data='+selectedOption,
                data: null, //$('#fulfillmentConfigs').serialize()
                beforeSend: function () {
                    window.location.hash = '#loading';
                },
                success: function (data){ //window.location.hash = '#focusme';
                    window.history.back(1); $("#sandbox").html(data);
                },
                error: function (data){
                    window.history.back(1);
                }
            });
        }
    }

    function initPayment(method){
        var payAs = document.getElementById("payAs").value;
        var bebida = document.getElementById("useSaldo").value;
        var ignorador = document.getElementById("ignorador").value;

        var link="init/?payId=<?=urlencode($encpid)?>&medio="+method+"&drink="+bebida+"&payAs="+payAs+"&ignorador="+ignorador+"&auth=<?=urlencode(@$_GET['auth'])?>";

        if (method == 1 || method == 2) {
            document.getElementById("manualPayForm").setAttribute("action", link);
            $("#manualPayForm").submit();
        } else{
            window.location.href=link;
        }
    }
</script>
</html>