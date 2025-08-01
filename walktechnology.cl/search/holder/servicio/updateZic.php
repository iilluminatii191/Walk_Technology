<?php
### CAMBIAR DIRECCIÓN O ZONA ###
if (!empty($_POST) && isset($_GET['cow']) && !empty(@$_GET['lechuza'])){
	$svZicLoad=true;
	require $_SERVER["DOCUMENT_ROOT"] . '/search/holder/zicMachine.php';

	#Retornar el control al shippingBlock
	###### OBTENER LOS DATOS DEL SERVICIO PARA PASARSELOS AL FBLOCK ######
		$svid=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['lechuza'])));
		$offer=mysqli_query($alienBD, "SELECT stock_loc, loc_type, adr_id, estructura, disponibilidad, price_configs, shipping_configs, agenda, walk_del FROM sv_plantillas WHERE t_id='$svid' AND estado=1");
		$data = mysqli_fetch_assoc($offer);

		$modals=json_decode($data['disponibilidad'], true, 512, JSON_BIGINT_AS_STRING);
		$price_configs=json_decode($data['price_configs'], true, 512, JSON_BIGINT_AS_STRING);

		if (session_logged($_COOKIE['walker_session'])){ $logged=true; }
	######################################################################
		$subtle=true; require "fulfillmentBlock.php";

	?><script>
		document.getElementById("zName1").innerHTML='<?=$zName?>';
		//document.getElementById("zn3").value='<?=base64_encode($zName)?>';

		document.getElementById("deltype").value='<?=$deltype?>';
		document.getElementById("delid").value='<?=$delid?>';
	</script><?php
} else{ echo "error"; } // print_r($_POST);
?>