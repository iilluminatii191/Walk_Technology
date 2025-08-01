<?php
if (isset($_POST) && isset($_POST['cantidad']) && isset($_POST['seller']) && isset($_POST['unit'])){
	#Acceso del lado del cliente (por ajax)
	$modulo[1] = "accounts"; $modulo[2] = "zonas"; $modulo[3] = "dinero"; $modulo[4] = "profiles";
	$modulo[5] = "sell-items"; $modulo[6] = "address"; $modulo[7] = "dates";
	require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

	$changeGUI_Price=true;

    $invId = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_POST['seller'])));
    if ($invId > 0 && $invId != null){ } else{ exit("Acceso inválido"); } $seller = $invId;
    
    $inventory = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT pid, bloque, acc_owner, precio, price_type, discounts, stock, stock_type, stock_unity, disp, launch_date, next_rep, estado, fotos, msg_seller, shipping_configs, address_id, adr_zone_cache FROM pr_inventory WHERE inventor_id='$invId' AND estado_pub=1")); if (empty($inventory)){ exit("Acceso inválido"); }
    $pid=$inventory['pid'];

	$base=getProfileInfo($inventory['acc_owner'], 1);
	$seller=profileShowName($base, null, $inventory['acc_owner']);

    if ($_POST['unit'] != false){ $unity = $_POST['unit']; }
    else{ $unity=stockUnity_name($inventory['stock_unity']); }
	$cantidad = $_POST['cantidad'];

	### OBTENER EL PRECIO DEL PRODUCTO CON TODOS LOS DESCUENTOS Y OTROS APLICADOS ###
	$cantidad = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($cantidad)));
	$cantidad=floatval($cantidad);
	if ($cantidad <= 0 OR $cantidad == null){ $cantidad=1; }
	if ($inventory['price_type'] == 0){ $priceDat=getPrInvPrice($invId, $cantidad, false); }
	#################################################################################
} elseif (isset($inventory) && isset($cantidad) && isset($seller) && isset($priceDat) && isset($base) && isset($okFromServer)){
	#El acceso se dio por medio directo del servidor
	$cantidad = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($cantidad)));
	$cantidad=floatval($cantidad);
	if ($cantidad <= 0 OR $cantidad == null){ $cantidad=1; }
} else{ exit("Acceso inválido"); }

$sellerId = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($seller)));
$unity = htmlspecialchars(trim(@$unity));

if (@$_POST['shippingMethod'] === 'rt'){
	$shwRT="checked";
} elseif (@$_POST['shippingMethod'] === 'wd' OR @$_POST['shippingMethod'] === 'ws' OR @$_POST['shippingMethod'] === 'ss' OR @$_POST['shippingMethod'] === 'ts'){
	$shwDL="checked";
} elseif (@$_POST['shippingMethod'] === 'ac'){
	$shwAC="checked";
}

	$shipway3='<div class="acordeon marg-0">
        <input type="radio" onclick=\'updateShipping("ac", "na", "0")\' name="shipWay" id="rad3" value="3" '.@$shwAC.'>
        <label for="rad3" class="acordeon-titulo marg-0">
            <img src="'.$assetsLink.'images/handshake-white.svg" style="height: 27px;"> &nbsp; A acordar
        </label>
        <div class="acordeon-content white-font">
            <span style="font-size: 1.21em; margin-bottom: 6px; line-height: 23px;">
                Acordarás la fecha, medio y precio de la entrega directamente con el proveedor/vendedor.
            </span>
        </div>
    </div>';

    if ($inventory['address_id'] == 0){ //a acordar
    	echo $shipway3; $okShipping=true;
	} else{
    	$shipConf = json_decode($inventory['shipping_configs'], true, 512, JSON_BIGINT_AS_STRING);
    	$baseAdr = addressSellingConf($inventory['address_id']);
    	$adrConf = json_decode($baseAdr['preferences'],true,512,JSON_BIGINT_AS_STRING);

    	if (@$shipConf[0] == true){ //retiro en tienda
    		$pickup=array(); $stockTp=$inventory['stock_type']; $okShipping=true;
    		$invZone=$inventory['adr_zone_cache']; $thisAdrid=$inventory['address_id'];
    		$gThisDir=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT direccion FROM acc_address WHERE adr_id='$thisAdrid'"));

            require "rt_underworker.php"; echo'
        	<div class="acordeon marg-0">
                <input type="radio" name="shipWay" id="rad1" value="1" '.@$shwRT.'>
                <label for="rad1" class="acordeon-titulo marg-0">
                    &nbsp;<img src="'.$assetsLink.'images/shopping-bag.svg" style="height: 27px; margin-top: -2px;"> &nbsp; &nbsp;Retiro en Tienda/Sucursal
                </label>
                <div class="acordeon-content white-font">
                    <span style="font-size: 1.12em; margin-bottom: 6px;">Elige una tienda:</span>
                    <div style="margin-top: 4px !important;" class="marg-0">';
				
				//print_r($pickup);
				$c=0; foreach ($pickup as $zona => $cont){ $c++;
					if (!isset($zNames[$zona])){
						$zNames[$zona]=getZoneNameById($zona);
					} echo'
                    <div class="acordeon">
                        <input type="radio" name="ret'.$c.'" id="ret'.$c.'" value="'.$zona.'">
                        <label for="ret'.$c.'" class="acordeon-titulo marg-0">'.$zNames[$zona].'</label>
                        <div class="acordeon-content white-font usecheckbox" style="margin-top: 0 !important;">';
                        $m=0; foreach ($cont as $adrid => $info){ $m++;//print_r($info);
                        	$label=$info['dir']; $price=$info['price'];
                        	if ($price == 0){ $label.=" (<b>¡GRATIS!</b>)"; }
                        	else{ $label.=" ($".number_format($price,0,',','.').")"; }

                            if (!isset($info['invId'])){ //probablemente sea cobertura homogenea de inventario (traslados desde otra parte), por lo que aquí no hay stock (pero en otras sí)
                                $mxStck="notHere";
                            } else{
                                if (is_infinite($info['stock'])){ $mxStck="inf"; }
                                elseif ($info['stock'] == null){ $mxStck="unk"; }
                                else{ $mxStck=$info['stock']; }
                            }

                        	if (isset($changeGUI_Price) && $_POST['shippingMethod'] === 'rt' && decode($_POST['shippingId']) == $adrid){ echo'<script>document.getElementById(\'shippingAmount\').setAttribute("value", "'.$price.'"); document.getElementById(\'ret'.$c.'\').setAttribute("checked", "1");</script>'; $check="checked"; } else{ $check=null; }

                        	//updateShipping(1, '.$price.', "'.$mxStck.'", "'.$info['horario'].'", "'.encode($info['invId']).'")
                            echo'<div>
                                <input onclick=\'updateShipping("rt", "'.encode($adrid).'", "'.$price.'")\' type="radio" id="dsp1-'.$zona.'-op'.$m.'" name="fulfillment" value="'.encode($adrid).'" '.$check.'>
                                <label class="w-100p marg-0" for="dsp1-'.$zona.'-op'.$m.'" style="line-height: 21px;">'.$label.'</label>
                                <div class="acordeon-content grid-x" style="margin-top: 0 !important;">
                        			<div class="large-3 small-2 centr-centro-pag">
                        				<img src="'.$assetsLink.'images/shopping-bag.svg" style="height: 50px;">
                        			</div>
                        			<div class="large-9 small-10">';
		                        		$estadoDisp = "Disponible para retiro una vez que el vendedor confirme el pedido";
		                        		$glosaPickup = "Una vez confirmado el pago, debes esperar que el vendendor informe que el pedido está listo para retirar.";

                        				if ($adrid == $thisAdrid){
		                        			if ($adrConf[2]['pickupAv'] == 1){ //Disponible para retiro inmediato (confirmación inmediata)
		                        				if (!empty($info['horario'])){
		                        					$estadoDisp = "Compra ahora y retira de inmediato";
		                        					$glosaPickup = "Una vez confirmado el pago del pedido podrás acercarte al vendedor para retirar tu compra.";
		                        				}
		                        			} else{ } //Disponible según confirmación manual
                        				}

	                        			if ($mxStck == true && is_numeric($mxStck) && !empty($unity)){
	                        				$glosaPickup .= PHP_EOL."<b style='padding-top: 10px; display: block;'>De esta tienda puedes comprar hasta ".$mxStck." ".ucwords(mb_strtolower($unity))." <em>(consulta con el vendedor si deseas comprar/retirar más)</em>.</b>";
	                        			} elseif ($mxStck === "notHere"){
                                            $estadoDisp="Disponible para retiro una vez que los ítems sean trasladados";
                                            $glosaPickup .= PHP_EOL."<b style='padding-top: 10px; display: block;'>Esta tienda no tiene disponibilidad, por lo que debe ser trasladado desde otras bodegas y/o sucursales donde sí está disponible. <em>(Si la cantidad supera la que el vendedor tiene disponible, verás un mensaje)</em>.</b>";
                                        } echo'

                        				<h5 class="marg-0" style="line-height: 25px;"><b>'.$estadoDisp.'</b></h5>
                        				'.$glosaPickup.'';

                        				if (!empty($info['horario'])){ echo'
                        				</div>
                        				<div class="small-12">
                        					<h5 class="marg-0 cursiva">Horario de Retiro</h5>
                        					<em>'.$info['horario'].'</em>';
                        				} echo'
                        			</div>
		                        </div>
                            </div>';
                        } echo'
                        </div>
                    </div>';
				} echo'
                    </div>
                </div>
            </div>';
    	}

    	if (@$shipConf[1]['cf'] == true){ //despacho
    		$okShipping=true; echo'<div id="micMsg"></div>
            <div class="acordeon marg-0">
                <input type="radio" name="shipWay" id="rad2" value="2" '.@$shwDL.'>
                <label for="rad2" class="acordeon-titulo marg-0">
                    <img src="'.$assetsLink.'images/motorcycle.svg" style="height: 27px; margin-top: -2px;"> &nbsp; Entrega a Domicilio (Delivery)
                </label>
                <div class="acordeon-content white-font">'; $thisZid=getActualZoneId(); //Bug en Firefox???
					$citiesList=optReload4Return(CitiesSelectOpts(),$thisZid,null); //??

                	if (session_logged($_COOKIE['walker_session'])){ $logged=true; echo'
                		<span style="font-size: 1.12em; margin-bottom: 6px;">Enviar a esta dirección</span>
                        <div class="grid-x">';
                        	$adrList=listAddressWithDestinatario("encoded",null,null,null); echo'
                        	<div class="large-6 small-11" id="myDirs">';
                        	if ($adrList == null){ echo'
                        		<a onclick="addAddress()" class="w-100p marg-0 button secondary" style="height: 39px !important; font-size: 1.09em; line-height: 0;"><img src="'.$assetsLink.'images/plus-dark.svg" style="height: 15px; margin-top: -3px;"> &nbsp;Agregar Dirección</a>
                        		<script>document.getElementById("myDirs").setAttribute("class", "large-7 small-12");</script>
                        	  </div>';
                        	} else{ echo'
                                <select onchange="updateMic(2, this)" id="myAddress" class="w-100p marg-0">
                                	<option value="null" selected disabled>-- Seleccionar dirección --</option>';
                                	optReload($adrList, @$_GET['dirSelected']); echo'
                                </select>
                              </div>
                              <button type="button" class="lightdark-bg small-1 marg-0" style="height: 39px;" onclick="addAddress()"><img src="'.$assetsLink.'images/plus.svg" style="height: 15px;"></button>
                              <script>document.getElementById("myDirs").setAttribute("class", "large-6 small-10");</script>';
                        	} echo'
                            <button type="button" class="green-bg small-1 marg-0" style="height: 39px;" onclick="reloadAddress()"><img src="'.$assetsLink.'images/sync.svg" style="height: 15px;"></button>
                            <a href="/account/dashboard/address/" target="_blank" class="large-4 small-12 button secondary marg-0" style="height: 39px !important;">Mis Direcciones</a>
                        </div>
                        <div style="display: none;" id="newAddress_Space">
							<fieldset style="border: solid #fefa; margin-top: 13px;">
							    <legend style="font-size: 1.25em; font-family: Titillium-Bold; color: #fff; margin: 0;">Agregar Dirección de Envío</legend>

							    <div><span style="font-size: 1.23em;font-family: GlacialIndifference-Regular;">Destinatario</span>
							    <input class="displayBlock" type="text" id="d1" name="newAdr[destinatario]" placeholder="Juanita del Carmen" required disabled></div>

								<div><span style="font-size: 1.23em;font-family: GlacialIndifference-Regular;">Dirección</span>
								    <div class="grid-x">
									    <input class="large-6 small-12 displayBlock" type="text" name="newAdr[dir]" placeholder="Av. Girasoles #1623" id="d2" required disabled>
									    <select name="newAdr[loc]" class="large-6 small-12" id="d3" required disabled>'.
                							$citiesList.'
									    </select>
								    </div>
								</div>
							    
							    <div><span style="font-size: 1.23em;font-family: GlacialIndifference-Regular;">Teléfono</span>
							    <input class="displayBlock" type="number" name="newAdr[fono]" id="d4" placeholder="912345678" required disabled></div>

							    <center><button onclick="updateMic(1, null)" class="button primary marg-0" style="border-radius: 30px;border: solid #fefa;font-family: Titillium-Bold;font-size: 1.19em;padding: 6px 16px;box-shadow: 0 0 25px#fefaff;"><img src="'.$assetsLink.'images/check-solid.svg" style="height: 26px;margin-top: -5px;">&nbsp; Guardar Dirección</button></center>
							</fieldset>
                        </div>';
                	} else{ echo'
                		<span style="font-size: 1.12em; margin-bottom: 6px;">Enviar a...</span>
                		<select onchange="updateMic(0, this)" class="w-100p">'.
                			$citiesList.'
                		</select>'; //$_POST['zid'] también contiene el n de zona del usr
                	} echo'
                    <br>

                    <span style="font-size: 1.12em; margin-bottom: 6px;">Elige un Medio de Envío:</span>
                    <div style="margin-top: 4px !important;" class="marg-0">';
                    $invZ=mysqli_real_escape_string($alienBD, htmlspecialchars($inventory['adr_zone_cache']));

                    //Obtener grupos de zonas hijo (para despachos a domicilio si la zona seleccionada no es específica (ej. una región o todo chile))
						$hijos=getZoneChildren($thisZid); //Hijos de la zona de DESTINO
						if ($hijos != null){ $c=0; $lookupIn=null;
							foreach ($hijos as $key => $name){
								if ($c > 0){ $lookupIn.=" OR "; } $c++;
								$lookupIn.="JSON_SEARCH(tarifas, 'all', \"$key\", NULL, '$.*.to') IS NOT NULL";
							}
						} else{ //si no hay hijos es solo lo de esta zona (y el 0 de todo chile)
							$lookupIn="JSON_SEARCH(tarifas, 'all', \"$thisZid\", NULL, '$.*.to') IS NOT NULL";
						}

						#Incluir los medios que delcaran cobertura a TODO CHILE
							$lookupIn.=" OR JSON_SEARCH(tarifas, 'all', \"0\", NULL, '$.*.to') IS NOT NULL";

					//Obtener la región de la zona del inventario
						$pp=getZoneRegion($invZ);
						if (!empty($pp)){
							$frParent="OR JSON_SEARCH(tarifas, 'all', \"$pp\", NULL, '$.*.fr') IS NOT NULL";
						} else{ $frParent=null; }

						$queryFrom="JSON_SEARCH(tarifas, 'all', \"0\", NULL, '$.*.fr') IS NOT NULL OR JSON_SEARCH(tarifas, 'all', \"$invZ\", NULL, '$.*.fr') IS NOT NULL $frParent";
						

                    $mod[1]=""; $mod[2]="Pago contra entrega ";
                    $toptions[1]="Minutos apróx."; $toptions[2]="Hora/s";
                    $toptions[3]="Día/s Hábil/es"; $toptions[4]="Día/s calendario";
                    foreach ($shipConf[1]['w'] as $key => $dat) { $content=null;
                    	if ($dat == "wd"){ //walk delivery
                    		#si el stock está aquí mismo habilitar, sino saltar iteración
                    		if ($invZ == $thisZid) {
                    			$label="Walk Delivery <em>(beta)</em>";
                    			@$get=mysqli_query($alienBD, "SELECT profile_id, tarifa, delivery_tool FROM walk_delivery WHERE zona='$invZ'");

                    			$c=0; while ($wd=mysqli_fetch_assoc($get)){ $c++;
                    				if ($c == 1){
                    					$content.='<span style="font-size: 1.19em;">Selecciona un repartidor para completar la entrega <em><b>(Walk Delivery se encuentra en fase de pruebas, por lo que rogamos tenerlo en cuenta al solicitar este servicio)</b></em>.</span>';
                    				}
                    				$profNo=$wd['profile_id'];
                    				if (!isset($profiles[$profNo])){
			            				$me=getProfileInfo($profNo, 1);
				            			$profiles[$profNo]['name']=profileShowName($me, null, $profNo);
				            			$profiles[$profNo]['foto'] = profileImg($me);
				            			$profiles[$profNo]['tipo'] = $me['tipo'];
                    				}
                    				$deliveryTool=wd_dtoolImg($wd['delivery_tool']);

                                    $postCont=null;
                    				if (isset($changeGUI_Price) && $_POST['shippingMethod'] === 'wd' && decode($_POST['shippingId']) == $wd['profile_id']){ $postCont='<script>document.getElementById(\'shippingAmount\').setAttribute("value", "'.$wd['tarifa'].'"); document.getElementById(\'sp'.$key.'\').setAttribute("checked", "1");</script>'; $check="checked"; } else{ $check=null; }

                    				$content.='<input onclick=\'updateShipping("wd", "'.encode($wd['profile_id']).'", "'.$wd['tarifa'].'")\' type="radio" id="dsp2-wd-op'.$c.'" name="fulfillment" value="'.encode($profNo).'" '.$check.'>
                        				<label for="dsp2-wd-op'.$c.'" style="line-height: 21px; display: flex !important; align-items: center !important; justify-content: flex-start !important;">
                        					<div class="large-4 small-2 centr-centro-pag">
                        						<img loading="lazy" src="'.$profiles[$profNo]['foto'].'" style="max-height: 56px; border-radius: 3px;">
                        					</div>
                        					<div class="large-8 small-10 centr-centro-pag" style="padding-left: 13px;">
                        						<div><span class="w-100p" style="font-family: Titillium-Bold; display: block !important; font-size: 1.19em !important;">'.$profiles[$profNo]['name'].' &nbsp; <img src="'.$assetsLink.'images/'.$deliveryTool.'.svg" style="height: 23px; margin-top: -3px;"></span>
                        						$'.number_format($wd['tarifa'],0,',','.').'</div>
                        					</div>
                        				</label>';

                                    $content.=$postCont;
                    			}
                    		} else{ continue; }
                    	} elseif ($dat == "ws"){ //walk shipping
                    		$label="Walk Shipping";

                    		$get=mysqli_query($alienBD, "SELECT * FROM shipping_services WHERE acc_owner=0 AND estado=1 AND ($queryFrom) AND ($lookupIn)");
                    		$c=0; while ($ss=mysqli_fetch_assoc($get)){ $c++;
                    			$thisLimits=json_decode($ss['limits'], true, 512, JSON_BIGINT_AS_STRING);
                    			$shippingPrice=ssQuote($ss['tarifas'], "inventory", $inventory, $cantidad, $priceDat[0], $invZ, $thisZid, $thisLimits);

                                $postCont=null;
                    			if (isset($changeGUI_Price) && $_POST['shippingMethod'] === 'ws' && decode($_POST['shippingId']) == $ss['sird']){ $postCont='<script>document.getElementById(\'shippingAmount\').setAttribute("value", "'.$shippingPrice.'"); document.getElementById(\'sp'.$key.'\').setAttribute("checked", "1");</script>'; $check="checked"; } else{ $check=null; }

                    			$content.='
                    			<div class="acordeon">
		                            <input onclick=\'updateShipping("ws", "'.encode($ss['sird']).'", "'.$shippingPrice.'")\' type="radio" name="fulfillment" id="sp-ws-'.$c.'" value="'.encode($ss['sird']).'" '.$check.'>
		                            <label for="sp-ws-'.$c.'" class="acordeon-titulo marg-0">'.$ss['nname'].' <b><em>(+$'.number_format($shippingPrice, 0, ',', '.').')</em></b></label>
		                            <div class="acordeon-content grid-x" style="margin-top: 0 !important;">
                        				<div class="large-3 small-2 centr-centro-pag">
                        					<img src="'.$assetsLink.'logo/logo.png" style="max-height: 56px;">
                        				</div>
                        				<div class="large-9 small-10">';
                        					$dt=json_decode($ss['delivery_time'], true, 512, JSON_BIGINT_AS_STRING); $content.='
                        					<h5 class="marg-0"><b>Una vez despachado, entrega estimada <u>'.$dt['val'].' '.mb_strtolower($toptions[$dt['opt']]).'</u></b></h5>
                        					<em>'.nl2br($ss['glosa']).'</em>
                        				</div>
		                            </div>
		                        </div>';

                                $content.=$postCont;
                    		}
                    	} elseif ($dat == "sm"){ //métodos de envío del vendedor
                    		$label="Medios de Entrega del Vendedor";
                    		#hacer foreach y compilar los métodos que el vendedor eligió
                    			$myWay=null; $c=0;
                                foreach ($shipConf[1]['smWays'] as $ky => $value) {
                                    if ($value == "full"){
                                    	$myWay="acc_owner='".$inventory['acc_owner']."'"; break;
                                    } else{
                                    	$ssId=mysqli_real_escape_string($alienBD, htmlspecialchars($value));
                                    	if ($c > 0){ $coma=", "; } else{
                                    		$myWay="sird IN (";
                                    		$coma=null; $ok2Close=true;
                                    	}
                                    	$myWay.=$coma.$ssId; $c++;
                                    }
                                }
                                if (isset($ok2Close)){ $myWay.=")"; }

                    		#Get
                    		$get=mysqli_query($alienBD, "SELECT * FROM shipping_services WHERE $myWay AND estado=1 AND ($queryFrom) AND ($lookupIn)");
                    		$c=0; while ($ss=mysqli_fetch_assoc($get)){ $c++;
                    			$thisLimits=json_decode($ss['limits'], true, 512, JSON_BIGINT_AS_STRING);
                    			$shippingPrice=ssQuote($ss['tarifas'], "inventory", $inventory, $cantidad, $priceDat[0], $invZ, $thisZid, $thisLimits);

                                $postCont=null;
                    			if (isset($changeGUI_Price) && $_POST['shippingMethod'] === 'ss' && decode($_POST['shippingId']) == $ss['sird']){ $postCont='<script>document.getElementById(\'shippingAmount\').setAttribute("value", "'.$shippingPrice.'"); document.getElementById(\'sp'.$key.'\').setAttribute("checked", "1");</script>'; $check="checked"; } else{ $check=null; }

                    			$content.='
                    			<div class="acordeon">
		                            <input onclick=\'updateShipping("ss", "'.encode($ss['sird']).'", "'.$shippingPrice.'")\' type="radio" name="fulfillment" id="sp-ws-'.$c.'" value="'.encode($ss['sird']).'" '.$check.'>
		                            <label for="sp-ws-'.$c.'" class="acordeon-titulo marg-0">'.$ss['nname'].' <b><em>(+$'.number_format($shippingPrice, 0, ',', '.').')</em></b></label>
		                            <div class="acordeon-content grid-x" style="margin-top: 0 !important;">
                        				<div class="large-3 small-2 centr-centro-pag">
                        					<img src="'.profileImg($base).'" style="max-height: 56px;">
                        				</div>
                        				<div class="large-9 small-10">
                        					<h5><b>Una vez despachado, entrega estimada <u>';
                        					$dt=json_decode($ss['delivery_time'], true, 512, JSON_BIGINT_AS_STRING); $content.=
                        					$dt['val'].' '.mb_strtolower($toptions[$dt['opt']]).'</u></b></h5>
                        					<em>'.nl2br($ss['glosa']).'</em>
                        				</div>
		                            </div>
		                        </div>';

                                $content.=$postCont;
                    		}
                    	} elseif ($dat == "tps"){ //third-party shipping
                    		$label="Otras compañías de envío";

                    		#consultar por los medios que estén disponibles en el tramo de envío seleccionado
                    		$ownerId=mysqli_real_escape_string($alienBD, $inventory['acc_owner']); //vendedor
                    		$get=mysqli_query($alienBD, "SELECT * FROM shipping_services WHERE pub_use=1 AND estado=1 AND acc_owner != 0 AND acc_owner != '$ownerId' AND ($queryFrom) AND ($lookupIn)");
                    		$c=0; while ($ss=mysqli_fetch_assoc($get)){ $c++;
                    			$me=getProfileInfo($ss['acc_owner'], 1);
                    			$thisLimits=json_decode($ss['limits'], true, 512, JSON_BIGINT_AS_STRING);
                    			$shippingPrice=ssQuote($ss['tarifas'], "inventory", $inventory, $cantidad, $priceDat[0], $invZ, $thisZid, $thisLimits);

                                $postCont=null;
                    			if (isset($changeGUI_Price) && $_POST['shippingMethod'] === 'ts' && decode($_POST['shippingId']) == $ss['sird']){ $postCont='<script>document.getElementById(\'shippingAmount\').setAttribute("value", "'.$shippingPrice.'"); document.getElementById(\'sp'.$key.'\').setAttribute("checked", "1");</script>'; $check="checked"; } else{ $check=null; }

                    			$content.='
                    			<div class="acordeon">
		                            <input onclick=\'updateShipping("ts", "'.encode($ss['sird']).'", "'.$shippingPrice.'")\' type="radio" name="fulfillment" id="sp-ts-'.$c.'" value="'.encode($ss['sird']).'" '.$check.'>
		                            <label for="sp-ts-'.$c.'" class="acordeon-titulo marg-0">'.$ss['nname'].' <b><em>(+$'.number_format($shippingPrice, 0, ',', '.').')</em></b></label>
		                            <div class="acordeon-content grid-x" style="margin-top: 0 !important;">
                        				<div class="large-3 small-2 centr-centro-pag">
                        					<img src="'.profileImg($me).'" style="max-height: 56px; border-radius: 3px;">
                        				</div>
                        				<div class="large-9 small-10">
                        					<h5><b>Una vez despachado, entrega estimada <u>';
                        					$dt=json_decode($ss['delivery_time'], true, 512, JSON_BIGINT_AS_STRING); $content.=
                        					$dt['val'].' '.mb_strtolower($toptions[$dt['opt']]).'</u></b></h5>
                        					<em>'.nl2br($ss['glosa']).'</em>
                        				</div>
		                            </div>
		                        </div>';

                                $content.=$postCont;
                    		}
                    	}

                    	if ($content != null){ echo'
	                        <div class="acordeon">
	                            <input type="radio" name="shipping" id="sp'.$key.'" value="'.encode($dat).'">
	                            <label for="sp'.$key.'" class="acordeon-titulo marg-0">'.$label.'</label>
	                            <div class="acordeon-content white-font usecheckbox" style="margin-top: 0 !important;">
	                            	'.$content.'
	                            </div>
	                        </div>'; $gotDelWays=true;
                    	}
                    }

                    if (!isset($gotDelWays)){
                    	if (isset($logged)){ $cosa="dirección"; } else{ $cosa="zona"; }
                    	echo'<h4 class="center" style="font-family: Titillium-Bold; background-color: darkblue; border-radius: 50px; padding: 15px; line-height: 26px;">Ahora mismo no hay medios con despacho a domicilio para la '.$cosa.' seleccionada 😥.</h4>';
                    } echo'
                    </div>';

                    if (isset($gotDelWays)){ echo' <br>
	                    <span style="font-size: 1.12em; margin-bottom: 6px;">Lo necesitas...</span>
	                    <select>
	                        <option value="0">Lo antes posible</option>
	                        <!--<option value="1">Más adelante/Otra hora (Especificar más abajo)</option>-->
	                    </select>';
                    } echo'

                </div>
            </div>'; ?>
            <script>
				function addAddress(){
					document.getElementById('d1').removeAttribute("disabled");
					document.getElementById('d2').removeAttribute("disabled");
					document.getElementById('d3').removeAttribute("disabled");
					document.getElementById('d4').removeAttribute("disabled");
					document.getElementById('newAddress_Space').setAttribute("style", "display: block;");
				}

				function reloadAddress(){
	            	var ahorro = document.getElementById('savingC').innerHTML;
	            	ahorro = ahorro.replace(/\$/g,'');
	            	ahorro = ahorro.replace(/\./g,''); ahorro = ahorro.replace(/\,/g,'');
	            	ahorro = (ahorro == null || ahorro == undefined || ahorro == "" || ahorro == "...") ? 0 : ahorro;

	            	var total = document.getElementById('subtotal').innerHTML;
	            	total = total.replace(/\$/g,'');
	            	total = total.replace(/\./g,''); total = total.replace(/\,/g,'');
	            	total = (total == null || total == undefined || total == "" || total == "...") ? 0 : total;
	            	var finalPrice = (parseInt(total) - parseInt(ahorro));

	            	$.ajax({
						type: 'POST', 
						url: '/search/holder/syncAddress.php',
						data: null,
						beforeSend: function () {
						    $("#myAddress").html("<option value='null'>Cargando...</option>");
						},
						success: function (data){ //window.location.hash = '#focusme';
						    $("#myAddress").html(data);

							document.getElementById('shippingMethod').value='';
							document.getElementById('shippingId').value='';
							document.getElementById('shippingAmount').value='';
							document.getElementById('shippingVal').innerHTML="Sin seleccionar";
							document.getElementById('finalPrice').innerHTML=formatNumber.new(finalPrice, "$");
						},
						error: function (data){
						    $("#myAddress").html("<option value='null'>Error al obtener las direcciones</option>");
							document.getElementById('shippingMethod').value='';
							document.getElementById('shippingId').value='';
							document.getElementById('shippingAmount').value='';
							document.getElementById('shippingVal').innerHTML="Error al calcular valor de envío";

							document.getElementById('finalPrice').innerHTML=formatNumber.new(finalPrice, "$");
						}
					});
				}<?php

                if (isset($reviewFc)){ ?>

                    function updateShipping(what, id, price){
                        if (what == null || what == undefined || what == "" || id == null || id == undefined || id == "") { //alert(what + id);
                            document.getElementById('shippingVal').innerHTML="Sin seleccionar";
                        } else {
                            //document.getElementById('shippingMethod').setAttribute('value', what);
                            //document.getElementById('shippingId').setAttribute('value', id);

                            $.ajax({
                                type: 'POST',
                                url: 'cat.php?target=mouse&what='+what+'&ider='+id+'&id=<?=@$searchKey?>',
                                data: $('#fulfillmentConfigs').serialize(),
                                beforeSend: function () {
                                    window.location.hash = '#loading';
                                },
                                success: function (data){ //window.location.hash = '#focusme';
                                    window.history.back(1);
                                    $("#micMsg").html(data);
                                    window.location.href="<?=$revLink?>";
                                },
                                error: function (data){
                                    window.history.back(1);
                                    $("#micMsg").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
                                }
                            });
                        }
                    }
                <?php } ?>

				function updateMic(action, zona){
                    if (zona != null){
                        zone = zona.options[zona.selectedIndex].value;
                    } else{
                        zone = '';
                    }<?php

                    if (isset($reviewFc)){ ?>
                        $.ajax({
                            type: 'POST',
                            url: 'cat.php?cow='+action+'&duck='+zone+'&id=<?=@$searchKey?>',
                            data: $('#fulfillmentConfigs').serialize(),
                            beforeSend: function () {
                                window.location.hash = '#loading';
                            },
                            success: function (data){ //window.location.hash = '#focusme';
                                window.history.back(1);
                                $("#micMsg").html(data);
                                window.location.href="<?=$revLink?>";
                            },
                            error: function (data){
                                window.history.back(1);
                                $("#micMsg").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
                            }
                        });
                    <?php } else{ ?>
    	            	var ahorro = document.getElementById('savingC').innerHTML;
    	            	ahorro = ahorro.replace(/\$/g,'');
    	            	ahorro = ahorro.replace(/\./g,''); ahorro = ahorro.replace(/\,/g,'');
    	            	ahorro = (ahorro == null || ahorro == undefined || ahorro == "" || ahorro == "...") ? 0 : ahorro;

    	            	var total = document.getElementById('subtotal').innerHTML;
    	            	total = total.replace(/\$/g,'');
    	            	total = total.replace(/\./g,''); total = total.replace(/\,/g,'');
    	            	total = (total == null || total == undefined || total == "" || total == "...") ? 0 : total;
    	            	var finalPrice = (parseInt(total) - parseInt(ahorro));

    	            	$.ajax({
    						type: 'POST',
    						url: 'updateZic.php?cow='+action+'&duck='+zone,
    						data: $('#fulfillmentConfigs').serialize(),
    						beforeSend: function () {
                                $("#micMsg").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Cargando 💥</h1></div><div style='margin-top: -13px;'><h3 class='marg-0' style='line-height: 29px;'><center>Espera unos instántes...</center></h3></div></div>");
    						},
    						success: function (data){ //window.location.hash = '#focusme';
        						$("#micMsg").html(data);

        						document.getElementById('shippingMethod').value='';
        						document.getElementById('shippingId').value='';
        						document.getElementById('shippingAmount').value='';
        						document.getElementById('shippingVal').innerHTML="Sin seleccionar";
        						document.getElementById('finalPrice').innerHTML=formatNumber.new(finalPrice, "$");
    						},
    						error: function (data){
    						    $("#micMsg").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
    							document.getElementById('shippingMethod').value='';
    							document.getElementById('shippingId').value='';
    							document.getElementById('shippingAmount').value='';
    							document.getElementById('shippingVal').innerHTML="Error al calcular valor de envío";
    							document.getElementById('finalPrice').innerHTML=formatNumber.new(finalPrice, "$");
    						}
    					});<?php
                    } ?>
				}
            </script><?php
    	}

    	if (@$shipConf[2] == true){ echo $shipway3; $okShipping=true; }
	}

	if (!isset($okShipping)){ ?>
		<script>document.getElementById("shippingMethod").value="fake";</script><?php
	}
?>