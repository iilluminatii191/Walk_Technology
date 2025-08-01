<?php
if (!isset($disableAllBD)){
	$authBD = new MySQLi("localhost", "root", "fdasfads", "walk_sesiones");
	$authBD->set_charset('utf8'); if ($authBD->connect_errno){ exit; }

	$accBD = new MySQLi("localhost", "root", "dsfs", "walk_accounts");
	$accBD->set_charset('utf8'); if ($accBD->connect_errno){ exit; }

	//$commonBD = new MySQLi("localhost", "root", "sdfsd", "walk_common");
	//$commonBD->set_charset('utf8'); if ($commonBD->connect_errno){ exit; }

	//$alienBD = new MySQLi("sdbi.walktechnology.com", "root", "dsfsdf", "walk_x");
	if (!isset($disableAlienBd)){
		$alienBD = new MySQLi("localhost", "root", "sdsdf", "walk_x"); //survivorAlien192748_+15
		$alienBD->set_charset('utf8'); if ($alienBD->connect_errno){ exit; }
	}

	if (isset($useOrdersDB)){
		$ordersBD = new MySQLi("localhost", "root", "sdfsdf", "walk_i");
		$ordersBD->set_charset('utf8'); if ($ordersBD->connect_errno){ exit; }
	}

	if (isset($useAdsDB)){
		$adsBD = new MySQLi("localhost", "root", "sdfsdf", "walk_ads");
		$adsBD->set_charset('utf8'); if ($adsBD->connect_errno){ exit; }
	}
}

#Extracción de la info enviada
	if (isset($extract_order)) {
		if ($extract_order == "core"){
			if($extract_get==1){ extract($_GET); }
			if($extract_post==1){ extract($_POST); }
		}
	}

#Configuraciones globales
	date_default_timezone_set("America/Santiago");
	$codeset    = "UTF8";  // warning ! not UTF-8 with dash '-'
    $lang       = "es_ES"; //en linux debe ser "es_CL". el "es_ES" aplica solo en mac para el desarrollo
    $secondary  = "es";
	setlocale(LC_ALL, array($lang.'.'.$codeset, $lang, $secondary)) or die('Locale not installed');
	$this_country = 1; //Chile

	$fecha_actual = date("Y-m-d H:i:s"); //Formato MySQL
	$killKey=base64_encode("sureisuriefifufu");

	$error_link = "/account/dashboard/network/?error=1";
	$error_link2 = "/account/dashboard/?error=1&msg=Ha ocurrido un error interno; por favor intente más tarde.";

	//el primer key 0 es el idioma (español)
	$errores=array();
	$errores[0][0]="Ha ocurrido un error interno; por favor intenta más tarde.";

	$filesRoot="https://objectstorage.sa-santiago-1.oraclecloud.com/n/sdfsdf/b/";
	$productImg_dir = $filesRoot."productos/o/";
	$svImg_dir = $filesRoot."servicios/o/";
	$catImg_dir = $filesRoot."categorias/o/";
	$carrierBg_dir = $filesRoot."carrier-bg/o/"; //categorias/
	$marcaImg_dir = $filesRoot."marcas/o/";
	$marcaBgImg_dir = $filesRoot."marcas-bg/o/";
	$profileImgRoute = $filesRoot."profiles/o/";
	$profilePostImg_dir = $filesRoot."profiles-posts/o/";
	$curriculum_dir = $filesRoot."curriculums/o/";
	$svVerifDocs = $filesRoot."sv-docs-verif/o/"; //ex carpeta "documentos"
	$orderAttchs_dir = $filesRoot."order-attachments/o/";
	$reqAttchs_dir = $filesRoot."request-attachments/o/";
	$cartAttchs_dir = $filesRoot."cart-attachments/o/";
	$banner_dir = $filesRoot."banners/o/";
	$adsFiles_dir = $filesRoot."ads-images/o/";

	$assetsLink="https://objectstorage.sa-santiago-1.oraclecloud.com/n/dsfdsf/b/web/o/";
	$errImg_link=$assetsLink."noImage.gif";

	function linkMaker($type, $id){
		if ($type == 1){
            $link="/search/holder/producto/?me=".encode($id);
        } else{
            $link="/search/holder/servicio/?sc=".encode($id);
        }

        return $link;
	}

	function imageSrcMaker($type, $name){
		if ($type == 1){
            global $productImg_dir;
            return $productImg_dir."$name";
        } elseif ($type == 3){ //para el imgmodalprinter del holder del servicio (las imágenes de la oferta)
        	global $svImg_dir;
            return $svImg_dir."$name";
        } elseif ($type == -1){
        	global $errImg_link; 
        	return $errImg_link;
        } else{
        	global $catImg_dir;
            return $catImg_dir."$name";
        }
	}

////////////////////////////////////////////////////////////////////////////////////////////////
//Carga de Modulos
	
if (!isset($notModulos)){

	foreach ($modulo as $key => $habilitar) { include_once 'modulos/' . $habilitar . '.php'; }

}

////////////////////////////////////////////////////////////////////////////////////////////////
//Información Global
	//$getInfo=mysqli_query($alienBD, "SELECT * FROM walk_info WHERE pais='1'");
	//$info=mysqli_fetch_assoc($getInfo);
	$info['rut']="3412342314f"; $info['razon_social']="Walk Technology S.P.A.";
	$info['facebook']="walktechnology";$info['twitter']="walktechnology";$info['instagram']="walktechnology";
	$info['whatsapp']="r341234"; $info['callcenter']="dsfsdfdasf";
	$info['correo']="contacto@walktechnology.cl"; $info['horario_callcenter']="LUNES A VIERNES DE 09:00 A 21:30 HRS.
(<b>LE DEVOLVEREMOS LA LLAMADA</b>)";

	function gui_uso($id){ if ($id==0) { return "Consumir bienes y/o Servicios"; } elseif ($id==1) { return "Vender y Ofrecer (Productos y/o Servicios)"; } elseif ($id==2) { return "Encontrar Trabajo"; } else{ return "Unknown"; } }
	function gui_acctype($id){ if ($id==0){ return "Mí"; } elseif ($id==1){ return "Mi Empresa"; } }

	function optReload ($array, $seleccionado){
		if (!empty($array)) {
			foreach ($array as $key => $value) {
	            if ($seleccionado == $key) { $chk="selected"; } else{ $chk=null; }
	            if (empty($key) && $key!=0){ $key=$value; }

	            echo'<option value="'.$key.'" '.$chk.'>'.$value.'</option>';

	            $chk=null;
	        }
		}
	}
	function optReload4Return ($array, $seleccionado, $format){
		if (!empty($array)) {
			$res = null;
			foreach ($array as $key => $value) {
	            if ($seleccionado == $key) { $chk="selected"; } else{ $chk=null; }
	            if (empty($key) && $key!=0){ $key=$value; }

	            if ($format != null){
	            	if ($format == "valueFormat"){
	            		$res.='<option value="'.$key.'" '.$chk.'>'.str_replace("'", "\'", $value).'</option>';
	            	} elseif ($format == "encodedKey"){
	            		$res.='<option value="'.encode($key).'" '.$chk.'>'.$value.'</option>';
	            	} else{
	            		$res .= '<option value=\"'.$key.'\" '.$chk.'>'.$value.'</option>';
	            	}
	            	
	            } else{ $res .= '<option value="'.$key.'" '.$chk.'>'.$value.'</option>'; }

	            $chk=null;
	        } return $res;
		}
	}

	function randomString($length){ 
		return substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length); 
	}

	function cortar_string ($string, $largo) { 
		$marca = "<!--corte-->"; 
		
		if (strlen($string) > $largo) { 
		     
		    $string = wordwrap($string, $largo, $marca); 
		    $string = explode($marca, $string); 
		    $string = $string[0] . "..."; 
		} 
		return $string;
	}

	function parOimpar($valor){
		if (($valor % 2) == 0){ //PAR
		    return 1;
		} else{ //IMPAR
		    return 0;
		}
	}

	function dateCheck($x) { //función mal hecha ??
	    //if (date('d-m-Y', strtotime($x)) == $x){ return true; } else { return false; }
	    return true;
	}

	function itemGlosaComas($cont){
		$cart=array(); require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/cartCore.php';
		$cont['forReturn']=true; $i=itemGlosa($cont);

	    $i=str_ireplace("<li><h6>", "", $i);
	    $i=str_ireplace("</h6></li>", ", ", $i);

		$i=substr($i, 0, -1); //eliminar el espacio sobrante
		$i=substr($i, 0, -1); //eliminar la coma

		return $i;
	}

	function eliminar_tildes($cadena){

	    //Codificamos la cadena en formato utf8 en caso de que nos de errores
	    //$cadena = utf8_encode($cadena);

	    //Ahora reemplazamos las letras
	    $cadena = str_replace(
	        array('á', 'à', 'ä', 'â', 'ª', 'Á', 'À', 'Â', 'Ä'),
	        array('a', 'a', 'a', 'a', 'a', 'A', 'A', 'A', 'A'),
	        $cadena
	    );

	    $cadena = str_replace(
	        array('é', 'è', 'ë', 'ê', 'É', 'È', 'Ê', 'Ë'),
	        array('e', 'e', 'e', 'e', 'E', 'E', 'E', 'E'),
	        $cadena );

	    $cadena = str_replace(
	        array('í', 'ì', 'ï', 'î', 'Í', 'Ì', 'Ï', 'Î'),
	        array('i', 'i', 'i', 'i', 'I', 'I', 'I', 'I'),
	        $cadena );

	    $cadena = str_replace(
	        array('ó', 'ò', 'ö', 'ô', 'Ó', 'Ò', 'Ö', 'Ô'),
	        array('o', 'o', 'o', 'o', 'O', 'O', 'O', 'O'),
	        $cadena );

	    $cadena = str_replace(
	        array('ú', 'ù', 'ü', 'û', 'Ú', 'Ù', 'Û', 'Ü'),
	        array('u', 'u', 'u', 'u', 'U', 'U', 'U', 'U'),
	        $cadena );

	    $cadena = str_replace(
	        array('ñ', 'Ñ', 'ç', 'Ç'),
	        array('n', 'N', 'c', 'C'),
	        $cadena
	    );

	    return $cadena;
	}
?>