<?php
	$estados[-1]="Anulado"; $estIco[-1]="skull-crossbones";
    $estados[0]="Pendiente de Confirmación"; $estIco[0]="asterisk";
    $estados[1]="Procesando"; $estIco[1]="cogs";
    $estados[2]="En Empaque"; $estIco[2]="box-open";
    $estados[3]="Enviado"; $estIco[3]="rocket";
    $estados['3.01']="Recolección Agendada"; $estIco['3.01']="truck-loading";
    $estados[4]="Completado"; $estIco[4]="check-circle";
    $estados[5]="Disponible para Retiro"; $estIco[5]="store-alt";
    $estados[6]="Retirado en Tienda"; $estIco[6]="clipboard-check";

    function makeDisplay($content, $bindSeller){
        $display=array(); foreach ($content as $key => $data){
            if ($key == "shipping"){ continue; }
            $thisSeller=$data['vend']; unset($data['vend']);
            if (!is_null($bindSeller) && $bindSeller != $thisSeller){ continue; }

            $display[$thisSeller][$key]=$data;
        }
        return $display;
    }

    function itemBuild($data, $keyCf, $checked, $inside){
    	global $bulkId, $od, $assetsLink;

    	if ($inside == true){
    		$unitVal=number_format($data['cont']['unitPri'], 0, ',', '.');
    		$subtotal=number_format($data['cont']['totalPr'], 0, ',', '.');
    		$img=imageSrcMaker($data['cont']['itmType'], $data['cont']['itmImag']);
    		$cantidad=@$data['cont']['quantit'];
    		if ($cantidad <= 0 OR $cantidad == "ok"){ unset($cantidad); }
    	} else{
    		$unitVal=$data['cont']['unitPri'];
    		$subtotal=$data['cont']['totalPr'];
    		$img=$data['cont']['itmImag'];
    		$cantidad=$data['cont']['quantit'];
    		if ($cantidad <= 0 OR $cantidad == "ok"){ unset($cantidad); }
    	}

    	$banana=PHP_EOL.'
	    <div class="acordeon change-Scrolldown" style="margin-bottom: 10px;">
	        <input type="checkbox" name="bulk-order-items" id="bulk'.$bulkId.'-p'.$od.'-item'.$keyCf.'" />
	        <label for="bulk'.$bulkId.'-p'.$od.'-item'.$keyCf.'" class="acordeon-titulo darkHover" style="padding: 0 !important; border-radius: 7px;">
	            <div class="grid-x grid-padding-x usecheckbox">
	                <div class="small-1 centr-centro-pag"><input type="checkbox" name="bulk['.$bulkId.'][selections]['.$od.']['.$keyCf.'][itemNum]" value="'.$keyCf.'" id="bulk'.$bulkId.'-p'.$od.'-item'.$keyCf.'-checker" '.$checked.'/><label for="bulk'.$bulkId.'-p'.$od.'-item'.$keyCf.'-checker"></label></div>
	                <div class="medium-2 small-3 cell centr-centro-pag"><img src="'.$img.'" style="border-radius: 5px; max-height: 80px; max-width: 100%;" alt="IMG" /></div>';
	                if (!empty($cantidad)){ //si el ítem tiene la cantidad configurada (los servicios por ejemplo no tienen cantidad)
	                	$banonon='
	                	<div class="medium-2 small-12 centr-centro-pag">
						    <div class="grid-x w-100p">
						    	<div class="center medium-12 small-4">Cantidad</div>
						    	<div class="medium-12 small-8"><input type="number" class="displayBlock w-100p marg-0" style="border-radius: 3px;" name="bulk['.$bulkId.'][selections]['.$od.']['.$keyCf.'][cantidad]" step="any" placeholder="Escribe aquí la cantidad" value="'.$cantidad.'" id="inputQuant'.$bulkId.$od.$keyCf.'" onchange="checkQuantLimits(this, '.$bulkId.$od.$keyCf.', '.$cantidad.')"></div>
							</div>
						</div>';
						$size1=5; $size2=2; $cantidad=' (x'.$cantidad.')';
	                } else{
	                	$banonon=null; $size1=6; $size2=3; $cantidad=null;
	                } unset($cantidad); //la cantidad ya viene en el espacio de cantidad, para qué repetir

	                #DECODIFICAR INFORMACIÓN DE PESO Y DIMENSIONES
	                if ($inside == true){
		                if (isset($data['offerSs']['shipping_configs'])){
		                	$conf=json_decode($data['offerSs']['shipping_configs'], true, 512, JSON_BIGINT_AS_STRING);
		                	$conf=$conf[-1];

		                	if (!empty($conf['largo']) OR !empty($conf['ancho']) OR !empty($conf['alto'])) {
		                		$medidas=$conf['largo'].'x'.$conf['ancho'].'x'.$conf['alto'].'cm.';
		                	} else{ $medidas="N/A"; }

		                	if ($conf['peso'] > 0){
		                		$peso=$conf['peso'].'kg.';
		                	} else{ $peso="N/A"; }

		                	$measures='
		                	<span class="displayBlock w-100p" style="line-height: 27px;"><b>Dimensiones:</b> <span class="green cursiva">'.$medidas.'</span></span>
		                    <span class="displayBlock w-100p" style="line-height: 27px;"><b>Peso:</b> <span class="green cursiva">'.$peso.'</span></span>';
		                } else{
		                	$measures='<span class="displayBlock w-100p cursiva" style="line-height: 27px;">Sin información de dimensiones ni peso</span>';
		                }
		            } else{
		                if (empty($data['dimensiones']) && empty($data['peso'])){
		                	$measures='<span class="displayBlock w-100p cursiva" style="line-height: 27px;">Sin información de dimensiones ni peso</span>';
		                } else{
			                if (!empty($data['dimensiones'])) {
			                	$medidas=$data['dimensiones'];
			                } else{ $medidas="N/A"; }

			                if (!empty($data['peso']) && $data['peso'] > 0){
			                	$peso=$data['peso'];
			                } else{ $peso="N/A"; }

			                $measures='
			                <span class="displayBlock w-100p" style="line-height: 27px;"><b>Dimensiones:</b> <span class="green cursiva">'.$medidas.'</span></span>
			                <span class="displayBlock w-100p" style="line-height: 27px;"><b>Peso:</b> <span class="green cursiva">'.$peso.'</span></span>';
		                }
		            }

	                $banana.='
	                <div class="medium-'.$size1.' small-8" style="padding: 0.9375rem 0;">
	                    <span class="ellipsis-break white-font" style="display: block; line-height: 30px; font-size: 1.3em; font-family: Titillium-Bold;">'.mb_strtoupper($data['cont']['itmName']).@$cantidad.'</span>
	                    '.$measures.'
	                </div>
	                '.$banonon.'
	                <div class="medium-'.$size2.' small-12 cell small-centr-centro-pag" style="display: flex; justify-content: flex-end; align-items: center;">
	                    <div><span style="float: right; margin-left: 5px;">Ver Detalle</span> <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down" /></div>
	                </div>
	            </div>
	        </label>
	        <div class="acordeon-content grid-x grid-padding-x">
	        	<div class="large-6 small-12" style="padding: 10px;">
					<span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Ítem</span>';
					if ($inside == true){
						$link='href="'.linkMaker($data['cont']['itmType'], $data['cont']['itmNumb']).'"';
						$hov=" wf-hover";
					} else{ $link=null; $hov=null; } $banana.='
					<a '.$link.' target="_blank" class="white-font'.$hov.' cursiva">'.htmlspecialchars(mb_strtoupper($data['cont']['itmName']), ENT_QUOTES).'</a>
				</div>
				<div class="large-6 small-12" style="padding: 10px;">
					<span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Precio</span>
					<em>$'.$unitVal.'</em>
				</div>';
				if (!empty($data['cont']['quantit'])){ $banana.='
					<div class="large-6 small-12" style="padding: 10px;">
						<span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Cantidad comprada</span>
						<em>'.$data['cont']['quantit'].'</em>
					</div>';
				} $banana.='
				<div class="large-6 small-12" style="padding: 10px;">
					<span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Subtotal</span>
					<em>$'.$subtotal.'</em>
				</div>';
				if (!empty(@$data['inf0']['price'])){ $banana.='
					<div class="large-6 small-12" style="padding: 10px;">
						<span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Envío Seleccionado</span>
						<em>'.htmlspecialchars(mb_strtoupper(@$data['inf0']['name']), ENT_QUOTES).'</em>'; //.' ($'.number_format($data['inf0']['price'], 0, ',', '.').')
						$banana.='
					</div>';
				} elseif (!empty(@$data['envio'])){
					$banana.='
					<div class="large-6 small-12" style="padding: 10px;">
						<span class="w-100p displayBlock" style="font-family: Titillium-Bold; font-size: 1.09em;">Envío Seleccionado</span>
						<em>'.htmlspecialchars(mb_strtoupper(@$data['envio']), ENT_QUOTES).'</em>
					</div>';
				} $banana.='
	        </div>
	    </div>';

	    return $banana;
    }

function getOrderMaxAmounts($r){ $money=array();
	$items=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING);
	$refunds=json_decode($r['refund_log'], true, 512, JSON_BIGINT_AS_STRING);

	#OBTENER MONTO ORIGINAL DEL PEDIDO
	foreach ($items as $itK => $ct){
		if ($itK == "shipping"){ continue; }

		#DEFINIR EL CONTADOR SI NO ESTÁ DEFINIDO
		if (!isset($money[$itK])){ $money[$itK]=0; }

		#SUMAR EL MONTO DEL ÍTEM
		$money[$itK]+=$ct['cont']['totalPr'];

		#SUMAR EL VALOR AGREGADO POR EL RETIRO EN TIENDA
		if (isset($ct['inf0']['type'])){
			$money[$itK]+=@$ct['inf0']['price'];
		}

		#DESCONTAR LOS MONTOS REEMBOLSADOS
		if (!empty($refunds)){
			foreach ($refunds as $refundId => $refCont){
				if (isset($refCont['ct'][$itK])){
					$money[$itK]-=@$refCont['ct'][$itK]['am'];
				}
			}
		}
	}

	#DEVOLVER RESULTADOS
	return $money;
}

function orderDispAmount($r){ $disponible=0;
	$arr=getOrderMaxAmounts($r);
	foreach ($arr as $itK => $amount){ $disponible+=$amount; }
	return $disponible;
}

function getItemsEnviables($r){ global $oId;
	if (empty($r['content'])){ return null; } //empty($r['fulfillment_data']) OR 
	$refunds=json_decode($r['refund_log'], true, 512, JSON_BIGINT_AS_STRING);
	$reqs=json_decode($r['fulfillment_data'], true, 512, JSON_BIGINT_AS_STRING);
	$items=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING);
	if (empty($items)){ return null; } //empty($reqs) OR 
	$money=getOrderMaxAmounts($r);

	#COMPILAR ÍTEMS
		$ok2ship=array();
		if (!empty($reqs)){
			$ok2ship['type']="partial";
			foreach ($reqs as $rqId => $i){
				if ($i['st'] < 0){ continue; } //si está en estado ingresado (0) o un paso positivo, se analiza el requerimiento, sino se ignora (continue; NEGATIVOS SON ANULACIONES)
				foreach ($i['items'] as $orderId => $infi){
					if ($orderId != $oId){ continue; }
					foreach ($infi as $itemKey => $cantidad){
						if ($itemKey == "shipping"){ continue; } $ruta=$items[$itemKey]['cont'];

						#VERIFICAR MONTOS MÁXIMOS
						if ($money[$itemKey] == 0){ continue; } //si está en 0 el ítem fue anulado

						#VERIFICAR CANTIDADES
						if (isset($ruta['quantit']) && !empty($ruta['quantit'])){ //Obtener cantidad máxima original (si aplica)
							$maxNormalQ=$ruta['quantit'];
							if ($cantidad < $maxNormalQ){ //Cotejar cantidad enviada y agrupar
								$ok2ship[$itemKey]=$maxNormalQ-$cantidad; //aquí se define la cantidad disponible para enviar
							} else{ $ok2ship[$itemKey]=$maxNormalQ; }
						} else{ //el ítem no tiene cantidad (probablemente sea un servicio)
							$ok2ship[$itemKey]="ok";
						}

						#DESCONTAR CANTIDADES EN BASE A LOS REEMBOLSOS
						if (!empty($refunds)){
							foreach ($refunds as $refundId => $refCont){
								if (isset($refCont['ct'][$itemKey]) && isset($ok2ship[$itemKey])){
									if ($ok2ship[$itemKey] != "ok"){
										$ok2ship[$itemKey]-=@$refCont['ct'][$itemKey]['ct'];
									}
								}
							}
						}
					}
				}
			}

			foreach ($items as $itemKey => $ardillas){
				if (!isset($ok2ship[$itemKey])){
					if ($itemKey == "shipping"){ continue; } $ruta=$ardillas['cont'];
					
					#VERIFICAR MONTOS MÁXIMOS
					if ($money[$itemKey] == 0){ continue; }

					#VERIFICAR CANTIDADES
					if (isset($ruta['quantit']) && !empty($ruta['quantit'])){
						$ok2ship[$itemKey]=$ruta['quantit'];
					} else{ $ok2ship[$itemKey]="ok"; } //el ítem no tiene cantidad

					#DESCONTAR CANTIDADES EN BASE A LOS REEMBOLSOS
					if (!empty($refunds)){
						foreach ($refunds as $refundId => $refCont){
							if (isset($refCont['ct'][$itemKey]) && isset($ok2ship[$itemKey])){
								if ($ok2ship[$itemKey] != "ok"){
									$ok2ship[$itemKey]-=@$refCont['ct'][$itemKey]['ct'];
								}
							}
						}
					}
				}
			}
		} else{
			$ok2ship['type']="original";
			foreach ($items as $itemKey => $ardillas){
				if ($itemKey == "shipping"){ continue; } $ruta=$ardillas['cont'];

				#VERIFICAR MONTOS MÁXIMOS
				if ($money[$itemKey] == 0){ continue; }

				#VERIFICAR CANTIDADES
				if (isset($ruta['quantit']) && !empty($ruta['quantit'])){
					$ok2ship[$itemKey]=$ruta['quantit'];
				} else{ $ok2ship[$itemKey]="ok"; } //el ítem no tiene cantidad

				#DESCONTAR CANTIDADES EN BASE A LOS REEMBOLSOS
				if (!empty($refunds)){
					foreach ($refunds as $refundId => $refCont){
						if (isset($refCont['ct'][$itemKey]) && isset($ok2ship[$itemKey])){
							if ($ok2ship[$itemKey] != "ok"){
								$ok2ship[$itemKey]-=@$refCont['ct'][$itemKey]['ct'];
							}
						}
					}
				}
			}
		}

	return $ok2ship;
}

function getShippingPresupuestoOriginal($r, $seller){
	$items=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING); $presupuesto=array();
	$presupuesto[0]=0; $presupuesto[1]=0;

	//sumar todas las tarifas de envío almacenadas
	if (!empty($items['shipping'][$seller])){
		foreach (@$items['shipping'][$seller] as $shipWay => $data){
			if ($shipWay == "rt" OR $shipWay == "rtx"){ //"recargos"

				foreach ($data as $shipId => $infer){
                    foreach ($infer as $originAdrid => $infur) {
                        foreach ($infur as $destinationAdrid => $info) {
							$presupuesto[1]+=@$info['inf0']['price'];
						}
					}
				}

			} else{

				foreach ($data as $shipId => $infer){
                    foreach ($infer as $originAdrid => $infur) {
                        foreach ($infur as $destinationAdrid => $info) {
							$presupuesto[0]+=@$info['inf0']['price'];
						}
					}
				}

			}
		}
	}

	return $presupuesto;
}

function getMaxShippingSaldo($r, $seller){
	//$ok2ship=getItemsEnviables($r); if (empty($ok2ship) OR $ok2ship == null){ return null; }
	$refunds=json_decode($r['refund_log'], true, 512, JSON_BIGINT_AS_STRING);
	$reqs=json_decode($r['fulfillment_data'], true, 512, JSON_BIGINT_AS_STRING);
	$items=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING); $presupuesto=0;

	//sumar todas las tarifas de envío almacenadas
		$presupuesto=getShippingPresupuestoOriginal($r, $seller);
		$presupuesto=$presupuesto[0];

	//restar el monto de cada shipping request al monto original
		if (!empty($reqs)){ //global $ordersBD; $query=null; $c=0;
			foreach ($reqs as $reqId => $ff){
				if ($ff['su'] == $seller){
					$presupuesto-=$ff['refcost'];
				}

				//$c++;//compilar los ids para hacer una sola consulta IN //if ($c > 1){ $coma=", "; } else{ $coma=null; } $query.=$coma.$reqId;
			}
			//$shippingRqs=mysqli_query($ordersBD, "SELECT details, estado FROM shipping_rqs WHERE rq_id IN ($query)"); while ($shipping_rq=mysqli_fetch_assoc($shippingRqs)){ $ok=true; $details=json_decode($shipping_rq['details'], true, 512, JSON_BIGINT_AS_STRING); $presupuesto-=$details['amount']; } if (!isset($ok)){ return null; }
		}

	#DESCONTAR LOS MONTOS REEMBOLSADOS
	if (!empty($refunds)){
		foreach ($refunds as $refundId => $refCont){
			foreach ($refCont['ct'] as $itK => $arr){
				if ($itK == -1){ //concepto de envío
					$presupuesto-=$arr['am'];
				}
			}
		}
	}

	//se obtiene el presupuesto disponible para este pedido
		return $presupuesto;
}
?>