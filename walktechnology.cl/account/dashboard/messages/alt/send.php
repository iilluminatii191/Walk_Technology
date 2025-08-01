<?php
if (!isset($kill)){ $kill='<script>document.getElementById("msg'.@$_GET['id'].'").innerHTML=\'<span class="msg-from-message red-bg">Error al enviar el mensaje</span>\';</script>'; }
if (empty(@$_GET['code']) OR empty(trim(@$_POST['msgWriter']))){ exit('<script>var padre=document.getElementById("msgC1"); var baby=document.getElementById("msg'.@$_GET['id'].'"); padre.removeChild(baby);</script>'); } else{
	$modulo[0]="security"; $modulo[1]="accounts"; $modulo[2]="mailing"; $modulo[3]="messages";
	require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

	$code=decode(base64_decode($_GET['code']));
	if (!empty($code)){ $things=explode(";", $code);
		$msg=mysqli_real_escape_string($accBD, htmlspecialchars(trim(@$_POST['msgWriter'])));
		$c=0; foreach ($things as $key => $thing){ $c++;
			if ($c == 2){ $rol=$thing; } //rol
			else{ $msgId=mysqli_real_escape_string($accBD, htmlspecialchars(decode($thing))); } //n° msg
		}

		if (!empty($rol) && is_numeric($msgId) && !empty($msg)){
		    $oldDat=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT emisor_type, emisor, destinatario, asunto, mensajes FROM msg_center WHERE msg_id='$msgId'"));
		    if (!empty($oldDat)){
			    $mensajes=json_decode($oldDat['mensajes'], true, 512, JSON_BIGINT_AS_STRING);
			    $myKey=array_key_last($mensajes)+1; $lastKey=array_key_last($mensajes);

			    $lastMessageSeen=$mensajes[$lastKey]['visto'];

			    $mensajes[$myKey]['msg']=preg_replace("/[\r\n|\n|\r]+/","<br>",trim(@$_POST['msgWriter']));
			    $mensajes[$myKey]['date']=$fecha_actual;
			    $mensajes[$myKey]['visto']=false;
			    $mensajes[$myKey]['by']=$rol;

			    #AL ENVIAR ESTE MENSAJE, MARCAR LOS MENSAJES ENVIADOS POR LA OTRA PARTE COMO VISTOS Y ACTUALIZAR CACHÉ "MÍO"
			    	$reducCache=0; foreach ($mensajes as $key => $ct){
			    		if ($rol == "from"){ $antirol="to"; } elseif ($rol == "to"){ $antirol="from"; }
			    		if ($ct['by'] == $antirol){
			    			$mensajes[$key]['visto']=true;
			    			$reducCache+=1;
			    		}
			    	}

			    $jsonPack=mysqli_real_escape_string($accBD, json_encode($mensajes));
				if (!mysqli_query($accBD, "UPDATE msg_center SET mensajes='$jsonPack' WHERE msg_id='$msgId'")){ exit($kill); } else{
					if ($rol == "to" && $oldDat['emisor_type'] == 1){ $account=$oldDat['emisor']; $m=true; }
					elseif ($rol == "from"){ $account=$oldDat['destinatario']; $m=false; }
					else{ $noCache=true; }

					if ($reducCache > 0){
						if ($m == true){ $me=$oldDat['destinatario']; } else{ $me=$oldDat['emisor']; }
						$sandia=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cache FROM accounts WHERE wid='$me' FOR UPDATE"));
						$cacheMe=json_decode($sandia['cache'], true, 512, JSON_BIGINT_AS_STRING); unset($sandia);

						if (!empty($cacheMe['msgC'])){ $cacheMe['msgC']-=@$cache4me; }
						else{ $cacheMe['msgC']=0; }
						if ($cacheMe['msgC'] < 0){ $cacheMe['msgC']=0; }

						$jsonMe=mysqli_real_escape_string($accBD, json_encode($cacheMe));
						mysqli_query($accBD, "UPDATE accounts SET cache='$jsonMe' WHERE wid='$me'");
					}

					if (!isset($noCache)){ updateMsgCache($account); }
					if (!isset($disableMail) && $lastMessageSeen == true){ //Si el último mensaje fue visto, hay que notificar, si el último mensaje no ha sido visto, quiere decir que ya se le notificó pero aún no lo ha visto
						$mailDat['to']=$account; //$oldDat['destinatario']
						$mailDat['asunto']=$oldDat['asunto'];
						sendMail(7, $mailDat);
					}
				}
		    } else{ exit($kill); }
		} else{ exit($kill); }
	} else{ exit($kill); }
} if (!isset($noJS)){ ?>
<script>
	document.getElementById("msg<?=$_GET['id']?>").innerHTML='<span class="msg-from-message"><?=preg_replace("/[\r\n|\n|\r]+/", "<br>", trim(str_replace("'", "\'", @$_POST['msgWriter'])))?></span>';
	document.getElementById("msgWriter").value="";
	document.getElementById("msgWriter").focus();
</script>
<?php } ?>