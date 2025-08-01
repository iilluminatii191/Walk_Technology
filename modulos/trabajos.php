<?php
$meWorks=true;

	$divisas[0] = "Pesos";
	$divisas[1] = "USD";
	$divisas[2] = "UF";
	$divisas[3] = "Euros";

	$dvsFormat[0] = "$";
	$dvsFormat[1] = "US$";
	$dvsFormat[2] = "UF";
	$dvsFormat[3] = "€";

	$extSalario[1] = "Apróx.";
	$extSalario[2] = "Fijo";

	$detailSalario[1] = "Por hora";
	$detailSalario[2] = "Por día";
	$detailSalario[3] = "Semanal";
	$detailSalario[4] = "Mensual";
	$detailSalario[5] = "Otro";

	$detS_format[1] = "la hora";
	$detS_format[2] = "el día";
	$detS_format[3] = "la semana";
	$detS_format[4] = "el mes";
	$detS_format[5] = "";

	$tpContrato[1] = "Full-Time";
	$tpContrato[2] = "Part-Time";
	$tpContrato[3] = "Otro";
	$tpContrato[4] = "No Aplica";

	$postulacionEstado[0] = "Postulación ingresada"; //Esperando la respuesta del contratante...
	$postulacionEstado[1] = "Contratado"; //Oferta laboral finalizada
	$postulacionEstado[2] = "En contacto..."; //Empleador solicitó más info. - Esperando respuesta del interesado...
	$postulacionEstado[3] = "Rechazado";

	function job ($thisWrk, $return){
		global $divisas, $dvsFormat, $extSalario, $detailSalario, $detS_format, $tpContrato, $postulacionEstado;

		if (!empty($thisWrk)) {
			if ($return == "salario"){
				$monto = $thisWrk['salario'];
                $divisa = $thisWrk['divisa_salario'];
                $exactitud = $thisWrk['exactitud_salario'];
                $tiempo = $thisWrk['tiempo_salario'];

                $salarioCadena = $dvsFormat[$divisa] . number_format($monto, 0, ',', '.') . " " . $extSalario[$exactitud] . " <em>(" . $detS_format[$tiempo] . ")</em>";
                //$salarioCadena = '$27.500 apróx. /por día';

                return $salarioCadena;
			} elseif ($return == "salarioGral"){
				$monto = $thisWrk['salario'];
                $divisa = $thisWrk['divisa_salario'];
                $exactitud = $thisWrk['exactitud_salario'];
                $tiempo = $thisWrk['tiempo_salario'];

                return $dvsFormat[$divisa] . number_format($monto, 0, ',', '.')." ".$detS_format[$tiempo];
			} elseif ($return == "salarioV2"){
				$monto = $thisWrk['salario'];
                $divisa = $thisWrk['divisa_salario'];
                $exactitud = $thisWrk['exactitud_salario'];

                $salarioCadena = $dvsFormat[$divisa] . $monto . " " . $extSalario[$exactitud];
                //$salarioCadena = '$27.500 apróx. /por día';

                return $salarioCadena;
			} elseif ($return == "tipoContrato") {
				return $tpContrato[$thisWrk['tipo_contrato']];
			}
		} else{
			return false;
		}
	}

	$workPubLink='/search/holder/trabajo/?rid=';
	function jobParser($info, $parseFrom, $workId, $itemSize, $sliderConf){ global $workPubLink, $assetsLink;
		if ($parseFrom == "searcher"){
			$cargo = $info[$workId]['cargo']; $idEmpleador = $info[$workId]['empleador'];
			$infoo['divisa_salario'] = $info[$workId]['divisa_salario'];
			$infoo['exactitud_salario'] = $info[$workId]['exactitud_salario'];
			$infoo['tiempo_salario'] = $info[$workId]['tiempo_salario'];
			$infoo['tipo_contrato'] = $info[$workId]['tipo_contrato'];
			$infoo['salario'] = $info[$workId]['salario'];
		} elseif ($parseFrom == "direct" OR $parseFrom == "directNoSeller"){
			$cargo = $info['cargo']; $idEmpleador = @$info['empleador']; $infoo = $info;
		}
		if ($sliderConf == true){ $magicSlider = " magic-x-slider-element"; } else{ $magicSlider=null; }
		if (isset($info['blank'])){
			$blank='target="_blank"';
		} else{ $blank=null; }

		if (isset($info['cardNoMarg-Top'])){ $cardNoMarg_Top=" margin-top: 0 !important;"; }

		if ($parseFrom != "directNoSeller"){
			$vendorInf = getProfileInfo($idEmpleador, "banana"); if ($vendorInf['tipo'] == 0){ $contLabel = "del contratante"; } else{ $contLabel = "de la empresa"; }
		} $rt='

	    <div class="'.$itemSize.$magicSlider.'" style="padding: 5px; opacity: 0.9;">
	        <div class="contact-card mix9-bg shadow-oneside" style="border-top-left-radius: 5px; border-top-right-radius: 5px;'.@$cardNoMarg_Top.'">';
	        	if ($parseFrom != "directNoSeller"){ $rt.='
	            	<center><img src="'.profileImg($vendorInf).'" class="circulo white-bg"></center>';
	        	} else{ $rt.='<div style="margin-bottom: 0; opacity: 0; line-height: 13px;">.</div>'; }

	        	if (isset($info['promocionado'])){
	        		$rt.='<div class="centr-centro-pag" style="justify-content: end !important; margin-top: -38px;"><p style="margin-top: 9px;margin-right: -9px;background: lightgray;border-radius: 9px;padding: 2px 9px;font-size: .8em;color: black;opacity: .7;margin-bottom: 0;">ANUNCIO</p></div>';
	        	} $rt.='
	        	
	            <h4 class="bold ellipsis-break">'.$cargo.'</h4>';

	            if ($parseFrom != "directNoSeller"){ $rt.='
		            <h5 class="bold marg-0">'.profileShowName($vendorInf, null, $idEmpleador).'</h5>
		            <p style="margin-bottom: 14px;"><a class="white-font bold-hover" href="/profile/?id='.encode($idEmpleador).'" target="_blank">Ver perfil '.$contLabel.'</a></p>';
	        	} $rt.='
	            <center>
	                <!--<img src="'.$assetsLink.'images/star.svg" class="compact-fa">
	                5.0

	                &nbsp;&nbsp;-->';

	                if ($infoo['salario'] > 0){ $rt.='
		                <img src="'.$assetsLink.'images/money-bill-wave-white.svg"  class="compact-fa">
		                '.job($infoo, "salarioGral").'

		                &nbsp;&nbsp;';
	                } $rt.='

	                <img src="'.$assetsLink.'images/file-contract.svg"  class="compact-fa">
	                '.job($infoo, "tipoContrato").'
	            </center>
	        </div>
	        <a href="'.$workPubLink.encode($workId).'" '.$blank.' style="font-size: 1.1em; border-bottom-left-radius: 5px; border-bottom-right-radius: 5px;" class="button secondary w-100p bold-hover marg-0">VER MÁS DETALLES</a>
	    </div>';

	    return $rt;
	}

	function adJobParser($jobId, $blank, $itemSize, $sliderConf){
        global $alienBD; $tid=mysqli_real_escape_string($alienBD, htmlspecialchars($jobId));
        $w=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT empleador, cargo, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato FROM trabajos WHERE tid='$tid' AND estado=1"));

        if ($blank == true){ $w['blank']=true; } $w['promocionado']=true;
        return jobParser($w, "direct", $tid, $itemSize, $sliderConf);
	}
?>