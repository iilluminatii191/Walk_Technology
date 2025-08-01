<?php if (empty($_POST) && !empty($_GET) && !empty($_COOKIE)){  } else{ exit(); }

if ($_GET['of'] == "product" && !empty($_GET['it_id']) && is_numeric($_GET['img_id'])){
	$modulo[1]="accounts"; $modulo[2]="uploader"; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

	$pid=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['it_id'])));
	$g=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT images, created_by, owner FROM productos WHERE prid='$pid'"));
	$imgs=json_decode($g['images'], true, 512, JSON_BIGINT_AS_STRING);

	if (!empty($imgs)){
		$iAm=accId_BP(@$_GET['bus'], @$_GET['bridge']);
		if ($g['created_by'] == $iAm OR $g['owner'] == $iAm){ } else{
			header("Location: /account/dashboard/network/ps-listing/?msg=No tienes autorización para eliminar esta imágen. Si crees que esto es un error, contáctanos.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']);
			exit();
		}

		foreach ($imgs as $key => $data){
			if ($key == $_GET['img_id']){
				if (!empty($data['img'])){

					############ BORRAR IMÁGEN ############
					deleteFile($data['img'], 1, "productos");
					unset($imgs[$key]); $imgs=mysqli_real_escape_string($alienBD, json_encode($imgs));
					mysqli_query($alienBD, "UPDATE productos SET images='$imgs' WHERE prid='$pid'");
					#######################################

					header("Location: /account/dashboard/network/ps-listing/?msg=Imágen eliminada exitosamente.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']);
					exit();
				} else{
					header("Location: /account/dashboard/network/ps-listing/?msg=Ha ocurrido un error al eliminar la imágen seleccionada.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']);
					exit();
				}
				break;
			}
		}

		//Si hasta este punto no hubo redirección, es porque no se encontró la imágen buscada
		header("Location: /account/dashboard/network/ps-listing/?msg=Ha ocurrido un error al eliminar la imágen seleccionada.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']);
	} else{
		header("Location: /account/dashboard/network/ps-listing/?msg=Ha ocurrido un error al eliminar la imágen seleccionada.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']);
		exit();
	}
} elseif ($_GET['of'] == "servicio" && !empty($_GET['it_id']) && is_numeric($_GET['img_id'])){
	$modulo[1]="accounts"; $modulo[2]="uploader"; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

	$tid=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['it_id'])));
	$g=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT photos, seller_id FROM sv_plantillas WHERE t_id='$tid'"));
	$imgs=json_decode($g['photos'], true, 512, JSON_BIGINT_AS_STRING);

	if (!empty($imgs)){
		$iAm=accId_BP(@$_GET['bus'], @$_GET['bridge']);
		if ($g['seller_id'] != $iAm){
			//header("Location: /account/dashboard/network/ps-listing/?msg=No tienes autorización para eliminar esta imágen. Si crees que esto es un error, contáctanos.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']);
			exit('<script>alert("No tienes autorización para eliminar esta imágen. Si crees que esto es un error, contáctanos."); window.close();</script>');
		}

		foreach ($imgs as $key => $data){
			if ($key == $_GET['img_id']){
				if (!empty($data['img'])){

					############ BORRAR IMÁGEN ############
					deleteFile($data['img'], 1, "servicios");
					unset($imgs[$key]); $imgs=mysqli_real_escape_string($alienBD, json_encode($imgs));
					mysqli_query($alienBD, "UPDATE sv_plantillas SET photos='$imgs' WHERE t_id='$tid'");
					#######################################

					//header("Location: /account/dashboard/network/ps-listing/?msg=Imágen eliminada exitosamente. Verás los cambios la próxima vez que abras a la página.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']);
					exit('<script>alert("Imágen eliminada exitosamente. Verás los cambios la próxima vez que abras a la página."); window.close();</script>');
				} else{
					//header("Location: /account/dashboard/network/ps-listing/?msg=Ha ocurrido un error al eliminar la imágen seleccionada.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']);
					exit('<script>alert("Ha ocurrido un error al eliminar la imágen seleccionada."); window.close();</script>');
				}
				break;
			}
		}

		//Si hasta este punto no hubo redirección, es porque no se encontró la imágen buscada
		exit('<script>alert("Ha ocurrido un error al eliminar la imágen seleccionada."); window.close();</script>');
		//header("Location: /account/dashboard/network/ps-listing/?msg=Ha ocurrido un error al eliminar la imágen seleccionada.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']);
	} else{
		//header("Location: /account/dashboard/network/ps-listing/?msg=Ha ocurrido un error al eliminar la imágen seleccionada.&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']);
		exit('<script>alert("Ha ocurrido un error al eliminar la imágen seleccionada."); window.close();</script>');
	}
} else{
	header("Location: /");
}
?>