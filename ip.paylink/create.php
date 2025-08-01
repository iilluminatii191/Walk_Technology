<?php
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1).'/paylink.walktechnology.com' . '/funciones.php';

if (isset($_GET['order'])){
	$orderId=decode($_GET['order']);
	if (is_numeric($orderId) && $orderId > 0){
		if (!isset($_GET['use'])){ $cW=0; } else{ $cW=2; }
		echo createPayRequest($orderId, null, null, true, $cW, null, null);
	} else{ echo $emptyResult; }
} //elseif (isset($_GET['justAmount']) && isset($_GET['destinationAcc'])){
	//echo createPayRequest(@$_GET['orderId'], @$_GET['justAmount'], @$_GET['destinationAcc'], false);} 
else{ echo $emptyResult; } ?>