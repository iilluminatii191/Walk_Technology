<?php
$bad="<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Hmm, algo anda mal 🤔</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Intenta reiniciar la página</h3></div></div>";
if (empty($_GET)){ exit($bad); }

$extract_get=0; $extract_post=0; $extract_order="core"; $modulo[1]="security"; $modulo[2]="accounts";
$modulo[3]="zonas"; $modulo[4]="dinero"; $modulo[5]="sell-items"; $modulo[6]="profiles";
$modulo[7]="transactions"; $modulo[8] = "address"; $modulo[9] = "dates";
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

if (isset($_GET['fastCheck'])){ $b="?fastCheck=".$_GET['fastCheck']; $m="&fast"; }
$searchKey=mysqli_real_escape_string($alienBD, htmlspecialchars(@$_GET['id']));

#OBTENER CARRO
    $cartBruto=getCart();
    if (empty($cartBruto[0][$searchKey])){
        exit("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Hmm, algo anda mal 🤔</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Por favor intentalo nuevamente</h3></div></div><!-- no nos vas a engañar 😆🤣😂 -->");
    }

    $item=$cartBruto[0][$searchKey];

#OBTENER BLOQUE DE CUMPLIMIENTO Y PROCESAR UI
    $root=dirname($_SERVER['DOCUMENT_ROOT'], 1)."/"."walktechnology.cl"."/search/holder/";
    if ($item['type'] == 1){ //Producto
    	if ($item['method'] !== "quotation" && $item['method'] !== "trade") {
	    	$label="Entrega"; $fileRoute=$root."producto/shippingBlock.php";
	    	unset($_POST); unset($_GET); $_POST['unit']=false;
	    	$_POST['cantidad']=$item['cant']; $_POST['seller']=encode($item['offer']);
	    	$_POST['shippingMethod']=$item['shipw']; $_POST['shippingId']=encode($item['shipId']);
			$_GET['dirSelected']=encode($item['delid']);

			echo'<input name="unit" type="hidden">
		         <input name="seller" type="hidden">
		         <input name="shippingMethod" id="shippingMethod" type="hidden">
		         <input name="shippingId" id="shippingId" type="hidden">
		         <input name="shippingAmount" id="shippingAmount" type="hidden">
		         <input name="deltype" id="deltype" type="hidden" value="1">
		         <input name="delid" id="delid" type="hidden">
		         <input name="method" id="method" type="hidden">
		         <input name="screen_price" id="screen_price" type="hidden">
		         <input type="hidden" id="unitPrice">
		         <input type="hidden" id="quantity">
		         <input type="hidden" id="subtotal">
		         <input type="hidden" id="savingT">
		         <input type="hidden" id="savingC">
		         <input type="hidden" id="shippingVal">
		         <input type="hidden" id="finalPrice">';

		    $reviewFc=true;
    	} else{ $disableBlock=true; }
    } elseif ($item['type'] == 2){ //Servicio

    	$label="Cumplimiento";
    	$svid=mysqli_real_escape_string($alienBD, htmlspecialchars($item['offer']));
    	$data = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT categoria, seller_id, stock_loc, loc_type, adr_id, estructura, disponibilidad, requisitos, price_configs, shipping_configs, photos, agenda, msg_plantilla, facturable, walk_del FROM sv_plantillas WHERE t_id='$svid' AND estado=1"));
    	$catId=mysqli_real_escape_string($alienBD, htmlspecialchars($data['categoria']));
    	$catInfo=mysqli_fetch_assoc(mysqli_query($alienBD,"SELECT estado, tipo FROM categorias WHERE cid='$catId'"));
    	
    	if (session_logged($_COOKIE['walker_session'])){ $logged=true; }

    	$modals=json_decode($data['disponibilidad'], true, 512, JSON_BIGINT_AS_STRING);
    	$price_configs=json_decode($data['price_configs'], true, 512, JSON_BIGINT_AS_STRING);
		if (!empty($modals)){
			$fileRoute=$root."servicio/fulfillmentBlock.php"; //$preZid=@$item['delid'];
			$shipWay=$item['shipw']; $shipId=$item['shipId'];
			$deliveryType=@$item['deltype']; $delid=encode(@$item['delid']);

			$reviewFc=true;
		} else{ $disableBlock=true; }

    } else{
    	exit($bad);
    }

?>

<div class="grid-x"><?php if (!isset($disableBlock)){ $got=true; ?>
    <div class="large-8 small-12">
        <h4 class="bold"><?=$label?></h4>
        <?php $revLink="/transac-flow/checkout/review/".@$b; require $fileRoute; echo @$java; ?>
    </div>
    <?php } if (!empty($observaciones) OR @$got == true){ $got=true; ?>
    <div class="large-4 small-12" style="padding: 6px;">
        <h4 class="bold">Observaciones</h4>
        <ul style="list-style: square; font-size: 1.24em; padding-left: 7px; padding-right: 9px;"><?php
        	if (!empty($observaciones)){ echo'
	            <li>
	                <b>A pedido</b>
	                <ul style="list-style: disc; font-size: .9em; line-height: 20px;">
	                    <li>Lo importamos desde Taiwán, tiempo apróximado de entrega entre 8 y 9 días.</li>
	                </ul>
	            </li>';
        	} else{
        		echo'<li>Ninguna</li>';
        	}
        ?></ul>
    </div>
	<?php } ?>
</div>

<?php if (isset($got)){ echo'<br>'; } ?>
<label>
    ¿Algo que más que debamos saber para entregarte este producto?
    <textarea name="delivery-notes" rows="3" placeholder="Escribe aquí" onchange="msgUpdate(this)"><?=@$item['notes']?></textarea>
</label>
<script>
    function msgUpdate(msg){
    	msg=msg.value;
        $.ajax({
            type: 'POST',
            url: 'cat.php?grillo=msgUpdater&insecto=<?=$searchKey?>',
            data: {"msg": msg},
            beforeSend: function () {
                window.location.hash = '#loading';
            },
            success: function (data){ //window.location.hash = '#focusme';
                window.history.back(1);
                $("#banana").html(data);
            },
            error: function (data){
            	window.history.back(1);
                alert("Ha ocurrido un error al guardar el mensaje. Por favor intenta nuevamente.");
            }
        });
    }
</script>
<div id="banana"></div>