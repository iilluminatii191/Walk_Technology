<?php
#Redirección si se solicita
	if (isset($internalRedirect) && !empty($internalRedirect)){
		header('Location: '.$internalRedirect); exit();
	}

#Configuración del Título web del Sitio
	if(!empty($title)){
	    $h_title = $title . " | ";
	} else{
	    $h_title = null;
	}

#Conexión al núcleo
	if (!isset($alienBD)) {
		$modulo[1] = "analytics";
		$modulo[2] = "security";
		$modulo[3] = "accounts";
		$modulo[4] = "zonas";
		$modulo[5] = "dinero";
		$modulo[6] = "categories";
		$modulo[7] = "sell-items";
		$modulo[8] = "profiles";
		$modulo[9] = "trabajos";
		require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	}

#Habilitación del visitante
	//Eliminación del NOTICE
		if (isset($alter_session_id)) {
			$alter_session_id = $alter_session_id;
		} else{ $alter_session_id = null; }

	//Procedimiento:
	if(in_black_list($ip) == false){ //Revisa si aparece en la lista negra
		if(!isset($_COOKIE['walker_session']) OR $alter_session_id == true){
			$landing=$_SERVER['REQUEST_URI'];

			if ($alter_session_id == true && !is_null($old_skin)) {
				mysqli_query($authBD, "INSERT INTO walkers_id (ip, fecha, landing_page, navegador, sist_operativo, user_agent, country, old_skin) VALUES ('$ip', '$fecha_actual', '$landing', '$navegador', '$os', '$usr_agent', '$this_country', '$old_skin')");
				if (!isset($notHome)){ $redir2home = true; } else{ $redir2=$notHome; }
			} else{
				mysqli_query($authBD, "INSERT INTO walkers_id (ip, fecha, landing_page, navegador, sist_operativo, user_agent, country) VALUES ('$ip', '$fecha_actual', '$landing', '$navegador', '$os', '$usr_agent', '$this_country')");
			}
			$walker_inserted_id = mysqli_insert_id($authBD);

			setcookie("walker_session", convert_uuencode($walker_inserted_id), time() + (86400 * 30), "/", ".walktechnology.cl", false);
			setcookie("walker_verification", "helloEasterEgg", time() + (3600 * 120), "/", ".walktechnology.cl", false);

			if ($alter_session_id == true){
				unset($_COOKIE['walker_logged']); $enable_dashboard=false;
				setcookie('walker_logged', null, -1, '/', "walktechnology.cl");
			}

			#Señal para que el footer no alamacene visita
				$prev_cookie=true;

			#redirigir y corroborar si la cookie se almacenó (con el walker verification)
				if ($redir2home == true) {
					header('Location: /');
				} elseif (isset($redir2)){
					header('Location: '.$redir2);
				} else{
					header('Location: '.$_SERVER['REQUEST_URI']);
				}
		} else{
			if (same_ip4acc() == true) {
				if (isset($dashboard) OR $section == 'login' OR $section == 'signup' OR $section == 'recovPass' OR !isset($_COOKIE['walker_logged']) OR !($_COOKIE['walker_logged'] == true OR $_COOKIE['walker_logged'] == false)){
					if (session_logged($_COOKIE['walker_session']) == true) { //si aparece que la sesión está iniciada
						$enable_dashboard = true;
						#Actualización de la cookie si está en false (por intervención manual)
						if ($_COOKIE['walker_logged'] == false){
							setcookie('walker_logged', $enable_dashboard, time() + (86400 * 30), '/', "walktechnology.cl");
						}

						#Redirección a dashboard si se intenta acceder a la mala
							if ($section == 'login' OR $section == 'signup' OR $section == 'recovPass') {
			                    if (isset($_GET['redir_to'])) {
			                        header('Location: '.base64_decode($_GET['redir_to']));
			                        exit();
			                    } else{
									header('Location: /account/dashboard/'); exit();
								}
							}
					} else{ $enable_dashboard = false; }

					if (!isset($_COOKIE['walker_logged'])){
						setcookie('walker_logged', $enable_dashboard, time() + (86400 * 30), '/', "walktechnology.cl");
					}
				} else{
					if ($_COOKIE['walker_logged'] == true){
						$enable_dashboard = true;
					} else{ $enable_dashboard = false; }
				}
			} else{
				$cookie = convert_uudecode($_COOKIE['walker_session']);
				unset($_COOKIE['walker_session']);
				setcookie('walker_session', null, -1, '/', "walktechnology.cl");

				$cookie = htmlspecialchars($cookie);
				$cookie = mysqli_real_escape_string($authBD, $cookie);
				mysqli_query($authBD, "UPDATE walkers_id SET auto_switch=2 WHERE wi='$cookie'");

				header("Location: /"); //Este error se presenta mucho en dispositivos móviles... depurar...
				//exit("<h1><b>ERROR WT-002</b></h1>Nuestro sistema ha rechazado tu conexión.<br><br>Para solucionar esto cierra completamente el navegador y vuelve a acceder a nuestro sitio, sino funciona, intenta borrar las cookies. Si no sabes como hacerlo, o no funciona, contáctanos por redes sociales (Facebook, Twitter o Instagram) a @walktechnology o por correo a <a href='mailto:contacto@walktechnology.cl'>contacto@walktechnology.cl</a>.<br><br><br>Para que podamos ayudarte, menciona el código de error que aparece en negrita al inicio de la página, y adicionalmente, indica el siguiente número de soporte: ".$cookie."-".$ip.".");
			}
		}
	} else{
		$cookie = convert_uudecode($_COOKIE['walker_session']);
		unset($_COOKIE['walker_session']);
		setcookie('walker_session', null, -1, '/', "walktechnology.cl");

		if (!empty($cookie)) {
			$cookie = mysqli_real_escape_string($authBD, htmlspecialchars($cookie));
			mysqli_query($authBD, "UPDATE walkers_id SET auto_switch=1 WHERE wi='$cookie'");
		}

		exit("<h1><b>ERROR WT-001</b></h1>Lo sentimos, tu IP está en la lista negra.<br><br>Intenta acceder a la página nuevamente desde otra conexión a internet (o computador/teléfono), o bien, contáctanos por redes sociales (Facebook, Twitter o Instagram) a @walktechnology o por correo a <a href='mailto:contacto@walktechnology.cl'>contacto@walktechnology.cl</a>; detallando como y cuando viste este error, e incluyendo la información que aparece a continuación:<br><br><br><b>(Tu IP es ".$ip.")</b><br><br>Es probable que este problema haya aparecido debido a una intervención externa no autorizada de elementos sensibles de la plataforma, lo que según nuestros registros, provino de un dispositivo con el número IP que estás utilizando.<br><br><h2><b>Lamentamos las molestias que esto pueda ocasionar; solucionaremos este inconveniente tan pronto como nos comuniques esta situación.</b></h2><br>Si no eres un robot, quedamos atentos a tu contacto 😉.");
	}

#Indica al registro de walkers_ids (visitantes) si la cookie se pudo almacenar o no
	if(isset($_COOKIE['walker_verification']) && $_COOKIE['walker_verification'] == "helloEasterEgg"){
		$wid = htmlspecialchars(convert_uudecode($_COOKIE['walker_session']));
		$wid = mysqli_real_escape_string($authBD, $wid);
		mysqli_query($authBD, "UPDATE walkers_id SET cookie_acceptance='1' WHERE wi=$wid");

		unset($_COOKIE['walker_verification']);
		setcookie('walker_verification', null, -1, '/', "walktechnology.cl");
	}

	if (@$_GET['iframe'] == "board"){ $bgInvisible=' style="background: none !important;"'; }
?>

<!DOCTYPE html>
<html<?=@$bgInvisible?>>
<head>
	<meta charset="utf-8">
	<title><?=$h_title?>Walk Technology</title>
	<meta name="viewport" content="user-scalable=no, width=device-width, initial-scale=1">
	<meta http-equiv="content-type" content="text/html; charset=utf-8"/>
    <link rel="shortcut icon" href="<?=$assetsLink?>ico/120x120.ico" type="image/vnd.microsoft.icon" />
    <link rel="apple-touch-icon" sizes="120x120" href="<?=$assetsLink?>ico/120x120.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?=$assetsLink?>ico/32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?=$assetsLink?>ico/16x16.png">
	<meta name="theme-color" content="#5F00E5">
	<meta name="keywords" content="">
    <meta name="author" content="Hannss Pusch">
    <meta name="description" content="Esto es lo que estabas buscando, ¡ÚNETE A LA REVOLUCIÓN WALK TECHNOLOGY!">
    <link rel="stylesheet" type="text/css" href="<?=$assetsLink?>css/foundation.css">
	<link rel="stylesheet" type="text/css" href="<?=$assetsLink?>css/matrix.css"><?php
	if (isset($js) && !empty($js)){
		foreach ($js as $key => $recurso){
			if ($recurso == "sorttable"){
				echo'<script src="'.$assetsLink.'js/sorttable.js"></script>
				<script>sorttable.sort_alpha = function(a,b) { return a[0].localeCompare(b[0]); }</script>';
			} elseif ($recurso == "zepto"){
				echo'<script src="'.$assetsLink.'js/zepto.min.js"></script>';
			}
		}
	}
?></head><?php

if (!isset($_GET['iframe'])){ ?>

<header>
	<div class="side-x">
		<label for="mobile-button"><img class="mobile-nav-open" src="<?=$assetsLink?>images/bars.svg" alt="MENÚ" style="height: 45px;"></label>
		<input type="checkbox" id="mobile-button" class="button-controller"/>
		<div class="mobile-navcontent white-background" style="border-bottom-left-radius: 24px; border-bottom-right-radius: 24px;"><?php
			if (isset($searchead)){ ?>
				<form action="/search/" method="get">
					<input type="text" name="query" style="background: aquamarine;height: 56px;border: solid rgb(33 0 82);border-bottom: solid !important;margin: 0;border-top-left-radius: 16px;border-top-right-radius: 16px;font-size: 1.6em;color: darkblue;font-family: 'Titillium-Bold' !important;" placeholder="Escribe aquí para buscar..." value="<?=@trim($_GET['query'])?>" required>
	    			<button type="submit" class="button secondary" style="width: 100% !important;display: block;background: blue;color: aliceblue;font-size: 1.18em;border-bottom-left-radius: 16px;border-bottom-right-radius: 16px;border: solid rgb(33 0 82);border-top: none !important;font-family: 'Titillium-Bold';font-size: 1.3em;padding: 10px 15px;"><img src="<?=$assetsLink?>images/search-white.svg" style="width: 23px;margin-top: -4px;"> &nbsp;BUSCAR</button>
	    		</form>

    			<center>
					<div class="grid-x grid-padding-x">
						<div class="small-6 cell">
							<a class="mob-header-link" href="/"><img src="<?=$assetsLink?>images/home-dark.svg" style="width: 40px;margin-top: -11px;"> Inicio</a>
						</div>
						<div class="small-6 cell">
							<a class="mob-header-link" href="/contacto/">Contacto</a>
						</div>
					</div>
				</center><?php
			} else{ ?>
				<center>
					<div class="grid-x grid-padding-x">
						<div class="medium-12 cell">
							<a class="mob-header-link" href="/">INICIO</a>
						</div>
						<div class="medium-12 cell">
							<a class="mob-header-link" href="/pages/empresas/">EMPRESAS</a>
						</div>
						<div class="medium-12 cell">
							<a class="mob-header-link" href="/pages/beneficios/">BENEFICIOS</a>
						</div>
						<div class="medium-12 cell">
							<a class="mob-header-link" href="/pages/nosotros/">NOSOTROS</a>
						</div>
						<div class="medium-12 cell">
							<a class="mob-header-link" href="/contacto/">CONTACTO</a>
						</div>
					</div>
				</center><?php
			} ?>
		</div>
	</div>
	<div class="side-a mobile-center">
		<div class="logo-label"></div>
		<a href="/"><img src="<?=$assetsLink?>logo/logo.png"></a>
	</div>
	<div class="side-b desktop-only">
		<form action="/search/" method="get">
			<div class="grid-x grid-padding-x" style="width: 100%;"><?php
			if (isset($dashboard) OR isset($searchead)){ ?>
				<div class="large-1 medium-1">
					<a class="dsktp-header-link" href="/"><img src="<?=$assetsLink?>images/home-dark.svg" style="width: 40px;margin-top: -5px;"></a>
				</div>
				<div class="large-7 medium-8 cell cellright-0">
	                <input type="text" placeholder="¿Qué vamos a buscar ahora? :)" name="query" class="bananabrowser" style="border-top-left-radius: 39px;border-bottom-left-radius: 39px;margin: 0;margin-top: -8px;font-style: italic;border: 2px solid royalblue;background: rgb(255 139 95 / 22%);color: #2700ff !important;padding-left: 14px;" value="<?=@trim($_GET['query'])?>" required>
	                
	                <style>
	                	.bananabrowser::placeholder { color: blue !important; }
	                	.bananabrowser:focus{ font-weight: bold; }
	                </style>
	            </div>
				<div class="large-3 medium-3 cell cellleft-0">
				    <button type="submit" style="font-weight: bolder;border-top-right-radius: 39px;border-bottom-right-radius: 39px;width: 100%;background: rgb(255 196 196 / 22%);height: 39px;margin-top: -8px !important;display: block;border: 2px solid royalblue;border-left: none;cursor: pointer;"><img src="<?=$assetsLink?>images/search.svg" style="width: 27px;margin-top: -2px;">&nbsp; Buscar</button>
				</div><?php
			} else{ ?>
				<div class="large-2 medium-12 cell">
					<a class="dsktp-header-link" href="/">INICIO</a>
				</div>
				<div class="large-2 medium-12 cell">
					<a class="dsktp-header-link" href="/pages/empresas/">EMPRESAS</a>
				</div>
				<div class="large-2 medium-12 cell">
					<a class="dsktp-header-link" href="/pages/beneficios/">BENEFICIOS</a>
				</div>
				<div class="large-2 medium-12 cell">
					<a class="dsktp-header-link" href="/pages/nosotros/">NOSOTROS</a>
				</div>
				<div class="large-2 medium-12 cell">
					<a class="dsktp-header-link" href="/contacto/">CONTACTO</a>
				</div><?php
			} ?>
			</div>
		</form>
	</div>
	<div class="desktop-only"><?php
		if ($_SERVER['REQUEST_URI'] != "/"){
			$return2 = "?redir_to=".urlencode(base64_encode($_SERVER['REQUEST_URI']));
		} else{ $return2 = null; }
		if ($enable_dashboard == true) { echo'
	        <div>
	            <a class="header-box-btn dark-font df-hover" href="/account/dashboard/tracking/" style="right: 132px !important;">
	                <center>
	                    <img src="'.$assetsLink.'images/user-astronaut.svg" alt="LOGIN">
	                    <p class="hbx-btn-txt">IR A MI CUENTA</p>
	                </center>
	            </a>
	        </div>
	        <div>
	            <a class="header-box-btn dark-font df-hover" href="/account/logout/">
	                <center>
	                    <img src="'.$assetsLink.'images/sign-out-alt.svg" alt="SALIR">
	                    <p class="hbx-btn-txt">CERRAR SESIÓN</p>
	                </center>
	            </a>
	        </div>';
		} else{ echo'
	        <div>
	            <a class="header-box-btn dark-font df-hover" href="/account/'.$return2.'">
	                <center>
	                    <img src="'.$assetsLink.'images/user.svg" alt="LOGIN">
	                    <p class="hbx-btn-txt">INICIAR SESIÓN</p>
	                </center>
	            </a>
	        </div>';
		}
	?></div>
	<div class="side-c mobile-only"><?php
		if ($enable_dashboard == true) {
			if (!isset($mobHead_ModeLogout)) {
				echo'<a href="/account/dashboard/tracking/"><img src="'.$assetsLink.'images/user-astronaut.svg" alt="LOGIN" style="height: 45px;"></a>';
			} else{
				echo'<a href="/account/logout/"><img src="'.$assetsLink.'images/sign-out-alt.svg" alt="SALIR" style="height: 45px;"></a>';
			}
		} else{ echo'
			<a href="/account/'.$return2.'"><img src="'.$assetsLink.'images/user.svg" alt="LOGIN" style="height: 45px;"></a>';
		}
	?></div>
</header>

<div class="head-margin"><?php
    if (isset($noSombra)){  } elseif(empty($sombra_var)){
        echo '<div class="sombra" style="height: 22px; width: 100%; opacity: 0.45;"></div>';
    } else{
        echo '<div class="sombra" style="height: 22px; width: 100%; opacity: 0.45; position: absolute;"></div>';
    } ?>
</div><?php
}

if (isset($extract_order)){
	if($extract_get==1 && !empty($_GET)){ extract($_GET); }
	if($extract_post==1 && !empty($_POST)){ extract($_POST); } //los !empty son para evitar las advertencias en el signup single
}
?>