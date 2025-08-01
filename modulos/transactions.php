<?php

function getCart(){
	global $accBD;

	if (checkCookie() == true){
	    if (session_logged($_COOKIE['walker_session'])){
	        $acid=mysqli_real_escape_string($accBD, getAccountId());
	        $get=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cart FROM accounts WHERE wid='$acid'"));
	        $cart[0]=json_decode($get['cart'], true, 512, JSON_BIGINT_AS_STRING);
	        $cart[1]="logged"; $cart[2]=$acid; $cart[3]="cart"; $cart[4]="wid";
	    } else{
	        $visitorId=mysqli_real_escape_string($accBD, getWalkerId());
	        $get=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT content FROM temp_carts WHERE walker_id='$visitorId'"));
	        $cart[0]=json_decode($get['content'], true, 512, JSON_BIGINT_AS_STRING);
	        $cart[1]="temp"; $cart[2]=$visitorId; $cart[3]="content"; $cart[4]="cart_id";
	    }

	    return $cart;
	} else{ return null; }
}

function ww_checkSaldoCache($acc){
	global $accBD; $acc=mysqli_real_escape_string($accBD, $acc);
	
    $s=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cache FROM accounts WHERE wid='$acc'"));
    $cache=json_decode($s['cache'], true, 512, JSON_BIGINT_AS_STRING);

    return @$cache['wcash'];
}

function toPercent($val){ return $val / 100; }

function precommitPay($id){
    $result = array(); //reemplazar paylink.walktechnology.cl por la ip de ese servidor
    $ch = curl_init("paylink.walktechnology.cl/precommit/?auth=".$id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    $result = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($result, true, 512, JSON_BIGINT_AS_STRING);
    return $result['result'];
}

function orderStatus($status){
	if ($status == -1){ $estado="BORRADOR"; }
	elseif ($status == 0){ $estado="PENDIENTE DE PAGO"; }
	elseif ($status == 1){ $estado="PAGADO"; }
	elseif ($status == 2){ $estado="EN PROCESO"; }
	elseif ($status == 3){ $estado="COMPLETADO"; }
	elseif ($status == 4){ $estado="ANULADO PARCIALMENTE"; } //Estado eliminado para evitar conflictos lógicos (múltiples vendedores)
	elseif ($status == 5){ $estado="ANULADO"; }
	else{ $estado="???"; }
	return @$estado;
}

function reqStatus($status){
	if ($status == -1){ $estado="BORRADOR"; }
	elseif ($status == 0){ $estado="INGRESADO"; }
	elseif ($status == 1){ $estado="EN PROCESO"; }
	elseif ($status == 2){ $estado="FINALIZADO"; }
	else{ $estado="???"; }
	return @$estado;
}

function parseOrder($side, $data, $accId, $bus, $bridge, $class, $style){
	require_once $_SERVER["DOCUMENT_ROOT"] . '/account/dashboard/tracking/order-detail/conejo_blanco.php';
	$bedge_cadena="bus=".$bus."&bridge=".$bridge;

	if ($side == 0){ //LADO DEL CLIENTE
		$oId_Title="N° Pedido"; $oId_cod=$data['order_id']+$accId-2; $s="c";
	} else{ //LADO DEL VENDEDOR
		$oId_Title="Cód. Pedido"; $oId_cod=urldecode(encode($data['order_id'])); $s="s";
		$bindSeller=$accId;
	}

	$oId_Title="N° Pedido"; $oId_cod=$data['order_id'];
	$content=json_decode($data['content'], true, 512, JSON_BIGINT_AS_STRING);
	$display=makeDisplay($content, @$bindSeller);

	//medium-6 small-12 cell magic-x-slider-element
	$estado=orderStatus($data['estado']); $g='
	<div class="'.$class.'" style="'.$style.'">
        <div class="card shadow hov-theme-medium lightdark-bg white-font" style="margin-bottom: 0 !important; border-radius: 6px;">
            <div class="grid-x grid-padding-x">
                <div class="large-8 small-12 cell">
                	<div class="grid-x w-100p" style="margin-bottom: 5px;">
                		<div class="small-6"><b>'.$oId_Title.'</b></div>
                		<div class="small-6"><b>Fecha</b></div>
                		<div class="small-6">'.$oId_cod.'</div>
                		<div class="small-6">'.date("d-m-Y", strtotime($data['submit_date'])).'</div>
                	</div>
                </div>
                <div class="large-4 small-12 mob-cell dsktpOnly-centr-centro-pag">
                	<a href="/account/dashboard/tracking/order-detail/?od='.$data['order_id'].'&s='.$s.'&'.$bedge_cadena.'" target="_blank" class="button primary w-100p marg-0" style="border: solid white; border-radius: 33px; padding: 7px; font-size: .93em; letter-spacing: .7px;">VER DETALLES</a>
                </div>
            </div>
            <div class="fi-type theme-hover white-font ellipsis-break" style="margin-top:12px;">'.$estado.'</div>
            <hr style="margin: 19px 7px 7px 7px; padding: 0;">
			<div class="grid-x magic-x-slider-container">';
				foreach ($display as $seller => $ct){
					foreach ($ct as $key => $cont){
						$g.='<div class="small-3 magix-x-slider-element" style="height: 90px; /*width: 77px;*/ margin-right: 9px; background: url('.imageSrcMaker($cont['cont']['itmType'], $cont['cont']['itmImag']).'); background-size: cover; background-position: center; background-repeat: no-repeat; padding-top: 3px; border-radius: 9px;">';
							if (!empty($cont['cont']['quantit'])){
					        	$g.='<span class="ellipsis-break" style="background-color: lightseagreen;color: #ffffff;margin: 4px;padding: 0px 8px;letter-spacing: .24px;border-radius: 30px;line-height: 0;max-width: 100%;">x'.$cont['cont']['quantit'].'</span>';
					        }
					    $g.='</div>';
						//linkMaker($cont['cont']['itmType'], $cont['cont']['itmNumb'])
						//mb_strtoupper($cont['cont']['itmName'])
					}
				}
			$g.='</div>
        </div>
    </div>';
    return $g;
}

function parseReq($side, $data, $accId, $bus, $bridge, $class, $style, $tp){
	require_once $_SERVER["DOCUMENT_ROOT"] . '/account/dashboard/tracking/request-detail/conejo_blanco.php';
	$bedge_cadena="bus=".$bus."&bridge=".$bridge;

	$oId_cod=$data['req_id'];
	$content=json_decode($data['content'], true, 512, JSON_BIGINT_AS_STRING);

	if ($side == 0){ $side="c"; }
	elseif ($side == 1){ $side="s"; }
	else{ return null; }

	if ($tp == 2){
		$link='/account/dashboard/tracking/request-detail/?rq='.$data['req_id'].'&d=1&s='.$side.'&'.$bedge_cadena; $nm="Cotización";
	} elseif ($tp == 3){
		$link='/account/dashboard/tracking/request-detail/?rq='.$data['req_id'].'&d=2&s='.$side.'&'.$bedge_cadena; $nm="Negociación";
	}

	//medium-6 small-12 cell magic-x-slider-element
	$estado=reqStatus($data['estado']); $g='
	<div class="'.$class.'" style="'.$style.'">
        <div class="card shadow hov-theme-medium lightdark-bg white-font" style="margin-bottom: 0 !important; border-radius: 6px;">
            <div class="grid-x grid-padding-x">
                <div class="large-8 small-12 cell">
                	<div class="grid-x w-100p" style="margin-bottom: 5px;">
                		<div class="small-6"><b>N° '.$nm.'</b></div>
                		<div class="small-6"><b>Fecha</b></div>
                		<div class="small-6">'.$oId_cod.'</div>
                		<div class="small-6">'.date("d-m-Y", strtotime($data['submit_date'])).'</div>
                	</div>
                </div>
                <div class="large-4 small-12 mob-cell dsktpOnly-centr-centro-pag">
                	<a href="'.$link.'" target="_blank" class="button primary w-100p marg-0" style="border: solid white; border-radius: 33px; padding: 7px; font-size: .93em; letter-spacing: .7px;">VER DETALLES</a>
                </div>
            </div>
            <div class="fi-type theme-hover white-font ellipsis-break" style="margin-top:12px;">'.$estado.'</div>
            <hr style="margin: 19px 7px 7px 7px; padding: 0;">
			<div class="grid-x magic-x-slider-container">';
				foreach ($content as $key => $cont){
					$g.='<div class="small-3 magix-x-slider-element" style="height: 90px; /*width: 77px;*/ margin-right: 9px; background: url('.imageSrcMaker($cont['cont']['itmType'], $cont['cont']['itmImag']).'); background-size: cover; background-position: center; background-repeat: no-repeat; padding-top: 3px; border-radius: 9px;">';
						if (!empty($cont['cont']['quantit'])){
					    	$g.='<span class="ellipsis-break" style="background-color: lightseagreen;color: #ffffff;margin: 4px;padding: 0px 8px;letter-spacing: .24px;border-radius: 30px;line-height: 0;max-width: 100%;">x'.$cont['cont']['quantit'].'</span>';
					    }
					$g.='</div>';
					//linkMaker($cont['cont']['itmType'], $cont['cont']['itmNumb'])
					//mb_strtoupper($cont['cont']['itmName'])
				}
			$g.='</div>
        </div>
    </div>';
    return $g;
}

function parseOT($side, $data, $accId, $bus, $bridge, $class, $style){
	require $_SERVER["DOCUMENT_ROOT"] . '/account/dashboard/tracking/ot-detail/conejo_blanco.php'; global $assetsLink;
	$bedge_cadena="bus=".$bus."&bridge=".$bridge;

	//medium-6 small-12 cell magic-x-slider-element
	$g='
	<div class="'.$class.'" style="'.$style.'">
        <div class="card shadow hov-theme-medium lightdark-bg white-font" style="margin-bottom: 0 !important; border-radius: 6px; transform: none !important;">
            <div class="grid-x grid-padding-x">
                <div class="small-6 cell"><b>Envío N°</b></div>
                <div class="small-6 cell"><b>Fecha</b></div>
                <div class="small-6 cell">'.$data['track_id'].'</div>
                <div class="small-6 cell">'.date("d-m-Y", strtotime($data['submit_date'])).'</div>
            </div>
            <div class="fi-type theme-hover white-font ellipsis-break invisible" style="margin-top:12px;">'.$data['estado'].'</div>
            <hr style="margin: 7px; padding: 0;">
			<div class="grid-x grid-padding-x">
				<div class="large-8 medium-9 small-8 cell">
					<h6 class="marg-0">Estado</h6>
					<h4>'.mb_strtoupper($otEstados[$data['estado']]).'</h4>
				</div>
				<div class="large-4 medium-3 small-4 cell centr-centro-pag">
					<img src="'.$assetsLink.'images/'.$otEstIco[$data['estado']].'.svg" style="height: 100px;">
				</div>
			</div>
        </div>
        <a href="ot-detail/?rq='.$data['track_id'].'&'.$bedge_cadena.'" target="_blank" class="button secondary w-100p marg-0 white-font wf-hover" style="margin-top: -10px !important; font-size: 1.09em; font-family: Titillium-Bold; background: darkblue; border-bottom-left-radius: 6px; border-bottom-right-radius: 6px;">VER DETALLES</a>
    </div>';
    return $g;
}

function parseThing($side, $data, $accId, $bus, $bridge, $class, $style, $tp){
	if ($tp == 1){
		return parseOrder($side, $data, $accId, $bus, $bridge, $class, $style);
	} elseif ($tp == 2){
		return parseReq($side, $data, $accId, $bus, $bridge, $class, $style, 2);
	} elseif ($tp == 3){
		return parseReq($side, $data, $accId, $bus, $bridge, $class, $style, 3);
	} elseif ($tp == 4){ //ordenes de transporte
		return parseOT($side, $data, $accId, $bus, $bridge, $class, $style);
	}
}
?>