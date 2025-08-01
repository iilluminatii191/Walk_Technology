<?php
$section = "signup";

#Carga inicial de los Módulos y el Núcleo
    $extract_get = 0; $extract_post = 1; $extract_order="core";
	$modulo[1] = "analytics"; $modulo[2] = "security"; $modulo[3] = "accounts"; $modulo[4] = "paises";
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

#Análisis de Datos
	#Evaluación de Riesgos del "Paso 1"
	if (empty($_GET)) { if (session_loggedv2()){ header("Location: /dashboard/"); } }
	$walker=@$_GET['walker'];
	if (isset($walker) && empty($_POST)) {
		if (validar_email($walker) == true) {
			$step1 = true;
		} else{
			$fail = true;
			$error = "Correo electrónico inválido";
		}
	} elseif (!isset($walker)) {
		$fail = true;
	}
	if ((@$_GET['success'] == 7 && $_GET['business_ok'] == 1)){
		if (isset($fail)){ unset($fail); }
	}

	#Filtros
		if (!empty($_POST)) {
			if (isset($work)) { //Paso 2 ha sido enviado

				if ($work == "post" && !is_null($pass) && !is_null($pass_verify) && !is_null($plan) && !is_null($walker_email) && !is_null($nombre) && !is_null($useUI) && !is_null($accType)) {

					if ($pass == $pass_verify && validar_email($walker_email) == true) { //si la contraseña es igual y el correo tiene el formato válido...
						$_POST=null; //los datos enviados por post quedan en blanco (para que el registro de eventos no guarde la contraseña)

						if (is_null(walkerSearchMail($walker_email, false))) { //y el correo no está registrado...
							#1.- Reinterpretación de datos
								$clave = password_hash($pass, PASSWORD_DEFAULT);

								if ($idMethod == "run") {
									$idMethod = 0;
								} elseif ($idMethod == "passport") {
									$idMethod = 2;
								} elseif ($idMethod == "na") {
									$idMethod = 3;
								}

							#2.- Desinfección de Variables
								$correo = htmlspecialchars(mb_strtolower($walker_email));
								$plan = htmlspecialchars($plan);
								$nombre = htmlspecialchars($nombre);
								$useUI = htmlspecialchars($useUI);
								if (!is_null($idMethod)) { $idMethod = htmlspecialchars($idMethod); }
								if (!is_null($idData)) { $idData = htmlspecialchars($idData); }
								if (!is_null($pais) && $pais != 0) { $pais = htmlspecialchars($pais); }

								$correo = mysqli_real_escape_string($accBD, $correo);
								$plan = mysqli_real_escape_string($accBD, $plan);
								$nombre = mysqli_real_escape_string($accBD, $nombre);
								$useUI = mysqli_real_escape_string($accBD, $useUI);
								if (!is_null($idMethod)) { $idMethod = mysqli_real_escape_string($accBD, $idMethod); }
								if (!is_null($idData)) { $idData = mysqli_real_escape_string($accBD, $idData); }
								if (!is_null($pais) && $pais != 0) { $pais = mysqli_real_escape_string($accBD, $pais); }

							#3.- Subida a la Base de Datos e Inicio de Sesión
								$dats=array(); $dats['nm']=$nombre; $dats['co']=$pais;
								$dats=mysqli_real_escape_string($accBD, json_encode($dats));

								if (mysqli_query($accBD, "INSERT INTO accounts (email, pass, tipo, fecha_incorp, id_data, id_type, dats, pref_uso) VALUES ('$correo', '$clave', '0', '$fecha_actual', '$idData', '$idMethod', '$dats', '$useUI')")) {

									$acc_id = mysqli_insert_id($accBD); //número de cuenta

									//Registro de Datos Adicionales
										//mysqli_query($accBD, "INSERT INTO acc_persona (acid, nombres, nacion_origen) VALUES ('$acc_id', '$nombre', '$pais')");

									//Creación de la solicitud de inicio de sesión
										$login_id = login_reg(1, $correo, $acc_id); //número de inicio de sesión
									
									//Intento de iniciar sesión
										$login = login_reg(2, $login_id, $acc_id);

									//Bloque de redirección
										$punch_bus_link = null;
										if (isset($_GET['redir_to'])) {
											$punch_bus_link = "&redir_to=".urlencode($_GET['redir_to']);
										}

									//Ejecución de Resultados
										if ($accType == 1) {
											header('Location: business/?mn'.$punch_bus_link);
										} elseif ($login == true) {
											$success = true;
										} else{
											$fail = true;
										}

									#Envío de información de sección al header para evitar redireccionamiento
										$section = "signup-end-message";

								} else{
									$fail = true;
								}
						} else{
							$section = "signup-end-message";
							$existingAccount = true;
						}

					} else{
						$error = "Las contraseñas no coinciden, intenta nuevamente";
					}

				} else{
					$fail = true;
				}

			} elseif ($dejarenblanco == '' && $nocambiar == 'http://') { //Paso 1 se ha enviado
				if (!is_null($nombre) && !is_null($useUI) && !is_null($accType) && !is_null($walker_email)) {
					$step2 = true;

					$nombre = $nombre; $useUI = $useUI; $accType = $accType;
					$walker_email = $walker_email;
				} else{
					$error = "Debes completar toda la información solicitada para continuar.";
				}
			} else{ ip2blacklist($ip); }
		}

#Evitando redirección al volver del signup de la empresa
	if (isset($_GET['success']) && isset($_GET['business_ok'])) {
		if ($_GET['success'] == 7 && $_GET['business_ok'] == 1) {
			$section = "signup-em-f-bus"; //signup-end-message-from-business
			$success=true; $business_ok=true;
		}
	}

#Generación de los Elementos GUI
	$title = "Crear una Cuenta";
    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';
?>

<body class="mix9-bg">
	<!-- STARTING BREADCRUMB -->
		<div class="breadcrumb desktop-only">
            Estás en: &nbsp; <a href="/" class="white-font wf-hover bold">INICIO</a> &nbsp; >  &nbsp; CREAR UNA CUENTA
		</div>
	<!-- /end BREADCRUMB -->

	<div class="mobile-only"> <!--Mobile Margin -->
		<br>
	</div><?php
		if (!empty($success)) { echo'
            <div class="container lightdark-bg">
		        <label><h3 style="margin: 8px 0px 5px 0px;"><img src="'.$assetsLink.'images/check-circle.svg" style="height: 33px;"><b>&nbsp;¡LISTO!, AHORA ESTÁS REGISTRAD@</b></h3>
		            <h5>Ahora ya puedes iniciar sesión con tu correo electrónico <em>(si registraste también una empresa, deberás usar <b>TU correo electrónico</b> y NO EL DE LA EMPRESA)</em>.<!--<br><br>Para sacar el máximo provecho de Walk Technology <b>te recomendamos que verifiques tu cuenta</b> siguiendo las instrucciones que hemos enviado a tu correo electrónico 😉.--><br><br><em>(Oprime el botón que se encuentra a continuación para continuar).</em></h5>';
		        if (isset($_GET['redir_to'])) {
		        	echo'<a href="'.base64_decode($_GET['redir_to']).'" class="button secondary" style="font-size: 1.23em; margin-top: 19px;">CONTINUAR</a>';
		        } elseif(isset($business_ok)){
		        	echo'<a href="/account/dashboard/" class="button secondary" style="font-size: 1.23em; margin-top: 19px; display: inline-block;">IR A MI CUENTA PERSONAL</a>';
		        } else{
		            echo'<a href="/account/dashboard/" class="button secondary" style="font-size: 1.23em; margin-top: 19px;">IR A MI CUENTA</a>';
		        } echo'
		        </label>
	        </div>';
        } elseif (!empty($fail)) {
        	if (isset($_GET['redir_to'])){ $link2="?redir_to=".urlencode($_GET['redir_to']); } else{ $link2=null; } echo'
            <div class="container lightdark-bg">
	            <label><h3 style="margin: 8px 0px 5px 0px;"><img src="'.$assetsLink.'images/times-circle-white.svg" style="height: 33px;"><b>&nbsp;Ups!, por alguna razón nuestros sistemas han fallado</b></h3>
		            <h5>Por favor cierra el navegador e intenta todo nuevamente. Si el problema persiste, por favor <a href="/contacto/" class="white-font wf-hover bold">contáctanos</a>.</h5>
		            <a href="/account/'.$link2.'" class="button secondary" style="font-size: 1.11em; margin-top: 19px;">INTENTAR NUEVAMENTE</a>
		        </label>
	        </div>';
        } elseif (!empty($existingAccount)) {
        	if (isset($_GET['redir_to'])){ $link2="?redir_to=".urlencode($_GET['redir_to']); } else{ $link2=null; } echo'
            <div class="container lightdark-bg">
	            <label><h3 style="margin: 8px 0px 5px 0px;"><img src="'.$assetsLink.'images/times-circle-white.svg" style="height: 33px;"><b>&nbsp;Tu correo ya se encuentra registrado</b></h3>
		            <h5>Oprime el siguiente botón para iniciar sesión, si no recuerdas tu contraseña, oprime el botón "Olvidé mi contraseña" cuando se te pida escribir la contraseña.</h5>
		            <a href="/account/'.$link2.'" class="button secondary" style="font-size: 1.11em; margin-top: 19px;">INICIAR SESIÓN</a>
		        </label>
	        </div>';
        } elseif (isset($step2)) { echo'
		    <div class="container">
		        <h1>FINALIZA TU REGISTRO</h1>';
		        if (isset($error)){ echo'<div class="white-bg w-100p"><h4 class="error bold">'.$error.'</h4></div>'; } echo'
		        <div class="grid-x grid-padding-x">
		            <div class="large-8 medium-12 cell lightdark-bg" style="height: 100%;">
		                <h3 style="margin: 8px 0px 19px 0px;"><b>¡Ya casi terminas!</b><br>
		                <h4 class="invisible" style="margin: 0;"><em>(Los datos de tu empresa los completarás más adelante)</em></h4></h3>
		                
		                <form action="" method="post">
			                <label><h4 style="margin: 8px 0px 5px 0px;"><b>PASO 3:</b> Completa los siguientes datos</h4>
			                    <ul style="margin-bottom: 7px;"><li>Elige y escribe una contraseña (para inciar sesión)</li></ul>
			                    <input class="shadow" type="password" name="pass" placeholder="Contraseña" required>
			                    <input class="shadow" type="password" name="pass_verify" placeholder="Repite la Contraseña" required>
			                    
			                    <ul style="margin-bottom: 7px;">
			                        <li>
			                            Escribe tu Número de Identificación (opcional) 
			                            <a class="tipDoor">
			                                <img src="'.$assetsLink.'images/question-circle-white.svg">
			                                <span class="dark-font tipContent">El RUN/RUT es requerido para solicitar u ordenar determinados productos y servicios; además, puede ser útil para prevenir fraudes e iniciar sesión o recuperar tu cuenta. Puedes ingresarlo ahora, o bien, cuando la situación lo requiera.</span>
			                            </a>
			                        </li>
			                    </ul>
			                    <div class="shadow" style="margin: 0 7px 0 7px;">
			                        <input type="radio" id="iM1" name="idMethod" value="run" checked>
			                        <label style="width: 33.33%; font-size: .9em;" class="mob-w-100p" for="iM1">RUN</label>
			                        <input type="radio" id="iM2" name="idMethod" value="passport">
			                        <label style="width: 33.33%; font-size: .9em;" class="mob-w-100p" for="iM2">Pasaporte</label>
			                        <input type="radio" id="iM3" name="idMethod" value="na">
			                        <label style="width: 33.33%; font-size: .9em;" class="mob-w-100p" for="iM3">No tengo</label>

			                        <input type="text" style="margin-left: -2px;" name="idData" placeholder="12.345.678-9">
			                    </div>
			                    
			                    <ul style="margin-bottom: 7px;">
			                        <li>
			                            Indicanos tu nación de origen (opcional) 
			                            <a class="tipDoor">
			                                <img src="'.$assetsLink.'images/question-circle-white.svg">
			                                <span class="dark-font tipContent">Indicarnos tu nacionalidad de origen nos ayudará a ofrecer un mejor servicio 😉.</span>
			                            </a>
			                        </li>
			                    </ul>
			                    ' . getCountrySelect(1) . '
			                </label><br>
			                <div class="invisible">
			                <label style="margin-bottom: 23px;"><h4 style="margin: 8px 0px 5px 0px; display: inline-block;"><b>POR ÚLTIMO:</b> Elige tu plan (opcional)</h4> 
			                    <a class="tipDoor">
			                        <img src="'.$assetsLink.'images/question-circle-white.svg">
			                        <span class="dark-font tipContent">Escoger un plan te permitirá acceder a beneficios exclusivos. Puedes cambiar o cancelar tu selección más tarde.</span>
			                    </a>
			                    <div class="grid-x">
			                        <div class="medium-4 small-12" style="padding: 2px;">
			                            <div class="card shadow white-font mix10-bg">
			                                <center>
			                                    <img src="'.$assetsLink.'images/user-astronaut.svg" style="height: 57px;">
			                                    <h4>PLAN <u><b>WALKER</b></u></h4>
			                                    <h5 style="margin-top: -12px;"><b>¡GRATIS!</b></h5>
			                                </center>
			                                
			                                <div class="plan-char">Característica 1</div>
			                                <div class="plan-char">Característica 2</div>
			                                <div class="plan-char">Característica 3</div>
			                                
			                                <input type="radio" id="radio1" name="plan" value="free" checked>
			                                <label style="font-size: .9em; text-align: center; margin-top: 25px;" class="w-100p shadow" for="radio1">¡QUIERO ESTE PLAN!</label>
			                            </div>
			                        </div>
			                        <div class="medium-4 small-12" style="padding: 2px;">
			                            <div class="card shadow white-font mix10-bg">
			                                <center>
			                                    <img src="'.$assetsLink.'images/user-astronaut.svg" style="height: 57px;">
			                                    <h4>PLAN <u><b>CELEBRITY</b></u></h4>
			                                    <h5 style="margin-top: -12px;"><b>$2.990 al mes</b></h5>
			                                </center>
			                                
			                                <div class="plan-char">Prioridad Media</div>
			                                <div class="plan-char">Característica 2</div>
			                                <div class="plan-char">Característica 3</div>
			                                <div class="plan-char">Característica 3</div>
			                                
			                                <input type="radio" id="radio2" name="plan" value="personal-worker-2">
			                                <label style="font-size: .9em; text-align: center; margin-top: 25px;" class="w-100p shadow" for="radio2">¡QUIERO ESTE PLAN!</label>
			                            </div>
			                        </div>
			                        <div class="medium-4 small-12" style="padding: 2px;">
			                            <div class="card shadow white-font mix10-bg">
			                                <center>
			                                    <img src="'.$assetsLink.'images/user-astronaut.svg" style="height: 57px;">
			                                    <h4>PLAN <u><b>ILLUMINATI</b></u></h4>
			                                    <h5 style="margin-top: -12px;"><b>$4.990 al mes</b></h5>
			                                </center>
			                                
			                                <div class="plan-char">Ejecutivo Personal</div>
			                                <div class="plan-char">Prioridad Máxima</div>
			                                <div class="plan-char">Descuentos Exclusivos</div>
			                                <div class="plan-char">Característica 3</div>
			                                <div class="plan-char">Característica 3</div>
			                                
			                                <input type="radio" id="radio3" name="plan" value="personal-worker-3">
			                                <label style="font-size: .9em; text-align: center; margin-top: 25px;" class="w-100p shadow" for="radio3">¡QUIERO ESTE PLAN!</label>
			                            </div>
			                        </div>
			                    </div>
			                </label>
			                </div>
			                
			                <input type="hidden" name="walker_email" value="'.$walker_email.'">
							<input type="hidden" name="nombre" value="'.$nombre.'">
							<input type="hidden" name="useUI" value="'.$useUI.'">
							<input type="hidden" name="accType" value="'.$accType.'">
							<input type="hidden" name="work" value="post">
			                <input class="button secondary searcherbtns-formato w-100p" type="submit" value="FINALIZAR REGISTRO">
			            </form>
		            </div>
		            <div class="large-4 medium-12 cell mob-marg-top-20px">
		                <div class="card shadow white-font mix7-bg">
		                    <h3 class="title">ESTO ES LO QUE TENEMOS</h3>
		                    <ul style="line-height: 15px;"><h6>
		                        <li>
		                            <b>Tu correo electrónico es...</b><br>
		                            '.$walker_email.'<br><br>
		                        </li>
		                        <li>
		                            <b>Tu nombre es...</b><br>
		                            '.$nombre.'<br><br>
		                        </li>
		                        <li>
		                            <b>Usarás Walk principalmente para...</b><br>
		                            '.gui_uso($useUI).'<br><br>
		                        </li>
		                        <li>
		                            <b>Esta cuenta es para...</b><br>
		                            '.gui_acctype($accType).'
		                        </li>
		                    </h6></ul>
		                </div>
		            </div>
		        </div>
		    </div>';
        } elseif(isset($step1)){ echo'
		    <div class="container">
		        <h1>CREAR UNA CUENTA</h1>';
		        if (isset($error)){ echo'<div class="white-bg w-100p"><h4 class="error bold">'.$error.'</h4></div>'; } echo'
		        <div class="grid-x grid-padding-x">
		            <div class="large-7 medium-12 cell lightdark-bg" style="height: 100%;">
		                <h3 style="margin: 8px 0px 5px 0px;"><b>Muy bien, ¡vamos a crear una cuenta para ti!</b></h3>
		                
		                <form action="" method="post">
		                    <label><h4 style="margin: 8px 0px 5px 0px;"><b>PASO 1:</b> Escribe tu nombre</h4>
		                        <input class="shadow" type="text" name="nombre" placeholder="Solo nombre/s" required>
		                    </label><br>
		                    <label style="margin-bottom: 23px;"><h4 style="margin: 8px 0px 5px 0px;"><b>PASO 2:</b> Cuéntanos...</h4>
		                        <ul style="margin-bottom: 7px;">
		                            <li>¿Qué tienes pensado hacer principalmente en Walk Technology?</li>
		                        </ul>
		                            <input type="radio" id="radio1" name="useUI" value="2" checked>
		                            <label style="font-size: 1em;" class="w-100p shadow" for="radio1">Encontrar Trabajo</label>

		                            <input type="radio" id="radio2" name="useUI" value="1">
		                            <label style="font-size: 1em;" class="w-100p shadow" for="radio2">Vender y Ofrecer (Productos y/o Servicios)</label>

		                            <input type="radio" id="radio3" name="useUI" value="0">
		                            <label style="font-size: 1em;" class="w-100p shadow" for="radio3">Consumir bienes y/o Servicios</label>

		                        <ul style="margin-top:13px; margin-bottom: 7px;">
		                            <li>Vengo en representación de...</li>
		                        </ul>
		                            <input type="radio" id="selr21" name="accType" value="0" checked>
		                            <label style="width: 50%; font-size: 1em;" class="mob-w-100p shadow" for="selr21">Mí</label>

		                            <input type="radio" id="selr22" name="accType" value="1">
		                            <label style="width: 50%; font-size: 1em;" class="mob-w-100p shadow" for="selr22">Mi Empresa</label>
		                    </label><br><br>

		                    <input type="hidden" name="walker_email" value="'.$walker.'">
		                	<div id="hp">
								<label>Dejar esto en blanco</label>
					            <input type="text" id="dejarenblanco" name="dejarenblanco" />
					            <label>No cambiar esto</label>
					            <input type="text" value="http://" name="nocambiar" />
					        </div>

		                    <input class="button secondary searcherbtns-formato w-100p" type="submit" value="CONTINUAR">
		                </form>
		                <h5 style="line-height: 19px; margin-bottom: 27px;">Usaremos el correo <b>'.$walker.'</b> <a href="/account/">[Modificar correo]</a> para registrar la cuenta base. Si vinculas una empresa, podrás especificar un correo distinto para las notificaciones relativas a la empresa.</h5>
		            </div>
		            <div class="large-5 medium-12 cell mob-marg-top-20px">
		                <div class="card shadow white-font mix7-bg">
		                    <h3 class="title">CÓMO FUNCIONA</h3>
		                    <div class="grid-x grid-padding-x" style="width: 100%;">
		                        <div class="medium-2 small-12 cell">
		                            <div class="step">
		                                <span class="holder">PASO</span>
		                                <span class="no">1</span>
		                            </div>
		                        </div>
		                        <div class="medium-10 small-12 cell">
		                            <span class="stp-title">EMPEZEMOS...</span>
		                            <span class="stp-description">Cuentanos un poco sobre ti...</span>
		                        </div>
		                        <div class="medium-2 small-12 cell">
		                            <div class="step">
		                                <span class="holder">PASO</span>
		                                <span class="no">2</span>
		                            </div>
		                        </div>
		                        <div class="medium-10 small-12 cell">
		                            <span class="stp-title">CONFIGURA LA CUENTA</span>
		                            <span class="stp-description">Solo necesitamos lo indispensable 😉.</span>
		                        </div>
		                        <div class="medium-2 small-12 cell">
		                            <div class="step">
		                                <span class="holder">PASO</span>
		                                <span class="no">3</span>
		                            </div>
		                        </div>
		                        <div class="medium-10 small-12 cell">
		                            <span class="stp-title">¡LISTO!</span>
		                            <span class="stp-description">¡Tu cuenta ya está lista!; si venías en representación de una empresa, ahora te pediremos que ingreses esa información.</span>
		                        </div>
		                    </div>
		                </div>
		            </div>
		        </div>
		    </div>';
        }
?></body>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>