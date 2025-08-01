<?php
	$modulo[0]="security"; $modulo[1]="accounts"; $modulo[2]="zonas";
	if (isset($svZicLoad)){ $modulo[3]="dinero"; $modulo[4]="forms"; $modulo[6]="profiles"; $modulo[7]="sell-items"; $modulo[8]="dates"; $modulo[9]="address"; }
	require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

	if ($_GET['cow'] == 1 && !empty(@$_POST['newAdr'])){ //Crear dirección y cambiar zona
		#Verificar que esté iniciada la sesión
		if (!session_logged($_COOKIE['walker_session'])){ exit("Error. La sesión no está iniciada."); } else{
			$myAcid=getAccountId();
		}

		#Crear la dirección
			$destinatario=mysqli_real_escape_string($accBD,htmlspecialchars($_POST["newAdr"]["destinatario"]));
			$dir=mysqli_real_escape_string($accBD,htmlspecialchars($_POST["newAdr"]["dir"]));
			$loc=mysqli_real_escape_string($accBD,htmlspecialchars($_POST["newAdr"]["loc"]));
			$fono=mysqli_real_escape_string($accBD,htmlspecialchars($_POST["newAdr"]["fono"]));

			mysqli_query($accBD, "INSERT INTO acc_address (account, destinatario, zona, direccion, tel, estado, tipo) VALUES ('$myAcid', '$destinatario', '$loc', '$dir', '$fono', 1, 1)");
			$newAdrid=mysqli_insert_id($accBD);

		#Cambiar la zona
			$chgTo = $loc; $return_to=false; require $_SERVER["DOCUMENT_ROOT"].'/alterZone/index.php';
			$deltype=1; $delid=urlencode($_GET['duck']);

	} elseif ($_GET['cow'] == 0 && !empty(@$_GET['duck'])){ //Solo cambiar zona
		$chgTo = mysqli_real_escape_string($alienBD,htmlspecialchars($_GET["duck"])); $return_to=false;
		require $_SERVER["DOCUMENT_ROOT"].'/alterZone/index.php';

		$deltype=0; $delid=$chgTo;

	} elseif ($_GET['cow'] == 2 && !empty(@$_GET['duck'])){
		#Verificar que esté iniciada la sesión
			if (!session_logged($_COOKIE['walker_session'])){ exit("Error. La sesión no está iniciada."); } else{
				$myAcid=getAccountId();
			}

		#Obtener zona de la dirección
			$adrid=mysqli_real_escape_string($accBD, htmlspecialchars(decode($_GET['duck'])));
			if ($dir=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT zona FROM acc_address WHERE adr_id='$adrid' AND account='$myAcid'"))){
				$chgTo=$dir['zona'];
			} else{ exit("Ha ocurrido un error. La dirección no se encuentra registrada."); }

		#Cambiar zona
			$opt="&dirSelected=".urlencode($_GET['duck']);
			$return_to=false; require $_SERVER["DOCUMENT_ROOT"].'/alterZone/index.php';

			$deltype=1; $delid=urlencode($_GET['duck']);
	} else{ exit("error"); }

	if (!isset($ignoreZname)){ $zName=getZoneNameById($chgTo); }

?>