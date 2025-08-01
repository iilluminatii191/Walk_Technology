<?php
if ($data['loc_type'] == 1 && $data['adr_id'] > 0){
	$manzana=$data['adr_id'];
	$w=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT zona, direccion, horario FROM acc_address WHERE adr_id='$manzana'"));
	$thisHorario=json_decode($w['horario'],true,512,JSON_BIGINT_AS_STRING);
}

function checkIfIsInHorario($dia, $t1, $t2){
	$diaActual=date("N"); $horaActual=date("H:i");

	if ($t1 <= $horaActual && $horaActual <= $t2){ $enHorario=true; }
	else{ $enHorario=false; }

	if ($dia === 0){ //Todos los días
		return $enHorario;
	} elseif ($diaActual === $dia){
		return $enHorario;
	} else{ //No está actualmente disponible
		return false;
	}
}

$kiwi=0; $modTarifa=array(); $tarifs=$price_configs; //print_r($tarifs); echo"<br>";
foreach ($modals as $llave => $content){ $kiwi++;
	#Chequear si el medio está disponible ahora (los que no están disponibles marcar como no disponibles, pero dejar abierta la ventana para que lo soliciten si es necesario (remarcar que el vendedor le puede cancelar la compra por lo mismo))
		if ($content['dp'] === 0){ //24x7
			$thisDisp=0; $thisOk=true;
		} elseif ($content['dp'] === 1 && !empty($content['h'])){ //según horario
			foreach ($content['h'] as $hk => $bellota){
				if (checkIfIsInHorario($bellota['d'], $bellota['t1'], $bellota['t2'])){
					$thisOk=true; $thisDisp=1; break;
				}
			}
		} elseif ($content['dp'] === 2 && !empty($w)){ //según horario de sucursal
				if (!empty($thisHorario)){
					if (checkIfIsInHorario($bellota['d'], $bellota['t1'], $bellota['t2'])){ $thisOk=true; $thisDisp=2; break; }
				} else{ $runDisp4=true; }
		} elseif ($content['dp'] === 5 && !empty($agenda)){ //según agenda
			$thisDisp=5; $thisOk=true;
		} else{ $runDisp4=true; }

		if (isset($runDisp4)){ //$content['dp'] === 4 (a acordar)
			$thisDisp=4; $thisOk=true;
		}

		$sChildren[$content['md']][$kiwi]['dp']=$thisDisp;
		$sChildren[$content['md']][$kiwi]['status']=$thisOk;

	//Visibilizar los medios (modalidades) disponibles e indicar disponibilidad en lo inmediato
		$thisNm="okMd".$content['md']; $$thisNm=true;
		unset($thisOk);

    //Setear tarifas de la modalidad (si aplica)
        if (!isset($modTarifa[$content['md']])){ $modTarifa[$content['md']]=0; }
        if (@$tarifs[0]['ct'] == 2){ //solo si es tarifa dinámica
            foreach ($tarifs as $x => $bb){
                if ($x == 0){ continue; }
                if (!isset($bb['pv']) OR !is_numeric($bb['pv']) OR empty($bb['pv'])){ continue; }
                if ($bb['cr'] == -12){ // si el criterio es una modalidad (-12)
                    if ($bb['co'][1] != $llave){ continue; }
                    if ($bb['op'] == 0){ //operador 0 = es
                        if ($bb['pi'] == 0){ //aumenta
                            $modTarifa[$content['md']]+=$bb['pv']; //se suma
                        } elseif ($bb['pi'] == 1){ //disminuye
                            $modTarifa[$content['md']]-=$bb['pv']; //se resta
                        } //el 3 es queda pendiente
                    } elseif ($bb['op'] == 1){ //operador 1 = no es
                        //aplicar la tarifa a todos las demás modalidades (menos esta obviamente)
                        foreach ($modals as $kk => $pp){
                            if (!isset($modTarifa[$kk])){
                                $modTarifa[$kk]=0;
                            }

                            if ($bb['pi'] == 0){ //aumenta
                                $modTarifa[$kk]+=$bb['pv']; //se suma
                            } elseif ($bb['pi'] == 1){ //disminuye
                                $modTarifa[$kk]-=$bb['pv']; //se resta
                            } //el 3 es queda pendiente
                        }
                    }
                }
            }
        }
} //echo"<br>"; print_r($modTarifa);

function showAgenda($agenda, $way){
    if ($agenda[1]['rf'] == 1){ $agRqf="required"; $ast="*"; }
    echo'<p class="marg-0 pg-var-holder" style="line-height: 24px;">Agendar hora'.@$ast.'</p>
	<hr class="marg-0 pgvh-var">';

    foreach ($agenda[0] as $key => $data){
    	if ($data['valor'] > 0){
    		$thisXtraPrice=number_format($data['valor'], 0, ',', '.');
    	} else{ $thisXtraPrice=null; }

        global $agSelection; if ($agSelection == $key){ $agChkd="checked"; } echo'

	    <input type="checkbox" onclick=\'refresh4Shipping('.$way.', '.$data['valor'].', "'.encode($key).'")\' name="agenda" id="ag'.$agendaEchoes.'-'.$key.'" value="'.$key.'" '.@$agRqf.' '.$agChkd.'>
	    <label class="w-100p" for="ag'.$agendaEchoes.'-'.$key.'">'.date("d/m/Y", strtotime($value['dia'])).' a las '.$value['hora'].'hrs.'.$thisXtraPrice.'</label>';
    }
}

if (isset($w) && !empty($w)){ //es dirección
	$invZ=$w['zona'];
} else{ $invZ=$data['stock_loc']; } //es zona

if (isset($shipWay)){
    $vvar="shw".$shipWay; $$vvar = "checked";
    if ($shipWay === 'delivery' OR $shipWay === 'wd'){ $shwDOM="checked"; }
}

$agendaEchoes=0;
if (isset($okMd0)){ //a distancia (digitalmente)
	$gotDelWays=true; $meAvailable=false;
	echo '<div class="acordeon marg-0">
        <input type="radio" onclick=\'refresh4Shipping("dig", '.@$modTarifa[0].', null)\' name="shipWay" id="rad0" value="0" '.@$shwdig.'>
        <label for="rad0" class="acordeon-titulo marg-0">
            <img src="'.$assetsLink.'images/broadcast-tower.svg" style="height: 27px;"> &nbsp; A distancia (digitalmente)
        </label>
        <div class="acordeon-content white-font usecheckbox">
            <span style="font-size: 1.21em; margin-bottom: 6px; line-height: 23px;">
                Al confirmar la solicitud del servicio podrás establecer contacto directo con el proveedor para coordinar.';
                foreach ($sChildren[0] as $k => $d){
                	if ($d['dp'] == 5 && !isset($hereShowedAg)){
                		$agendaEchoes++; $hereShowedAg=true;
						showAgenda($agenda, "dig");
                	} elseif ($d['status'] == true){
                		$meAvailable=true;
                	}
                }
                if ($meAvailable == false){ //Nada está disponible ahora
                	echo'<div class="small-12"><h4 class="center" style="font-family: Titillium-Bold; background-color: darkblue; border-radius: 50px; padding: 15px; line-height: 26px;">Ahora mismo este medio de entrega no está disponible 😥.<br>Si continúas con la solicitud y no es factible la entrega del servicio, es posible que el vendedor anule la orden.</h4></div>';
                } echo'
            </span>
        </div>
    </div>';
}
if (isset($okMd2)){ //rt o pto. de encuento
	if (@$catInfo['tipo'] == 4 OR @$_GET['ardilla'] == 4){ //Producto a medida
		$rtName="Retiro en Tienda/Sucursal"; $img="shopping-bag.svg";
		$glosa="Podrás retirar en la tienda/sucursal ubicada en"; $pcG=" de retiro";
	} else{
		$rtName="Reunirse en Punto de Encuentro"; $img="map-marker-alt.svg"; $supX="x";
		$glosa="Deberás concurrir al punto de encuentro fijado por el vendedor en";
	} $gotDelWays=true; $meAvailable=false; if (isset($w)){ $storeId=encode($manzana); } else{ $storeId=null; }
	echo '<div class="acordeon marg-0">
        <input type="radio" onclick=\'refresh4Shipping("rt'.@$supX.'", '.@$modTarifa[2].', "'.$storeId.'")\' name="shipWay" id="rad2" value="2" '.@$shwrt.@$shwrtx.'>
        <label for="rad2" class="acordeon-titulo marg-0">
            <img src="'.$assetsLink.'images/'.$img.'" style="height: 27px;"> &nbsp; '.$rtName.'
        </label>
        <div class="acordeon-content white-font">
            <span style="font-size: 1.21em; margin-bottom: 6px; line-height: 23px;">'.$glosa.' <b>'.adrNameFormater($invZ, @$w['direccion']).'</b>';
            	if (!empty($thisHorario)){ //OR el horario configurado (el último si configuró más de una vez modalidad de retiro en tienda basado en horario)
            		echo" en el siguiente horario".@$pcG.":</span>
            		<em>".guiHorario($w['horario'])."</em>";
            	} else{ echo'
            </span>'; }

            foreach ($sChildren[2] as $k => $d){
            	if ($d['dp'] == 5 && !isset($hereShowedAg)){
            		$agendaEchoes++; $hereShowedAg=true;
					showAgenda($agenda, "rt");
            	} elseif ($d['status'] == true){
            		$meAvailable=true;
            	}
            }
            if ($meAvailable == false){ //Nada está disponible ahora
            	echo'<div class="small-12"><h4 class="center" style="font-family: Titillium-Bold; background-color: darkblue; border-radius: 50px; padding: 15px; line-height: 26px;">Ahora mismo este medio de entrega no está disponible 😥.<br>Si continúas con la solicitud y no es factible la entrega del servicio, es posible que el vendedor anule la orden.</h4></div>';
            } echo'
        </div>
    </div>';
}
if (isset($okMd1) OR $data['walk_del'] == 1){ //a domicilio

	$gotDelWays=true; $meAvailable=false;
	echo '<div class="acordeon marg-0">
        <input type="radio" onclick=\'\' name="shipWay" id="rad1" value="1" '.@$shwDOM.'>
        <label for="rad1" class="acordeon-titulo marg-0">
            <img src="'.$assetsLink.'images/motorcycle.svg" style="height: 27px;"> &nbsp; Entrega a Domicilio (Delivery)
        </label>
        <div class="acordeon-content white-font">'; //Si no hay valor de envío, indicar que este será fijado manualmente

        if (isset($preZid)){ $thisZid=$preZid; }
        else{
            $thisZid=getActualZoneId();
            $citiesList=optReload4Return(CitiesSelectOpts(),$thisZid,null);
        }

    	if (@$logged == true){ echo'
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
                    	optReload($adrList, @$delid); //el pato (alias delid) se le pasa al zicmachine
                    	echo'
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

            foreach ($sChildren[1] as $k => $d){
            	if ($d['dp'] == 5 && !isset($hereShowedAg)){
            		$agendaEchoes++; $hereShowedAg=true;
					showAgenda($agenda, "domSAG");
            	} elseif ($d['status'] == true){
            		$meAvailable=true;
            	}
            }

            #Chequear si la zona seleccionada está en el radio de cobertura de la oferta
            	if ($invZ == $thisZid){ //la zona de la oferta corresponde directamente a la seleccionada por el cliente
            		$zOk = true;
            	} else{ //No se debería llegar a esto por medios normales, pero por si acaso lo agrego igual..
	            	$zChildren=getZoneChildren($invZ); $zOk=false;
	            	if ($zChildren != null){
	            		foreach ($zChildren as $tzid => $name){
	            			if ($tzid == $thisZid){ //thisZid es la zona seleccionada actualmente
	            				$zOk=true; break;
	            			}
	            		}
	            	}
            	}

            if ($meAvailable == false OR $zOk == false){ //Nada está disponible ahora
            	echo'<div class="small-12"><h4 class="center" style="font-family: Titillium-Bold; background-color: darkblue; border-radius: 50px; padding: 15px; line-height: 26px;">Ahora mismo este medio de entrega no está disponible en tu zona 😥.<br>Si continúas con la solicitud y no es factible la entrega del servicio, es posible que el vendedor anule la orden.</h4></div>';
            } else{ echo'
                <input type="radio" onclick=\'refresh4Shipping("domSM", '.@$modTarifa[1].', null)\' name="shipping" id="sp0" value="0" '.@$shwdelivery.'>
                <label for="sp0" class="acordeon-titulo marg-0"><!--Servicio de -->Entrega definida por el vendedor</label>';

                $content=null;
                if ($invZ == $thisZid){
                	@$get=mysqli_query($alienBD, "SELECT profile_id, tarifa, delivery_tool FROM walk_delivery WHERE zona='$invZ'");
	            	$c=0; while ($wd=mysqli_fetch_assoc(@$get)){ $c++; $thisChecked=null;
	            		$profNo=$wd['profile_id'];
	            		if (!isset($profiles[$profNo])){
			        		$me=getProfileInfo($profNo, 1);
				    		$profiles[$profNo]['name']=profileShowName($me, null, $profNo);
				    		$profiles[$profNo]['foto'] = profileImg($me);
				    		$profiles[$profNo]['tipo'] = $me['tipo'];
	            		}
	            		$deliveryTool=wd_dtoolImg($wd['delivery_tool']);

	            		if (isset($changeGUI_Price) && $_POST['shippingMethod'] === 'wd' && decode($_POST['shippingId']) == $wd['profile_id']){ echo'<script>document.getElementById(\'shippingAmount\').setAttribute("value", "'.$wd['tarifa'].'"); document.getElementById(\'sp'.$key.'\').setAttribute("checked", "1");</script>'; $check="checked"; } else{ $check=null; }

                        if (isset($shipId)){
                            if ($shipId == $profNo){ $thisChecked="checked"; }
                        }

	            		$content.='<input onclick=\'refresh4Shipping("domWD", "'.$wd['tarifa'].'", "'.encode($wd['profile_id']).'")\' type="radio" id="dsp2-wd-op'.$c.'" name="fulfillment" value="'.encode($profNo).'" '.$thisChecked.'>
	                		<label for="dsp2-wd-op'.$c.'" style="line-height: 21px; display: flex !important; align-items: center !important; justify-content: flex-start !important;">
	                			<div class="large-4 small-2 centr-centro-pag">
	                				<img loading="lazy" src="'.$profiles[$profNo]['foto'].'" style="max-height: 56px; border-radius: 3px;">
	                			</div>
	                			<div class="large-8 small-10 centr-centro-pag" style="padding-left: 13px;">
	                				<div><span class="w-100p" style="font-family: Titillium-Bold; display: block !important; font-size: 1.19em !important;">'.$profiles[$profNo]['name'].' &nbsp; <img src="'.$assetsLink.'images/'.$deliveryTool.'.svg" style="height: 23px; margin-top: -3px;"></span>
	                				$'.number_format($wd['tarifa'],0,',','.').'</div>
	                			</div>
	                		</label>';
	            	}
                }
            	if (!empty($content)){ echo'
                    <div class="acordeon">
                        <input type="radio" name="shipping" id="sp1" value="1" '.@$shwwd.'>
                        <label for="sp1" class="acordeon-titulo marg-0">Walk Delivery (beta)</label>
                        <div class="acordeon-content white-font usecheckbox" style="margin-top: 0 !important;">
                        	<span style="font-size: 1.19em;">Selecciona un repartidor para completar la entrega <em><b>(Walk Delivery se encuentra en fase de pruebas, por lo que rogamos tenerlo en cuenta al solicitar este servicio)</b></em>.</span>'.
                			 $content.'
                        </div>
                    </div>';
            	}
            } echo'
            </div>
        </div>
    </div>';
}
if (isset($okMd3)){ //a acordar
	$gotDelWays=true; $meAvailable=false;
	echo '<div class="acordeon marg-0">
        <input type="radio" onclick=\'refresh4Shipping("ac", '.@$modTarifa[3].', null)\' name="shipWay" id="rad3" value="3" '.@$shwac.'>
        <label for="rad3" class="acordeon-titulo marg-0">
            <img src="'.$assetsLink.'images/handshake-white.svg" style="height: 27px;"> &nbsp; A acordar
        </label>
        <div class="acordeon-content white-font">
            <span style="font-size: 1.21em; margin-bottom: 6px; line-height: 23px;">
                Acordarás la fecha, medio y precio de la entrega directamente con el proveedor/vendedor.';
                foreach ($sChildren[3] as $k => $d){
                	if ($d['dp'] == 5 && !isset($hereShowedAg)){
                		$agendaEchoes++; $hereShowedAg=true;
						showAgenda($agenda, "ac");
                	} elseif ($d['status'] == true){
                		$meAvailable=true;
                	}
                }
                if ($meAvailable == false){ //Nada está disponible ahora
                	echo'<div class="small-12"><h4 class="center" style="font-family: Titillium-Bold; background-color: darkblue; border-radius: 50px; padding: 15px; line-height: 26px;">Ahora mismo este medio de entrega no está disponible 😥.<br>Si continúas con la solicitud y no es factible la entrega del servicio, es posible que el vendedor anule la orden.</h4></div>';
                } echo'
            </span>
        </div>
    </div>';
} ?>

<script>
    <?php require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/formatNumber.js"; ?>

    function refresh4Shipping(way, price, id){
        if (way === "domSM") {
            var shipMsg="Medio seleccionado:<br><b>Despacho a domicilio <em>(por el vendedor)</em></b>";
            var shipMtd="delivery";
        } else if (way === "domWD") {
            var shipMsg="Medio seleccionado:<br><b>Despacho a domicilio <em>(Walk Delivery)</em></b>";
            var shipMtd="wd";
        } else if (way === "domSAG") { //agenda
            var shipMsg="Medio seleccionado:<br><b>Despacho a domicilio <em>(Agendado)</em></b>";
            var shipMtd="delivery";
            document.getElementById("agPrice").value=price;
        } else if (way === "rt") {
            var shipMsg="Medio seleccionado:<br><b>Retiro en Tienda/Sucursal</b>";
            var shipMtd="rt";
        } else if (way === "rtx") {
            var shipMsg="Medio seleccionado:<br><b>Punto de Encuentro</b>";
            var shipMtd="rtx";
        } else if (way === "dig") {
            var shipMsg="Medio seleccionado:<br><b>A distancia <em>(digital)</em></b>";
            var shipMtd="dig";
        } else if (way === "ac"){
            var shipMsg="Medio seleccionado:<br><b>A acordar</b>";
            var shipMtd="ac";
        } else{
            var shipMsg="Selecciona un medio para el cumplimiento del servicio.";
            alert("Debes seleccionar un medio de entrega/cumplimiento para continuar.");
            var shipMtd=null;
        }<?php

        if (!isset($reviewFc)){ ?>
            document.getElementById("shippingVal").innerHTML=shipMsg;
            document.getElementById("shippingMethod").value=shipMtd;
            document.getElementById("shippingId").value=id;
            document.getElementById("shippingPrice").value=price;

            var total = document.getElementById('svPrResNum').value;
            var agPrice = document.getElementById('agPrice').value;
            if (total != null && price != null){
                total = (total == null || total == undefined || total == "" || total == "...") ? 0 : total;
                price = (price == null || price == undefined || price == "" || price == "...") ? 0 : price;
                agPrice = (agPrice == null || agPrice == undefined || agPrice == "" || agPrice == "...") ? 0 : agPrice;
                var finalPrice = (parseInt(total) + parseInt(price) + parseInt(agPrice));

                var result=formatNumber.new(finalPrice, "$");
                if (result === "$NaN") {
                    document.getElementById("svPrResult").innerHTML="<h4 class='marg-0'><b>Lo sentimos, ha ocurrido un error 😥.</b><br>Por favor reinicia la página e intenta nuevamente.</h4>";
                } else{
                    document.getElementById("svPrResult").innerHTML=result;
                }
            }<?php
        } else{ ?>
            $.ajax({
                type: 'POST',
                url: 'cat.php?target=mouse&what='+shipMtd+'&ider='+id+'&id=<?=@$searchKey?>',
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
        <?php } ?>
    }

    function addAddress(){
        document.getElementById('d1').removeAttribute("disabled");
        document.getElementById('d2').removeAttribute("disabled");
        document.getElementById('d3').removeAttribute("disabled");
        document.getElementById('d4').removeAttribute("disabled");
        document.getElementById('newAddress_Space').setAttribute("style", "display: block;");
    }

    function reloadAddress(){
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
            },
            error: function (data){
                $("#myAddress").html("<option value='null'>Error al obtener las direcciones</option>");
                document.getElementById('shippingMethod').value='';
                document.getElementById('shippingId').value='';
            }
        });
    }

    function updateMic(action, zona){
        if (zona != null){
            zone = zona.options[zona.selectedIndex].value;
        } else{ zone = ''; }<?php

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
            document.getElementById("shippingMethod").value=null;
            document.getElementById("shippingId").value=null;
            document.getElementById("shippingPrice").value=null;
            document.getElementById("agPrice").value=null;
            document.getElementById("shippingVal").innerHTML="Selecciona un medio para el cumplimiento del servicio.";

            $.ajax({
                type: 'POST', 
                url: 'updateZic.php?cow='+action+'&duck='+zone+'&lechuza=<?=urlencode($_POST['seller'])?>&ardilla=<?=@$catInfo['tipo']?>',
                data: $('#lastForm').serialize(),
                beforeSend: function () {
                    $("#f_block").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Recalculando 🧮</h1></div><div style='margin-top: -13px;'><h3 class='marg-0' style='line-height: 29px;'><center>Espera mientras recalculamos los detalles...</center></h3></div></div>");
                },
                success: function (data){ //window.location.hash = '#focusme';
                    $("#f_block").html(data);
                },
                error: function (data){
                    $("#f_block").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
                }
            });
        <?php } ?>
    }
</script>