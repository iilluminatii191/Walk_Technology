<?php
if (isset($_GET['actMode']) && isset($_GET['thing']) && isset($_GET['draft']) && isset($_GET['sel']) && isset($_GET['i'])) {

	#Configuración de las variables a utilizar
		if (isset($_GET['bus'])){ $bus=$_GET['bus']; } else{ $bus=null; }
		if (isset($_GET['bridge'])){ $bridge=$_GET['bridge']; } else{ $bridge=null; }

		$nxtVar2U = '?actMode='.urlencode($_GET['actMode']).'&thing='.urlencode($_GET['thing']).'&draft='.urlencode($_GET['draft']).'&bus='.urlencode($bus).'&bridge='.urlencode($bridge);
		$nxt2Upd = '?actMode='.urlencode(base64_encode("update")).'&bus='.urlencode($bus).'&bridge='.urlencode($bridge);

		$actMode = base64_decode($_GET['actMode']);
		$thing = base64_decode($_GET['thing']);

	#Configuración del núcleo
		$extract_get = 0; $extract_post = 0; $extract_order="core";
		$modulo[1] = "accounts"; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
		$thisAccId = accId_BP($bus, $bridge);

	#Verificación de seguridad
		if ($actMode == "draft" && checkAcc4Draft($_GET['draft'], $bus, $bridge) == true){
			if ($thing == "producto"){

				if ($_GET['i'] == "c") { //$i=c => CATEGORÍA
					#Obtener información de la categoría
						$catId=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['sel'])));
						$draft=mysqli_real_escape_string($alienBD,htmlspecialchars(decode($_GET['draft'])));
						$getCat = mysqli_query($alienBD, "SELECT us34, tipo, estado FROM categorias WHERE cid='$catId'");
						$catInfo = mysqli_fetch_assoc($getCat);

					#Verificar la usabilidad de la categoría
						if ($catInfo['us34'] == 0){ //Es usable
							if ($catInfo['tipo'] == 1){ //Producto
								header("Location: /account/dashboard/network/productos/p2/".$nxtVar2U."&pro_type=".urlencode($_GET['sel'])); //redirige al p2 con la categoría seleccionada (como variable get encriptada)
							} elseif ($catInfo['tipo'] == 2 OR $catInfo['tipo'] == 4){ //Servicio P a Medida
								$tipoItem = $catInfo['tipo'];

								#chequea si ya existe oferta del usuario para la categoría seleccionada (obtener id)
									$chkSv=mysqli_query($alienBD, "SELECT t_id, seller_id FROM sv_plantillas WHERE categoria='$catId' AND seller_id='$thisAccId'");
									if (mysqli_num_rows($chkSv)){
										$meetSv=mysqli_fetch_assoc($chkSv);
										if ($meetSv['seller_id'] == $thisAccId) {
											$templateId = $meetSv['t_id']; //Existe oferta, por lo que no aplica crearla nuevamente
										} else{
											$templateId = null;
											exit("Acceso denegado (E-106)");
										}
									}

								
								if (empty($templateId) OR !isset($templateId)){ #si no lo hay, crear nueva oferta, actualizar el draft y redirigir al sv-p2
									$thisTipo = getAccountId();
									mysqli_query($alienBD, "INSERT INTO sv_plantillas (categoria, seller_id, estado, fecha_creacion, created_by) VALUES ('$catId', '$thisAccId', '0', '$fecha_actual', '$thisTipo')");
									$templateId = mysqli_insert_id($alienBD);

									mysqli_query($alienBD, "UPDATE drafts SET item_num='$templateId', act_stp=2, item_type='$tipoItem' WHERE draft_id='$draft' AND estado='1' AND acc_owner='$thisAccId'");
									//print_r(mysqli_errno($alienBD)); exit("<br><br><br>".$templateId);
									header("Location: /account/dashboard/network/servicios/p2/".$nxtVar2U."&pro_type=".urlencode($_GET['sel']));

								} else{ //cierra el draft y redirige para actualizar la oferta existente
									mysqli_query($alienBD, "UPDATE drafts SET estado='-1', fecha_finalizacion='$fecha_actual' WHERE draft_id='$draft' AND item_type='$tipoItem' AND estado='1' AND acc_owner='$thisAccId'");
									header("Location: /account/dashboard/network/servicios/p3/".$nxt2Upd."&it_id=".encode($templateId)."&ret=none&msg=Ya ofreces este servicio. Actualiza o cambia los datos de tu oferta aquí.&su=".encode($catInfo['tipo']));
								}

							} elseif ($catInfo['tipo'] == 5 OR $catInfo['tipo'] == 6){ //Digital (Descargable | Cód Canjeable)
								header("Location: /account/dashboard/network/res/r1/".$nxtVar2U."&msg=Lo sentimos, por el momento no es posible vender productos digitales. Contáctanos si estás realmente interesad@.");
							} else{ echo"Ha ocurrido un error interno!! 😰.<br><b>Por favor contáctanos para que podamos solucionarlo pronto.</b>"; }
						} elseif ($catInfo['us34'] == 1){ //Es PASARELA. DEVOLVER al R1 para reelegir categoría (uno de los hijos)
							header("Location: /account/dashboard/network/res/r1/".$nxtVar2U."&c4t=".urlencode($_GET['sel']));
						} else{
							header("Location: ".$errorLink);
						}
				} elseif ($_GET['i'] == "p"){ //$i=p => PRODUCTO
					# actualiza el draft y redirige al p2 (el sabrá que hacer)
					if (!empty($_GET['draft']) && !empty($_GET['sel'])){
						$numeroProducto = htmlspecialchars(decode($_GET['sel']));
						$numeroProducto = mysqli_real_escape_string($alienBD, $numeroProducto);
						$draft=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['draft'])));

						mysqli_query($alienBD, "UPDATE drafts SET item_num='$numeroProducto', item_type='1' WHERE draft_id='$draft' AND estado='1'");

						header("Location: /account/dashboard/network/productos/p2/".$nxtVar2U);
					} else{ header("Location: ".$errorLink); }
				} else{
					header("Location: ".$errorLink);
				}

			} elseif ($thing == "trabajo"){

				if ($_GET['i'] == "c") { //$i=c => CATEGORÍA
					if (!empty($_GET['draft'])){
						$draft = htmlspecialchars(decode($_GET['draft']));
						$draft = mysqli_real_escape_string($alienBD, $draft); 

						if ($_GET['opc'] == 12 OR $_GET['opc'] == 42){
							#Obtener el número de la publicación
								$chkWrk = mysqli_query($alienBD, "SELECT item_num FROM drafts WHERE draft_id='$draft' AND item_type='3' AND estado='1'");
								$wrkDat = mysqli_fetch_assoc($chkWrk);
								if ($wrkDat['item_num'] > 0){ //Si la publicación tiene número de ítem
									$work_id = $wrkDat['item_num'];
								} else{ //Sino
									# crear una nueva publicación (obtener el id)
										mysqli_query($alienBD, "INSERT INTO trabajos (estado, fecha_pub) VALUES ('0', '$fecha_actual')");
										$work_id = mysqli_insert_id($alienBD);

									# actualizar el draft
										mysqli_query($alienBD, "UPDATE drafts SET item_num='$work_id' WHERE draft_id='$draft' AND item_type='3' AND estado='1'");
								}

							#Ejecutar acción solicitada
								$catId = htmlspecialchars(decode($_GET['sel']));
								$catId = mysqli_real_escape_string($alienBD, $catId);
								if ($_GET['opc'] == 12){ //Registrar la categoría seleccionada para el wid
									#Revisar que no lo hayan puesto antes
										$chkInf = mysqli_query($alienBD, "SELECT reg_id FROM trab_categories WHERE wid='$work_id' AND cat_id='$catId'");
										if (!mysqli_num_rows($chkInf)) { //Guardar si la resp. es negativa
											$thisAccId = getAccountId();
											mysqli_query($alienBD, "INSERT INTO trab_categories (wid, cat_id, linked_by, fecha_reg) VALUES ('$work_id', '$catId', '$thisAccId', '$fecha_actual')");
										}
								} elseif ($_GET['opc'] == 42){ //Eliminar la cat. seleccionada
									mysqli_query($alienBD, "DELETE FROM trab_categories WHERE wid='$work_id' AND cat_id='$catId'");
								}

							#Redirigir al selector de categorías nuevamente
								header("Location: /account/dashboard/network/res/r1/".$nxtVar2U);
						} elseif ($_GET['opc'] == 9){ //usuario indica que está listo, redirigir al r2
							mysqli_query($alienBD, "UPDATE drafts SET act_stp=2 WHERE draft_id='$draft'");
							header("Location: /account/dashboard/network/res/r2/".$nxtVar2U);
						} else{
							header("Location: ".$errorLink);
						}

					} else{
						header("Location: ".$errorLink);
					}
				} else{
					header("Location: ".$errorLink);
				}

			} elseif ($thing == "servicio"){

				if ($_GET['i'] == "c") { //$i=c => CATEGORÍA
					if (!empty($_GET['draft']) && !empty($_GET['sel'])){

					} else{
						header("Location: ".$errorLink);
					}
				} else{
					header("Location: ".$errorLink);
				}

			} else{ //debería bloquear la ip del visitante si pasa esto???
				header("Location: ".$errorLink);
			}
		} else{
			//header("Location: ".$errorLink);
			exit("Acceso denegado (E-1000:V".random_int(5, 78490).")");
		}

} else{
	header("Location: /account/dashboard/network/?error=1");
}

?>