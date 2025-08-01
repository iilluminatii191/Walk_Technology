<?php
if ($action == "uploadFile") {
    if (isset($_FILES['imagenes']) && !empty($_FILES['imagenes'])){
        if ($tabla == "shipping_rqs"){ $custField="remitente_id"; } else{ $custField="customer"; }
		$acid=accId_BP(@$_GET['bus'], @$_GET['bridge']); $r=getPedido(", files, ".$custField, false);
		$s=chequearParticipacion($v1, $r, $acid); $files=json_decode($r['files'], true, 512, JSON_BIGINT_AS_STRING);

        $res = upload($_FILES['imagenes'], null, 2, $folder, null, "getOriginalName");
        if (!empty($res)){
            if (!empty($files)){ $counter=array_key_last($files); } else{
                $counter=0; $files=array();
            }

            $me=getAccountId(); $od=od(); $mailFilesArr=array();
            foreach ($res as $new_img => $upload_status) {
                if ($upload_status != false){ $counter++;
                    $files[$counter]['file'] = $new_img;
                    $files[$counter]['sourceNm'] = $upload_status;
                    $files[$counter]['fc'] = $fecha_actual;
                    $files[$counter]['u'] = $me; //usuario que subió el archivo
                    if ($s == true){ //vendedor
                    	$files[$counter]['s']=$acid;
                    }

                    @$mailFilesArr[$files[$counter]['sourceNm']]=strtolower(end(explode(".", $files[$counter]['file']))); //al final se manda la extensión del archivo
                }
            }

            $files = mysqli_real_escape_string($ordersBD, json_encode($files));
            if (mysqli_query($ordersBD, "UPDATE $tabla SET files='$files' WHERE $whereQ='$od'")){
                if ($s == true){ //si es el vendedor el que sube el archivo, notificar al cliente
                    $dataa['to']=$r[$custField]; $dataa['quesquese']=$quesquese; $dataa['oid']=od();
                    $dataa['mirol']="vendedor"; $dataa['miname']=directProfileName($acid);
                    $dataa['files']=$mailFilesArr; $dataa['numArchivos']=$counter;
                    sendmail(15, $dataa);
                }
                //si es el cliente... (en alguna version futura, dar opción de dejar ver solo a cierto/s vendedor/es ese archivo, y ahí notificar a los que estén habilitados)

            	echo 'alert("Archivo/s subidos exitosamente. Verás los cambios al recargar la página."); window.location.href="../order-detail/?od='.$_GET['id'].'&s='.$_GET['v1'].'";';
                // Si necesitas notificar la subida del archivo, puedes enviar un mensaje interno.
            } else{
	        	echo 'alert("Lo sentimos, ha ocurrido un error al subir el o los archivos seleccionados."); window.location.href="../order-detail/?od='.$_GET['id'].'&s='.$_GET['v1'].'";';
	        }
        } else{
        	echo 'alert("Lo sentimos, ha ocurrido un error al subir el o los archivos seleccionados."); window.location.href="../order-detail/?od='.$_GET['id'].'&s='.$_GET['v1'].'";';
        }
    } else{
    	echo 'alert("Debes seleccionar un archivo para poder subirlo."); window.location.href="../order-detail/?od='.$_GET['id'].'&s='.$_GET['v1'].'";';
    }
} elseif ($action == "deleteFile") {
	$error='alert("Lo sentimos, ha ocurrido un error al intentar eliminar el archivo seleccionado."); window.close();';

    if (isset($_GET['kill']) && is_numeric($_GET['kill'])){
		$acid=accId_BP(@$_GET['bus'], @$_GET['bridge']); $r=getPedido(", files", false);
		$s=chequearParticipacion($v1, $r, $acid); $files=json_decode($r['files'], true, 512, JSON_BIGINT_AS_STRING); $od=od();

		if (!empty($files)){
			//DETERMINAR POSICIÓN EN EL ARRAY DE ARCHIVOS
			$thatKey=($_GET['kill']-111);

            //HACER VERIFICACIÓN SIMPLE Y RÁPIDA DE LA EXISTENCIA DEL ARCHIVO EN LA LISTA (POR SI YA LO HABÍAN ELIMINADO, PERO COMO NO SE CAMBIA LA PÁGINA DE INMEDIATO, HAYAN VUELTO A PINCHAR ELIMINAR)
            if (!isset($files[$thatKey])){
                echo 'alert("El archivo ya no existe 😉."); window.close();</script>';
                exit(); //(para que los errores no detengan el alert)
            }

			//BORRAR ARCHIVO
	        deleteFile($files[$thatKey]['file'], 2, $folder);

	        #SACAR ARCHIVO DEL ARRAY DE ARCHIVOS
	        unset($files[$thatKey]);

	        //ACTUALIZAR REGISTRO
	        $files = mysqli_real_escape_string($ordersBD, json_encode($files));
	        if (mysqli_query($ordersBD, "UPDATE $tabla SET files='$files' WHERE $whereQ='$od'")){
	        	echo 'alert("Archivo eliminado exitosamente. Verás los cambios al recargar la página."); window.close();';
	        } else{ echo $error; }
		} else{ echo $error; }
    } else{
    	echo $error;
    }
}