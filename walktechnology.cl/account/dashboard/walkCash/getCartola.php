<?php

if (!empty($_POST['mes']) && !empty($_POST['ano']) && isset($_POST['bus']) && isset($_POST['bridge'])){
	$modulo[1] = "accounts"; $modulo[2]="dinero"; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	$acid=accId_BP(@$_POST['bus'], @$_POST['bridge']);

	$result = array();
	$ch = curl_init("ip.paylink/checkCartola.php");
	curl_setopt($ch, CURLOPT_POSTFIELDS, "mes=".$_POST['mes']."&ano=".$_POST['ano']."&acc=".$acid); //http_build_query
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_VERBOSE, 0);
	$result = curl_exec($ch); //print_r($result);
	curl_close($ch);

	$cartola = json_decode($result, true, 512, JSON_BIGINT_AS_STRING); unset($result);

	#COMPILAR RESULTADOS EN EL FORMATO DE LA INTERFAZ
	if (empty($cartola)){
		exit('<div class="centr-centro-pag center" style="height: 100%; font-family: Titillium-Thin; font-size: 2.3em; line-height: 39px; margin-bottom: 60px;">No tienes movimientos para el período '.strftime("%B", strtotime($_POST['mes']."/01/2020")).' '.$_POST['ano'].'</div>');
	} $kay=0;
	foreach ($cartola as $key => $mov){ $strike="strike"; $kay++;
		//if ($mov['estado'] == -3){ $ico="times-circle"; $est="ANULADO"; } elseif ($mov['estado'] == -2){ $ico="dot-circle"; $est="RETENIDO"; } elseif ($mov['estado'] == -1){ $ico="exclamation-circle"; $est="EN INVESTIGACIÓN"; } elseif ($mov['estado'] == 0){ $ico="ellipsis-h"; $est="PENDIENTE"; }
		//else{
		//	$est="APROBADO"; $strike=null;
		//	if ($mov['tp'] == true){ $ico="plus-circle"; } else{ $ico="minus-circle"; }
		//}
//abono=2, cargo=1 o retención=0
		if ($mov['type'] == 2){
			$ico="plus-circle"; $est="APROBADO"; $strike=null; $sign="+";
			$lb="Abono";
		} elseif ($mov['type'] == 1){
			$ico="minus-circle"; $est="APROBADO"; $strike=null; $sign="-";
			$lb="Cargo";
		} else{
			$ico="dot-circle"; $est="RETENIDO"; $strike=null;
			$lb="Retención"; $sign="-";
		}

		if (empty($mov['label'])){ $label=$lb; } else{ $label=$mov['label']; }
		$details = json_decode($mov['details'], true, 512, JSON_BIGINT_AS_STRING);

		$execId=intval($mov['executed_by']);
		if (is_null($execId)){ $execBy="???"; }
		else{
			if (!isset($name[$execId])){
				$name[$execId]=getName($execId, null);
				if (empty($name[$execId])){ $execBy="???"; }
			}
			$execBy=$name[$execId];
			$execBy='<a href="/profile/?id='.encode($execId).'" target="_blank" class="white-font wf-hover">'.ucwords(mb_strtolower($execBy)).'</a>';
		} echo'

        <div class="oneMovement-cartola">
            <div class="grid-x grid-padding-x" style="margin-bottom: 13px; padding-top: 7px;">
                <div class="large-1 small-2 cell centr-centro-pag">
                    <img src="'.$assetsLink.'images/'.$ico.'.svg" style="width: 83%;">
                </div>
                <div class="large-7 small-10 cell"><!--large-5-->
                    <div class="ellipsis-break" style="font-size: 1.64em;">'.$label.'</div>
                    <span style="font-size: 1.15em; font-family: Titillium-Thin;">'.date('d-m-Y H:i',strtotime($mov['date'])).'hrs.</span>
                </div>
                <!--<div class="large-2 small-12 cell centr-centro-pag" style="font-size: 1.5em;">'.$est.'</div>-->
                <div class="large-4 small-12 cell centr-centro-pag '.@$strike.'" style="font-size: 2.3em; justify-content: flex-end !important;">
                    '.$sign.' $'.number_format($mov['amount'], 0, ',', '.').'
                </div>
            </div>
            <div class="acordeon change-Scrolldown">
                <input type="radio" name="f-acordeons" id="f'.$kay.'">
                <label for="f'.$kay.'" class="acordeon-titulo marg-0" style="border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                    Ver Detalles del Movimiento
                    <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                </label>
                <div class="acordeon-content white-font move-pargin">
                    <div class="grid-x">
                        <div class="large-6 small-12">
                            <div class="grid-x">
                                <div class="small-6 bold">N° de Movimiento</div>
                                <div class="small-6 cursiva">'.$key.'</div>

                                <div class="small-6 bold">Tipo de Movimiento</div>
                                <div class="small-6 cursiva">'.$lb.'</div>
                                
                                <div class="small-6 bold">Estado</div>
                                <div class="small-6 cursiva">'.ucwords(mb_strtolower($est)).'</div>
                                
                                <div class="small-6 bold">Ejecutado por</div>
                                <div class="small-6 cursiva">'.$execBy.'</div>
                                
                                <!--<div class="small-6 invisible">Etiqueta</div>
                                <div class="small-6 invisible">Venta (Pedido #1798) <img class="invisible" src="'.$assetsLink.'images/edit.svg" style="height: 14px;"></div>
                                
                                <div class="small-6 bold">Vinculado a</div>
                                <div class="small-6"><a class="dark-font wf-hover" href="/account/dashboard/tracking/order-detail.html">Pedido #1798</a></div>-->
                            </div>
                        </div>
                        <div class="large-6 small-12">
                        	<div class="grid-x">
                        		<div class="small-6 bold">Comisión</div>
                                <div class="small-6 cursiva">$'.number_format(@$details[0][0], 0, ',', '.').'</div>
                        	</div>
                        	<!--<div class="centr-centro-pag" id="button-f'.$kay.'" style="display: flex !important; height: 100%;">
						        <button type="button" onclick=\'moreInfo("'; /*.encode(encode($mov['mov_id'])."|".$mov['tp']).*/ echo'", '.$kay.')\' class="button secondary w-80p marg-0" style="border-radius: 50px; font-size: 1.19em; padding: 10px;">Más detalles</button>
						    </div>
                        	<div class="centr-centro-pag" id="loading-f'.$kay.'" style="display: none !important;  height: 100%;">
						        <img src="'.$assetsLink.'infinity-loader.svg" style="height: 135px;">
						    </div>
                            <div class="grid-x" id="details-f'.$kay.'" style="display: none !important;"></div>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>';
	}
} else{ exit(); }

?>