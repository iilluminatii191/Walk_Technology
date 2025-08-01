<?php
if (empty($_GET)){ exit("Error"); }
$extract_get=0; $extract_post=0; $extract_order="core";
$modulo[1]="security"; $modulo[2]="accounts"; $modulo[3]="transactions"; $modulo[4]="analytics";
$modulo[5]="zonas"; $modulo[6]="dinero"; $modulo[7]="sell-items"; $modulo[8]="profiles";
$modulo[9]="categories";

if (@$_GET['target'] === "mouse" && !empty(@$_GET['what']) && is_numeric($_GET['id']) && !empty($_GET['ider'])){
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

	#Verificar que esté iniciada la sesión
		if (!session_logged($_COOKIE['walker_session'])){ exit("Error. La sesión no está iniciada."); } else{
			$myAcid=getAccountId();
		}

	#Actualizar dirección seleccionada para el ítem
		$cart=getCart(); if (empty($cart)){ exit("cart is empty"); }

		if ($cart[1] == "logged"){
			$table="accounts"; $sp="cart"; $where="wid"; $wid=$cart[2];
		} elseif ($cart[1] == "temp"){
			$table="temp_carts"; $sp="content"; $where="walker_id"; $wid=$cart[2];
		} else{ exit("Error al obtener información"); }

		if (isset($cart[0][$_GET['id']])){
			$cart[0][$_GET['id']]['shipw']=htmlspecialchars($_GET['what']);
			$cart[0][$_GET['id']]['shipId']=htmlspecialchars(decode($_GET['ider']));

			$saveThis=mysqli_real_escape_string($accBD, json_encode($cart[0]));
			mysqli_query($accBD, "UPDATE $table SET $sp='$saveThis' WHERE $where='$wid'");
		} else{ exit("Ha ocurrido un error"); }
}
elseif (@$_GET['cow'] == 2 && !empty(@$_GET['duck']) && is_numeric(@$_GET['id'])){
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

	#Verificar que esté iniciada la sesión
		if (!session_logged($_COOKIE['walker_session'])){ exit("Error. La sesión no está iniciada."); } else{
			$myAcid=getAccountId();
		}

	#Actualizar dirección seleccionada para el ítem
		$adrid=htmlspecialchars(decode($_GET['duck'])); $cart=getCart();
		if (empty($cart)){ exit("cart is empty"); }

		if ($cart[1] == "logged"){
			$table="accounts"; $sp="cart"; $where="wid"; $wid=$cart[2];
		} elseif ($cart[1] == "temp"){
			$table="temp_carts"; $sp="content"; $where="walker_id"; $wid=$cart[2];
		} else{ exit("Error al obtener información"); }

		if (isset($cart[0][$_GET['id']])){
			$cart[0][$_GET['id']]['delid']=$adrid;
			$cart[0][$_GET['id']]['deltype']=1; 

			$saveThis=mysqli_real_escape_string($accBD, json_encode($cart[0]));
			mysqli_query($accBD, "UPDATE $table SET $sp='$saveThis' WHERE $where='$wid'");

			$ignoreZname=true; require $_SERVER["DOCUMENT_ROOT"] . '/search/holder/zicMachine.php';
		} else{ exit("Ha ocurrido un error"); }
}
elseif (@$_GET['grillo'] === 'msgUpdater' && is_numeric(@$_GET['insecto'])){
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

	#Verificar que esté iniciada la sesión
		if (!session_logged($_COOKIE['walker_session'])){ exit("Error. La sesión no está iniciada."); } else{
			$myAcid=getAccountId();
		}

	#Actualizar dirección seleccionada para el ítem
		$cart=getCart(); if (empty($cart)){ exit("cart is empty"); }

		if ($cart[1] == "logged"){
			$table="accounts"; $sp="cart"; $where="wid"; $wid=$cart[2];
		} elseif ($cart[1] == "temp"){
			$table="temp_carts"; $sp="content"; $where="walker_id"; $wid=$cart[2];
		} else{ exit("Error al obtener información"); }

		if (isset($cart[0][$_GET['insecto']])){
			$cart[0][$_GET['insecto']]['notes']=htmlspecialchars($_POST['msg']);

			$saveThis=mysqli_real_escape_string($accBD, json_encode($cart[0]));
			mysqli_query($accBD, "UPDATE $table SET $sp='$saveThis' WHERE $where='$wid'");
		} else{ exit("Ha ocurrido un error"); }
}
else{
	//*frase soez* print_r($_GET);
} ?>