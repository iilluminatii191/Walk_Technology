<?php
if (!empty($_POST['verifCode']) && isset($_GET['auth'])){ } else{ exit('<script>document.getElementById("codeApprovalMsg").innerHTML="Error desconocido.";</script>'); }
$extract_get=0; $extract_post=0; $extract_order="core"; $modulo[1]="accounts"; $modulo[2]="mailing";
$modulo[3]="dinero"; require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

$acc=accId_BP(@$_GET['bus'], @$_GET['bridge']);
$id=mysqli_real_escape_string($alienBD, decode(decode(decode(base64_decode($_GET['auth'])))));

if (!is_numeric($id)){ exit('<script>document.getElementById("codeApprovalMsg").innerHTML="Error desconocido..";</script>'); }

$res=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT account, code, tries, date FROM temp_confirmation_codes WHERE id='$id'"));
if (empty($res) OR $acc != @$res['account']){ exit('<script>document.getElementById("codeApprovalMsg").innerHTML="Error desconocido...";</script>'); }

if (strtotime($res['date']) > strtotime($fecha_actual)){
	exit('<script>document.getElementById("codeApprovalMsg").innerHTML="El código ingresado expiró. Solicita uno nuevo."; document.getElementById("sendCodeBtn").removeAttribute("disabled");</script>');
}

if (!empty($_POST['amount']) && !empty($_POST['bcData']['bco']) && !empty($_POST['bcData']['ntp']) && !empty($_POST['bcData']['ncta']) && !empty($_POST['bcData']['nm']) && !empty($_POST['bcData']['nid']) && !empty($_POST['bcData']['mail'])){ } else{ exit('<script>document.getElementById("codeApprovalMsg").innerHTML="Debes completar todo el formulario para continuar"; alert("Debes completar todo el formulario para continuar");</script>'); }

if ($res['code'] == $_POST['verifCode']){ ?>
	<script>
		document.getElementById("codeApprovalMsg").innerHTML="PROCESANDO RETIRO... Por favor espera un momento y <b><u>NO CIERRES LA PÁGINA</u></b> (esto podría tardar un momento).";
		document.getElementById("confirmBtn").setAttribute("disabled", "");
	</script><?php

	$_POST['acc']=encode($acc); $_POST['amount']=moneyFormat($_POST['amount'], 0);

	$ch = curl_init("ip.paylink/new_rq_Retiro.php");
	curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($_POST));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_VERBOSE, 0);
	$result = curl_exec($ch);
	curl_close($ch);

	if ($result == true){
		$data['to']=$acc; $data['bcData']=$_POST['bcData']; $data['am']=$_POST['amount'];
		sendmail(6, $data); ?>
		<script>document.getElementById("codeApprovalMsg").innerHTML="Solicitud confirmada. Redirigiendo...";</script><?php
		mysqli_query($accBD, "DELETE FROM temp_confirmation_codes WHERE id='$id'"); ?>
		<script>window.location.href="../?bus=<?=urlencode(@$_GET['bus'])?>&bridge=<?=urlencode(@$_GET['bridge'])?>&msg=Retiro solicitado exitosamente. Hemos enviado un comprobante al e-mail registrado.";</script><?php
	} else{ ?>
		<script>
			document.getElementById("confirmBtn").removeAttribute("disabled");
			document.getElementById("codeApprovalMsg").innerHTML="Ha ocurrido un error al solicitar el retiro, por favor intentalo nuevamente.";
		</script><?php
	}
} else{
	$tries+=1;
	if ($tries == 3){
		mysqli_query($accBD, "DELETE FROM temp_confirmation_codes WHERE id='$id'"); ?>
		<script>
			document.getElementById("sendCodeBtn").removeAttribute("disabled");
			document.getElementById("codeApprovalMsg").innerHTML="Has excedido el número máximo de intentos fallidos, por favor solicita un nuevo código.";
		</script><?php
	} else{
		mysqli_query($accBD, "UPDATE temp_confirmation_codes SET tries='$tries' WHERE id='$id'");
		$leftTries=3-$tries; ?>
		<script>
			document.getElementById("sendCodeBtn").setAttribute("disabled", "");
			document.getElementById("codeApprovalMsg").innerHTML="El código ingresado es incorrecto. <?=$leftTries?> intentos restantes.";
		</script><?php
	}
} ?>