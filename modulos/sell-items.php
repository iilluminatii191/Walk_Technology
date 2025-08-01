<?php
function pr1stImage($imageArray){
	$fotos = json_decode($imageArray, true, 512, JSON_BIGINT_AS_STRING);
	if (!empty($fotos)){
		$firstK=array_key_first($fotos);
		return $fotos[$firstK]['img'];
	} else{ return ""; }
}

function pr1stImgLoc($array){
	global $productImg_dir, $assetsLink; $img=pr1stImage($array);
	if (!empty($img)){ return $productImg_dir.$img; }
	else{ return $assetsLink."noImage.gif"; }
}

function blockarray_compiler($blocks, $var, $formato){
	foreach ($blocks as $blockId => $array){
		$thisBvars=explode(";", $blocks[$blockId]['vars']);
		foreach ($thisBvars as $varId){
			if (!empty($varId)){
				$daddy = $var[$varId]['dad'];
				if (!isset($bloque[$blockId])){
					if ($formato == 0){ //nombre de la variable padre y la hija (p.ej. para el carro de compra)
						$bloque[$blockId] = ucwords(mb_strtolower($var[$daddy]['var']))." ".mb_strtolower($var[$varId]['var']);
					} elseif ($formato == 1){ //solo el nombre de la variable y no el padre (p.ej. para uso del vendedor)
						$bloque[$blockId] = ucwords(mb_strtolower($var[$varId]['var']));
					}
				} else{
					if ($formato == 0){
						$bloque[$blockId] .= ", ".mb_strtolower($var[$daddy]['var'])." ".mb_strtolower($var[$varId]['var']);
					} elseif ($formato == 1){
						$bloque[$blockId] .= ", ".mb_strtolower($var[$varId]['var']);
					}
				}
			}
		}
	}

	return @$bloque;
}

function prPrice_Humanread($price_type, $precio, $lang){
    if ($price_type == 0){ //fijo
        return "$".number_format($precio, 0, ',', '.');
    } elseif ($price_type == 1){ //req cotizacion
        return "$ A Cotizar";
    } elseif ($price_type == 2){ //a convenir
        return "$ A Convenir";
    } else{ return null; }
}

function prStock_Humanread($stock_type, $stock, $lang){
	if ($stock_type == 0){ return $stock; }
	elseif ($stock_type == 1){ return "Ilimitado"; }
	elseif ($stock_type == 2){ return "a pedido nacional"; }
	elseif ($stock_type == 3){ return "a pedido internacional"; }
	else{ return null; }
}

function productInfo($productId, $toCall){
	global $alienBD;

	if ($toCall == 0){
		$waaa="nombre, images";
	} elseif ($toCall == 1){
		$waaa="nombre, images, blocks, variables";
	} elseif ($toCall == 2){
		$waaa="estado";
	}

	$productId = mysqli_real_escape_string($alienBD, htmlspecialchars($productId));
	$get=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT $waaa FROM productos WHERE prid='$productId'"));

	return $get;
}

function serviceInfo($cid, $toCall){
	global $alienBD;

	if ($toCall == 2){ //le puse 2 porque sí :)... seguir del 2 para arriba
		$waaa="estado";
	} else{
		$waaa="etiqueta, imagen";
	}

	$cid = mysqli_real_escape_string($alienBD, htmlspecialchars($cid));
    return mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT $waaa FROM categorias WHERE cid='$cid'"));
}

function svOfferLabel_Name ($loc_type, $stock_loc, $adr_id, $zonesArray, $datoX){ //datoX por si después me encuentro con que tengo que pasarle algún dato adicional y no tiene hueco para esa var
	if (empty($zonesArray)){ $zonesArray=array(); }

	#BLOQUE DE CÓDIGO ORIGINALMENTE DEL SV P3 LÍNEAS UP340
	    if ($loc_type == 0){
	        if (!isset($zone[$stock_loc])){
	            $zonesArray[$stock_loc] = getZoneNameById($stock_loc);
	        }
	        $invLabel = $zonesArray[$stock_loc];
	    } elseif ($loc_type == 1){
	        $invLabel = adrName($adr_id);
	    }

	#EL RETORNADOR
	    $banana=array(); $banana['cacheZonas']=$zonesArray;
	    $banana['label']=$invLabel;

	    return $banana;
}

function pr_priceRank($pid, $format){
	global $alienBD; $pid=mysqli_real_escape_string($alienBD, htmlspecialchars($pid));
    $priceRanks=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT MAX(precio) AS MAXIMO, MIN(precio) AS MINIMO FROM pr_inventory WHERE pid='$pid' AND estado_pub=1"));

    if ($format == 1){ $precio="Entre "; } else{ $precio=null; }

    if ($priceRanks['MINIMO'] == $priceRanks['MAXIMO'] && $priceRanks['MINIMO'] != null){
    	if ($priceRanks['MINIMO'] == 0){
    		$precio = "Verificar Precios";
    	} else{
    		$precio = "$".number_format($priceRanks['MINIMO'], 0, ',', '.');
    	}
    } elseif ($priceRanks['MINIMO'] == null && $priceRanks['MAXIMO'] == null){
    	if ($format == 1){ $precio = "No hay ofertas para este producto."; }
    	else{ $precio = "No disponible"; } //Indica que el producto no está disponible
    } else{
        $precio .= "$".number_format($priceRanks['MINIMO'], 0, ',', '.')." - $".number_format($priceRanks['MAXIMO'], 0, ',', '.');
    }

    return $precio;
}

function sPros_UI_parser($idProduct, $sPros, $class, $style){
	global $alienBD; //solo para consulta del vendedor (adPreview) y obtener valor de la oferta promocionada

	if (empty($idProduct)){ return null; }
	global $productImg_dir, $assetsLink;

	if (isset($sPros[$idProduct]['blank'])){
		$blank='target="_blank"';
	} else{ $blank=null; }

	if (isset($sPros[$idProduct]['promocionado'])){ $anuncio=true;
		if (isset($sPros[$idProduct]['adPreview'])){ //verificar que el que anuncia es la misma cuenta que tiene la oferta publicada (por seguridad, aunque en realidad en plata nos es irrelevante e incluso benéfico)
			$a=mysqli_real_escape_string($alienBD, htmlspecialchars($sPros[$idProduct]['promotedBy']));
			//$param=" AND acc_owner='$a'";
			$param="pid, acc_owner,";
			$checkOwner=true;
		} else{ $param=null; }

		$invId=mysqli_real_escape_string($alienBD, htmlspecialchars($sPros[$idProduct]['promocionado']));
		$offer=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT $param precio, price_type, stock, stock_type, estado_pub FROM pr_inventory WHERE inventor_id='$invId'"));
		if (empty($offer)){ return false;/*exit("Error interno. Por favor contáctanos para resolver esto a la brevedad");*/ } //no al exit, por si el error se produce con el anuncio en circulación

		if (isset($checkOwner)){
			if ($offer['acc_owner'] != $a){ return false; }
			if ($offer['pid'] != $idProduct){ return false; }
		}
		
		if ($offer['estado_pub'] != 1){ return false; }
		if ($offer['stock_type'] == 0){ //solo si el stock es limitado
			if ($offer['stock'] == 0){ //si el stock limitado llegó a 0, no mostrar anuncio (el controlador de anuncios debe cancelar el anuncio y retirarlo de circulación si le llega el error stock 0)
				return "stck0";
			}
		}

		#FINALMENTE LO QUE NOS INTERESA OBTENER...:
		if ($offer['price_type'] == 0){
			$sPros[$idProduct]['priceRank']="$".number_format($offer['precio'], 0, ',', '.');
		} elseif ($offer['price_type']==1){
			$sPros[$idProduct]['priceRank']='Cotizar';
		} elseif ($offer['price_type']==2){
			$sPros[$idProduct]['priceRank']='Negociar';
		}

		$linkConfig="&f=1&vml=".htmlspecialchars(encode($invId));
	}

    $g='<div class="'.$class.'" style="'.$style.' opacity: 0.9;">
        <div class="product-card shadow-oneside dark-font marg-0">';
        	if (isset($anuncio)){ $g.='<p style="position: fixed; margin-top: 9px; margin-left: 11px; background: lightgray; border-radius: 9px; padding: 2px 9px; font-size: .8em; color: black; opacity: .7;">ANUNCIO</p>'; } $g.='
	        <a class="dark-font df-hovernone" '.$blank.' href="/search/holder/producto/?me='.encode($idProduct).@$linkConfig.'">
	            <div class="centr-centro-pag pc-image"><img loading="lazy" src="'.$productImg_dir.$sPros[$idProduct]['img'].'"></div>
	            <p class="pc-pricesab theme-hub white-font">'.$sPros[$idProduct]['priceRank'].'</p>
	            <div class="mg-container">
	                <p class="pc-title"><b>'.$sPros[$idProduct]['nombre'].'</b></p>
	                <!--<p class="pc-estrellas"><img src="'.$assetsLink.'images/star-dark.svg" style="height: 12px;"> 5.0</p>-->
	                <a class="pc-btn dark-font df-hover" '.$blank.' href="/search/holder/producto/?me='.encode($idProduct).@$linkConfig.'">Ver detalles <img src="'.$assetsLink.'images/chevron-right.svg" style="height: 23px;"></a>
	            </div>
	        </a>
        </div>
    </div>';

    if (isset($sPros[$idProduct]['return'])){ return $g; } else{ echo $g; }
}

$svLink='/search/holder/servicio/?sc=';
function svGral_UI_parser($catId, $data, $class, $style){ global $svLink;
	if (empty($catId)){ return null; }
	if (isset($data['blank'])){ $blank='target="_blank"'; }
	else{ $blank=null; } global $assetsLink;

    $b='<div class="'.$class.'" style="opacity: 0.9;'.$style.'">
            <div class="product-card shadow-oneside dark-font marg-0"><a class="dark-font df-hovernone" href="'.$svLink.encode($catId).'" '.$blank.'>
                <div class="sv-image" style="background-image: url('.catImageLocation($data['imagen']).');">';
        			if (isset($data['promocionado'])){ $b.='<p style="position: fixed; margin-top: 9px; margin-left: 11px; background: lightgray; border-radius: 9px; padding: 2px 9px; font-size: .8em; color: black; opacity: .7;">ANUNCIO</p>'; } $b.='</div>
                <p class="pc-pricesab theme-hub white-font bold-hover">Ver tarifas</p>
                <div class="mg-container">
                    <p class="pc-title"><b>'.htmlspecialchars($data['etiqueta'], ENT_QUOTES).'</b></p>
                    <p class="pc-estrellas invisible"><img src="'.$assetsLink.'images/star-dark.svg" style="height: 12px;"> 4.6</p>
                    <a class="pc-btn dark-font df-hover" href="/search/holder/servicio/?sc='.encode($catId).'" '.$blank.'>Ver detalles <img src="'.$assetsLink.'images/chevron-right.svg" style="height: 23px;"></a>
                </div>
            </a></div>
        </div>';

    if (isset($data['return'])){ return $b; } else{ echo $b; }
}

function catHomeGUI($catId, $data, $class, $style){
	if (empty($catId)){ return null; }
	if (isset($data['blank'])){ $blank='target="_blank"'; }
	else{ $blank=null; } global $assetsLink;

    $b='<div class="'.$class.'" style="opacity: 0.9;'.$style.'">
            <div class="product-card shadow-oneside dark-font marg-0"><a class="dark-font df-hovernone" href="/search/carrier/?c='.encode($catId).'" '.$blank.'>
				<div class="sv-image" style="background-image: linear-gradient(rgb(0 0 0 / 60%), rgb(0 0 0 / 60%)), url('.catImageLocation($data['imagen']).');border-radius: 9px;height: 90px;">';
        			if (isset($data['promocionado'])){ $b.='<p style="position: fixed; margin-top: 9px; margin-left: 11px; background: lightgray; border-radius: 9px; padding: 2px 9px; font-size: .8em; color: black; opacity: .7;">ANUNCIO</p>'; } $b.='
				    <div class="centr-centro-pag" style="height: 90px; padding: 15px;">
				    	<span class="thisIs-Animation bold-hov ellipsis-break" style="text-align: center;margin-bottom: 0;color: aliceblue;font-family: GlacialIndifference-Regular;font-size: 1.33em;display: block;">'.htmlspecialchars($data['etiqueta'], ENT_QUOTES).'</span>
				    </div>
				    <style> .bold-hov:hover{ font-family: GlacialIndifference-Bold !important; } .thisIs-Animation{ transition: transform .7s; } </style>
				</div>
            </a></div>
        </div>';

    if (isset($data['return'])){ return $b; } else{ echo $b; }
}


function imgModalPrinter($imgPack, $source, $c){
    $modImgCounter = null; $ret=null; global $assetsLink;
    if (!empty($imgPack)){
	    foreach ($imgPack as $key => $img) {
	        $modImgCounter += 1;
	        if ($modImgCounter == 1) { //si es el primero
	            $before=$c;
	            if ($c > 1){ $after=$key+1; } else{ $after = $key; }
	        } elseif ($modImgCounter == $c && $c > 1){ //si es el último
	            $before = $key - 1;
	            $after = 1;
	        } else{ //si está al medio
	            $before = $key - 1;
	            $after = $key + 1;
	        }

	        $ret.='<div class="modal" id="modal'.$key.'"><a href="#" class="close"><img src="'.$assetsLink.'images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a><div class="content"><a href="#modal'.$before.'" class="controller"><img src="'.$assetsLink.'images/chevron-left-white.svg"></a><a href="#modal'.$after.'"><img src="'.imageSrcMaker($source, $img).'"></a><a href="#modal'.$after.'" class="controller"><img src="'.$assetsLink.'images/chevron-right-white.svg"></a></div></div>'; //está todo junto para evitar errores con js
	    }
    }

    return $ret;
}

function priceEval($lastValue, $operator, $val){
	if ($operator == 0){ //0=AUMENTA
		return $lastValue + $val;
	} elseif ($operator == 1){ //1=DISMINUYE
		return $lastValue - $val;
	} elseif ($operator == 2){ //2=PRECIO Queda pendiente
		return -12;
	} else{ return -12; }
}

function svDynamicPrice_Calc($nPlantilla, $filledForm, $horaAgenda, $dispSelection){
	global $alienBD; $nPlantilla=mysqli_real_escape_string($alienBD, htmlspecialchars($nPlantilla));

	$getSv=mysqli_query($alienBD, "SELECT price_configs, agenda, estructura, disponibilidad FROM sv_plantillas WHERE t_id='$nPlantilla'");
	if (mysqli_num_rows($getSv)){ $cont=mysqli_fetch_assoc($getSv);
		$pConf=json_decode($cont['price_configs'], true, 512, JSON_BIGINT_AS_STRING);
		$estructura=json_decode($cont['estructura'], true, 512, JSON_BIGINT_AS_STRING);
		$disponibilidad=json_decode($cont['disponibilidad'], true, 512, JSON_BIGINT_AS_STRING); //vestigio, el cálculo de precio de la modalidad se la hice por fuera (como medio de entrega)
		$agenda=json_decode($cont['agenda'], true, 512, JSON_BIGINT_AS_STRING);

		#Calcular valor de la hora seleccionada de la agenda
		if (!empty($agenda)){
			if (isset($agenda[0][$horaAgenda])){ $ctt=$agenda[0][$horaAgenda];
				$act=strtotime(date("Y-m-d", time()));

				if ($act == strtotime($ctt['dia'])){
					$horaActual=strtotime(date("H:i", time())); //dar tolerancia de 15 minutos
					$thisHoraEn15Min=strtotime(date("H:i", strtotime($ctt['hora']."+ 15 minutes")));

					if ($horaActual > $thisHoraEn15Min){ $loro=true; }
					else{ $agResult=$ctt['valor']; }
				}
				elseif ($act > strtotime($ctt['dia'])){ $loro=true; }
				else{ $agResult=$ctt['valor']; }
			} else{ $loro=true; }
			if ($agenda[1]['rf'] == 1 && isset($loro)){ return null; } //seleccionar hora es obligatorio
		}

		if (!empty($estructura) && $pConf[0]['ct'] == 2){
			if (isset($pConf[0]['pb']) && !empty($pConf[0]['pb']) && $pConf[0]['pb'] > 0){
				$finalPrice=$pConf[0]['pb']; //si hay precio base, se aplica
			} else{ $finalPrice=null; } //sino es 0 (null por si las moscas)

			#################################################### para recorrer criterios de modalidad
			foreach ($pConf as $x => $conf){
				if (@$pConf[$x]['cr'] === -12){ //si el criterio es una modalidad
					if($pConf[$x]['op'] == 0){ //Es
						if (@$filledForm["m".$x] == $pConf[$x]['co'][1]){ //$respuesta=$filledForm[$est_id]
							$finalPrice=priceEval($finalPrice,$pConf[$x]['op'],$pConf[$x]['pv']);
						}
					} elseif ($pConf[$x]['op'] == 1){ //No es
						if (@$filledForm["m".$x] != $pConf[$x]['co'][1]){ //$respuesta=$filledForm[$est_id]
							$finalPrice=priceEval($finalPrice,$pConf[$x]['op'],$pConf[$x]['pv']);
						}
					}
				}
			}

			#################################################### para recorrer criterios del formulario
			foreach ($estructura as $est_id => $array){
				#CHEQUEA SI EN LAS PCONF ESTÁ CONFIGURADO ESTE CRITERIO ($EST_ID)
				#SI ES VERDADERO, SE EVALUAN CONDICIONES Y EJECUTAN ORDENES
				#SI ES FALSO, SIMPLEMENTE SE IGNORA
				#PUEDEN HABER MÁS DE 1 CONDICIÓN PARA EL MISMO CRITERIO (RECORRER CON FOREACH)
				$tp = $estructura[$est_id]['tp']; //TIPO DE FORM
				$respuesta = @$filledForm[$est_id]; //lo que el cliente contestó/escribió/seleccionó
				if ($estructura[$est_id]["rf"] == 1 && empty($respuesta)){
					if ($tp == 8 OR $tp == 9 OR $tp == 10){ //entradas de archivos
						continue;
					} else{ return -13; break; } //formulario no está completo
				}

				foreach ($pConf as $x => $conf){
					if ($x > 0 && $pConf[$x]['cr'] == $est_id){ //si existen configs para este criterio
						$op=$pConf[$x]['op']; //OPERADOR
						$priceOp=$pConf[$x]['pi']; //OPERADOR DEL PRECIO

						#SE CARGAN LOS OPERADORES SOLO SI ESTÁN DENTRO DE LOS DISPONIBLES DEL $TP
						if ($tp == 0 OR $tp == 1){ //ENTRADA TEXTO CORTO(0) | TEXTO LARGO(1)
							if ($op == 0){ //ESTÁ COMPLETADO
								if (!empty($respuesta)){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							} elseif ($op == 1){ //NO ESTÁ COMPLETADO
								if (empty($respuesta)){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							}
						} elseif ($tp == 2){ //ENTRADA NUMÉRICA
							if ($op == 2){ //es igual a
								if ($respuesta == $pConf[$x]['co'][1]){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							} elseif ($op == 3){ // es menor a
								if ($respuesta < $pConf[$x]['co'][1]){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							} elseif ($op == 4){ // es mayor a
								if ($respuesta > $pConf[$x]['co'][1]){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							} elseif ($op == 5){ // es diferente de
								if ($respuesta != $pConf[$x]['co'][1]){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							}
						} elseif ($tp == 3){ //ENTRADA RESP. ESCRITA MÚLTIPLE
							if ($op == 6){ //la cantidad de espacios es
								if (count($respuesta) == $pConf[$x]['co'][1]){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							} elseif ($op == 7){ //hubo respuesta/s
								if (!empty($respuesta)){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							} elseif ($op == 8){ //no respondió
								if (empty($respuesta)){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							} elseif ($op == 25){ //la cantidad de espacios es mayor que
								if (count($respuesta) > $pConf[$x]['co'][1]){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							} elseif ($op == 26){ //la cantidad de espacio es menor que
								if (count($respuesta) < $pConf[$x]['co'][1]){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							} elseif ($op == 31){ //por cada espacio
								foreach ($respuesta as $key => $val){
									if (!empty($val)){ $finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']); }
								}
							}
						} elseif ($tp == 4){ //ENTRADA DIRECCIÓN
							if ($op == 9){ //está en
								if ($respuesta[1] == $pConf[$x]['co'][1]){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							} elseif ($op == 10){ //no está en
								if ($respuesta[1] != $pConf[$x]['co'][1]){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							}
						} elseif ($tp == 5 OR $tp == 6){ //ENTRADA FECHA(5) | HORA(6)
							if ($tp == 5){
								if ($pConf[$x]['co'][2] == 0){ $add="days"; }
								elseif ($pConf[$x]['co'][2] == 1){ $add="weeks"; }
							} elseif ($tp == 6){
								if ($pConf[$x]['co'][2] == 0){ $add="hours"; }
								elseif ($pConf[$x]['co'][2] == 1){ $add="minutes"; }
							}

							if ($op == 27 OR $op == 29){ //operador compartido: es en (o más)
								if (strtotime($respuesta) >= strtotime($fecha_actual."+ ".$pConf[$x]['co'][1]." ".$add)){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							} elseif ($op == 28 OR $op == 30){ //operador compartido: es en (o menos)
								if (strtotime($respuesta) <= strtotime($fecha_actual."+ ".$pConf[$x]['co'][1]." ".$add)){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							}

							if ($tp == 5){ //operadores exclusivos del 5
								if ($op == 11){ //es el mismo día
									if (strtotime($respuesta) == $fecha_actual){
										$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
									}
								} elseif ($op == 12){ //es al día siguiente
									if (strtotime($respuesta) == strtotime($fecha_actual."+ 1 days")){
										$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
									}
								} elseif ($op == 13){ //es en
									if (strtotime($respuesta) == strtotime($fecha_actual."+ ".$pConf[$x]['co'][1]." ".$add)){
										$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
									}
								} elseif ($op == 14){ //escribe cualquier fecha
									if (!empty($respuesta)){
										$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
									}
								} elseif ($op == 15){ //no escribe fecha
									if (empty($respuesta)){
										$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
									}
								}
							} elseif ($tp == 6){ //operadores exclusivos del 6
								if ($op == 16){ //es "ahora"
									#VESTIGIO. SE ELIMINÓ POR INCOHERENCIA LÓGICA.
								} elseif ($op == 17){ //es en
									if (strtotime($respuesta) == strtotime($fecha_actual."+ ".$pConf[$x]['co'][1]." ".$add)){
										$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
									}
								} elseif ($op == 18){ //es antes de las
									if ($respuesta < $pConf[$x]['co'][1]){
										$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
									}
								} elseif ($op == 19){ //es después de las
									if ($respuesta > $pConf[$x]['co'][1]){
										$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
									}
								} elseif ($op == 20){ //escribe una hora
									if (!empty($respuesta)){
										$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
									}
								} elseif ($op == 21){ //no escribe una hora
									if (empty($respuesta)){
										$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
									}
								}
							}
						} elseif ($tp == 10 OR $tp == 11){ //ENTRADAS OPC. MÚLTIPLE(10) | ALTERNATIVAS(11)
							if ($op == 22){ //selecciona (-> opción)
								if ($respuesta == $pConf[$x]['co'][1]){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							} elseif ($op == 23){ //no selecciona
								if ($respuesta != $pConf[$x]['co'][1]){
									$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
								}
							}

							if ($tp == 10){ //operador exclusivo del 10
								if ($op == 24){ //la cantidad de selecciones es
									if (count($respuesta) == $pConf[$x]['co'][1]){
										$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
									}
								} elseif ($op == 32){ //por cada selección
									foreach ($respuesta as $key => $val){
										$finalPrice=priceEval($finalPrice,$priceOp,$pConf[$x]['pv']);
									}
								}
							}
						}

						if ($finalPrice == -12){ return $finalPrice+@$agResult; break 2; } //el precio quedará pendiente de rev. manual
					}
				}
			}

			#################################################### return
			return $finalPrice+@$agResult;
		} else{ return null; }
	} else{
		return null;
	}
}

function stockUnity_name($id){
	global $alienBD; $id=mysqli_real_escape_string($alienBD, htmlspecialchars($id));
	$g=mysqli_fetch_assoc(mysqli_query($alienBD,"SELECT etiqueta FROM pr_stock_units WHERE r_id='$id'"));
	return @$g['etiqueta'];
}

function prEstado_name($id){
	global $alienBD; $id=mysqli_real_escape_string($alienBD, htmlspecialchars($id));
	$g=mysqli_fetch_assoc(mysqli_query($alienBD,"SELECT etiqueta FROM pr_estados WHERE r_id='$id'"));
	return @$g['etiqueta'];
}

function getPrMaxStock($pid, $invAdrId, $invStock, $invStockType, $sellerId, $estadoItem){ //requiere el módulo de direcciones (address)
	global $alienBD, $accBD; $pid=mysqli_real_escape_string($alienBD, htmlspecialchars($pid));
	if ($invStockType == 0){ $maxStock=htmlspecialchars($invStock); }
	elseif ($invStockType == 1){ return INF; } //INFINITO y deja de ejecutar función
	else{ return null; } //no debiera usarse el max stock en otros casos

	$estadoItem=mysqli_real_escape_string($alienBD, intval(htmlspecialchars($estadoItem)));
	$sellerId=mysqli_real_escape_string($accBD, intval(htmlspecialchars($sellerId)));

	$baseAdr = addressSellingConf($invAdrId); //la función desinfecta la variable
	$adrConf = json_decode($baseAdr['preferences'], true, 512, JSON_BIGINT_AS_STRING);
	if (!empty($adrConf[0]['cvc'])){ //key 0 = configuración para la cobertura del inventario
		if ($adrConf[0]['cvc'] == 0){ //solo aquí
			//sin operaciones adicionales (el stock ya se definió al inicio de la función)
		} elseif ($adrConf[0]['cvc'] == 1){ //homogénea
			#1. OBTENER TODAS LAS DIRECCIONES DEL VENDEDOR
				$getAddress=mysqli_query($accBD, "SELECT adr_id FROM acc_address WHERE account='$sellerId' AND estado=1");

			#2. CONSULTAR SI HAY INVENTARIO (CON EL MISMO ESTADO, EJ NUEVO, USADO, ETC.) EN ALGUNA DE ESAS DIRECCIONES (PARA ESTE PRODUCTO)
				$c=0; $tolookin=null; while ($sellerAddress=mysqli_fetch_assoc($getAddress)){
					if ($c > 0){ $coma=", "; } else{ $coma=null; } $c++;
					$tolookin.=$coma.$sellerAddress['adr_id'];
				}

				$get4Inv=mysqli_query($alienBD, "SELECT stock, stock_type FROM pr_inventory WHERE pid='$pid' AND address_id IN ($tolookin) AND acc_owner='$sellerId' AND estado='$estadoItem' AND estado_pub=1");
				while ($res=mysqli_fetch_assoc($get4Inv)){ //SUMAR RESULTADOS P OBTENER STOCK MÁX
					if ($invStockType == 0){ $maxStock+=$res['stock']; }
					elseif ($invStockType == 1){ return INF; }
					else{ return null; }
				}
		} elseif ($adrConf[0]['cvc'] == 2){ //parcial
			#CONSULTAR INVENTARIO PARA LAS DIRECCIONES INDICADAS
	    		if (!empty($adrConf[0]['cvd'])){
		    		$c=0; $tolookin=null; foreach ($adrConf[0]['cvd'] as $key => $address){
		    			if ($c > 0){ $coma=", "; } else{ $coma=null; } $c++;
		    			$tolookin.=$coma.$address;
		    		}
	    		}

				$get4Inv=mysqli_query($alienBD, "SELECT stock, stock_type FROM pr_inventory WHERE pid='$pid' AND address_id IN ($tolookin) AND acc_owner='$sellerId' AND estado='$estadoItem' AND estado_pub=1");
				while ($res=mysqli_fetch_assoc($get4Inv)){ //SUMAR RESULTADOS P OBTENER STOCK MÁX
					if ($invStockType == 0){ $maxStock+=$res['stock']; }
					elseif ($invStockType == 1){ return INF; }
					else{ return null; }
				}
		}
	}

	return $maxStock;
}

function getPrInvPrice($invId, $cantidad, $exeMaxStock){
	global $alienBD, $accBD; $_POST['cantidad']=$cantidad;

	$inventory=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT pid, acc_owner, precio, price_type, discounts, stock, stock_type, estado, address_id FROM pr_inventory WHERE inventor_id='$invId'"));

	if ($exeMaxStock == true){
		$maxStock=getPrMaxStock($inventory['pid'], $inventory['address_id'], $inventory['stock'], $inventory['stock_type'], $inventory['acc_owner'], $inventory['estado']);
	} else{ $maxStock=null; }

	if ($inventory['price_type'] == 0){
		$subtotal = $inventory['precio'] * $_POST['cantidad']; $ahorro = 0;
		$precio = $subtotal; //sobre el total se calculan dsctos.

		$desc=json_decode($inventory['discounts'], true, 512, JSON_BIGINT_AS_STRING);
		if (!empty($desc)){
			foreach ($desc as $x => $array){
	    		if (!empty($array['r1'])){
	    			if (strtotime($array['r1']) >= strtotime($fecha_actual)){ } else{ continue; }
	    		}
	    		if (!empty($array['r2'])){
	    			if (strtotime($array['r2']) <= strtotime($fecha_actual)){ } else{ continue; }
	    		}

				$valDscto=$desc[$x]['v'];
		    	if ($array['tp'] == 0){ //descuento plano
					if ($desc[0]['c'] == 0){ //plata
						$precio -= $valDscto;
						$ahorro += $valDscto;
					} elseif ($desc[0]['c'] == 1){ //porcentaje
						$precio -= ($inventory['precio']*($valDscto / 100));
						$ahorro += ($inventory['precio']*($valDscto / 100));
					}
		    	} elseif ($array['tp'] == 1){ //dscto. por cantidad
			    	if ($array['ct'] == 0){ //sobre
				    	if ($_POST['cantidad'] > $array['cr']){
							if ($desc[0]['c'] == 0){ //plata
								$precio -= $valDscto*($_POST['cantidad']-0);
								$ahorro += $valDscto*($_POST['cantidad']-0);
							} elseif ($desc[0]['c'] == 1){ //porcentaje
								$precio -= ($inventory['precio']*($valDscto / 100));
								$ahorro += ($inventory['precio']*($valDscto / 100));
							}
				    	}
			    	} elseif ($array['ct'] == 1){ //hasta
			    		if ($_POST['cantidad'] <= $array['cr']){
							if ($desc[0]['c'] == 0){ //plata
								$precio -= $valDscto;
								$ahorro += $valDscto;
							} elseif ($desc[0]['c'] == 1){ //porcentaje
								$precio -= ($inventory['precio']*($valDscto / 100));
								$ahorro += ($inventory['precio']*($valDscto / 100));
							}
				    	}
			    	} elseif ($array['ct'] == 2){ //a partir de
			    		if ($_POST['cantidad'] >= $array['cr']){
							if ($desc[0]['c'] == 0){ //plata
								//echo $valDscto*($_POST['cantidad']-1)."($valDscto)-";
								$precio -= $valDscto*($_POST['cantidad']-0); //no se por qué es -1
								$ahorro += $valDscto*($_POST['cantidad']-0);
							} elseif ($desc[0]['c'] == 1){ //porcentaje
								$precio -= ($inventory['precio']*($valDscto / 100));
								$ahorro += ($inventory['precio']*($valDscto / 100));
							}
				    	}
			    	}
		    	} elseif ($array['tp'] == 2){ //lleva ... paga ...
			    	$rct=0; while ($rct <= $_POST['cantidad']){ //para que el $X x $Z sea acumulable
			    		$rct+=$array['ct']; //$x se suma a sí mismo

			    		$lleva = ($inventory['precio']*$array['ct']);
			    		$paga = ($inventory['precio']*$array['cr']);

			    		$precio -= $lleva-$paga;
			    		$ahorro += $lleva-$paga;
			    	}
		    	}
			}
		}

		$precioUnitario = $precio / $_POST['cantidad'];

		$result[0]=$subtotal; $result[1]=$ahorro; $result[2]=$precio; $result[3]=$maxStock;
		$result[4]=$precioUnitario;
		return $result;
	} else{ return null; }
}


	function readTarifas($tarifas, $typeData, $data, $cantidad, $orderTotal, $from, $to, $pr_unit, $shipping_configs, $largo, $ancho, $alto, $pBruto){

		if ($cantidad == null OR $cantidad <= 0){ $cantidad = 1; }

		foreach ($tarifas as $x => $inf){
			$gotFrom=false; $gotTo=false; //print_r($inf['to']);
			foreach ($inf['fr'] as $banana => $kiwi){
				if ($kiwi == $from){ $gotFrom=true; break; }
				elseif ($kiwi == 0){ $gotFrom=true; break; } //todo chile
				else{ $hijos=null;
					if (!isset($zFamily[$kiwi])){
						$hijos=getZoneChildren($kiwi);
						if ($hijos != null){
							foreach ($hijos as $key => $name){ $zFamily[$kiwi][]=$key; }
						}
					} else{
						foreach ($zFamily as $fruta){
							foreach ($fruta as $z => $puppy){
								if ($kiwi == $from){ $gotFrom=true; break; }
							}
						}
					}
				}
			}
			foreach ($inf['to'] as $banana => $kiwi){ //echo "k".$kiwi;
				if ($kiwi == $to){ $gotTo=true; break; }
				elseif ($kiwi == 0){ $gotTo=true; break; } //todo chile
				else{ $hijos=null;
					if (!isset($zFamily[$kiwi])){
						$hijos=getZoneChildren($kiwi);
						if ($hijos != null){
							foreach ($hijos as $key => $name){ $zFamily[$kiwi][]=$key; }
						} else{ $zFamily[$kiwi][]=-1; }
					}

					foreach ($zFamily as $fruta){
						foreach ($fruta as $z => $puppy){
							if ($kiwi == $from){ $gotTo=true; break; }
						}
					}
				}
			}
			if ($gotFrom == true && $gotTo == true){ } else{ continue; }

			if ($inf['tp'] == 1){ //Tarifa plana
                $precio = moneyFormat($inf['cf']['price'], 0);
            } elseif ($inf['tp'] == 2 OR $inf['tp'] == 3){ //Piezas || Peso || Volúmen
            	$precio=moneyFormat($inf['cf']['configs'][2], 0); //Precio Base
            	$extraPc_price=moneyFormat($inf['cf']['configs'][3], 0); //Precio por Pieza Extra

            	#Determinación del Peso ($peso)
	            	if ($typeData != "shippingBulks" && ($pr_unit == 2 OR $pr_unit == 3)){ //Si la unidad es kilos o gramos
	            		#2=kilos #3=gramos
	            		if ($pr_unit == 2){ $peso=$cantidad; } else{ $peso=($cantidad * 1000); }
	            	} else{
	            		if (!empty($largo) && !empty($ancho) && !empty($alto)){ //se divide por el factor volumetrico
	            			$pVolumetrico=($largo * $ancho * $alto) / $inf['cf']['configs'][1];
	            			if ($pVolumetrico != 0 && $pVolumetrico > 0){ } else{ $pVolumetrico=null; }
	            		} else{ $pVolumetrico=null; }

		            	if ($inf['cf']['configs'][0] == 1){ //Basar precio en "PESO BRUTO"
		            		$peso=$pBruto;
		            	} elseif ($inf['cf']['configs'][0] == 2) { //Basar precio en "PESO VOLUMÉTRICO"
		            		if ($pVolumetrico != null){
		            			$peso=$pVolumetrico;
		            		} else{ $peso=$pBruto; }
		            	} elseif ($inf['cf']['configs'][0] == 3) { //Basar precio en "PESO QUE SEA MAYOR"
		            		if ($pVolumetrico != null){
		            			$peso=max($pBruto, $pVolumetrico);
		            		} else{ $peso=$pBruto; }
		            	} elseif ($inf['cf']['configs'][0] == 4) { //Basar precio en "PESO QUE SEA MENOR"
		            		if ($pVolumetrico != null){
		            			$peso=min($pBruto, $pVolumetrico);
		            		} else{ $peso=$pBruto; }
		            	} else{ return null; }
	            	}

	            #FIX BUG: PARA EVITAR QUIEBRE DEL PROGRAMA AL NO CONTAR CON NINGUN DATO DE PESO, Y COMO MEDIDA DE SEGURIDAD, EL PESO SE FORMATEA A FLOAT
	            	$peso=floatval($peso);

	            #Aumento por piezas extra
	            	if ($cantidad > 1) {
		            	if ($pr_unit != 2 && $pr_unit != 3){
		            		$precio += $extraPc_price * ($cantidad - 1);
		            		$peso*=$cantidad;
		            	}
	            	}


	            #Aplicar precio según condiciones (peso)
	            	if (!empty($inf['cf']['wSentences'])){
	            		foreach ($inf['cf']['wSentences'] as $z => $cond){ $priceInteract=false; $priceRepeat=0;
	            			#Formatear peso según kilo o gramos (seleccionado por el usuario)
	            				if (!empty($peso)){
			            			if (@$cond[2] == 1){ //kilos
			            				$tmpPeso=@$peso;
			            			} else{ $tmpPeso=(@$peso * 1000); } //gramos
	            				} else{ $tmpPeso=0; }

	            			#Evaluar la condición
		            			if ($cond[0] == 1){ //por cada...
		            				if ($cond[1] < $tmpPeso){ $priceInteract=true;
			            				for ($i=$cond[1]; $i < $tmpPeso; $i+=$cond[1]){
			            					$priceRepeat+=1;
			            				}
		            				}
		            			} elseif ($cond[0] == 2){ //si el peso es mayor a
		            				if ($tmpPeso > $cond[1]){ $priceInteract=true; }
		            			} elseif ($cond[0] == 3){ //si el peso es menor a
		            				if ($tmpPeso < $cond[1]){ $priceInteract=true; }
		            			} elseif ($cond[0] == 4){ //si el peso es igual a
		            				if ($tmpPeso == $cond[1]){ $priceInteract=true; }
		            			} else{ return null; }

		            		#Interacción con el precio
		            			if ($priceInteract == true){ //$cond[3] es el operador
		            				if ($priceRepeat == 0){ $priceRepeat=1; }

		            				if ($cond[3] == 1){
		            					$precio += (moneyFormat($cond[4], 0) * $priceRepeat);
		            				} elseif ($cond[3] == 2){
		            					$precio -= (moneyFormat($cond[4], 0) * $priceRepeat);
		            				} elseif ($cond[3] == 3){
		            					$precio = (moneyFormat($cond[4], 0) * $priceRepeat);
		            				} else{ return null; }
		            			}
	            		}
	            	}

	            #Si hay cargos por volúmen, aplicar
	            	if (!empty($inf['cf']['volCharges'])){ //Esto aplicaría para el tp=3
	            		foreach ($inf['cf']['volCharges'] as $y => $conf){ $excedeDimensiones=false; $excedePeso=false;
	            			
	            			if (isset($conf[2]['an']) OR isset($conf[2]['al']) OR isset($conf[2]['la'])){
		            			if ((!empty($largo) OR !empty($ancho) OR !empty($alto)) && (!empty(@$conf[2]['la']) OR !empty(@$conf[2]['an']) OR !empty(@$conf[2]['al']))){
		            				if (!empty(@$conf[2]['la'])){
		            					if (@$largo > @$conf[2]['la'] OR @$ancho > @$conf[2]['la'] OR @$alto > @$conf[2]['la']){ $excedeDimensiones=true; }
		            				}
		            				if (!empty(@$conf[2]['an'])){
		            					if (@$largo > @$conf[2]['an'] OR @$ancho > @$conf[2]['an'] OR @$alto > @$conf[2]['an']){ $excedeDimensiones=true; }
		            				}
		            				if (!empty(@$conf[2]['al'])){
		            					if (@$largo > @$conf[2]['al'] OR @$ancho > @$conf[2]['al'] OR @$alto > @$conf[2]['al']){ $excedeDimensiones=true; }
		            				}
		            			}
	            			}

	            			if (isset($conf[3]['val']) && isset($conf[3]['unit'])){
		            			if (@$conf[3]['unit'] == 1){ //kilos
		            				$tmpPeso=$peso;
		            			} else{ $tmpPeso=($peso * 1000); } //gramos

		            			if ($tmpPeso > $conf[3]['val']){ $excedePeso=true; }
	            			}

	            			if ($conf[1] == 1){ //Peso y dimensiones
	            				if ($excedePeso == true && $excedeDimensiones == true){
	            					$precio += moneyFormat($conf[0], 0);
	            				}
	            			} elseif ($conf[2] == 2){ //solo dimensiones (cm.)
	            				if ($excedeDimensiones == true){
	            					$precio += moneyFormat($conf[0], 0);
	            				}
	            			} elseif ($conf[2] == 3){ //solo peso
	            				if ($excedePeso == true){
	            					$precio += moneyFormat($conf[0], 0);
	            				}
	            			}
	            		} //Si algo aquí no calza, no impide que devuelva un precio. Los importantes son los wSentences
	            	}

	            #Devolver precio (EL PRECIO RETORNA DESPUÉS DEL FOREACH)
	            	//$precio = $precio;
            	
            } elseif ($inf['tp'] == 4) {
            	$precio = moneyFormat($inf['cf']['basePrice'], 0);

	            if ($cantidad > 1){ #Aumento por piezas extra
		        	if ($pr_unit != 2 && $pr_unit != 3){
		        		$precio += moneyFormat($inf['cf']['extraBulkPrice'], 0) * ($cantidad - 1);
		        	}
	            }

	            //return $precio;
            } elseif ($inf['tp'] == 5) {
            	foreach ($inf['cf'] as $y => $conf){
            		if ($conf['cd'] == 1){ //Entre...
            			if (moneyFormat($conf['val1'], 0) <= $orderTotal && $orderTotal <= moneyFormat($conf['val2'], 0)){
            				$precio = moneyFormat($conf['price'], 0);
            			}
            		} elseif ($conf['cd'] == 2){ //Sobre...
            			if (moneyFormat($conf['val1'], 0) < $orderTotal){
            				$precio = moneyFormat($conf['price'], 0);
            			}
            		}
            	}
            } else{ echo "dead"; return null; }
		}

		return @$precio;
	}
function ssQuote($tarifas, $typeData, $data, $cantidad, $orderTotal, $from, $to, $limits){
	//echo '<script>alert("'.$orderTotal.'");</script>';
	$tarifas=json_decode($tarifas, true, 512, JSON_BIGINT_AS_STRING);

	if ($typeData === "inventory"){ //Solo debería ser posible cotizar un envío si es almacenable (esto lo debe verificar el invocador)
		$pr_unit=$data['stock_unity']; if (!is_numeric($cantidad)){ return null; }

		$shipping_configs=json_decode($data['shipping_configs'], true, 512, JSON_BIGINT_AS_STRING);
	    $largo=@$shipping_configs[-1]['largo']; $ancho=@$shipping_configs[-1]['ancho'];
	    $alto=@$shipping_configs[-1]['alto']; $pBruto=@$shipping_configs[-1]['peso'];

		if ((!empty($largo) OR !empty($ancho) OR !empty($alto)) && (!empty(@$limits['largo']) OR !empty(@$limits['ancho']) OR !empty(@$limits['alto']))){
			if (!empty(@$limits['largo'])){
				if (@$largo > @$limits['largo'] OR @$ancho > @$limits['largo'] OR @$alto > @$limits['largo']){ return null; }
			}
			if (!empty(@$limits['ancho'])) {
				if (@$largo > @$limits['ancho'] OR @$ancho > @$limits['ancho'] OR @$alto > @$limits['ancho']){ return null; }
			}
			if (!empty(@$limits['alto'])) {
				if (@$largo > @$limits['alto'] OR @$ancho > @$limits['alto'] OR @$alto > @$limits['alto']){ return null; }
			}

			if (@$limits['pesoUnit'] == 1){ $pesoLimite=@$limits['peso']; } else{ $pesoLimite=@$limits['peso']*1000; }
			if (!empty(@$limits['peso']) && @$limits['peso'] > 0){
				if ($pesoLimite < @$pBruto){ return null; }
			}
		}

		$result=readTarifas($tarifas, $typeData, $data, $cantidad, $orderTotal, $from, $to, $pr_unit, $shipping_configs, $largo, $ancho, $alto, $pBruto);
		if ($result != null){ return $result; } else{ return 0; }
	} elseif ($typeData === "multipleInv"){
		$result=0;
		foreach ($data as $ky => $daemon){
			$pr_unit=@$daemon['stock_unity'];

			$shipping_configs=json_decode($daemon['shipping_configs'], true, 512, JSON_BIGINT_AS_STRING);
		    $largo=@$shipping_configs[-1]['largo']; $ancho=@$shipping_configs[-1]['ancho'];
		    $alto=@$shipping_configs[-1]['alto']; $pBruto=@$shipping_configs[-1]['peso'];

			if ((!empty($largo) OR !empty($ancho) OR !empty($alto)) && (!empty(@$limits['largo']) OR !empty(@$limits['ancho']) OR !empty(@$limits['alto']))){
				if (!empty(@$limits['largo'])){
					if (@$largo > @$limits['largo'] OR @$ancho > @$limits['largo'] OR @$alto > @$limits['largo']){ return null; }
				}
				if (!empty(@$limits['ancho'])) {
					if (@$largo > @$limits['ancho'] OR @$ancho > @$limits['ancho'] OR @$alto > @$limits['ancho']){ return null; }
				}
				if (!empty(@$limits['alto'])) {
					if (@$largo > @$limits['alto'] OR @$ancho > @$limits['alto'] OR @$alto > @$limits['alto']){ return null; }
				}

				if (@$limits['pesoUnit'] == 1){ $pesoLimite=@$limits['peso']; } else{ $pesoLimite=@$limits['peso']*1000; }
				if (!empty(@$limits['peso']) && @$limits['peso'] > 0){
					if ($pesoLimite < @$pBruto){ return null; }
				}
			}
			//print_r($tarifas); echo"<br><br>"; print_r($typeData); echo"<br><br>"; print_r($daemon); echo"<br><br>"; print_r($cantidad); echo"<br><br>"; print_r($orderTotal); echo"<br><br>"; print_r($from); echo"<br><br>"; print_r($to);
			$result+=readTarifas($tarifas, $typeData, $daemon, @$cantidad[$ky], $orderTotal, $from, $to, $pr_unit, $shipping_configs, $largo, $ancho, $alto, $pBruto);
		} if ($result != null){ return $result; } else{ return 0; }
	} elseif ($typeData === "shippingBulks"){
		$result=0;
		foreach ($data as $ky => $daemon){
		    $largo=@$daemon['largo']; $ancho=@$daemon['ancho']; $alto=@$daemon['alto'];
		    $pBruto=@$daemon['peso']; $pr_unit=@$daemon['stock_unity'];

		    $shipping_configs=json_decode($daemon['shipping_configs'], true, 512, JSON_BIGINT_AS_STRING);
			if ((!empty($largo) OR !empty($ancho) OR !empty($alto)) && (!empty(@$limits['largo']) OR !empty(@$limits['ancho']) OR !empty(@$limits['alto']))){
				if (!empty(@$limits['largo'])){
					if (@$largo > @$limits['largo'] OR @$ancho > @$limits['largo'] OR @$alto > @$limits['largo']){ return null; }
				}
				if (!empty(@$limits['ancho'])) {
					if (@$largo > @$limits['ancho'] OR @$ancho > @$limits['ancho'] OR @$alto > @$limits['ancho']){ return null; }
				}
				if (!empty(@$limits['alto'])) {
					if (@$largo > @$limits['alto'] OR @$ancho > @$limits['alto'] OR @$alto > @$limits['alto']){ return null; }
				}

				if (@$limits['pesoUnit'] == 1){ $pesoLimite=@$limits['peso']; } else{ $pesoLimite=@$limits['peso']*1000; }
				if (!empty(@$limits['peso']) && @$limits['peso'] > 0){
					if ($pesoLimite < @$pBruto){ return null; }
				}
			}
			//print_r($tarifas); echo"<br><br>"; print_r($typeData); echo"<br><br>"; print_r($data); echo"<br><br>"; print_r($cantidad); echo"<br><br>"; print_r($orderTotal); echo"<br><br>"; print_r($from); echo"<br><br>"; print_r($to);
			$result+=readTarifas($tarifas, $typeData, $daemon, @$cantidad, $orderTotal, $from, $to, $pr_unit, $shipping_configs, $largo, $ancho, $alto, $pBruto);
		} if ($result != null){ return $result; } else{ return 0; }
	} else{ return null; }
}

function guiHorario($conf){
	global $days; $horario=json_decode($conf, true, 512, JSON_BIGINT_AS_STRING);

	if (!empty($horario)){
		$r="<div class='grid-x grid-padding-x'>";
		foreach ($horario as $key => $data){
			$r.="<div class='medium-3 small-12 centr-centro-pag' style='font-family: Titillium-Bold;'>".$days[$data['day']]."</div>";
			$r.="<div class='medium-4 small-5 centr-centro-pag'>".$data['t1']."</div>";
			$r.="<div class='medium-1 small-2 centr-centro-pag'>-</div>";
			$r.="<div class='medium-4 small-5 centr-centro-pag'>".$data['t2']."</div>";
		}
		$r.="</div>";

		return $r;
	} else{ return null; }
}

function wd_dtoolImg($type){
    if ($type == 0) {
    	$deliveryTool="walking"; //A pie
    } elseif ($type == 1) {
    	$deliveryTool="biking"; //En Bici
    } elseif ($type == 2) {
    	$deliveryTool="motorcycle"; //En Moto
    } elseif ($type == 3) {
    	$deliveryTool="car"; //En Auto
    } elseif ($type == 4) {
    	$deliveryTool="truck-pickup"; //En Camioneta
    } elseif ($type == 5) {
    	$deliveryTool="shuttle-van"; //En Furgoneta
    } elseif ($type == 6) {
    	$deliveryTool="truck"; //En Camión
    }

    return $deliveryTool;
}

	function marcaParser_MINI($callData, $db, $ad, $blank, $class, $style, $owner, $x){
		global $marcaImg_dir, $alienBD;

		if ($callData == true){ //sino, ya se obtuvieron los datos (enviados en db)
			$tid=mysqli_real_escape_string($alienBD, intval(htmlspecialchars(trim($db)))); unset($db);
			$owner=mysqli_real_escape_string($alienBD, intval(htmlspecialchars(trim($owner))));

			$db=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT marcid, marca, img, img2, lc, color, colorb, size FROM pr_marcas WHERE marcid='$tid' AND estado=1")); // AND owner='$owner'
			if (empty($db)){ return null; }
		}

		$blnk = $blank ? 'target="_blank"' : null;
		$anuncio = $ad ? '<div class="centr-centro-pag" style="position: absolute;z-index: 15;"><p style="margin-top: 9px;margin-left: 9px;background: lightgray;border-radius: 9px;padding: 2px 9px;font-size: .8em;color: black;opacity: .7;margin-bottom: 0;">AD</p></div>' : null;
		$bgSize = @$db['size'] ? 'cover' : 'contain';
		$colorBorder = @$db['colorb'] ? ' border: solid '.$db['colorb'].' 4px !important;' : null;
		$colorVisualRef = @$db['colorb'] ? $db['colorb'] : "azure";
		$img = @$db['img2'] ? $db['img2'] : @$db['img'];
		$uf=PHP_EOL.'

		<div class="'.$class.'" style="'.$style.'">
			<a href="/search/carrier/?marca='.encode($db['marcid']).'" '.$blnk.'>
				'.$anuncio.'
				<div class="grid-x white-font bold theme-hover hov-theme-hover thisIs-Animation" style="background-image: url('.$marcaImg_dir.$img.'); height: 77px !important; background-position: center; background-size: '.$bgSize.'; background-repeat: no-repeat; background-color: '.trim($db['color']).'; opacity: 0.89; border-radius: 10px;'.$colorBorder.'">';
					if ($db['lc'] == 1 OR $db['img'] == null){ $uf.='<div class="w-100p shadow-oneside ccc-label centr-centro-pag" style="font-size: 233%; font-family: Titillium-Bold; letter-spacing: 2px; color: '.$colorVisualRef.'; background: rgb(0 0 0 / 56%) !important;">'.$db['marca'].'</div>'; } $uf.='
				</div>
			</a>
		</div>';

		return $uf;
	}
?>