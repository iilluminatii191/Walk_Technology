<?php
$continue=true;
if (isset($_POST['cantidad'])){ if ($_POST['cantidad'] <= 0){ $continue=false; } else{ $gotQuant=true; } }

if (isset($_POST['sellerOpts']) && isset($_POST['seller']) && $continue == true){
    $extract_get = 0; $extract_post = 0; $extract_order="core";
    $modulo[1] = "security"; $modulo[2] = "zonas"; $modulo[3] = "dinero"; $modulo[4] = "sell-items";
    require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

    $result=svDynamicPrice_Calc(decode($_POST['seller']), @$_POST['sellerOpts'], @$_POST['agenda'], @$_POST['modalidades']);
    if (isset($gotQuant)){
    	$result*=$_POST['cantidad'];
    }
    if ($result == null){
    	echo"<h4 class='marg-0'><b>Lo sentimos, ha ocurrido un error 😥.</b><br>Por favor reinicia la página e intenta nuevamente.</h4>"; ?>
    	<script>document.getElementById("shoppingBtns").style.display="none";</script><?php
    } elseif ($result == -12){
    	echo"<h4 class='marg-0'><b>No tenemos información suficiente para calcular el precio automáticamente.</b><br>Si quieres continuar, enviaremos una solicitud al vendedor para que cotice el servicio solicitado.</h4>
    	<input type='hidden' name='price' value=''>"; ?>
    	<script>document.getElementById("shoppingBtns").style.display="block";</script><?php
    } elseif ($result == -13){
    	echo"<h4 class='marg-0'><b>El formulario no está completo.</b><br>Verifícalo e intenta nuevamente.</h4>"; ?>
    	<script>document.getElementById("shoppingBtns").style.display="none";</script><?php
    } else{
    	echo '<span style="font-size: 1.5625rem;" class="marg-0 displayBlock">Para tí quedaría en...</span>
    	<span class="marg-0 displayBlock" style="font-family: Titillium-Bold; font-size: 2.5rem; letter-spacing: .056em; margin-top: -15px !important;" id="svPrResult">$ '.number_format($result, 0, ',', '.').'</span>
    	<input type="hidden" id="svPrResNum" value="'.$result.'">'; ?>
    	<script>
    		document.getElementById("shoppingBtns").style.display="block";

			var naranja = document.getElementById("shippingPrice").value;
			var total = document.getElementById('svPrResNum').value;
			var agPrice = document.getElementById('agPrice').value;
			if (total != null && naranja != null){
				total = (total == null || total == undefined || total == "" || total == "...") ? 0 : total;
				naranja = (naranja == null || naranja == undefined || naranja == "" || naranja == "...") ? 0 : naranja;
				agPrice = (agPrice == null || agPrice == undefined || agPrice == "" || agPrice == "...") ? 0 : agPrice;
				var finalPrice = (parseInt(total) + parseInt(naranja) + parseInt(agPrice));

				document.getElementById("svPrResult").innerHTML=formatNumber.new(finalPrice, "$");
			}
    	</script><?php
    }
} else{
	echo "<h4 class='marg-0'><b>El formulario no está completo, o algunos datos son erróneos.</b><br>Verifícalo e intenta nuevamente.</h4>";?>
    	<script>document.getElementById("shoppingBtns").style.display="none";</script><?php
}
?>