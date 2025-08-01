<?php if ($_GET['action'] != "deleteFile"){ if (empty($_POST) OR empty($_GET)){ exit(); } }
if (!isset($_GET['action']) OR !isset($_GET['id']) OR !isset($_GET['v1']) OR !isset($_GET['d'])){ exit(); }
$action=$_GET['action']; $id=htmlspecialchars($_GET['id']); $v1=htmlspecialchars($_GET['v1']); $d=htmlspecialchars($_GET['d']);
if (!is_numeric($id) OR $id <= 0){ exit(); }

#PARÁMETROS GLOBALES
$kill=PHP_EOL.'alert("Ha ocurrido un error, por favor intenta nuevamente."); window.history.back(1);';
function alert($msg){ exit(PHP_EOL.'alert("'.$msg.'");'); } require_once "conejo_blanco.php";
$modulo[1]="accounts"; $modulo[2]="mailing"; $modulo[3]="minifier"; $modulo[4]="dinero";
$modulo[5]="zonas"; $modulo[6]="profiles"; $modulo[7]="uploader"; $useOrdersDB=true;

#FUNCIONES
function chequearParticipacion($s, $r, $acc){
	if ($s == "s"){ //lado vendedor (sALES)
		if ($r['seller'] != $acc){ exit(); } return 1;
	} elseif ($s == "c"){ //lado Cliente
	    if ($r['customer'] != $acc){ exit(); } return 0;
	} else{ exit(); }
}
function od(){ global $_GET, $ordersBD; return mysqli_real_escape_string($ordersBD, htmlspecialchars($_GET['id'])); }
function getPedido($getExtra, $f){ global $ordersBD, $_GET; $od=od();
	if ($f == true){ $f="FOR UPDATE"; } else{ $f=null; }

	$d=mysqli_real_escape_string($ordersBD, htmlspecialchars(($_GET['d']+1)));

	$r=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT customer, seller, content".$getExtra." FROM requests WHERE req_id='$od' AND tipo='$d' $f")); if (empty($r)){ exit(); }
	return $r;
}

#ACCIONES
if ($action != "placeOrder"){ echo'<script>'; }
else{ if (empty($_POST['items'])){ echo'<script>'; } }

if ($action == "uploadFile" OR $action == "deleteFile"){

	$folder="request-attachments"; $tabla="requests"; $whereQ="req_id"; $quesquese="requerimiento";
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/reqUploadComs.php';

} elseif ($action == "updateValues" && !empty($_POST['valores'])){
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; $acid=accId_BP(@$_GET['bus'], @$_GET['bridge']);
	$r=getPedido(", valores", false); $s=chequearParticipacion($v1, $r, $acid);
	$valores=json_decode($r['valores'], true, 512, JSON_BIGINT_AS_STRING);
	$d=mysqli_real_escape_string($ordersBD, ($_GET['d']+1));

	if ($s == false){ //SI LA ACTUALIZACIÓN LA ESTÁ HACIENDO EL CLIENTE, VERIFICAR QUE SEA VÁLIDO
		if ($d == 2){ //INVÁLIDO, EL CLIENTE NO TIENE LA FACULTAD DE CAMBIAR LOS VALORES DE LA COTIZACIÓN
			echo "window.history.back(1);".PHP_EOL."alert('Lo sentimos, ha ocurrido un error al guardar los cambios. Por favor intenta nuevamente más tarde. Si el problema persiste por favor contáctanos.');</script>";
			exit();
		} elseif ($d == 3){
			#VÁLIDO, EL CLIENTE PUEDE CAMBIAR LOS VALORES SI ESTÁ NEGOCIANDO
		}
	}

	foreach ($_POST['valores'] as $itemKey => $data){
		if (!is_numeric($itemKey) OR empty($itemKey) OR empty($data) OR $itemKey < 0){ continue; }
		$valores[$itemKey]['s']=$s;

		$valores[$itemKey]['p']=moneyFormat($data['precio'], 0);
		if (isset($data['cantidad'])){ $ct=$data['cantidad'];
			if (is_numeric($ct) && $ct > 0){
				$valores[$itemKey]['c']=$ct;
			}
		}
	}

	$nSt=null;
	if ($s == true){ //si el vendedor es el que está actualizando los valores
		#ACTUALIZAR ESTADO DEL REQUERIMIENTO
		if ($d == 2){ //cotización
			$nSt=', estado=2'; //finalizado
		} elseif ($d == 3){ //negociación
			$nSt=', estado=1'; //en proceso
			#EL ESTADO PASA A FINALIZADO EN LA NEGOCIACIÓN CUANDO LA CONVIERTEN EN PEDIDO
		}
	}

	$ovs=$valores;
	$valores=mysqli_real_escape_string($ordersBD, json_encode($valores)); $rq=od();
	if (mysqli_query($ordersBD, "UPDATE requests SET valores='$valores'$nSt WHERE req_id='$rq'")){
		$data=array(); $data['id']=$rq;

		if ($s == true){ $otraParte="cliente"; $data['to']=$r['customer']; }
		else{ $otraParte="vendedor"; $data['to']=$r['seller']; }

		$content=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING);
        foreach ($content as $itK => $do){
            $data['items'][$itK]=@$do['cont'];

            if (isset($ovs[$itK])){
				if (isset($ovs[$itK]['p'])){ $data['items'][$itK]['dealPrice']=$ovs[$itK]['p']; }
				if (isset($ovs[$itK]['c'])){ $data['items'][$itK]['quantit']=$ovs[$itK]['c']; }
            }
        }

        sendmail($d.".2", $data);

		echo "window.location.href='?rq=".$_GET['id']."&d=".$_GET['d']."&s=".$_GET['v1']."&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']."&msg=Valores actualizados exitosamente. Ya notificamos al $otraParte de los cambios.';";
	} else{
		echo "window.history.back(1);".PHP_EOL."alert('Lo sentimos, ha ocurrido un error al guardar los cambios. Por favor intenta nuevamente más tarde. Si el problema persiste por favor contáctanos.');";
	}
} elseif ($action == "finishNeg"){
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; $acid=accId_BP(@$_GET['bus'], @$_GET['bridge']);
	$r=getPedido(", valores", false); $s=chequearParticipacion($v1, $r, $acid); $d=$_GET['d']+1;
	$rq=od();
	if ($s == false OR $d == 2){ exit("window.history.back(1);".PHP_EOL."alert('Lo sentimos, ha ocurrido un error al guardar los cambios. Por favor intenta nuevamente más tarde. Si el problema persiste por favor contáctanos.');</script>"); }

	if (mysqli_query($ordersBD, "UPDATE requests SET estado=2 WHERE req_id='$rq'")){
		//ACCIONAR ENVÍO DEL CORREO (es necesario???)

		echo "window.location.href='?rq=".$_GET['id']."&d=".$_GET['d']."&s=".$_GET['v1']."&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']."&msg=La negociación ha sido finalizada. Puedes convertirla en pedido oprimiendo el botón Generar Pedido.';";
	} else{
		echo "window.history.back(1);".PHP_EOL."alert('Lo sentimos, ha ocurrido un error al guardar los cambios. Por favor intenta nuevamente más tarde. Si el problema persiste por favor contáctanos.');";
	}
} elseif ($action == "placeOrder" && !empty($_POST['items'])){
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; $acid=accId_BP(@$_GET['bus'], @$_GET['bridge']);
	$r=getPedido(", valores", false); $s=chequearParticipacion($v1, $r, $acid); $d=$_GET['d']+1;
	$rq=od(); $content=json_decode($r['content'], true, 512, JSON_BIGINT_AS_STRING);

	if ($s == true OR ($_GET['d']+1) == 2){ } else{ //exit($kill);
		header("Location: /"); exit();
	}

	$backLink='/account/dashboard/tracking/request-detail/?rq='.urlencode($_GET['id']).'&d='.$_GET['d'].'&s='.$_GET['v1'].'&bus='.urlencode(@$_GET['bus']).'&bridge='.urlencode(@$_GET['bridge']).'&msg=';
	$pagar=0; $keep=array();

	$valores=json_decode($r['valores'], true, 512, JSON_BIGINT_AS_STRING);
	foreach ($_POST['items'] as $index => $itK){
		if ($itK == "shipping"){ continue; }
		if (!is_numeric($itK)){ continue; } $keep[$itK]=true;

		if (isset($valores[$itK]) && !empty(@$valores[$itK])){ //REEMPLAZAR DATOS DEL CONTENT CON LOS VALORES ACTUALIZADOS (EL FORMATO DE CONTENIDO ES EL MISMO TANTO PARA COTIZACIÓN COMO PARA PEDIDO)
            $content[$itK]['cont']['unitPri']=$valores[$itK]['p'];
            $content[$itK]['vend']=$r['seller'];
            $content['shipping'][$r['seller']]['ac'][0]['items'][]=$itK;

            if (isset($valores[$itK]['c']) && !empty($valores[$itK]['c'])){
            	$content[$itK]['cont']['quantit']=$valores[$itK]['c'];
            	$content[$itK]['cont']['totalPr']=$valores[$itK]['p']*$valores[$itK]['c'];
            } else{
            	$content[$itK]['cont']['totalPr']=$valores[$itK]['p'];
            }

            $pagar+=@$content[$itK]['cont']['totalPr'];
		}
	}

	#CONSERVAR SOLO LOS ÍTEMS SELECCIONADOS PARA EL PEDIDO
	foreach ($content as $itemK => $dt){
		if ($itemK == "shipping"){ continue; }
		if (!isset($keep[$itemK])){ unset($content[$itemK]); }
	}

    #ALMACENAR PEDIDO
    	$customer=$r['customer']; $myid=getAccountId(); if ($pagar == 0){ $st=2; } else{ $st=0; }
		$pedido=$content; $pedido = mysqli_real_escape_string($ordersBD, json_encode($pedido));
	    mysqli_query($ordersBD, "INSERT INTO pedidos (customer, auth_by, estado, content_original, total, content, submit_date, req_father) VALUES ('$customer', '$myid', '$st', '$pedido', '$pagar', '$pedido', '$fecha_actual', '$rq')");
	    $genOrderId=mysqli_insert_id($ordersBD);

	    $authKey="p-".$genOrderId."-".encode(decode(@$_GET['bus']))."-".encode(decode(@$_GET['bridge'])).";";

    #GENERAR ORDEN DE PAGO (SI APLICA)
        if ($pagar > 0){
            if (@$genOrderId > 0) {
                $result = array();
                $ch = curl_init("ip.paylink/create.php?order=".encode($genOrderId));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_HEADER, 0);
                $result = curl_exec($ch);
                curl_close($ch);

                $result = json_decode($result, true, 512, JSON_BIGINT_AS_STRING);
                $payOrder = $result['result'];

                if ($payOrder == '0'){
                	//exit("window.location.href='".$backLink."Ha ocurrido un error al generar la orden de pago. Por favor intenta nuevamente más tarde.';</script>");
                	header("Location: ".$backLink."Ha ocurrido un error al generar la orden de pago. Por favor intenta nuevamente más tarde."); exit();
                }

                $payLog=array();
                $payLog[0]['id']=$payOrder; $payLog[0]['st']=false; $payLog[0]['dt']=$fecha_actual;
                $payLog=mysqli_real_escape_string($ordersBD, json_encode($payLog));
                mysqli_query($ordersBD, "UPDATE pedidos SET pay_log='$payLog' WHERE order_id='$genOrderId'");

                #ENVIAR CORREO CON INFORMACIÓN SOBRE CÓMO PROCEDER CON EL PAGO (SI EL PEDIDO LO GENERÓ EL VENDEDOR)
	                if ($s == true){
	                	$data['to']=$customer;
	                	$data['id']=$genOrderId; $data['rqCont']=$content; //$data['seller'] activa la plantilla de envío al vendedor
	                	sendmail(1.01, $data);
	                }
            } else{
            	//exit("window.location.href='".$backLink."Ha ocurrido un error al generar el pedido. Por favor intenta nuevamente más tarde, si el problema persiste por favor contáctanos.';</script>");
            	header("Location: ".$backLink."Ha ocurrido un error al generar el pedido. Por favor intenta nuevamente más tarde, si el problema persiste por favor contáctanos."); exit();

                //exit("alert(''); history.back(-1);</script>");
            }
        }

    #REDIRIGIR
    if ($s == true){ //redirige al detalle del requerimiento con el mensaje de pedido creado exitosamente
    	$backLink=$backLink."Pedido generado exitosamente. Le enviamos un correo al cliente con las instrucciones e información del pedido.";
    } else{ //redirigir al paylink
        $finishURL = "//www.walktechnology.cl/transac-flow/checkout/result/?authKey=".encode($authKey);
        if (!empty(@$payOrder)){ //ya viene codificado
            $backLink="/transac-flow/checkout/payment/?id=".urlencode($payOrder)."&auth=".urlencode(base64_encode(encode($finishURL)));
        }
    }

    //echo "window.location.href='".$backLink."';";
    header("Location: $backLink"); exit();
} else{ exit($kill); }
echo'</script>'; ?>