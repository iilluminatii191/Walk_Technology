<?php
function encode($var){ return urlencode(base64_encode(gzdeflate($var))); }
function decode($var){ return gzinflate(base64_decode(urldecode($var))); }

function session_logged(){
	if (!is_null($_COOKIE['walker_session'])) { $wid=$_COOKIE['walker_session'];
		global $authBD; $wid = htmlspecialchars(convert_uudecode($wid));
		$wid = mysqli_real_escape_string($authBD, $wid);

		#Obtención de los datos del usuario visitante
			$search=mysqli_query($authBD, "SELECT wi, acc_id, login_id, ip FROM walkers_id WHERE wi='$wid'");
			$result=mysqli_fetch_assoc($search);

			$wi_log_id = $result['login_id']; //el número de inicio de sesión

			$wi_acc_id = $result['acc_id'];
			$wi_ip = $result['ip'];

		#Búsqueda del registro de inicio de sesión
			if ($wi_log_id > 0 && $wi_acc_id > 0) {
				$login_search=mysqli_query($authBD, "SELECT login_id, account_id, status, ip FROM acc_logins WHERE login_id='$wi_log_id'");
				$login_result=mysqli_fetch_assoc($login_search);

				$li_acc_id = $login_result['account_id'];
				$li_status = $login_result['status'];
				$li_ip = $login_result['ip'];
			}

		#Determinación del Resultado
			if (!empty($login_result)) {
				if ($wi_acc_id == $li_acc_id) { //continuar...
					if ($wi_ip == $li_ip) { //continuar...
						if ($li_status == 2) { //2=sesión iniciada (Según el login_reg)
							return true;
						} else{ return false; }
					} else{ return false; }
				} else{ return false; }
			} else{
				return false;
			}
	}
}

	function getBusinessName($account_id){
		global $accBD;

		$account_id = mysqli_real_escape_string($accBD, htmlspecialchars($account_id));
		$base = mysqli_fetch_assoc(mysqli_query($accBD, "SELECT tipo, dats FROM accounts WHERE wid='$account_id'"));
		$dats=json_decode($base['dats'], true, 512, JSON_BIGINT_AS_STRING);

        if (is_null(@$dats['nf']) AND is_null(@$dats['rs'])) {
            return "EMPRESA <em>(DATOS CORRUPTOS)</em>";
        } else{
            if (is_null(@$dats['nf'])) {
                return mb_strtoupper(trim(@$dats['rs']), 'UTF-8');
            } else{
                return mb_strtoupper(trim(@$dats['nf']), 'UTF-8');
            }
        }
	}

	function getName ($acid, $tipo){ //$tipo es un vestigio.
		global $accBD; $acid = mysqli_real_escape_string($accBD, htmlspecialchars($acid));

		$base = mysqli_fetch_assoc(mysqli_query($accBD, "SELECT tipo, dats FROM accounts WHERE wid='$acid'"));

		if ($base['tipo'] == 0){ //consulta persona
			$dats=json_decode($base['dats'], true, 512, JSON_BIGINT_AS_STRING);

			if (!empty($dats['nm'])) { //nombre
				//return trim(mb_strtoupper(trim($result['nombres'])) . " " . mb_strtoupper(trim($result['a_paterno'])) . " " . mb_strtoupper(trim($result['a_materno'])));
				return mb_strtoupper(trim($dats['nm']));
			} elseif (!empty($dats['nk'])) { //apodo
				return mb_strtoupper(trim($dats['nk']));
			} else{ return "-"; }
		} elseif ($base['tipo'] == 1) { //consulta empresa
			return getBusinessName($acid);
		} else{
			return false;
		}
	}

function getProfileInfo($thisAcc, $mode){
	global $accBD; $thisAcc = mysqli_real_escape_string($accBD, htmlspecialchars($thisAcc));

	$sel = "dats, profile_showname, profile_visibility, profile_image, profile_bio, profile_configs, profile_cont, tipo";
	if ($mode == 0) { $sel .= ", fecha_incorp, fono, fecha_nacimiento"; }
    elseif ($mode == 2){ $sel .= ", following, followers"; }
    elseif ($mode == 3){ $sel .= ", fecha_incorp, fono, fecha_nacimiento, following"; }

    $getBase = mysqli_query($accBD, "SELECT $sel FROM accounts WHERE wid='$thisAcc'");
    return mysqli_fetch_assoc($getBase);
}

function profileShowName($base, $thisAcc){ //para ejecutar esta función, se debe haber invocado previamente a la función getProfileInfo y enviarla mediante la var $base

    if (!empty($base['profile_showname'])){ $showName=$base['profile_showname']; } else{
    	$showName = getName($thisAcc, null);
    }

    return $showName;
}

function getAccountId(){
	global $authBD; if (empty($_COOKIE)){ return null; }

	$wid = mysqli_real_escape_string($authBD, htmlspecialchars(intval(convert_uudecode(@$_COOKIE['walker_session']))));

	$search=mysqli_query($authBD, "SELECT wi, acc_id, login_id, ip FROM walkers_id WHERE wi='$wid'");
	$result=mysqli_fetch_assoc($search);

	if (@$result['acc_id'] > 0){
		return $result['acc_id'];
	} else{ return null; } //else{ header("Location: /"); exit(); }
}

function is_business($bus, $bridge){
	global $accBD, $authBD; $account_id = getAccountId();

	if (isset($bus) && isset($bridge)) {
        $bus = htmlspecialchars(decode($bus)); $bridge = htmlspecialchars(decode($bridge));
        $bus = mysqli_real_escape_string($accBD, $bus);
        $bridge = mysqli_real_escape_string($accBD, $bridge);

        $child_id = $bus;
        $bridge_id = $bridge;

        $get_edge = mysqli_query($accBD, "SELECT cta_padre, cta_child, estado FROM accounts_edge WHERE edge_id='$bridge'");
        $bridge = mysqli_fetch_assoc($get_edge);

        if (!empty($bridge)){
            if ($bridge['cta_padre'] == $account_id && $bridge['cta_child'] == $bus) {
                if ($bridge['estado'] == 0) { //0=Activo | 1=Deshabilitado
                	return true;
                } else{ return false; }
            } else{ return false; }
        } else{ return false; }
	} else{ return false; }
}

function accId_BP ($bus, $bridge){
	global $accBD, $authBD; if (session_logged($_COOKIE['walker_session'])){

	if (!empty($bus) && !empty($bridge) && is_business($bus, $bridge) == true){
		$account_id = decode($bus);
	} else{ $account_id = getAccountId(); }

	$account_id = htmlspecialchars($account_id);
	$account_id = mysqli_real_escape_string($accBD, $account_id);

	return $account_id; } else{ exit(); }
}

function toPercent($val){ return $val / 100; }
function checkAccTarifas($accountId){
	global $accBD;

	#TARIFAS ESTÁNDAR
		$tarifas['pr']=toPercent(7.99); //PRODUCTOS
		$tarifas['sv']=toPercent(8.99); //SERVICIOS
		$tarifas['ss']=toPercent(9.99); //SERVICIO DE ENVÍO (SHIPPING SERVICES)
		$tarifas['wd']=toPercent(3.65); //WALK DELIVERY
		$tarifas['pl']=toPercent(3.65); //PAYLINK

	#OBTENER TARIFAS ESPECÍFICAS
		$acid=mysqli_real_escape_string($accBD, htmlspecialchars($accountId));
		$q=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT subscription, convenio FROM accounts WHERE wid='$acid'"));
		if (!empty($q['convenio'])){
			$nConv=mysqli_real_escape_string($accBD, $q['convenio']);
			$cq=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cuentas, tarifas FROM acc_convenios WHERE no_convenio='$nConv'"));

			if (!empty($cq['cuentas']) && !empty($cq['tarifas'])){
				#VERIFICAR QUE LA CUENTA PERTENEZCA AL ACUERDO
					$ctas=explode(";", $cq['cuentas']);
					foreach ($ctas as $cta){ if ($cta == $acid){ $ok=true; break; } }

				#DECODIFICAR Y SOBREESCRIBIR TARIFAS
					if (@$ok == true){
						$tarifas=json_decode($cq['tarifas'], true, 512, JSON_BIGINT_AS_STRING);
					}
			}
		} elseif ($q['subscription'] > 0){
			if ($q['subscription'] == 1){ //PLAN MEDIO
				$tarifas['pr']=toPercent(7.69); //PRODUCTOS
				$tarifas['sv']=toPercent(8.69); //SERVICIOS
				$tarifas['ss']=toPercent(9.69); //SERVICIO DE ENVÍO (SHIPPING SERVICES)
				$tarifas['wd']=toPercent(3.65); //WALK DELIVERY
				$tarifas['pl']=toPercent(3.65); //PAYLINK
			} else{ //PLAN AVANZADO
				$tarifas['pr']=toPercent(7.49); //PRODUCTOS
				$tarifas['sv']=toPercent(8.49); //SERVICIOS
				$tarifas['ss']=toPercent(9.49); //SERVICIO DE ENVÍO (SHIPPING SERVICES)
				$tarifas['wd']=toPercent(3.65); //WALK DELIVERY
				$tarifas['pl']=toPercent(3.65); //PAYLINK
			}
		}

	return $tarifas;
}

function getWalkerId(){ //obtener el número de visitante (walker_id)
	return htmlspecialchars(convert_uudecode($_COOKIE['walker_session']));
}

$emptyResult='{ "result" : 0 }';
function createPayRequest($orderId, $amount, $account, $useOrderId, $creatWay, $action, $tmpId){
	global $emptyResult, $moneyBD, $fecha_actual, $accBD;

	if (!empty($orderId) && $useOrderId == true){ //Obtener monto según total del pedido
		$useOrdersDB=true; require dirname($_SERVER['DOCUMENT_ROOT'], 1).'/paylink.walktechnology.com' . '/core.php';

		$order_id=mysqli_real_escape_string($ordersBD, htmlspecialchars($orderId));
		$oInfo=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT customer, total FROM pedidos WHERE order_id='$order_id'"));

		$amount = $oInfo['total']; $account = $oInfo['customer']; $orderId = $order_id; $creatWay=0;
		if ($account == 0){ $masterShoppingFix=true; } //fix para compras asignadas a la cuenta walk (master)
	} elseif ($amount > 0 && !empty($account)){
		$amount = $amount; $account = $account; $orderId = @$orderId;
	} else{ return $emptyResult; }

	if (!empty($amount) && (isset($masterShoppingFix) OR !empty($account))){
		require_once dirname($_SERVER['DOCUMENT_ROOT'], 1).'/paylink.walktechnology.com' . '/core.php';

		$amount = mysqli_real_escape_string($moneyBD, htmlspecialchars($amount));
		$account = mysqli_real_escape_string($moneyBD, htmlspecialchars($account));
		$creatWay = mysqli_real_escape_string($moneyBD, htmlspecialchars($creatWay));
		$orderId = mysqli_real_escape_string($moneyBD, htmlspecialchars(@$orderId));
		$action = mysqli_real_escape_string($moneyBD, htmlspecialchars($action));
		$tmpId = mysqli_real_escape_string($moneyBD, htmlspecialchars($tmpId));

		if ($creatWay != 0 && $creatWay != 2){
			$single2id=$account;
		} else{ $single2id=null; }

		if ($creatWay == 0){ //pedido
			$fecha_expiracion=date("Y-m-d H:i:s", strtotime($fecha_actual."+ 12 hours"));
		} else{
			$fecha_expiracion=date("Y-m-d H:i:s", strtotime($fecha_actual."+ 7 days"));
		}

		//$salt = random_int(0, 9999999999); $formato = '%H%d%M%m%S%Y'; $strf = strftime($formato); //hora - dia - minuto - mes - segundos - año
		//$ref_id=$strf."0".$salt;

		$orderId=intval($orderId); $action=intval($action);
		 mysqli_query($moneyBD, "INSERT INTO pay_requests (account, pais, amount, divisa, creation_way, order_id, single2id, fecha_creacion, fecha_expiracion, ending_action, temp_rq_id) VALUES ('$account', '1', '$amount', '1', '$creatWay', '$orderId', '$single2id', '$fecha_actual', '$fecha_expiracion', '$action', '$tmpId')");
		$payId=mysqli_insert_id($moneyBD);

		if ($payId > 0){
			return '{"result": "'.encode($payId).'" }';
		} else{ return $emptyResult; }
	}
}

#WALK WALLET
	function wwGetCartola($account, $mm, $aa){
		global $moneyBD;
		$account=mysqli_real_escape_string($moneyBD, htmlspecialchars($account));
		$aa=mysqli_real_escape_string($moneyBD, htmlspecialchars($aa));
		$mm=mysqli_real_escape_string($moneyBD, htmlspecialchars($mm));

		$cartola=mysqli_fetch_assoc(mysqli_query($moneyBD, "SELECT id_cartola, movimientos FROM ww_cartolas WHERE account='$account' AND año='$aa' AND mes='$mm'"));
		if (empty($cartola)){ return null; } else{ return $cartola; }
		//SELECT ww_abonos.mov_anterior, ww_abonos.mov_id, ww_abonos.pc_año, ww_abonos.pc_mes, ww_abonos.movement_date, ww_abonos.estado, ww_abonos.flow_type, ww_abonos.flow_id, ww_abonos.divisa, ww_abonos.amount, ww_cargos.mov_anterior, ww_cargos.mov_id, ww_cargos.pc_año, ww_cargos.pc_mes, ww_cargos.movement_date, ww_cargos.estado, ww_cargos.divisa, ww_cargos.amount FROM ww_abonos, ww_cargos WHERE ww_abonos.account=0 AND ww_cargos.account=0 ORDER BY ww_abonos.movement_date AND ww_cargos.movement_date DESC
	}

	function ww_checkSaldoReal($acc, $forUpdate){
		global $moneyBD; $acc=mysqli_real_escape_string($moneyBD, htmlspecialchars($acc));
		if ($forUpdate==true){ $forUpdate="FOR UPDATE"; } else{ $forUpdate=null; }

		$cartola=mysqli_fetch_assoc(mysqli_query($moneyBD, "SELECT movimientos FROM ww_cuentas WHERE id_cta='$acc' $forUpdate"));
		if (!empty($cartola)){ $mov=json_decode($cartola['movimientos'], true, 512, JSON_BIGINT_AS_STRING); }
		
		if (!empty(@$mov)){
			$saldo=0;
			foreach ($mov as $mKey => $data){
				if ($data['tp'] == 1){ $saldo=$saldo+$data['amount']; }
				elseif ($data['tp'] == 0){ $saldo=$saldo-$data['amount']; }
			}

			return $saldo;
		} else{ return 0; }

		//$get=mysqli_fetch_assoc(mysqli_query($moneyBD, "SELECT SUM(ww_abonos.amount - ww_cargos.amount) AS saldo FROM ww_abonos, ww_cargos WHERE ww_abonos.account='$acc' AND ww_cargos.account='$acc' AND ww_abonos.estado=0 AND ww_cargos.estado=0 $forUpdate"));
		//return $get['saldo'];
	}

	function ww_checkSaldoCache($acc){
		global $accBD; $acc=mysqli_real_escape_string($accBD, $acc);
	
        $s=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cache FROM accounts WHERE wid='$acc'"));
        $cache=json_decode($s['cache'], true, 512, JSON_BIGINT_AS_STRING);

        return @$cache['wcash'];
	}

	function updateSaldoCache($acc, $amount){
		$acc=mysqli_real_escape_string($accBD, $acc);

        $s=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cache FROM accounts WHERE wid='$acc' FOR UPDATE"));
        $cache=json_decode($s['cache'], true, 512, JSON_BIGINT_AS_STRING);

        $cache['wcash']=$amount; $newCache=mysqli_real_escape_string($accBD, json_encode($cache));
		mysqli_query($accBD, "UPDATE accounts SET cache='$newCache' WHERE wid='$acc'");
	}

	function addMove2Acc($acc, $data){
		global $moneyBD; $acc=mysqli_real_escape_string($moneyBD, htmlspecialchars($acc));

		$cartola=mysqli_fetch_assoc(mysqli_query($moneyBD, "SELECT movimientos FROM ww_cuentas WHERE id_cta='$acc' FOR UPDATE"));
		$mov=json_decode($cartola['movimientos'], true, 512, JSON_BIGINT_AS_STRING);
		if (!empty($mov)){ $mK=array_key_last($mov)+1; } else{ $mK=1; }

		$mov[$mK]=$data;

		mysqli_query($moneyBD, "UPDATE ww_cuentas SET movimientos='$mov' WHERE id_cta='$acc'");
	}

#TRANSBANK WEBPAY API
function get_ws($data,$method,$type,$endpoint){
    $curl = curl_init();
    if($type=='live'){
		$TbkApiKeyId='597055555532';
		$TbkApiKeySecret='579B532A7440BB0C9079DED94D31EA1615BACEB56610332264630D42D0A36B1C';
        $url="https://webpay3g.transbank.cl".$endpoint;//Live
    }else{
		$TbkApiKeyId='597055555532';
		$TbkApiKeySecret='579B532A7440BB0C9079DED94D31EA1615BACEB56610332264630D42D0A36B1C';
        $url="https://webpay3gint.transbank.cl".$endpoint;//Testing
    }
    curl_setopt_array($curl, array(
      CURLOPT_URL => $url,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => $method,
      CURLOPT_POST => true,
      CURLOPT_POSTFIELDS => $data,
      CURLOPT_HTTPHEADER => array(
        'Tbk-Api-Key-Id: '.$TbkApiKeyId.'',
        'Tbk-Api-Key-Secret: '.$TbkApiKeySecret.'',
        'Content-Type: application/json'
      ),
    ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);
    //echo $response;
    return json_decode($response, true, 512, JSON_BIGINT_AS_STRING);
}

#CHEQUEOS DE LO QUE SE VA A PAGAR
function killRt($code, $extraM){
	$error=array(); $error['error']=$code; $error['extraMSG']=$extraM;
	return $error;
}
function check($ACTION){
	global $moneyBD, $ordersBD, $_GET, $basis, $payId; $actionCum=array();
	//function killRt($n){ exit('<script> window.location.href="/payment-zone/?payId='.$payId.'&error='.$n.'"; </script>'); }
	#######################
	# ACTION:
	# 0 = SOLO VERIFICAR QUE TODO ESTÉ DISPONIBLE/OK
	# 1 = VERIFICAR Y RESERVAR (SI APLICA)
	#######################
	if ( !($ACTION == 0 OR $ACTION == 1) ){ exit(); }

	#0: PEDIDOS
		if ($basis['creation_way'] == 0){
			if (empty($basis['order_id'])){ killRt(12, 1); }
			$thisOrderId=mysqli_real_escape_string($ordersBD, htmlspecialchars($basis['order_id']));

			$msPedido=mysqli_query($ordersBD, "SELECT estado, content FROM pedidos WHERE order_id='$thisOrderId'");
			if (mysqli_error($ordersBD)){ killRt(12, 1); }
			
			$pedido=mysqli_fetch_assoc($msPedido);
			if (empty($pedido)){ killRt(12, 1); }

			if ($pedido['estado'] == 1){
			 	killRt(12, 2); //pagado
			} elseif ($pedido['estado'] == -1){
				killRt(12, 3); //borrador
			} elseif ($pedido['estado'] != 0){
				killRt(12, 4); //otro estado
			}

			$orderCT=json_decode($pedido['content'], true, 512, JSON_BIGINT_AS_STRING);
			foreach ($orderCT as $itemKey => $arr1){ //item key es solo la referencia, no el id del ítem
				if ($itemKey == "shipping"){ continue; }
				$ct=$arr1['cont'];

				######
				## Productos:
				## RETENCIÓN DE INVENTARIO LIMITADO (SI APLICA)
				######
					if ($ct['itmType'] == 1) { //si es un producto...
						$actionCum[$itemKey]['tp']="stock"; //la verificación de este ítem correspondía a STOCK (producto)

						if ($ct['quantit'] > 0) { //y la cantidad a comprar es mayor a 0 (se supone que si no se compra cuantitativamente, no hay cantidad...)
							$oferta=mysqli_real_escape_string($ordersBD, htmlspecialchars(intval($arr1['cartOriginal']['offer'])));

							$inv=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT acc_owner, stock, stock_type, estado FROM pr_inventory WHERE inventor_id='$oferta' AND estado_pub=1"));
							if (empty($inv)){ killRt(12, 5); } //una oferta ya no se encuentra o bien no está activa

							if ($inv['stock_type'] != 0){ continue; } //si stock no es limitado, continuar al siguiente ítem | limitado == 0

							#SI EL STOCK DE ESTA OFERTA ES SUFICIENTE PARA CUBRIR LA CANTIDAD A COMPRAR...
								if ($inv['stock'] >= $ct['quantit']){
									
									if ($ACTION == 0){
										$actionCum[$itemKey]['r']=true; //indica que el stock para este ítem está OK
									} elseif ($ACTION == 1){
										$actionCum[$itemKey]['r']="simple"; //indica que el stock únicamente de la oferta es suficiente (no es necesario el mapeo de inventario)
									}

								} else{ //si el stock de esta oferta por si sola no es suficiente para cubrir esta demanda, consultar el stock máximo mediante la api

									$result = array();
									$ch = curl_init("walktechnology.cl/api/PR_maxStock.php?$apiKeys&pid=".$ct['itmNumb']."&adrid=".$arr1['address_id']."&stk=".$inv['stock']."&stkt=".$inv['stock_type']."&slr=".$inv['acc_owner']."&stIt=".$inv['estado']);
									curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
									curl_setopt($ch, CURLOPT_HEADER, 0);
									$result = curl_exec($ch);
									curl_close($ch); if (empty($result)){ killRt(12, 6); } //error interno
									
									$result = json_decode($result, true, 512, JSON_BIGINT_AS_STRING);
									$stockMax=floatval($result['maxStock']); //en el caso de que el stock máximo devuelto sea menor al stock de inventario que consultamos (puede suceder si por ejemplo alguien compró o retuvo mientras se hacía esta consulta), el que manda es el stock máximo (porque es el dato que está más fresco y contiene una cobertura más "amplia" de la disponibilidad de stock de este producto)

									if ($stockMax >= $ct['quantit']){

										if ($ACTION == 0){ $actionCum[$itemKey]['r']=true; } //indica que el stock para este ítem está OK
										elseif ($ACTION == 1){ $actionCum[$itemKey]['r']="hard"; } //indica que el stock requiere inventario de múltiples ofertas

									} else{ //indica que el stock es insuficiente (para ambos casos es el mismo argumento FALSE)

										$actionCum[$itemKey]['r']=false;

									}

								}

						} else{
							//nada....
						}
					}

				######
				## Servicios / Productos a Medida:
				## RETENCIÓN DE AGENDA (HORAS)
				######
					if ($ct['itmType'] == 2){ //si es un servicio...
						$actionCum[$itemKey]['tp']="agenda"; //la verificación de este ítem correspondía a la AGENDA

						$data = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT seller_id, stock_loc, loc_type, adr_id, estructura, disponibilidad, requisitos, price_configs, shipping_configs, photos, agenda, msg_plantilla, facturable, walk_del FROM sv_plantillas WHERE t_id='$svid' AND estado=1"));
						$agenda = json_decode($data['agenda'], true, 512, JSON_BIGINT_AS_STRING);
						if (empty($agenda)){ continue; }

							$act=strtotime(date("Y-m-d", time())); $horaActual=strtotime(date("H:i", time()));
							if (!empty(@$agenda[0])){
								foreach ($agenda[0] as $key => $ctt){
									if (isset($ctt['ret'])){ //si la hora está retenida... (las horas se retienen cuando alguien va a hacer el pago)
										if ($ctt['ret'] == 0){ //retención objetable (cuando el pago se inició pero no se ha recibido respuesta)
											//Si la retención fue hace más de 1 hora, debe ser ignorada y desretenida
											if ($act > strtotime(date("H:i", strtotime($ctt['retDt']."+ 1 hours")))){
												//eliminar retención ya que ha transcurrido demasiado rato
													if (!isset($updatedAgenda)){ $updatedAgenda=$agenda; }
													unset($updatedAgenda[0][$key]['ret']);
													unset($updatedAgenda[0][$key]['retDt']);
													unset($updatedAgenda[0][$key]['retBy']);

													$toUploadAgenda=mysqli_real_escape_string($alienBD, json_encode($updatedAgenda));
													mysqli_query($alienBD, "UPDATE agenda='$toUploadAgenda' FROM sv_plantillas WHERE t_id='$svid'");

												//continuar el chequeo de las horas
													continue;
											}
										} elseif ($ctt['ret'] == 1){ continue; } //retención no objetable (pago en verificación)
										elseif ($ctt['ret'] == 2){ continue; } //hora agendada (pagada). se conserva el registro por si antes de llegar al día agendado, se genera una reversa del agendamiento
									}

									if ($act == strtotime($ctt['dia'])){ 
										$fecha="Hoy";
										
										//dar tolerancia de 1 hora
										$thisHoraEn15Min=strtotime(date("H:i", strtotime($ctt['hora']."+ 15 minutes")));
										if ($horaActual > $thisHoraEn15Min){ continue; }
										else{ $fecha.=" (hora vencida)"; }
									}
									elseif ($act > strtotime($ctt['dia'])){ continue; }
									else{ $fecha=date("d/m/Y", strtotime($ctt['dia'])); } $agOk=true;
									if ($ctt['valor'] > 0){ $precio=" (+$".number_format($ctt['valor'], 0, ',', '.').")"; } else{ $precio=null; } echo'
									
									<input type="radio" name="agenda" id="agOpt'.$key.'" value="'.$key.'" '.$rq.'>
									<label for="agOpt'.$key.'" class="w-100p" style="/*line-height: 27px;*/">'.$fecha.' a las '.$ctt['hora'].'hrs.'.$precio.'</label>';
								}
							}
					}
			}
		}

	#2: PAGO EXTRA DE PEDIDO
		//OBTENER DATOS DEL PEDIDO
		//CARGAR REGISTRO DE PAGOS Y DECODIFICARLO
		//REVISAR ESTADO DEL PAGO (POR EJEMPLO QUE NO SE HAYA ANULADO POR EL VENDEDOR, QUE SIGA EN ESTADO ESPERANDO PAGO..., SINO DEVOLVER FALSE)
		//ACUMULAR RESPUESTA Y LIBERAR MEMORIA


	###################
	## EJECUTAR/DEVOLVER RESPUESTA
	###################

		if ($ACTION == 0){
			// code...
		} elseif ($ACTION == 1){
			// code...
		} else{ exit(); }

	//temporalmente, devolver true para evitar errores derivados de que la función se encuentre incompleta
		return true;

}
?>