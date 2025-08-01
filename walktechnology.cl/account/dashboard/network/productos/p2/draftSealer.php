<?php
$extract_get = 1; $extract_post = 1; $extract_order="core";
$modulo[1] = "accounts"; $modulo[2] = "uploader";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
if(session_logged($_COOKIE['walker_session']) == false){ exit(); }
$thisAcc = accId_BP(@$_GET['bus'], @$_GET['bridge']); $from = null;
$return = true; $rid = null;
$actMode = base64_decode($_GET['actMode']); $thing = base64_decode($_GET['thing']);

#PTO. DE QUIEBRE SI ES DRAFT
	if (isset($draft)){ $draft = decode($draft); } else{ $draft = 0; }
    if ($draft > 0 && isset($_COOKIE['walker_session']) && isset($thing) && $actMode == "draft") {
		if (checkAcc4Draft($_GET['draft'], $bus, $bridge) == false) {
		    $return = false; //exit();"Lo sentimos, ha ocurrido un error (W-003). Le recomendamos que cierre el navegador completamente y después vuelva a abrirlo para solucionar el problema. Si el error persiste, por favor contáctenos."
		} else{
			$draft_id = mysqli_real_escape_string($alienBD, htmlspecialchars($draft));

			$get_drinfo = mysqli_query($alienBD, "SELECT item_num, estado FROM drafts WHERE draft_id='$draft_id' AND item_type='1'");
			$drinfo = mysqli_fetch_assoc($get_drinfo);

			if (!empty($drinfo)){
				if ($drinfo['estado'] == 1) {
					if (empty($bus)){ $bus=null; } if (empty($bridge)){ $bridge=null; }

					if ($drinfo['item_num'] > 0) {
						//consulta por el producto, su estado y quién lo creó
						$prid=mysqli_real_escape_string($alienBD, $drinfo['item_num']);
						$get_prbase = mysqli_query($alienBD, "SELECT created_by, estado FROM productos WHERE prid='$prid'");
						$pr_base = mysqli_fetch_assoc($get_prbase);

						if ($pr_base['created_by'] == $thisAcc){
							//NO HAY ACTUALIZACION DE PRODUCTO SI ESTAMOS EN MODO BORRADOR, SE QUEDA CON LO QUE YA ESTABA ALMACENADO, PUEDE MODIFICAR SOLAMENTE UNA VEZ QUE PUBLIQUE COMPLETAMENTE (A PESAR DE QUE NO ESTÉ AUTORIZADO)
							$return = true;
							$rid = $pr_base['created_by'];
						}
					} else{
						//SI EL DRAFT NO TIENE EL CÓDIGO DE PRODUCTO AÚN, SE DA LA ORDEN DE CREARLO
						$creationOrder = true; $from = "DRAFT";
					}
				} else{ $return = false; }
			} else{ $return = false; }
		}
    }

#PTO. DE QUIEBRE SI ES UPDATE
    if (isset($actMode) && $actMode == "update" && isset($_GET["it_id"])){
    	$updateOrder = true; $ft = false; $images = false;
    	$me=mysqli_real_escape_string($alienBD, htmlspecialchars(trim(decode($_GET['it_id']))));
    	$info=mysqli_fetch_assoc(mysqli_query($alienBD,"SELECT images, ft FROM productos WHERE prid='$me'"));
    }

#EJECUCION DE ORDEN
    if (@$creationOrder == true){
		if (!empty($parent) && !empty($nombre)) {
			$ft_old = false; $ft_new = false; $images = false;
			$obs = false; $nobs_act = false;

			//Desinfección de todas las variables recibidas
				$parent = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($parent)));
				$nombre = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($nombre)));
				$marca = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($marca)));
				if (isset($m_confirm)){ $m_confirm = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($m_confirm))); }
				//$descripcion = htmlspecialchars($descripcion);
				$descripcion = mysqli_real_escape_string($alienBD, $descripcion);

				if (!empty($neft_tit) && !empty($neft_esp)){ $ft_new = true; }
				if (!empty($nobs)){ $nobs_act = true; }

			//Creación de la marca si no estaba registrada
				if (!isset($m_confirm) OR $m_confirm == 0) {
					if (!empty($marca)) {
						mysqli_query($alienBD, "INSERT INTO pr_marcas (marca, creado_el, owner) VALUES ('$marca', '$fecha_actual', '$thisAcc')");
						$m_confirm = mysqli_insert_id($alienBD);
					} else{ $m_confirm = 1; }
				}

			//Configuración de las Variables (opción deshabilitada)
				if (!empty($newVars)){
					$e=0; $vars=null; $o=null;
					foreach ($newVars as $key => $array){
						if (!empty($newVars[$key]['name'])) {
							$e++; $p=$e; //etiqueta
							$vars[$e]['var'] = $newVars[$key]['name'];
							$vars[$e]['jer'] = 0; $vars[$e]['dad'] = 0;

							foreach ($array as $optId => $opcion){
								if (!empty($opcion) && $optId != "name"){
									$e+=1; $vars[$e]['var'] = trim($opcion);
									$vars[$e]['jer'] = 1; $vars[$e]['dad'] = $p;
								}
							}
						}
					}
					$vars4json = mysqli_real_escape_string($alienBD, json_encode($vars));

					$seal_status=1; //sellado
					$seal_type=1; //sellado CON VARIABLES
				} else{
					$seal_status=0; //abierto (se puede modificar el sello aún)
					$seal_type=0; //0 es sin variables, como no está sellado no importa
				} $vars4json="null";

			//Configuración del owner
				if ($pubKingdom == 1){ $owner=$thisAcc; } else{ $owner=0; }

			//crea el producto (y su info derivada), y retorna con su id al p3
				mysqli_query($alienBD, "INSERT INTO productos (pr_type, nombre, marca, descripcion, variables, estado, fecha_publicacion, created_by, seal_status, seal_type, owner) VALUES ('$parent', '$nombre', '$m_confirm', '$descripcion', '$vars4json', '0', '$fecha_actual', '$thisAcc', '$seal_status', '$seal_type', '$owner')");
				$new_prid = mysqli_insert_id($alienBD); //echo mysqli_error($alienBD);

				if (!empty($new_prid)){
					$return = true;

					if ($ft_new == true){
						$counter=0;

						foreach ($neft_tit as $key => $neft_tt) {
							if (!empty($neft_tt) && !empty($neft_esp[$key])) {
								$cleaned_title = htmlspecialchars(trim($neft_tt));
								$cleaned_content = htmlspecialchars(trim($neft_esp[$key]));

								$counter+=1; $newFTfile[$counter]['lb'] = $cleaned_title;
								$newFTfile[$counter]['ct'] = $cleaned_content;

								$cleaned_content=null; $cleaned_title=null;
							}
						}

						$newFT = mysqli_real_escape_string($alienBD, json_encode($newFTfile));
						mysqli_query($alienBD, "UPDATE productos SET ft='$newFT' WHERE prid='$new_prid'");
					} //if ($nobs_act == true) {
						//foreach ($nobs as $key => $nob) {
							//if (!empty($nob)) {
								//$nob = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($nob)));
								//mysqli_query($alienBD, "INSERT INTO tps_obs (holder, id_holder, observacion, fecha_pub, estado, acid) VALUES ('1', '$new_prid', '$nob', '$fecha_actual', '0', '$thisAcc')");
								//$nob = null;
							//}
						//}
					//}

					if (!empty($_FILES['imagenes'])){
						$res = upload($_FILES['imagenes'], "imagenes", 1, "productos", null, "jpg,jpeg,png,gif,bmp"); $counter=0;
						if (!empty($res)){
							foreach ($res as $new_img => $upload_status) {
								if ($upload_status == 1){ $counter += 1;
									$newIMGs[$counter]['img'] = $new_img;
									$newIMGs[$counter]['st'] = 1;
									$newIMGs[$counter]['fc'] = $fecha_actual;
								}
							}

							$newIMGs = mysqli_real_escape_string($alienBD, json_encode($newIMGs));
							mysqli_query($alienBD, "UPDATE productos SET images='$newIMGs' WHERE prid='$new_prid'");
						}
					}
				}

			//Operaciones adicionales
				if ($from == "DRAFT") {
					mysqli_query($alienBD, "UPDATE drafts SET item_num='$new_prid' WHERE draft_id='$draft_id'");
				}

			$prid = $new_prid;
		} else{ $return = false; }
    } elseif (@$updateOrder == true){ $return=true;
		//Desinfección de todas las variables recibidas
			$nombre = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($nombre)));
			$marca = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($marca)));
			if (isset($m_confirm)){ $m_confirm = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($m_confirm))); }
			$descripcion = mysqli_real_escape_string($alienBD, $descripcion);

			if (!empty($ft_tit) && !empty($ft_esp)){ $ft = true; }

		//Creación de la marca si no estaba registrada
			if (!isset($m_confirm) OR $m_confirm == 0) {
				if (!empty($marca)) {
					mysqli_query($alienBD, "INSERT INTO pr_marcas (marca, creado_el, owner) VALUES ('$marca', '$fecha_actual', '$thisAcc')");
					$m_confirm = mysqli_insert_id($alienBD);
				} else{ $m_confirm = 1; }
			}

		//Actualización de la ficha técnica
			//$newFT=json_decode($info['ft'], true, 512, JSON_BIGINT_AS_STRING);
			if (!empty($newFT)){ $counter=array_key_last($newFT); $ft2=true; } else{
			    $counter=0; $ft2=false; if($ft == false){ $newFT=array(); }
			}
			if ($ft2 == true OR $ft == true){
				foreach ($ft_tit as $key => $ft_tt) {
					if (!empty($ft_tt) && !empty($ft_esp[$key])) {
						$cleaned_title = htmlspecialchars(trim($ft_tt));
						$cleaned_content = htmlspecialchars(trim($ft_esp[$key]));

						$counter+=1; $newFT[$counter]['lb'] = $cleaned_title;
						$newFT[$counter]['ct'] = $cleaned_content;

						$cleaned_content=null; $cleaned_title=null;
					}
				}

				$newFT = mysqli_real_escape_string($alienBD, json_encode($newFT));
			} else { $newFT=null; }

		//Actualización de las imágenes
			//if (!empty($_FILES['imagenes'])){
                $oldImgs=json_decode($info['images'], true, 512, JSON_BIGINT_AS_STRING);
                /*if (!empty($_FILES['imagenes'])){*/ $newFotos=upFotos(@$_FILES['imagenes'], $oldImgs); /*}*/
                $newFotos=mysqli_real_escape_string($alienBD, json_encode($newFotos));
			//} else{ $newFotos=null; }
			//print_r($newFotos); echo "<br><br>"; print_r($newFT); exit(); BUG CORREGIDO AL 07-12-2021

		//Ejecución de la actualización
			if (mysqli_query($alienBD, "UPDATE productos SET nombre='$nombre', marca='$m_confirm', descripcion='$descripcion', images='$newFotos', ft='$newFT', estado=0, last_act='$fecha_actual', modified_by='$thisAcc' WHERE prid='$me'")){ $rUpdate="ok"; } else{ $rUpdate="bad"; }
    } else{ $return=false; }

#REDIRECCION
    //echo mysqli_error($alienBD); exit();
    if ($return == true) {
    	//$im=encode($prid); echo $prid . "BANANA<br><br>" . $im . "BANANON<br><br>" . decode($im);
    	if (isset($rUpdate) && $rUpdate == "ok"){
    		header("Location: ../../ps-listing/?msg=El producto ha sido modificado exitosamente. Volverá a estar disponible una vez que los cambios sean aprobados.");
    	} elseif (isset($rUpdate) && $rUpdate == "bad"){
    		header("Location: ../../ps-listing/?msg=Ha ocurrido un error al actualizar la información del producto. Intenta nuevamente más tarde.");
    	} else{
    		header('Location: ../p3/?actMode='.urlencode(base64_encode("draft")).'&draft='.encode($draft).'&rid='.encode($prid).'&bus='.urlencode($bus).'&bridge='.urlencode($bridge));
    	}
    } else{
    	header("Location: ../../result.php?tmp=".urlencode($_GET['draft'])."&r=".base64_encode("error")."&bus=".urlencode($_GET['bus'])."&bridge=".urlencode($_GET['bridge']));
    }

?>