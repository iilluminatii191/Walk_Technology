<?php $extract_get=0; $extract_post=0; $extract_order="core"; $modulo[1]="accounts"; $modulo[2]="mailing";
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

$acc=accId_BP(@$_GET['bus'], @$_GET['bridge']);
$code=random_int(11111111, 99999999);

mysqli_query($accBD, "INSERT INTO temp_confirmation_codes (account, code, date) VALUES ('$acc', '$code', '$fecha_actual')");
$authCode=mysqli_insert_id($accBD);

$data['to']=$acc; $data['code']=$code;
if (!sendmail(5, $data)){
    mysqli_query($accBD, "DELETE FROM temp_confirmation_codes WHERE id='$id'"); ?>
	<script>
		document.getElementById("sendCodeBtn").removeAttribute("disabled");
		document.getElementById("codeSendingMsg").innerHTML="No hemos podido enviar el código. Por favor intentalo nuevamente.";
		alert("No hemos podido enviar el código. Por favor intentalo nuevamente.");
	</script><?php exit();
}
?><script>
	document.getElementById("codeSendingMsg").innerHTML="Código de verificación enviado exitosamente al correo electrónico registrado.";
	document.getElementById("vf1").setAttribute("style", "");
	document.getElementById("vf2").setAttribute("style", "");
	document.getElementById("verifCode").setAttribute("required", "1");

    function confirmWtd(){
        $.ajax({
            type: 'POST', 
            url: 'confirm.php?auth=<?=urlencode(base64_encode(encode(encode(encode($authCode)))))?>&bus=<?=urlencode(@$_GET['bus'])?>&bridge=<?=urlencode(@$_GET['bridge'])?>',
            data: $('#rForm').serialize(),
            beforeSend: function () {
                document.getElementById("codeApprovalMsg").innerHTML="Verificando código...";
            },
            success: function (data){
                $("#terminal2").html(data);
            },
            error: function (data){
                document.getElementById("codeApprovalMsg").innerHTML="Ha ocurrido un error al verificar el código, por favor intenta nuevamente.";
            }
        });
    }
</script>