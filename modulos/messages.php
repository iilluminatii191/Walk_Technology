<?php

function createMessage($asunto, $remitente, $destinatario, $mensaje, $section, $notification){
	global $accBD, $fecha_actual; $visitor_id=getWalkerId();

	$asunto=mysqli_real_escape_string($accBD, htmlspecialchars(trim($asunto)));
	$remitente=mysqli_real_escape_string($accBD, $remitente);
	$destinatario=mysqli_real_escape_string($accBD, $destinatario);
	$section=mysqli_real_escape_string($accBD, htmlspecialchars(trim($section)));

	$msgArray[0]['msg']=preg_replace("/[\r\n|\n|\r]+/","<br>",htmlspecialchars(trim($mensaje)));
	$msgArray[0]['date']=$fecha_actual; $msgArray[0]['visto']=false; $msgArray[0]['by']="from";
	$mensajes=mysqli_real_escape_string($accBD, json_encode($msgArray));

	mysqli_query($accBD, "INSERT INTO msg_center (emisor_type, emisor, destinatario, f_envio, last_mod_date, asunto, mensajes, visitor_id, created_from) VALUES ('1', '$remitente', '$destinatario', '$fecha_actual', '$fecha_actual', '$asunto', '$mensajes', '$visitor_id', '$section')");
	$msgId=mysqli_insert_id($accBD);

	if ($msgId != null){
		updateMsgCache($destinatario);
		if ($notification == true){
			$data['to']=$destinatario; $data['asunto']=$asunto; //$data['msg']=$msgId;
			sendmail(4, $data);
		}
	}

	return @$msgId;
}

function updateMsgCache($account){
	global $accBD;

	$sandia=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cache FROM accounts WHERE wid='$account'"));
	$cache=json_decode($sandia['cache'], true, 512, JSON_BIGINT_AS_STRING); unset($sandia);
	if (!empty($cache['msgC'])){ $cache['msgC']+=1; }
	elseif (@$cache['msgC'] < 0){ $cache['msgC']=1; }
	else{ $cache['msgC']=1; }

	$jsonPack=mysqli_real_escape_string($accBD, json_encode($cache));
	mysqli_query($accBD, "UPDATE accounts SET cache='$jsonPack' WHERE wid='$account'");
}

#EN DESUSO, LLAMAR EN CAMBIO A: require "C:/xampp/htdocs" . '/formatMensajes.php'; echo $dd;
function formatMensajes($mensajes, $rol){
	if (!empty($mensajes)){
	    $dd=null; foreach ($mensajes as $key => $msgDat){ $lastKey=$key;
	        if ($rol == "to"){
	            if ($msgDat['by'] == "from"){ $by="to"; } else{ $by="from"; }
	        } else{
	            if ($msgDat['by'] == "from"){ $by="from"; } else{ $by="to"; }
	        }
	        $dd.='<div class="msg-'.$by.'-container"><span class="msg-'.$by.'-message">'.nl2br($msgDat['msg']).'</span></div>';

	        if ($msgDat['visto'] == false){
	            if ($rol == "to"){ if ($msgDat['by'] == "from"){ $cache4me+=1; $mensajes[$key]['visto']=true; } else{ $cache4he+=1; } }
	            else{ if ($msgDat['by'] == "to"){ $cache4me+=1; $mensajes[$key]['visto']=true; } else{ $cache4he+=1; } }
	        }
	        
	        //if ($msgDat['visto'] == false){ $unreaded+=1; }
	    } return $dd;
	} else{ return null; }
}

?>