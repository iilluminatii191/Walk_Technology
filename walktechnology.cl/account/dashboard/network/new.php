<?php

//Este genera los temp de lo que se quiere crear, y almacena sus ids en cookies separadas por item a crear. Si se intenta agregar un nuevo ítem, pero se tiene el registro de que no fue publicado/terminado, pregunta al usuario si quiere seguir el trabajo donde lo llevaba, o si desea comenzar uno nuevo.
//Es ideal para cortes de luz. En estos casos, y como es probable y/o existe la posibilidad de que la cookie no se almacene correctamente, dejaremos la cookie como señal de humo para ahorrar recursos del servidor y evitar consultar por cada new si es que hay borrador o no guardado.
//Después de la comprobación del borrador, debe redirigir a su correspondiente flujo creativo inicial (o a la sección donde había quedado)

$extract_get = 1; $extract_post = 0; $extract_order="core";
$modulo[1] = "accounts";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';


//Obtención de la cuenta creadora
	$acc_owner = accId_BP ($bus, $bridge);

//Codificación de los términos clave
	$actMode = urlencode(base64_encode("draft"));
	$tProd = urlencode(base64_encode("producto"));
	$tServ = urlencode(base64_encode("servicio"));
	$tWork = urlencode(base64_encode("trabajo"));
	$bus = urlencode($bus); $bridge = urlencode($bridge);

//Generación del Draft
	if ($op == "productos") {

		mysqli_query($alienBD, "INSERT INTO drafts (acc_owner, item_type, item_num, estado, fecha_creacion) VALUES ('$acc_owner', '1', '0', '1', '$fecha_actual')");
		$drid = encode(mysqli_insert_id($alienBD));

		header("Location: res/r1/?actMode=".$actMode."&thing=".$tProd."&draft=".$drid."&bus=".$bus."&bridge=".$bridge);

	} elseif ($op == "servicios") {

		mysqli_query($alienBD, "INSERT INTO drafts (acc_owner, item_type, item_num, estado, fecha_creacion) VALUES ('$acc_owner', '2', '0', '1', '$fecha_actual')");
		$drid = encode(mysqli_insert_id($alienBD));

		header("Location: res/r1/?actMode=".$actMode."&thing=".$tServ."&draft=".$drid."&bus=".$bus."&bridge=".$bridge);

	} elseif ($op == "trabajos") {

		mysqli_query($alienBD, "INSERT INTO drafts (acc_owner, item_type, item_num, estado, fecha_creacion) VALUES ('$acc_owner', '3', '0', '1', '$fecha_actual')");
		$drid = encode(mysqli_insert_id($alienBD));

		header("Location: res/r1/?actMode=".$actMode."&thing=".$tWork."&draft=".$drid."&bus=".$bus."&bridge=".$bridge);

	} else{ header("Location: /"); }

?>