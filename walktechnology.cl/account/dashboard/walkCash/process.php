<?php
if (!empty($_POST['action']) && !empty($_POST['amount'])){
	if ($_POST['action'] == "rt" && empty($_POST['bcData'])){ exit(); }
	if ($_POST['action'] == "ab" OR $_POST['action'] == "pl"){ $acFile="createPL2WW"; }
	else{ $acFile="createWW_Retiro" }

	$modulo[1] = "accounts"; $modulo[2]="dinero"; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	$acid=accId_BP(@$_GET['bus'], @$_GET['bridge']);
	$_POST['acc']=$acid;

	$result = array();
	$ch = curl_init('ip.paylink/'.$acFile.'.php');
	curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($_POST));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_VERBOSE, 0);
	$result = curl_exec($ch);
	curl_close($ch);
} else{ exit(); }
?>