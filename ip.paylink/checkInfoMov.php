<?php $disableOvniBD=true; if (empty($_POST)){ exit(); }
require dirname($_SERVER['DOCUMENT_ROOT'], 1).'/paylink.walktechnology.com' . '/core.php';
$acc=mysqli_real_escape_string($moneyBD, htmlspecialchars(decode($_POST['acid'])));

$pieces=explode("|", decode($_POST['move']));$code=$pieces[0]; $type=$pieces[1];
$code=mysqli_real_escape_string($moneyBD, htmlspecialchars(decode($code)));
if ($type == true){ $source="ww_abonos"; $tpVar=null; } else{ $source="ww_cargos"; $tpVar="type,"; }

#OBTENER MOVIMIENTO SIEMPRE QUE CORRESPONDA A LA CUENTA
	$g=mysqli_fetch_assoc(mysqli_query($moneyBD, "SELECT $tpVar detalle FROM $source WHERE mov_id='$code' AND account='$acc'"));
	if (empty($g)){ exit("Error al obtener la información solicitada."); }
	$inf=json_decode($g['detalle'], true, 512, JSON_BIGINT_AS_STRING);

#ORDENAR INFORMACIÓN
	$tipos['abono'][0]="Venta (Pedido)"; $tipos['abono'][1]="Pago de Paylink";
	$tipos['abono'][2]="Pago Extra (Pedido)";
	$tipos['cargo'][0]="Pago de Pedido"; $tipos['cargo'][1]="Solicitud de Retiro";
	$tipos['cargo'][2]="Reembolso de Pedido";

	$mediosPago[0]="Walk Wallet"; $mediosPago[1]="Depósito Bancario"; $mediosPago[2]="Transferencia";
	$mediosPago[3]="WebPay";

	if ($type == false){
		$wtdID=$inf['wtd'];
		$gg=mysqli_fetch_assoc(mysqli_query($moneyBD, "SELECT bank_details FROM withdraw_requests WHERE req_id='$wtdID'"));
		$datCta=json_decode($gg['bank_details'], true, 512, JSON_BIGINT_AS_STRING); echo'

	    <div class="small-6 bold">Cuenta Destino</div>
	    <div class="small-6 cursiva">'.$datCta['ncta'].' <em>('.$datCta['nm'].')</em></div>

	    <div class="small-6 bold">RUT Destino</div>
	    <div class="small-6 cursiva">'.$datCta['nid'].'</div>
	    
	    <div class="small-6 bold">Tipo de Cargo</div>
	    <div class="small-6 cursiva">'.@$tipos['cargo'][$g['type']].'</div>

	    <div class="small-6 bold">Monto Original</div>
	    <div class="small-6 cursiva">$'.number_format($inf['iAmount'], 2, ',', ' ').'</div>';
	} else{
		$prqID=@$inf['payrq'];
		$gg=mysqli_fetch_assoc(mysqli_query($moneyBD, "SELECT medio_dpago, creation_way, useSaldo, reparticion FROM pay_request WHERE pay_id='$prqID'")); echo'

	    <div class="small-6 bold">Medio de Pago</div>
	    <div class="small-6 cursiva">'.$mediosPago[$gg['creation_way']].'</div>

	    <div class="small-6 bold">Tipo de Abono</div>
	    <div class="small-6 cursiva">'.@$tipos['abono'][$gg['creation_way']].'</div>
	    
	    <div class="small-6 bold">Monto Original</div>
	    <div class="small-6 cursiva">$'.number_format($inf['iAmount'], 2, ',', ' ').'</div>
	    
	    <div class="small-6 bold">Comisiones y Cargos</div>
	    <div class="small-6 cursiva">$'.number_format($inf['charges'], 2, ',', ' ').' ('.$inf['comPerc'].'%)</div>';
	}
?>