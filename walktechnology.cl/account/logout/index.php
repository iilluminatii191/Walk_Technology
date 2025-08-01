<?php
$extract_get = 0; $extract_post = 0; $extract_order="core";
$title = "Cerrar Sesión"; $section = "logout";

if (isset($_COOKIE['walker_session'])) {
    $modulo[1] = "analytics"; $modulo[2] = "accounts"; $modulo[3] = "security";
    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

    if (same_ip4acc() == true) {
	    #1.- Captura del Old Skin y Desinfección
	    	$old_skin = convert_uudecode($_COOKIE['walker_session']);
	        $old_skin = htmlspecialchars($old_skin);

	    #2.- Envío de Señal de Cierre de Sesión a la Base de Datos
	    	if(login_reg(5, $old_skin, null) == true){ $new_id=true; } else{ $error=true; }

	    #3.- Modificación de la cookie a través del header y cambio de id
	    	if (@$new_id == true) {
	        	$old_skin = mysqli_real_escape_string($alienBD, $old_skin);
	        	$alter_session_id = true;

	        	if (isset($_GET['redir_to'])){ $notHome=base64_decode($_GET['redir_to']); }
	        	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php'; //header recrea el id
	    	} else{ $error = true; }
    } else{ $error = true; }
} else{ $error = true; }

if ($error == true) {
	require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php'; echo'

	<body class="mix9-bg">
		<!-- STARTING BREADCRUMB -->
			<div class="breadcrumb desktop-only">
	            Estás en: &nbsp; <a href="/" class="white-font wf-hover bold">INICIO</a> &nbsp; >  &nbsp; CERRAR SESIÓN
			</div>
		<!-- /end BREADCRUMB -->

		<div class="mobile-only"> <!--Mobile Margin -->
			<br>
		</div>
	    <div class="container lightdark-bg">
		    <label><h3 style="margin: 8px 0px 5px 0px;"><img src="'.$assetsLink.'images/times-circle-white.svg" style="height: 33px;"><b>&nbsp;HA OCURRIDO UN ERROR</b></h3>
		        <h5>Intenta nuevamente.</h5>
		        <a href="/" class="button secondary" style="font-size: 1.11em; margin-top: 19px;">IR A INICIO</a>
		    </label>
		</div>
	</body>';

	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php';
}

?>