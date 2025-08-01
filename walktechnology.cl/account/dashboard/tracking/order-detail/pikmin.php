<?php if (empty($_POST) OR empty($_GET)){ exit(); }

if ($_POST['orderId'] == $_GET['od'] && $_POST['s'] == $_GET['s'] && !empty($_POST['message'])){
	$modulo[1] = "accounts"; $modulo[2]="messages"; $modulo[3]="mailing"; $useOrdersDB=true;
	require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	if (!isset($subtleSide)){ $acid=accId_BP(@$_GET['bus'], @$_GET['bridge']); }
	$acc=$acid;

	#OBTENER PEDIDO Y VERIFICAR PARTICIPACIÓN
	if (isset($makemeRequest)){
		$qFrom="requests"; $qWhere="req_id"; $sellerQ=" seller,";
	} else{ $qFrom="pedidos"; $qWhere="order_id"; $msgTitle="Pedido"; $sellerQ=null; }

	$od=mysqli_real_escape_string($ordersBD, htmlspecialchars($_GET['od']));
	$r=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT customer,$sellerQ content, message_link FROM $qFrom WHERE $qWhere='$od'"));
	if (empty($r)){ exit(); } $content=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING);

		#COTEJAR PARTICIPACIÓN EN EL PEDIDO (SEGÚN EL PTO. DE VISTA REQUERIDO)
		if (!isset($makemeRequest)){
			if ($_GET['s'] == "s"){ //lado vendedor (sALES)
			    foreach ($content as $key => $value){ if ($value['vend'] == $acc){ $auth=true; break; } }
			    if (!isset($auth)){ exit(); } $s=1;
			} elseif ($_GET['s'] == "c"){ //lado Cliente
			    if ($r['customer'] != $acc){ exit(); } $s=0;
			} else{ exit(); }
		} else{
			if ($_GET['s'] == "s"){ //lado vendedor (sALES)
				if ($r['seller'] != $acc){ exit(); } $s=1;
			} elseif ($_GET['s'] == "c"){ //lado Cliente
			    if ($r['customer'] != $acc){ exit(); } $s=0;
			} else{ exit(); }
		}

	#DETERMINAR NÚMERO DEL VENDEDOR (verificación de seguridad)
		if (!isset($makemeRequest)){
			if (!isset($subtleSide)) {
		        $display=array(); foreach ($content as $key => $data){
		            $thisSeller=@$data['vend']; unset($data['vend']);
		            if (isset($bindSeller) && $bindSeller != $thisSeller){ continue; }

		            //if (!isset($display[$thisSeller])){ $newK=1; }
		            //else{ $newK=array_key_last(@$display[$thisSeller])+1; }
		            //$display[$thisSeller][$newK]=$data;
		            $display[$thisSeller][$key]=$data;
		        }
		        $cc=0; foreach ($display as $seller => $ct){ $cc++;
		        	if ($cc == $_GET['id']){ $sellerId=$seller; break; }
		        } if (!isset($sellerId) OR empty($sellerId)){ exit(); }
		        //$sellerId=mysqli_real_escape_string
			} //sino se define antes de llamar al pikmin
		} else{
			$sellerId=$r['seller'];
		}

	#VERIFICAR SI YA EXISTE HILO DE MENSAJE
        $exist=false; $msgs=json_decode($r['message_link'], true, 512, JSON_BIGINT_AS_STRING);
	    if (!empty($msgs)){
	        foreach ($msgs as $seller => $msgId){ if ($sellerId == $seller){ $exist=true; break; } }
	    }

	#CREAR HILO SI NO EXISTE, O ENVIAR MENSAJE SI YA EXISTE
	    if ($exist == false){
	    	if ($s == false){ //lado cliente
	    		$remitente=$acid; $destinatario=$sellerId;
	    	} else{ //lado vendedor (el acid debería corresponder a su id de vendedor, sino, simplemente se van a producir errores o directamente no se le mostrará el hilo del mensaje por no corresponder a la cuenta)
	    		$remitente=$acid; $destinatario=$r['customer'];
	    	}

	    	$msgId=createMessage("$msgTitle #".$_GET['od'], $remitente, $destinatario, $_POST['message'], "1", true);
	    	if (!empty($msgId)){
				#ACTUALIZAR MESSAGE_LINK
				    $msgs[$sellerId]=$msgId; $newMsgLink=mysqli_real_escape_string($ordersBD, json_encode($msgs));
				    mysqli_query($ordersBD, "UPDATE $qFrom SET message_link='$newMsgLink' WHERE $qWhere='$od'");

				if (!isset($subtleSide)){
					?><script>
						document.getElementById("msg<?=$_GET['id']?>-<?=$_GET['counter']?>").innerHTML='<span class="msg-from-message"><?=preg_replace("/[\r\n|\n|\r]+/", "<br>", trim(@$_POST['message']))?></span>';
						document.getElementById("msgInput<?=$_GET['id']?>").value="";
						document.getElementById("msgInput<?=$_GET['id']?>").focus();
					</script><?php
				} else{ $okSend=true; }
	    	}
	    } else{
			#DETERMINAR ROL EN EL MENSAJE
				$msgId=mysqli_real_escape_string($accBD, htmlspecialchars($msgId));
				$dat=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT emisor_type, emisor, destinatario FROM msg_center WHERE msg_id='$msgId'"));
				if (!empty($dat)){
				    if ($dat['destinatario'] == $acid){ $me=$acid; $he=$dat['emisor']; $rol="to"; }
				    elseif ($dat['emisor_type'] == 1 && $dat['emisor'] == $acid){ $me=$acid; $he=$dat['destinatario']; $rol="from"; }
				    else{ echo @$back; exit(); } //?? (no se porque le puse $back, supongo que iba a ser un alert o algo así)
				} else{ echo @$back; exit(); }

			#ENVIAR MENSAJE
				$_GET['code']=base64_encode(encode(encode($msgId).";".$rol));
				$_POST['msgWriter']=$_POST['message']; $noJS=true;
				if (!isset($subtleSide)){
					$kill='<script>document.getElementById("msg'.$_GET['id'].'-'.$_GET['counter'].'").innerHTML=\'<span class="msg-from-message red-bg">Error al enviar el mensaje</span>\';</script>';
				} else{ $kill=null; }
				require $_SERVER['DOCUMENT_ROOT']."/account/dashboard/messages/alt/send.php";

			#SELLADO DEL MENSAJE EN LA UI
			if (!isset($subtleSide)){ ?>
				<script>
					document.getElementById("msg<?=$_GET['id']?>-<?=$_GET['counter']?>").innerHTML='<span class="msg-from-message"><?=preg_replace("/[\r\n|\n|\r]+/", "<br>", trim(str_replace("'", "\'", @$_POST['message'])))?></span>';
					document.getElementById("msgInput<?=$_GET['id']?>").value="";
					document.getElementById("msgInput<?=$_GET['id']?>").focus();
				</script><?php
			} else{ $okSend=true; }
	    }
	#FIN DE LA TRANSMISIÓN :)
} else{ exit(); }
?>