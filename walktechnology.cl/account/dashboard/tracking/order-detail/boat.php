<?php
$modulo[1] = "accounts";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
$action=$_GET['action'];

if ($action == "getTransportitstas"){
	
}

if(!empty($_POST) && !is_null($_POST['pattern']) && session_logged($_COOKIE['walker_session'])){
	$marca = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($_POST['pattern'])));

    if ($busqueda = mysqli_query($alienBD, "SELECT marcid, marca FROM pr_marcas WHERE UPPER(marca) LIKE UPPER('%".$marca."%') AND estado=1 LIMIT 25")){
    	$return = null;
        $return .= '<select name="m_confirm">';
        while ($result = mysqli_fetch_assoc($busqueda)){
            $return .= '<option value="'.encode($result['marcid']).'">'.$result['marca'].'</option>'; $conf=1;
        }
        $return .= '<option value="0">No aparece en la lista</option></select>';

        if (!isset($conf)){ $return = "No encontramos la marca que mencionas.<br>Si está bien escrita la agregaremos a nuestros sistemas automáticamente."; }

        print $return;
    } else{ print "Ups!, nuestros sistemas no responden. Por favor intenta nuevamente."; }
}