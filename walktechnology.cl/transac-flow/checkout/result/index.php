<?php if (!isset($_GET['authKey'])){ header("Location: /"); }
$section = "checkout_3"; $title="¡Todo listo!"; $js[1]="zepto"; $searchead=true;
$extract_get = 0; $extract_post = 0; $extract_order="core"; $useOrdersDB=true;
$modulo[1] = "analytics"; $modulo[2] = "security"; $modulo[3] = "accounts"; $modulo[4] = "profiles";
$modulo[5] = "zonas"; $modulo[6] = "dinero"; $modulo[7] = "categories"; $modulo[8] = "transactions";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

//si por ejemplo lo pagó otra persona, puede que no tenga sesión iniciada
//if (!session_logged($_COOKIE['walker_session'])){ header("Location: /account/?redir_to=".urlencode(base64_encode($_SERVER['REQUEST_URI']))); }

#VERIFICAR QUE EL FORMATO DE LA CLAVE SEA VÁLIDA Y COMPILAR TARJETAS DE RESUMEN
$authKey=decode($_GET['authKey']); if (empty($authKey)){ header("Location: /"); }
$cards=explode(";", $authKey); if (empty($cards)){ header("Location: /"); }
$toShow=null;

foreach ($cards as $key => $auth){
    $auth=explode("-", $auth); if (count($auth) != 4){ continue; }

    if ($auth[0] == "p"){ $tp=1; }
    elseif ($auth[0] == "c"){ $tp=2; }
    elseif ($auth[0] == "n"){ $tp=3; }
    else{ continue; }

    if (!empty($auth[2])){ $bus=mysqli_real_escape_string($ordersBD, htmlspecialchars(decode($auth[2]))); }
    if (!empty($auth[3])){ $bridge=mysqli_real_escape_string($ordersBD, htmlspecialchars(decode($auth[3]))); }

    $orderId=mysqli_real_escape_string($ordersBD, $auth[1]);
    $accId=accId_BP(@$bus, @$bridge);

    if ($tp == 1){
        $data=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT estado, total, content, submit_date FROM pedidos WHERE order_id='$orderId' AND customer='$accId'"));
        $data['order_id']=$orderId;
    } else{
        $data=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT estado, content, submit_date FROM requests WHERE req_id='$orderId' AND customer='$accId' AND tipo='$tp'"));
        $data['req_id']=$orderId;
    }

    $toShow.=parseThing(0, $data, $accId, @$bus, @$bridge, "large-6 medium-12 cell", "margin-bottom: 25px;", $tp);
}

//if (empty($toShow)){ header("Location: /"); }

require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php'; ?>
<body style="background: linear-gradient(rgba(24, 6, 46,0.6),rgba(24, 6, 46,0.6)), url('<?=$assetsLink?>images/fireworks.jpg'), top, no-repeat;background-size: cover;background-attachment: fixed;">
    <div class="mobOnly-centr-centro-pag steps-breadcrumb">
        <div class="step-container"><center>
            <img src="<?=$assetsLink?>images/shoe-prints.svg" class="shoe-size"><br>
            <span class="stp-holder">Paso 1</span><br>
            <span class="stp-detail">Confirma</span>
        </center></div>
        <div class="step-container"><center>
            <img src="<?=$assetsLink?>images/shoe-prints.svg" class="shoe-size"><br>
            <span class="stp-holder">Paso 2</span><br>
            <span class="stp-detail">Paga</span>
        </center></div>
        <div class="step-container"><center>
            <img src="<?=$assetsLink?>images/walking.svg" class="tracking-walker"><br>
            <span class="stp-holder">Paso 3</span><br>
            <span class="stp-detail">¡Listo!</span>
        </center></div>
    </div>
    <!--<div class="right-align acc-side" style="margin-right: 128px;">
        <h4>
            <b>Pago #3402375</b><br>
            Realizado el 12-03-2021
        </h4>
    </div>-->
    
    <hr>
    <div class="medium-container">
        <!-- L1 -->
        <div class="step-alignment">
            <div class="grid-x grid-padding-x" style="width: 100%;">
                <div class="large-1 medium-1 small-12 cell">
                    <div class="step">
                        <span class="holder">PASO</span>
                        <span class="no">3</span>
                    </div>
                </div>
                <div class="large-11 medium-11 small-12 cell">
                    <h1 class="marg-0" style="font-family: Titillium-Bold;">¡FELICIDADES!</h1>
                    <span class="stp-description">Tu pedido y/o solicitud ha sido ingresada exitosamente a nuestros sistemas, puedes seguirla en la página de inicio de Walk Technology cuando tengas tu sesión iniciada<!--"Ir a Mi Cuenta" (ubicado en la esquina superior derecha de la página)-->.</span>
                </div>
            </div>
        </div>
        <!-- L2 -->
        <br>
        <h3 style="letter-spacing: .23px; font-family: 'Titillium-Thin';">Este es el detalle de lo que pediste:</h3>
        <div class="grid-x grid-padding-x" style="width: 100%; opacity: .93;"><?php
            echo $toShow;
        ?></div>
    </div>
</body>

<?php $disableCartBtn=true; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>
<!--Card<div class="large-6 medium-12 cell">
    <div class="card shadow dark-bg white-font">
        <div class="grid-x grid-padding-x">
            <div class="large-4 small-12 cell">
                <h6 style="margin: 0;"><b>N° Pedido:</b><br> 313250</h6>
            </div>
            <div class="large-4 small-12 cell">
                <h6 style="margin: 0;"><b>Monto Total:</b><br> $7.430</h6>
            </div>
            <div class="large-4 small-12 cell dsktpOnly-centr-centro-pag">
                <a href="order-detail.html" class="button secondary" style="width: 100%; margin: 0;">VER DETALLES</a>
            </div>
        </div>
        <div class="fi-type theme-hover white-font" style="margin-top:12px;">INGRESADO</div>
        <hr style="margin: 19px 7px 7px 7px; padding: 0;">
        <ul style="list-style-type:square;">
            <li><h5 style="margin:0; display: inline-block;">TAXI</h5> &nbsp;<span class="cursiva" style="display: inline-block;">x1</span></li>
            <li><h5 style="margin:0; display: inline-block;">Cachantún con gas</h5> &nbsp;<span class="cursiva" style="display: inline-block;">x4</span></li>
            <li><h5 style="margin:0; display: inline-block;">Lay's con sal de mar</h5> &nbsp;<span class="cursiva" style="display: inline-block;">x2</span></li>
        </ul>
    </div>
</div>-->