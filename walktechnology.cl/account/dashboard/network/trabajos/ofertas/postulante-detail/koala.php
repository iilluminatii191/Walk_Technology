<?php

	$id = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['id'])));
	$wk = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['wk'])));
	$thisWork=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT cargo, empleador, postulantes FROM trabajos WHERE tid='$wk' $fupdate"));

	if (empty($thisWork)){ exit('<script>alert("Ha ocurrido un error al cargar los datos de la publicación seleccionada.");</script>'); }
	$myAcid=accId_BP(@$_GET['bus'], @$_GET['bridge']);
	if ($thisWork['empleador'] != $myAcid){ exit('<script>alert("No tienes permiso para interactuar.");</script>'); }

	$postulantes=json_decode($thisWork['postulantes'], true, 512, JSON_BIGINT_AS_STRING);
	if (!empty($postulantes)){
	    $ok=false;
	    foreach ($postulantes as $key => $postulante){
	        if ($postulante['id'] == $id){
	            $ok=true; break;
	        }
	    }

	    if ($ok == false){ exit('<script>alert("No se encuentra el postulante seleccionado.");</script>'); }
	} else{
	    exit('<script>alert("La oferta de trabajo seleccionada no tiene postulantes.");</script>;');
	}

?>