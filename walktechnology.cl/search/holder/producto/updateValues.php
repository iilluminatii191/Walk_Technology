<?php
if (!empty($_POST) && isset($_POST['seller']) && isset($_POST['cantidad'])){
	if ($_POST['cantidad'] <= 0){ //si la cantidad es menor o igual a 0
		echo"<script>
			document.getElementById('subtotal').innerHTML='Error';
			document.getElementById('savingC').innerHTML='Error';
			document.getElementById('shippingVal').innerHTML='Error';
			document.getElementById('finalPrice').innerHTML='---';
			//document.getElementById('finishButtons').setAttribute('style', 'display: none !important;');
			document.getElementById('msg').innerHTML='<center><h4 style=\'font-family: Titillium-Bold;\'>La cantidad a comprar debe ser mayor a 0</h4></center>';
		</script>";
	} else{
		$modulo[0]="security"; $modulo[1]="sell-items"; $modulo[2]="dinero"; $modulo[3]="address";
		require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
		$invId=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_POST['seller'])));

		$data=null; $data=array(); $data=getPrInvPrice($invId, $_POST['cantidad'], true);
		if (!empty($data)){ $maxStock=$data[3];
		    if (!is_infinite($data[3]) && !empty($maxStock) && $_POST['cantidad'] > $data[3]){
		    	$msg='<center class="dark-bg" style="border: 3px solid #fefaff"><h4 style="font-family: Titillium-Bold;">El stock del vendedor es de '.$maxStock.' '.$_POST['unit'].'</h4><h5>Si llegaste a un acuerdo de compra con el vendedor y este puede soportar la venta por '.$_POST['cantidad'].' '.$_POST['unit'].', puedes continuar con la compra.<br>De lo contrario, la transacción podría ser rechazada por el vendedor.</h5></center>';
		    } else{ $msg=null; } ?>

			<script><?php echo"
				document.getElementById('subtotal').innerHTML='$".number_format($data[0], 0, ',', '.')."';
				document.getElementById('savingC').innerHTML='$".number_format($data[1], 0, ',', '.')."';
				document.getElementById('finalPrice').innerHTML='$".number_format($data[2], 0, ',', '.')."';
				document.getElementById('finishButtons').setAttribute('style','display: flex;');
				document.getElementById('shippingVal').innerHTML='Calculando...';
				document.getElementById('msg').innerHTML='".$msg."';"; ?>

				var bb = document.getElementById('shippingId').value;
            	$.ajax({
					type: 'POST', 
					url: 'shippingBlock.php?dirSelected='+bb,
					data: $('#fulfillmentConfigs').serialize(),
					beforeSend: function () {
					    $("#sBlock").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Recalculando 🧮</h1></div><div style='margin-top: -13px;'><h3 class='marg-0' style='line-height: 29px;'><center>Espera mientras recalculamos los precios de envío...</center></h3></div></div>");
					},
					success: function (data){ //window.location.hash = '#focusme';
					    $("#sBlock").html(data);

						var a = document.getElementById('shippingMethod').value;
						var b = document.getElementById('shippingId').value;
						var c = document.getElementById('shippingAmount').value;
						updateShipping(a, b, c);
					},
					error: function (data){
					    $("#sBlock").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");

		            	var ahorro = document.getElementById('savingC').innerHTML;
		            	ahorro = ahorro.replace(/\$/g,'');
		            	ahorro = ahorro.replace(/\./g,''); ahorro = ahorro.replace(/\,/g,'');
		            	ahorro = (ahorro == null || ahorro == undefined || ahorro == "" || ahorro == "...") ? 0 : ahorro;

		            	var total = document.getElementById('subtotal').innerHTML;
		            	total = total.replace(/\$/g,'');
		            	total = total.replace(/\./g,''); total = total.replace(/\,/g,'');
		            	total = (total == null || total == undefined || total == "" || total == "...") ? 0 : total;
		            	var finalPrice = (parseInt(total) - parseInt(ahorro));

						document.getElementById('shippingMethod').value='';
						document.getElementById('shippingId').value='';
						document.getElementById('shippingAmount').value='';
						document.getElementById('shippingVal').innerHTML="Error al calcular valor de envío";
						document.getElementById('finalPrice').innerHTML=formatNumber.new(finalPrice, "$");
					}
				});

				document.getElementById('res').innerHTML='';
			</script><?php
		} else{ echo"error"; }
	}
} else{ echo "error"; }
?>