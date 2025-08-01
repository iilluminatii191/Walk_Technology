<?php
$moneyBD = new MySQLi("localhost", "root", "adsfsadf", "walk_m");
$moneyBD->set_charset('utf8'); if ($moneyBD->connect_errno){ exit; }

if (!isset($disablerootBD)){
	$alienBD = new MySQLi("localhost", "root", "dasffads", "walk_x");
	$alienBD->set_charset('utf8'); if ($alienBD->connect_errno){ exit; }
}

if (isset($useOrdersDB)){
	$ordersBD = new MySQLi("localhost", "root", "adfdsf", "walk_i");
	$ordersBD->set_charset('utf8'); if ($ordersBD->connect_errno){ exit; }
}

$authBD = new MySQLi("localhost", "root", "adfadsf", "walk_sesiones");
$authBD->set_charset('utf8'); if ($authBD->connect_errno){ exit; }

$accBD = new MySQLi("localhost", "root", "adfasdf", "walk_accounts");
$accBD->set_charset('utf8'); if ($accBD->connect_errno){ exit; }

if (isset($useCommon)){
	//$commonBD = new MySQLi("localhost", "root", "adsfsdf", "walk_common");
	//$commonBD->set_charset('utf8'); if ($commonBD->connect_errno){ exit; }
}

if (isset($useAdsDB)){
	$adsBD = new MySQLi("localhost", "root", "adssdfa", "walk_ads");
	$adsBD->set_charset('utf8'); if ($adsBD->connect_errno){ exit; }
}

date_default_timezone_set("America/Santiago");
$fecha_actual = date("Y-m-d H:i:s"); //Formato MySQL
$urlBase="https://paylink.walktechnology.cl";
$assetsLink="https://objectstorage.sa-santiago-1.oraclecloud.com/n/asdfsdaf/b/web/o/";
$apiKeys='adsfsdafds';

function vinedoWM($action, $parametros, $response){
		$result = array(); $parametros['fundo']="money";
		$parametros['action']=$action;

		$ch = curl_init("ip.bdhandler1/?llave=miskamuskamikimaus");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_FAILONERROR, true);
		curl_setopt($ch, CURLOPT_FORBID_REUSE, true);
		curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($parametros));
		$result = curl_exec($ch);
		curl_close($ch);

		$res = json_decode($result, true, 512, JSON_BIGINT_AS_STRING);
		if ($response == 0){ //solo los datos esperados
			return json_encode($res['r']);
		} else{ return json_encode($res['r']); } //1 incluye errores (para depuración, registro, etc.)
}

require_once "funciones.php";
?>