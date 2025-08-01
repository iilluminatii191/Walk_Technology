<?php
require 'librerias/guzzle7.4/autoload.php';

use Psr\Http\Message\RequestInterface;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Handler\CurlHandler;
use GuzzleHttp\Client;
use GuzzleHttp\Middleware;


// TODO: Update these for your tenancy
$tenancy_id = 'ocid1.tenancy.oc1..XXX';
$user_id = 'ocid1.user.oc1..XXX';
$thumbprint = '2d:c5:2b:f5:0b:ba:79:asdfasdfasddff';
$region = 'sa-santiago-1';
$key_location = "file://".dirname($_SERVER['DOCUMENT_ROOT'], 1).'/modulos/oci-api/oracleidentitycloudservice_cibernetismo-04-04-21-21.pem';
$key_passphrase = null;
$key_id = "$tenancy_id/$user_id/$thumbprint";
$namespace = 'erfwsdfdsafsad';

//$file_to_upload = 'myfile.txt';

function sign_string($data, $key_path, $passphrase){
    $pkeyid = openssl_pkey_get_private($key_path, $passphrase);
    if (!$pkeyid) {
        exit('Internal error'); //Error reading private key
    }

    openssl_sign($data, $signature, $pkeyid, OPENSSL_ALGO_SHA256);

    // free the key from memory
    openssl_free_key($pkeyid);

    return base64_encode($signature);
}

function oci_signer_middleware(RequestInterface $request) {
    global $key_id;
    global $key_location;
    global $key_passphrase;

    // headers required for all HTTP verbs
    $headers = "date (request-target) host";

    // example: Thu, 05 Jan 2014 21:31:40 GMT
    $date=gmdate("D, d M Y H:i:s T", time());
    $method = strtolower($request->getMethod());
    $request_target = $request->getRequestTarget();
    $host = $request->getHeader('Host')[0];

    $request = $request->withHeader('Date', $date);

    $signing_string = "date: $date\n(request-target): $method $request_target\nhost: $host";

    // additional required headers for POST and PUT requests
    if ($method == 'post' || $method == 'put') {
        $content_length = $request->getHeader('Content-Length')[0];

        // if content length is 0 we still need to explicitly send the Content-Length header
        if (!$content_length){
            $content_length = 0;
            $request = $request->withHeader('Content-Length', 0);
        }

        $content_type = $request->getHeader('Content-Type')[0];
        $content_sha256 = base64_encode(hex2bin(hash("sha256", $request->getBody())));

        $request = $request->withHeader('x-content-sha256', $content_sha256);

        $headers = $headers . " content-length content-type x-content-sha256";
        $signing_string = $signing_string . "\ncontent-length: $content_length\ncontent-type: $content_type\nx-content-sha256: $content_sha256";
    }

    //echo "Signing string:\n$signing_string".PHP_EOL;

    $signature = sign_string($signing_string, $key_location, $key_passphrase);

    $authorization_header = "Signature version=\"1\",keyId=\"$key_id\",algorithm=\"rsa-sha256\",headers=\"$headers\",signature=\"$signature\"";
    $request = $request->withHeader('Authorization', $authorization_header);
    
    //echo "\nRequest headers:".PHP_EOL;
    //foreach ($request->getHeaders() as $name => $values) {
    //    echo $name . ': ' . implode(', ', $values) . "\n";
    //}

    return $request;
}

function upload($fileArray, $fileAdapt, $cdnNum, $folder, $nameAddon, $instruccionExtra){
	if (empty($fileArray)){ return false; }
	global $tenancy_id, $user_id, $thumbprint, $region, $key_location, $key_passphrase, $key_id, $namespace;
	$bucket_name=$folder;

	//Interpretación de variables obtenidas
		$imagenes = $fileArray; //if(empty($cdnNum)){ $cdnNum = 1; }

	//Recepción de los ficheros
		$file_ary = array();
		$file_count = count($imagenes['name']);
		$file_keys = array_keys($imagenes);

		//for ($i=0; $i<$file_count; $i++) { }
		foreach ($imagenes['name'] as $i => $banana){
		    foreach ($file_keys as $key){
		        $file_ary[$i][$key] = $imagenes[$key][$i];
		    }
		}


		if ($instruccionExtra == "limit1"){
			$firstKey_Winner=array_key_first($file_ary);
			$winner=array();
			$winner=$file_ary[$firstKey_Winner];
			unset($file_ary); $file_ary=array();
			$file_ary[$firstKey_Winner]=$winner; unset($winner);
		} //máximo 1 archivo

	if (!empty($file_ary)){
		//INICIALIZAR CONEXIÓN
			$handler = new CurlHandler();
			$stack = HandlerStack::create($handler);

			// place signing middleware after prepare-body so it can access Content-Length header
			$stack->after('prepare_body', Middleware::mapRequest('oci_signer_middleware'));

			$client = new Client([
			    'handler' => $stack
			]);

		//SUBIR ARCHIVOS
			$keyIMG=0; $pos=0; //$resultadosUp=null;
			foreach ($file_ary as $file){
				if (empty($file['name'])){ continue; }


				//Análisis del fichero
					$trozos = explode(".", $file['name']); 
					$extension = strtolower(end($trozos));
					$uploadedfile_size=$file['size'];

					if ($fileAdapt == "imagenes"){
						$allowMimes=array('image/png','image/jpeg','image/gif','image/webp','image/bmp');
						if (in_array($file['type'], $allowMimes)){
							#DEFINIR PARÁMETROS DE NORMALIZACIÓN
								$max_ancho="1280"; $max_alto="1280"; $calidad=7;

							#VERIFICAR PARÁMETROS DE LA IMÁGEN ORIGINAL
								$medidasimagen=getimagesize($file['tmp_name']);

							#EJECUTAR ACCIONES (SI APLICA)
								$nombrearchivo=$file['name']; $rtOriginal=$file['tmp_name'];

								if($file['type']=='image/jpeg'){ $original = imagecreatefromjpeg($rtOriginal); }
								elseif($file['type']=='image/png'){ $original = imagecreatefrompng($rtOriginal); }
								elseif($file['type']=='image/gif'){ $original = imagecreatefromgif($rtOriginal); }
								elseif($file['type']=='image/webp'){ $original = imagecreatefromwebp($rtOriginal); }
								elseif($file['type']=='image/bmp'){ $original = imagecreatefrombmp($rtOriginal); }

								list($ancho,$alto)=getimagesize($rtOriginal);
								$x_ratio = $max_ancho / $ancho; $y_ratio = $max_alto / $alto;

								if( ($ancho <= $max_ancho) && ($alto <= $max_alto) ){
								    $ancho_final = $ancho;
								    $alto_final = $alto;
								} elseif (($x_ratio * $alto) < $max_alto){
								    $alto_final = ceil($x_ratio * $alto);
								    $ancho_final = $max_ancho;
								} else{
								    $ancho_final = ceil($y_ratio * $ancho);
								    $alto_final = $max_alto;
								}

								#APLICAR CAMBIOS A LA IMÁGEN
									// Crear canvas
										$lienzo = imagecreatetruecolor ($ancho_final, $alto_final);
										imageAlphaBlending($lienzo, false);
										imageSaveAlpha($lienzo, true);

									// Por defecto el canvas es negro, debes hacerlo transparente
										$trans = imagecolorallocatealpha($lienzo, 0, 0, 0, 127);
										imagefilledrectangle($lienzo, 0, 0, $ancho_final - 1, $alto_final - 1, $trans);

									// Copiar el png al canvas
										//$lienzo=imagecreatetruecolor($ancho_final,$alto_final); //var. vestigio. de ver. original, antes era solo esta y el resampled
										imagecopyresampled($lienzo,$original,0,0,0,0,$ancho_final, $alto_final,$ancho,$alto); imagedestroy($original);

								#FINALIZAR AJUSTES. CONVERTIR A WEBP
									$newTemp=tmpfile(); $tmpPath=stream_get_meta_data($newTemp)['uri'];
									imagewebp($lienzo, $tmpPath, 77); $file['tmp_name']=$tmpPath;
									$extension="webp";
									//estos guardanif($file['type']=='image/jpeg'){ imagejpeg($lienzo,$path2save."/".$nombrearchivo); } else if($file['type']=='image/png'){ imagepng($lienzo,$path2save."/".$nombrearchivo, $calidad); } else if($file['type']=='image/gif'){ imagegif($lienzo,$path2save."/".$nombrearchivo); }
						} else{ continue; } //formato inválido, saltar archivo

						//$extension == "jfif" OR $extension == "bmp" OR $extension == "tiff" OR $extension == "tif" (formatos no aceptados por las funciones que comprimen y transforman las imágenes)
						//viejo comparador (inseguro): $allowTypes = array('jpg','png','jpeg','gif','webp'); //formatos válidos if (in_array($extension, $allowTypes)){
					} else{
						if ($file['size']>814743552){ //máximo 777mb
							continue;
							//$resultadosUp.="<strong>Advertencia: La imágen ".$file['name']." es muy pesada (Mayor que 1MB).</strong><br>";
						}
					}

				//Formateo del nombre
					if (is_null($nameAddon)){ $salt = random_int(0, 9999); } else{ $salt=$nameAddon; }
					$file_name=$file['name']; $nomOriginal=$file['name'];
					$formato = '%d%m%Y%H%M%S'; $strf = strftime($formato);
					$file_name="s".convert_uudecode($_COOKIE['walker_session'])."f".$strf."k".$keyIMG."w".$salt.".".$extension;

				//Traslado al CDN
					$file_handle = fopen($file['tmp_name'], "rb");
					$body = "";
					while (!feof($file_handle)) {
					   $body = $body . fgets($file_handle);
					}
					fclose($file_handle);

					$response = $client->put("https://objectstorage.$region.oraclecloud.com/n/$namespace/b/$bucket_name/o/$file_name", [ "body" => $body, 'headers' => ['Content-Type' => $file['type'], 'Cache-Control' => "max-age=3456000"]]); //'application/octet-stream'

					if ($response->getStatusCode()){ $thisStatus = true; }
					//echo "\nResponse:\n"; //echo $response->getStatusCode().PHP_EOL; //echo $response->getBody().PHP_EOL;

				//Resultados
					if ($instruccionExtra == "getOriginalName" && $thisStatus == true){
						$res[$file_name] = $nomOriginal;
					} else{
						$res[$file_name] = $thisStatus;
					}

				$keyIMG++; $pos++;
				if ($folder == "curriculums"){ break; } //si se está subiendo curriculum, solo permitirá subir de a 1 (por si las moscas)
			}

		if (!isset($res)){ $res = false; }
		return $res;
	} else{
		return false;
	}
}

function copyFile($fileName, $newFileName, $cdnNum, $folderFrom, $folderTo){
	global $tenancy_id, $user_id, $thumbprint, $region, $key_location, $key_passphrase, $key_id, $namespace;

	//INICIALIZAR CONEXIÓN
		$handler = new CurlHandler();
		$stack = HandlerStack::create($handler);

		// place signing middleware after prepare-body so it can access Content-Length header
		$stack->after('prepare_body', Middleware::mapRequest('oci_signer_middleware'));

		$client = new Client([
		    'handler' => $stack
		]);

	//EJECUTAR INSTRUCCIONES
		if (empty($newFileName)){ $newFileName=$fileName; }

		$body = "{\"sourceObjectName\" : \"$fileName\",\"destinationRegion\" : \"sa-santiago-1\",\"destinationNamespace\" : \"$namespace\",\"destinationBucket\" : \"$folderTo\",\"destinationObjectName\" : \"$newFileName\"}";
		$response = $client->post("https://objectstorage.$region.oraclecloud.com/n/$namespace/b/$folderFrom/actions/copyObject", [ "body" => $body, 'headers' => ['Content-Type' => 'application/json']]);
		if ($response->getStatusCode() == 202){ return true; } else{ return false; }

		//echo "\nResponse:".PHP_EOL; echo $response->getStatusCode().PHP_EOL; echo $response->getBody().PHP_EOL.PHP_EOL;
}

function deleteFile($fileName, $cdnNum, $folder){ //ese cdnnum está demás, ya quedó así por si acaso
	global $tenancy_id, $user_id, $thumbprint, $region, $key_location, $key_passphrase, $key_id, $namespace;

	//INICIALIZAR CONEXIÓN
		$handler = new CurlHandler();
		$stack = HandlerStack::create($handler);

		// place signing middleware after prepare-body so it can access Content-Length header
		$stack->after('prepare_body', Middleware::mapRequest('oci_signer_middleware'));

		$client = new Client([
		    'handler' => $stack
		]);

	//EJECUTAR INSTRUCCIONES
		$body = "{\"objectName\" : \"$fileName\",\"namespaceName\" : \"$namespace\",\"bucketName\" : \"$folder\"}";
		$response = $client->delete("https://objectstorage.$region.oraclecloud.com/n/$namespace/b/$folder/o/$fileName", [ "body" => $body, 'headers' => ['Content-Type' => 'application/json']]);
		if ($response->getStatusCode() == 204){ return true; } else{ return false; }
		
		//echo "\nResponse:".PHP_EOL; echo $response->getStatusCode().PHP_EOL; echo $response->getBody().PHP_EOL.PHP_EOL;
}

#$res = upload($_FILES['imagenes'], null, 1, "categorias", null, "jpg,pdf,png");
#print_r($res); echo'
#<form method="post" action="" enctype="multipart/form-data">
#<input name="imagenes[]" type="file" multiple="multiple" class="fileinput"/>
#<input type="submit" value="Publicar Imágenes">
#</form>';

	function decodeRes4Single($res){
		foreach ($res as $file_name => $result) {
			if ($result == true){ $file_uplodaded = $file_name; break; }
		}

		if ($result == true && !empty($file_uplodaded)){ return $file_uplodaded; } else{ return false; }
	}

	function res2csv($res){
		$images = null; $c=0; $coma=null;
		foreach ($res as $file_name => $result) {
            if ($result == true){
                $c+=1; if ($c>1){ $coma=";"; }
                $images .= $coma . $file_name;
            }
        }

        return $images;
	}

	function uploadCurriculum($file){
		global $alienBD, $fecha_actual, $accBD;

		#Obtener número de cuenta (solo persona, empresa no tiene habilitada esta función)
			$account_id = getAccountId();

		#Verifica que no haya otro curriculum ya almacenado
			//$ask4C = mysqli_query($accBD, "SELECT file_id, file FROM files WHERE file_type='1' AND acc_owner='$account_id'");
			//$sRes = mysqli_fetch_assoc($ask4C);
			$sRes=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT dats FROM accounts WHERE wid='$account_id'"));
			if (empty($sRes)){ return false; } $dats=json_decode($sRes['dats'], true, 512, JSON_BIGINT_AS_STRING);

			//Si ya hay otro curriculum, eliminar el viejo
				if (!empty(@$dats['cf'])){ //se debe borrar sí o sí para continuar (sino el gastadero se puede volver enorme en acrhivos basura)
					if (deleteFile($dats['cf'], null, "curriculums") == false){ return false; }
				}

		#Subir archivo
			$res = upload($file, null, 2, "curriculums", null, "pdf,docx,doc,odt,jpg,jpeg,png,gif");

			$link = false;
			if (!empty($res)){
				foreach ($res as $file_name => $result) {
					if ($result == true) {
						$file_name=mysqli_real_escape_string($accBD, $file_name);
						$dats['cf']=$file_name; $dats=mysqli_real_escape_string($accBD, json_encode($dats));

						if (mysqli_query($accBD, "UPDATE accounts SET dats='$dats' WHERE wid='$account_id'")){ return true; } else{ return false; } //se supone que hasta aquí llega y no debería seguir el foreach...
					} break;
				}
			}
	}

	function upFotos($files, $newIMGs){ global $fecha_actual;
	    $res = upload($files, "imagenes", 1, "productos", null, "jpg,jpeg,png,gif,bmp");
	    if (!empty($res)){
	        if (!empty($newIMGs)){ $counter=array_key_last($newIMGs); } else{
	            $counter=0; $newIMGs=array();
	        }

	        foreach ($res as $new_img => $upload_status) {
	            if ($upload_status == 1){ $counter++;
	                $newIMGs[$counter]['img'] = $new_img;
	                $newIMGs[$counter]['st'] = 1;
	                $newIMGs[$counter]['fc'] = $fecha_actual;
	            }
	        }
	    }

	    if (!empty($newIMGs)){ return $newIMGs; } else{ return null; }
	}
?>