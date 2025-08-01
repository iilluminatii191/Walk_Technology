<?php
if (isset($_GET['feel']) && !empty($_POST['account']) && !empty($_POST['mail'])){ } else{ exit('<script>alert("Lo sentimos, ha ocurrido un error interno. Por favor intenta nuevamente."); window.history.back(-1);</script>'); }
$extract_get=0; $extract_post=0; $extract_order="core"; $modulo[1]="accounts"; $modulo[2]="mailing";
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

$walker=$_POST['mail'];
if (validar_email($walker) == false){ exit(); } else{
    $acc=walkerSearchMail(mb_strtolower($walker), false);
    if (empty($acc)){ exit('<script>alert("Lo sentimos, ha ocurrido un error interno. Por favor intenta nuevamente."); window.history.back(-1);</script>'); }

    #VERIFICAR QUE EL EMAIL CON EL QUE SE INTENTA INICIAR SESIÓN ES EL MISMO AL QUE SE LE INTENTA CAMBIAR LA CLAVE
    $lregMail = login_reg("get_email", $_POST['account'], null);
    if ($lregMail != $walker){ exit('<script>window.location.href="/";</script>'); }

    if (session_logged($_COOKIE['walker_session'])){ exit('<script>window.location.href="/";</script>'); }
}
$code=random_int(11111111, 99999999);

mysqli_query($accBD, "INSERT INTO temp_confirmation_codes (account, code, date) VALUES ('$acc', '$code', '$fecha_actual')");
$authCode=mysqli_insert_id($accBD);

$data['to']=$acc; $data['code']=$code;
if (!sendmail(16, $data)){
	mysqli_query($accBD, "DELETE FROM temp_confirmation_codes WHERE id='$id'"); ?>
	<script>
		alert("No hemos podido enviar el código. Por favor intentalo nuevamente.");
		window.history.back(-1);
	</script><?php exit();
}
?><script>
document.getElementById("title").innerHTML="RECUPERAR CONTRASEÑA";
document.getElementById("subtitle").innerHTML='<img src="<?=$assetsLink?>images/check-circle-dark.svg" style="height: 20px; margin-top: -5px;"> &nbsp;Enviamos un código de 8 dígitos a tu e-mail. Escríbelo a continuación junto a tu nueva contraseña.';
document.getElementById("subtitle").setAttribute("class", "dark-font bold");
document.getElementById("subtitle").setAttribute("style", "margin: 8px 0px 17px 0px; line-height: 23px;");
document.getElementById("normalPass").innerHTML=''; //setAttribute("style", "display: none;");
document.getElementById("recoverPass").removeAttribute("style");
document.getElementById("makeMe1").setAttribute("required", "");
document.getElementById("makeMe1").setAttribute("autofocus", "");
document.getElementById("makeMe2").setAttribute("required", "");
document.getElementById("makeMe3").setAttribute("required", "");
document.getElementById("btnSubmit").setAttribute("value", "CONFIRMAR CAMBIO DE CLAVE");
document.getElementById("loading").setAttribute("style", "display: none;");
document.getElementById("errortxt").setAttribute("style", "display: none;");
document.getElementById("bananas").innerHTML='';
</script>