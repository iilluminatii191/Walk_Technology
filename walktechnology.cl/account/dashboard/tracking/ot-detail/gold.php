<?php if ($_GET['action'] != "deleteFile"){ if (empty($_POST) OR empty($_GET)){ exit(); } }
if (!isset($_GET['action']) OR !isset($_GET['id'])){ exit(); } $v1=null;
$action=$_GET['action']; $id=htmlspecialchars($_GET['id']); if (!is_numeric($id) OR $id <= 0){ exit(); }

#PARÁMETROS GLOBALES
$kill=PHP_EOL.'alert("Ha ocurrido un error, por favor intenta nuevamente."); window.history.back(1);';
require_once "conejo_blanco.php";
$modulo[1]="accounts"; $modulo[2]="mailing"; $modulo[3]="minifier"; $modulo[4]="dinero";
$modulo[5]="zonas"; $modulo[6]="profiles"; $modulo[7]="uploader"; $useOrdersDB=true;

#FUNCIONES (deben ser las mismas para ambas declaraciones)
if ($action == "uploadFile" OR $action == "deleteFile"){ //declarar funciones globalmente

	function alert($msg){ exit(PHP_EOL.'alert("'.$msg.'");'); }
	function chequearParticipacion($s, $r, $acc){
	    if ($r['transportista_owner'] == $acc){ return true; }
	    else{ return false; }
	}
	function od(){ global $_GET, $ordersBD; return mysqli_real_escape_string($ordersBD, htmlspecialchars($_GET['id'])); }
	function getPedido($getExtra, $f){ global $ordersBD, $_GET; $od=od();
		if ($f == true){ $f="FOR UPDATE"; } else{ $f=null; }

		$r=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT transportista_id, transportista_type, transportista_owner, remitente_id, info".$getExtra." FROM shippings WHERE track_id='$od'$f")); if (empty($r)){ exit(); } //, tarifa_in_am, tarifa_in_div, extra_fees
		return $r;
	}

} else{ //declarar funciones en otro "universo" para ser compatible con las llamadas a otros golds (od)

	class universe{
		public $ordersBD;

		function alert($msg){ exit(PHP_EOL.'alert("'.$msg.'");'); }
		function chequearParticipacion($s, $r, $acc){
		    if ($r['transportista_owner'] == $acc){ return true; }
		    else{ return false; }
		}
		function od(){ global $_GET, $ordersBD; return mysqli_real_escape_string($ordersBD, htmlspecialchars($_GET['id'])); }
		function getPedido($getExtra, $f){ global $ordersBD, $_GET; $od=mysqli_real_escape_string($ordersBD, htmlspecialchars($_GET['id']));
			if ($f == true){ $f="FOR UPDATE"; } else{ $f=null; }

			$r=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT transportista_id, transportista_type, transportista_owner, remitente_id, info".$getExtra." FROM shippings WHERE track_id='$od'$f")); if (empty($r)){ exit(); } //, tarifa_in_am, tarifa_in_div, extra_fees
			return $r;
		}
	}

}

#ACCIONES
echo'<script>';
if ($action == "uploadFile" OR $action == "deleteFile"){

	$folder="ot-attachments"; $tabla="shippings"; $whereQ="track_id"; $quesquese="orden de transporte";
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/reqUploadComs.php';

} elseif ($action == "update" && !empty($_POST)){
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; $acid=accId_BP(@$_GET['bus'], @$_GET['bridge']);

	$universe = new universe();
	$r=$universe->getPedido(", estado, od_links, paymentOrigin, tarifa", true); $s=$universe->chequearParticipacion($v1, $r, $acid); if ($s == false){ exit(); }

	if ($r['estado'] < 0){ //actualización inválida
		exit($kill);
	} elseif ($r['estado'] == 0){ //ejecutar acciones iniciales de recepción


		####################################################################
		######################################################################
		#ESTE ESPACIO DEBE SER ADAPTADO, YA QUE LA  VERIFICACIÓN SE HACE POR MEDIO DE LA GUI DE LA WIZARD BOARD (QUE SE COMPARTE CON LA DE "VER DETALLES" DEL TRANSPORTISTA)
		######################################################################
		####################################################################

		if (!empty($_POST['firstTime'])){ $time=$_POST['firstTime'];
			$envios=json_decode($r['envios'], true, 512, JSON_BIGINT_AS_STRING);
			if (empty($envios)){ exit($kill); } $cantidadEnvios=count($envios);

			#VERIFICAR QUE VENGAN LAS CONFIGURACIONES PARA TODOS LOS ENVÍOS
			foreach ($envios as $nenvio => $dat){
				if (!isset($time[$nenvio])){ exit($kill); }
				else{
					if ($time[$nenvio]['action'] == 1 || $time[$nenvio]['action'] == 2){ continue; }
					else{
						exit("window.history.back(1);".PHP_EOL."alert('Debes indicar qué hacer con el envío ".$nenvio." para continuar.');");
					}
				}
			}

			#VERIFICAR QUE CONFIGURACIONES SEAN VÁLIDAS Y PREPARAR PARA APLICAR
			$amCheck=0;
			foreach ($time as $nenvio => $configs){
				if ($configs['action'] == 1){ //aceptar
					if (empty($configs['dat1'])){ exit("window.history.back(1);".PHP_EOL."alert('Debes indicar la fecha de recolección del envío ".$nenvio." para continuar.');"); }

					$fechaNow = strtotime(date("d-m-Y",time()));
					$agendar=strtotime($configs['dat1']);
					
					if (empty($agendar)){ exit($kill); }
					if ($agendar < $fechaNow){
						exit("window.history.back(1);".PHP_EOL."alert('La fecha de recolección no debe ser anterior a la actual (corregir envío ".$nenvio." para continuar).');");
					}

					$accept[$nenvio]=mysqli_real_escape_string($ordersBD, date("d-m-Y", strtotime($configs['dat1'])));
				} else{ //rechazar
					if (!is_numeric($configs['dat1'])){ exit($kill); }
					if (!($configs['dat1'] > 0 && $configs['dat1'] <= 5)){
						exit("window.history.back(1);".PHP_EOL."alert('Selecciona el motivo de rechazo del envío ".$nenvio." para continuar.');");
					}

					#COMPILAR ENVÍOS A ANULAR
					$reject[$nenvio]['motivo']=$configs['dat1'];
					$reject[$nenvio]['obs']=mysqli_real_escape_string($ordersBD, htmlspecialchars($configs['dat2']));
					if ($cantidadEnvios > 1){
						if (empty($configs['dat3'])){ exit("window.history.back(1);".PHP_EOL."alert('Debes especificar el monto a reembolsar correspondiente al envío ".$nenvio." para continuar.');"); }
						$reject[$nenvio]['amount']=mysqli_real_escape_string($ordersBD, moneyFormat($configs['dat3'], 0));
						if (empty($reject[$nenvio]['amount'])){ exit("window.history.back(1);".PHP_EOL."alert('El monto especificado para el reembolso del envío ".$nenvio." es inválido, por favor ingresa un monto válido (sólo números) para continuar.');"); }

						$amCheck+=$reject[$nenvio]['amount'];
						if ($amCheck > $r['tarifa']){
							exit("window.history.back(1);".PHP_EOL."alert('El monto total a reembolsar excede la tarifa de la orden de transporte.".'\n\n'."Para continuar, debes rectificar que al sumar los montos a devolver, el total no exceda el monto de la tarifa cobrada.');");
						}
					}
						
				}
			}

			#APLICAR CONFIGURACIONES
				#ACTUALIZAR MOVIMIENTOS DE LA OT
					$killTransac=false;
					if (empty($reject)){ $otNEW_Estado=1; } //recolección agendada
					elseif (empty($accept)){ $otNEW_Estado=-2; $killTransac=true; } //anulado
					else{ //aunque se haya rechazado parcialmente, en general ya se agendó
						$otNEW_Estado=1; //recolección agendada
						$killTransac=2; //reintegrar saldo de envío en base a montos especificados de cada envío
					}

					//CREAR NUEVOS MOVIMIENTOS
					$mm=array();
						//Envíos anulados
						if (!empty($reject)){
							$mm[0]['s']=1; //MOVIMIENTO: ENVÍO/S INGRESADOS AL SISTEMA
							$mm[0]['d']=$fecha_actual;

							foreach ($reject as $nEnvio => $dat){
								$mm[0][$nEnvio]['s']=-1; //ESTADO: ANULADO
								$mm[0][$nEnvio]['i'][0]['d']=$dat['motivo'];
								$mm[0][$nEnvio]['i'][1]['d']=$dat['obs'];
								if (!empty($dat['amount'])){ $mm[0][$nEnvio]['i'][0]['d']=$dat['amount']; }
							}
						}

						//Envíos acpetados
						if (!empty($accept)){
							$mm[1]['s']=1; //MOVIMIENTO: ENVÍO/S INGRESADOS AL SISTEMA
							$mm[1]['d']=$fecha_actual;

							foreach ($accept as $nEnvio => $fechaRecoleccion){
								$mm[1][$nEnvio]['s']=1; //ESTADO: PREPARANDO RECOLECCIÓN
								//$mm[$nEnvio]['i'][0]['e']=; //ENCABEZADO DE LA INFO (CUANDO ES INFO PERSONALIZADA; TIPO -> CAMIÓN, ENRUTAMIENTO, BODEGA, SORTER, ETC.)
								$mm[1][$nEnvio]['i'][0]['d']=$fechaRecoleccion;
							}
						}

				#COMPILAR DETALLES DE LA ANULACIÓN
					$odKillAmount=array(); $amount2reach=0;
					if (!empty(@$reject)){
						foreach ($reject as $nEnvio => $data){
							if (isset($data['amount'])){
								$amount2reach+=$data['amount'];
							} else{ $amount2reach=$r['tarifa']; }
						}
					}

					if ($amount2reach > $r['tarifa']){ exit(); }
					$saldo=$r['tarifa']-$amount2reach; if ($saldo < 0){ exit(); }
					$saldo=mysqli_real_escape_string($ordersBD, $saldo);

				#ACTUALIZAR EN LA OT
					$mm=mysqli_real_escape_string($ordersBD, json_encode($mm)); $me=$universe->od();
					mysqli_query($ordersBD, "UPDATE shippings SET estado='$otNEW_Estado', movimientos='$mm', tarifa_saldo='$saldo' WHERE track_id='$me'");

				#SI HAY ENLACES A PEDIDO, CAMBIAR ESTADO CACHÉ DE ORDEN DE TRANSPORTE E ÍTEMS
					$toApply=array();
					foreach ($envios as $nEnvio => $datL1){
						foreach ($datL1['b'] as $bulkId => $datL2){
							if (isset($datL2['od'])){ $doODupdate=true; //hay pedido
								foreach ($datL2['od'] as $od => $items){
									$toApply[$od][$nEnvio]=$items;
								}
							} else{ continue; }
						}
					}

					if (!empty($toApply)){ $anulationTouchedODs=array();
						function updateSt($od, $estado, $obs, $items2ChangeSt, $bus, $bridge, $redefine, $ot, $itemsnEnvio){
							global $ordersBD, $fecha_actual, $killTransac, $otNEW_Estado, $anulationTouchedODs, $amount2reach, $rejecteds;
							//$ordersBD->autocommit(false);

							//ACTUALIZAR ESTADO DE LOS ÍTEMS
							$_GET['bus']=$bus; $_GET['bridge']=$bridge; $_GET['v1']=11;
							$_GET['action']="changeItmStatus"; $_GET['id']=htmlspecialchars($od);
							$_POST['estado']=$estado; $_POST['glosa']=$obs;
							if ($redefine == true){ $doAgain=true; }
							$internalCall=true; $isTransportista=true;
							require $_SERVER['DOCUMENT_ROOT'] . '/account/dashboard/tracking/order-detail/gold.php';



							//ACTUALIZAR ESTADO DE LA OT (CACHÉ DEL PEDIDO)
							$ff=json_decode($r['fulfillment_data'], true, 512, JSON_BIGINT_AS_STRING);

								$ff[$ot]['st']=$otNEW_Estado;

								//ANULACIÓN SELECTIVA (SI APLICA)
								if ($killTransac == 2 && !empty($rejecteds)){
									foreach ($items2ChangeSt as $item => $true){
										if (isset($rejecteds[$item])){
											$ff[$ot]['rjIts'][]=$ff[$ot]['items'][$item]; //almacenar en la lista de ítems rechazados
											unset($ff[$ot]['items'][$item]); //eliminar ítem de la lista
										}
									}
								}

								//DESCONTAR MONTO DEL REFCOST POR CONCEPTO DE ANULACIÓN (LIBERACIÓN DE FONDOS DE ENVÍO)
								if ($amount2reach > 0 && !isset($anulationTouchedODs[$od])){
									$anulationTouchedODs[$od]=true;
									if ($ff[$ot]['refcost'] > 0){
										if ($amount2reach > $ff[$ot]['refcost']) {
											$amount2reach-=$ff[$ot]['refcost'];
											$ff[$ot]['refcost-Refunded']+=$ff[$ot]['refcost'];
											$ff[$ot]['refcost']=0;
										} else{
											$ff[$ot]['refcost']-=$amount2reach;
											@$ff[$ot]['refcost-Refunded']+=$amount2reach;
											$amount2reach=0;
										}
									}
								}

							$ff=mysqli_real_escape_string($ordersBD, json_encode($ff)); $orderId=od();
							mysqli_query($ordersBD, "UPDATE pedidos SET fulfillment_data='$ff' WHERE order_id='$orderId'");

							//DEVOLVER INFORMACIÓN OBTENIDA DEL PEDIDO (PARA NO REPETIR CONSULTA)
							$returnMe=array(); $returnMe['r']=$r; $returnMe['amount2reach']=$amount2reach;
							$returnMe['anulationTouchedODs']=$anulationTouchedODs; return $returnMe;
						} $items2ChangeSt=array(); $itemsnEnvio=array(); $obs=array();

						$data=array(); $ot=$universe->od(); $data['ot']=$ot;
						$c=0; foreach ($toApply as $od => $dL1){ $thisOd_Envios=array(); $c++; $rejecteds=array();
							#COMPILAR ACCIONES A SEGUIR
								foreach ($dL1 as $nEnvio => $items){
									//PRECONFIGURAR VALORES A MODIFICAR
										if (isset($accept[$nEnvio])){
											$estado='3.01'; //recolección agendada
											$obs[$nEnvio]="Recolección agendada para el ".$accept[$nEnvio];
										} elseif (isset($reject[$nEnvio])){
											$estado=1; //procesando
											$obs[$nEnvio]="Envío rechazado por transportista";
											$rejecteds=$items;
										}

									//COMPILAR ÍTEMS A CAMBIAR ESTADO
										foreach ($items as $itK => $quantit){
											$items2ChangeSt[$itK]=true;
											$itemsnEnvio[$itK]=$nEnvio;
										}

									//COMPILAR ENVÍOS INVOLUCRADOS
										$thisOd_Envios[$nEnvio]=$items;
								}

							//CAMBIAR ESTADO DE LOS ÍTEMS DE ESTE PEDIDO (NOTIFICACIÓN CLIENTE) Y ESTADO DE LA OT EN EL PEDIDO (CACHÉ)
								if ($c == 1){ $redefine=true; } else{ $redefine=false; }
								$returnMe=updateSt($od, $estado, $obs, $items2ChangeSt, @$_GET['bus'], @$_GET['bridge'], $redefine, $ot, $itemsnEnvio);
								$rr[$od]=$returnMe['r']; $amount2reach=$returnMe['amount2reach'];
								$anulationTouchedODs=$returnMe['anulationTouchedODs'];

							//OBTENER DATOS DEL VENDEDOR A NOTIFICAR
								if (!isset($data['to'])){
									//REVISAR VENDEDOR ASOCIADO A ESTA ORDEN DE TRANSPORTE
									$fulfillDat=json_decode($rr[$od]['fulfillment_data'], true, 512, JSON_BIGINT_AS_STRING);
									$sellerId=$fulfillDat[$ot]['su'];
									if (empty($sellerId)){ exit($kill); }

									$data['to']=$sellerId;
								}
						

							#COMPILAR Y PREPARAR DATOS DEL EMAIL PARA EL VENDEDOR
								if (empty($reject) OR empty($accept)){ //la orden de transporte fue totalmente rechazada o totalmente aceptada (determinación antes de enviar el mail)
									continue;
								} else{ //la orden fue parcialmente aprobada (compilar detalle)
									foreach ($thisOd_Envios as $nEnvio => $items){
										$data['ods'][$od][$nEnvio]['items']=$items;

										if (isset($accept[$nEnvio])){ $data['ods'][$od][$nEnvio]['ok']=$accept[$nEnvio]; }
										if (isset($reject[$nEnvio])){ $data['ods'][$od][$nEnvio]['reject']=$reject[$nEnvio]; }
									}
								}

						}
						
						#NOTIFICAR AL VENDEDOR DE LOS PASOS A SEGUIR
							if (empty($reject)){ //si no hay rechazos, la orden de transporte fue aprobada completamente
								sendmail(19.1, $data); //NOTIFICAR QUE LA ORDEN FUE ACEPTADA (RECOLECCIÓN AGENDADA)
							} elseif (empty($accept)){ //si no hay apruebos, la orden de transporte fue rechazada completamente
								sendmail(19.0, $data); //NOTIFICAR QUE LA ORDEN FUE ANULADA
							} else{
								sendmail(19.2, $data); //NOTIFICAR QUE FUE PARCIALMENTE ACEPTADA
							}

						#FINALIZAR ACTUALIZACIÓN DE INFO. Y RECARGAR LA PÁGINA
							exit('window.history.back(1); window.location.href="";'.PHP_EOL.'</script>');
					}

		} else{ exit($kill); }
	} else{ //actualizar datos de la ot (dimensiones, notas internas por envío, etc.)
		//echo "window.history.back(1);".PHP_EOL."alert('Lo sentimos, ha ocurrido un error al guardar los cambios. Por favor intenta nuevamente más tarde. Si el problema persiste por favor contáctanos.');";
	}
} elseif ($action == "saveNotes" && !empty($_POST['internalNotes'])){
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	$acid=accId_BP(@$_GET['bus'], @$_GET['bridge']); $universe = new universe(); $od=$universe->od();
	$r=$universe->getPedido(null, false); $s=$universe->chequearParticipacion($v1, $r, $acid);

	$notes=mysqli_real_escape_string($ordersBD, htmlspecialchars($_POST['internalNotes']));
	mysqli_query($ordersBD, "UPDATE shippings SET nota_interna='$notes' WHERE track_id='$od'");

	echo PHP_EOL."document.getElementById('general-notes-save-btn').setAttribute('class', 'invisible');".PHP_EOL."document.getElementById('notesSaved').removeAttribute('class');".PHP_EOL."window.history.back(1);";

} elseif ($action == "newMovement"){
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	$acid=accId_BP(@$_GET['bus'], @$_GET['bridge']); $universe = new universe(); $od=$universe->od();
	$r=$universe->getPedido(null, false); $s=$universe->chequearParticipacion($v1, $r, $acid);

	################################
	########## TAREAS ##############
	################################

	echo PHP_EOL."document.getElementById('general-notes-save-btn').setAttribute('class', 'invisible');".PHP_EOL."document.getElementById('notesSaved').removeAttribute('class');".PHP_EOL."window.history.back(1);";
} else{ exit($kill); }
echo'</script>'; ?>