<?php $useOrdersDB=true; $useAdsDB=true;
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1).'/paylink.walktechnology.com' . '/core.php';

$errorLink="/payment-zone/?payId=".urlencode($_GET['vrfy'])."&error=";
function error($n){
	global $_GET;
	exit('<script> window.location.href="/payment-zone/?error='.$n.'&payId='.urlencode($_GET['vrfy']).'"; </script>'.PHP_EOL.'</body></html>');
}
#CHEQUEAR PAY REQUEST
if (!empty($_GET['vrfy'])){
	$payId = mysqli_real_escape_string($moneyBD, htmlspecialchars(decode($_GET['vrfy'])));

	$payInfo=mysqli_fetch_assoc(mysqli_query($moneyBD, "SELECT account, amount, divisa, medio_dpago, useSaldo, creation_way, order_id, single2id, fecha_expiracion, estado, pagador, autorizador, ending_action, temp_rq_id, finish_url FROM pay_requests WHERE pay_id='$payId'"));
	if (empty($payInfo)){ header("Location: ".$errorLink."5"); }
} else{ header("Location: //www.walktechnology.com/"); exit(); }
if ($payInfo['useSaldo'] == true){ $okWW=true; }

#INDICAR AL USUARIO QUE ESPERE UN MOMENTO Y NO CIERRE ?>
	<!DOCTYPE html>
	<html>
	<head>
	    <meta charset="utf-8">
	    <title>Procesando Pago | Walk Technology</title>
	    <meta name="viewport" content="user-scalable=no, width=device-width, initial-scale=1">
	    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>
	    <link rel="shortcut icon" href="<?=$assetsLink?>ico/120x120.ico" type="image/vnd.microsoft.icon" />
	    <link rel="apple-touch-icon" sizes="120x120" href="<?=$assetsLink?>ico/120x120.png">
	    <link rel="icon" type="image/png" sizes="32x32" href="<?=$assetsLink?>ico/32x32.png">
	    <link rel="icon" type="image/png" sizes="16x16" href="<?=$assetsLink?>ico/16x16.png">
	    <meta name="theme-color" content="#5F00E5">
	    <meta name="keywords" content="">
	    <meta name="author" content="Hannss Pusch">
	    <link rel="stylesheet" type="text/css" href="<?=$assetsLink?>css/foundation.css">
	    <link rel="stylesheet" type="text/css" href="<?=$assetsLink?>css/matrix.css">
	    <style>
	        @font-face { font-family: Titillium-Light; src: url(/fonts/Titillium-Light.otf); font-display: fallback; }
	        @font-face { font-family: Titillium-Bold; src: url(/fonts/Titillium-Bold.otf); font-display: fallback; }
	    </style>
	</head>

	<header class="desktop-only" style="background-color: transparent;">
	    <div class="side-x">
	        <label for="mobile-button" style="visibility: hidden;"><img class="mobile-nav-open" src="<?=$assetsLink?>images/bars.svg" alt="MENÚ" style="height: 45px;"></label>
	        <input type="checkbox" id="mobile-button" class="button-controller"/>
	        <div class="mobile-navcontent white-background"></div>
	    </div>
	    <div class="side-a mobile-center">
	        <div class="logo-label" style="background-color: #5F00E5 !important;"></div>
	        <a><img src="<?=$assetsLink?>logo/logo.png"></a>
	    </div>
	</header>
	<div class="head-margin mobile-only-flex" style="visibility: hidden;"><div class="sombra" style="height: 22px; width: 100%; opacity: 0.45; position: absolute;"></div></div>

	<header class="mobile-only-flex" style="background-color: transparent;">
	    <div class="side-x">
	        <label for="mobile-button" style="visibility: hidden;"><img class="mobile-nav-open" src="<?=$assetsLink?>images/bars.svg" alt="MENÚ" style="height: 45px;"></label>
	        <input type="checkbox" id="mobile-button" class="button-controller"/>
	        <div class="mobile-navcontent white-background"></div>
	    </div>
	    <div class="side-a mobile-center">
	        <div class="logo-label" style="background-color: #5F00E5 !important;"></div>
	        <a><img src="<?=$assetsLink?>logo/logo.png"></a>
	    </div>
	</header>

	<body style="background: linear-gradient(rgba(24, 6, 46, .3),rgba(24, 6, 46, .3)), url(<?=$assetsLink?>images/12401.jpg); background-repeat: no-repeat; background-size: cover;min-height: 100vh;">
	    <div class="breadcrumb desktop-only" style="visibility: hidden;"></div>
	    <div class="mobile-only"><span style="margin-bottom: 100px !important;display: block;visibility: hidden;">fgdsg</span></div>

	    <div class="mob-border0-container" style="margin: 7% 9% 7% 9%;padding: 30px;">
	        <div class="grid-x" style="background: #000058c9;padding: 70px;border-radius: 20px;border: solid;">
	            <div class="large-3 medium-4 small-12 centr-centro-pag">
	                <img src="<?=$assetsLink?>loading.svg" style="width: 178px;">
	            </div>
	            <div class="large-9 medium-8 small-12">
	                <span style="font-family: Titillium-Bold;font-size: 2.4em;display: block;line-height: 39px;letter-spacing: .7px;margin-bottom: 14px;">Por favor espera mientras procesamos el pago</span>
	                <span style="font-family: 'Titillium-Light';font-size: 2em;display: block;font-style: italic;">Esto puede tardar unos instántes</span>

	                <span style="font-family: 'Titillium-Light';font-size: 2em;display: block;text-align: end;margin-top: 30px;font-weight: bold;color: azure;"><u>NO CIERRES LA PÁGINA</u></span>
	            </div>
	        </div>
	    </div>
	<?php $endHTML=PHP_EOL.'</body></html>';

#DEFINIR FUNCIÓN OK AUTH (ACCIONES DERIVADAS DE LA APROBACIÓN DEL PAGO)
	function okAuth($amount, $montoAutorizado){
		global $payInfo, $payId; $mv=array(); $mv['what']="mov";
		$mv[0]=$payInfo['pagador']; $mv[1]=$payInfo['autorizador']; $mv[2]=$amount;
		$total=(floatval($amount) + floatval($montoAutorizado));

		$flowType=$payInfo['creation_way'];
		if ($flowType == 0){ //PAGO DE PEDIDO (N/A MOV., SOLO WW)

			$orderId=@$payInfo['order_id'];

			//SI PAGO SE REALIZA MEDIANTE WW, SOLICITAR CARGO
				if ($amount > 0){
					$mv[3]=1;
					$mv[4]=0;
					$mv[5]=$orderId;
					$mv[6]=0; //cliente no paga comisión (son los vendedores)
					$mv[7]=null;
					$mv[8]=null;
					$payStatus=vinedoWM("INSERT", $mv, 0);
					if ($payStatus != true){ return $payStatus; } else{ $wwOn=true; }
				}

			//CAMBIAR EL ESTADO DEL PEDIDO A PAGADO Y ACTUALIZAR INVENTARIO SI APLICA
				if (!empty($orderId)){
					if (mysqli_query($ordersBD, "UPDATE pedidos SET estado=1 WHERE order_id='$orderId'")){
						//Actualizar el inventario si aplica (con fe de que se actualizaron, 2 intentos por si acaso)
						

						//Devolver respuesta aprobatoria
							return true;
					} elseif (isset($wwOn)){ //crear movimiento de anulación
						$mv[3]=2;
						$mv[4]=3;
						$mv[5]=$orderId;
						$mv[6]=0; //cliente no paga comisión (son los vendedores)
						$mv[7]="3,"; //anulación de pago
						$mv[8]=null;
						$rollbackStatus=vinedoWM("INSERT", $mv, 0);
						if ($rollbackStatus != true){ return -2; } //error -1 es para que visualmente se le indique al cliente que nos contacte, que ocurrió un error interno. Si se pagó parcialmente con webpay, hacer reversa.
					} else{
						return 0;
					}
				}

			################################################################
			### LOS ABONOS SE HACEN AL CONFIRMAR LA RECEPCIÓN DEL PEDIDO ###
			################################################################


		} elseif ($flowType == 1){ //PAYLINK (Enlace/solicitud de pago; tipo transferencia)

			#PAGADOR (TERCERO): SI HAY UN MONTO A PAGAR CON WW, DESCONTAR ESE MONTO
				if ($amount > 0){
					$mv[3]=1;
					$mv[4]=3;
					$mv[5]=intval($payId);
					$mv[6]=0; //cliente no paga comisión (en este caso lo hace el receptor)
					$mv[7]="cd:".intval($payInfo['single2id']).","; //dejar como comentario cuenta destino
					$mv[8]=!empty(intval(@$payInfo['single2id'])) ? profileShowName(null, intval($payInfo['single2id'])) : null; //nombre público del destinatario
					$payStatus=vinedoWM("INSERT", $mv, 0);
					if ($payStatus != true){ return $payStatus; } else{ $wwOn=true; }
				}

			#DESTINATARIO: ABONAR A LA CUENTA DE DESTINO Y DESCONTAR COMISIÓN POR ENLACE DE PAGO EN BASE A TARIFA DE LA CUENTA DESTINO
				#REVISAR TARIFA DE LA CUENTA DE DESTINO
					$thisTarifas=checkAccTarifas(intval($payInfo['single2id']));

				#ABONAR
					$mv[0]=$payInfo['single2id'];
					$mv[2]=$total;
					$mv[3]=2;
					$mv[4]=3;
					$mv[5]=intval($payId);
					$mv[6]=($total * $thisTarifas['pl']);
					$mv[7]="co:".intval($payInfo['pagador']).",cp:".$thisTarifas['pl'].","; //cuenta origen | cp = comisión porcentaje
					$mv[8]=!empty(intval($payInfo['pagador'])) ? profileShowName(null, intval($payInfo['pagador'])) : null; //nombre público del pagador
					$payStatus=vinedoWM("INSERT", $mv, 0);

					if ($payStatus != true){  //si no se pudo abonar lo cobrado...

						if (isset($wwOn)){ //anular el cargo/cobro (cliente; cuenta origen)
							$mv[0]=$payInfo['pagador'];
							$mv[2]=$amount; //el mismo monto que había sido cargado al ww
							$mv[3]=2;
							$mv[4]=2;
							$mv[5]=intval($payId);
							$mv[6]=0; //no aplica la comisión ni reversa de comisión
							$mv[7]="3,"; //anulación de pago
							$mv[8]=null;
							$rollbackStatus=vinedoWM("INSERT", $mv, 0);
							if ($rollbackStatus != true){ return -2; }
						} else{ return $payStatus; }

					} else{ return true; }

		} elseif ($flowType == 2){ //PAGO EXTRA DE PEDIDO

			#OBTENER LISTA DE CARGOS EXTRAS DEL PEDIDO
				$orderId=@$payInfo['order_id'];
				$thisPedido=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT extra_fees FROM pedidos WHERE order_id='$orderId'"));
				if (empty($thisPedido)){ return -3;/*error(5);*/ }

			#BUSCAR ESTE PAGO EN LA LISTA
				$extraFees=json_decode($r['extra_fees'], true, 512, JSON_BIGINT_AS_STRING);
				if (!empty($extraFees)){
					foreach ($extraFees as $xfKey => $data){
						if (@$data['estado'] != 0){ continue; }

						if (@$data['payId'] == $payId){
							#ACTUALIZAR ESTADO
								$extraFees[$xfKey]['estado']=true; //0=pendiente | 1=pagado
								$extraFees[$xfKey]['monto']=$total; //por seguridad el monto que vale es el que se recibe
								$updatedFees=mysqli_real_escape_string($ordersBD, json_encode($extraFees));
								//había un single2id en el código antiguo (vestigio basura??)

							#SI SE DEBE CARGAR ALGO AL WW, EJECUTAR CARGO
								if ($amount > 0){
									$mv[3]=1;
									$mv[4]=4;
									$mv[5]=intval($orderId)."-".$xfKey;
									$mv[6]=0;
									$mv[7]=null;
									$mv[8]=!empty(intval(@$data['sellr'])) ? profileShowName(null, intval($data['sellr'])) : null;
									$payStatus=vinedoWM("INSERT", $mv, 0);
									if ($payStatus != true){ return $payStatus; }
								}

							#GUARDAR CAMBIOS
								if (mysqli_query($ordersBD, "UPDATE pedidos SET extra_fees='$updatedFees' WHERE order_id='$orderId'")){
									return true;
								} else{ return false; }

								break;
						}
					}
				} else{ return -3;/*error(5);*/ }

		} elseif ($flowType == 3){ //RECARGA a sí mismo (abono directo)

			$ctasDestino[1]['cta']=$payInfo['account'];
			$ctasDestino[1]['am']=$payInfo['amount']; $orderId=@$payInfo['order_id'];

			$movLabel="Recarga de Saldo";

		} elseif ($flowType == 4){ //anuncio (proceso similar al del pedido)

			$orderId=@$payInfo['order_id'];

			//SI PAGO SE REALIZA MEDIANTE WW, SOLICITAR CARGO
				if ($amount > 0){
					$mv[3]=1;
					$mv[4]=5;
					$mv[5]=$orderId;
					$mv[6]=0; //no aplica la comisión en los anuncios, el beneficiario directo es walk
					$mv[7]=null;
					$mv[8]=null;
					$payStatus=vinedoWM("INSERT", $mv, 0);
					if ($payStatus != true){ return $payStatus; } else{ $wwOn=true; }
				}

			//CAMBIAR EL ESTADO DEL ANUNCIO A PAGADO
				if (!empty($orderId)){
					if (mysqli_query($adsBD, "UPDATE ads SET estado=1 WHERE ad_id='$orderId'")){
						return true;
					} elseif (isset($wwOn)){ //crear movimiento de anulación
						$mv[3]=2;
						$mv[4]=3;
						$mv[5]=$orderId;
						$mv[6]=0; //cliente no paga comisión (son los vendedores)
						$mv[7]="3,"; //anulación de pago
						$mv[8]=null;
						$rollbackStatus=vinedoWM("INSERT", $mv, 0);
						if ($rollbackStatus != true){ return -2; } //error -1 es para que visualmente se le indique al cliente que nos contacte, que ocurrió un error interno. Si se pagó parcialmente con webpay, hacer reversa.
					} else{
						return 0;
					}
				}

		} else{
			return false;/*error(1);*/
		}

		//foreach ($ctasDestino as $indx => $m){ $tarifas[$m['cta']]=checkAccTarifas($m['cta']); }
	}

	function finishNredir(){
		global $_GET, $payInfo; /*$action, */
		//if (isset($action)){ exit($action); }
		/*else*/if (!empty(@$_GET['auth'])){ exit('<script> window.location.href="'.decode(base64_decode($_GET['auth'])).'"; </script>'.PHP_EOL.'</body></html>'); } //es el finishURL
		elseif (!empty(@$payInfo['finish_url'])){ exit('<script> window.location.href="'.urlencode($payInfo['finish_url']).'"; </script>'.PHP_EOL.'</body></html>'); }
		elseif ($payInfo['ending_action'] == 1 OR $payInfo['ending_action'] == 1.1){ //redireccionar al pedido para generar las ordenes de transporte
			$loc=null;
			if ($payInfo['ending_action'] == 1){
				exit('<script> window.location.href="'.$loc.'"; </script>'.PHP_EOL.'</body></html>');
			} else{
				exit('<script> window.location.href="'.$loc.'"; </script>'.PHP_EOL.'</body></html>');
			}
		} else{ exit('<script> window.location.href="/payment-zone/result/?f='.urlencode($_GET['vrfy']).'"; </script>'.PHP_EOL.'</body></html>'); }
		exit(); //por si acaso...
	}

#VERIFICAR QUE EL PAGO ESTÉ CORRECTO, SINO REDIRIGIR AL INICIO DEL PAGO E INFORMAR DEL ERROR
if (@$medio == 0 && @$proc == "subtle" && $payInfo['medio_dpago'] == 0){ //Pago full con Walk Wallet
	$okWW=true; $fullWW=true;
} elseif (@$_GET['w'] == 3 && $payInfo['medio_dpago'] == 3 && !empty($_POST['token_ws'])){

	//ESPERAR 1.5 SEGUNDOS
		sleep(1.5);

	//OBTENER EL RESULTADO DE LA TRANSACCIÓN
		$token = filter_input(INPUT_POST, 'token_ws');
        $data=''; $method='GET'; $type='sandbox';
		$endpoint='/rswebpaytransaction/api/webpay/v1.0/transactions/'.$token;
		
        $response = get_ws($data,$method,$type,$endpoint);

        if (empty($response)){ //no hay respuesta (error 1)
			mysqli_query($moneyBD, "UPDATE pay_requests SET estado='-1' WHERE pay_id='$payId'");
			error(1);

        } elseif ($response['status'] != 'AUTHORIZED'){ //TRX RECHAZADA (error 3)
			$TB_payId=decode($response['buy_order']);
			$result=mysqli_real_escape_string($moneyBD, json_encode($response));

			mysqli_query($moneyBD, "UPDATE pay_requests SET estado='-1', info='$result' WHERE pay_id='$TB_payId'");
			error(3);

        } elseif ($response['status'] == 'AUTHORIZED'){ //TRX APROBADA
			$TB_payId=decode($response['buy_order']); $result=mysqli_real_escape_string($moneyBD, json_encode($response));
			$montoAutorizado=$response['amount']; $codigoAutorizacion=$response['authorization_code'];

			mysqli_query($moneyBD, "UPDATE pay_requests SET completado_el='$fecha_actual', estado='2', auth_amount='$montoAutorizado', auth_code='$codigoAutorizacion', info='$result' WHERE pay_id='$TB_payId'");

			#ACCIONES ADICIONALES
				$authRes=okAuth();
				if ($authRes != true){ //si ocurrió algun error al momento de procesar el pago, REVERSAR PAGO. -1 RECHAZADO. -2 ERROR INTERNO EN ALGUN PASO. 0 ERROR AL GUARDAR MOV
					#PETICIÓN DE REVERSA A TRANSBANK
				        $amount=15000;
				        $data='{
				                  "amount": '.$response['amount'].'
				                }';
						$method='POST';
						$type='sandbox';
						$endpoint='/rswebpaytransaction/api/webpay/v1.0/transactions/'.$token.'/refunds';

				        $response_rollback = get_ws($data,$method,$type,$endpoint);
				        if (isset($response_rollback['type'])){ //si fue reversado (condición es que haya pasado menos de 1 hora para débito/prepago, después de eso no se puede reversar) o anulado (crédito, que también puede ser reversado si no ha transcurrido una hora) //(REVERSED o NULLIFIED) //No se puede anular débito/prepago después de la hora
					        //Actualizar el paylink
						        $latestInfo=array(); $latestInfo[0]=$response; $latestInfo[1]=$response_rollback;
						        $latestInfo_pr=json_encode($latestInfo); //Pay Req
						        mysqli_query($moneyBD, "UPDATE pay_requests SET estado='-11', info='$latestInfo_pr' WHERE pay_id='$TB_payId'"); //-11=reversado
				        }

					#DEVOLVER ERROR
				        if ($authRes == -1){ error(7); }
				        elseif ($authRes == -2){ error(10); } //devolver el error 10 (el más complicado, algo falló en algún punto)
				        elseif ($authRes == -3){ error(5); }
				        else{ error(1); }
				}

			finishNredir();

        } else{ //la respuesta es diferente (respuestas posibles: INITIALIZED, AUTHORIZED, REVERSED, FAILED, NULLIFIED, PARTIALLY_NULLIFIED, CAPTURED)
			mysqli_query($moneyBD, "UPDATE pay_requests SET estado='-1' WHERE pay_id='$payId'");
			error(5);
        }

} else{ error(5); }

#INICIAR COMMIT MANUAL EN LA MONEYBD
	$moneyBD->autocommit(false);

#OBTENER SALDO CONTABLE REAL ACTUAL DEL CLIENTE
	if (isset($okWW)){
		$pagador=$payInfo['pagador'];
		$saldoWW=ww_checkSaldoReal($pagador, false);
	}

#SI EL PAGO ES IGUAL AL 100% DEL MONTO, OBTENER TARIFAS Y CUENTAS DE DESTINO
	if (@$montoAutorizado + @$saldoWW == $payInfo['amount'] OR @$saldoWW > $payInfo['amount']) {
		$flowType=$payInfo['creation_way'];
		if ($flowType == 0){
			$movLabel="Pedido #$orderId"; $orderId=@$payInfo['order_id'];

			################################################################
			### LOS ABONOS SE HACEN AL CONFIRMAR LA RECEPICÓN DEL PEDIDO ###
			################################################################
		} elseif ($flowType == 1){ //PAYLINK
			$ctasDestino[1]['cta']=$payInfo['single2id'];
			$ctasDestino[1]['am']=$payInfo['amount']; $orderId=@$payInfo['order_id'];
			if (@$orderId > 0){ $movLabel="Pago Adicional (Pedido #".$orderId.")"; }
			else{
				$toName=profileShowName(null, $payInfo['single2id']);
				if (empty($toName)){ $toName="Cuenta Terceros"; }
				$movLabel="Pago por Paylink a ".$toName;
			}
		} elseif ($flowType == 2){ //PAGO EXTRA DE PEDIDO
			$ctasDestino[1]['cta']=$payInfo['single2id'];
			$ctasDestino[1]['am']=$payInfo['amount']; $orderId=@$payInfo['order_id'];
			if (@$orderId > 0){ $movLabel="Pago Adicional (Pedido #".$orderId.")"; }
			else{
				$toName=profileShowName(null, $payInfo['single2id']);
				if (empty($toName)){ $toName="Cuenta Terceros"; }
				$movLabel="Pago adicional por pedido a ".$toName;
			}
		} elseif ($flowType == 3){ //RECARGA
			$ctasDestino[1]['cta']=$payInfo['account'];
			$ctasDestino[1]['am']=$payInfo['amount']; $orderId=@$payInfo['order_id'];

			$movLabel="Recarga de Saldo";
		} else{
			header("Location: ".$errorLink."1");
		}

		foreach ($ctasDestino as $indx => $m){ $tarifas[$m['cta']]=checkAccTarifas($m['cta']); }
	} else{
		if ($fullWW == true){ $codErr=8; } elseif ($saldoWW != null){ $codErr=7; } else{ $codErr=5; }
		header("Location: ".$errorLink.$codErr);
	}

#REALIZAR REPARTICIÓN DE LOS FONDOS
if ($flowType != 0 && $flowType != 2){
	$pc_año=date("Y"); $pc_mes=date("m"); $autorizador=$payInfo['autorizador']; $a=0;
	$reparticion=array();
	foreach ($ctasDestino as $index => $data){
		$cta=mysqli_real_escape_string($moneyBD, $data['cta']);
		if (!isset($tarifas[$cta]) OR $tarifas[$cta] <= 0){ header("Location: ".$errorLink."1"); }

		#CALCULO DEL MONTO A ABONAR Y COMISIÓN
			$montoOriginal=$data['am'];
			$comision=$montoOriginal * $tarifas[$cta]; $comision=mysqli_real_escape_string($moneyBD, $comision);
			$abonar=$montoOriginal - $comision; $abonar=mysqli_real_escape_string($moneyBD, $abonar);

		#GENERAR JSON CON DATOS DE LA TRANSACCIÓN
			$thisJSON=array();
			$thisJSON['payrq']=$payId; $comBFjson=$thisJSON; //por si se borra el registro de pr_id
			$comJSON=mysqli_real_escape_string($moneyBD, json_encode($thisJSON));
			//Tipo de abono y otros detalles se obtienen del payrequest

		#TRANSFERENCIA DE LA COMISIÓN
			$a++; $wMovLab="Comisión $a".$movLabel;
			if (mysqli_query($moneyBD, "INSERT INTO ww_abonos (account, pc_año, pc_mes, movement_date, label, estado, pr_id, divisa, amount, detalle, executed_by) VALUES ('0', '$pc_año', '$pc_mes', '$fecha_actual', '$wMovLab', '0', '$payId', '0', '$comision', '$comJSON', '$autorizador')")){
				$idComision=mysqli_insert_id($moneyBD);
				$reparticion['coms'][$a]=$idComision; //COMISIONES

				$data=array(); $data['tp']=1;
				$data['pc_año']=$pc_año; $data['pc_mes']=$pc_mes;
				$data['movement_date']=$fecha_actual; $data['label']=$wMovLab; $data['estado']=0;
				$data['pr_id']=$payId; $data['divisa']=0; $data['amount']=$comision;
				$data['detalle']=$comBFjson; $data['executed_by']=$autorizador;
				addMove2Acc(0, $data);
			} else{ header("Location: ".$errorLink."1"); }

		#SELLAR JSON CON DATOS DE LA TRANSACCIÓN
			$thisJSON['com']=$idComision; $bfJSON=$thisJSON;
			$thisJSON=mysqli_real_escape_string($moneyBD, json_encode($thisJSON));
			//Tipo de abono y otros detalles se obtienen del payrequest

		#ABONO AL DESTINARIO
			//ABONO EN ESTADO 0 (PENDIENTE). SE APRUEBA (1) UNA VEZ QUE SE MARQUE COMO RECIBIDO POR EL CLIENTE (SI HUBIERON REEMBOLSOS, EL PROGRAMA QUE REALIZA LAS APROBACIONES TAMBIÉN APROBARÁ LOS CARGOS AL VENDEDOR AL MISMO TIEMPO)
			if (mysqli_query($moneyBD, "INSERT INTO ww_abonos (account, pc_año, pc_mes, movement_date, label, estado, pr_id, divisa, amount, detalle, executed_by) VALUES ('$cta', '$pc_año', '$pc_mes', '$fecha_actual', '$movLabel', '0', '$payId', '0', '$abonar', '$thisJSON', '$autorizador')")){
				$reparticion['abs'][$cta]=mysqli_insert_id($moneyBD); //ABONOS

				$data=array(); $data['tp']=1;
				$data['pc_año']=$pc_año; $data['pc_mes']=$pc_mes;
				$data['movement_date']=$fecha_actual; $data['label']=$movLabel; $data['estado']=0;
				$data['pr_id']=$payId; $data['divisa']=0; $data['amount']=$abonar;
				$data['detalle']=$bfJSON; $data['executed_by']=$autorizador;
				addMove2Acc($cta, $data);
			} else{ header("Location: ".$errorLink."1"); }
	}

	#REGISTRO DE COBRO AL PAGADOR (SI APLICA)
		if (isset($okWW) && !isset($wwOkCharge)){
			$wwJson=array(); $wwJson['payrq']=$payId; $bfWWjson=$wwJson;
			$wwJson=mysqli_real_escape_string($moneyBD, json_encode($wwJson));

			if (@$saldoWW > $payInfo['amount']){
				$mAmount=$payInfo['amount'];
			} elseif (@$saldoWW < $payInfo['amount'] && @$montoAutorizado + @$saldoWW == $payInfo['amount']){
				$mAmount=$saldoWW;
			} else{ header("Location: ".$errorLink."1"); }

			if ($payInfo['creation_way'] == 0){ $typeCharge=1; }
			elseif ($payInfo['creation_way'] == 1){ $typeCharge=3; }
			elseif ($payInfo['creation_way'] == 2){ $typeCharge=4; }
			else{ $typeCharge=null; }

			if (mysqli_query($moneyBD, "INSERT INTO ww_cargos (account, pc_año, pc_mes, movement_date, label, estado, type, divisa, amount, detalle, executed_by) VALUES ('$pagador', '$pc_año', '$pc_mes', '$fecha_actual', '$movLabel', '1', '$typeCharge', '0', '$mAmount', '$wwJson', '$autorizador')")){
				$reparticion['wwm'][$pagador]=mysqli_insert_id($moneyBD); $wwOkCharge=true; //CARGOS AL WALK WALLET (WW MINUS)

				$data=array(); $data['tp']=0; $data['type']=$typeCharge;
				$data['pc_año']=$pc_año; $data['pc_mes']=$pc_mes; $data['movement_date']=$fecha_actual;
				$data['label']=$movLabel; $data['estado']=1; $data['divisa']=0; $data['amount']=$mAmount;
				$data['detalle']=$bfWWjson; $data['executed_by']=$autorizador;
				addMove2Acc($pagador, $data);
			} else{ header("Location: ".$errorLink."1"); }

			$newSaldo=$saldoWW; updateSaldoCache($pagador, $newSaldo); //ACTUALIZAR SALDO CACHÉ
		}
}

#CAMBIAR ESTADO DEL PAY REQUEST A PAGADO
	$reparticion=mysqli_real_escape_string($moneyBD, json_encode(@$reparticion));
	if (!mysqli_query($moneyBD, "UPDATE pay_requests SET estado_final=2, reparticion='$reparticion' WHERE pay_id='$payId'")){
		header("Location: ".$errorLink."1");
	}

#CONFIRMAR TRANSACCIÓN (COMMIT MONEYBD)
	if (!mysqli_commit($moneyBD)){ header("Location: ".$errorLink."1"); }

#SI ESTÁ OK, CAMBIAR ESTADO DEL PEDIDO (SI VINCULA PEDIDO)
	if (isset($orderId)){
		//marcar pay request como pagado
		mysqli_query($ordersBD, "UPDATE pedidos SET estado=1 WHERE order_id='$orderId'");
	}

#REDIRIGIR A PANTALLA DE RESULTADOS (PAYLINK->RESULT O CHECKOUT->RESULT)
	if (isset($action)){ echo $action; }
	elseif (!empty(@$_GET['auth'])){ header("Location: ".decode(base64_decode($_GET['auth']))); } //es el finishURL
	elseif (!empty(@$finishURL)){ header("Location: $finishURL"); }
	elseif ($payInfo['ending_action'] == 1 OR $payInfo['ending_action'] == 1.1){ //redireccionar al pedido para generar las ordenes de transporte
		if ($payInfo['ending_action'] == 1){
			header("Location: ");
		} else{
			header("Location: ");
		}
	} else{ header("Location: ../result/?f=".urlencode($_GET['vrfy'])); }
?>