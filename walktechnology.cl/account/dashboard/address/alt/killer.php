<?php
if (isset($_GET['delete']) && isset($_GET['killCode'])){ } else{ header("Location: /account/dashboard/network/?msg=Lo sentimos, ha ocurrido un error. Intentalo nuevamente, si el error persiste, contáctanos.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']); exit(); }

$extract_get = 0; $extract_post = 0; $extract_order="core";
$modulo[1] = "analytics"; $modulo[2] = "security"; $modulo[3] = "accounts";
$modulo[4] = "zonas"; $modulo[5] = "address"; $modulo[6] = "categories";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

$me=accId_BP(@$_GET['bus'], @$_GET['bridge']);

#1.- Verificar direcciones registradas para esta cuenta
	$getAll=mysqli_query($accBD, "SELECT adr_id, nick, direccion, zona FROM acc_address WHERE account='$me'");

	if (mysqli_num_rows($getAll) > 0){
		//Verificar dominio de la dirección
			$addressCount=0; while ($myAddress=mysqli_fetch_assoc($getAll)){ $addressCount+=1;
				if ($myAddress['adr_id'] == decode($_GET['delete'])){
					$kill=true;
					$target=mysqli_real_escape_string($alienBD, htmlspecialchars(trim(decode($_GET['delete']))));
				} else{
					$list[$myAddress['adr_id']]['nick']=$myAddress['nick'];
					$list[$myAddress['adr_id']]['direccion']=$myAddress['direccion'];
					$list[$myAddress['adr_id']]['zona']=$myAddress['zona'];
				}
			}

		//Si la dirección se encuentra, proceder, de lo contrario redirigir al menú
			if (isset($kill) && !empty($target)){ } else{
				header("Location: /account/dashboard/network/?msg=La dirección que intentas eliminar no fue encontrada.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']);
			}
	} else{ //Devolver al usuario a la parrilla porque no tiene direcciones
		header("Location: /account/dashboard/network/?msg=Lo sentimos, tu cuenta no tiene direcciones registradas.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']);
	}

#2.- Verificar si existen artículos bajo esta dirección
	if (!isset($_GET['userConfirmation'])){ $limitQ="LIMIT 5"; }

	$fromPr=mysqli_query($alienBD, "SELECT inventor_id, pid FROM pr_inventory WHERE address_id='$target' $limitQ");
	$fromSv=mysqli_query($alienBD, "SELECT t_id, categoria FROM sv_plantillas WHERE loc_type=1 AND adr_id='$target' $limitQ");

	if (mysqli_num_rows($fromPr) > 0 || mysqli_num_rows($fromSv) > 0){ $haveInv=true; } else{ $haveInv=false; }

#3.- Interfaz de Usuario (confirmación de eliminación)
	if (!isset($_GET['userConfirmation'])){
	    $section = "address_kill"; $title="Confirmación para Eliminar Dirección";
	    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';
	    $link='?delete='.urlencode($_GET['delete']).'&killCode='.urlencode($_GET['killCode']).'&bus='.@$_GET['bus'].'&bridge='.@$_GET['bridge'].'&userConfirmation=';

	    echo'<body class="theme-hub">
			<div class="mobile-only"><br><br></div>
		    
		    <div class="container mob-apply-containerv2">
				<h3 style="font-family: Titillium-Bold !important; margin-bottom: -2px;">¿Estás segur@ que deseas eliminar esta dirección?</h3>
                <h4><b>El proceso es completamente <u>IRREVERSIBLE</u></b>.</h4>';

                if ($haveInv == true){
                	echo '<br><h4><b>Hemos encontrado las siguientes incidencias para esta dirección:</b></h4>
                	<h5><em><ul>
                		<li>Tienes ofertas y/o inventario vinculado a esta dirección.</li>';
                		if ($addressCount == 1){ echo'<li>Solo tienes 1 dirección registrada, por lo que no tenemos donde mover el inventario.</li>'; } echo'
                	</ul></em></h5>

                	<br><br><h3>PARA CONTINUAR, indicanos cómo proceder:</h3>
                	<form action="'.$link.'1" method="post">
                	<div class="grid-x grid-padding-x">';
                		if ($addressCount > 1){
	                		echo'<div class="large-6 small-12">
	                			<button class="button red-bg w-80p mob-w-100p" style="font-family: Titillium-Bold; font-size: 1.39em;">ELIMINAR DIRECCIÓN Y <u>TRASLADAR INVENTARIO</u> A</button>
	                			<select name="move2" class="w-100p marg-0">';
	                				foreach ($list as $adrid => $info){
	                					if(!isset($zonas[$info['zona']])){ $zonas[$info['zona']]=getZoneNameById($info['zona']); }

		            					$misc=$info['direccion'].", ".$zonas[$info['zona']];
		            					if (!empty($info['nick'])){ $name=$info['nick']." (".$misc.")"; } else{ $name=$misc; }

	                					echo'<option value="'.encode($adrid).'">'.$name.'</option>';
	                				}
	                			echo'</select>
	                		</div>';
	                	} echo'
	                	<div class="large-6 small-12 centr-centro-pag">
	                		<a href="'.$link.'2" class="button red-bg" style="font-family: Titillium-Bold; font-size: 1.39em;">ELIMINAR DIRECCIÓN Y <u>TODO EL INVENTARIO Y OFERTAS RELACIONADAS</u></a>
	                	</div>
	                </div></form>';
                } else{
                	echo'<br><h3>PARA CONTINUAR, oprime el siguiente botón:</h3>
                	<br><br><center><a href="'.$link.'1" class="button red-bg" style="font-family: Titillium-Bold; font-size: 1.39em;">😨🤯😩 &nbsp; <img src="'.$assetsLink.'images/trash-alt.svg" style="height: 27px; margin-top: -5px;"> CONFIRMAR ELIMINACIÓN &nbsp; 😱😧😰</a></center>';
                } echo'
                <h3><span style="font-family: Titillium-Bold;"><u>NOTA:</u></span> Aunque borres esta dirección, si tenías o tienes algún pedido vinculado, la información relacionada permanecerá almacenada en nuestros sistemas (solo si aplica).</h3>
		    </div>
		</body>';

		require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; exit();
	}

#4.- Si todo está ok, o confirma eliminación, ejecutar eliminación. Si aplica, trasladar o destruir inventario
	$errorLink="/account/dashboard/network/?msg=Lo sentimos, ha ocurrido un error al intentar eliminar la dirección. Por favor intenta nuevamente, si el problema persiste contáctanos.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge'];
	$successLink="/account/dashboard/address/?msg=La dirección ha sido eliminada exitosamente.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge'];

	if (isset($_GET['userConfirmation']) && !empty($target)){
		if ($haveInv == true){

			if ($_GET['userConfirmation'] == 1 && decode($_POST['move2']) > 0){ //Eliminar dirección y trasladar ofertas

				$move2=mysqli_real_escape_string($alienBD, htmlspecialchars(trim(decode($_POST['move2']))));
				if (isset($list[$move2])){
					if(mysqli_query($accBD,"DELETE FROM acc_address WHERE adr_id='$target' AND account='$me'")){
						$zona=$list[$move2]['zona'];

						mysqli_query($alienBD, "UPDATE pr_inventory SET address_id='$move2', adr_zone_cache='$zona' WHERE address_id='$target' AND acc_owner='$me'");
						mysqli_query($alienBD, "UPDATE sv_plantillas SET adr_id='$move2', stock_loc='$zona' WHERE loc_type=1 AND adr_id='$target' AND seller_id='$me'");

						header("Location: ".$successLink);
					} else{ header("Location: ".$errorLink); }
				} else{ header("Location: ".$errorLink); }

			} elseif ($_GET['userConfirmation'] == 2){ //Eliminar todo lo relacionado a la dirección

				if (mysqli_query($accBD, "DELETE FROM acc_address WHERE adr_id='$target' AND account='$me'")){
					mysqli_query($alienBD, "DELETE FROM pr_inventory WHERE address_id='$target' AND acc_owner='$me'");
					mysqli_query($alienBD, "DELETE FROM sv_plantillas WHERE loc_type=1 AND adr_id='$target' AND seller_id='$me'");

					header("Location: ".$successLink);
				} else{ header("Location: ".$errorLink); }

			} else{ header("Location: ".$errorLink); }

		} elseif ($_GET['userConfirmation'] == 1){

			if (mysqli_query($accBD, "DELETE FROM acc_address WHERE adr_id='$target' AND account='$me'")){
				header("Location: ".$successLink);
			} else{ header("Location: ".$errorLink); }

		} else{ header("Location: ".$errorLink); }
	} else{ header("Location: ".$errorLink); }

?>