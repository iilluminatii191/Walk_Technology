<?php
if (isset($_GET['f']) XOR isset($internal_f)){
    $extract_get = 0; $extract_post = 0; $extract_order="core";
    $modulo[1]="security"; $modulo[2]="zonas"; $modulo[3]="dinero"; $modulo[4]="forms"; $modulo[5]="accounts";
    $modulo[6]="profiles"; $modulo[7]="sell-items"; $modulo[8]="dates"; $modulo[9]="address";
    require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

	if (isset($_GET['f'])){ $f=decode($_GET['f']); } else{ $f=$internal_f; }
	$catId = mysqli_real_escape_string($alienBD, htmlspecialchars($f));

	if (!isset($_POST['seller'])){
		#CONSULTAS
			$whereArg=null;
			if (!isset($_GET['d'])){ //d es para mostrar todas las ofertas (al oprimir btn).
				$thisZoneId=getActualZoneId(); $lookupIn=null;

				if ($thisZoneId != null) {
					$hijos=getZoneChildren($thisZoneId);
					if ($hijos != null){ $c=0;
						foreach ($hijos as $key => $name){
							if ($c > 0){ $lookupIn.=", "; } $c++;
							$lookupIn.=$key; $zonas[$key]=$name;
						}
					} else{ $lookupIn=$thisZoneId; } //si no hay hijos es solo lo de esta zona (y el 0 de todo chile)
					$lookupIn.=", 0"; //para que se incluyan también las ofertas declaradas en TODO CHILE

					$whereArg=" AND stock_loc IN (".$lookupIn.")";
				} else{
					$whereArg=null; //si el zone id=null mostrar TODAS LAS OFERTAS (para evitar confusión)
				}
			} //por defecto debe mostrarse lo disponible (o que cubra) EN LA ZONA DEL CLIENTE

			$get=mysqli_query($alienBD, "SELECT t_id, seller_id, stock_loc, loc_type, adr_id, price_configs, facturable, walk_del FROM sv_plantillas WHERE categoria='$catId' AND estado=1$whereArg");

		#EJECUCIÓN
		if (isset($_GET['m'])){ echo'<div class="sombra-verde w-100p centr-centro-pag" style="height: 22px; opacity: 0.45; margin-bottom:17px;"><center><div style="background: #00ffb8; opacity; .19; clip-path: polygon(50% 100%, 0 0, 100% 0); height: 22px; width: 33px;"></div></center></div>'; }

		echo'<div id="god">';
		if (mysqli_num_rows($get)){ echo'<h3 class="bold">SELECCIONA TU PROVEEDOR</h3>'; }

		echo'<form action="check-in.php?f='.encode($f).'" method="post" id="selOpts">
		<div class="grid-x" id="sellerList">'; $c=0;
		while ($stock=mysqli_fetch_assoc($get)){ $c++;
			$price_configs = json_decode($stock['price_configs'], true, 512, JSON_BIGINT_AS_STRING);

		    $profNo = $stock['seller_id'];
		    if (!isset($profiles[$profNo])){
		    	$base=getProfileInfo($profNo, 1);
		    	$profiles[$profNo]['name'] = profileShowName($base, null, $profNo);
		    	$profiles[$profNo]['foto'] = profileImg($base);
		    	$profiles[$profNo]['tipo'] = $base['tipo'];
		    } echo'

		    <div class="large-6 small-12 selector-card" style="padding: 13px;">
			    <input type="radio" name="seller" id="sellerId'.encode($stock['t_id']).'" value="'.encode($stock['t_id']).'" onclick=\'$("#selOpts").submit();\'>
			    <label for="sellerId'.encode($stock['t_id']).'" class="thisIs-Content white-font w-100p" style="border-radius: 10px;">
			        <div class="grid-x" style="padding: 7px 0 !important;">
			            <div class="large-2 small-3 centr-centro-pag">
			                <img src="'.$profiles[$profNo]['foto'].'" style="max-height: 56px;">
			            </div>
			            <div class="large-6 small-9" style="padding-left: 9px;">
			                <h5 class="bold marg-0" style="margin-top: 3px !important;margin-bottom: -3px !important;line-height: 19px;">'.cortar_string($profiles[$profNo]['name'], 27).' '; if ($profiles[$profNo]['tipo'] == 1){ echo'<img src="'.$assetsLink.'images/briefcase.svg" class="compact-fa">&nbsp;'; } echo'<a href="/profile/?id='.encode($profNo).'" target="blank_" class="white-font wf-hover cursiva" style="font-size: .9em; font-weight: normal;">[Ver perfil]</a></h5>
			                <div style="font-size: .82em;line-height: 16px;margin-top: 6px;margin-bottom: 3px;">';
			                	echo'<img src="'.$assetsLink.'images/check-circle.svg" class="compact-fa"> Disponible ahora<br>';
			                	//echo'<img src="'.$assetsLink.'images/times-circle-white.svg" class="compact-fa"> Fuera de línea<br>';
			                	//echo'<img src="'.$assetsLink.'images/clock-white.svg" class="compact-fa"> Disponible en otro horario<br>';

			                	$zCache=$stock['stock_loc'];
			                	if (!isset($zonas[$zCache])){ $zonas[$zCache]=getZoneNameById($zCache); }
			                	echo'<img src="'.$assetsLink.'images/map-marker-alt.svg" class="compact-fa"> Disponible en '.$zonas[$zCache].'.<br>
			                </div>
			            </div>
			            <div class="large-4 small-12 centr-centro-pag">
			                <div class="grid-x w-100p">
			                    <div class="large-12 small-6 center bold h5 marg-0" style="line-height: 19px;">';
			                    	if ($price_configs[0]['ct'] == 1){ //tarifa plana
			                    		echo'$'.number_format($price_configs[1]['pv'], 0, ',', '.');
			                    		if (!empty($price_configs[1]['pc'])){
			                    			//echo '<span style="font-family: Titillium-Light !important; font-size: .7em !important; display: block !important; font-weight: 100 !important;">'.cortar_string($price_configs[1]['pc'], 10).'</span>';
			                    		}
			                    	} elseif ($price_configs[0]['ct'] == 2){ //tarifa dinámica
			                    		echo 'Calcular Precio';
			                    	} elseif ($price_configs[0]['ct'] == 0){ //tarifa manual
			                    		echo 'Solicitar Cotización';
			                    	} echo'
			                    </div>
			                    <div class="large-12 small-6 centr-centro-pag">
			                    	<div style="font-size:0.9em; margin-top: 5px; line-height: 19px;">';
			                    		if ($stock['facturable'] == true){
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
		}
		echo'</div></form></div>';

		if ($c == 0 && !isset($_GET['d'])){ echo'
			<br><br><div id="stp1" class="w-100p">
				<center>
					<h2 style="font-family: Titillium-Bold;">No tenemos ofertas disponibles en tu zona 😢.</h2>
					<a onclick="offersMode(1, null)" class="button secondary bold" style="padding:13px 50px; font-size: 1.3em; font-family: Titillium-Bold !important; border-radius: 30px;">MOSTRAR TODAS LAS OFERTAS</a>
				</center>
			</div>';
		} elseif ($c == 0 && isset($_GET['d'])){ echo'
			<br><br><center class="w-100p">
				<h2 style="font-family: Titillium-Bold;">😨... Peor aún, ¡no tenemos ofertas en TODO CHILE!</h2>
				<h4>Puedes ofrecer este servicio (oportunidad de NEGOCIO 🤑💰💸), o seguir gastando tu dinero.<br><b style="font-family: Titillium-Bold;">Tú decides</b>...</h4>
				<div class="grid-x grid-padding-x w-80p mob-w-100p" style="margin-top: 40px;">
	                <div class="large-6 small-12 cell"><a onclick="history.back(-1)" class="button primary w-100p" style="font-size: 1.3em; border-radius: 15px;">VOLVER ATRÁS (😒)</a></div>
	                <div class="large-6 small-12 cell"><a href="/account/dashboard/network/"class="button secondary w-100p bg-pan-right bg-gradient-hor white-font" style="font-family: Titillium-Bold; font-size: 1.3em; border-radius: 15px;">OFRECER ESTE SERVICIO (😄)</a></div>
	            </div>
			</center>';
		} else{
			if (!isset($_GET['d']) && $whereArg != null){ echo'
				<div id="stp1"><div class="centr-centro-pag" style="justify-content: flex-end !important; margin-top: 26px;">
					<a onclick="offersMode(1, null)" class="button secondary bold" style="padding: 9px 19px;font-size: 1.25em;font-family: Titillium-Bold !important; border-radius: 13px;">MOSTRAR TODAS LAS OFERTAS</a>
				</div></div>';
			} ?>
			<script>
                $('#selOpts').submit(function (ev) {
                    $.ajax({
                      type: $('#selOpts').attr('method'), 
                      url: $('#selOpts').attr('action'),
                      data: $('#selOpts').serialize(),
                      beforeSend: function () {
                      	  document.getElementById("p3").style.display="block";
                          window.location.hash = '#p3';
                          $("#p3").html("<div style='margin-top: 40px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Cargando...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(espera un momento</em> 😬<em>)</em></h3></div></div>"); //alert('wait...');
                      },
                      success: function (data){
                          window.location.hash = '#p3';
                          $("#p3").html(data);
                      },
                      error: function (data){
                          window.location.hash = '#p3';
                          $("#p3").html("<div style='margin-top: 40px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
                      }
                    });
                    ev.preventDefault();
                });

                function getOndemandSellers(requestId){
                    $.ajax({
                      type: 'POST', 
                      url: 'ondemandCheck.php',
                      data: '{ request : '+requestId+' }',
                      beforeSend: function () {
                      	  document.getElementById("p3").style.display="block";
                          window.location.hash = '#p3';
                          $("#p3").html("<div style='margin-top: 40px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Obteniendo Ofertas 📳...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(ten paciencia</em> 😬<em>)</em></h3></div></div>"); //alert('wait...');
                      },
                      success: function (data){
                          window.location.hash = '#p3';
                          $("#p3").html(data);
                      },
                      error: function (data){
                          window.location.hash = '#p3';
                          $("#p3").html("<div style='margin-top: 40px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
                      }
                    });
                }

                function newOndemand(svId){

                }
            </script><?php
		}

		if (!isset($_GET['d'])){ ?>
			<script>
	            function offersMode(mode, data){
	            	if (mode == 1) { //muestra todas las ofertas disponibles
		                $.ajax({
		                  type: 'POST', 
		                  url: 'check-in.php?f=<?=encode($f)?>&d=full',
		                  data: null,
		                  beforeSend: function () {
		                  	  document.getElementById("stp1").innerHTML="<div style='margin-top: 40px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Cargando...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(espera un momento</em> 😬<em>)</em></h3></div></div>";
		                  	  document.getElementById("p3").innerHTML="";
		                  },
		                  success: function (data){
		                  	  document.getElementById("stp1").innerHTML="";
		                      $("#god").html(data);
		                  },
		                  error: function (data){
		                  	  document.getElementById("stp1").innerHTML="<div style='margin-top: 40px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>";
		                  }
		                });
	            	} else if (mode == 2) {
	            		//crea la query en el ondemandSubmit.php
	            		//el archivo solicitado devolverá un código ajax que se cargará en bucle
	            		//ese bucle consultará cada 5 segundos el número de solicitud de búsqueda de proveedor que ofreció un precio
	            		//setInterval(getOndemandSellers(), 5000); //cada 5segs. (tiempo en milisegundos)
		                $.ajax({
		                  type: 'POST', 
		                  url: 'ondemandSubmit.php',
		                  data: '{ request : '+requestId+' }',
		                  beforeSend: function () {
		                      $("#selOpts").html("<div style='margin-top: 40px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Creando solicitud 📲...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(esto puede tardar unos instantes)</em></h3></div></div>"); //alert('wait...');
		                  },
		                  success: function (data){
		                      $("#sellerList").html(data);
		                  },
		                  error: function (data){
		                      $("#selOpts").html("<div style='margin-top: 40px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
		                  }
		                });

	            	}
	            }
	        </script><?php

			echo'</div><div id="p3" style="background: rgb(0 161 255 / 20%);"></div>'; //el div que se cierra es del medium-container
		}
	} elseif (isset($_POST['seller'])){
		$svid=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_POST['seller'])));

		$offer=mysqli_query($alienBD, "SELECT seller_id, stock_loc, loc_type, adr_id, estructura, disponibilidad, requisitos, price_configs, shipping_configs, photos, agenda, msg_plantilla, facturable, walk_del FROM sv_plantillas WHERE t_id='$svid' AND estado=1");
		if (mysqli_num_rows($offer)){
			$data = mysqli_fetch_assoc($offer); $sellerDat = getProfileInfo($data['seller_id'], 1);
    		$catInfo=mysqli_fetch_assoc(mysqli_query($alienBD,"SELECT estado, tipo FROM categorias WHERE cid='$catId'"));

    		//$form_base = json_decode($catInfo['form_base'], true, 512, JSON_BIGINT_AS_STRING);
    		$form_seller = json_decode($data['estructura'], true, 512, JSON_BIGINT_AS_STRING);

    		$price_configs = json_decode($data['price_configs'], true, 512, JSON_BIGINT_AS_STRING);
    		$agenda = json_decode($data['agenda'], true, 512, JSON_BIGINT_AS_STRING);

    		$sellerName=profileShowName($sellerDat, null, $data['seller_id']);

			echo'<div class="sombra-verde w-100p centr-centro-pag" style="height: 22px; opacity: 0.45; margin-bottom:17px;"><center><div style="background: #00ffb8; opacity; .19; clip-path: polygon(50% 100%, 0 0, 100% 0); height: 22px; width: 33px;"></div></center></div>
			<div style="padding: 18px; padding-bottom: 0;">
				<h3 class="bold marg-0">¡YA CASI TERMINAS!</h3>
				<h4>Revisa lo siguiente para finalizar...</h4>
			</div>';

			$imagenes = json_decode($data['photos'], true, 512, JSON_BIGINT_AS_STRING);
			$requisitos = json_decode($data['requisitos'], true, 512, JSON_BIGINT_AS_STRING);
			if (!empty($imagenes) OR !empty($data["msg_plantilla"]) OR !empty($requisitos)){
				if (!empty($imagenes) && (!empty($data["msg_plantilla"]) OR !empty($requisitos))){
					$msgSize="large-4"; $imgSize="large-8";
				} elseif ((!empty($data["msg_plantilla"]) OR !empty($requisitos)) && empty($data["msg_plantilla"])){
					$msgSize="invisible"; $imgSize="large-12";
				} else{
					$msgSize="large-12"; $imgSize="invisible";
				} echo'
				<div class="grid-x" style="font-family: Titillium-Bold; font-size: 1.39em; margin: 0 2%; border-radius: 23px; background: rgba(0, 255, 184, .4); opacity: .9; padding: 5px 20px;">
				    <div class="'.$msgSize.' small-12">
				    	Nota del vendedor<hr class="marg-0">
					    <span style="font-family: Titillium-Light; display: block; font-size: .93em; margin-top: 6px; line-height: 26px; margin-bottom: 9px;">'.nl2br(strip_tags(htmlspecialchars_decode($data["msg_plantilla"]), "<b><u><em><strike>")).'</span>';

					    if (!empty($requisitos)){ echo'
					    	Requisitos<hr class="marg-0"><ul class="check-list" style="font-family: Titillium-Light; font-size: .93em; line-height: 26px; margin-bottom: 9px;">';
					    	foreach ($requisitos as $key => $req){
					    		if (!empty($req)){ echo'<li>'.$req.'</li>'; }
					    	} echo'
					    	</ul>';
					    } echo'
					</div>
				    <div class="'.$imgSize.' small-12">Imágenes referenciales<hr class="marg-0">';
						if (!empty($imagenes)){ $c=null; echo'
						    <a href="#modal1">
						        <div class="thumbs" style="max-height: 200px;">';
						            foreach ($imagenes as $key => $array) {
						                if ($imagenes[$key]['st'] == 1){
						                    echo '<img style="height: 186px;" src="'.$svImg_dir.$imagenes[$key]['img'].'">';
						                    $c+=1; $imgPack[$c] = $imagenes[$key]['img'];
						                }
						            } echo'
						        </div>
						    </a>';
						    echo"<script>document.getElementById('imageZone').innerHTML='".imgModalPrinter(@$imgPack, 3, $c)."';</script>";
						} echo'
				    </div>
				</div>';
			} echo'

			<form action="/transac-flow/add2cart.php" method="post" enctype="multipart/form-data" id="lastForm" onkeypress="return pulsar(event)" style="padding: 23px;">'; $stpNum=0; //!empty($agenda) || 
				if (!empty($form_seller) || $catInfo['tipo'] == 4){ $stpNum++; echo'
					<span class="marg-0" style="font-family: Titillium-Bold; font-size: 1.93em;">'.$stpNum.'. Completa lo siguiente</span>
					<h5 class="cursiva">Los espacios que tengan un * (asterísco) debes responderlos obligatoriamente.</h5>
					<div class="grid-x" style="margin-bottom: 39px !important;">';
						//if (!empty($form_base)){ formParser($form_base, "baseOpts"); }
						if (!empty($form_seller)){ formParser($form_seller, "sellerOpts"); }
						//if (!empty($agenda)){ unset($agenda[0]); formParser($agenda, "agenda"); }
						if ($catInfo['tipo'] == 4){ //Producto a medida
							echo'<div class="large-4 medium-6 small-12 pgvh-separator usecheckbox">
							        <p class="marg-0 pg-var-holder" style="line-height: 24px;">Cantidad
								        <a class="tipDoor" style="font-size: 0.89em !important;">
						                    <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 23px; margin-top: -6px;"> <em class="white-font wf-hover">[Leer Info]</em>
						                    <span class="dark-font tipContent"><b>Las cantidades no deben tener punto (.) ni coma (,) si son números enteros</b> <em>(1, 2, 3, etc.)</em>. Si la cantidad es decimal, puedes usar punto o coma.</span>
						                </a>
							        </p>
							        <hr class="marg-0 pgvh-var"><div class="pgvhi-var">
							        <input class="mgb13" name="cantidad" type="number" placeholder="Escribe aquí" value="1" required>
							    </div></div>';
						} echo'
					</div>'; $gotForm=true;
				}

				if (!empty($agenda)){ $stpNum++;
					if (@$agenda[1]['rf'] == 0){ $no="no "; $rq=null; } else{ $no=null; $rq="required"; } echo'
					<span class="marg-0" style="font-family: Titillium-Bold; font-size: 1.93em;">'.$stpNum.'. Elige una hora</span>
					<h5 class="cursiva">Agendar <b><u>'.$no.'es obligatorio</u></b>.</h5>
					<div class="grid-x" style="margin-bottom: 39px !important;">
						<div class="small-12 pgvh-separator usecheckbox" style="padding-left: 1.3%;padding-top: 1%;background: linear-gradient(45deg, #0ba8ff91, transparent);border-radius: 6px;padding-bottom: 1%;">
							<p class="marg-0 pg-var-holder" style="line-height: 24px;">Horas disponibles</p>
							<hr class="marg-0 pgvh-var">
							<div class="pgvhi-var">';

							$act=strtotime(date("Y-m-d", time())); $horaActual=strtotime(date("H:i", time()));
							if (!empty(@$agenda[0])){
								foreach ($agenda[0] as $key => $ctt){
									if (isset($ctt['ret'])){ //si la hora está retenida... (las horas se retienen cuando alguien va a hacer el pago)
										if ($ctt['ret'] == 0){ //retención objetable (cuando el pago se inició pero no se ha recibido respuesta)
											//Si la retención fue hace más de 1 hora, debe ser ignorada y desretenida
											if ($act > strtotime(date("H:i", strtotime($ctt['retDt']."+ 1 hours")))){
												//eliminar retención ya que ha transcurrido demasiado rato
													if (!isset($updatedAgenda)){ $updatedAgenda=$agenda; }
													unset($updatedAgenda[0][$key]['ret']);
													unset($updatedAgenda[0][$key]['retDt']);
													unset($updatedAgenda[0][$key]['retBy']);

													$toUploadAgenda=mysqli_real_escape_string($alienBD, json_encode($updatedAgenda));
													mysqli_query($alienBD, "UPDATE agenda='$toUploadAgenda' FROM sv_plantillas WHERE t_id='$svid'");

												//continuar el chequeo de las horas
													continue;
											}
										} elseif ($ctt['ret'] == 1){ continue; } //retención no objetable (pago en verificación)
										elseif ($ctt['ret'] == 2){ continue; } //hora agendada (pagada). se conserva el registro por si antes de llegar al día agendado, se genera una reversa del agendamiento
									}

									if ($act == strtotime($ctt['dia'])){ 
										$fecha="Hoy";
										
										//dar tolerancia de 1 hora
										$thisHoraEn15Min=strtotime(date("H:i", strtotime($ctt['hora']."+ 15 minutes")));
										if ($horaActual > $thisHoraEn15Min){ continue; }
										else{ $fecha.=" (hora vencida)"; }
									}
									elseif ($act > strtotime($ctt['dia'])){ continue; }
									else{ $fecha=date("d/m/Y", strtotime($ctt['dia'])); } $agOk=true;
									if ($ctt['valor'] > 0){ $precio=" (+$".number_format($ctt['valor'], 0, ',', '.').")"; } else{ $precio=null; } echo'
									
									<input type="radio" name="agenda" id="agOpt'.$key.'" value="'.$key.'" '.$rq.'>
									<label for="agOpt'.$key.'" class="w-100p" style="/*line-height: 27px;*/">'.$fecha.' a las '.$ctt['hora'].'hrs.'.$precio.'</label>';
								}
							}
							if (!isset($agOk)){ echo'<p class="w-100p marg-0 bold" style="font-size: 1.17em;">Aún no tienen horas disponibles 😭</p>'; } echo'
							</div>
						</div>
					</div>';
				}

				//!isset($quoteBtn)
				$modals=json_decode($data['disponibilidad'], true, 512, JSON_BIGINT_AS_STRING);
				if (!empty($modals)){
					if (session_logged($_COOKIE['walker_session'])){ $logged=true; }

					if ($catInfo['tipo'] == 4){ //Producto a medida
						$modCump="Entrega y ";
						$glosaCump="Selecciona cómo quieres que te entreguen o cumplan con la entrega del producto."; //Si el vendedor no ofrece servicio delivery, o si quieres utilizar Walk Delivery en vez del servicio del vendedor, <b>selecciona un repartidor</b>:
					} else{ $glosaCump="Selecciona cómo quieres que el vendedor cumpla con el servicio."; }

					$stpNum++; echo'
					<span class="marg-0" style="font-family: Titillium-Bold; font-size: 1.93em;">'.$stpNum.'. '.@$modCump.'Cumplimiento</span>
					<h5 class="cursiva">'.$glosaCump.'</h5>
					<div class="grid-x grid-padding-x" style="margin-bottom: 39px !important;">
						<div class="large-8 medium-7 small-12" id="f_block">';
							$subtle=true; require "fulfillmentBlock.php"; echo'
						</div><script>var fulfillmentIs = true;</script>
						<div class="large-4 medium-5 small-12 cell centr-centro-pag center">
							<span style="font-size: 1.56rem;letter-spacing: .03em;" class="marg-0" id="shippingVal">Selecciona un medio para el cumplimiento del servicio.</span>
						</div>';
						if (!isset($gotDelWays)){
							if (isset($logged)){ $cosa="dirección"; } else{ $cosa="zona"; }
							echo'<div class="small-12"><h4 class="center" style="font-family: Titillium-Bold; background-color: darkblue; border-radius: 50px; padding: 15px; line-height: 26px;">Ahora mismo no hay medios con despacho a domicilio para la '.$cosa.' seleccionada 😥.</h4></div>';
						} echo'
					</div>';
				}

				$stpNum++; $lstDisp=null;
				if ($price_configs[0]['ct'] == 0){ //tarifa manual
					if (isset($gotForm)){ $st=" según la información que ingreses"; } else{ $st=null; }
					echo'<span class="marg-0" style="font-family: Titillium-Bold; font-size: 1.93em;">'.$stpNum.'. Sobre el precio</span>
					<h4><b><u>El vendedor calculará manualmente el precio</u></b> del servicio'.$st.'.<br>La cotización la enviaremos a tu correo electrónico cuando el vendedor responda.</h4>

					<center><button type="button" onclick=\'finish("quotation")\' class="button secondary w-80p mob-w-100p bg-pan-right bg-gradient-hor white-font" style="font-size: 1.19em; font-family: Titillium-Bold; margin: 10px !important;">SOLICITAR COTIZACIÓN 📨</button></center>'; //$quoteBtn=true;
				} else{ echo'
					<span class="marg-0" style="font-family: Titillium-Bold; font-size: 1.93em;">'.$stpNum.'. Confirma el precio</span>';

					if ($price_configs[0]['ct'] == 1){ //tarifa plana
				    	echo'<span style="font-size: 1.6em; display: block !important;" id="svPrResult">$'.number_format($price_configs[1]['pv'], 0, ',', '.').'</span>
				    	<span class="cursiva" style="font-size: 1.2em !important; display: block !important;">'.@$price_configs[1]['pc'].'</span>';
				    } elseif ($price_configs[0]['ct'] == 2 && isset($gotForm)){ //tarifa dinámica
				    	echo'<h5 class="cursiva">Una vez que completes el formulario, oprime el siguiente botón para que calcular el precio del servicio.</h5>
				    	<div class="grid-x grid-padding-x">
				    		<div class="large-4 small-12 centr-centro-pag">
				    			<a onclick=\'$("#lastForm").submit();\' class="button primary w-100p marg-0" style="font-family: Titillium-Bold; padding: 13px 17px; border-radius: 27px; font-size: 1.3em; border: 2px solid #fefa !important;">CALCULAR PRECIO 🧮</a>
				    		</div>
				    		<div class="large-8 small-12 cell" id="calcResult"></div>
				    	</div>'; //📠
				    	$lstDisp="display: none !important;"; $calcScript=true;
				    } else{
				    	echo"<h4 class='marg-0' style='font-family: Titillium-Bold;'>😨 Ha ocurrido un error al obtener el precio... (😱).</h4>
				    	<h5>Intenta reiniciar la página. Si el error persiste, contáctanos para solucionar el problema. (Si necesitas este servicio de forma urgente, selecciona otro proveedor, o bien, puedes <a href='/profile/?id=".encode($data['seller_id'])."' class='white-font bold wf-hover'><u>tomar contacto</u></a> con este)</h5>"; ?>
				    	<script>document.getElementById("shoppingBtns").setAttribute("style", "display: none;");</script><?php
				    }
				    echo"<br><br>";
				}

				$stpNum++; echo'<div style="'.$lstDisp.'" id="shoppingBtns">
						<span class="marg-0" style="font-family: Titillium-Bold; font-size: 1.93em;"">'.$stpNum.'. ¡Y listo! <em style="font-family: Titillium-Light !important;">(selecciona como continuar)</em></span>
						<div id="submitBtns">
				            <div class="grid-x grid-padding-x">
				            	<div class="large-6 small-12 cell">
				            		<button type="button" onclick=\'finish("now")\' class="button secondary w-100p bg-pan-right bg-gradient-hor white-font" style="font-size: 1.06em; font-family: Titillium-Bold;">PROCEDER AL PAGO 💳</button>
				            	</div>
				            	<div class="large-6 small-12 cell">
				            		<button type="button" onclick=\'finish("cart")\' class="button secondary w-100p" style="font-size: 1.06em;">AGREGAR AL CARRO 🛒</button>
				            	</div>
				            </div>
						</div>
						<div id="msg"></div>
					</div>
					<input name="faro" value="'.urlencode(base64_encode("barco")).'" type="hidden" required>';echo'

				<input type="hidden" name="seller" value="'.urlencode($_POST['seller']).'">
				<input type="hidden" name="shippingMethod" id="shippingMethod">
				<input type="hidden" name="shippingId" id="shippingId">
				<input type="hidden" name="deltype" id="deltype" value="0">
				<input type="hidden" name="delid" id="delid" value="'.@$thisZid.'">
				<input type="hidden" id="shippingPrice">
				<input type="hidden" id="agPrice" value="0">
            </form>'; //<input type="hidden" name="seller" value="'.encode($data['seller_id']).'">
            if (isset($calcScript)){ ?>
            <script>
            	<?php require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/disableSubmitWithEnter.js"; ?>

                $('#lastForm').submit(function (ev) {
                	//var formData = new FormData(document.getElementById("lastForm"));
                    $.ajax({
                      type: "POST", 
                      url: "check-price.php",
                      data: $('#lastForm').serialize(), //formData,
		              //cache: false, //f
		              //contentType: false, //f
		              //processData: false, //f
                      beforeSend: function (){
                          $("#calcResult").html("<div style='margin-top: 40px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Calculando 🤑...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(espera un momento)</em></h3></div></div>");
                      },
                      success: function (data){ $("#calcResult").html(data); },
                      error: function (data){
                          $("#calcResult").html("<div style='margin-top: 40px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
                      }
                    });
                    ev.preventDefault();
                });
            </script><?php } ?>
            <script>
            	function finish(met){
            		if (met == "now"){
            			var method='<input type="hidden" name="method" value="now">';
            		} else if (met == "quotation"){
            			var method='<input type="hidden" name="method" value="quotation">';
            		} else{
            			var method='<input type="hidden" name="method" value="cart">';
            		}

            		if (fulfillmentIs == true) {
            			var smith=document.getElementById("shippingMethod").value;
            			if (smith == null || smith == undefined || smith == "") {
            				var pineapple = false;
            				alert("Debes seleccionar un medio de cumplimiento/envío para continuar.");
            			} else{ var pineapple = true; }
            		} else{ var pineapple = true; }

            		if (pineapple == true) {
	            		document.getElementById('lastForm').setAttribute("id", "banana");
	            		document.getElementById('msg').innerHTML="<div style='margin-top: 40px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Cargando ⏳...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(espera y NO CIERRES LA VENTANA)</em></h3></div></div>"+method;
	            		document.getElementById('banana').submit();
            		}
            	}
            	</script><?php
		} else{ echo"<div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3>La oferta parece no estar disponible</h3></div>
			<div class='centr-centro-pag' style='margin-top: -13px;'><h4 class='marg-0 cursiva'>(Elige otra oferta)</h4></div>"; }
	} else{
		echo "<h4><b>Ha ocurrido un error 😕.</b></h4><h5>Intenta otra vez reiniciando la página.</h5>";
	}
} else{
	echo "<h4><b>Ha ocurrido un error 😕.</b></h4><h5>Intenta reiniciar la página.</h5>";
} ?>