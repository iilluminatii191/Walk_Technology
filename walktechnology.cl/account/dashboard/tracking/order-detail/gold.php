<?php
if (!isset($isTransportista)){
	if ($_GET['action'] != "deleteFile"){ if (empty($_POST) OR empty($_GET)){ exit(); } }
	if (!isset($_GET['action']) OR !isset($_GET['id']) OR !isset($_GET['v1'])){ exit(); }
}
$action=$_GET['action']; $id=htmlspecialchars($_GET['id']); $v1=htmlspecialchars($_GET['v1']);
if (!is_numeric($id) OR $id <= 0){ exit(); }

if (isset($doAgain) OR (!isset($kill) && !isset($internalCall))){ //para no definir nuevamente todo si es una llamada a sí mismo
	#PARÁMETROS GLOBALES
	$kill=PHP_EOL.'alert("Ha ocurrido un error, por favor intenta nuevamente."); window.history.back(1); </script>';
	function alert($msg){ exit(PHP_EOL.'alert("'.$msg.'"); </script>'); } require_once "conejo_blanco.php";
	$modulo[1]="accounts"; $modulo[2]="mailing"; $modulo[3]="minifier"; $modulo[4]="dinero";
	$modulo[5]="zonas"; $modulo[6]="profiles"; $modulo[7]="uploader"; $modulo[8]="sell-items";
	$useOrdersDB=true;

	#FUNCIONES
	function chequearParticipacion($s, $r, $acid){
		$content=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING);
		if ($s == "s"){ //lado vendedor (sALES)
		    foreach ($content as $key => $value){ if ($value['vend'] == $acid){ $auth=true; break; } }
		    if (!isset($auth)){ exit(); } return true;
		} elseif ($s == "c"){ //lado Cliente
		    if ($r['customer'] != $acid){ exit(); } return false;
		} else{ exit(); }
	}
	function od(){ global $_GET, $ordersBD; return mysqli_real_escape_string($ordersBD, htmlspecialchars($_GET['id'])); }
	function getPedido($getExtra, $f){ global $ordersBD; $od=od();
		if ($f == true){ $f="FOR UPDATE"; } else{ $f=null; }
		$r=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT customer, content, seller_names".$getExtra." FROM pedidos WHERE order_id='$od' $f")); if (empty($r)){ exit(); }
		$r['seller_names']=json_decode($r['seller_names'], true, 512, JSON_BIGINT_AS_STRING);
		return $r;
	}

	function verifyRefundAuthCode($code){
		$od=base64_encode(encode(od())); $llave=base64_encode("illuminationILLUMINATION-ILLLUMINATIOOOOOOOON");

		#DECODIFICACIÓN
		$code=decode($code); //echo $od.PHP_EOL.$code.PHP_EOL.$llave;
		$code=str_replace($od, "", $code); $code=str_replace($llave, "", $code); //echo PHP_EOL.$code;
		$code=decode(base64_decode($code)); //echo PHP_EOL.$code;

		#TEST Y RESULTADOS
		if (!empty(explode(";", $code))){ $piezas=explode(";", $code); $m=1; } //el reembolso es por más de 1 ítem
		else{ $piezas=explode("/", $code); } //el reembolso es de 1 solo ítem
		//si se puede descomponer en ";" o "-" (dependiendo de la cantidad de ítems), la cadena es válida

		if (!empty($piezas)){
			$dulce=array();
			if (@$m == true){ //más de 1 ítem
				//if (!in_array($code, $piezas)){ return false; }
				foreach ($piezas as $key => $banana){
					if (empty($banana)){ continue; }
					$subdito=explode("/", $banana);
					$dulce[$key]['itemKey']=$subdito[0];
					$dulce[$key]['monto']=$subdito[1];
					$dulce[$key]['cantidad']=@$subdito[2];
					unset($subdito);
				}
			} else{ //solo 1 ítem (código inútil)
				$dulce[0]['itemKey']=$piezas[0];
				$dulce[0]['monto']=$piezas[1];
				$dulce[0]['cantidad']=$piezas[2];
			}

			return $dulce;
		}
		else{ return false; }
	}

	#ACCIONES
	if (!isset($internalCall)){ echo'<script>'; }
}

if ($action == "changeItmStatus" && ($v1 == "s" OR @$internalCall == true)){
	if (!is_numeric($_POST['estado']) OR $_POST['estado'] <= 0 OR $_POST['estado'] > 6){ exit($kill); }
	if (!isset($internalCall) && !is_numeric($_POST['key'])){ exit($kill); }
	if (($_POST['estado'] == 3 OR $_POST['estado'] == 3.01) && !isset($internalCall)){ //no puede actualizar el estado a enviado (eso se hace al confirmar el envío)
		exit('alert("No es posible actualizar el estado del ítem a enviado por aquí.\nDebes generar una orden de envío que incluya este ítem para que el estado cambie a Enviado.")');
	}
	if (isset($doAgain) OR !isset($internalCall)){
		if (isset($doAgain)){ $fQ=", fulfillment_data"; } else{ $fQ=null; }
		if (!isset($internalCall)){ require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; }
		$acid=accId_BP(@$_GET['bus'], @$_GET['bridge']);
		$r=getPedido(", tracking_data, autoconfirmation_list$fQ", true);
		if (!isset($isTransportista)){ $s=chequearParticipacion($v1, $r, $acid); }
	}

	if (!isset($items2ChangeSt)){
		$itemKey=htmlspecialchars($_POST['key']);
		$items2ChangeSt[$itemKey]=true;
	}

	$movs=json_decode($r['tracking_data'], true, 512, JSON_BIGINT_AS_STRING);
	$list=json_decode($r['autoconfirmation_list'], true, 512, JSON_BIGINT_AS_STRING);
	//print_r($items2ChangeSt);
	foreach ($items2ChangeSt as $itemKey => $itemEnEnvioNum){ //echo "---".$itemEnEnvioNum."---";
		if (!empty(@$movs[$itemKey])){ $newKey=array_key_last($movs[$itemKey])+1; } else{ $newKey=1; }

		#CHEQUEAR ÚLTIMO MOVIMENTO
		if (!empty(@$movs[$itemKey]) && !isset($isTransportista)){
			$lastK=array_key_last($movs[$itemKey]);
			if ($movs[$itemKey][$lastK]['st'] == -1){ //si se anuló el ítem (reembolso completo), no se puede cambiar el estado
				exit(alert("El ítem está anulado, no es posible cambiar su estado."));
			}
		}

		#ADJUNTAR NUEVO MOVIMIENTO
		if (isset($isTransportista)){ $glosa=@$obs[$itemsnEnvio[$itemKey]]; } else{ $glosa=@$_POST['glosa']; }
		if (isset($checkValOT)){ $glosa="Orden de Transporte N°$itemEnEnvioNum Ingresada al Sistema"; $_POST['glosa']=$glosa; } $glosaItem[$itemKey]=$glosa;
		if (!isset($getAccountId)){ $getAccountId=getAccountId(); }
		if (isset($isTransportista)){ $lv=1; } else{ $lv=0; }
		
		$movs[$itemKey][$newKey]['st']=htmlspecialchars($_POST['estado']);
		$movs[$itemKey][$newKey]['cm']=htmlspecialchars($glosa);
		$movs[$itemKey][$newKey]['dt']=$fecha_actual;
		$movs[$itemKey][$newKey]['ua']=$getAccountId;
		$movs[$itemKey][$newKey]['lv']=$lv; //nivel de acceso: vendedor (1 es transportista; solo puede marcar el ítem o los que estén en el bulto que entrega como completados); -1 es el comprador (cambia de estado en anulaciones)

		#SI EL ESTADO ES COMPLETADO O RETIRADO EN TIENDA, SE PASA EL ÍTEM A LA LISTA DE AUTOCONFIRMACIÓN (CONTADOR DE 7 DÍAS PARA MARCAR AUTOMÁTICAMENTE CONFORMIDAD Y LIBERAR FONDOS AL VENDEDOR)
			if (isset($list[$itemKey]) && !($_POST['estado'] == 3 || $_POST['estado'] == 4 || $_POST['estado'] == 6)){
				unset($list[$itemKey]); //ELIMINAR DE LA LISTA DE AUTOOCONFIRMACIÓN

				$makeQQ=true;
			} elseif ($_POST['estado'] == 3 OR $_POST['estado'] == 4 OR $_POST['estado'] == 6){ //si está enviado (no se puede llegar a este punto de actualización, este correo se manda al generar el envío), completado o retirado en tienda
				#aunque ya estuviera seteado, simplemente se actualiza el estado y la fecha límite
				$list[$itemKey]['estado']=$_POST['estado'];
				$list[$itemKey]['fecha_submit']=$fecha_actual;
				$list[$itemKey]['fecha_limite']=date("Y-m-d H:i:s", strtotime($fecha_actual."+ 7 days")); 
				
				$makeQQ=true; $mailOfCounter=true;
			} else{ $qq=null; }
	}  //exit();

	$movs=mysqli_real_escape_string($ordersBD, json_encode($movs)); $qq=null;
	if (isset($makeQQ)){
		$jsonIt=mysqli_real_escape_string($ordersBD, json_encode($list));
		$qq=", autoconfirmation_list='$jsonIt'";
	}

	#EJECUCIÓN DEL CAMBIO DE ESTADO
	$od=od(); //los movimientos del vendedor siempre cambian el estado del pedido a 2 (solo el cliente al marcar conformidad con todos los ítems el pedido pasa a 3)
	if (mysqli_query($ordersBD, "UPDATE pedidos SET estado=2, tracking_data='$movs'$qq WHERE order_id='$od'")){
		$content=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING); $mailData=array();
		$mailData['to']=$r['customer']; $mailData['id']=$od;
		$mailData['rqTp']=0; //cambiar esto
		if (isset($isTransportista)){
			$mailData['isTransportista']=true;
		} else{
			$mailData['nomVendedor']=$r['seller_names'][$acid]; //getName($acid, null);
		}

		$cc=0; foreach ($items2ChangeSt as $itemKey => $itemEnEnvioNum){ $cc++;
			$mailData['items'][$cc]['estado']=$estados[$_POST['estado']];
			if (isset($isTransportista)){
				$mailData['items'][$cc]['estadoComm']=htmlspecialchars(@$obs[$itemsnEnvio[$itemKey]]);
			} else{
				$mailData['items'][$cc]['estadoComm']=htmlspecialchars(@$glosaItem[$itemKey]);
			}
			$mailData['items'][$cc]['imgURL']=imageSrcMaker(@$content[$itemKey]['cont']['itmType'], @$content[$itemKey]['cont']['itmImag']);
			$mailData['items'][$cc]['nomItem']=htmlspecialchars(mb_strtoupper($content[$itemKey]['cont']['itmName']));
			$mailData['items'][$cc]['variables']=null;
			$mailData['items'][$cc]['precioUnitario']="$".number_format(@$content[$itemKey]['cont']['unitPri'], 0, ',', '.');
			if (isset($content[$itemKey]['cont']['quantit']) && $content[$itemKey]['cont']['quantit'] > 0){
				$mailData['items'][$cc]['cantidad']=$content[$itemKey]['cont']['quantit'];
			} else{ $mailData['items'][$cc]['cantidad']=1; }

			//if (isset($cant) && $cant > 0){ $mailData['items'][$cc]['cantidad']=$cant;
			//} else{ $mailData['items'][$cc]['cantidad']=1; }
			$mailData['items'][$cc]['total']="$".number_format(@$content[$itemKey]['cont']['totalPr'], 0, ',', '.');
		}

		if (isset($mailOfCounter)){ sendmail(9, $mailData); } #ENVÍO DE CORREO AL CLIENTE CON INFORMACIÓN DE QUE TIENE 7 DÍAS PARA MARCAR CONFORMIDAD O DISCONFORMIDAD
		else{ sendmail(8, $mailData); } //NOTIFICACIÓN DE QUE EL ESTADO DEL PEDIDO CAMBIÓ
		
		if (!isset($internalCall)){
			echo PHP_EOL.'
			document.getElementById("button'.$_POST['key'].'Div").style="display: none !important;";
			document.getElementById("status'.$_POST['key'].'").innerHTML="'.$estados[$_POST['estado']].'";';
			alert("El estado fue actualizado correctamente. Hemos enviado una notificación al cliente.");
		}
	} else{ exit($kill); }
} elseif ($action == "proccessRefund1" && !empty($_POST['refundItems'])){ // OR !empty($_POST['refundRecargos'])
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; $acid=accId_BP(@$_GET['bus'], @$_GET['bridge']);
	$r=getPedido(", fulfillment_data, refund_log", false); $s=chequearParticipacion($v1, $r, $acid);
	$content=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING);
	$canBeShipped=getItemsEnviables($r); $maxAmounts=getOrderMaxAmounts($r);

	echo "window.location.hash = '#refund-p2';"; $ok=0;
	echo PHP_EOL.'document.getElementById("refundForm2").innerHTML=\'';

	#ÍTEMS
	if (!empty($_POST['refundItems'])){
		foreach ($_POST['refundItems'] as $key => $itmKey){
			if ($itmKey == -1){ $showShippingItem=true; $ok++; continue; }
			if (!isset($content[$itmKey])){ continue; }
			if ($s == true){ if (@$content[$itmKey]['vend'] != $acid){ continue; } else{ $ok++; } }
			else{ $ok++; }

			$maxAmount=$maxAmounts[$itmKey];

			$amountDivLarge=6; $amountDivMedium=10; $amountDivSmall=9; $qDivChild=null;
			if (isset($canBeShipped[$itmKey]) && is_numeric($canBeShipped[$itmKey])){
				$amountDivLarge=3; $amountDivMedium=7; $amountDivSmall=9;
				$qDivChild='<div class="large-3 medium-3 small-12 cell">
				    <div class="grid-x" style="margin-bottom:16px;">
				        <div class="medium-12 small-4" style="font-size:.9em;">Cantidad (referencial; opcional)<a class="tipDoor white-font">
			                <img src="'.$assetsLink.'images/question-circle-white.svg">
			                <span class="dark-font tipContent" style="font-size: .9em; margin-bottom: -20px;">La cantidad no afectará el monto que indiques, si lo deseas la puedes agregar como referencia.</span>
			            </a></div>
				        <div class="small-1 centr-centro-pag invisible">x</div><div class="medium-12 small-8"><input type="text" name="refundAmounts['.$itmKey.'][q]" id="refAm'.$itmKey.'-q" placeholder="Cantidad (opcional)" onkeyup="checkLimitRefundQ('.$canBeShipped[$itmKey].', '.$itmKey.')" class="w-100p marg-0 displayBlock white-font" style="background-color:#551af4!important;" value="0"></div>
				    </div>
				</div>';
			}

			$thatBanana='
	        <div class="acordeon change-Scrolldown" style="margin-bottom: 10px;">
	            <input type="checkbox" name="items" id="refund'.$key.'">
	            <label for="refund'.$key.'" class="acordeon-titulo specialHover" style="padding: 0 !important; border-radius: 50px;">
	                <div class="grid-x grid-padding-x">
	                    <div class="medium-2 small-3 cell centr-centro-pag"><img src="'.imageSrcMaker($content[$itmKey]['cont']['itmType'], $content[$itmKey]['cont']['itmImag']).'" style="border-radius: 5px; max-height: 60px; max-width: 100%;" alt="IMG"></div>
	                    <div class="large-'.$amountDivLarge.' medium-'.$amountDivMedium.' small-'.$amountDivSmall.'">
	                        <div class="w-100p" style="font-size: .9em;">Reembolsar</div>
	                        <div class="grid-x" style="margin-bottom: 16px;">
	                        	<div class="small-1 centr-centro-pag"><img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 25px;"></div>
	                        	<div class="small-11"><input type="text" name="refundAmounts['.$itmKey.'][p]" id="refAm'.$itmKey.'" onkeyup="checkLimitAmount('.$maxAmount.', '.$itmKey.')" class="w-100p marg-0 displayBlock white-font" style="background-color: #551af4 !important;" value="'.number_format($maxAmount, 0, ',', '.').'"></div>
	                        </div>
	                    </div>
	                    '.$qDivChild.'
	                    <div class="large-4 small-12 cell small-centr-centro-pag medium-centr-centro-pag" style="display: flex; justify-content: flex-end; align-items: center;">
	                        <div>
	                            <span style="float: right; margin-left: 5px;">Ver Detalles</span>
	                            <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
	                        </div>
	                    </div>
	                </div>
	            </label>
				<div class="acordeon-content grid-x grid-padding-x">
					<div class="large-6 small-12" style="padding: 10px;">
						<span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Ítem</span>
						<a href="'.linkMaker($content[$itmKey]['cont']['itmType'], $content[$itmKey]['cont']['itmNumb']).'" target="_blank" class="white-font wf-hover cursiva">'.mb_strtoupper($content[$itmKey]['cont']['itmName']).'</a>
					</div>
					<div class="large-6 small-12" style="padding: 10px;">
						<span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Precio</span>
						<em>$'.number_format($content[$itmKey]['cont']['unitPri'], 0, ',', '.').'</em>
					</div>';
					if (!empty($content[$itmKey]['cont']['quantit'])){ $thatBanana.='
						<div class="large-6 small-12" style="padding: 10px;">
							<span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Cantidad Adquirida</span>
							<em>'.$content[$itmKey]['cont']['quantit'].'</em>
						</div>';
					} $thatBanana.='
					<div class="large-6 small-12" style="padding: 10px;">
						<span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Subtotal</span>
						<em>$'.number_format($content[$itmKey]['cont']['totalPr'], 0, ',', '.').'</em>
					</div>';
	                if (!empty($content[$itmKey]['inf0']['name']) OR isset($content[$itmKey]['inf0']['type'])){
	                	if (isset($content[$itmKey]['inf0']['type'])){ $enc="Para retiro en"; $shpPrice=' ($'.number_format($content[$itmKey]['inf0']['price'], 0, ',', '.').')'; }
	                	else{ $enc="Envío"; $notShowTotal=true; $shpPrice=null; } $thatBanana.='

						<div class="large-6 small-12" style="padding: 10px;">
							<span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">'.$enc.'</span>
							<em>'.mb_strtoupper(@$content[$itmKey]['inf0']['name']).$shpPrice.'</em>
						</div>';
						if (!isset($notShowTotal)){ $thatBanana.='
							<div class="large-6 small-12" style="padding: 10px;">
								<span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Total</span>
								<em>$'.number_format($maxAmount, 0, ',', '.').'</em>
							</div>';
						} else{ unset($notShowTotal); }

	                } $thatBanana.='
				</div>
			</div>'; echo minify_html(str_replace("'", "\'", $thatBanana));
		}
	}

	#ENVÍO
	if (isset($showShippingItem)){
		$saldoShipping=getMaxShippingSaldo($r, $acid); $shippingConcept='
		<label for="refund-1" class="acordeon-titulo" style="padding: 0 !important; border-radius: 50px; background-color: #4b00b5; cursor: auto !important;">
		    <div class="grid-x grid-padding-x">
		        <div class="large-2 small-3 cell centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1.29em;">ENVÍO</div>
		        <div class="large-6 medium-4 small-7">
		            <div class="w-100p" style="font-size: .9em;">Reembolsar</div>
		            <div class="grid-x" style="margin-bottom: 16px;">
		            	<div class="small-1 centr-centro-pag"><img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 25px;"></div>
		            	<div class="small-11"><input type="text" name="refundAmounts[-1]" id="refAm-1" onkeyup="checkLimitAmount('.$saldoShipping.', -1)" class="w-100p marg-0 displayBlock white-font" style="background-color: #551af4 !important;" value="'.number_format($saldoShipping, 0, ',', '.').'"></div>
		            </div>
		        </div>
		        <div class="small-1"></div>
		    </div>
		</label>'; echo minify_html(str_replace("'", "\'", $shippingConcept));
	} echo "';";

	#RECARGOS // INCORPORADO AL MONTO DE CADA ÍTEM EN EL REFUND ITEMS

	if ($ok == 0){ echo PHP_EOL."window.location.hash='#refund-p1'; alert('Selección inválida, por favor selecciona al menos 1 ítem válido para reembolso.');"; }
} elseif ($action == "proccessRefund2"){
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; $acid=accId_BP(@$_GET['bus'], @$_GET['bridge']);
	$r=getPedido(", estado, fulfillment_data, refund_log", false); $s=chequearParticipacion($v1, $r, $acid);
	$content=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING);
	$canBeShipped=getItemsEnviables($r); $maxAmounts=getOrderMaxAmounts($r);

	#GENERAR ARRAY, CALCULAR MONTO A REEMBOLSAR Y GENERAR CÓDIGO DE "AUTORIZACIÓN"
		$ok=0; $total=0; $banana=array(); $authCode=null;

		#SI EL ACCESO ES CLIENTE, VERIFICAR QUE EL REEMBOLSO ES DE TODO LO QUE PIDIÓ (Y QUE NO SE HAYAN GENERADO ENVÍOS). NO SE DEBEN AUTORIZAR REEMBOLSOS PARCIALES HECHOS POR EL CLIENTE.
		if ($s == false){ //si está con acceso cliente
			if ($r['estado'] != 1){ //los reembolsos solo se pueden efectuar si el pedido está con el estado "pagado", una vez procesado o con otro movimiento, solo el vendedor puede subir el reembolso
				exit(alert("El pedido cambió de estado, por lo que ya no es posible generar un reembolso completo. Contactate con el o los vendedores para solicitar un reembolso."));
			}

			if ($canBeShipped['type'] == "original"){ unset($canBeShipped['type']);

				foreach ($canBeShipped as $itK => $q){
					#VERIFICACIÓN DE SEGURIDAD
						if (!isset($content[$itK])){ continue; } $ok++;
						$maxAmount=$maxAmounts[$itK];

					#CHEQUEO DE VALORES
						$reembolsar=$maxAmount;
						$total+=$reembolsar;

					#ARRAY
						$monte[$itK]['foto']=imageSrcMaker($content[$itK]['cont']['itmType'], $content[$itK]['cont']['itmImag']);
						$monte[$itK]['nombre']=mb_strtoupper($content[$itK]['cont']['itmName']);
						$monte[$itK]['amount']=$reembolsar;
						if ($q > 0 && $q != "ok"){ //q de quantity
							$cantidad=$q;
							if (is_numeric($cantidad)){
								$monte[$itK]['cantidad']=$cantidad;
								$cc="/".$cantidad;
							}
						} else{ $cc=null; }

					#CÓDIGO DE "AUTORIZACIÓN"
						if ($ok == 1){ $coma=null; } else{ $coma=";"; }
						$authCode.=$coma.$itK."/".$reembolsar.$cc; //y otro guión para la divisa (versión futura)
				}

				#AGREGAR CONCEPTO DE ENVÍO
					#DEFINICIÓN DEL MONTO
						$reembolsar=getMaxShippingSaldo($r, $acid);
						$total+=$reembolsar;

					#ARRAY
						$monte[-1]['foto']=$assetsLink."images/shipping-fast.svg";
						$monte[-1]['nombre']="ENVÍO";
						$monte[-1]['amount']=$reembolsar;

					#CÓDIGO DE "AUTORIZACIÓN"
						$authCode.=";"."-1/".$reembolsar; //y otro guión para la divisa (versión futura)

			} else{ exit(alert("Lo sentimos, ya no es posible generar un reembolso del pedido. Contactate con el o los vendedores para solicitar un reembolso.")); }
		} else{ //si está con acceso vendedor
			foreach ($_POST['refundAmounts'] as $itmKey => $amountu){
				if ($itmKey == -1){ //envío
					#CHEQUEO DE VALORES
						$saldoShipping=getMaxShippingSaldo($r, $acid);
						$reembolsar=moneyFormat($amountu, 0);
						if ($reembolsar < 0){ $reembolsar=0; }
						elseif ($reembolsar > $saldoShipping){ $reembolsar=$saldoShipping; }

						$total+=$reembolsar;

					#ARRAY
						$monte[$itmKey]['foto']=$assetsLink."images/shipping-fast.svg";
						$monte[$itmKey]['nombre']="ENVÍO";
						$monte[$itmKey]['amount']=$reembolsar;
						$cc=null; //cantidad para el código de verificación
				} else{ //es un ítem
					$amount=$amountu['p']; //p de plata
					#VERIFICACIÓN DE SEGURIDAD
						if (!isset($content[$itmKey])){ continue; }
						if ($s == true){ if (@$content[$itmKey]['vend'] != $acid){ continue; } else{ $ok++; } }
						else{ $ok++; }
						$maxAmount=$maxAmounts[$itmKey];

					#CHEQUEO DE VALORES
						$reembolsar=moneyFormat($amount, 0);
						if ($reembolsar < 1){ $reembolsar=1; }
						elseif ($reembolsar > $maxAmount){ $reembolsar=$maxAmount; }

						$total+=$reembolsar;

					#ARRAY
						if (@$amountu['q'] > 0 && @$amountu['q'] != "ok"){ //q de quantity
							$cantidad=@$amountu['q'];
							if (is_numeric($cantidad)){
								if (isset($canBeShipped[$itmKey])){
									if ($cantidad > $canBeShipped[$itmKey]){ //si la cantidad escrita es mayor a la disponible, se usa el valor de la cantidad disponible
										$cantidad=$canBeShipped[$itmKey];
									}
									$monte[$itmKey]['cantidad']=$cantidad;
									$cc="/".$cantidad;
								} else{ continue; }
							}
						} else{ $cc=null; }
						$monte[$itmKey]['foto']=imageSrcMaker($content[$itmKey]['cont']['itmType'], $content[$itmKey]['cont']['itmImag']);
						$monte[$itmKey]['nombre']=mb_strtoupper($content[$itmKey]['cont']['itmName']);
						$monte[$itmKey]['amount']=$reembolsar;
				}

				#CÓDIGO DE "AUTORIZACIÓN"
					if ($ok == 1){ $coma=null; } else{ $coma=";"; }
					$authCode.=$coma.$itmKey."/".$reembolsar.$cc; //y otro guión para la divisa (versión futura)
			}
		}

	#GENERAR UI
		$nemo='<div style="border-radius: 50px; background: mediumvioletred; padding: 7px 16px;font-size: 1.65em; margin-bottom: 9px; font-family: Titillium-Bold; margin-top: 30px;" class="grid-x">
            <div class="large-6 medium-4 small-12 bold">TOTAL A REEMBOLSAR</div>
            <div class="large-6 medium-8 small-12 right-align">$'.number_format($total, 0, ',', '.').'</div>
        </div>';
        $cart=array(); require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/cartCore.php'; //declarar fc. itemGlosa
		foreach ($monte as $kikiris => $kiaga){
			if (isset($kiaga['cantidad']) && $kiaga['cantidad'] > 0){ $cant=' (x'.$kiaga['cantidad'].')'; } else{ $cant=null; }
			$content[$kikiris]['cont']['forReturn']=true; $nemo.='
	        <div class="grid-x" style="padding: 9px; background: darkviolet; margin: .5%; border-radius: 7px;font-size: 1.25em;">
	            <div class="large-1 small-2 centr-centro-pag" style="padding: 0 4px;"><img src="'.$kiaga['foto'].'" style="max-height: 70px; border-radius: 3px;"></div>
	            <div class="large-7 small-10" style="line-height: 20pt;">
	                <span class="displayBlock w-100p bold" style="font-size: 1.15em;">'.$kiaga['nombre'].$cant.'</span>
                    <ul class="marg-0 cursiva" style="list-style: none !important;">';
                    	if ($kikiris != -1){ $nemo.=itemGlosa($content[$kikiris]['cont']); }
                        $nemo.='
                    </ul>
	            </div>
	            <div class="large-4 small-12 right-align" style="line-height: 20pt;">Reembolsar
	                <span style="font-size: 1.19em;" class="w-100p displayBlock bold">$'.number_format($kiaga['amount'], 0, ',', '.').'</span>
	            </div>
	        </div>';
		}
        
        echo PHP_EOL."window.location.hash = '#refund-p3';";
        echo PHP_EOL.'document.getElementById("refundForm3-content").innerHTML=\''.minify_html(str_replace("'", "\'", $nemo))."';";
        echo PHP_EOL.'document.getElementById("authId").value="'.encode(base64_encode(encode(od())).base64_encode(encode($authCode)).base64_encode("illuminationILLUMINATION-ILLLUMINATIOOOOOOOON")).'"';
} elseif ($action == "proccessRefund3"){ //generar el envío del códiIdgo
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	#VERIFICAR CÓDIGO
		if (verifyRefundAuthCode($_POST['authId']) == false){ exit('
			alert("Ha ocurrido un error interno. Por favor intenta nuevamente.");'.
			PHP_EOL.'openRefundP1();');
		}

	#ENVIAR CÓDIGO DE VERIFICACIÓN SI ESTÁ OK
	$acid=accId_BP(@$_GET['bus'], @$_GET['bridge']);
	$r=getPedido(null, false); $s=chequearParticipacion($v1, $r, $acid);

	$code=random_int(11111111, 99999999);

	mysqli_query($accBD, "INSERT INTO temp_confirmation_codes (account, code, date) VALUES ('$acid', '$code', '$fecha_actual')");
	$authCode=mysqli_insert_id($accBD);

	$data['to']=$acid; $data['code']=$code;
	if (!sendmail(12, $data)){ echo'
		document.getElementById("sendCodeBtn").removeAttribute("disabled");'.PHP_EOL.'
		document.getElementById("codeSendingMsg").innerHTML="No hemos podido enviar el código. Por favor intentalo nuevamente.";'.PHP_EOL.'
		alert("No hemos podido enviar el código. Por favor intentalo nuevamente.");';

		mysqli_query($accBD, "DELETE FROM temp_confirmation_codes WHERE id='$id'"); exit();
	} else{ echo'
		document.getElementById("codeSendingMsg").innerHTML="Código de verificación enviado exitosamente al correo electrónico registrado.";'.PHP_EOL.'
		document.getElementById("verifCode").setAttribute("required", "1");'.PHP_EOL.'
		document.getElementById("authInput").value="'.urlencode(base64_encode(encode(encode(encode($authCode))))).'";'.PHP_EOL.'
		document.getElementById("refund3-codesp").setAttribute("style", "background: crimson; border-radius: 7px;");';
	}
} elseif ($action == "checkRefundCode" && !empty($_POST['verifCode']) && isset($_POST['auth'])){
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	#VERIFICAR CÓDIGO
		if (verifyRefundAuthCode($_POST['authId']) == false){ exit('
			alert("Ha ocurrido un error interno. Por favor intenta nuevamente.");'.
			PHP_EOL.'openRefundP1();');
		}

	#AGREGAR SOLICITUD DE DEVOLUCIÓN
	$acid=accId_BP(@$_GET['bus'], @$_GET['bridge']); $od=od();
	$r=getPedido(", estado, fulfillment_data, tracking_data, refund_log, autoconfirmation_list", false);
	$s=chequearParticipacion($v1, $r, $acid); $canBeShipped=getItemsEnviables($r);

	if ($s == false){
		if ($r['estado'] != 1){
			exit('document.getElementById("codeApprovalMsg").innerHTML="El pedido ya no es apto para reembolsos. Solicítalo a el o los vendedores.";');
		}
	}

	$id=mysqli_real_escape_string($alienBD, decode(decode(decode(base64_decode($_POST['auth'])))));

	if (!is_numeric($id)){ exit('document.getElementById("codeApprovalMsg").innerHTML="Error desconocido..";'); }

	$res=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT account, code, tries, date FROM temp_confirmation_codes WHERE id='$id'"));
	if (empty($res) OR $acid != @$res['account']){ exit('document.getElementById("codeApprovalMsg").innerHTML="Error desconocido...";'); }

	if (strtotime($res['date']) > strtotime($fecha_actual)){
		exit('document.getElementById("codeApprovalMsg").innerHTML="El código ingresado expiró. Solicita uno nuevo.";'.PHP_EOL.' document.getElementById("sendCodeBtn").removeAttribute("disabled");');
	}

	if ($res['code'] == $_POST['verifCode']){ echo'
		document.getElementById("codeApprovalMsg").innerHTML="PROCESANDO REEMBOLSO... Por favor espera un momento y <b><u>NO CIERRES LA PÁGINA</u></b> (esto podría tardar un momento).";'.PHP_EOL.'
		document.getElementById("confirmBtn").setAttribute("disabled", "");';

		#PROCESAR REEMBOLSO
			$refundCt=array(); $ok=0; $avatar=verifyRefundAuthCode($_POST['authId']); //print_r($avatar); exit();
			$content=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING); $cacheAmount=0;
			$maxAmounts=getOrderMaxAmounts($r);
			foreach ($avatar as $agua => $data){
				$itmKey=$data['itemKey']; $amount=$data['monto']; $cantidad=$data['cantidad'];

				#VERIFICACIÓN DE SEGURIDAD
					if ($itmKey != -1){ //-1 es el envío
						if (!isset($content[$itmKey])){ continue; }
						if ($s == true){ if (@$content[$itmKey]['vend'] != $acid){ continue; } }

						$maxAmount=$maxAmounts[$itmKey];
					}

				#CHEQUEO DE VALORES
					if ($itmKey == -1){
						$reembolsar=getMaxShippingSaldo($r, $acid);
					} else{
						$reembolsar=moneyFormat($amount, 0);
						if ($reembolsar < 1){ $reembolsar=1; }
						elseif ($reembolsar > $maxAmount){ $reembolsar=$maxAmount; }

						#HACER VERIFICACIÓN DE CANTIDADES (AUNQUE ESTÉ ENCRIPTADO, ES MEJOR HACER DE NUEVO LA VERIFICACIÓN)
						if ($itmKey != -1){
							if (@$cantidad > 0 && @$cantidad != "ok"){
								if (is_numeric($cantidad)){
									if (isset($canBeShipped[$itmKey])){ $refundCt[$itmKey]['ct']=$cantidad; }
									else{ continue; }
								}
							} else{ $cc=null; }
						}
					}

				#ARRAY
					$refundCt[$itmKey]['am']=$reembolsar;
					$cacheAmount+=$reembolsar;
			} //print_r($refundCt); exit();

			if ($cacheAmount <= 0){ exit('alert("Lo sentimos, el monto a reembolsar debe ser mayor a 0.");'.PHP_EOL."window.location.href='#';"); }

			$refund_content=mysqli_real_escape_string($ordersBD, json_encode($refundCt)); $order_id=od();
			$mySs=getAccountId(); //el content de los refund request queda de respaldo (el usable es el que está en el refund_log del pedido)

			$ordersBD->autocommit(false);
			mysqli_query($ordersBD, "INSERT INTO refund_requests (order_id, content, requester, auth_by, fecha_submit) VALUES ('$order_id', '$refund_content', '$acid', '$mySs', '$fecha_actual')");
			$refundRqId=mysqli_insert_id($ordersBD);


			#REFUND LOG
			if ($s == true){ $ss=$acid; } else{ $ss=$s; }
			$refundInfo=json_decode($r['refund_log'], true, 512, JSON_BIGINT_AS_STRING);
			$refundInfo[$refundRqId]['s']=$ss;
			$refundInfo[$refundRqId]['am']=$cacheAmount;
			$refundInfo[$refundRqId]['fc']=$fecha_actual;
			$refundInfo[$refundRqId]['ct']=$refundCt;
			$refundInfo=mysqli_real_escape_string($ordersBD, json_encode($refundInfo));

			#ESTADO GLOBAL DEL PEDIDO
			if ($s == false){ $estado=5; } //anulado (completamente)
			else{
				#CONTAR MONTO DISPONIBLE DEL PEDIDO
				$monto_disp=orderDispAmount($r);

				#DETERMINAR EL ESTADO DEL PEDIDO
				if ($monto_disp == $cacheAmount) { //si el reembolso es por el total del pedido
					$estado=5; //anulado completamente
				} else{ $estado=$r['estado']; } //anulado parcialmente (4). Ahora es el mismo último estado del pedido, ya que el estado 4 fue dado de baja para evitar problemas lógicos (la verificación de que el estado actual es válido para devolución está arriba)
			}

			#ESTADO DE LOS ÍTEMS
			$autoconfList=json_decode($r['autoconfirmation_list'], true, 512, JSON_BIGINT_AS_STRING);
			$newTracking=json_decode($r['tracking_data'], true, 512, JSON_BIGINT_AS_STRING);
			$moneyMax=getOrderMaxAmounts($r); if ($s == true){ $lv=0; } else{ $lv=-1; }
			#######################################################################################
			##### SI EL REEMBOLSO LO HACE EL CLIENTE, INCLUIR AUTOMÁTICAMENTE TODOS LOS ÍTEMS #####
			#######################################################################################

			$me=getAccountId();
			if ($s == true){ //reembolso hecho por el vendedor
				#RECORRER EL REFUND CONTENT
					foreach ($refundCt as $itmKey => $infArr){
						if ($itmKey == -1){ continue; } //saltar el concepto de envío

						#COMPILAR DATOS PARA EMAIL AL VENDEDOR
							$vend=$content[$itmKey];
							$mailSellers[]=$vend;

						#SI EL MONTO ES EL MISMO DISPONIBLE, ES UNA ANULACIÓN
						if ($infArr['am'] == $moneyMax[$itmKey]){
							#ORDENAR CAMBIO DE ESTADO A -1 (ÍTEM ANULADO)
								if (!empty(@$newTracking[$itmKey])){
									$newTK=array_key_last($newTracking[$itmKey])+1;
								} else{ $newTK=1; }

								$newTracking[$itmKey][$newTK]['st']=-1; //estado: anulado
								$newTracking[$itmKey][$newTK]['cm']=null;
								$newTracking[$itmKey][$newTK]['dt']=$fecha_actual;
								$newTracking[$itmKey][$newTK]['ua']=$me;
								$newTracking[$itmKey][$newTK]['lv']=$lv;

							#RECTIFICAR LA LISTA DE AUTOCONFIRMACIÓN
								unset($autoconfList[$itmKey]); //ELIMINAR DE LA LISTA DE AUTOOCONFIRMACIÓN
						}
					}
			} else{ //reembolso hecho por el cliente (Anulación)
				foreach ($content as $itmKey => $banana){
					#COMPILAR DATOS PARA EMAIL AL VENDEDOR
						$vend=$content[$itmKey];
						$mailSellers[]=$vend;

					#ORDENAR CAMBIO DE ESTADO A -1 (ÍTEM ANULADO)
						if (!empty(@$newTracking[$itmKey])){
							$newTK=array_key_last($newTracking[$itmKey])+1;
						} else{ $newTK=1; }

						$newTracking[$itmKey][$newTK]['st']=-1; //estado: anulado
						$newTracking[$itmKey][$newTK]['cm']=null;
						$newTracking[$itmKey][$newTK]['dt']=$fecha_actual;
						$newTracking[$itmKey][$newTK]['ua']=$me;
						$newTracking[$itmKey][$newTK]['lv']=$lv;

					#RECTIFICAR LA LISTA DE AUTOCONFIRMACIÓN
						unset($autoconfList[$itmKey]); //ELIMINAR DE LA LISTA DE AUTOOCONFIRMACIÓN

					#################################################################################
					#### AQUÍ ALGO QUE PONGA AL REFUNDCT COMO EL PEDIDO ORIGINAL (POR SI ACASO) #####
					#################################################################################
				}
			}

			$newTracking=mysqli_real_escape_string($ordersBD, json_encode($newTracking));
			$autoconfList=mysqli_real_escape_string($ordersBD, json_encode($autoconfList));


			#ACTUALIZAR PEDIDO
			mysqli_query($ordersBD, "UPDATE pedidos SET estado='$estado', tracking_data='$newTracking', refund_log='$refundInfo', autoconfirmation_list='$autoconfList' WHERE order_id='$od'");

			if (mysqli_commit($ordersBD)){
				$saveOk=true;

				##########################################################################################
				##### AL DARSE POR COMPLETADO EL PEDIDO, SE GENERARÁN LAS ORDENES DE ABONO EN BASE A #####
				#####        LOS REEMBOLSOS, CARGOS ADICIONALES, ETC. HECHOS POR CADA VENDEDOR       #####
				##########################################################################################
				
				//COMENTARIOS SIGUIENTES NO TIENEN VALIDEZ:
				#SOLICITAR MODIFICACIÓN DE MOVIMIENTOS DE ABONOS A LOS VENDEDORES
					#VERIFICAR ABONOS
					#SI LOS MOVIMIENTOS YA FUERON APROBADOS, GENERAR UN CARGO A CADA VENDEDOR CON EL MONTO ANULADO
					#SI EL MOVIMIENTO AÚN ESTÁ PENDIENTE, GENERAR UN CARGO ENLAZADO PENDIENTE DE AUTORIZACIÓN (CUANDO SE CONFIRME LA ENTREGA Y SE LIBEREN LOS FONDOS, EL CARGO ENLAZADO SE AUTORIZARÁ AL MISMO TIEMPO)
					#SI EL REEMBOLSO ES POR EL MONTO COMPLETO, AUTORIZAR MOVIMIENTOS
					#DEVOLVER RESULTADO DE LA OPERACIÓN

				#SI LA MODIFICACIÓN FUE EXITOSA, SAVEOK SIGUE SIENDO TRUE, SI OCURRIÓ ALGÚN ERROR, HACER ROLLBACK DEL COMMIT Y SAVEOK=FALSE
			} $ordersBD->autocommit(true);
			if ($s == true){ $mailCod=10; $myCod=11; } else{ $mailCod=11; $myCod=10; }

		#ENVIAR CORREOS Y MOSTRAR RESULTADOS
		if ($refundRqId > 0 && isset($saveOk)){
			echo PHP_EOL; $data['refund']=$refundCt; $data['rqCont']=$content;
			$data['id']=$od; $data['amount']=$cacheAmount; $data['refundId']=$refundRqId;

			if ($s == true){ //vendedor
				#ENVIAR RESPALDO DEL REEMBOLSO AL VENDEDOR
				$data['to']=$acid; sendmail(10, $data);

				#ENVIAR NOTIFICACIÓN DEL REEMBOLSO AL CLIENTE
				$data['g']=$acid; $data['to']=$r['customer'];
				sendmail(11.1, $data);

				#MOSTRAR MENSAJE AL VENDEDOR DE QUE LA SOLICITUD FUE EXITOSA
				echo'document.getElementById("successRefund-Msg").innerHTML="<b>Tu parte ya está lista.</b><br><br>Para finalizar el reembolso, el cliente deberá elegir como quiere recibirlo. Le hemos enviado un correo electrónico con las instrucciones.<br> De no indicar su selección dentro de las siguientes 72 horas, el reembolso será efectuado al medio de pago original.";';
			} else{ //comprador
				#ENVIAR RESPALDO DEL REEMBOLSO AL CLIENTE
				$data['to']=$acid; sendmail(11, $data);

				#ENVIAR NOTIFICACIÓN DEL REEMBOLSO A CADA VENDEDOR
				foreach ($mailSellers as $key => $sl){
					$data['to']=$sl; $data['seller']=$sl; //seller hace visible solo los ítems de ese vendedor
					sendmail(10.1, $data);
				}

				#MOSTRAR MENSAJE AL VENDEDOR DE QUE LA SOLICITUD FUE EXITOSA
				$ref_gui=true; require "refund-gui.php"; unset($ref_gui); //comparte la interfaz con el #refund-options
				echo'document.getElementById("successRefund-Msg").innerHTML=\''.ref_gui().'\';';
			}
			echo PHP_EOL.'window.location.hash = "#refund-success";';

			mysqli_query($accBD, "DELETE FROM temp_confirmation_codes WHERE id='$id'");
		} else{ echo'
			document.getElementById("confirmBtn").removeAttribute("disabled");'.PHP_EOL.'
			alert("Ha ocurrido un error al solicitar el reembolso, por favor intentalo nuevamente.");';
		}
	} else{
		$tries=$res['tries']+1;
		if ($tries == 3){
			mysqli_query($accBD, "DELETE FROM temp_confirmation_codes WHERE id='$id'"); echo'

			document.getElementById("sendCodeBtn").removeAttribute("disabled");'.PHP_EOL.'
			document.getElementById("confirmBtn").removeAttribute("disabled");'.PHP_EOL.'
			alert("Has excedido el número máximo de intentos fallidos, por favor solicita un nuevo código.");';
		} else{
			mysqli_query($accBD, "UPDATE temp_confirmation_codes SET tries='$tries' WHERE id='$id'");
			$leftTries=3-$tries; echo'
			
			document.getElementById("sendCodeBtn").removeAttribute("disabled");'.PHP_EOL.'
			document.getElementById("confirmBtn").removeAttribute("disabled");'.PHP_EOL.'
			alert("El código ingresado es incorrecto. '.$leftTries.' intentos restantes.");';
		}
	}
} elseif ($action == "confirmRefundWay" && !empty($_POST['refundConform']) && !empty($_POST['refundId'])){
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	$acid=accId_BP(@$_GET['bus'], @$_GET['bridge']); $od=od();
	$r=getPedido(", refund_log", false);
	$s=chequearParticipacion($v1, $r, $acid); if ($s == true){ exit($kill); } //bloquear vendedores
	$acid=mysqli_real_escape_string($ordersBD, htmlspecialchars($acid));

	//Chequear que el reembolso corresponde al cliente
	$refundId=mysqli_real_escape_string($ordersBD, htmlspecialchars($_POST['refundId']));
	$g=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT estado FROM refund_requests WHERE rid='$refundId' AND requester='$acid'"));
	if (empty($g)){ exit($kill); }

	//Chequear que el reembolso aparezca en el pedido
		$refundInfo=json_decode($r['refund_log'], true, 512, JSON_BIGINT_AS_STRING);
		if (!isset($refundInfo[$refundId])){ exit($kill); }
		function updateCachePedido($st){
			global $r, $refundId, $refundInfo, $od, $ordersBD;

			$refundInfo[$refundId]['st']=$st;
			$refundInfo=mysqli_real_escape_string($ordersBD, json_encode($refundInfo));
			mysqli_query($ordersBD, "UPDATE pedidos SET refund_log='$refundInfo' WHERE order_id='$od'");
		}

	//Chequear que el reembolso siga como "ingresado"
	if ($g['estado'] != 0){
		//actualizar el caché del estado del reembolso en el registro del pedido
		updateCachePedido($g['estado']);

		//salir
		exit(PHP_EOL.'alert("Lo sentimos, el reembolso ya está en proceso y no se puede modificar."); window.history.back(1); </script>');
	}

	//verificar que el nuevo estado sea válido
	if (is_numeric($_POST['refundConform']) && ($_POST['refundConform'] == 1 OR $_POST['refundConform'] == 2) && is_numeric($_POST['refundId'])){
		//actualizar estado del reembolso y finalizar
		$newEstado=mysqli_real_escape_string($ordersBD, htmlspecialchars($_POST['refundConform']));
		
		if (mysqli_query($ordersBD, "UPDATE refund_requests SET estado='$newEstado' WHERE rid='$refundId' AND requester='$acid'")){
			//actualizar el caché del estado del reembolso en el registro del pedido
			updateCachePedido(1);

			//salir
			exit(PHP_EOL.'alert("¡Listo!, hemos confirmado el medio del reembolso exitosamente 👌."); window.location.href="#"; window.location.href=""; </script>');
		} else{
			exit(PHP_EOL.'alert("Lo sentimos, ha ocurrido un error al intentar confirmar el medio de reembolso 😭. Por favor intenta nuevamente más tarde."); window.history.back(1); </script>');
		}
	} else{
		exit($kill);
	}

	//mysqli_query($ordersBD, "INSERT INTO refund_requests (order_id, content, requester, auth_by, fecha_submit) VALUES ('$order_id', '$refund_content', '$acid', '$mySs', '$fecha_actual')");
} elseif ($action == "proccessShippingC-1"){
	#VERIFICACIÓN
	if (!isset($_POST['bulk']) OR empty($_POST['bulk'])){ exit($kill); }
	else{ require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; }

	$ct=array(); $acid=accId_BP(@$_GET['bus'], @$_GET['bridge']);
	foreach ($_POST['bulk'] as $bulkId => $data){
		if (!is_numeric($bulkId)){ exit($kill); }
		#CHEQUEAR QUE SE HAYA COMPLETADO LA INFORMACIÓN DE ORIGEN Y DESTINO
			$orig=$data['origen']; $dest=$data['destino'];

			if ($orig['dir'] === 0 OR empty($orig['dir'])){ $emptyDir=true; }
			elseif ($orig['dir'] === -1){
				if (empty($orig['direccion']) OR empty($orig['dirZone'])){
					$emptyDir=true;
				}
			}

			if (empty($orig['remitente']) OR empty($orig['telefono']) OR isset($emptyDir) OR empty($orig['rut'])){ exit('alert("Debes completar la información de origen de todos los paquetes para continuar."); window.history.back(1);'); }

			if (empty($dest['destinatario']) OR empty($dest['telefono']) OR empty($dest['direccion']) OR empty($dest['dirZone'])){ exit('alert("Debes completar la información de destino de todos los paquetes para continuar."); window.history.back(1);'); }

		#CHEQUEAR QUE SE HAYA SELECCIONADO TRANSPORTISTA
			if (is_numeric($data['transportista']['type']) && $data['transportista']['type'] >= 1 && $data['transportista']['type'] <= 4){ //verificar que el tipo de transportista sea una selección válida
				error_reporting(0);
				if ($data['transportista']['id'] == 0){  } //se cambia al que esté por defecto (según medio de entrega)
				elseif ($data['transportista']['id'] == -1 OR !is_numeric(decode($data['transportista']['id']))){ exit('alert("Selecciona un transportista para el bulto '.$bulkId.'."); window.history.back(1);'); }
			} else{
				exit('alert("Selecciona un medio de entrega válido para el bulto '.$bulkId.'."); window.history.back(1);');
			}

		#REAGRUPAR BULTOS POR TRANSPORTISTA
			$idTransp=decode($data['transportista']['id']);
			if (isset($ct[$idTransp]['bultos'])){ $idBulto=array_key_last($ct[$idTransp]['bultos'])+1; }
			else{ $idBulto=1; }

			////// OBTENER DATOS DE LA DIRECCIÓN SELECCIONADA SI APLICA (ORIGEN) //////
			if ($orig['dir'] != -1){
				$adrId=mysqli_real_escape_string($accBD, htmlspecialchars(decode($orig['dir'])));
				if ($adrId > 0){
					$gAdr = mysqli_fetch_assoc(mysqli_query($accBD, "SELECT zona, direccion, cod_postal FROM acc_address WHERE adr_id='$adrId' AND account='$acid'"));
					if (!empty($gAdr)){
						$data['origen']['direccion']=$gAdr['direccion'];
						$data['origen']['dirZone']=$gAdr['zona'];
						$data['origen']['codPostal']=$gAdr['cod_postal'];
					} else{ exit($kill); }
				} else{ exit($kill); }
			}
			///////////////////////////////////////////////////////////////////////////
			$ct[$idTransp]['type']=$data['transportista']['type'];
			$ct[$idTransp]['bultos'][$idBulto]['origen']=$data['origen'];
			$ct[$idTransp]['bultos'][$idBulto]['destino']=$data['destino'];
			$ct[$idTransp]['bultos'][$idBulto]['sizes']=$data['config'];
			$ct[$idTransp]['bultos'][$idBulto]['descripcion']=$data['descripcion'];
			$ct[$idTransp]['bultos'][$idBulto]['avaluo']=$data['avaluo'];
			$ct[$idTransp]['bultos'][$idBulto]['comentarios']=$data['comentarios'];

			foreach ($data['selections'] as $orderId => $selections){ $orders[$orderId]=true;
				foreach ($selections as $itemKey => $specs){
					#CHEQUEAR QUE EL ÍTEM REALMENTE HAYA SIDO SELECCIONADO
						if (!isset($specs['itemNum'])){ continue; }

					#CHEQUEAR QUE NO SE INCLUYA COMO SELECCIONADO EL MISMO ÍTEM EN DISTINTOS BULTOS
						if (!isset($gotItem[$itemKey])){
							$gotItem[$itemKey]=true; $okThis=true;
						} else{
							continue; //en vez de alertar, solo omitirlo y no agregarlo de nuevo a otro bulto
						}

					#REAGRUPAR ÍTEMS
						$ct[$idTransp]['bultos'][$idBulto]['content'][$orderId][$itemKey]['me']=$itemKey;
						if (isset($specs['cantidad'])){
							if ($specs['cantidad'] > 0){ //solo coteja que no sea menor a 0 (coherencia). La verificación de cantidad máxima se hace más abajo (validez)
								$ct[$idTransp]['bultos'][$idBulto]['content'][$orderId][$itemKey]['cantidad']=$specs['cantidad'];
							} else{
								unset($ct[$idTransp]['bultos'][$idBulto]['content'][$orderId][$itemKey]);
								continue;
							}
						}
				}
			}

			if (!isset($okThis)){ unset($ct[$idTransp]['bultos'][$idBulto]); }
			unset($okThis);
	}

	#COMPILAR ÍTEMS QUE EL VENDEDOR PUEDE ENVIAR (LOS QUE AÚN NO GENERA REQUERIMIENTOS DESPACHOS) Y CALCULAR PRESUPUESTO
		if (!isset($orders) OR empty($orders)){ exit($kill); }
		$originalId=$_GET['id']; $presupuestos=array(); $presupuestoTotal=0;

		foreach ($orders as $oId => $ok){
			#OBTENER LISTA DE LOS SHIPPING REQUEST DE ESTE PEDIDO (el script se para si el cliente no participa del pedido)
				$_GET['id']=$oId; if (isset($_GET['xd'])){ $xfm=", fact_data, extra_fees, fulfillment_data, tracking_data, autoconfirmation_list"; } else{ $xfm=null; }
				if (!isset($r[$oId])){ $r[$oId]=getPedido(", fulfillment_data, refund_log".$xfm, false); }
				$s=chequearParticipacion($v1, $r[$oId], $acid);

			#Recorrer array y marcar ítems que pueden ser enviados (y en qué cantidad)
				$ok2ship[$oId]=getItemsEnviables($r[$oId]);

			#CALCULAR EL PRESUPUESTO DE ENVÍO DISPONIBLE DE ESTE VENDEDOR EN CADA UNO DE LOS PEDIDOS INVOLUCRADOS
				if (!empty($ok2ship[$oId])){
					$thisPresupuesto=getMaxShippingSaldo($r[$oId], $acid);
					$presupuestoTotal+=$thisPresupuesto; $presupuestos[$oId]=$thisPresupuesto;
				}
		}

	#CHEQUEAR QUE TODOS LOS TRANSPORTISTAS DEL ARRAY TENGAN AL MENOS UN BULTO (Y QUE TENGA ÍTEMS VÁLIDOS CONTENIDOS)
	foreach ($ct as $idTransp => $cont){
		if (empty($cont['bultos'])){ unset($ct[$idTransp]); continue; } //verifica que no venga vacío
		foreach ($cont['bultos'] as $idBulto => $dat){ $itemsB=0;
			foreach ($dat['content'] as $orderId => $ctt){
				foreach ($ctt as $itemKey => $det){
					//$sentenciado=$ct[$idTransp]['bultos'][$idBulto]['content'][$orderId][$itemKey];
					#CHEQUEAR QUE EL ÍTEM ESTÉ EN LOS DISPONBILES PARA ENVIAR DEL VENDEDOR
						if (!isset($ok2ship[$orderId][$itemKey])){
							unset($ct[$idTransp]['bultos'][$idBulto]['content'][$orderId][$itemKey]);
							continue; }

					#CHEQUEAR QUE LA CANTIDAD A ENVIAR NO EXCEDA LA DISPONIBLE PARA ENVIAR
					//deshabilitado ya que el vendedor puede (con advertencias) enviar más de lo vendido
						if (isset($det['cantidad'])){
							$cantidad=$det['cantidad'];
							if ($cantidad > $ok2ship[$orderId][$itemKey]){ //el array almacena la cantidad máxima
								$selection=1;
								//unset($ct[$idTransp]['bultos'][$idBulto]['content'][$orderId][$itemKey]); continue;
								//no se bloquea al exceder la cantidad
							}
						}

					#AVISARLE AL CHEQUEADOR DE VALIDEZ QUE HAY UN ÍTEM PARA ESTE BULTO
						$itemsB++;
				}
			}

			if ($itemsB == 0){ exit('alert("Selecciona al menos un ítem para el bulto '.$idBulto.'."); window.history.back(1);'); }
		}
		if (empty($cont['bultos'])){ unset($ct[$idTransp]); continue; } //verifica que tras los pasar los filtros anteriores, haya al menos un bulto válido para este transportista
	}

	if (empty($ct)){
		exit('alert("Selecciona al menos un ítem a enviar para generar un envío."); window.history.back(1);');
	}

	#CONSULTAR LOS TRANSPORTISTAS
		foreach ($ct as $idTransportista => $rqData){
			$fIdT=mysqli_real_escape_string($alienBD, $idTransportista); //el valor venía codificado (se desencriptó más arriba)... desinfección por seguridad

			#OBTENER LA OFERTA DEL TRANSPORTISTA
			if ($rqData['type'] == 1){ //WALK SHIPPING
				$gt[$fIdT]=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT nname, limits, tarifas FROM shipping_services WHERE sird='$fIdT' AND acc_owner='0'"));

			} elseif ($rqData['type'] == 2){ //WALK DELIVERY
				$gt[$fIdT]=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT zona, tarifa FROM walk_delivery WHERE profile_id='$fIdT'"));

			} elseif ($rqData['type'] == 3){ //MIS MEDIOS DE DESPACHO
				#FIX DEL 0:
					if ($fIdT == 0){ //el id 0 es indicador que el medio (id) como tal no está en "mis medios de despacho", es decir, la configuración es correcta, pero el medio seleccionado corresponde al que el vendedor configura directamente en el gui de servicio/producto a medida.
						$gt[$fIdT]['nname']="Delivery del vendedor";
						continue; //(la tarifa está almacenada en el shipping info del pedido | se omiten los limits ya que eso ya se había calculado)
					}
				#FIN DEL FIX
					else{ //por si acaso el continue no hace caso, jaja
						$gt[$fIdT]=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT nname, limits, tarifas FROM shipping_services WHERE sird='$fIdT' AND acc_owner='$acid'"));
					}

			} elseif ($rqData['type'] == 4){ //MEDIOS DE TRANSPORTE DE TERCEROS
				$gt[$fIdT]=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT nname, pub_use, limits, tarifas, acc_owner FROM shipping_services WHERE sird='$fIdT'")); //el acc_owner es para uso referencial al generar la orden de transporte

			} else{
				alert("El tipo de transportista seleccionado es inválido, por favor ingresa nuevamente la información.");
			}

			#VERIFICAR QUE TODO ESTÉ BIEN, SINO CAMBIAR EL TRANSPORTISTA
			if (empty($gt[$fIdT])){ //realizar el cambio
				if ($rqData['type'] == 2){ //cambiarlo por otro repartidor
					unset($gt[$fIdT]); $changes[$fIdT]=2; //2=cambio de repartidor
					$z=mysqli_real_escape_string($alienBD, $orig['dirZone']);

					//DEJAR EL MÁS BARATO POR DEFECTO
					$gt[$fIdT]=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT zona, tarifa FROM walk_delivery WHERE zona='$z' ORDER BY tarifa ASC LIMIT 1"));

					//SI NO HAY NADIE EN ESA ZONA, MARCAR PARA INFORMAR AL VENDEDOR
					if (empty($gt[$fIdT])){
						$changes[$fIdT]=3; //no hay repartidores conectados en la zona
						if (!isset($zonas[$fIdT])){ $zonas[$fIdT]=getZoneNameById($z); }
					} else{
						$gt[$fIdT]['nname']=directProfileName($fIdT)." (Walk Delivery)";
					}
					//alert("Lo sentimos, ahora mismo no hay repartidores Walk Delivery conectados en ");
				} else{ //cambiarlo por walk shipping estándar
					unset($gt[$fIdT]); $changes[$fIdT]=1; //1=cambio a walk shipping

					$gt[$fIdT]=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT nname, limits, tarifas FROM shipping_services WHERE acc_owner='$acid' LIMIT 1")); //sird=1
					//$gt[$fIdT]['nname']="Walk Shipping Estándar";

					if (empty($gt[$fIdT])){
						exit("window.history.back(1); alert('Lo sentimos, ha ocurrido un error interno, por favor intenta nuevamente más tarde.".'\n\n'."Si el error persiste, intenta reiniciar la página y elegir nuevamente el/los transportistas.');");
					}
				}
			} else{ //consultar el nombre del repartidor
				if ($rqData['type'] == 2){
					$gt[$fIdT]['nname']=directProfileName($fIdT)." (Walk Delivery)";
				}
			}
		}


	#VERIFICAR SI LA SELECCIÓN ES LA DEFAULT O PERSONALIZADA
		//Verificar si hay más de 1 pedido en el pedido
		if (!isset($selection)){
			$pedidosAnidados=count($ok2ship);
			if ($pedidosAnidados > 1){ $selection=1; } //custom
			else{ $selection=0; } //default
		}

		//Verificar que los ítems del pedido sean "originales" (no han habido reembolsos ni envíos previos)
		if ($selection == 0){
			$order=array_key_last($ok2ship);
			if ($ok2ship[$order]['type'] != "original"){ //si el contenido no es el original
				$selection=1; //custom
			} else{ //chequear que los ítems estén incluidos en la lista y coincidan con el transporista seleccionado
				foreach ($ct as $idTransportista => $cont){
					$fulfillType=$cont['type']; //rt, wd, ws, etc. en formato número
	                if ($fulfillType == 2){ $fulfillType="wd"; }
	                elseif ($fulfillType == 1){ $fulfillType="ws"; }
	                elseif ($fulfillType == 3){ $fulfillType="ss"; }
	                elseif ($fulfillType == 3){ $fulfillType="delivery"; } //MEDIO DE ENTRGA DELIVERY POR EL VENDEDOR (SERVICIOS) \ DATO: LA SOBREESCRITURA DE LA VARIABLE ESTÁ COMO DATO
	                elseif ($fulfillType == 4){ $fulfillType="ts"; }
	                else{ $fulfillType="ac"; } //este no tiene cabida aquí porque no era envío por defecto, sin embargo, es bueno tenerlo definido por si acaso para evitar errores.

					foreach ($cont['bultos'] as $idBulto => $dat){
						$origen=$dat['origen']; $destino=$dat['destino'];
						$origZ=$origen['dirZone']; $destZ=$destino['dirZone'];

						foreach ($dat['content'] as $orderId => $ctt){

							foreach ($ctt as $itemKey => $det){
								$orderCT=json_decode($r[$orderId]['content'], true, 512, JSON_BIGINT_AS_STRING);

								//DETERMINAR NÚMERO DE VENDEDOR DEL ÍTEM
								$thisVendedor=$orderCT[$itemKey]['vend'];

								//BUSCAR ÍTEM EN EL MAPA DE ENVÍO Y DETERMINAR SI EL ÍTEM COINCIDE CON EL MEDIO DE ENVÍO ORIGINAL O ES DIFERENTE
				               foreach ($orderCT['shipping'][$thisVendedor] as $shipWay => $bananas){
				                  foreach ($bananas as $shipId => $infer){
                                	foreach ($infer as $origenAdrId => $infur){
	                                    foreach ($infur as $destAdrId => $inff){
							                //VERIFICAR QUE AQUÍ ESTÁ EL ÍTEM, SINO SALTAR
							                  	$got=false;
							                  	foreach ($inff['items'] as $subKey => $subThisITK){
							                    		if ($subThisITK == $itemKey){
							                    			$got=true; break;
							                    		}
							                  	} if ($got == false){ continue; }

							                //DETERMINAR COINCIDENCIAS //alert($fulfillType." - ".$shipWay." - ".$idTransportista." - ".$shipId);
												if ($fulfillType == $shipWay && $idTransportista == $shipId){
												  	//la selección es la original
												  	//verificar que las zonas de origen-destino sean las mismas
												  	$tempTCT=$orderCT[$itemKey]['cont'];
												  	$fromData=$inff['addressFr']; $toData=$inff['address']; //acceden al key shipping ($orderCT) mediante este bucle

												  	#ORIGEN
												      	if (!empty(@$tempTCT['zshipFr'])){
												      		if ($tempTCT['zshipFr'] != $origZ){
												      			$selection=true; break 6;
												      		}

												      		#VERIFICAR QUE LA DIRECCIÓN DE ORIGEN NO HAYA VARIADO
												      		if ($origen['direccion'] !== $fromData['direccion']){ //origen es lo enviado del formulario, $fromData es la info almacenada del pedido
												      			$selection=true; break 6;
												      		}
												      	}

												      #DESTINO
												      	if (!empty(@$tempTCT['zshipTo'])){
												      		if ($tempTCT['zshipTo'] != $destZ){
												      			$selection=true; break 6;
												      		}

												      		if ($destino['direccion'] !== $toData['direccion']){
												      			$selection=true; break 6;
												      		}
												      	}
												  	//$zonaTo=@$f['zshipTo']; $zonaFrom=@$f['zshipFr'];
												} else{
													$selection=true; //la selección es personalizada
													break 6; //romper bucles de verificación (con 1 que sea diferente basta para la verificación)
												}
							                      //reemplacé @$inff['inf0']['type'] por $shipWay, al parecer la primera no existe o no siempre viene (??)
							            }
							        }
					            }
				            }
				        }

			            }
			        }
			    }
			}
		}

	#AGRUPAR BULTOS POR TRANSPORTISTA - ORIGEN - DESTINO - REMITENTE - DESTINATARIO
		$shipGroup=array();

		foreach ($ct as $idTransp => $cont){
	      foreach ($cont['bultos'] as $idBulto => $dat){
	      	$origen=$dat['origen']; $destino=$dat['destino'];

	      	$origDir=mb_strtoupper(trim($origen['direccion'])); $origZ=$origen['dirZone'];
	      	$destDir=mb_strtoupper(trim($destino['direccion'])); $destZ=$destino['dirZone'];
	      	
	      	$origNm=mb_strtoupper(trim($origen['remitente']));
	      	$destNm=mb_strtoupper(trim($destino['destinatario']));

	      	$shipGroup[$idTransp][$origZ."-".$destZ][$origDir."-".$destDir][$origNm."-".$destNm][]=$idBulto;
	      }
	   }


	#OBTENER TARIFAS
		$totalCotizaciones=0; $cotDetail=array();

		#SI ES PREDETERMINADA
		if ($selection == 0){
			#USAR LOS VALORES ALMACENADOS
			$orderCT=json_decode($r[$order]['content'], true, 512, JSON_BIGINT_AS_STRING);

			foreach ($ct as $idTransportista => $ctt){
				//if algo //(???)
				$ct[$idTransportista]['total']=0;

				#DEFINIR EL SHIPWAY A BUSCAR
		            if ($ctt['type'] == 2){ $shpW="wd"; }
		            elseif ($ctt['type'] == 1){ $shpW="ws"; }
		            elseif ($ctt['type'] == 3){ $shpW="ss"; }
		            elseif ($ctt['type'] == 3){ $shpW="delivery"; }
		            else{ $shpW="ts"; }

				#OBTENER LOS VALORES PARA ESTE TRANSPORTISTA
					foreach ($orderCT['shipping'][$acid] as $shipWay => $data){
						if ($shipWay != $shpW){ continue; }

						#INICIO DEL BUCLE
							foreach ($data as $shipId => $infer){
								if ($shipId != $idTransportista){ continue; }

		                  		foreach ($infer as $origenAdrId => $infur){
		                     		foreach ($infur as $destAdrId => $info){ $nEnvio++;
										$ct[$idTransportista]['total']+=@$info['inf0']['price'];
										$totalCotizaciones+=@$info['inf0']['price'];
										$cotDetail[$idTransp][$nEnvio]=@$info['inf0']['price'];
									}
								}
							}
						#FIN DEL BUCLE
					}

			}
		}

		#SI ES PERSONALIZADA
		if ($selection == 1){
			###########################################
			##### COTIZAR ENVÍOS SEGÚN LOS BULTOS #####
			###########################################

			#### SI EJ. EL REPARTIDOR TIENE QUE IR A DOS DIRECCIONES DIFERENTES, POR LÓGICA EL VALOR DEL TRANSPORTE ES POR ESOS DOS TRANSPORTES, NO 1
			foreach ($shipGroup as $idTransp => $f1) { //foreach copiado de líneas 1285 apróx. en adelante, cuando se ingresan las ordenes de transporte

				foreach ($f1 as $origenDestinoZonas => $f2) {
					foreach ($f2 as $origenDestinoDirs => $f3) {
						foreach ($f3 as $names => $shipCt) { $nEnvio++; $bulkCounter=0;
							$rqData=$ct[$idTransp]; $idTransportista=$idTransp; //estas vars están para la compatibilización con el trozo del cálculo del envío

							#CÁLCULO SUMATIVO POR ENVÍO
								if ($rqData['type'] == 2){ //WALK DELIVERY
									$ct[$idTransportista]['total']+=@$gt[$idTransportista]['tarifa'];
									$totalCotizaciones+=@$gt[$idTransportista]['tarifa'];
									$cotDetail[$idTransp][$nEnvio]=@$gt[$idTransportista]['tarifa'];

								} elseif ($rqData['type'] == 3 && $idTransportista == 0){ //delivery del vendedor (servicios)

									$orderCT=json_decode($r[$order]['content'], true, 512, JSON_BIGINT_AS_STRING);
									foreach ($orderCT['shipping'][$acid]['delivery'] as $shipId => $infer){
						                foreach ($infer as $origenAdrId => $infur){
						                	foreach ($infur as $destAdrId => $info){ 
												$ct[$idTransportista]['total']+=@$info['inf0']['price'];
												$totalCotizaciones+=@$info['inf0']['price'];
												$cotDetail[$idTransp][$nEnvio]=@$info['inf0']['price'];
											}
										}
									}

								} elseif ($rqData['type'] == 1 OR $rqData['type'] == 3 OR $rqData['type'] == 4){ //SHIPPING SERVICES

									#RECORRER BULTOS
										foreach ($shipCt as $shipCt_Key => $idBulto){ $bulkCounter++;
											$bulkData=$ct[$idTransp]['bultos'][$idBulto]; if (empty($bulkData)){ continue; }
											$dat=$bulkData;

											//agrupar datos del bulto a cotizar
												$sizes=$dat['sizes'];
												//peso
													$things2Quote[$idBulto]['peso']=$sizes['peso'];
													//FORMATEAR PESO Y UNIDADES
													if ($sizes['unidadPeso'] == 0){
														$unitPeso=3; //gramos
														$things2Quote[$idBulto]['peso']=($sizes['peso'] / 1000);
														$unitPeso=2; //ahora está en kg.
													} else{
														$unitPeso=2;
														$things2Quote[$idBulto]['peso']=$sizes['peso'];
													} //kilos
													$things2Quote[$idBulto]['stock_unity']=$unitPeso; #2=kilos #3=gramos
													//$unidadesPeso[0]="g"; $unidadesPeso[1]="kg";

												//dimensiones
													$things2Quote[$idBulto]['largo']=$sizes['largo'];
													$things2Quote[$idBulto]['ancho']=$sizes['ancho'];
													$things2Quote[$idBulto]['alto']=$sizes['alto'];

											//información del bulto
												$zonaFrom = $dat['origen']['dirZone']; //origen
												$zonaTo = $dat['destino']['dirZone']; //destino

											#TOTAL DE LOS VENDEDORES  //  por cada ítem del bulto, asignarlo a la sumatoria obtener el total del pedido ($)  //  CADA ÍTEM HACE LA SUMA AL TOTAL
												$thisTotal=0; //reiniciar total del pedido para el bulto en curso
												foreach ($dat['content'] as $orderId => $ctt){

													$orderCT=json_decode($r[$orderId]['content'], true, 512, JSON_BIGINT_AS_STRING);
													//como es una compilatoria diferente del calculo original, se puede considerar al total los productos comprados en otros pedidos

													foreach ($ctt as $itemKey => $det){ //RECORRER LOS ÍTEMS DEL BULTO
														foreach ($orderCT as $subITK => $cit){ //RECORRER LOS ÍTEMS DEL PEDIDO
															//VERIFICAR QUE EL ÍTEM EN CURSO SEA EL MISMO EN CURSO DEL BUTLO
																if ($itemKey != $subITK){ continue; }

															//SUMAR AL TOTAL DEL VENDEDOR
																$thisTotal+=$cit['cont']['totalPr'];
														}
													}
												}

											#COTIZAR
												$thisLimits=json_decode($gt[$idTransportista]['limits'], true, 512, JSON_BIGINT_AS_STRING);
												$tarifa=ssQuote($gt[$idTransportista]['tarifas'], "shippingBulks", $things2Quote, 1, $thisTotal, $zonaTo, $zonaFrom, $thisLimits);

											#REFLEJAR COTIZACIÓN
												$ct[$idTransportista]['total']+=$tarifa;
												$totalCotizaciones+=$tarifa;
												$cotDetail[$idTransp][$nEnvio]=$tarifa;
										}

										//foreach ($rqData['bultos'] as $idBulto => $dat){ } (bucle original)
								}

						}
					}
				}
			}
		}

	#RESULTADOS E INTERFAZ
	if (@$_GET['xd'] == "sure-c2" OR @$_GET['xd'] == "sure-c2-A" OR @$_GET['xd'] == "sure-c2-B"){ //confirmar transacciones o consultar como cubir el presupuesto faltante
		if ($presupuestoTotal < $totalCotizaciones){ //consultar cómo proceder con el gasto de envío
			$pendingAmount=$totalCotizaciones-$presupuestoTotal;
			if ($pendingAmount <= 0){ exit($kill); }

			if (@$_GET['xd'] == "sure-c2-A" OR @$_GET['xd'] == "sure-c2-B") { $thuser=getAccountId();
				//subir datos temporales para accionar la generación de las ordenes de transporte
				$expirDate=date("Y-m-d H:i:s", strtotime($fecha_actual."+ 7 days"));
				$formatPost=mysqli_real_escape_string($ordersBD, json_encode($_POST));
				mysqli_query($ordersBD, "INSERT INTO temp (cta, cont, expiration) VALUES ('$thuser', '$formatPost', '$expirDate')");
				$tempRqId=mysqli_insert_id($ordersBD);

				//determinar cuenta a la que generar la orden de pago
				if (@$_GET['xd'] == "sure-c2-A"){ $acc=encode($acid); }
				else{ //obtener id del cliente (el que aparezca primero, aunque debieran de ser todos el mismo cliente (porque pueden ser varios pedidos))
					foreach ($r as $orderIDX => $tatatataR){
						$acc=encode($tatatataR['customer']); break;
					} $bWay=true; echo $tatatataR['customer'];
				}

				//generar paylink
			    $ch = curl_init("ip.paylink/new_rq_Abono.php");
			    curl_setopt($ch, CURLOPT_POSTFIELDS, "tp=xf&act=shipS&sec_ID=".$tempRqId."&od_ID=".od()."&amount=".$pendingAmount."&acc=".$acc); //la act ship es para generar automáticamente la orden de envío y deshabilitar el cobro de la comisión (como se va a generar la orden de transporte, la comisión la pagaría el transportista)
			    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			    curl_setopt($ch, CURLOPT_VERBOSE, 0);
			    $result = curl_exec($ch); curl_close($ch);
			    if ($result == false OR $result == -1){ exit($kill); }

			    $old=json_decode($r[od()]['extra_fees'], true, 512, JSON_BIGINT_AS_STRING);
			    if (empty($old)){ $newK=1; } else{ $newK=array_key_last($old)+1; }
			    $old[$newK]['payId']=decode($result);
			    $old[$newK]['sellr']=$acid;
			    $old[$newK]['monto']=$pendingAmount;
			    $old[$newK]['ctype']=0; //CONCEPTO DEL PAYLINK = ENVÍO (0)
			    $old[$newK]['comsg']=null;
			    $old[$newK]['fecha']=$fecha_actual;
			    $old[$newK]['userc']=$thuser;
			    $old[$newK]['estado']=0; //pendiente

			    $newJSON=mysqli_real_escape_string($ordersBD, json_encode($old)); $od=od();
			    if (mysqli_query($ordersBD, "UPDATE pedidos SET extra_fees='$newJSON' WHERE order_id='$od'")){

			    	if (isset($bWay)){ //notificar al cliente que tiene que pagar el faltante de envío
					    $data['to']=decode($acc); $data['id']=$od; $data['tp']=0;
					    $data['amount']=number_format($pendingAmount, 0, ',', '.');
					    $data['comentario']=null; $data['nomVendedor']=$r['seller_names'][$acid];
					    if (sendmail(13, $data)){
					    	$msg='<h2 class="marg-0">Notificamos al cliente con las instrucciones para pagar 😉.</h2><h5 class="bold">La orden de transporte se ingresará una vez que el pago esté verificado.</h5><h5 style="margin-top: 24px !important;">A través del siguiente enlace se puede realizar el pago:</h5><div style="background: aquamarine; width: fit-content; padding: 16px 17px; color: black; font-size: 1.19em;">walktechnology.cl/s?pl='.$result.'</div>';
					    } else{
					    	$msg='<h2 class="marg-0">No pudimos enviarle una notificación al cliente 😭.</h2><h4 class="marg-0">La solicitud ya fue creada, puedes enviarle un mensaje para indicarle que ya está listo para pago.</h4><h5 class="bold">La orden de transporte se ingresará una vez que el pago esté verificado.</h5><h5 style="margin-top: 24px !important;">A través del siguiente enlace se puede realizar el pago:</h5><div style="background: aquamarine; width: fit-content; padding: 16px 17px; color: black; font-size: 1.19em;">walktechnology.cl/s?pl='.$result.'</div>';
					    }

					    echo PHP_EOL.'window.location.hash="#extraFeeResult";'.PHP_EOL.'document.getElementById("extraFeeResultJS").innerHTML=\''.$msg.'\';';
					} else{
						exit('window.location.href="https://www.walktechnology.cl/s?pl='.$result.'";');
					}
			    } else{ exit($kill); }
			} else{ //generar interfaz y mostrar opciones
				$gui='<div class="grid-x">
	                <div class="large-8 small-12">
	                    <h1 class="marg-0" style="font-family: Titillium-Bold;">PASO 3</h1>
	                    <h4>Selecciona cómo cubrir el saldo de envío faltante ($'.number_format($pendingAmount, 0, ',', '.').')</h4>
	                </div>
	                <div class="large-4 small-12 centr-centro-pag">
	                    <div class="w-100p">
	                        <center></center>
	                        <center><button type="button" onclick="window.location.hash=\'#createShpRq-p1\'" class="button primary w-100p marg-0 mob-marg-bottom-15px" style="border: solid; padding: 7px; border-radius: 23px;"><h4 class="marg-0">VOLVER Y EDITAR &nbsp;<img src="'.$assetsLink.'images/pen.svg" style="margin-top: -4px; height: 21px;"></h4></button></center>
	                    </div>
	                </div>
	            </div><hr>

	            <h4>
	                <div class="grid-x grid-padding-x">
	                    <div class="large-6 medium-6 small-12 cell card marg-0">
	                        <div class="lightdark-bg shadow white-font hept-bg-hover" style="margin: 0;padding-bottom: 1px;padding-top: 20px;opacity: .86;cursor: pointer;padding-left: 7px;padding-right: 7px;" onclick="xdSolver(0)">
	                            <center>
	                                <img src="'.$assetsLink.'images/thumbs-up.svg" style="height: 77px;margin-bottom: 8px;">
	                                <span style="display: block; font-size: 1.5625rem !important;"><b>Yo lo cubro</b></span>
	                                <p style="font-size: 0.9em; margin-top: -5px;">OPCIÓN RECOMENDADA</p>
	                                <p style="line-height: 28px;font-size: .86em;font-family: Titillium-Thin;">Te redirigiremos a la página de pago para que completes el pago del monto faltante y generar la/s orden/es de transporte</p>
	                            </center>
	                        </div>
	                    </div>
	                    <div class="large-6 medium-6 small-12 cell card marg-0">
	                        <div class="lightdark-bg shadow white-font hept-bg-hover" style="margin: 0;padding-bottom: 1px;padding-top: 20px;opacity: .86;cursor: pointer;padding-left: 7px;padding-right: 7px;" onclick="xdSolver(1)">
	                            <center>
	                                <img src="'.$assetsLink.'images/exclamation-triangle-white.svg" style="height: 77px;margin-bottom: 8px;">
	                                <span style="display: block;font-size: 1.5625rem !important;"><b>Pasar cargo al comprador</b></span>
	                                <p style="font-size: 0.9em; margin-top: -5px;">NO RECOMENDABLE</p>
	                                <p style="line-height: 27px;font-size: .86em;font-family: Titillium-Thin;">Es muy probable que el cliente no quiera pagar más y decida anular la compra.<br><b>Recuerda que puedes optar por cambiar el transportista y recalcular las tarifas de envío</b></p>
	                            </center>
	                        </div>
	                    </div>
	                </div>
	            </h4>';
				echo "document.getElementById('xdCt').innerHTML='".minify_html(str_replace("'", "\'", $gui))."';".PHP_EOL."window.location.hash='#createShpRq-xd';";

				//OPC. A: VENDEDOR CUBRE GASTO (GENERAR PAYLINK)
				//OPC. B: PASAR GASTO AL CLIENTE (GENERAR SOLICITUD DE PAGO CON MENSAJE) / (NO RECOMENDADO)
				//MOSTRAR ADVERTENCIA AL VENDEDOR QUE ES POSIBLE QUE EL CLIENTE RECHACE EL COBRO ADICIONAL Y ANULE LA TRANSACCIÓN
			}
		} else{ //generar ordenes de transporte
			$presupuestosOK=$presupuestos; //este se va a usar al momento de restar lo "usado" de cada presupuesto al descontar cada costo de envío (al generar los envíos)
			$adescontarDetail=array();

			#FORMATEAR CARGA SEGÚN ENVÍOS/BULTOS
				$ordersBD->autocommit(false); $nEnvio=0; $lookMe=array();
				$toSubmit=array(); $avaluos=array(); $compile=array();

				foreach ($shipGroup as $idTransp => $f1) {

					foreach ($f1 as $origenDestinoZonas => $f2) {
						foreach ($f2 as $origenDestinoDirs => $f3) {
							foreach ($f3 as $names => $shipCt) { $nEnvio++; $bulkCounter=0;
								//$lookMe=array(); //$items2ChangeSt=array();

								#RECORRER BULTOS
								foreach ($shipCt as $shipCt_Key => $bulkId){ $bulkCounter++;
									$bulkData=$ct[$idTransp]['bultos'][$bulkId];
									if (empty($bulkData)){ continue; }

									#FORMATEAR DATOS DE ORIGEN Y DESTINO
										$origen=$bulkData['origen']; $destino=$bulkData['destino'];
										if (empty($origen) OR empty($destino)){ exit($kill); }

										$destZ=$destino['dirZone']; $origZ=$origen['dirZone'];
										if (!isset($zonas[$origZ])){ $zonas[$origZ]=getZoneNameById($origZ); }
										if (!isset($zonas[$destZ])){ $zonas[$destZ]=getZoneNameById($destZ); }

										$thOrigen=array();
										$thOrigen['nm']=mb_strtoupper($origen['remitente']);
										$thOrigen['tel']=$origen['telefono']; $thOrigen['z']=$zonas[$origZ];
										$thOrigen['dir']=mb_strtoupper($origen['direccion']);
										$thOrigen['cp']=$origen['codPostal']; $thOrigen['mail']=$origen['email'];
										$thOrigen['txid']=$origen['rut'];

										$thDestino=array();
										$thDestino['nm']=mb_strtoupper($destino['destinatario']);
										$thDestino['tel']=$destino['telefono']; $thDestino['z']=$zonas[$destZ];
										$thDestino['dir']=mb_strtoupper($destino['direccion']);
										$thDestino['cp']=$destino['codPostal'];
										$custInfo=getAccInfo($r[od()]['customer']);
										$thDestino['mail']=$custInfo['email']; $thDestino['txid']=$custInfo['rut'];

										$toSubmit[$idTransp][$nEnvio]['o']=$thOrigen;
										$toSubmit[$idTransp][$nEnvio]['d']=$thDestino;

									#FORMATEAR DATOS DE BULTOS
									$sizes=$bulkData['sizes']; //$unidadesPeso[0]="g"; $unidadesPeso[1]="kg";

									$toSubmit[$idTransp][$nEnvio]['b'][$bulkCounter]['l']=$sizes['largo'];
									$toSubmit[$idTransp][$nEnvio]['b'][$bulkCounter]['an']=$sizes['ancho'];
									$toSubmit[$idTransp][$nEnvio]['b'][$bulkCounter]['al']=$sizes['alto'];
									$toSubmit[$idTransp][$nEnvio]['b'][$bulkCounter]['p']=$sizes['peso'];
									$toSubmit[$idTransp][$nEnvio]['b'][$bulkCounter]['pu']=$sizes['unidadPeso'];

									#ALMACENAR ÍTEMS PARA CAMBIOS DE ESTADO
					               foreach ($bulkData['content'] as $thisOrderId => $herItems){
					               	$orderCT=json_decode($r[$thisOrderId]['content'], true, 512, JSON_BIGINT_AS_STRING);

					               	foreach ($herItems as $hItK => $dets){
					               		$lookMe[$thisOrderId][$hItK]=$nEnvio; //cambio de estado
					               		$compile[$idTransp][$nEnvio][$bulkCounter][$thisOrderId][$hItK]=@$dets['cantidad']; //ítems enviados en cada ot/envío/bulto
					               		$toSubmit[$idTransp][$nEnvio]['b'][$bulkCounter]['od'][$thisOrderId][$hItK]=@$dets['cantidad'];
					               		
					               		//if (!empty($dets['cantidad'])){ $cantidad='<em style="font-family: Titillium-Regular;">(x'.$dets['cantidad'].')</em>&nbsp; '; }
					               	}
					               }

									#REGISTRAR AVALUO DEL BULTO
					               $thisAvaluo=moneyFormat($bulkData['avaluo'], 0);
					               $toSubmit[$idTransp][$nEnvio]['b'][$bulkCounter]['a']=$thisAvaluo;
					               $avaluos[$idTransp][$nEnvio]=$thisAvaluo;

					            #REGISTRAR DESCRIPCIÓN DEL CONTENIDO DEL BULTO
					               $toSubmit[$idTransp][$nEnvio]['b'][$bulkCounter]['c']=$bulkData['descripcion'];

									#REGISTRAR NOTA DEL REMITENTE
					               $toSubmit[$idTransp][$nEnvio]['b'][$bulkCounter]['n']=$bulkData['comentarios'];
								}
							}
						}
					}
				}

			#GENERAR ORDENES DE TRANSPORTE (1 POR ENVÍO; EL ENVÍO PUEDE TENER VARIOS BULTOS)
				if (empty($toSubmit)){ exit($kill); } $fstOd=od(); $notifyMe=array();
				foreach ($toSubmit as $thisTransp => $envios){

					#COMPILAR PEDIDOS CON ÍTEMS QUE SE ENVIARÁN CON ESTE TRANSPORTISTA
						$thorders=array(); $itemDetail=array(); $od_links=array(); $itemThorder=array();
						foreach ($compile[$thisTransp] as $nEnvio => $bulks){
							$itemDetail[$nEnvio]=$bulks;

							foreach ($bulks as $bulkId => $orders) {
								foreach ($orders as $thorderId => $items){

									foreach ($items as $it => $quantit){
										$thorders[$thorderId][$it]=$quantit;
										$itemThorder[$thorderId][$nEnvio][$it]=$quantit;

										$od_links[$nEnvio][$thorderId]=true; //enlaza los números de pedido con el envío (antes era para verificación de seguridad, ahora es solo como dato)
									}

								}
							}
						}

					#PREPARAR DATOS Y GENERAR OT
					$transportista_id=mysqli_real_escape_string($ordersBD, htmlspecialchars($thisTransp));
					$transportista_type=mysqli_real_escape_string($ordersBD, htmlspecialchars($ct[$thisTransp]['type']));
					if ($transportista_type == 1){ $transportista_owner=0; } //WALK SHIPPING
					elseif ($transportista_type == 2){ $transportista_owner=$transportista_id; } //WD
					elseif ($transportista_type == 3){ $transportista_owner=$acid; } //MIS MEDIOS DE DESPACHO
					elseif ($transportista_type == 4){ //MEDIOS DE TRANSPORTE DE TERCEROS
						$transportista_owner=$gt[$thisTransp]['acc_owner'];
					}

					$remitente_id=$acid;

					foreach ($envios as $nenvio => $bultos){
						#PREPARAR DATOS A GUARDAR
							$bultos=mysqli_real_escape_string($ordersBD, json_encode($bultos));
							$od_linkss=mysqli_real_escape_string($ordersBD, json_encode($od_links[$nenvio]));
							$itemDetailforThisEnvio=mysqli_real_escape_string($ordersBD, json_encode($itemDetail[$nenvio]));

							$avaluo=mysqli_real_escape_string($ordersBD, $avaluos[$thisTransp][$nenvio]); //amount
							$avaluo_div=0; //divisa

							$fact_data=mysqli_real_escape_string($ordersBD, $r[$fstOd]['fact_data']);

							$tarifa=mysqli_real_escape_string($ordersBD, $cotDetail[$transportista_id][$nenvio]); //$ct[$idTransportista]['total']
							$tarifa_div=0; //divisa

						#CALCULAR MONTO DE ENVÍO A DESCONTAR DE CADA PEDIDO
							$falta=$tarifa;
							if ($presupuestosOK[od()] > 0){
								if ($presupuestosOK[od()] >= $falta){ //si el presupuesto del pedido principal es suficiente o igual al monto del envío en curso (iteración actual), se descuenta de aquí
									$presupuestosOK[od()]-=$falta;
									$adescontarDetail[od()][$nenvio]=$falta;
									$falta=0;
								} else { //descontar de los presupuestos de los otros pedidos
									$adescontarDetail[od()][$nenvio]=$presupuestosOK[od()];
									$falta-=$presupuestosOK[od()]; //descontamos lo disponible de lo que falta, lo que siga faltando se descuenta de los presupuestos de los otros pedidos
									$presupuestosOK[od()]=0; //quedó en 0 porque se usó todo para cubrir parte de lo faltante

									$useSecondaryMoney=true;
								}
							} else{ $useSecondaryMoney=true; } //se descuenta de los otros pedidos...

							if (isset($useSecondaryMoney)){
								$principalOd=od();

								foreach ($r as $orderIdd => $orderCont){
									if ($orderIdd == $principalOd){ continue; }
									if ($presupuestosOK[$orderIdd] > 0){

										if ($falta > $presupuestosOK[$orderIdd]){ //si el faltante es mayor al presupuesto disponible de este pedido
											$adescontarDetail[$orderIdd][$nenvio]=$presupuestosOK[$orderIdd];
											$falta-=$presupuestosOK[$orderIdd]; //descontamos lo disponible de lo que falta, lo que siga faltando se descuenta de los presupuestos de los otros pedidos
											$presupuestosOK[$orderIdd]=0; //quedó en 0 porque se usó todo para cubrir parte de lo faltante
										} else{ //de lo contrario (si el faltante es menor al disponible) = disponible es mayor al faltante
											$presupuestosOK[$orderIdd]-=$falta;
											$adescontarDetail[$orderIdd][$nenvio]=$falta;
											$falta=0;
										}
									} else{ continue; }

									if ($falta == 0){ break; } //cuando se cubra el saldo para ingresar el envío, parar iteración
								}

								#SI SIGUE FALTANDO decir con alert que ocurrió un error interno e intente nuevamente (para que al volver a calcular, el sistema pida pagar la diferencia), y que si el error persiste, contacte a soporte
									if ($falta > 0){
										exit(PHP_EOL.'alert("Lo sentimos, ha ocurrido un error interno al generar los envíos, por favor intenta nuevamente. Si el problema persiste, reinicia la página y vuelve a completar los datos. De continuar apareciendo este mensaje, por favor contacta a soporte o a tu ejecutivo."); window.history.back(1);  </script>');
									}
							}
							
						#PREPARACIÓN FINAL Y EJECUCIÓN DE LA CONSULTA
							$paymentOrigin=array();
							foreach ($adescontarDetail as $thisOD => $tacataca){
								foreach ($tacataca as $thisNenv => $aDescontarDEsteOD){
									if ($nenvio == $thisNenv){
										$paymentOrigin['od'][$thisOD]=$aDescontarDEsteOD;
										$orders2update[$thisOD]=$aDescontarDEsteOD;
									}
								}
							} //$payorigin=$paymentOrigin;
							$paymentOrigin=mysqli_real_escape_string($ordersBD, json_encode($paymentOrigin));

							mysqli_query($ordersBD, "INSERT INTO shippings (transportista_id, transportista_type, transportista_owner, remitente_id, estado, submit_date, info, od_links, avaluo, avaluo_div, fact_data, tarifa, tarifa_div, paymentOrigin) VALUES ('$transportista_id', '$transportista_type', '$transportista_owner', '$remitente_id', '0', '$fecha_actual', '$bultos', '$od_linkss', '$avaluo', '$avaluo_div', '$fact_data', '$tarifa', '$tarifa_div', '$paymentOrigin')");
							//mysqli_query($ordersBD, "INSERT INTO shipping_rqs (transportista_id, transportista_type, transportista_owner, remitente_id, estado, submit_date, envios, od_links, avaluo, avaluo_div, fact_data, tarifa_in_am, tarifa_in_div, cont_backup, paymentOrigin, tarDetail) VALUES ('$transportista_id', '$transportista_type', '$transportista_owner', '$remitente_id', '0', '$fecha_actual', '$envios', '$od_links', '$avaluo', '$avaluo_div', '$fact_data', '$tarifa_in_am', '$tarifa_in_div', '$envios', '$paymentOrigin', '$tarDetail')"); //, nota_cliente
							$thisOt=mysqli_insert_id($ordersBD); //$aliasLink[$nenvio]=$thisOt;

						#VINCULAR ENVÍO A LOS PEDIDOS RELACIONADOS
							if ($transportista_owner == $remitente_id){
								$doBTN_Auth=true;
							} if (!isset($s)){ $s=getAccountId(); }

							foreach ($orders2update as $orderIde => $costoEnv){
								$orderIde=mysqli_real_escape_string($ordersBD, $orderIde);
								$fulfillment=json_decode($r[$orderIde]['fulfillment_data'], true, 512, JSON_BIGINT_AS_STRING);

								#ACTUALIZAR DATOS
									//fecha de ingreso del requerimiento
										$fulfillment[$thisOt]['date']=$fecha_actual;

									//estado cache de la orden de transporte
										$fulfillment[$thisOt]['st']=0;

									//relacionar ot con vendedor y usuraio que lo generó
										$fulfillment[$thisOt]['su']=$acid; //el vendedor
										$fulfillment[$thisOt]['s']=$s; //el que subió el requerimiento

									//informar que la ot es del vendedor (para habilitar botón de edición)
										if (isset($doBTN_Auth)){ $fulfillment[$thisOt]['b']=true; }

									//costos
										//real (el real es el monto total descontado, si se usó parte del presupuesto de este pedido y parte de otro pedido, el referencial es el útil)
											//$fulfillment[$thisOt]['ocost']=@$ct[$transportista_id]['total'];

										//referencial (para descontar del saldo de envío disponible de cada pedido)
											if (@$costoEnv){
												$fulfillment[$thisOt]['refcost']=$costoEnv;
											} else{ $fulfillment[$thisOt]['refcost']=0; }

									//ítems enviados
										$fulfillment[$thisOt]['items']=$itemThorder[$orderIde][$nenvio]; //$items; //foreach ($items2ChangeSt as $item => $true){ $fulfillment[$thisOt]['items'][]=$item; }

									//tener como dato los otros pedidos relacionados a esta misma orden de transporte
										$fulfillment[$thisOt]['xtOd']=$od_links[$nenvio];

								#GUARDAR CAMBIOS EN EL PEDIDO
									#ACTUALIZAR FULFILLMENT "LOCAL" (POR SI HAY SIGUIENTE ITERACIÓN)
										$r[$orderIde]['fulfillment_data']=json_encode($fulfillment);

									#ACTUALIZAR REGISTRO DEL PEDIDO
									$fulfillment=mysqli_real_escape_string($ordersBD, json_encode($fulfillment));
									mysqli_query($ordersBD, "UPDATE pedidos SET fulfillment_data='$fulfillment' WHERE order_id='$orderIde'");

								#ACTUALIZAR $LOOKME (PARA NOTIFICACIÓN AL CLIENTE)
									foreach ($itemThorder[$orderIde][$nenvio] as $itemId => $itemQuantum){
										$lookMe[$orderIde][$itemId]=$thisOt;
										//print_r($itemThorder); echo "-----".$thisOt."-------------order id $orderIde ---------- nenvio $nenvio  ------- item $itemId  ---------";
										//print_r($lookMe); echo "<br>";
									}
							} if (isset($doBTN_Auth)){ unset($doBTN_Auth); }

						#ARRAY PARA NOTIFICACIONES AL TRANSPORTISTA (EMAILS)
							$notifyMe[$transportista_owner][$nenvio]['ot']=$thisOt;
							$notifyMe[$transportista_owner][$nenvio]['tarifa']=$tarifa;
							if ($transportista_type == 2){ //wd
								$notifyMe[$transportista_owner][$nenvio]['servicio']="Walk Delivery";
							} else{
								$notifyMe[$transportista_owner][$nenvio]['servicio']=$gt[$thisTransp]['nname'];
							}

					}
				} //exit();

			#CONFIRMACIÓN Y RESULTADOS
				if (mysqli_commit($ordersBD)){ //CONFIRMAR TRANSACCIONES MYSQL
					#CAMBIAR ESTADO ITEMS DE CADA PEDIDO (se le manda la var $items2ChangeSt con los ítems a cambiar estado)
					$backupR=$r; $r=$r[od()]; $ordersBD->autocommit(true);
					foreach ($lookMe as $Idd => $items2ChangeSt){ //idd=n° pedido
						$_GET['action']="changeItmStatus"; $internalCall=true; $_GET['id']=$Idd; $checkValOT=true;
						//$_POST['estado']=3; $_POST['glosa']="Orden de Transporte N°$thisOt";
						$_POST['estado']=1; //estado=procesando (el estado cambia a enviado cuando es recolectado por el transportista)
						// $_POST['glosa']="Orden de Transporte N°$thisOt Ingresada al Sistema"; //la glosa ahora se define en el bucle del proceso changeItmStatus

						require "gold.php"; //$_POST['key']=$thisItem;
					} $r=$backupR; unset($backupR);

					#BUCLE DE ENVÍO DE EMAILS (solo a los transportistas, cliente es notificado al cambiar el estado de los ítems)
						foreach ($notifyMe as $transportista => $data){
							if ($transportista == $acid){ continue; } //omitir si el transportista es el mismo vendedor (no tiene sentido notificarlo si es el mismo que ingresó el requerimiento)

							$data['to']=$transportista;
							sendmail(18, $data);
							//$data['to']=$transportista; $data['ot']=$ordenTransp; $data['servicio'];
						}
						//-- LEGACY -- ENVIAR EMAIL AL CLIENTE DE CADA PEDIDO INFORMANDOLE QUE EL VENDEDOR GENERÓ LAS ORDENES DE ENVÍO sendmail(18.2, $data);

					#GENERAR INTERFAZ PARA MOSTRARLE AL VENDEDOR INFORMACIÓN, EL RESUMEN DE LAS SOLICITUDES Y PASOS A SEGUIR
						$g='<h1 class="marg-0" style="font-family: Titillium-Bold;"><img src="'.$assetsLink.'images/check-circle.svg" style="height: 45px;">&nbsp; ¡CASI LISTOS!</h1>
		            <!--<h3>¡ESTAMOS CASI LISTOS!</h3>-->
		            <hr>

		            <h4><b>Hemos ingresado exitosamente los requerimientos de envío. Una vez que el o los transportistas confirmen y agenden la recolección, te notificaremos con las pasos a seguir<!-- para generar las etiquetas (deben ir pegadas a cada paquete antes de ser entregada al transportista)-->.<!--Una vez que los transportistas confirmen la factibilidad del traslado y verifiquen la información, te notificaremos con los siguientes pasos a seguir para realizar el despacho.--><br><br>

		            Si tú manejarás la entrega y traslado de uno o más paquetes, podrás cambiar el estado del envío fácilmente en el modo repartidor</b> <em>(al entregar se recomienda marcar como entregado para solucionar posibles confilctos con el cliente)</em><b>.</b></h4>

		            <hr>

		            <br><h4><b style="font-family: Titillium-Bold;">¿Cuándo recibiré mi dinero?</b>:</h4>
		            <h5>Cuando el o los ítems sean entregados, comenzará una cuenta regresiva de 7 días calendario para esperar que el cliente indique la recepción conforme.<br>Al transcurrir los 7 días, los fondos serán liberados automáticamente a tu cuenta; sin embargo:<br>
		            <ul class="check-list">
		            	<li class="bold">Si el cliente marca la recepción conforme antes de los 7 días, los fondos serán liberados de inmediato.</li>
		            	<li>De lo contrario, <b>si el cliente indica que hay un problema</b>, <u>el monto correspondiente a los ítems con inconvenientes serán retenidos</u> 7 días calendario adicionales (desde la fecha que el cliente de aviso) hasta que indique conformidad, o bien, caduque el plazo (extendible indefinidamente).</li>
		            	<li class="bold">De ser necesario, contáctanos para que intervengamos.</li>
		            </ul>

		            <!--<em>Una vez que el cliente nos indique la recepción conforme de los productos y/o servicios, liberaremos automáticamente los fondos en tu cuenta (el dinero por concepto de envío será abonado directo al transportista; los fondos liberados corresponden solamente a ítems completados/retirados/entregados que el cliente haya marcado recepción conforme).</em><br><br>

		            Sino, una vez que marques el o los ítems como completados/enviados, se generará una cuenta regresiva de 7 días calendario para esperar que el cliente indique la recepción conforme de los bienes/servicios. De no recibir confirmación ni reclamo por parte del cliente, los fondos serán liberados automáticamente.<br><br>
		            Sin embargo, si el cliente informa que todavía no los recibe, se ampliará el tiempo de espera 5 días calendario adicionales cada vez que indique que no ha sido recepcionado. Si el cliente ya recibió lo solicitado, puedes contactarnos con pruebas para que te liberemos los fondos, o bien hagamos el reembolso al cliente (solo si todo indica que el cliente tiene la razón).<br><br>
		            También existe la posibilidad que el cliente nos indique que no está conforme. En este caso, los fondos quedarán retenidos hasta que le entregues una solución, o bien, el cliente nos contacte para que intervengamos (nos contactamos contigo para encontrar una solución).--><br>

		            <b>Si necesitas ayuda o tienes problemas con alguna venta, no dudes en contactarnos para ayudarte en lo que necesites 🧞‍🤗.</b></h5>';
					echo "document.getElementById('xdCt').innerHTML='".minify_html(str_replace("'", "\'", $g))."';".PHP_EOL."window.location.hash='#createShpRq-xd';";
				} else{ //indicar al vendedor que ocurrió un error al generar las ordenes de transporte
					exit("window.history.back(1); alert('Lo sentimos, ha ocurrido un error al generar las ordenes de transporte, por favor cierra todo e intenta nuevamente en unos minutos. Si el problema persiste, por favor contáctanos.');");
				} //echo 'alert("wiii");';
		}
	} else{
		#LLAMAR CARTCORE PARA DECLARAR FC. ITEMGLOSA
			$cart=array(); require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/cartCore.php';

		#GENERAR INTERFAZ CON RESUMEN
			$g='
			<div class="grid-x" style="font-family: Titillium-Bold; margin-bottom: 6px;">
	            <div class="medium-6 small-12"><h3 class="marg-0">PRESUPUESTO DISPONIBLE:</h3></div>
	            <div class="medium-6 small-12" style="text-align: end;"><h3 class="marg-0">$'.number_format(@$presupuestoTotal, 0, ',', '.').'</h3></div>
	        </div>
	        <div style="margin-bottom: 15px;">';
	        	foreach ($orders as $oId => $true){ $g.='
		            <div class="w-100p grid-x" style="font-size: 1.25em; background: #00bfff; border-radius: 35px; padding: 9px 12px; letter-spacing: 2.3px; margin-bottom: 7px !important;">
		                <div class="medium-6 small-12">Pedido #'.$oId.'</div>
		                <div class="medium-6 small-12" style="text-align: end;">$'.number_format($presupuestos[$oId], 0, ',', '.').'</div>
		            </div>';
	        	} $g.='
	        </div>
	        <div class="grid-x" style="font-family: Titillium-Bold; margin-bottom: 6px; margin-top: 30px;">
	            <div class="medium-6 small-12"><h3 class="marg-0" style="line-height: 35px;">TOTAL DE LO QUE VAS A ENVIAR:</h3></div>
	            <div class="medium-6 small-12" style="text-align: end;"><h3 class="marg-0">$'.number_format($totalCotizaciones, 0, ',', '.').'</h3></div>
	        </div>';

	        $contadorTransportista=0;
	        foreach ($ct as $idTransp => $cont){ $contadorTransportista++;
		        $g.='<div style="margin-bottom: 15px;">
		            <div class="h4 white-font" style="font-family: Titillium-Bold; letter-spacing: 0.2px; padding: 0.5px 15px; border-top-left-radius: 11px; border-top-right-radius: 11px; margin-bottom: 0; width: fit-content; z-index: 999; position: relative; background: #f1004d; border-bottom-right-radius: 9px; cursor: default;">'.$gt[$idTransp]['nname'].'</div>
		            <div class="dark-bg" style="border-top-right-radius: 11px; border-bottom-right-radius: 11px; border-bottom-left-radius: 11px; background: #3e0090 !important; padding: 15px 0;">
		                <div style="padding: 8px; padding-top: 0 !important;">
		                    <div class="w-100p grid-x" style="font-size: 1.25em; background: #1e90ff; border-radius: 35px; padding: 5px 12px; letter-spacing: 2.3px;">
		                        <div class="medium-6 small-12">TOTAL DE ESTE TRANSPORTISTA</div>
		                        <div class="medium-6 small-12" style="text-align: end;">$'.number_format(@$cont['total'], 0, ',', '.').'</div>
		                    </div>
		                </div>
		                <div class="grid-x grid-padding-x" style="padding: 5px 0;"></div>
		                <span class="w-100p displayBlock bold" style="font-size: 1.59em; padding: 0 15px;">Bultos:</span>';
		                foreach ($cont['bultos'] as $idBulto => $dat){
		                	$origen=$dat['origen']; $destino=$dat['destino']; $sizes=$dat['sizes'];
		                	$unidadesPeso[0]="g"; $unidadesPeso[1]="kg";

		                	$origZ=$origen['dirZone']; $destZ=$destino['dirZone'];
		                	if (!isset($zonas[$origZ])){ $zonas[$origZ]=getZoneNameById($origZ); }
		                	if (!isset($zonas[$destZ])){ $zonas[$destZ]=getZoneNameById($destZ); } $g.='

			                <div style="padding: 3px 15px;">
			                    <div class="acordeon change-Scrolldown">
			                        <input type="checkbox" name="transportista-bulks" id="transportista'.$contadorTransportista.'-bulk'.$idBulto.'" />
			                        <label for="transportista'.$contadorTransportista.'-bulk'.$idBulto.'" class="acordeon-titulo bold" style="border-radius: 9px; background-color: #9d58ff/*#5f00e5*/;">Bulto '.$idBulto.' <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down" /></label>
			                        <div class="acordeon-content marg-0 hept-bg" style="border-bottom-left-radius: 15px; border-bottom-right-radius: 15px; margin-left: -2px !important; margin-right: 2px !important; margin-top: -4px !important; padding-top: 3px;">
			                            <div class="grid-x">
			                                <div class="large-4 medium-6 small-12" style="padding: 7px;">
			                                    <h4 style="font-family: Titillium-Bold; margin: 0;">DETALLES</h4>
			                                    <hr style="margin-top: 0; margin-bottom: 9px !important;" />
			                                    <div style="padding: 5px;">
			                                        <div class="grid-x">
			                                            <div class="medium-6 small-12" style="padding: 3px;"><span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Dimensiones</span>';
				                                            if (!empty($sizes['largo']) && !empty($sizes['ancho']) && !empty($sizes['alto'])){
				                                            	$g.='<em>'.$sizes['largo'].'x'.$sizes['ancho'].'x'.$sizes['alto'].' cm.</em>';
				                                            } else{ $g.='No aplica'; } $g.='
				                                        </div>
			                                            <div class="medium-6 small-12" style="padding: 3px;"><span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Peso</span>';
			                                            	if (!empty($sizes['peso'])){
			                                            		$g.='<em>'.$sizes['peso'].$unidadesPeso[$sizes['unidadPeso']].'.</em>';
			                                            	} else{ $g.='No aplica'; } $g.='
			                                            </div>
			                                            <div class="medium-6 small-12">
			                                                <div class="w-100p" style="padding: 3px;"><span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Remitente</span> <em>'.$origen['remitente'].'</em></div>
			                                                <div class="w-100p" style="padding: 3px;"><span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Teléfono Remitente</span> <em>'.$origen['telefono'].'</em></div>
			                                                <div class="w-100p" style="padding: 3px;">
			                                                    <span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Dirección Remitente</span> <em>'.$origen['direccion'].', '.$zonas[$origZ].'</em>
			                                                </div>';
			                                                if (!empty($origen['codPostal'])){ $g.='
			                                                	<div class="w-100p" style="padding: 3px;"><span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Cód. Postal Remitente</span> <em>'.$origen['codPostal'].'</em></div>';
			                                                } $g.='
			                                                <div class="w-100p" style="padding: 3px;"><span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">RUT Remitente</span> <em>'.$origen['rut'].'</em></div>
			                                                <div class="w-100p" style="padding: 3px;"><span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">E-Mail Remitente</span> <em>'.$origen['email'].'</em></div>
			                                            </div>
			                                            <div class="medium-6 small-12">
			                                                <div class="w-100p" style="padding: 3px;"><span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Destinatario</span> <em>'.$destino['destinatario'].'</em></div>
			                                                <div class="w-100p" style="padding: 3px;"><span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Teléfono Destinatario</span> <em>'.$destino['telefono'].'</em></div>
			                                                <div class="w-100p" style="padding: 3px;">
			                                                    <span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Dirección Destinatario</span> <em>'.$destino['direccion'].', '.$zonas[$destZ].'</em>
			                                                </div>';
			                                                if (!empty($destino['codPostal'])){ $g.='
			                                                	<div class="w-100p" style="padding: 3px;"><span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Cód. Postal Destinatario</span> <em>'.$destino['codPostal'].'</em></div>';
			                                                } $g.='
			                                            </div>
			                                        </div>
			                                    </div>
			                                </div>
			                                <div class="large-8 medium-6 small-12">
			                                    <h4 style="font-family: Titillium-Bold; padding: 7px; margin: 0; padding-bottom: 0;">CONTENIDO</h4>
			                                    <hr style="margin: 0;" />
			                                    <div style="padding: 13px 12px;">';
			                                    foreach ($dat['content'] as $thisOrderId => $herItems){
			                                    	$orderCT=json_decode($r[$thisOrderId]['content'], true, 512, JSON_BIGINT_AS_STRING);

			                                    	foreach ($herItems as $hItK => $dets){
			                                    		$item=$orderCT[$hItK];
			                                    		$item['cont']['forReturn']=true;

			                                    		if (!empty($dets['cantidad'])){ $cantidad='<em style="font-family: Titillium-Regular;">(x'.$dets['cantidad'].')</em>&nbsp; '; }
			                                    		else{ $cantidad=null; } $g.='

				                                        <div class="acordeon change-Scrolldown" style="margin-bottom: 10px;">
				                                            <input type="checkbox" name="transportista-bulk-items" id="transportista'.$idTransp.'-bulk'.$idBulto.'-p'.$thisOrderId.'-item'.$hItK.'" disabled />
				                                            <label for="transportista'.$idTransp.'-bulk'.$idBulto.'-p'.$thisOrderId.'-item'.$hItK.'" class="acordeon-titulo darkHover" style="padding: 0 !important; border-radius: 7px; cursor: default;">
				                                                <div class="grid-x grid-padding-x">
				                                                    <div class="medium-2 small-3 cell centr-centro-pag">
				                                                        <img src="'.imageSrcMaker($item['cont']['itmType'], $item['cont']['itmImag']).'" style="border-radius: 5px; max-height: 80px; max-width: 100%;" alt="IMG" />
				                                                    </div>
				                                                    <div class="large-10 medium-9 small-9 overflow-x-greenStyle" style="padding: 0.9375rem 0; height: 102px; max-height: 102px; overflow: auto;">
				                                                        <span class="ellipsis-break white-font" style="display: block; line-height: 30px; font-size: 1.3em; font-family: Titillium-Bold;">
				                                                            '.$cantidad.mb_strtoupper($item['cont']['itmName']).'
				                                                        </span>
				                                                        <span class="displayBlock w-100p cursiva" style="line-height: 27px;">Comprado en pedido #'.$thisOrderId.'</span>
				                                                        <ul class="green cursiva" style="margin: -7px 0 !important;">'.itemGlosa($item['cont']).'
				                                                        </ul>
				                                                        <!--<span class="displayBlock w-100p ellipsis-break" style="line-height: 27px;"><b>Variables:</b> <span class="green cursiva">Palta, Kanikama, Pollo, Cebollín, Champiñón</span></span>-->
				                                                    </div>
				                                                    <!--<div class="large-3 medium-3 small-12 cell small-centr-centro-pag" style="display: flex; justify-content: flex-end; align-items: center;">
				                                                        <div><span style="float: right; margin-left: 5px;">Ver Detalle</span> <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down" /></div>
				                                                    </div>-->
				                                                </div>
				                                            </label>
				                                            <div class="acordeon-content grid-x grid-padding-x invisible">
				                                                <div class="large-6 small-12" style="padding: 10px;">
				                                                    <span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Ítem</span>
				                                                    <a href="/search/holder/producto/?me=MwQA" target="_blank" class="white-font wf-hover cursiva">CÁMARA IP PARA EXTERIOR</a>
				                                                </div>
				                                                <div class="large-6 small-12" style="padding: 10px;"><span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Precio</span> <em>$69.990</em></div>
				                                                <div class="large-6 small-12" style="padding: 10px;"><span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Cantidad</span> <em>1</em></div>
				                                                <div class="large-6 small-12" style="padding: 10px;"><span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Subtotal</span> <em>$69.990</em></div>
				                                                <div class="large-6 small-12" style="padding: 10px;">
				                                                    <span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Envío Seleccionado</span> <em>PALTA EXPRESS</em>
				                                                </div>
				                                            </div>
				                                        </div>';
			                                    	}
			                                    } $g.='
			                                    </div>
			                                </div>
			                            </div>
			                        </div>
			                    </div>
			                </div>';
			            } $g.='
		            </div>
		        </div>';
	        }

			#PASAR CÓDIGO GENERADO AL FORMULARIO
			//$g.=PHP_EOL.'<input type="hidden" name="authCode" value="'.$authCode.'">';
			#PASAR INTERFAZ GENERADA A LA PANTALLA DEL USUARIO
			echo "document.getElementById('shippingForm2').innerHTML='".minify_html(str_replace("'", "\'", $g))."';".PHP_EOL."window.location.hash='#createShpRq-p2';";
	}
} elseif ($action == "createExtraFee" && !empty($_POST['amount']) && ($_POST['conceptype'] == 0 OR $_POST['conceptype'] == 1)){
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; $acid=accId_BP(@$_GET['bus'], @$_GET['bridge']); $od=od();
	$r=getPedido(", extra_fees", false); $s=chequearParticipacion($v1, $r, $acid);

    $acc=encode($acid); $amount=moneyFormat($_POST['amount'], 0);
    if (!is_numeric($amount) OR $amount < 0){ exit(alert("El monto a cobrar debe ser mayor a 0.")); }

    $ch = curl_init("ip.paylink/new_rq_Abono.php");
    curl_setopt($ch, CURLOPT_POSTFIELDS, "tp=xf&od_ID=".od()."&amount=".$amount."&acc=".$acc);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_VERBOSE, 0);
    $result = curl_exec($ch); curl_close($ch);
    if ($result == false OR $result == -1){ exit($kill); }

    $old=json_decode($r['extra_fees'], true, 512, JSON_BIGINT_AS_STRING);
    if (empty($old)){ $newK=1; } else{ $newK=array_key_last($old)+1; }
    $comentario=trim($_POST['comentario']);
    $old[$newK]['payId']=decode($result);
    $old[$newK]['sellr']=$acid;
    $old[$newK]['monto']=$amount;
    $old[$newK]['ctype']=$_POST['conceptype'];
    $old[$newK]['comsg']=$comentario;
    $old[$newK]['fecha']=$fecha_actual;
    $old[$newK]['userc']=getAccountId();
    $old[$newK]['estado']=0; //pendiente

    $newJSON=mysqli_real_escape_string($ordersBD, json_encode($old));
    if (mysqli_query($ordersBD, "UPDATE pedidos SET extra_fees='$newJSON' WHERE order_id='$od'")){
	    $data['to']=$r['customer']; $data['id']=$od; $data['tp']=$_POST['conceptype'];
	    $data['amount']=number_format($amount, 0, ',', '.'); $data['comentario']=$comentario;
	    $data['nomVendedor']=$r['seller_names'][$acid]; //getName($acid, null);
	    if (sendmail(13, $data)){
	    	$msg='<h2 class="marg-0">Notificamos al cliente con las instrucciones para pagar 😉.</h2><h5 class="bold">Recuerda que del monto pagado descontaremos una comisión por enlace de pago (ve a planes y facturación para conocer tus tarifas).</h5><h5 style="margin-top: 24px !important;">A través del siguiente enlace se puede realizar el pago:</h5><div style="background: aquamarine; width: fit-content; padding: 16px 17px; color: black; font-size: 1.19em;">walktechnology.cl/s?pl='.$result.'</div>';
	    } else{
	    	$msg='<h2 class="marg-0">No pudimos enviarle una notificación al cliente 😭.</h2><h4 class="marg-0">La solicitud ya fue creada, puedes enviarle un mensaje para indicarle que ya está listo para pago.</h4><h5 class="bold">Recuerda que del monto pagado descontaremos una comisión por enlace de pago (ve a planes y facturación para conocer tus tarifas)<!-- de 3,65%-->.</h5><h5 style="margin-top: 24px !important;">A través del siguiente enlace se puede realizar el pago:</h5><div style="background: aquamarine; width: fit-content; padding: 16px 17px; color: black; font-size: 1.19em;">walktechnology.cl/s?pl='.$result.'</div>';
	    }

	    echo PHP_EOL.'window.location.hash="#extraFeeResult";'.PHP_EOL.'document.getElementById("extraFeeResultJS").innerHTML=\''.$msg.'\';';
    } else{ exit($kill); }
} elseif ($action == "searchOrder4Shipping" && !empty($_POST['order']) && !empty($_POST['bulk'])){
	$_GET['id']=$_POST['order']; $bulkId=$_POST['bulk'];
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; $acid=accId_BP(@$_GET['bus'], @$_GET['bridge']); $od=od();
	$r=getPedido(", fulfillment_data, refund_log", false); $s=chequearParticipacion($v1, $r, $acid);
	$content=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING);

	#OBTENER LOS ÍTEMS "ENVIABLES" DEL PEDIDO (FC)
		$items=getItemsEnviables($r);

	#GENERAR INTERFAZ
    $vibora='<div class="acordeon change-Scrolldown" style="margin-top: 17px;" id="sub'.$bulkId.'OD'.$od.'">';
    	if (!isset($stopBigCheck)){ $bigChecked="checked"; } else{ $bigChecked=null; } $vibora.='
        <input type="checkbox" name="bulk-orders" id="bulk'.$bulkId.'-pedido'.$od.'" '.$bigChecked.'/>
        <label for="bulk'.$bulkId.'-pedido'.$od.'" class="acordeon-titulo bold" style="border-radius: 9px; background-color: /*#9d58ff*/#5f00e5;">
            Pedido #'.$od.' &nbsp;<button type="button" onclick="kill(\'sub'.$bulkId.'OD'.$od.'\', \'bulk'.$bulkId.'-orderGroups\')"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 21px;margin-top: -5px;"></button> <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down" />
        </label>
        <div class="acordeon-content marg-0 hept-bg" style="border-bottom-left-radius: 15px; border-bottom-right-radius: 15px; margin-left: -2px !important; margin-right: 2px !important; margin-top: -4px !important; padding-top: 3px;"><div style="padding: 13px 12px;">';
        	$display=makeDisplay($content, $acid); $fromInside=true;
        	foreach ($items as $itemKey => $cantidad){
        		foreach ($display as $sllr => $nxtArr){
                	foreach ($nxtArr as $keyCf => $data){
	        			if ($keyCf == $itemKey){
	        				$vibora.=itemBuild($data, $keyCf, null, true);
	        				break;
	        			}
	        		}
        		}
        	} $vibora.='
        </div></div>
    </div>';

    echo "if (document.getElementById('bulk".$bulkId."-pedido".$od."') == null){".PHP_EOL."
    	$('#bulk".$bulkId."-orderGroups').append('".minify_html(str_replace("'", "\'", $vibora))."');".PHP_EOL."
    } else {".PHP_EOL."
    	alert('El pedido #".$od." ya se agregó al bulto ".$bulkId."');".PHP_EOL."
    }";
} elseif ($action == "uploadFile" OR $action == "deleteFile"){

	$folder="order-attachments"; $tabla="pedidos"; $whereQ="order_id"; $quesquese="pedido";
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/reqUploadComs.php';

} elseif ($action == "getTransportistas" && !empty($_POST['shpW']) && !empty($_POST['from']) && !empty($_POST['to']) && !empty($_POST['bulk']) && is_numeric($_POST['shpW']) && is_numeric($_POST['from']) && is_numeric($_POST['to']) && is_numeric($_POST['bulk'])){
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; $shipWay = $_POST['shpW'];
	$from=mysqli_real_escape_string($alienBD, htmlspecialchars($_POST['from']));
	$to=mysqli_real_escape_string($alienBD, htmlspecialchars($_POST['to']));
	$zFilter=" AND ( (JSON_SEARCH(tarifas, 'all', \"$from\", NULL, '$.*.fr') IS NOT NULL AND JSON_SEARCH(tarifas, 'all', \"$to\", NULL, '$.*.to') IS NOT NULL) OR (JSON_SEARCH(tarifas, 'all', \"0\", NULL, '$.*.fr') IS NOT NULL AND JSON_SEARCH(tarifas, 'all', \"0\", NULL, '$.*.to') IS NOT NULL) )"; $ssWhat="sird, nname";

	$bulk=htmlspecialchars($_POST['bulk']);
	echo 'document.getElementById("bulk'.$bulk.'-transportista-opts").innerHTML=\'<option value="0">CARGANDO...</option>\';';
	if (!empty($_GET['xd'])){ $shipWay = $_GET['xd']; }

	if ($shipWay == 1){ //walk shipping
		if ($get=mysqli_query($alienBD, "SELECT $ssWhat FROM shipping_services WHERE acc_owner=0 AND estado=1$zFilter")){  } else{
			exit(PHP_EOL.'alert("Lo sentimos, ha ocurrido un error al consultar los transportistas disponibles. Por favor cierra la página e intenta nuevamente más tarde."); document.getElementById("bulk'.$bulk.'-transportista-opts").innerHTML=\'<option value="0">SELECCIONA UN MEDIO DE ENTREGA</option>\'; </script>');
		}
	} elseif ($shipWay == 2){ //walk delivery
		if ($get=mysqli_query($alienBD, "SELECT profile_id, delivery_tool FROM walk_delivery WHERE zona='$from'")){  } else{
			exit(PHP_EOL.'alert("Lo sentimos, ha ocurrido un error al consultar los transportistas disponibles. Por favor cierra la página e intenta nuevamente más tarde."); document.getElementById("bulk'.$bulk.'-transportista-opts").innerHTML=\'<option value="0">SELECCIONA UN MEDIO DE ENTREGA</option>\'; </script>');
		}
	} elseif ($shipWay == 3){ //mis medios de envío
		$acid=mysqli_real_escape_string($alienBD, accId_BP(@$_GET['bus'], @$_GET['bridge']));
		if ($get=mysqli_query($alienBD, "SELECT $ssWhat FROM shipping_services WHERE acc_owner='$acid' AND estado=1$zFilter")){  } else{
			exit(PHP_EOL.'alert("Lo sentimos, ha ocurrido un error al consultar los transportistas disponibles. Por favor cierra la página e intenta nuevamente más tarde."); document.getElementById("bulk'.$bulk.'-transportista-opts").innerHTML=\'<option value="0">SELECCIONA UN MEDIO DE ENTREGA</option>\'; </script>');
		}
	} elseif ($shipWay == 4){ //medios de terceros
		$acid=mysqli_real_escape_string($alienBD, accId_BP(@$_GET['bus'], @$_GET['bridge']));
		if ($get=mysqli_query($alienBD, "SELECT $ssWhat FROM shipping_services WHERE pub_use=1 AND estado=1 AND acc_owner != 0 AND acc_owner != '$acid'$zFilter")){  } else{
			exit(PHP_EOL.'alert("Lo sentimos, ha ocurrido un error al consultar los transportistas disponibles. Por favor cierra la página e intenta nuevamente más tarde."); document.getElementById("bulk'.$bulk.'-transportista-opts").innerHTML=\'<option value="0">SELECCIONA UN MEDIO DE ENTREGA</option>\'; </script>');
		}
	} else{ exit($kill); }

	if (mysqli_num_rows($get) == 0){ exit(PHP_EOL.'alert("Lo sentimos, ahora mismo no tenemos transportistas disponibles con ese medio de entrega en los tramos seleccionados."); document.getElementById("bulk'.$bulk.'-transportista-opts").innerHTML=\'<option value="0">SELECCIONA UN MEDIO DE ENTREGA</option>\'; </script>'); }

	$transps=null;
	while ($tt=mysqli_fetch_assoc($get)){
		if ($shipWay == 2){ //walk delivery
			require_once $_SERVER['DOCUMENT_ROOT'] . '/account/dashboard/network/walkDelivery/deliveryTools.php';
			$id=$tt['profile_id']; $name=directProfileName($tt['profile_id'])." (".$dtools[$tt['delivery_tool']].")";
		} else{ //servicios de envío
			$id=$tt['sird']; $name=$tt['nname'];
		}

		$transps.='<option value="'.encode($id).'">'.$name.'</option>';
	}

	if (!empty($transps)){
		exit(PHP_EOL.'document.getElementById("bulk'.$bulk.'-transportista-opts").innerHTML=\''.$transps.'\'; </script>');
	} else{
		exit(PHP_EOL.'alert("Lo sentimos, ahora mismo no tenemos transportistas disponibles con ese medio de entrega en los tramos seleccionados."); document.getElementById("bulk'.$bulk.'-transportista-opts").innerHTML=\'<option value="0">ELIGE OTRO MEDIO DE ENTREGA</option>\'; </script>');
	}

} elseif ($action == "updateValues"){
	#función para el borrador ??
} else{ exit($kill); }

if (!isset($items2ChangeSt)){ echo'</script>'; } ?>