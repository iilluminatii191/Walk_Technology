<?php

function moneyFormat ($bruto, $divisa){
	if ($divisa == 0 OR $divisa == null) { //pesos chilenos
		$precioF = str_replace(".", "", $bruto); //miles por nada
	    $precioF = str_replace(",", ".", $precioF); //decimales a notación gringa
	    $precioF = str_replace("$", "", $precioF); //desaparecer signo peso
	    $precioF = intval(preg_replace('/[^0-9]+/', '', $precioF), 10);
	    $precioF = round($precioF, 0, PHP_ROUND_HALF_UP);
	}

	$precioF = htmlspecialchars(trim($precioF));
	if (is_numeric($precioF)){ return $precioF; }
	else{ exit(); }
}

function clp2usd($amount, $format){
	global $alienBD;
	$lastDolar = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT valor FROM clp2usd ORDER BY reg_id DESC LIMIT 1"));
	$dolarVal = $lastDolar['valor']; $montoTransformado = round($amount / $dolarVal, 2, PHP_ROUND_HALF_UP);

	if ($format == 0 OR $format == null){ //formato de origen
		return $montoTransformado;
	} elseif ($format == 1){ //formato comprensible para chilenos (con la coma en vez del punto)
		//$precioF = str_replace(".", ",", $montoTransformado);
		return number_format($montoTransformado, 2, ',', ' ');
	}
}

$banco[1]="BANCO DE CHILE"; $banco[2]="BANCO INTERNACIONAL"; $banco[3]="SCOTIABANK-DESARROLLO";
$banco[4]="BANCO DE CREDITO E INVERSIONES (BCI)"; $banco[5]="CORP-BANCA"; $banco[6]="BICE";
$banco[7]="HSBC BANK CHILE"; $banco[8]="BANCO SANTANDER"; $banco[9]="BANCO ITAU";
$banco[10]="MUFG BANK, LTD."; $banco[11]="BANCO SECURITY"; $banco[12]="BANCO FALABELLA";
$banco[13]="BANCO RIPLEY"; $banco[14]="BANCO CONSORCIO"; $banco[15]="BANCO BBVA"; $banco[16]="COOPEUCH";
$banco[17]="PREPAGO LOS HEROES"; $banco[18]="PREPAGO TENPO";

$tipoCta[1]="Cuenta Vista"; $tipoCta[2]="Cuenta Corriente"; $tipoCta[3]="Cuenta de Ahorro";

?>