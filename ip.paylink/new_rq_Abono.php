<?php if (empty($_POST)){ exit("-1"); }

if ($_POST['tp'] == "pl"){ $tp=1; } //paylink
elseif ($_POST['tp'] == "xf"){ $tp=2; } //pago extra pedido
elseif ($_POST['tp'] == "ab"){ $tp=3; } //recarga
elseif ($_POST['tp'] == "ad"){ $tp=4; } //anuncio
else{ exit("-1"); }

require dirname($_SERVER['DOCUMENT_ROOT'], 1).'/paylink.walktechnology.com' . '/core.php';
$acc=mysqli_real_escape_string($moneyBD, htmlspecialchars(decode($_POST['acc'])));
$amount=mysqli_real_escape_string($moneyBD, htmlspecialchars($_POST['amount']));
$tempId=mysqli_real_escape_string($moneyBD, htmlspecialchars(@$_POST['sec_ID']));
if (!empty(@$_POST['od_ID'])){
	$odid=mysqli_real_escape_string($moneyBD, htmlspecialchars($_POST['od_ID']));
}

if (@$_POST['act'] == "shipS"){ $action=1; } //redirige al pedido en modo vendedor
elseif (@$_POST['act'] == "ship"){ $action=1.1; } //redirige al pedido en modo comprador

#CREAR PAYLINK
$res=createPayRequest(@$odid, $amount, $acc, false, $tp, @$action, $tempId);
$res=json_decode($res, true, 512, JSON_BIGINT_AS_STRING);
$payId=$res['result'];

#CONFIRMAR Y DEVOLVER RESPUESTA
if (!empty($payId)){ echo $payId; } else{ echo "-1"; }
?>