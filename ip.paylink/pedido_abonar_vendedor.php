<?php
#SI EL PAGO ES IGUAL AL 100% DEL MONTO, OBTENER TARIFAS Y CUENTAS DE DESTINO
	if (@$montoAutorizado + @$saldoWW == $payInfo['amount'] OR @$saldoWW > $payInfo['amount']) {
		$flowType=$payInfo['creation_way'];
		if ($flowType == 0){ $movLabel="Pedido #$orderId";
			#CONSULTAR PEDIDO
				$orderId=mysqli_real_escape_string($ordersBD, $payInfo['order_id']);
				$pedido=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT content FROM pedidos WHERE order_id='$orderId'"));
				if (empty($pedido)){ header("Location: ".$errorLink."1"); exit("Error interno: E-NGP"); }

			#Analizar Contenido
		        $display=array(); foreach ($content as $key => $data){
		            if ($key == "shipping"){ continue; }
		            $thisSeller=$data['vend']; unset($data['vend']);
		            if (!is_null($bindSeller) && $bindSeller != $thisSeller){ continue; }

		            $display[$thisSeller][$key]=$data;
		        }

		    #OBTENER CUENTAS DE DESTINO Y MONTOS
				$cK=0; foreach ($display as $seller => $ct){ $cK++;
					$ctasDestino[$cK]['cta']=$sellerId; $amount=0;
					foreach ($ct as $key => $cont){ $amount=$amount+$cont['cont']['totalPr'];
					$ctasDestino[$cK]['am']=$amount;
				}

			#GENERAR ETIQUETA DEL MOVIMIENTO
				$movLabel="Pago pedido #$orderId";

		} else{
			header("Location: ".$errorLink."1");
		}

		foreach ($ctasDestino as $indx => $m){ $tarifas[$m['cta']]=checkAccTarifas($m['cta']); }
	} else{
		if ($fullWW == true){ $codErr=8; } elseif ($saldoWW != null){ $codErr=7; } else{ $codErr=5; }
		header("Location: ".$errorLink.$codErr);
	}

#REALIZAR REPARTICIÓN DE LOS FONDOS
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

#AGREGAR DATOS DEL MOVIMIENTO DE LA COMISIÓN EN EL PAYREQUEST
	$reparticion=mysqli_real_escape_string($moneyBD, json_encode($reparticion));
	if (!mysqli_query($moneyBD, "UPDATE pay_requests SET estado_final=2, reparticion='$reparticion' WHERE pay_id='$payId'")){
		header("Location: ".$errorLink."1");
	}


#SI ES PEDIDO, HACER DESCUENTOS DE INVENTARIO
	$cart=getCart(); $cartOrigin=$cart[1]; $cartOwner=$cart[2]; $cartSET=$cart[3]; $cWHERE=$cart[4];
	foreach ($toDelete as $key => $itemId){ unset($cart[0][$itemId]); }
	$cart=mysqli_real_escape_string($alienBD, json_encode($cart));
	mysqli_query($alienBD, "UPDATE $cartOrigin SET $cartSET='$cart' WHERE $cWHERE='$cartOwner'");