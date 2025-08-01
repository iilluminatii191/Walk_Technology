<?php
###########################
## VIÑEDO DB V1 - 01/2022
###########################
$reply=array(); require "fundos.php";

if (empty(@$_POST)){ $reply['e'][]="epa"; exit(json_encode($reply)); }
if (empty(@$_GET['llave'])){ $reply['e'][]="nk"; exit(json_encode($reply)); }
if ($_GET['llave'] != "miskamuskamikimaus"){ $reply['e'][]="ik"; exit(json_encode($reply)); }
if (empty(@$_POST['fundo'])){ $reply['e'][]="nf"; exit(json_encode($reply)); }
if (!isset($fundos[@$_POST['fundo']])){ $reply['e'][]="if"; exit(json_encode($reply)); }
if (empty(@$_POST['action'])){ $reply['e'][]="nac"; exit(json_encode($reply)); }

if (@$_POST['action'] == "SELECT"){ $toSend=array();
	if (empty(@$_POST['what'])){ $reply['e'][]="nw"; exit(json_encode($reply)); }
	$toSend['what']=htmlspecialchars($_POST['what']);
	if (empty($_POST['usrId'])){ $reply['e'][]="nui"; exit(json_encode($reply)); }
	$toSend['usrId']=htmlspecialchars($_POST['usrId']);

	if (!empty(@$_POST['mes']) && !empty(@$_POST['ano'])){ //para lectura de movimientos
		$mesFix=array(); $mesFix[1]='01'; $mesFix[2]='02'; $mesFix[3]='03'; $mesFix[4]='04'; $mesFix[5]='05';
		$mesFix[6]='06'; $mesFix[7]='07'; $mesFix[8]='08'; $mesFix[9]='09'; $mesFix[10]='10'; $mesFix[11]='11'; $mesFix[12]='12';
		if (!isset($mesFix[$_POST['mes']])){ $reply['e'][]="inm"; exit(json_encode($reply)); } //invalid month

		$toSend['periodoM']=$mesFix[$_POST['mes']];
		$toSend['periodoY']=htmlspecialchars($_POST['ano']);
	}

	foreach ($fundos[$_POST['fundo']] as $storeId => $backups){
		foreach ($backups as $backupId => $direccion){
			$result = array(); //echo $storeId."-".$backupId.";";

			$ch = curl_init($direccion."/ask/?robotnm=".$storeId.$backupId);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_HEADER, false);
			curl_setopt($ch, CURLOPT_FAILONERROR, true);
			curl_setopt($ch, CURLOPT_FORBID_REUSE, true);
			curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($toSend));
			$result = curl_exec($ch); //echo $result;
			curl_close($ch);

			$res = json_decode($result, true, 512, JSON_BIGINT_AS_STRING);
			if (isset($res['r'])){ exit($result); } //va como json, se omiten errores que hayan ocurrido en el handler
			elseif (isset($res['e']['noExiste'])){ $doContinue=true; break; } //no está en esta tienda, buscar en la siguiente

			if (empty($result)){ $reply['e'][]="e-r"; } //indicar que algun servidor no arrojó respuesta o hubo un error (sin detalle, por si acaso)
			else{
				#INCLUIR ERRORES SI HUBIERAN
					if (!empty(@$res['e'])){
						foreach ($res['e'] as $ekey => $error){
							$reply['e'][]=$error;
						}
					}

				#CONTINUAR
					$doContinue=true; break;
			}
		}

		if (isset($doContinue)){ unset($doContinue); continue; }
	}

	$reply['e'][]="ne";
	exit(json_encode($reply)); //si llegamos a este punto, es porque no se obtuvieron resultados

} elseif (@$_POST['action'] == "INSERT"){
	// code...
} elseif (@$_POST['action'] == "DELETE"){
	// code...
} elseif (@$_POST['action'] == "UPDATE"){
	if (@$_POST['fundo'] != "money"){ //solo se permite si no estamos interactuando con la money
		
	}
} else{ $reply['e'][]="iac"; echo json_encode($reply); exit(); }

?>