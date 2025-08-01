<?php if (isset($_GET['me']) && !empty($_GET['me'])){
$modulo[1] = "accounts"; $modulo[2] = "zonas"; $modulo[3] = "dinero"; $modulo[4] = "profiles";
$modulo[5] = "sell-items"; $modulo[6] = "address"; $modulo[7] = "dates";
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; $thisStp=2;

//if ($_POST['cantidad'] < 1){ $thisStp = false; }
if (isset($_POST['seller'])){ $thisStp = 3; }
if (isset($_POST['actLever']) && $_POST['actLever'] == "COMPRA RÁPIDA" && !empty(@$_GET['me'])){
	//$thisStp = 3; //auto seller (lo obtiene automáticamente; según ad activo o precio más barato)
	//$seller = "Ivan's Store"; $estado = "Usado";
	//$_POST['seller']
	//$ga = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT bloque, acc_owner, precio, price_type, discounts, stock, stock_unity, disp, launch_date, next_rep, estado, address_id FROM pr_inventory WHERE inventor_id='$invId' AND pid='$pid' AND estado_pub=1"));
	$pid = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['me'])));
	$getLastOffer = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT inventor_id FROM pr_inventory WHERE pid='$pid' AND estado_pub=1 ORDER BY inventor_id DESC LIMIT 1"));
	if (!empty($getLastOffer)){
		unset($_POST['actLever']); $_GET['from']="f"; //desde el formulario vendorTable
		$_POST['seller']=encode($getLastOffer['inventor_id']);
		include "check-in.php"; //por si ocurre algún error, es include
		exit(); //finaliza esta ejecución del script (las tareas del paso 3 las hace el check-in que se acaba de llamar)
	}
}
if (@$_POST['actLever'] == "sponsoredSale" && @$_GET['f'] == 1 && !empty(@$_GET['vml'])){
	if (is_numeric(decode($_GET['vml']))){
		$pid = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['me'])));
		unset($_POST['actLever']); $_GET['from']="f"; //desde el formulario vendorTable
		$_POST['seller']=htmlspecialchars($_GET['vml']);
		include "check-in.php"; //por si ocurre algún error, es include
		exit(); //finaliza esta ejecución del script (las tareas del paso 3 las hace el check-in que se acaba de llamar)
	}
}

echo'<div class="sombra w-100p centr-centro-pag" style="height: 22px;opacity: 0.45;"><center><div class="main-theme" style="clip-path: polygon(50% 100%, 0 0, 100% 0);height: 23px;width: 33px;"></div></center></div>
<div class="grid-x grid-padding-x" style="padding: 23px;padding-top: 17px;">
    <div class="large-2 medium-4 small-12 seller-border">';
    	$pid = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['me'])));
    	//if (!empty($_POST['seller']) || !empty($_POST['selections'])){}

        $varsBruto=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT storability, blocks, variables FROM productos WHERE prid='$pid'"));
        $var = json_decode($varsBruto['variables'], true, 512, JSON_BIGINT_AS_STRING);
        $blocks=json_decode($varsBruto['blocks'], true, 512, JSON_BIGINT_AS_STRING);

    	if ($varsBruto['storability'] == 1){ //si el producto es almacenable
	    	echo'<h5 class="marg-0" style="font-family: Titillium-Bold;">Zona de Entrega <a href="#changeZone" class="white-font bold-hover cursiva" style="font-family: Titillium-Light;font-size: .9em;">[Cambiar]</a></h5>';
	    	$zone=base64_decode($_POST['zn']);
	    	if ($zone == "Todo Chile"){ echo'<h6 id="zName2">Sin especificar</h6>'; $thisStp = 1; }
	    	else{ echo'<h6 id="zName2">'.$zone.'</h6>'; }
    	}

    	if (!empty($_POST['seller'])){
    		$bloque = blockarray_compiler($blocks, $var, 0); $_POST['selections'] = null;

    		$invId = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_POST['seller'])));
    		$inventory = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT bloque, acc_owner, precio, price_type, discounts, stock, stock_type, stock_unity, disp, launch_date, next_rep, estado, fotos, msg_seller, shipping_configs, address_id, adr_zone_cache FROM pr_inventory WHERE inventor_id='$invId' AND pid='$pid' AND estado_pub=1"));
    		$selBlock=$inventory['bloque']; $_POST['selections']=null; $estNum=$inventory['estado'];
			$base=getProfileInfo($inventory['acc_owner'], 1); $seller=profileShowName($base, null, $inventory['acc_owner']);

			$est=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT etiqueta FROM pr_estados WHERE r_id='$estNum'"));
			$estado=$est['etiqueta'];
    	}

        if (!empty($_POST['selections'])){
        	$counter=0;
        	if (isset($_GET['from']) && $_GET['from'] == "f"){
        		$selections = json_decode(base64_decode($_POST['selections']), true, 512, JSON_BIGINT_AS_STRING);
        	} else{ $selections = $_POST['selections']; } $vprint=null;
	        foreach ($selections as $parent => $kid){
	        	if (isset($vars4block)){ $vars4block.=";".$kid; } else{ $vars4block=$kid; }

	        	if($counter==0){ $vprint=$var[$parent]['var']." ".mb_strtolower($var[$kid]['var']); }
	        	else{ $vprint.=", ".$var[$parent]['var']." ".mb_strtolower($var[$kid]['var']); }
	        	++$counter;
	        }

	        $selBlock=0; foreach ($blocks as $key => $array) {
		    	if ($blocks[$key]['vars'] == $vars4block OR $blocks[$key]['vars']==$vars4block.";"){
		    		$selBlock = $key; break;
		    	}
		    }
        } else{ $selBlock=null; }

		if ($selBlock > 0 && !isset($_POST['fullSeller'])){
			if (isset($vprint)){ $itmVars=$vprint; } else{ $itmVars=$bloque[$selBlock]; }
		    echo'<br><h5 class="marg-0" style="font-family: Titillium-Bold;">Variable/s <a href="#varsContainer" class="white-font bold-hover cursiva" style="font-family: Titillium-Light;font-size: .9em;">[Cambiar]</a></h5>
	    	<h6>'.$itmVars.'</h6>';
		} else{
			$bloque = blockarray_compiler($blocks, $var, 0);
		} //echo'
        
        //<br><h5 class="marg-0" style="font-family: Titillium-Bold;">Cantidad <a href="#varsContainer" class="white-font bold-hover cursiva" style="font-family: Titillium-Light;font-size: .9em;">[Cambiar]</a></h5><h6>'.$_POST['cantidad'].'</h6>';

        if (!empty($seller) && !empty($estado)){
        	echo'
        	<script>
        		function changeSeller(){
        			if ($(\'#btn2\').prop(\'checked\')) {
        				let btn=document.getElementById(\'btn2\'); btn.checked = !btn.checked;
        				let okbtn=document.getElementById(\'btn1\'); okbtn.checked = !okbtn.checked;
        			}

        			$("#selForm").submit();
        		}
        	</script><br>

        	<h5 class="marg-0" style="font-family: Titillium-Bold;">Vendedor <a onclick=\'changeSeller()\' class="white-font bold-hover cursiva" style="font-family: Titillium-Light;font-size: .9em;">[Cambiar]</a></h5>
        	<h6>'.$seller.'</h6>

        	<br><h5 class="marg-0" style="font-family: Titillium-Bold;">Estado del Artículo</h5>
        	<h6>'.$estado.'</h6>';
        } echo'
    </div>
    <div class="large-10 medium-8 small-12 cell">';
    	if ($thisStp == 1){
    		echo'<h3 style="font-family: Titillium-Bold;">Primero cuéntanos dónde quieres que entregemos este producto 🏠...</h3>'.ZoneSlider(null,"/search/holder/producto/?me=".$_GET['me']."#changeZone");
    	} elseif ($thisStp == 2){
	        echo'<h3 class="marg-0" style="font-family: Titillium-Bold;">¡Muy bien!, ahora elige a quién le quieres comprar 😏👀<!--🌚-->...</h3>
	        <form action="check-in.php?me='.$_GET['me'].'&from=f" method="post" target="seller" id="vendorTable">';
	        	if (isset($_POST['fullSeller'])){
	        		echo'<h5 class="cursiva">Mientras más cerca esté de tu zona, más barato será el envío</h5><br>';
	        		$showBlockName = true;
	        	} elseif (isset($selBlock) && $selBlock == 0){
	        		echo'<h5 class="cursiva">No encontramos ofertas que incluyan esas variables, por lo que te mostramos todo lo que tenemos disponible</h5><br>';
	        		$showBlockName = true;
	        	} else{
	        		echo'<h5 class="cursiva">Mientras más cerca esté de tu zona, más barato será el envío</h5><br>';
	        	}

		        if ($selBlock == 0){ $sfilter=null; $b="bloque,"; } else{ $sfilter="AND bloque='$selBlock'"; $b=null; }
		        $getInventory = mysqli_query($alienBD, "SELECT inventor_id, $b acc_owner, precio, price_type, discounts, stock, stock_unity, stock_type, disp, launch_date, next_rep, estado, facturable, adr_zone_cache FROM pr_inventory WHERE pid='$pid' $sfilter AND estado_pub=1");
		        while ($inv = mysqli_fetch_assoc($getInventory)){
		        	$estado = $inv['estado']; $noInv = $inv['inventor_id'];
		        	if (isset($inv['bloque'])){ $blo = $inv['bloque']; } else{ $blo = $selBlock; }

		        	$st[$blo][$estado][$noInv]['seller'] = $inv['acc_owner'];
		        	$st[$blo][$estado][$noInv]['precio'] = $inv['precio'];
		        	$st[$blo][$estado][$noInv]['price_type'] = $inv['price_type'];
		        	$st[$blo][$estado][$noInv]['discounts'] = $inv['discounts'];
		        	$st[$blo][$estado][$noInv]['stock'] = $inv['stock'];
		        	$st[$blo][$estado][$noInv]['stock_unity'] = $inv['stock_unity'];
		        	$st[$blo][$estado][$noInv]['stock_type'] = $inv['stock_type'];
		        	$st[$blo][$estado][$noInv]['disp'] = $inv['disp'];
		        	$st[$blo][$estado][$noInv]['launch_date'] = $inv['launch_date'];
		        	$st[$blo][$estado][$noInv]['next_rep'] = $inv['next_rep'];
		        	$st[$blo][$estado][$noInv]['facturable'] = $inv['facturable'];
		        	$st[$blo][$estado][$noInv]['adr_zone_cache'] = $inv['adr_zone_cache'];
		        } $c=0; $estado=null;

		        $getEstados=mysqli_query($alienBD, "SELECT r_id, etiqueta FROM pr_estados");
		        while ($est=mysqli_fetch_assoc($getEstados)){ $estado[$est['r_id']] = $est['etiqueta']; }

		        foreach ($st as $numBlock => $fstArray){
		        	if (isset($showBlockName)){
		        		$acordeonBloque="&nbsp; | &nbsp;<em>".$bloque[$numBlock]."</em>";
		        	} else{ $acordeonBloque=null; }

		        	ksort($fstArray);

		        	foreach ($fstArray as $numEstado => $array){
		        		if ($c==0){ $ck="checked"; $c++; } else{ $ck=''; }
		        		$noOfertas = count($array); if ($noOfertas > 1){ $s="s"; } else{ $s=''; }

			        	echo'<div class="acordeon change-Scrolldown">
			                <input type="radio" name="state-acs" id="st'.$numEstado.'" '.$ck.'>
			                <label for="st'.$numEstado.'" class="acordeon-titulo marg-0">
			                    <div class="grid-x" style="padding: 3px 0;">
			                    	<h4 class="small-11" style="margin: 0; display: inline-block;"><b>'.$estado[$numEstado].'</b> ('.$noOfertas.' oferta'.$s.')'.$acordeonBloque.'</h4>
			                    	<div class="small-1 centr-centro-pag" style="justify-content: flex-end !important;"><img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down marg-0"></div>
			                    </div>
			                </label>
			                <div class="acordeon-content white-font marg-0">
					            <div class="grid-x">';
					            	foreach ($array as $inventor_id => $nxtArray){
					            		$profNo = $nxtArray['seller'];
					            		if (!isset($profiles[$profNo])){
					            			$base=getProfileInfo($profNo, 1);
					            			$profiles[$profNo]['name']=profileShowName($base, null, $profNo);
					            			$profiles[$profNo]['foto'] = profileImg($base);
					            			$profiles[$profNo]['tipo'] = $base['tipo'];
					            		}
							            echo'<div class="large-6 small-12 selector-card" style="padding: 13px;">
								            <input type="radio" name="seller" id="sellerId'.encode($inventor_id).'" value="'.encode($inventor_id).'" onclick=\'$("#vendorTable").submit();\'>
								            <label for="sellerId'.encode($inventor_id).'" class="thisIs-Content white-font w-100p">
								                <div class="grid-x" style="padding: 7px 0 !important;">
								                    <div class="large-2 small-3 centr-centro-pag">
								                        <img loading="lazy" src="'.$profiles[$profNo]['foto'].'" style="max-height: 56px;">
								                    </div>
								                    <div class="large-7 small-9" style="padding-left: 9px;">
								                        <h5 class="bold marg-0" style="margin-top: 3px !important;margin-bottom: -3px !important;line-height: 19px;">'.$profiles[$profNo]['name'].' '; if ($profiles[$profNo]['tipo'] == 1){ echo'<img src="'.$assetsLink.'images/briefcase.svg" class="compact-fa">'; } echo'<a href="/profile/?id='.encode($profNo).'" target="_blank" class="white-font wf-hover cursiva" style="font-size: .9em; font-weight: normal;">[Ver perfil]</a></h5>
								                        <div style="font-size: .82em;line-height: 16px;margin-top: 6px;margin-bottom: 3px;">';
								                        	if ($nxtArray['disp'] == 0){
								                        		if ($nxtArray['stock_type'] == 0){
								                        			if ($nxtArray['stock'] > 0){
								                        				if ($nxtArray['stock'] > 1){ $s="s"; } else{ $s=null; }
								                        				echo'<img src="'.$assetsLink.'images/check-circle.svg" class="compact-fa"> '.$nxtArray['stock'].' disponible'.$s;
								                        			}
								                        			$nxtR=json_decode($nxtArray['next_rep'], true, 512, JSON_BIGINT_AS_STRING);
								                        			if (!empty($nxtR)){
								                        				echo " <em>(más en camino)</em>";
								                        			} echo"<br>";
								                        		} elseif ($nxtArray['stock_type'] == 1){
								                        			echo'<img src="'.$assetsLink.'images/check-circle.svg" class="compact-fa"> Disponible ahora<br>';
								                        		} elseif ($nxtArray['stock_type'] == 2 OR $nxtArray['stock_type'] == 3){
								                        			echo'<img src="'.$assetsLink.'images/paper-plane.svg" class="compact-fa"> A pedido';
								                        			if ($nxtArray['stock_type'] == 3){
								                        				echo " (internacional)";
								                        			} echo'<br>';
								                        		}
								                        			
								                        	} elseif ($nxtArray['disp'] == 1){
								                        		echo'<img src="'.$assetsLink.'images/calendar-alt-white.svg" class="compact-fa"> En Preventa <em><b>(';
								                        		if ($nxtArray['launch_date'] == "0000-00-00 00:00:00"){
								                        			echo 'Sin fecha confirmada';
								                        		} else{
								                        			echo 'Disponible el '.date("d/m/Y", strtotime($nxtArray['launch_date']));
								                        		} echo')</b></em><br>';
								                        	}
								                        	if ($nxtArray['adr_zone_cache'] > 0){
								                        		$zCache=$nxtArray['adr_zone_cache'];
								                        		echo'<img src="'.$assetsLink.'images/map-marker-alt.svg" class="compact-fa"> Envío desde ';
								                        		if (!isset($zonas[$zCache])){ $zonas[$zCache]=getZoneNameById($zCache); }
								                        		echo $zonas[$zCache].".<br>";
								                        	} echo'
								                        </div>
								                    </div>
								                    <div class="large-3 small-12">
								                        <div class="grid-x">
								                            <div class="large-12 small-6 center bold h5 marg-0">';
								                            	$precio = $nxtArray['precio'];
								                            	$desc=json_decode($nxtArray['discounts'], true, 512, JSON_BIGINT_AS_STRING);
								                            	if (!empty($desc)){
								                            		echo'<span style="font-size: .7em;display: block;margin-bottom: -5px;font-weight: 100;">';

									                            		if ($desc[0]['tp']==0){
									                            			echo'<strike>$'.number_format($nxtArray['precio'], 0, ',', '.').'</strike> <em>-';

									                            			$valDscto=$desc[0]['v'];
									                            			if ($desc[0]['c'] == 0){ //plata
									                            				echo '$'.number_format($valDscto, 0, ',', '.');

									                            				$precio = $precio-$valDscto;
									                            			} elseif ($desc[0]['c'] == 1){ //porcentaje
									                            				echo $valDscto.'%';

									                            				$precio = $precio-($precio*($valDscto / 100));
									                            			}
									                            			echo'</em>';
									                            		} elseif ($desc[0]['tp']==1){
									                            			echo'Dsctos. por volúmen';
									                            		} elseif ($desc[0]['tp']>=2){
									                            			echo'Ver Descuentos';
									                            		}

									                                echo'</span>';
								                            	}
								                            	if ($nxtArray['price_type'] == 0){
								                            		echo'$'.number_format($precio, 0, ',', '.');
								                            	} elseif ($nxtArray['price_type']==1){
								                            		echo 'Cotizar';
								                            	} elseif ($nxtArray['price_type']==2){
								                            		echo 'Negociar';
								                            	} echo'
								                            </div>
								                            <div class="large-12 small-6 centr-centro-pag">
								                            	<div class="center" style="font-size:0.9em; /*margin-top: -9px;*/line-height: 20px;">';
								                            		if ($nxtArray['facturable'] == true){
								                            			echo'<img src="'.$assetsLink.'images/file-invoice.svg" class="compact-fa"> Facturable';
								                            		} else{
								                            			echo'<img src="'.$assetsLink.'images/handshake-solid.svg" class="compact-fa"> <b><u>NO</u></b> facturable';
								                            		} echo'
								                            	</div>
								                            </div>
								                        </div>
								                    </div>
								                </div>
								            </label>
							            </div>';
					            	} echo'
						        </div>
						    </div>
				        </div>';
				    }
		        } echo'
				<input type="hidden" name="encRank" value="'.@$_POST['encRank'].'">
				<input type="hidden" name="zeVal" value="'.@$_POST['zeVal'].'">
				<input type="hidden" name="zn" value="'.@$_POST['zn'].'">
				<!--<input type="hidden" name="cantidad" value="'.@$_POST['cantidad'].'">-->
				<input type="hidden" name="selections" value="'.@base64_encode(json_encode($_POST['selections'])).'">';
				if ($selBlock > 0 && !isset($_POST['fullSeller'])){
					echo'<div class="centr-centro-pag" style="justify-content: flex-end !important;"><input type="radio" id="btn3" name="fullSeller" value="1" onclick=\'$("#vendorTable").submit();\'>
                        <label for="btn3" class="marg-0 centr-centro-pag pg-orderbtn bold" style="font-size: 1.12em; background: #fefaff !important; color: #4b00b5 !important;height: 47.9px;">VER TODAS LAS OFERTAS</label></div><br>';
				} echo'
	        </form>'; ?>
	        <script>
				$('#vendorTable').submit(function (ev) {
				    $.ajax({
				      type: $('#vendorTable').attr('method'), 
				      url: $('#vendorTable').attr('action'),
				      data: $('#vendorTable').serialize(),
				      beforeSend: function () {
				          document.getElementById("seller").style.display="block";
				          window.location.hash = '#seller'; //btn2focus
				          $("#seller").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Cargando...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(espera un momento</em> 😬<em>)</em></h3></div></div>"); //alert('wait...');
				      },
				      success: function (data){
				          window.location.hash = '#seller'; //btn2focus
				          $("#seller").html(data);
				      },
				      error: function (data){
				          window.location.hash = '#seller'; //btn2focus
				          $("#seller").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
				      }
				    });
				    ev.preventDefault();
				});
	        </script><?php
	    } elseif ($thisStp == 3){ $unity=stockUnity_name($inventory['stock_unity']);
	        echo'<h3 class="marg-0" style="font-family: Titillium-Bold;">Ya casi terminamos...</h3>';
	        if ($inventory['price_type'] == 1){ $disableShipping=true;
	        	echo'<h5 class="cursiva">Ahora solo falta solicitarle la cotización al vendedor</h5>';
	        } elseif ($inventory['price_type'] == 2){ $disableShipping=true;
	        	echo'<h5 class="cursiva">Ahora solo falta negociar con el vendedor</h5>';
	        } else{
	        	echo'<h5 class="cursiva">Cuéntanos cómo quieres que te lo entregemos</h5>';
	        }

	        ### OBTENER EL PRECIO DEL PRODUCTO CON TODOS LOS DESCUENTOS Y OTROS APLICADOS ###
	        if ($inventory['price_type'] == 0){ $priceDat=getPrInvPrice($invId, 1, false); }
	        #################################################################################

	        $fotos=json_decode($inventory['fotos'], true, 512, JSON_BIGINT_AS_STRING);
	        if (!empty($fotos)){ $c=null; echo'
			    <a href="#modalSub" class="w-100p">
			        <div class="thumbs">';
			            foreach ($imagenes as $key => $array) {
			                if ($imagenes[$key]['st'] == 1){
			                    echo '<img src="'.$productImg_dir.$imagenes[$key]['img'].'">';
			                    $c+=1; $imgPack[$c] = $imagenes[$key]['img'];
			                }
			            } echo'
			        </div>
			    </a>';
			    echo"<script>document.getElementById('imageZone').innerHTML='".imgModalPrinter($imgPack, 1, $c).";</script>";
	        } echo'

	        <form action="/transac-flow/add2cart.php" method="post" id="fulfillmentConfigs" onkeypress="return pulsar(event)">
	            <div class="grid-x special-marg">
	                <div class="large-6 small-12" style="padding-right: 8px;">
	                    <div style="margin-top: 13px;"></div>'; //si es almacenable (se puede despachar) y las opciones del shipping no se deshabilitaron

	                    if ($varsBruto['storability'] == 1 && !isset($disableShipping)){
	                    	echo'<div id="sBlock">'; $okFromServer=true;
	                    	$cantidad=1; require('shippingBlock.php');
	                    	echo'</div>

	                    	<script>var pelicano = true;</script>';

	                    	if (!empty($inventory['msg_seller'])){ echo'<hr>'; }
	                    } else{ echo'<script>var pelicano = false;</script>'; }

	                    if (!empty($inventory['msg_seller'])){ echo'
	                    	<h4 class="marg-0" style="font-family: Titillium-Bold;">Notas del Vendedor</h4>
	                    	<span style="font-size: 1.09em;">'.nl2br($inventory['msg_seller']).'</span>';
	                    } echo'

	                    <label style="line-height: 1.3; margin-top: 19px !important;">
	                        ¿Algo que debas decirle al vendedor? <em>(opcional)</em>
	                        <textarea name="seller-notes" rows="3" placeholder="Escribe aquí"></textarea>
	                    </label>
	                </div>
	                <div class="large-6 small-12">
	                    <div class="mobile-only"></div>';

	                    if ($inventory['disp'] == 1){
							if ($inventory['launch_date'] == "0000-00-00 00:00:00"){
								$launchDate='(sin fecha confirmada)';
							} else{
								$launchDate='el '.date("d/m/Y", strtotime($inventory['launch_date']));
							} echo'
	                    	<div style="border: solid 3px #fef; border-radius: 30px; padding: 15px; margin-bottom: 19px; font-size: 1.06em;">
    							<h4 class="marg-0" style="font-family:Titillium-Bold;"><img src="'.$assetsLink.'images/calendar-alt-white.svg" style="height: 27px;margin-top: -6px;">&nbsp; ESTE ES UN PRODUCTO EN PREVENTA</h4>
    							NO recibirás el artículo hasta que salga oficialmente a la venta '.$launchDate.' (sin considerar el tiempo de traslado).
							</div>';
						}

	                    if (!empty($inventory['next_rep'])){
	                    	$nxtRep=json_decode($inventory['next_rep'], true, 512, JSON_BIGINT_AS_STRING);
	                    	if ($nxtRep[0] == '1'){
	                    		$txt='Muy pronto';
	                    	} elseif ($nxtRep[0] == '2' && $nxtRep[1] != '0000-00-00 00:00:00'){
	                    		$txt='El día '.date("d/m/Y", strtotime($nxtRep[1]));
	                    	}
	                    	if (isset($txt)){ echo'
		                    	<div style="border: solid 3px #fef; border-radius: 30px; padding: 15px; margin-bottom: 19px; font-size: 1.06em;">
	    							<h4 class="marg-0" style="font-family:Titillium-Bold;"><img src="'.$assetsLink.'images/ship.svg" style="height: 27px;margin-top: -6px;">&nbsp; ¡MÁS EN CAMINO!</h4>
	    							'.$txt.' nos llegarán más '.mb_strtolower($unity).'.
	    							<div class="right-align cursiva">Atte. '.$seller.'</div>
								</div>';
	                    	}
						}

	                    $desc=json_decode($inventory['discounts'], true, 512, JSON_BIGINT_AS_STRING);
	                    if (!empty($desc)){ $guiDscto=array();
	                    	$ctP[0]="Sobre"; $ctP[1]="Hasta";  $ctP[2]="A partir de";
	                    	function discParser($c, $v, $unit){
	                    		if ($c == 0){
	                    			return "-$".number_format($v, 0, ',', '.')." <em>c/".strtolower(substr($unit, 0, 1))."</em>";
	                    		} else{ return "-".$v."%"; }
	                    	}

	                    	foreach ($desc as $x => $array){ //si el descuento está dentro de la fecha de disponibilidad, sigue, sino, se salta la iteración (continue)
	    						if (!empty($array['r1'])){
	    							if (strtotime($array['r1']) >= strtotime($fecha_actual)){ } else{ continue; }
	    						}
	    						if (!empty($array['r2'])){
	    							if (strtotime($array['r2']) <= strtotime($fecha_actual)){ } else{ continue; }
	    						}

		                    	if ($array['tp'] == 0){ //descuento plano
		                    		$dat0="En rebaja";
		                    		$dat1=discParser($array['c'], $array['v'], $unity);

									$precio='<strike>$'.number_format($inventory['precio'], 0, ',', '.').'</strike>';

									$valDscto=$desc[0]['v'];
									if ($desc[0]['c'] == 0){ //plata
										$calc = $precio-$valDscto;
										$precio.=number_format($calc, 0, ',', '.');
									} elseif ($desc[0]['c'] == 1){ //porcentaje
										$calc = $precio-($precio*($valDscto / 100));
										$precio.=number_format($calc, 0, ',', '.');
									}
		                    	} elseif ($array['tp'] == 1){ //dscto. por cantidad
		                    		$dat0=$ctP[$array['ct']]." <b>".$array['cr']." ".$unity."</b>"; //ej. "Sobre <b>20 unidades</b>""
		                    		$dat1=discParser($array['c'], $array['v'], $unity);
		                    	} elseif ($array['tp'] == 2){ //lleva ... paga ...
		                    		$dat0="Lleva ".$array['ct']." paga ".$array['cr'];
		                    		$dat1="¡".$array['ct']."x".$array['cr']."!";
		                    	}

		                    	$guiDscto[$x][0]=$dat0;
		                    	$guiDscto[$x][1]=$dat1;
		                    	if (!empty($array['r2'])){
		                    		if (date('Y') == strftime('%Y', strtotime($array['r2']))){
		                    			$guiDscto[$x][2]=strftime('%d/%m', strtotime($array['r2']));
		                    		} else{ $guiDscto[$x][2]=strftime('%d/%m/%Y', strtotime($array['r2'])); }
		                    	}
	                    	}
		                    echo'<h4 class="marg-0" style="font-family: Titillium-Bold; margin-bottom: -7px !important;">¡DESCUENTOS DISPONIBLES!</h4>
		                    <div class="magic-x-slider-container overflow-x-pinkStyle" style="margin-bottom: 15px !important;">';
		                    	foreach ($guiDscto as $key => $data){ echo'
			                    	<div class="center magic-x-slider-element" style="padding: 12px;">
			                    		<div class="mix2-bg" style="border: 1px solid #fefaff;padding: 9px 13px;">
				                    		<span style="font-size: 1.23em;letter-spacing: .013em; font-family: Titillium-Thin;">'.$data[0].'</span>';
				                    		if (isset($data[2])){ echo'
				                    			<span style="font-size: 1em; letter-spacing: .013em; font-family: Titillium-Thin; display: block; margin-top: -9px; font-weight: bold;">(Hasta el <b>'.$data[2].'</b>)</span>';
				                    		} echo'
				                    		<span style="font-family: Titillium-Bold !important; display: block; font-size: 2em; line-height: 100%; margin-top: -4px;">'.$data[1].'</span>
				                    	</div>
			                    	</div>';
		                    	} echo'
		                    </div>';
	                    } $onchangeQuant=null; //$mdat[1]=base64_encode(encode(encode(base64_encode($inventory['discounts']))));

						if ($inventory['price_type'] == 0){
							if (!isset($precio)){ $unitPrice = '$'.number_format($inventory['precio'], 0, ',', '.'); } // $mdat[0]=$inventory['precio'];
							else{ $unitPrice = $precio; }
							$onchangeQuant=' oninput="updateValues(this)"';
						}
						elseif ($inventory['price_type']==1){ $unitPrice='Requiere Cotización'; }
						elseif ($inventory['price_type']==2){ $unitPrice='Requiere Negociar'; $deal=true; } echo'

	                    <div class="grid-x" id="focusme">
	                    	<div class="large-6 medium-4 small-6"><h5 class="marg-0" style="letter-spacing: .019em;"><b>Precio unitario:</b></h5></div>
	                    	<div class="large-6 medium-8 small-6" style="margin-bottom: -5px;"><h5 class="marg-0" style="letter-spacing: .019em;" id="unitPrice">'.$unitPrice.'</h5></div>';

	                    	if (!empty($unity)){ $uname="&nbsp; <em>($unity)</em>"; }

	                    	if (isset($deal)){ echo'
		                    	<div class="large-6 medium-4 small-6 centr-centro-pag" style="font-size: 1.23em; justify-content: flex-start !important; letter-spacing: .019em;"><b>Ofertar</b></div>
		                    	<div class="large-6 medium-8 small-6 grid-x" style="margin-bottom: -5px;">
		                    		<div class="small-1 centr-centro-pag">
		                    			<img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 27px;">
		                    		</div>
		                    		<div class="small-11">
		                    			<input type="text" class="marg-0 mob-marg-bottom-10px" name="dealOffer" placeholder="Escribe aquí tu oferta (dinero)" style="margin-bottom: 13px; display: inline-block;" required value="1.000">
		                    		</div>
		                    	</div>';
	                    	} echo'
	                    	<div class="large-6 medium-4 small-6 centr-centro-pag" style="font-size: 1.23em; justify-content: flex-start !important; letter-spacing: .019em;"><b>Cantidad</b>'.@$uname.'
								&nbsp; <a class="tipDoor" style="font-size: 0.89em !important;">
						            <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 19px; margin-top: -6px;">
						            <span class="dark-font tipContent"><b>Si la cantidad es a granel <!--o similar--> (usando decimales) puedes usar punto (.) o coma (,).<br><br>Si vas a comprar en miles, <u>NO USES PUNTO NI COMA</u>.</b></span>
						        </a>
	                    	</div>
	                    	<div class="large-6 medium-8 small-6" style="margin-bottom: -5px;"><input'.$onchangeQuant.' id="quantity" type="number" class="marg-0 mob-marg-bottom-10px" name="cantidad" placeholder="Escribe aquí la cantidad" style="margin-bottom: 13px;" required value="1"></div>';

	                    	if ($inventory['price_type'] == 0){ echo'
		                    	<div class="large-6 medium-4 small-6"><h5 class="marg-0" style="letter-spacing: .019em;"><b>Subtotal:</b></h5></div>
		                    	<div class="large-6 medium-8 small-6" style="margin-bottom: -5px;"><h5 class="marg-0" style="letter-spacing: .019em;" id="subtotal">$'.number_format($priceDat[0], 0, ',', '.').'</h5></div>

		                    	<div class="large-6 medium-4 small-6"><h5 class="marg-0" style="letter-spacing: .019em;"><b id="savingT">Ahorro:</b></h5></div>
		                    	<div class="large-6 medium-8 small-6" style="margin-bottom: -5px;"><h5 class="marg-0" style="letter-spacing: .019em;" id="savingC">$'.number_format($priceDat[1], 0, ',', '.').'</h5></div>

		                    	<div class="large-6 medium-4 small-6"><h5 class="marg-0" style="letter-spacing: .019em;"><b>Envío:</b></h5></div>
		                    	<div class="large-6 medium-8 small-6" style="margin-bottom: -5px;"><h5 style="letter-spacing: .019em;" id="shippingVal">Sin seleccionar</h5></div>';
	                    	} echo'
	                    </div><br>'; $ic='🛒';

	                    echo'<script>var tucan = false;</script>';
	                    if ($inventory['price_type'] == 0){ echo'
		                    <h3 style="font-family: Titillium-Bold;"><u>PRECIO FINAL:</u> <span id="finalPrice">$'.number_format($priceDat[2], 0, ',', '.').'</span></h3>
		                    <div class="grid-x grid-padding-x" id="finishButtons">
		                    	<div class="large-6 small-12 cell">
		                    		<button onclick=\'finish("now")\' type="button" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font" style="font-size: 1.06em; font-family: Titillium-Bold;">PROCEDER AL PAGO 💳</button>
		                    	</div>
		                    	<div class="large-6 small-12 cell">
		                    		<button onclick=\'finish("cart")\' type="button" class="button secondary w-100p" style="font-size: 1.06em;">AGREGAR AL CARRO 🛒</button>
		                    	</div>
		                    </div>
		                    <script>var tucan = true;</script>';
		                } elseif ($inventory['price_type'] >= 1){ $ic='📨';
		                	if ($inventory['price_type']==1){ $finish="quotation"; $ui="COTIZACIÓN"; }
		                	elseif($inventory['price_type']==2){ $finish="trade"; $ui="NEGOCIACIÓN"; }
		                	echo'<center><button onclick=\'finish("'.$finish.'")\' type="button" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font" style="font-size: 1.19em; font-family: Titillium-Bold; margin: 10px !important;">SOLICITAR '.$ui.' 📨</button></center>';
		                } echo'
	                    <input name="faro" value="'.urlencode(base64_encode("conejo")).'" type="hidden" required>
	                    <input name="unit" value="'.$unity.'" type="hidden">
	                    <input name="seller" type="hidden" value="'.urlencode($_POST['seller']).'">
	                    <input name="shippingMethod" id="shippingMethod" type="hidden">
	                    <input name="shippingId" id="shippingId" type="hidden">
	                    <input name="shippingAmount" id="shippingAmount" type="hidden">';
	                    if (@$logged != true){ $dtype=0; $delid=getActualZoneId(); } echo'
	                    <input name="deltype" id="deltype" type="hidden" value="'.@$dtype.'">
	                    <input name="delid" id="delid" type="hidden" value="'.@$delid.'">
	                    <input name="method" id="method" type="hidden">
	                    <input name="screen_price" id="screen_price" type="hidden">
	                    <div id="msg"></div>
	                    <div id="res"></div>
	                </div>
	            </div>

	        </form>
	        </div>'; ?>

	        <script>
				<?php require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/disableSubmitWithEnter.js"; ?>

				//$('#fulfillmentConfigs').submit(function (ev) {  });
            	function finish(met){
            		if (met === "now"){
            			document.getElementById("method").value="now";
            		} else if (met === "quotation"){
            			document.getElementById("method").value="quotation";
            		} else if (met === "trade"){
            			document.getElementById("method").value="trade";
            		} else{
            			document.getElementById("method").value="cart";
            		}

            		if (tucan == true) {
	            		var total = document.getElementById('finalPrice').innerHTML;
	            		document.getElementById('screen_price').value=total;
            		}

            		if (pelicano == true) {
	            		var smethod=document.getElementById("shippingMethod").value;
	            		var smid=document.getElementById("deltype").value;
	            		var steve=document.getElementById("delid").value;
	            		if (smethod === "ws" || smethod === "wd" || smethod === "ss" || smethod === "ts"){
	            			if (smid == null || smid == undefined || smid == "" || steve == null || steve == undefined || steve == "") {
	            				var rabbitPunch=false;
	            				alert("Debes seleccionar la dirección o zona de envío para continuar.");
	            			} else{ var rabbitPunch=true; }
	            		} else if (smethod == null || smethod == undefined || smethod == ""){
	            			var rabbitPunch=false;
	            			alert("Debes seleccionar un medio de entrega.");
	            		} else{ var rabbitPunch=true; }
            		} else{
            			var rabbitPunch=true;
            		}
            		//document.getElementById('msg').innerHTML="<div style='margin-top: 40px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Cargando ⏳...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(espera y NO CIERRES LA VENTANA)</em></h3></div></div>"+method;

            		if (rabbitPunch == true) {
						window.location.hash = '#focusme';
					    $("#msg").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Procesando <?=$ic?>...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(espera un momento</em> 😬<em>)</em></h3></div></div>");

					    document.getElementById('fulfillmentConfigs').submit();
            		}
            	}

				<?php require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/formatNumber.js"; ?>

            	function updateShipping(what, id, price){
            		if (what == null || what == undefined || what == "" || id == null || id == undefined || id == "") { //alert(what + id);
	            		document.getElementById('shippingVal').innerHTML="Sin seleccionar";
            		} else {
	            		var precio = parseInt(price);

	            		//Actualizar los indicadores del medio (input hidden)
	            			document.getElementById('shippingMethod').setAttribute('value', what);
	            			document.getElementById('shippingId').setAttribute('value', id);
	            			document.getElementById('shippingAmount').setAttribute('value', price);

	            		//Calcular precio total
	            			var ahorro = document.getElementById('savingC').innerHTML;
	            			ahorro = ahorro.replace(/\$/g,'');
	            			ahorro = ahorro.replace(/\./g,''); ahorro = ahorro.replace(/\,/g,'');
	            			ahorro = (ahorro == null || ahorro == undefined || ahorro == "" || ahorro == "...") ? 0 : ahorro;

	            			var total = document.getElementById('subtotal').innerHTML;
	            			total = total.replace(/\$/g,'');
	            			total = total.replace(/\./g,''); total = total.replace(/\,/g,'');
	            			total = (total == null || total == undefined || total == "" || total == "...") ? 0 : total;
	            			total = (parseInt(total) - parseInt(ahorro)) + precio;

	            		//Actualizar valores en pantalla
	            			document.getElementById('shippingVal').innerHTML=formatNumber.new(price, "$");
	            			document.getElementById('finalPrice').innerHTML=formatNumber.new(total, "$");
            		}
            	}

            	function updateValues(newQuantity){
            		$.ajax({
				    	type: 'POST', 
				    	url: 'updateValues.php',
				    	data: $('#fulfillmentConfigs').serialize(),
				    	beforeSend: function () {
				    	    document.getElementById('subtotal').innerHTML='Cargando...';
				    	    document.getElementById('savingC').innerHTML='Cargando...';
				    	    document.getElementById('shippingVal').innerHTML='Cargando...';
				    	    document.getElementById('finalPrice').innerHTML='...';
				    	},
				    	success: function (data){ //window.location.hash = '#focusme';
				    	    $("#res").html(data);
				    	},
				    	error: function (data){
				    	    $("#res").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
				    	}
				    });
            	}

	            function syncAddress(){
	                $.ajax({
	                  type: "POST", 
	                  url: "syncAddress.php",
	                  data: null,
	                  beforeSend: function () {
	                      document.getElementById('address').innerHTML='<option value="0">Cargando...</option>';
	                  },
	                  success: function (data){
	                      document.getElementById('address').innerHTML=data;
	                  },
	                  error: function (data){
	                      document.getElementById('address').innerHTML='<option value="0">Error</option>';
	                  }
	                });
	            }
	        </script><?php
	    } elseif ($thisStp == "badData"){
	    	echo'<center><h3>👀... Esto es extraño; ha ocurrido un error (👨‍💻).</h3></center>';
	    } else{
	    	echo'<center><h3>Lo sentimos, <b>para continuar debes solicitar al menos 1 unidad</b>.</h3></center>';
	    } echo'
    </div>
</div>';
} else{ echo'<center><h3>👀... Esto es extraño; ha ocurrido un error (👨‍💻).</h3></center>'; }
?>