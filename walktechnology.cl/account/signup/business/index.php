<?php
    $title = "Crear una Cuenta Empresas"; $section = "signup-business";
    $extract_get = 0; $extract_post = 1; $extract_order = "core";

    $modulo[1] = "analytics"; $modulo[2] = "security"; $modulo[3] = "accounts"; 
    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

    if (session_logged($_COOKIE['walker_session']) == true) {
    	if (!empty($_POST)) {
	    	if (!is_null($rut) && !is_null($razon_social) && !is_null($nom_fantasia) && !is_null($rubros) && !is_null($fono_central) && !is_null($mail_notif) && !is_null($sucs) && !is_null($plan)){
	    		#1.- Declaración de variables base
	    			$idMethod = 1;

	    		#2.- Desinfección de las Variables
					$plan = mysqli_real_escape_string($accBD, htmlspecialchars($plan));
					$rut = mysqli_real_escape_string($accBD, htmlspecialchars($rut));
					$razon_social = mysqli_real_escape_string($accBD, htmlspecialchars($razon_social));
					$nom_fantasia = mysqli_real_escape_string($accBD, htmlspecialchars($nom_fantasia));
					$rubros = mysqli_real_escape_string($accBD, htmlspecialchars($rubros));
					$fono_central = mysqli_real_escape_string($accBD, htmlspecialchars($fono_central));
					$mail_notif = mysqli_real_escape_string($accBD, htmlspecialchars($mail_notif));

				#3.- Registro y redirección
					//Obtención del número de la cuenta creadora
						$created_by_this_wid = getAccountId();

					//Registro de la nueva entidad en la tabla de las cuentas
						if (!is_null($created_by_this_wid)) {
                            $dats=array();
                            $dats['nf']=$nom_fantasia; $dats['rs']=$razon_social; $dats['gl']=$rubros;
                            $dats=mysqli_real_escape_string($accBD, json_encode($dats));

							mysqli_query($accBD, "INSERT INTO accounts (email, tipo, fono, id_data, id_type, dats, temp_link, fecha_incorp) VALUES ('$mail_notif', '1', '$fono_central', '$rut', '$idMethod', '$dats', '$created_by_this_wid', '$fecha_actual')");
							$acc_id = mysqli_insert_id($accBD);
						} else{ $error = "Ups!, ha ocurrido un error interno. Por favor intenta nuevamente más tarde.<br>Lamentamos las molestias 😔."; }

					//Enlace de cuenta creadora con cuenta hija
						if (isset($acc_id)) {
							mysqli_query($accBD, "INSERT INTO accounts_edge (cta_padre, cta_child, privilegios, estado, fecha_vinculacion) VALUES ('$created_by_this_wid', '$acc_id', '1', '0', '$fecha_actual')");
                            $bridge = mysqli_insert_id($accBD);
                            //mysqli_query($accBD, "INSERT INTO acc_empresa (acid, nom_fantasia, razon_social, giros) VALUES ('$acc_id', '$nom_fantasia', '$razon_social', '$rubros')");
						} else{ $error = "Ups!, ha ocurrido un error interno. Por favor intenta nuevamente más tarde.<br>Lamentamos las molestias 😔."; }

					//Redirección
						if (isset($_GET['redir_to'])){ $link2="&redir_to=".urlencode($_GET['redir_to']); } else{ $link2=null; }

						if ($sucs == "si" && !isset($error)){
                            if (isset($_GET['redir_to'])) {
                                header("Location: ".base64_decode($_GET['redir_to']));
                            } else{
                                header('Location: /account/dashboard/address/?msg=¡Se ha agregado exitosamente la empresa!, ahora puedes ingresar la/s sucursales.&bus='.encode($acc_id).'&bridge='.encode($bridge));
                            }
						} elseif (!isset($error) && isset($f)) {
                            header('Location: /account/dashboard/?msg=¡Se ha agregado exitosamente la empresa!&bus='.encode($acc_id).'&bridge='.encode($bridge));
                        } elseif (!isset($error) && !isset($f)) {
							header('Location: /account/signup/?success=7&business_ok=1'.$link2);
						}

	    	} else{
	    		$error = "Debes completar toda la información requerida en este formulario.";
	    	}
    	}
    } else{
    	header('Location: /account/');
    }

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
	</div>

    <div class="container">
        <h1>
            <img src="<?=$assetsLink?>images/laugh-beam.svg" style="height: 47px; margin-top: -11px;">
            <?php
            	if (isset($_GET['f'])) {
            		echo '¡GENIAL!, VAMOS A AGREGAR UNA EMPRESA...';
                    $f = '<input type="hidden" name="f" value="true">';
            	} else{ echo '¡LISTO!, YA ESTÁS REGISTRADO...'; $f=null; }
        ?></h1>
        <?php if (isset($error)){ echo'<div class="white-bg w-100p"><h4 class="error bold">'.$error.'</h4></div>'; } ?>
        <div class="grid-x grid-padding-x">
            <div class="large-8 medium-12 cell lightdark-bg" style="height: 100%;"><form action="" method="post">
                <?=$f?>
                <h3 style="margin: 8px 0px 19px 0px;"><b><?php
	            	if (isset($_GET['f'])) {
	            		echo 'Completa el siguiente formulario y ya estarás listo para trabajar 😉.';
	            	} else{ echo 'Ahora solo queda registrar la empresa 😬...'; }
                ?></b></h3>
                
                <label><h4 style="margin: 8px 0px 5px 0px;"><b>PASO 1:</b> Completa la información básica</h4>
                    <ul style="margin-bottom: 7px;">
                        <li>
                            RUT
                            <a class="tipDoor">
                                <img src="<?=$assetsLink?>images/question-circle-white.svg">
                                <span class="dark-font tipContent">El RUT es el número de identificación único de la empresa, y es requerido para ser reconocida como tal. Si no tienes uno, contacta a tu ejecutivo (o a nosotros si no lo tienes) para registrar legalmente tu empresa y empezar a funcionar como tal.</span>
                            </a>
                        </li>
                    </ul>
                    <input class="shadow" type="text" name="rut" placeholder="76.345.678-9" required>

                    <ul style="margin-bottom: 7px;"><li>Razón Social</li></ul>
                    <input class="shadow" type="text" name="razon_social" placeholder="Escribe aquí" required>
                    
                    <ul style="margin-bottom: 7px;"><li>Nombre de Fantasía (Nombre con el que se conoce a la empresa)</li></ul>
                    <input class="shadow" type="text" name="nom_fantasia" placeholder="Escribe aquí" required>
                    
                    <ul style="margin-bottom: 7px;"><li>Giro/s</li></ul>
                    <input class="shadow" type="text" name="rubros" placeholder="Escribe aquí" required>
                </label><br>
                
                <label><h4 style="margin: 8px 0px 5px 0px;"><b>PASO 2:</b> Completa la información de contacto DE LA EMPRESA</h4>
                    <ul style="margin-bottom: 7px;"><li>Número de Teléfono</li></ul>
                    <input class="shadow" type="text" name="fono_central" placeholder="Escribe aquí" required>
                    
                    <ul style="margin-bottom: 7px;"><li>Correo Electrónico</li></ul>
                    <input class="shadow" type="email" name="mail_notif" placeholder="Escribe aquí" required>
                </label><br>
                
                <label><h4 style="margin: 8px 0px 5px 0px;"><b>PASO 3:</b> Información Complementaria</h4>
                    <ul style="margin-bottom: 7px;"><li>¿La empresa tiene sucursal/es (o dirección, oficina, etc.)?</li></ul>
                    <div class="shadow" style="margin: 0 7px 0 7px;">
                        <input type="radio" id="radio1" name="sucs" value="si" required>
                        <label style="width: 50%; font-size: .9em;" class="mob-w-100p" for="radio1">Sí</label>
                        <input type="radio" id="radio2" name="sucs" value="no" checked required>
                        <label style="width: 50%; font-size: .9em;" class="mob-w-100p" for="radio2">No</label>
                    </div>
                </label><br>
                
                <div class="invisible">
                <label style="margin-bottom: 23px;"><h4 style="margin: 8px 0px 5px 0px; display: inline-block;"><b>POR ÚLTIMO:</b> Elige un plan para la empresa (opcional)</h4> 
                            <a class="tipDoor">
                                <img src="<?=$assetsLink?>images/question-circle-white.svg">
                                <span class="dark-font tipContent">Escoger un plan te permitirá acceder a beneficios exclusivos. Puedes cambiar o cancelar tu selección más tarde.</span>
                            </a>
                    <div class="grid-x">
                        <div class="medium-4 small-12" style="padding: 2px;">
                            <div class="card shadow white-font mix10-bg">
                                <center>
                                    <img src="<?=$assetsLink?>images/user-astronaut.svg" style="height: 57px;">
                                    <h4>PLAN <u><b>WALKER</b></u></h4>
                                    <h5 style="margin-top: -12px;"><b>¡GRATIS!</b></h5>
                                </center>
                                
                                <div class="plan-char">Característica 1</div>
                                <div class="plan-char">Característica 2</div>
                                <div class="plan-char">Característica 3</div>
                                
                                <input type="radio" id="radio1" name="plan" value="free" checked required>
                                <label style="font-size: .9em; text-align: center; margin-top: 25px;" class="w-100p shadow" for="radio1">¡QUIERO ESTE PLAN!</label>
                            </div>
                        </div>
                        <div class="medium-4 small-12" style="padding: 2px;">
                            <div class="card shadow white-font mix10-bg">
                                <center>
                                    <img src="<?=$assetsLink?>images/user-astronaut.svg" style="height: 57px;">
                                    <h4>PLAN <u><b>ESTRELLA</b></u></h4>
                                    <h5 style="margin-top: -12px;"><b>$2.990 al mes</b></h5>
                                </center>
                                
                                <div class="plan-char">Prioridad Media</div>
                                <div class="plan-char">Característica 2</div>
                                <div class="plan-char">Característica 3</div>
                                <div class="plan-char">Característica 3</div>
                                
                                <input type="radio" id="radio2" name="plan" value="personal-worker-2" required>
                                <label style="font-size: .9em; text-align: center; margin-top: 25px;" class="w-100p shadow" for="radio2">¡QUIERO ESTE PLAN!</label>
                            </div>
                        </div>
                        <div class="medium-4 small-12" style="padding: 2px;">
                            <div class="card shadow white-font mix10-bg">
                                <center>
                                    <img src="<?=$assetsLink?>images/user-astronaut.svg" style="height: 57px;">
                                    <h4>PLAN <u><b>GALAXIA</b></u></h4>
                                    <h5 style="margin-top: -12px;"><b>$4.990 al mes</b></h5>
                                </center>
                                
                                <div class="plan-char">Ejecutivo Personal</div>
                                <div class="plan-char">Prioridad Máxima</div>
                                <div class="plan-char">Descuentos Exclusivos</div>
                                <div class="plan-char">Característica 3</div>
                                <div class="plan-char">Característica 3</div>
                                
                                <input type="radio" id="radio3" name="plan" value="personal-worker-3" required>
                                <label style="font-size: .9em; text-align: center; margin-top: 25px;" class="w-100p shadow" for="radio3">¡QUIERO ESTE PLAN!</label>
                            </div>
                        </div>
                    </div>
                </label>
                </div>
                
                <input class="button primary searcherbtns-formato w-100p" type="submit" value="REGISTRAR EMPRESA">
            </form></div>
            <div class="large-4 medium-12 cell mob-marg-top-20px">
                <div class="card shadow white-font mix7-bg">
                    <h3 class="title">
                    	<img src="<?=$assetsLink?>images/lightbulb.svg" style="height: 41px; margin-top: -7px;">
                    	¿Sabías que...?
                    </h3>
                    <ul class="info-holder">
                        <li>
                            <b>Si necesitas ayuda tributaria o legal...</b><br>
                            <p class="marg-0 info-item">Puedes contactarnos (o a tu ejecutivo) para determinar cómo podemos ayudar</p><br>
                        </li>
                        <li>
                            <b>Si tienes un ejecutivo...</b><br>
                            <p class="marg-0 info-item">Nosotros nos preocupamos de lo difícil</p><br>
                        </li>
                        <!--<li>
                            <b>Si te unes al programa Walk+ hoy...</b><br>
                            <p class="marg-0 info-item">Accederás a beneficios experimentales y recibirás recompensas cuando esté finalizado...</p><br>
                        </li>-->
                        <li>
                            <b>Administrar en Walk es sencillo...</b><br>
                            <p class="marg-0 info-item">Nuestra plataforma ha sido diseñada para ser muy fácil de utilizar</p><br>
                        </li>
                        <li>
                            <b>Todo en un solo lugar...</b><br>
                            <p class="marg-0 info-item">Donde sea que estés, podrás controlar todo lo relativo a tu empresa en solo unos clics</p><br>
                        </li>
                        <li>
                            <b>Si patrocinas...</b><br>
                            <p class="marg-0 info-item">Es más probable que contraten o compren tus productos y/o servicios</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</body>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>