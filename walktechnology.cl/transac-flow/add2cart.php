<?php
if (isset($_POST) && !empty($_POST) && isset($_POST['faro'])){
    $extract_get=0; $extract_post=0; $extract_order="core"; $modulo[1]="accounts"; $modulo[2]="uploader";
    $modulo[3]="dinero"; $modulo[4]="transactions"; require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

	if (checkCookie() == true && !empty($_POST['method'])){
		#1. PROCESA EL CONTENIDO
		$newContent=array();
		if ("barco7" == base64_decode($_POST['faro'])){ //barco=servicio (no se de dónde salió ese 7)
			if (@$_POST['method'] == "now"){ $newContent['go']=1; $go="?procOrder"; }
			$newContent['method'] = $_POST['method'];
			$newContent['type'] = 2; //2=Servicio
			$newContent['offer'] = decode($_POST['seller']);
			$newContent['shipw'] = @$_POST['shippingMethod'];
			$newContent['shipId'] = decode($_POST['shippingId']); //@$_POST['deltype'];
			if (is_numeric($_POST['delid'])){
				$newContent['delid'] = $_POST['delid'];
				$newContent['deltype'] = 0;
			} else{
				$newContent['delid'] = decode($_POST['delid']);
				$newContent['deltype'] = 1;
			}
			$newContent['sopts'] = @$_POST['sellerOpts'];
			$newContent['sched'] = @$_POST['agenda'];
			$newContent['addns'] = @$_POST['addons'];
			$newContent['cant'] = @$_POST['cantidad'];
			$newContent['gvnpr'] = @$_POST['price']; //given_price
			if (isset($_POST['seller-notes'])){ $newContent['notes']=htmlspecialchars(@$_POST['seller-notes']); }

			if (!empty($_FILES)){
				$res=upload($_FILES['sellerOpts'], null, 2, "cart-attachments", null, "getOriginalName");
				foreach ($res as $newFileName => $oldFileName) {
					foreach ($_FILES['sellerOpts']['name'] as $soptK => $fileName){
						if ($fileName == $oldFileName){
							$newContent['sopts'][$soptK]['origFNM']=$fileName;
							$newContent['sopts'][$soptK]['newFNM']=$newFileName;
							break;
						}
					}
				}
			}
		} elseif ("conejo" == base64_decode($_POST['faro'])){ //conejo=producto
			if ($_POST['method'] == "now"){ $newContent['go']=1; $go="?procOrder"; }
			$newContent['method'] = $_POST['method'];
			$newContent['type'] = 1; //1=Producto
			$newContent['offer'] = decode($_POST['seller']);
			$newContent['dealPrice'] = moneyFormat(@$_POST['dealOffer'], 0);
			$newContent['shipw'] = $_POST['shippingMethod'];
			$newContent['shipId'] = decode($_POST['shippingId']);
			if (is_numeric($_POST['delid'])){
				$newContent['delid'] = $_POST['delid'];
				$newContent['deltype'] = 0;
			} else{
				$newContent['delid'] = decode($_POST['delid']);
				$newContent['deltype'] = 1;
			}
			if (is_numeric($_POST['cantidad']) && $_POST['cantidad'] > 0){
				$newContent['cant'] = $_POST['cantidad'];
			} else{ $newContent['cant'] = 1; }
			$gvnpr=str_replace("$", "", $_POST['screen_price']);
			$newContent['gvnpr'] = moneyFormat($gvnpr, 0);
			$newContent['notes'] = htmlspecialchars(@$_POST['seller-notes']);
		} else{ exit("Ha ocurrido un error 😥..."); }

		#2. ACCIÓN SEGÚN SESIÓN
		$newKey=1;
		if (session_logged($_COOKIE['walker_session'])){
			$acid=mysqli_real_escape_string($accBD, getAccountId());
			//if ($_POST['method'] == "now"){ $result = newOrder($newContent); header("Location: ".$result['redir_to']); } else{
			$get=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cart FROM accounts WHERE wid='$acid'"));
			$cart=json_decode($get['cart'], true, 512, JSON_BIGINT_AS_STRING);
			if (!empty($cart)){
				if (array_key_last($cart) >= 0){
					########################################
					### PONER AQUI EL LIMITE DE ITEMS EN EL CARRO
					#
					////$cantidadItems=count($cart);
					////if ($cantidadItems == 77){  }


#####################################################
##TERMINAR COSO PARA EL LÍMITE DE ITEMS.
## REVISAR ÚLT. UPD. DE CANTIDAD DE ÍTEM A LA FECHA DE EDICIÓN DE ESTA ÁREA EN ESPECÍFICA (POSIBLEMENTE SE CAMBIÓ EL LÍMITE DE 77 A UN NÚMERO MAYOR...)
#####################################################


					$newKey=array_key_last($cart)+1; 
				}
			} else{ $cart=array(); }
			
			$cart[$newKey]=$newContent;
			//print_r($_POST); echo "<br><br><br>---<br>"; print_r($cart); exit();

			$newCart=mysqli_real_escape_string($accBD, json_encode($cart));
			mysqli_query($accBD, "UPDATE accounts SET cart='$newCart' WHERE wid='$acid'");
			header("Location: cart/".$go);
		} else{
			$visitorId=mysqli_real_escape_string($accBD, getWalkerId());

			$get=mysqli_query($accBD, "SELECT content FROM temp_carts WHERE walker_id='$visitorId'");
			if (mysqli_num_rows($get) > 0){ $dat=mysqli_fetch_assoc($get);
				$cart=json_decode($dat['content'], true, 512, JSON_BIGINT_AS_STRING);
				if (!empty($cart)){
					if (array_key_last($cart) >= 0){ $newKey=array_key_last($cart)+1; }
				} else{ $cart=array(); }
				
				$cart[$newKey]=$newContent;

				$newCart=mysqli_real_escape_string($accBD, json_encode($cart));
				mysqli_query($accBD, "UPDATE temp_carts SET content='$newCart' WHERE walker_id='$visitorId'");
			} else{
				$content[0]=$newContent; $cont=mysqli_real_escape_string($accBD,json_encode($content));
				mysqli_query($accBD, "INSERT INTO temp_carts (walker_id, content, fecha_creacion) VALUES('$visitorId', '$cont', '$fecha_actual')");
			}

			if ($_POST['method'] == "now"){
				header("Location: /account/?redir_to=".urlencode(base64_encode("/transac-flow/cart/".$go)));
			} else{ header("Location: cart/".$go); }
		}
	} else{ header("Location: /"); }
} else{
	echo "Alguien no debería estar aquí 🤔...";
}

?>