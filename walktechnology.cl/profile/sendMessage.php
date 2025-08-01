<?php if (empty(@$_GET['mr']) OR empty($_COOKIE) OR empty($_POST['asunto']) OR empty($_POST['mensaje'])){ exit(); }
$error='<script>alert("Ha ocurrido un error al intentar enviar el mensaje 😭. Por favor intenta nuevamente más tarde.");</script>';

//Conexión al núcelo
$modulo[1]="accounts"; $modulo[2]="messages"; $modulo[3]="profiles"; $modulo[4]="mailing";
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

//Verificar id del usuario o terminar programa
if (!isset($fromInside)){ $myAcid=getAccountId(); }

//VERIFICAR QUE EL DESTINATARIO ACEPTABA MENSAJES
$destinatario=mysqli_real_escape_string($alienBD, decode($_GET['mr']));
if ($profileInfo = getProfileInfo($destinatario, 0)){
	$configs=json_decode($profileInfo['profile_configs'], true, 512, JSON_BIGINT_AS_STRING);
	if ($configs['allowMessages'] == true){
		if (!isset($fromInside)){ $section=3; } else{ $section=4; }

		if (!empty(createMessage($_POST['asunto'], $myAcid, $destinatario, $_POST['mensaje'], $section, true))){
			echo '<script>alert("¡Hemos enviado el mensaje correctamente! 🎉🎆🎇✨\n\nTe notificaremos por correo si tenemos respuesta 😉.");</script>';
		} else{ echo $error; }
	} else{ echo $error; }
} else{ echo $error; }
?>