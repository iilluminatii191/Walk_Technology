<?php
if (empty($_GET['id']) OR empty($_GET['auth'])){ exit(); }
$section = "checkout_2"; $title="Pago del Pedido"; $js[1]="zepto";
$extract_get = 0; $extract_post = 0; $extract_order="core";
$modulo[1] = "analytics"; $modulo[2] = "security"; $modulo[3] = "accounts"; $modulo[8] = "profiles";
$modulo[4] = "zonas"; $modulo[5] = "dinero"; $modulo[6] = "categories";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

if (!session_logged($_COOKIE['walker_session'])){
    header("Location: /account/?redir_to=".urlencode(base64_encode($_SERVER['REQUEST_URI'])));
}

$link="walktechnology.cl/s?pl=".urlencode($_GET['id'])."&f=".urlencode($_GET['auth']);

require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php'; ?>
<body style="background: linear-gradient(rgba(24, 6, 46,0.5),rgba(24, 6, 46,0.5)), url(<?=$assetsLink?>images/12399.jpg), top, no-repeat;background-size: cover;background-attachment: fixed;background-position: center;background-repeat: no-repeat;">
    <div class="mobOnly-centr-centro-pag steps-breadcrumb">
        <div class="step-container"><center>
            <img src="<?=$assetsLink?>images/shoe-prints.svg" class="shoe-size"><br>
            <span class="stp-holder">Paso 1</span><br>
            <span class="stp-detail">Confirma</span>
        </center></div>
        <div class="step-container"><center>
            <img src="<?=$assetsLink?>images/walking.svg" class="tracking-walker"><br>
            <span class="stp-holder">Paso 2</span><br>
            <span class="stp-detail">Paga</span>
        </center></div>
        <div class="step-container"><center>
            <img src="<?=$assetsLink?>images/shoe-prints-dark.svg" class="shoe-size"><br>
            <span class="stp-holder">Paso 3</span><br>
            <span class="stp-detail">¡Listo!</span>
        </center></div>
    </div>
    <div class="acc-side">
        <div class="large-6 medium-12 right-align acc-side">
            Estás completando esta transacción como <a href="/account/dashboard/" class="white-font wf-hover cursiva bold"><?=$name=ucwords(mb_strtolower(getName(getAccountId(),null)))?></a>.<br>
            <!--<a href="/account/logout/?redir_to=<?=$here?>" class="white-font wf-hover cursiva bold">¿No eres <?=$name?>?, <span class="subrayado">inicia sesión nuevamente</span>.</a>-->
        </div>
    </div>
    
    <hr>
    <div class="medium-container">
        <div class="step-alignment">
            <div class="grid-x grid-padding-x" style="width: 100%;">
                <div class="large-1 medium-1 small-12 cell">
                    <div class="step">
                        <span class="holder">PASO</span>
                        <span class="no">2</span>
                    </div>
                </div>
                <div class="large-11 medium-11 small-12 cell">
                    <span class="stp-title">REALIZA EL PAGO DE TU PEDIDO/SOLICITUD</span>
                    <span class="stp-description">Recuerda que solo una vez que verifiquemos el pago comenzaremos a procesar el pedido.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="medium-container" style="padding-top: 0 !important;">
        <div class="grid-x grid-padding-x">
            <div class="large-3 small-12">
                <div class="card white-bg dark-font">
                    <h4 class="marg-0">Total a pagar:</h4>
                    <h3 style="font-family: Titillium-Bold; margin-top: -8px;" id="divAmount">
                        <center><img src="<?=$assetsLink?>infinity-loader.svg" style="height: 89px;margin-top: 12px;margin-bottom: -5px;"></center>
                    </h3>
                </div>
            </div>
            <div class="large-9 small-12 cell" style="opacity: .9 !important;">
                <div class="card main-theme bg-pan-right bg-gradient-hor" style="border-radius: 12px; /*background: crimson !important;*/">
                    <a href="//www.<?=$link?>" class="white-font wf-hover grid-x">
                        <div class="large-2 small-3 centr-centro-pag"><img src="<?=$assetsLink?>images/check-solid.svg" style="height: 90px;"></div>
                        <div class="small-9">
                            <h2 style="margin-bottom: -5px; font-family: Titillium-Bold;">PAGO AHORA</h2>
                            <h5>Elige el medio de pago</h5>
                        </div>
                    </a>
                </div>
                <div class="card main-theme" style="border-radius: 12px; background: darkblue !important;">
                    <a href="#payLater" class="white-font wf-hover grid-x">
                        <div class="large-2 small-3 centr-centro-pag"><img src="<?=$assetsLink?>images/clock-white.svg" style="height: 90px;"></div>
                        <div class="small-9">
                            <h2 style="margin-bottom:-5px;font-family:Titillium-Bold;">PAGO MÁS TARDE</h2>
                            <h5>Tendrás hasta 12 horas para pagar</h5>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
<div class="modal modal-centr-centro-pag" style="top: 0 !important; background: rgb(6 9 46 / 97%) !important;" id="payLater">
    <div class="content" style="justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; max-height: unset !important; margin-top: 110px;">
        <div class="overflow-x-pinkStyle" style="overflow: auto; height: 100%;">
            <br><span style="font-size: 2em;font-family: Titillium-Bold;line-height: 35px;margin-bottom: 15px;display: block;">Accede al siguiente enlace cuando estés list@ para pagar:</span>
            <div class="center" style="background: #000ee4d1;border-radius: 15px;padding: 25px;margin-bottom: 10px;"><a href="//www.<?=$link?>" class="white-font wf-hover"><?=$link?></a></div>


            <span class="small-only" style="font-size: 1.4em; line-height: 33px; margin-bottom: 15px; display: block; margin-top: 50px;">Tienes 12 horas para completar el pago. Si quieres que alguien pague el pedido por ti, copia y envía el enlace a esa persona.</span>

            <a id="manualBtn" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font mob-marg-top-20px" style="font-family: Titillium-Bold;font-size: 1.3em;margin: 0;padding: 14px;border-radius: 15px;margin-bottom: 30px;" href="//www.<?=$link?>">PREFIERO PAGAR AHORA</a>
        </div>
    </div>
</div>
<?php

$ch = curl_init("ip.paylink/checkPayreqAmount.php");
curl_setopt($ch, CURLOPT_POSTFIELDS, "req=".$_GET['id']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_VERBOSE, 0);
$result = curl_exec($ch);
curl_close($ch);

if (!empty($result)){ ?>
    <script>document.getElementById("divAmount").innerHTML='<?=$result?>';</script>
<?php } else{ ?>
    <script>document.getElementById("divAmount").innerHTML="...";</script>
<?php }

$disableCartBtn=true; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php';
?>