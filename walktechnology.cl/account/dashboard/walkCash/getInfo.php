<?php if (!empty(@$_GET['move']) && @$_GET['key'] >= 0){
	$modulo[1] = "accounts"; $modulo[2]="dinero"; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	$acid=accId_BP(@$_GET['bus'], @$_GET['bridge']); unset($_GET['bus']); unset($_GET['bridge']);
	$_GET['acid']=encode($acid);

	$result = array(); $ch = curl_init("ip.paylink/checkInfoMov.php");
	curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($_GET));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_VERBOSE, 0);
	$result = curl_exec($ch); curl_close($ch);

	echo $result;
} ?>