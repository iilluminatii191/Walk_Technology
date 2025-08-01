<?php $err="Par&aacute;metros insuficientes o inv&aacute;lidos.<br><br>Cierra la p&aacute;gina y reintenta el pago; si el problema persiste, cont&aacute;ctanos.";

if (empty($_GET)){ exit(); }
if (empty(trim($_GET['payId'])) OR empty(trim($_GET['medio'])) OR empty(trim($_GET['drink'])) OR empty(trim($_GET['payAs'])) OR !isset($_GET['ignorador'])) { exit($err); }
if (intval($_GET['medio']) < -1 OR intval($_GET['medio']) == 0){ exit($err); }

$useOrdersDB=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1).'/paylink.walktechnology.com' . '/core.php';

$pid = urlencode(@$_GET['payId']); $visitorId=getWalkerId();
$payId = mysqli_real_escape_string($alienBD, intval(htmlspecialchars(decode(@$_GET['payId']))));
if (empty($payId)){ exit($err); }

$errorBaseLink="../?payId=".$pid."&error=";
$urlBase=$urlBase."/payment-zone"; //$_SERVER['HTTP_HOST']

$finishURL= !empty(@$_GET['auth']) ? decode(base64_decode($_GET['auth'])) : $urlBase."/result/?f=".htmlspecialchars($pid);
$checkURL=$urlBase."/check/?w=3&vrfy=".$pid."&auth=".urlencode($_GET['auth']); ?>

	<!DOCTYPE html>
	<html>
	<head>
	    <meta charset="utf-8">
	    <title>Preparando Pago | Walk Technology</title>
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
	    <style>
	        @font-face { font-family: Titillium-Light; src: url(/fonts/Titillium-Light.otf); font-display: fallback; }
	        @font-face { font-family: Titillium-Bold; src: url(/fonts/Titillium-Bold.otf); font-display: fallback; }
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
	        <a><img src="<?=$assetsLink?>logo/logo.png"></a>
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
	        <a><img src="<?=$assetsLink?>logo/logo.png"></a>
	    </div>
	</header>

	<body style="background: linear-gradient(rgba(24, 6, 46, .3),rgba(24, 6, 46, .3)), url(<?=$assetsLink?>images/12401.jpg); background-repeat: no-repeat; background-size: cover;min-height: 100vh;">
	    <div class="breadcrumb desktop-only" style="visibility: hidden;"></div>
	    <div class="mobile-only"><span style="margin-bottom: 100px !important;display: block;visibility: hidden;">fgdsg</span></div>

	    <div class="mob-border0-container" style="margin: 7% 9% 7% 9%;padding: 30px;">
	        <div class="grid-x" style="background: #000058c9;padding: 70px;border-radius: 20px;border: solid;/*box-shadow: 0 0 6px 8px #00adff;*/">
	            <div class="large-3 medium-4 small-12 centr-centro-pag">
	                <img src="<?=$assetsLink?>loading.svg" style="width: 178px;">
	            </div>
	            <div class="large-9 medium-8 small-12">
	                <span style="font-family: Titillium-Bold;font-size: 2.4em;display: block;line-height: 39px;letter-spacing: .7px;margin-bottom: 14px;">Por favor espera unos instántes</span>
	                <span style="font-family: 'Titillium-Light';font-size: 2em;display: block;font-style: italic;">Estamos preparando el pago</span>

	                <span style="font-family: 'Titillium-Light';font-size: 2em;display: block;text-align: end;margin-top: 30px;font-weight: bold;color: azure;"><u>NO CIERRES LA PÁGINA</u></span>
	            </div>
	        </div>
	    </div>
	<?php $endHTML=PHP_EOL.'</body></html>';


if (!empty(@$_GET['payId']) && intval(@$_GET['medio']) >= 0){
	if (is_numeric(intval(decode($_GET['payId']))) && is_numeric(intval($_GET['medio']))) {
		if (session_logged()){
			$pagador=getAccountId();
			if (@$_GET['payAs'] == "default" OR empty(@$_GET['payAs'])){ $autorizador=$pagador; }
			else{
				$llaves=json_decode(base64_decode(@$_GET['payAs']), true, 512, JSON_BIGINT_AS_STRING);

				if (!empty($llaves)){ $autorizador=accId_BP($llaves['bus'], $llaves['bridge']); }
				else{ $autorizador=$pagador; }

				if ($autorizador == null){ $autorizador=$pagador; }
			}
		} else{ $pagador=-1; $autorizador=-1; } //pago como invitado

		if (is_numeric($pagador) && is_numeric($autorizador)){ $proceder = true; } else{ $proceder=false; }
	} else{
		$proceder = false;
	}
} else{ $proceder = false; }

function payreqUpdater($query, $autorizador, $pagador){
	global $moneyBD, $_GET, $basis, $payId, $errorBaseLink;
	if (@$_GET['drink'] == "naranja"){ $useSaldo=true; } else{ $useSaldo=false; }

	#COMPILAR INTENTOS FALLIDOS	
		if ($basis['medio_dpago'] != null){
			$oldTries=json_decode($basis['intentos_fallidos'], true, 512, JSON_BIGINT_AS_STRING);
			if (!empty($oldTries)){ $newkey=array_key_last($oldTries)+1; }
			else{ $oldTries=array(); $newkey=1; }

			$oldTries[$newkey]['medio_dpago']=$basis['medio_dpago'];
			$oldTries[$newkey]['useSaldo']=$basis['useSaldo'];
			$oldTries[$newkey]['info']=$basis['info'];
			$oldTries[$newkey]['estado']=$basis['estado'];
			$oldTries[$newkey]['auth_amount']=$basis['auth_amount'];
			$oldTries[$newkey]['auth_code']=$basis['auth_code'];
			$oldTries[$newkey]['auth_divisa']=$basis['auth_divisa'];
			$oldTries[$newkey]['auth_token']=$basis['auth_token'];

			$oldTries=mysqli_real_escape_string($moneyBD, json_encode($oldTries));
			$qOt=", intentos_fallidos='$oldTries'";
		} else{ $qOt=null; }

	#EJECUTAR ACTUALIZACIÓN
		$autorizador=mysqli_real_escape_string($moneyBD, htmlspecialchars($autorizador));
		$pagador=mysqli_real_escape_string($moneyBD, htmlspecialchars($pagador));

		mysqli_query($moneyBD, "UPDATE pay_requests SET $query useSaldo='$useSaldo', autorizador='$autorizador', pagador='$pagador'$qOt WHERE pay_id='$payId'");


	#EJECUTAR CHEQUEOS Y RETENCIONES (INVENTARIOS, HORAS, ETC. \ SI APLICA)
		$chkRes=check(1);
		if (@$chkRes['error'] > 0){ header("Location: ".$errorBaseLink.$chkRes['error']."&extraMSG=".$chkRes['extraMSG']); exit(); }

}

if ($proceder == true){
    $medio = $_GET['medio'];

    $basis = mysqli_fetch_assoc(mysqli_query($moneyBD, "SELECT amount, divisa, medio_dpago, useSaldo, creation_way, order_id, info, fecha_expiracion, estado, auth_amount, auth_code, auth_divisa, auth_token, intentos_fallidos FROM pay_requests WHERE pay_id='$payId'")); // AND pais='1'

    if ($basis['useSaldo'] == true){
    	$saldoCache=ww_checkSaldoCache($pagador);
    	$montoExt=$basis['amount'] - $saldoCache;
    } else{ $montoExt=$basis['amount']; }

    if (empty($basis) OR $basis['estado'] == 2){ //2=Completado
    	$to = $errorBaseLink."1";
    } elseif (strtotime($fecha_actual) >= strtotime($basis['fecha_expiracion'])) {
    	$to = $errorBaseLink."6";
    } elseif ($medio == 0){ //Walk Cash (PAGO FULL)

    	payreqUpdater("medio_dpago='0',", $autorizador, $pagador);
    	$_GET['vrfy']=$payId; $medio=0; $proc="subtle"; require $_SERVER['DOCUMENT_ROOT']."/payment-zone/check/index.php";

	} elseif ($medio == 1 OR $medio == 2){ //1=Depósito Bancario 2=Transferencia
		#SUBIR IMÁGEN DEL COMPROBANTE


	 	#CREAR SOLICITUD DE COTEJAMIENTO DE TRANSFERENCIA
	 		$medio=mysqli_real_escape_string($moneyBD, $medio);
			mysqli_query($moneyBD, "INSERT INTO transfer_check_reqs (pay_req, type, comprobante, fecha, wid) VALUES ('$payId', '$medio', '$nomComprobante', '$fecha_actual', '$visitorId')");
			$reqId=mysqli_insert_id($moneyBD);

		#ACTUALIZAR INFORMACIÓN DEL PAY REQUEST
			payreqUpdater("medio_dpago='$medio', auth_token='$reqId',", $autorizador, $pagador);

	 	#REDIRIGIR AL RESULT
	 		header("Location: $finishURL");
	} elseif ($medio == 3){ //Webpay

		$type="sandbox";
		$data='{
			"buy_order": "'.urldecode($_GET['payId']).'",
			"session_id": "'.$visitorId.'",
			"amount": '.$montoExt.',
			"return_url": "'.$checkURL.'"
		}';
		$method='POST';
		$endpoint='/rswebpaytransaction/api/webpay/v1.0/transactions';
		
		$response = get_ws($data,$method,$type,$endpoint);
		$formAction = $response['url']; //url_tbk
		$tokenWs = $response['token']; //token

		payreqUpdater("medio_dpago='3', auth_token='$tokenWs', finish_url='$finishURL',", $autorizador, $pagador);

		$to = $formAction;
		$formC = '<input type="hidden" name="token_ws" value="'.$tokenWs.'">';
	} elseif ($medio == 4){ //Banco Estado
	} elseif ($medio == 5){ //hites?
	} else{ header("Location: /"); }

	$formH='<form name="payRedir" action="'.$to.'" method="POST">'; $formF='</form>';
	$form = $formH . @$formC . $formF;
} else{
	header("Location: ".$errorBaseLink."2"); exit();
}

echo $form;
?>
<!--Por favor espera unos instántes, si nada pasa, por favor oprime el siguiente botón:<br>-->
<a href='javascript:document.payRedir.submit()' style="font-size: 1.26em;">Cargando...</a>
<script>window.onload = function(){ document.payRedir.submit(); };</script>