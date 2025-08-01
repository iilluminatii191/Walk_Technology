<?php
function elsed(){
	return '<script>document.getElementById("walkWallet").setAttribute("style", "display: none !important;");</script>';
}

if (@$_GET['go'] == 1 && !empty(@$_GET['data']) && !empty($_GET['id'])){ //el id está de bonito
	require_once dirname($_SERVER['DOCUMENT_ROOT'], 1).'/paylink.walktechnology.com' . '/core.php';

	if (@$_GET['data'] != "default" && !session_logged()){
		elsed();
		?><script>window.location.href="";</script><?php
		exit();
	}

	#Obtener la cuenta
		if (@$_GET['data'] == "default"){ $account=getAccountId(); }
		else{
			$llaves=json_decode(base64_decode(@$_GET['data']), true, 512, JSON_BIGINT_AS_STRING);

			if (!empty($llaves)){ $account=accId_BP($llaves['bus'], $llaves['bridge']); }
			else{ elsed(); exit(); }
		}

		if ($account == null){ elsed(); exit(); }

		//$rawCache['wcash']=3500000; $rawCache=mysqli_real_escape_string($alienBD, json_encode($rawCache)); mysqli_query($alienBD, "UPDATE accounts SET cache='$rawCache' WHERE wid='$account'");
	#Chequear caché de saldo
		$account=mysqli_real_escape_string($accBD, $account);
		$sandia=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cache FROM accounts WHERE wid='$account'"));
		$cache=json_decode($sandia['cache'], true, 512, JSON_BIGINT_AS_STRING); unset($sandia);

		if (!empty($cache)){
			if ($cache['wcash'] > 0){ $saldo=$cache['wcash']; }
			else{ $saldo=0; }
		} else{ $saldo=0; }

		$saldoFormateado=number_format($saldo,0,',','.');

	#Ejecutar acciones ?>
		<script>
			var saldo=<?=$saldo?>;
			var monto_a_pagar=document.getElementById("amount").value;

			document.getElementById('showAmount1').innerHTML=formatNumber.new(monto_a_pagar, "$");
			document.getElementById('showAmount2').innerHTML=formatNumber.new(monto_a_pagar, "$");
			document.getElementById('useSaldo').value="limon";
			
			if (saldo > 0) {
				document.getElementById("walkWallet").setAttribute("style", "display: inline-block !important;");

				if (saldo > monto_a_pagar) {
					document.getElementById("wwMessage").innerHTML="Utiliza tu saldo para pagar el pedido en un instánte.";
					document.getElementById("wcBtn").innerHTML="CONFIRMAR PAGO";
					document.getElementById("wcBtn").setAttribute("onclick", 'initPayment(0)');
				} else {
					document.getElementById("wwMessage").innerHTML="Usa tu saldo para abonar parte del monto a pagar (puedes seleccionar otro medio de pago al mismo tiempo).";
					document.getElementById("wcBtn").innerHTML="ABONAR $<?=$saldoFormateado?>";
					document.getElementById("wcBtn").setAttribute("onclick", 'recalcShowAmount()');
				}
			} else{
				document.getElementById("walkWallet").setAttribute("style", "display: none !important;");
			}

		    function recalcShowAmount(){
		        var switcher=document.getElementById("useSaldo").value;
		        if (switcher === "limon" && saldo < monto_a_pagar) { //precio recalculado
		        	var amountRestante=(parseInt(monto_a_pagar) - parseInt(saldo));

		        	document.getElementById("showAmount1").innerHTML=formatNumber.new(amountRestante, "$");
		        	document.getElementById("showAmount2").innerHTML=formatNumber.new(amountRestante, "$");
		        	document.getElementById("useSaldo").value="naranja";

		        	document.getElementById("wcBtn").innerHTML="DESABONAR $<?=$saldoFormateado?>";
		        } else{
		        	var originalAmount=document.getElementById("amount").value;

		        	document.getElementById("showAmount1").innerHTML=formatNumber.new(originalAmount, "$");
		        	document.getElementById("showAmount2").innerHTML=formatNumber.new(originalAmount, "$");
		        	document.getElementById("useSaldo").value="limon";

		        	document.getElementById("wcBtn").innerHTML="ABONAR $<?=$saldoFormateado?>";
		        }
		    }
		</script><?php
} else{
	elsed();
}
?>