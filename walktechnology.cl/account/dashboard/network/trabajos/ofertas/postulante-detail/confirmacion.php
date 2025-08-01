<?php if (empty(@$_GET['wk']) OR empty(@$_GET['id']) OR empty(@$_GET['dc'])){ exit(); }
//Conexión al núcelo
	$modulo[1]="accounts"; $modulo[2]="messages"; $modulo[3]="profiles"; $modulo[4]="mailing";
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

//VERIFICAR PERMISOS
	$fupdate="FOR UPDATE";
	require "koala.php";

//ACTUALIZAR ESTADO
	$newEstado=3; $postState=null; $nextStep='window.history.back(-3);';
	if ($_GET['dc'] == '1'){ $newEstado=1; $postState=', estado=2'; $nextStep='contactForDetails();'; }

	foreach ($postulantes as $key => $postulante){
	    if ($postulante['id'] == $_GET['id']){

	        $postulantes[$key]['st']=$newEstado;
	        $notify[$postulante['id']]=$newEstado;
	        $ok=true; break;
	    }
	}

	if (!isset($ok)){ exit('<script>alert("Ha ocurrido un error al cambiar el estado del postulante seleccionado. Por favor intenta nuevamente más tarde.");</script>'); }

//RECHAZAR AUTOMÁTICAMENTE EL RESTO SI SE ACTIVÓ LA NOTIFICACION DE RECHAZO
	foreach ($postulantes as $key => $postulante){
	    if ($postulante['id'] != $_GET['id']){

	    	//CAMBIAR ESTADO EN EL ARRAY
	        $postulantes[$key]['st']=3; //RECHAZADO

	        //ACUMULAR PARA EL ENVÍO DE MAILS DE NOTIFICACIÓN
	        $notify[$postulante['id']]=3;

	    }
	}

//GUARDAR CAMBIOS
	$sJ=mysqli_real_escape_string($alienBD, json_encode($postulantes));
	if (mysqli_query($alienBD, "UPDATE trabajos SET postulantes='$sJ'$postState WHERE tid='$wk'")){
		//ENVIAR CORREOS DE NOTIFICACIÓN
		foreach ($notify as $a => $estado){
			if ($estado == 1){
				$mailDat['asunto']='¡FELICIDADES 🎉🎊!, TE SELECCIONARON PARA EL PUESTO "'.mb_strtoupper($thisWork['cargo']).'"';
			} else{
				$mailDat['asunto']='LO SENTIMOS, NO FUISTE SELECCIONADO PARA EL PUESTO "'.mb_strtoupper($thisWork['cargo']).'" 😭';
			}

			$mailDat['to']=$a; $mailDat['estado']=$estado; $mailDat['puesto']=mb_strtoupper($thisWork['cargo']);
			sendmail(14, $mailDat);
			//if (sendmail(14, $mailDat) && $estado == 1){
				//CREAR HILO DE CONTACTO ENTRE EL EMPLEADOR Y EL POSTULANTE
			//}
		}

		//NOTIFICAR AL USUARIO QUE TODO SALIÓ BIEN
		echo '<script>alert("Estado de las postulaciones actualizadas correctamente"); '.$nextStep.'</script>';
	} else{
		echo '<script>alert("Ha ocurrido un error al cambiar el estado de las postulaciones. Por favor intenta nuevamente más tarde.");</script>';
	}

//"NOTIFICACIÓN AUTOMÁTICA POR POSTULACIÓN"
?>