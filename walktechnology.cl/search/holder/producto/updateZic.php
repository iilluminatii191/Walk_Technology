<?php
### CAMBIAR DIRECCIÓN O ZONA ###
if (!empty($_POST) && isset($_GET['cow'])){
	require $_SERVER["DOCUMENT_ROOT"] . '/search/holder/zicMachine.php';

	#Retornar el control al shippingBlock ?>
	<script>
		document.getElementById("zName1").innerHTML='<?=$zName?>';
		document.getElementById("zName2").innerHTML='<?=$zName?>';
		document.getElementById("zn3").innerHTML='<?=$zName?>';
		document.getElementById("zn3").value='<?=base64_encode($zName)?>';

		document.getElementById("deltype").value='<?=$deltype?>';
		document.getElementById("delid").value='<?=$delid?>';

		var a = document.getElementById('shippingMethod').value;
		var b = document.getElementById('shippingId').value;
		var c = document.getElementById('shippingAmount').value;

	    var ahorro = document.getElementById('savingC').innerHTML;
	    ahorro = ahorro.replace(/\$/g,'');
	    ahorro = ahorro.replace(/\./g,''); ahorro = ahorro.replace(/\,/g,'');
	    ahorro = (ahorro == null || ahorro == undefined || ahorro == "" || ahorro == "...") ? 0 : ahorro;

	    var total = document.getElementById('subtotal').innerHTML;
	    total = total.replace(/\$/g,'');
	    total = total.replace(/\./g,''); total = total.replace(/\,/g,'');
	    total = (total == null || total == undefined || total == "" || total == "...") ? 0 : total;
	    var finalPrice = (parseInt(total) - parseInt(ahorro));

        $.ajax({
			type: 'POST', 
			url: 'shippingBlock.php?shm='+a+'&shid='+b+'<?=@$opt?>',
			data: $('#fulfillmentConfigs').serialize(),
			beforeSend: function () {
			    $("#sBlock").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Recalculando 🧮</h1></div><div style='margin-top: -13px;'><h3 class='marg-0' style='line-height: 29px;'><center>Espera mientras recalculamos los precios de envío...</center></h3></div></div>");
			},
			success: function (data){ //window.location.hash = '#focusme';
			    $("#sBlock").html(data);
				updateShipping(a, b, c);
			},
			error: function (data){
			    $("#sBlock").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
				document.getElementById('shippingMethod').value='';
				document.getElementById('shippingId').value='';
				document.getElementById('shippingAmount').value='';
				document.getElementById('shippingVal').innerHTML="Error al calcular valor de envío";
				document.getElementById('finalPrice').innerHTML=formatNumber.new(finalPrice, "$");
			}
		});
	</script><?php
} else{ echo "error"; } // print_r($_POST);
?>