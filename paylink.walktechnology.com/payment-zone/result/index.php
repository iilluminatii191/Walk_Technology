<?php
require $_SERVER['DOCUMENT_ROOT'] . '/core.php';

$f=mysqli_real_escape_string($moneyBD, htmlspecialchars(decode($_GET['f'])));
$getBasis = mysqli_query($moneyBD, "SELECT amount, divisa, estado FROM pay_requests WHERE pay_id='$f'"); // AND pais='1'
$res = mysqli_fetch_assoc($getBasis);
if (!empty($res)) {
	$link="/payment-zone/?payId=".htmlspecialchars(encode($f))."&error=";
	if ($res['estado'] == 2){
		//echo "Pago OK";
		//EL HTML ES PARA INFORMAR AL CLIENTE QUE EL PAGO ESTÁ OK, NO HACER REDIRECCIÓN.
	} elseif ($res['estado'] == 1){ //echo "Pago en verificación";
		header("Location: ".$link."9");
	} elseif ($res['estado'] == 0){ //echo "Pago pendiente";
		header("Location: ".$link."3");
	} elseif ($res['estado'] == -1){ //rechazado
		header("Location: ".$link."3");
	} elseif ($res['estado'] == -2){ //echo "Pago Reversado";
		header("Location: ".$link."5");
	} else{ //echo "Error";
		header("Location: ".$link."1");
	}
} else{
	header("Location: /");
} ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pago Recibido | Walk Technology</title>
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
    <!--<style>
        @font-face { font-family: Titillium-Light; src: url(../fonts/Titillium-Light.otf); font-display: fallback; }
        @font-face { font-family: Titillium-Bold; src: url(../fonts/Titillium-Bold.otf); font-display: fallback; }
    </style>-->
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
</header>
<body style="background: linear-gradient(rgba(24, 6, 46, .3),rgba(24, 6, 46, .3)), url(<?=$assetsLink?>images/7143.jpg); background-repeat: no-repeat; background-position: top center; background-size: cover; height: 100vh !important;">
	<div class="breadcrumb desktop-only" style="visibility: hidden;"></div>
    <div class="mobile-only"><span style="margin-bottom: 100px !important;display: block;visibility: hidden;">fgdsg</span></div>

    <div style="margin: 0% 9% 0% 9%; padding: 30px;" class="mob-border0-container">
        <h1 class="mobmarg-0" style="font-family: Titillium-Bold; visibility: hidden !important;">¡LISTO!</h1>
        <center>
            <img src="/check-circle.svg" style="height: 20vh;">
            <h1 class="mobmarg-0" style="font-family: Titillium-Bold; display: hidden;">¡LISTO!</h1>
            <h2>Hemos recibido tu pago por $<?=number_format(@$res['amount'], 0, ',', '.');?> exitosamente.</h2>
        </center>
        <div class="centr-centro-pag">
        </div>
    </div>
</body>
</html>