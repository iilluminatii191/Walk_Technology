<?php require "apiChecking.php";
#CHEQUEO DE PARÁMETROS DE ESTE EJECUTOR
	if (empty(intval(trim($_GET['pid'])))){ $return['error']=5; exit(json_encode($return)); }
	elseif (empty(intval(trim($_GET['adrid'])))){ $return['error']=6; exit(json_encode($return)); }
	elseif (empty(intval(trim($_GET['stk'])))){ $return['error']=7; exit(json_encode($return)); }
	elseif (empty(intval(trim($_GET['stkt'])))){ $return['error']=8; exit(json_encode($return)); }
	elseif (empty(intval(trim($_GET['slr'])))){ $return['error']=9; exit(json_encode($return)); }
	elseif (empty(intval(trim($_GET['stIt'])))){ $return['error']=10; exit(json_encode($return)); }

#CONEXIÓN Y CARGA DE MÓDULOS
	$modulo[1]="accounts"; $modulo[2]="address"; $modulo[3]="sell-items";
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

#EJECUTAR CONSULTA
	$return['maxStock']=getPrMaxStock(intval(trim($_GET['pid'])), intval(trim($_GET['adrid'])), intval(trim($_GET['stk'])), intval(trim($_GET['stkt'])), intval(trim($_GET['slr'])), intval(trim($_GET['stIt'])));

	exit(json_encode($return));