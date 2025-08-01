<?php if (isset($fromInside) OR isset($_GET['lastBulk'])){ } else{ exit(); } $script=null;
if (!isset($fromInside) && isset($_GET['lastBulk'])){
	$bulkId=$_GET['lastBulk']; $idd=null; if (empty($_POST['item'])) { exit(); }
} else{ $idd=' id="bulkDiv'.$bulkId.'"'; }
    $disableAllBD=true; $modulo[1]="minifier"; require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; //solo para cargar fc optReload4Return | y al agregar otro bulto solo el assets link
require_once 'conejo_blanco.php';
if (!isset($od)){ if (!isset($_GET['od'])){ exit(); } else{ $od=$_GET['od']; } } $banana='

<div style="margin-top: 75px;"'.$idd.'>
    <div class="h4 white-font" style="font-family: Titillium-Bold; letter-spacing: 0.2px; padding: 0.5px 15px; border-top-left-radius: 11px; border-top-right-radius: 11px; margin-bottom: 0; width: fit-content; z-index: 999; position: relative; background: #f1004d; border-bottom-right-radius: 9px; cursor: default;">BULTO '.$bulkId.' &nbsp;<button type="button" onclick="killMe(\'bulkDiv'.$bulkId.'\')"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 22px;margin-top: -5px;"></button></div>
    <div class="dark-bg" style="border-top-right-radius: 11px; border-bottom-right-radius: 11px; border-bottom-left-radius: 11px; background-color: #3e0090 !important;/*background-color: darkslateblue !important;*/">
        <div class="grid-x grid-padding-x" style="padding: 5px 0;">
            <!-- DIMENSIONES Y PESO -->
            <div class="medium-6 small-12 cell" style="margin-bottom: 15px;">
                <span class="w-100p displayBlock bold" style="font-size: 1.39em;">Dimensiones</span>
                <div class="grid-x">
                    <div class="large-2 small-3"><input type="number" name="bulk['.$bulkId.'][config][largo]" class="displayBlock w-100p marg-0" style="border-radius: 6px;" placeholder="Largo" /></div>
                    <div class="large-2 small-1 centr-centro-pag h5 marg-0">x</div>
                    <div class="large-2 small-3"><input type="number" name="bulk['.$bulkId.'][config][ancho]" class="displayBlock w-100p marg-0" style="border-radius: 6px;" placeholder="Ancho" /></div>
                    <div class="large-2 small-1 centr-centro-pag h5 marg-0">x</div>
                    <div class="large-2 small-3"><input type="number" name="bulk['.$bulkId.'][config][alto]" class="displayBlock w-100p marg-0" style="border-radius: 6px;" placeholder="Alto" /></div>
                    <div class="large-2 small-1 centr-centro-pag h5 marg-0">cm.</div>
                </div>
            </div>
            <div class="medium-6 small-12 cell" style="margin-bottom: 15px;">
                <span class="w-100p displayBlock bold" style="font-size: 1.39em;">Peso</span>
                <div class="grid-x">
                    <div class="small-9"><input type="number" name="bulk['.$bulkId.'][config][peso]" class="displayBlock w-100p marg-0" style="border-top-left-radius: 6px; border-bottom-left-radius: 6px;" placeholder="777" /></div>
                    <div class="small-3">
                        <select style="border-top-right-radius: 6px; border-bottom-right-radius: 6px;" name="bulk['.$bulkId.'][config][unidadPeso]" class="marg-0">
                            <option value="0">gramos</option>
                            <option value="1">kilógramos</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- ORIGEN Y DESTINO -->';
            if (@$fromInside == true){
                $ruta=@$content['shipping'][$acc][$shipWay][$shipId][$originAdrid][$destinationAdrid]['addressFr'];
                $dirId=@$ruta['adr_id'];
                           //$direccion=@$ruta['direccion'];
                           //$zona=@$ruta['zona'];
                           //$cod_postal=@$ruta['cod_postal'];

            	$remNom=@$fromInfo['nombre']; $remFono=@$fromInfo['fono']; $remRut=@$fromInfo['rut'];
            	$remEmail=@$fromInfo['email'];
            } else{
            	$remNom=@$_POST['nom']; $remFono=@$_POST['tel']; $remRut=@$_POST['id'];
            	$remEmail=@$_POST['mail'];
            } $banana.='
            <div class="medium-6 small-12 cell" style="margin-bottom: 15px;">
                <div class="acordeon change-Scrolldown">
                    <input type="checkbox" name="fromto-acs" id="bulk'.$bulkId.'-origin" />
                    <label for="bulk'.$bulkId.'-origin" class="acordeon-titulo bold" style="border-radius: 9px; background-color: /*#9d58ff*/#5f00e5;">Origen <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down" /></label>
                    <div class="acordeon-content grid-x">
                        <div class="small-12" style="margin-bottom: 7px;"><span class="w-100p displayBlock bold" style="font-size: 1.25em;">Remitente</span> <input name="bulk['.$bulkId.'][origen][remitente]" type="text" class="displayBlock w-100p marg-0" style="border-radius: 6px;" placeholder="Juanito Pérez" value="'.$remNom.'" /></div>
                        <div class="small-12" style="margin-bottom: 7px;">
                            <span class="w-100p displayBlock bold" style="font-size: 1.25em;">Teléfono</span> <input name="bulk['.$bulkId.'][origen][telefono]" type="number" class="displayBlock w-100p marg-0" style="border-radius: 6px;" placeholder="912345678" value="'.$remFono.'" />
                        </div>
                        <div class="small-12" style="margin-bottom: 7px;">
                            <span class="w-100p displayBlock bold" style="font-size: 1.25em;">Dirección</span>
                            <select name="bulk['.$bulkId.'][origen][dir]" class="w-100p marg-0" style="border-radius: 6px;" onchange="doAdr('.$bulkId.')" id="adr'.$bulkId.'"></select>';
                            if (@$fromInside == true){
                                $script.='<script>'.PHP_EOL.'document.getElementById("adr'.$bulkId.'").innerHTML=adrOpt;'.PHP_EOL.'$("#adr'.$bulkId.' option[value=\''.encode(@$dirId).'\']").attr("selected",true);'.PHP_EOL.'</script>';
                                $script.='<script>$("#bulk'.$bulkId.'-origin-zone option[value=\'"+odirsZ[\''.encode(@$dirId).'\']+"\']").attr("selected",true);</script>';
                            }
                            $banana.='<div class="grid-x" id="customAdr'.$bulkId.'" style="display: none;">
                                <div class="large-8 small-7"><input name="bulk['.$bulkId.'][origen][direccion]" type="text" class="displayBlock w-100p marg-0" style="border-top-left-radius: 6px; border-bottom-left-radius: 6px;" placeholder="El Abedul #555" /></div>
                                <div class="large-4 small-5">
                                    <select style="border-top-right-radius: 6px; border-bottom-right-radius: 6px;" id="bulk'.$bulkId.'-origin-zone" name="bulk['.$bulkId.'][origen][dirZone]" onchange="changeZona('.$bulkId.')" class="marg-0">';
                                    	if (@$fromInside == true){
                                    		$banana.=optReload4Return($zonasOpts, null, null);
                                    	} $banana.='
                                    </select>
                                </div>
                                <div class="small-12" style="margin-top: 7px;">
                                    <span class="w-100p displayBlock bold" style="font-size: 1.25em;">Cód. Postal (opcional)</span> <input type="number" name="bulk['.$bulkId.'][origen][codPostal]" class="displayBlock w-100p marg-0" style="border-radius: 6px;" placeholder="1234567" />
                                </div>
                            </div>
                        </div>
                        <div class="small-12" style="margin-bottom: 7px;"><span class="w-100p displayBlock bold" style="font-size: 1.25em;">RUT Remitente</span> <input name="bulk['.$bulkId.'][origen][rut]" type="text" class="displayBlock w-100p marg-0" style="border-radius: 6px;" placeholder="12.345.678-9" value="'.$remRut.'" /></div>
                        <div class="small-12" style="margin-bottom: 7px;">
                            <span class="w-100p displayBlock bold" style="font-size: 1.25em;">E-Mail (opcional)</span> <input name="bulk['.$bulkId.'][origen][email]" type="email" class="displayBlock w-100p marg-0" style="border-radius: 6px;" placeholder="banana@frutas.com" value="'.$remEmail.'" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="medium-6 small-12 cell" style="margin-bottom: 15px;">
                <div class="acordeon change-Scrolldown">
                    <input type="checkbox" name="fromto-acs" id="bulk'.$bulkId.'-destination" />
                    <label for="bulk'.$bulkId.'-destination" class="acordeon-titulo bold" style="border-radius: 9px; background-color: /*#9d58ff*/#5f00e5;">Destino <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down" /></label>
                    <div class="acordeon-content grid-x">';
                    	if (@$fromInside == true && isset($content)){
                    		$ruta=@$content['shipping'][$acc][$shipWay][$shipId][$originAdrid][$destinationAdrid]['address'];

                    		$destinatario=@$ruta['destinatario'];
                    		$tel=@$ruta['tel'];
                    		$direccion=@$ruta['direccion'];
                    		$zona=@$ruta['zona'];
                    		$cod_postal=@$ruta['cod_postal'];

                    		unset($ruta);
                    	} else{
                    		$destinatario=null; $tel=null; $direccion=null; $zona=null; $cod_postal=null;
                    	} $banana.='
                        <div class="small-12" style="margin-bottom: 7px;"><span class="w-100p displayBlock bold" style="font-size: 1.25em;">Destinatario</span> <input name="bulk['.$bulkId.'][destino][destinatario]" type="text" class="displayBlock w-100p marg-0" style="border-radius: 6px;" placeholder="Juanito Pérez" value="'.$destinatario.'" /></div>
                        <div class="small-12" style="margin-bottom: 7px;">
                            <span class="w-100p displayBlock bold" style="font-size: 1.25em;">Teléfono</span> <input name="bulk['.$bulkId.'][destino][telefono]" type="number" class="displayBlock w-100p marg-0" style="border-radius: 6px;" placeholder="912345678" value="'.$tel.'" />
                        </div>
                        <div class="small-12" style="margin-bottom: 7px;">
                            <span class="w-100p displayBlock bold" style="font-size: 1.25em;">Dirección</span>
                            <div class="grid-x">
                                <div class="large-8 small-7"><input name="bulk['.$bulkId.'][destino][direccion]" type="text" class="displayBlock w-100p marg-0" style="border-top-left-radius: 6px; border-bottom-left-radius: 6px;" placeholder="El Abedul #555" value="'.$direccion.'" /></div>
                                <div class="large-4 small-5">
                                    <select style="border-top-right-radius: 6px; border-bottom-right-radius: 6px;" id="bulk'.$bulkId.'-destination-zone" name="bulk['.$bulkId.'][destino][dirZone]" onchange="changeZona('.$bulkId.')" class="marg-0">';
                                    	if (@$fromInside == true){
                                    		$banana.=optReload4Return($zonasOpts, $zona, null);
                                    	} $banana.='
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="small-12" style="margin-bottom: 7px;">
                            <span class="w-100p displayBlock bold" style="font-size: 1.25em;">Cód. Postal (opcional)</span> <input type="number" name="bulk['.$bulkId.'][destino][codPostal]" class="displayBlock w-100p marg-0" style="border-radius: 6px;" placeholder="1234567" value="'.$cod_postal.'" />
                        </div>
                        <!--<div class="small-12" style="margin-bottom: 7px;"><span class="w-100p displayBlock bold" style="font-size: 1.25em;">RUT Destinatario</span> <input name="bulk['.$bulkId.'][destino][rut]" type="text" class="displayBlock w-100p marg-0" style="border-radius: 6px;" placeholder="12.345.678-9" /></div>
                        <div class="small-12" style="margin-bottom: 7px;">
                            <span class="w-100p displayBlock bold" style="font-size: 1.25em;">E-Mail (opcional)</span> <input name="bulk['.$bulkId.'][destino][email]" type="email" class="displayBlock w-100p marg-0" style="border-radius: 6px;" placeholder="banana@frutas.com" />
                        </div>-->
                    </div>
                </div>
            </div>

            <!-- TRANSPORTISTA -->
            <div class="medium-6 small-12 cell" style="margin-bottom: 15px;">
                <span class="w-100p displayBlock bold" style="font-size: 1.39em;">Medio de Entrega</span>
                <select style="border-radius: 6px;" id="bulk'.$bulkId.'-shippingWays" name="bulk['.$bulkId.'][transportista][type]" onchange="askTransportistas('.$bulkId.', \'\')" class="w-100p marg-0">'; //$banana.= $shipWay;
                	if (!isset($mom)){ $opt[-1]="-- SELECCIONAR --"; }
                	$opt[1]="WALK SHIPPING"; $opt[2]="WALK DELIVERY (despachos dentro de la misma ciudad)"; $opt[3]="MIS MEDIOS DE DESPACHO"; $opt[4]="MEDIOS DE TRANSPORTE DE TERCEROS";
                	if (!isset($shipWay)){ $shipWay=1; }
                	else{
	                	if ($shipWay === "wd"){ $shpWay=2; }
	                	elseif ($shipWay === "ws"){ $shpWay=1; }
	                	elseif ($shipWay === "ss"){ $shpWay=3; }
	                	elseif ($shipWay === "delivery"){ $shpWay=3; } //MEDIO DE ENTRGA DELIVERY POR EL VENDEDOR (SERVICIOS)
	                	else{ $shpWay=4; } //$shipWay === "ts"
                	}

                	foreach ($opt as $key => $value){
                		if ($key == @$shpWay){ $selected="selected"; $selShpW=$shpWay; } else{ $selected=null; }
                		$banana.='<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
                	} $banana.='
                </select>
            </div>
            <div class="medium-6 small-12 cell" style="margin-bottom: 15px;" id="bulk'.$bulkId.'-transportista">
                <span class="w-100p displayBlock bold" style="font-size: 1.39em;">Transportista</span>';
                $transportistaNm="SELECCIONA UN MEDIO DE ENTREGA";

                if ($shipWay === "delivery"){
                	$transportistaNm="MI SERVICIO DE DELIVERY";
                	$transportista='<option value="0">'.$transportistaNm.'</option>';
                } else{
	                $ruta=@$content['shipping'][$acc][$shipWay][$shipId][$originAdrid][$destinationAdrid]['inf0'];
	                if (!empty($ruta)) {
	                	$transportistaNm=mb_strtoupper(@$ruta['name']); //.' ($'.number_format(@$ruta['price'], 0, ',', '.').')'
	                	$transportista='<option value="'.encode($shipId).'">'.$transportistaNm.'</option>';
	                } else{ $transportista='<option value="0">'.$transportistaNm.'</option>'; }
                }

                #### PARA EL FIX DEL NOMBRE DEL REPARTIDOR WD ####
                if (isset($mom) && isset($wdNameFix)){ $fixKey++;
                    if ($shpWay == 2){
                        $wdNameFix[$fixKey]['bulkId']=$bulkId;
                        $wdNameFix[$fixKey]['shippingKey']=encode($shipId);
                        $wdNameFix[$fixKey]['shippingName']=$transportistaNm;
                        $wdNameFix[$fixKey]['fix']=$selShpW;
                    }
                }
                #### FIN DEL FIX ####

                if (isset($shipId) OR !empty($ruta)){
                	$fc=' onclick="reloadTransportistas('.$bulkId.', \''.encode($shipId).'\', \''.$transportistaNm.'\', \''.$selShpW.'\')"';
                } else{ $fc=null; } $banana.='

                <select style="border-radius: 6px;" name="bulk['.$bulkId.'][transportista][id]" class="w-100p marg-0" id="bulk'.$bulkId.'-transportista-opts"'.$fc.'>';
                    if (@$fromInside == false){ $banana.='<option value="-1">'.$transportistaNm.'</option>'; }
                    else{ $banana.=$transportista; } $banana.='
                </select>
            </div>

            <!-- COMENTARIOS INTERNOS -->
            <!--<div class="small-12 cell" style="margin-bottom: 15px;">
            	<span class="w-100p displayBlock bold" style="font-size: 1.39em;">Comentarios para el Transportista (opcional)</span>
            	<textarea class="w-100p marg-0" placeholder="Ej.: Frágil. La caja contiene elementos peligrosos. Favor tratar con cuidado." rows="1"></textarea>
            </div>-->
        </div>

        <!--<hr>-->

        <span class="w-100p displayBlock bold" style="font-size: 1.39em; padding: 0 15px;">Ítems que enviarás en este paquete:</span>
        <div style="padding: 3px 15px;" id="papaVegetal'.$bulkId.'">
            <div class="acordeon change-Scrolldown" id="sub'.$bulkId.'OD'.$od.'">';
            	if (!isset($stopBigCheck)){ $bigChecked="checked"; } else{ $bigChecked=null; } $banana.='
                <input type="checkbox" name="bulk-orders" id="bulk'.$bulkId.'-pedido'.$od.'" '.$bigChecked.'/>
                <label for="bulk'.$bulkId.'-pedido'.$od.'" class="acordeon-titulo bold" style="border-radius: 9px; background-color: /*#9d58ff*/#5f00e5;">
                    Pedido #'.$od.' &nbsp;<button type="button" onclick="kill(\'sub'.$bulkId.'OD'.$od.'\', \'papaVegetal'.$bulkId.'\')"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 21px;margin-top: -5px;"></button> <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down" />
                </label>
                <div class="acordeon-content marg-0 hept-bg" style="border-bottom-left-radius: 15px; border-bottom-right-radius: 15px; margin-left: -2px !important; margin-right: 2px !important; margin-top: -4px !important; padding-top: 3px;"><div style="padding: 13px 12px;">';

                if (@$mom == true && @$fromInside == true){
                	#COMPILAR LOS ÍTEMS DEL BULTO
                    //$script.="<script>";
                    foreach ($display as $sllr => $nxtArr){
                    	foreach ($nxtArr as $keyCf => $data){
                    		#DETERMINAR SI EL ÍTEM AÚN SE PUEDE ENVIAR
                    		if (!isset($ok2ship[$keyCf])){ continue; }
                            if (isset($skipFMAP[$keyCf])){ continue; }
                            unset($data['cont']['quantit']);
                    		if ($ok2ship[$keyCf] != "ok" && is_numeric($ok2ship[$keyCf])){ $data['cont']['quantit']=$ok2ship[$keyCf]; }

				    		#DETERMINAR SI ESTE ÍTEM DEBE IR EN ESTE BULTO
                            //foreach ($listen2Me as $compilationKey => $thItemKey) { if ($thItemKey == $keyCf){ $checked='checked'; break; } else{ $checked=null; } }
                            foreach ($inff['items'] as $key => $itemKey){ if ($itemKey == $keyCf){ $checked='checked'; break; } else{ $checked=null; } }

                            #GENERAR UI DEL ÍTEM
                    		$banana.=itemBuild($data, $keyCf, $checked, true);
                    		//if (isset($data['cont']['quantit'])){ $cantidad=" <em style='font-family: Titillium-Regular;'>(x".$data['cont']['quantit'].")</em>"; } else{ $cantidad=null; }

                            #COMPLETAR DATOS DE ORIGEN-DESTINO
                                #ORIGEN#DESTINO//$script.=PHP_EOL.'document.getElementById("").setAttribute("value", "'.$inff['address'][''].'");';

                            #CAMIBAR ZONA DE ORIGEN DEL ENVÍO (DEL SELECTOR DE LA NUEVA DIRECCIÓN DE ORIGEN)
                            //if (!empty($data['cont']['zshipFr'])){
                                //$script.=PHP_EOL.'$("#bulk'.$bulkId.'-origin-zone option[value=\''.$data['cont']['zshipFr'].'\']").attr("selected",true);';
                            //}
	                	}
                    }
                    //$script.=PHP_EOL."</script>";
                } else{
                	foreach ($_POST['item'] as $keyCf => $dato){
	                    $data=array();
                		$data['cont']['quantit']=$dato['cantidad'];
                		$data['cont']['itmImag']=$dato['imagen'];
                		$data['cont']['itmName']=htmlspecialchars($dato['nombre'], ENT_QUOTES);
						$data['cont']['unitPri']=$dato['precio'];
						$data['cont']['totalPr']=$dato['subtotal'];
						$data['envio']=@$dato['envio'];
                        $data['dimensiones']=$dato['dimensiones'];
                        $data['peso']=$dato['peso'];
	                    $banana.=itemBuild($data, $keyCf, null, false);
	                    unset($data);
                	}
                } $banana.='
                </div></div>
            </div>
            <div id="bulk'.$bulkId.'-orderGroups"></div>
        </div>

        <div class="grid-x grid-padding-x" style="border-radius: 9px; margin: 3px 15px; font-size: 20px; padding: 5px 10px; /*padding-bottom: 16px !important;*/">
            <div class="large-5 medium-6 small-12 centr-centro-pag cell">Incluir ítems de otro pedido (escribir n° pedido)</div>
            <div class="large-4 medium-6 small-12 cell">
                <input class="marg-0 mob-marg-bottom-10px" style="text-align: center; border-radius: 5px; background-color: #6a00ff; color: #fff; font-size: 1em;" id="bulk'.$bulkId.'-extOrderInput" type="number" placeholder="N° del Pedido">
            </div>
            <div class="large-3 small-12 cell">
                <button type="button" onclick="attachDifferentOrder('.$bulkId.')" id="bulk'.$bulkId.'-attachOrderBtn" class="button secondary marg-0 w-100p" style="border-radius: 50px; font-size: .93em; padding: 9px;">ACEPTAR</button>
            </div>
        </div>

        <hr>

        <div class="grid-x grid-padding-x" style="margin-top: 25px; margin-bottom: -6px;">
            <!-- DETALLES DE LA CARGA -->
            <div class="medium-6 small-12 cell">
                <span class="w-100p displayBlock bold" style="font-size: 1.39em;">Descripción del Contenido</span>
                <input type="text" name="bulk['.$bulkId.'][descripcion]" class="displayBlock w-100p" style="border-radius: 6px;" placeholder="Ej. Ropa de Marca Nueva">
            </div>
            <div class="medium-6 small-12 cell">
                <span class="w-100p displayBlock bold" style="font-size: 1.39em;">Avalúo Referencial <em style="font-family: Titillium-Thin;">(no influye en caso de pérdidas)</em></span>
                <input type="number" name="bulk['.$bulkId.'][avaluo]" class="displayBlock w-100p" style="border-radius: 6px;" placeholder="Monto ($)">
            </div>
        </div>

        <div style="padding: 3px 15px; padding-bottom: 16px !important;">
            <span class="w-100p displayBlock bold" style="font-size: 1.39em;">Comentarios para el Transportista (opcional)</span>
            <textarea class="w-100p marg-0" name="bulk['.$bulkId.'][comentarios]" style="border-radius: 10px;" placeholder="Ej.: Frágil. La caja contiene elementos peligrosos. Favor tratar con cuidado." rows="1"></textarea>
        </div>
    </div>
</div>';

if (!isset($fromInside)){
	//echo minify_html(str_replace("'", "\'", $banana));
	echo minify_html($banana);
} else{
	echo $banana; unset($banana);
}
echo @$script;
?>