<?php if (empty($_GET)){ exit("Error"); }
$extract_get=0; $extract_post=0; $extract_order="core";
$modulo[1]="security"; $modulo[2]="accounts"; $modulo[3]="transactions"; $modulo[4]="analytics";
$modulo[5]="zonas"; $modulo[6]="dinero"; $modulo[7]="sell-items"; $modulo[8]="profiles";
$modulo[9]="categories"; $modulo[10]="address"; $modulo[11]="uploader";

if ($_GET['action'] == "delete"){
	require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; $cart=getCart();
	if (empty($cart)){ exit("cart is empty"); }

	if ($cart[1] == "logged"){
		$table="accounts"; $sp="cart"; $where="wid"; $wid=mysqli_real_escape_string($accBD, $cart[2]);
	} elseif ($cart[1] == "temp"){
		$table="temp_carts"; $sp="content"; $where="walker_id"; $wid=mysqli_real_escape_string($accBD, $cart[2]);
	} else{ exit("Error al obtener información"); }

	if (!empty($cart[0][$_GET['id']]['sopts'])){
		foreach ($cart[0][$_GET['id']]['sopts'] as $soptK => $fd){
			if (isset($fd['newFNM'])){
				deleteFile($fd['newFNM'], 2, "cart-attachments");
			}
		}
	}

	unset($cart[0][$_GET['id']]); $saveThis=mysqli_real_escape_string($accBD, json_encode($cart[0]));
	mysqli_query($accBD, "UPDATE $table SET $sp='$saveThis' WHERE $where='$wid'");

	if (!isset($fromInside)){ $reloadMode=true; require ('index.php'); }
} elseif ($_GET['action'] == "update"){
	require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

	if ($_GET['v1'] > 0){ //cantidad
		$cart=getCart();
		if (empty($cart)){ exit("cart is empty"); }

		if ($cart[1] == "logged"){
			$table="accounts"; $sp="cart"; $where="wid"; $wid=$cart[2];
		} elseif ($cart[1] == "temp"){
			$table="temp_carts"; $sp="content"; $where="walker_id"; $wid=$cart[2];
		} else{ exit("Error al obtener información"); }

		if (isset($cart[0][$_GET['id']])){
			$cart[0][$_GET['id']]['cant']=floatval($_GET['v1']);
			$saveThis=mysqli_real_escape_string($accBD, json_encode($cart[0]));
			mysqli_query($accBD, "UPDATE $table SET $sp='$saveThis' WHERE $where='$wid'");

			$focusOn=$_GET['id'];
			if (!isset($fromInside)){ $reloadMode=true; require ('index.php'); }
		} else{ exit("Error al actualizar"); }
	} else{
		echo'<div class="w-100p white-bg dark-font centr-centro-pag" style="padding: 18px; font-family: Titillium-Bold; margin-top: 13px; margin-bottom: 23px;">
            <img src="'.$assetsLink.'images/exclamation-triangle.svg" style="height: 24px; margin-top: 3px;"> &nbsp;La cantidad debe ser mayor a 0
        </div>'; //<script> window.location.hash="#"; </script>
		if (!isset($fromInside)){ $reloadMode=true; require ('index.php'); }
	}

} elseif ($_GET['action'] == "updateDeal"){
	if ($_GET['v1'] > 0){ //cantidad
		require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; $cart=getCart();
		if (empty($cart)){ exit("cart is empty"); }

		if ($cart[1] == "logged"){
			$table="accounts"; $sp="cart"; $where="wid"; $wid=$cart[2];
		} elseif ($cart[1] == "temp"){
			$table="temp_carts"; $sp="content"; $where="walker_id"; $wid=$cart[2];
		} else{ exit("Error al obtener información"); }

		if (isset($cart[0][$_GET['id']])){
			$cart[0][$_GET['id']]['dealPrice']=moneyFormat($_GET['v1'], 0);
			$saveThis=mysqli_real_escape_string($accBD, json_encode($cart[0]));
			mysqli_query($accBD, "UPDATE $table SET $sp='$saveThis' WHERE $where='$wid'");

			$focusOn=$_GET['id'];
			$reloadMode=true; require ('index.php');
		} else{ exit("Error al actualizar"); }
	} else{
		echo'<div class="w-100p white-bg dark-font centr-centro-pag" style="padding: 18px; font-family: Titillium-Bold; margin-top: 13px; margin-bottom: 23px;">
            <img src="'.$assetsLink.'images/exclamation-triangle.svg" style="height: 24px; margin-top: 3px;"> &nbsp;La cantidad debe ser mayor a 0
        </div>';
		$reloadMode=true; require ('index.php');
	}

} elseif ($_GET['action'] == "checker"){
	require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; $cart=getCart();
	if (empty($cart)){ exit("cart is empty"); }

	if ($cart[1] == "logged"){
		$table="accounts"; $sp="cart"; $where="wid"; $wid=$cart[2];
	} elseif ($cart[1] == "temp"){
		$table="temp_carts"; $sp="content"; $where="walker_id"; $wid=$cart[2];
	} else{ exit("Error al obtener información"); }

	if (isset($cart[0][$_GET['id']])){
		if ($_GET['v1'] == "no"){ $m=0; } else{ $m=-1; }

		$cart[0][$_GET['id']]['mark'] = $m;
		$saveThis=mysqli_real_escape_string($accBD, json_encode($cart[0]));
		mysqli_query($accBD, "UPDATE $table SET $sp='$saveThis' WHERE $where='$wid'");

		$focusOn=$_GET['id'];
		if (!isset($fromInside)){ $reloadMode=true; require ('index.php'); }
	} else{ exit("Error al guardar los cambios. Reinicia la página."); }

} elseif ($_GET['action'] == "refresh"){
	require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	$reloadMode=true; require ('index.php');
} else{
	exit("Acceso inválido");
}
?>