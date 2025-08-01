<?php
$modulo[1]="security"; $modulo[2]="accounts"; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

if (session_logged($_COOKIE['walker_session']) == true){
	$tipo=1; if ($_POST['type'] == 951 OR $_POST['type'] == 423 OR $_POST['type'] == 687) {
		if ($_POST['type'] == 951){ $tipo=1; }
		elseif ($_POST['type'] == 423){ $tipo=4; }
		elseif ($_POST['type'] == 687){ $tipo=2; }
	}
	$myAcid = mysqli_real_escape_string($alienBD, getAccountId());

	$name = mysqli_real_escape_string($alienBD, htmlspecialchars(mb_strtoupper($_POST['agrupador'])));
	$descrip = mysqli_real_escape_string($alienBD, htmlspecialchars($_POST['descrip']));
	mysqli_query($alienBD, "INSERT INTO categorias (etiqueta, descripcion, us34, tipo, reg_by) VALUES ('$name', '$descrip', '0', '$tipo', '$myAcid')");

	$newId = mysqli_insert_id($alienBD);
	if (isset($_GET['wk'])){
		header("Location: ".base64_decode($_GET['act']).'&sel='.encode($newId).'&i=c&opc=12');
	} else{
		header("Location: ".base64_decode($_GET['act'])."&sel=".encode($newId));
	}
} else{ header("Location: /"); }

?>