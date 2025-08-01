<?php
#VERIFICACIÓN INICIAL DE SEGURIDAD
	#ANALISAR QUE EL POST SEA UNA PETICIÓN VÁLIDA
	if (empty($_GET)  OR empty($_POST)){ exit(); }
	//if ( !( isset($_POST['']) OR isset($_POST['']) OR isset($_POST['']) OR isset($_POST['']) ) ){ exit(); }

	#REALIZAR CONEXIÓN Y CHEQUEO DE LA SESIÓN
		$extract_get = 0; $extract_post = 0; $extract_order="core"; $useOrdersDB=true;
		$modulo[1]="accounts"; $modulo[2]="transactions";
		require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

	    if(session_logged($_COOKIE['walker_session']) == false){ exit(); } $acc = getAccountId(); //número de cuenta del usuario que tiene la sesión iniciada
	    if (is_null($acc)){ exit('<script> alert("Ha ocurrido un error. Cierra todas las ventanas y vuelve a iniciar sesión."); </script>'); }

#OBTENER DATOS DEL ENVÍO Y VERIFICAR ACCESO
	$rq=mysqli_real_escape_string($ordersBD, htmlspecialchars($_GET['rq']));
	$r=mysqli_fetch_assoc(mysqli_query($ordersBD, "SELECT transportista_owner, remitente_id, movimientos, info, tarifa FROM shippings WHERE track_id='$rq'")); //para optimizar la consulta, mejor que php verifique que el owner es el mismo del de la cuenta iniciada |  AND transportista_owner='$a'
	//, extra_fees
	if (empty($r)){ exit("<script>window.location='../?msg=Lo sentimos, ha ocurrido un error interno.&".$bedge_cadena."';</script>"); }
	$a=accId_BP(@$_GET['bus'], @$_GET['bridge']);
	if ($r['transportista_owner'] != $a){ exit();  }

#ACCIÓN
	$ordersBD->autocommit(false); //TRANSACCIONES SIN AUTOCOMMIT

	if ($_POST['decision'] == true){ //si confirma el envío...
		#GENERAR BULTOS
			$newSkins=array(); $envio=json_decode($r['info'], true, 512, JSON_BIGINT_AS_STRING);
			foreach ($envio['b'] as $bulkId => $bulkDat){
				mysqli_query($ordersBD, "INSERT INTO shippings_bulks (alias, father_id, estado) VALUES ('$bulkId', '$rq', '0')");
				$newSkins[$bulkId]=mysqli_insert_id($ordersBD);
			}

		#CREAR MOVIMIENTO
			if (empty($r['newMovs'])){ $newMovs=array(); $newKey=1; }
			else{
				$newMovs=json_decode($r['newMovs'], true, 512, JSON_BIGINT_AS_STRING);
				$newKey=array_key_last($newMovs)+1;
			}
			
			$newMovs[$newKey]['m']=1; //para facilitar la traducción posteriormente, los movimientos tienen números (los números son las palabras) | m1 = aceptado (una vez que la empresa reciba o recolecte los bultos, pasa a estar en tránsito y se le debe notificar al cliente)
			$newMovs[$newKey]['f']=$fecha_actual;
			$newMovs[$newKey]['ua']=$acc; //este es el usuario "natural" \ el que representa la cuenta a la que se está accediendo es $a

		#SI ESTÁ SOLICITANDO REAJUSTE DE TARIFA
			//ANULADO, MEJOR ELIMINÉ EL REAJUSTE DE TARIFA PORQUE LA TARIFA COBRADA ES NOMÁS...
			//ANTE CUALQUIER COSA, PUEDE ESCRIBIRLE AL REMITENTE UN MENSAJE

		#ACTUALIZAR INFORMACIÓN DEL ENVÍO
			$newMovs=mysqli_real_escape_string($ordersBD, json_encode($newMovs));
			$newSkins=mysqli_real_escape_string($ordersBD, json_encode($newSkins));
			mysqli_query($ordersBD, "UPDATE shippings SET estado=1, bulk_skins='$newSkins', movimientos='$newMovs' WHERE track_id='$rq'");
	} else{ //si rechaza el envío...
		$refund=true; //GATILLAR REEMBOLSO (ACCIONES MÁS ABAJO)

		#CREAR MOVIMIENTO
			if (empty($r['newMovs'])){ $newMovs=array(); $newKey=1; }
			else{
				$newMovs=json_decode($r['newMovs'], true, 512, JSON_BIGINT_AS_STRING);
				$newKey=array_key_last($newMovs)+1;
			}
			
			$newMovs[$newKey]['m']=-1; //ANULADO
			$newMovs[$newKey]['f']=$fecha_actual;
			$newMovs[$newKey]['ua']=$acc;

		#ACTUALIZAR INFORMACIÓN DEL ENVÍO
			$newMovs=mysqli_real_escape_string($ordersBD, json_encode($newMovs));
			mysqli_query($ordersBD, "UPDATE shippings SET estado=-2, movimientos='$newMovs', reembolsos='$refundDetail' WHERE track_id='$rq'");
	}


#CAMBIAR ESTADO DE EL/LOS PEDIDOS (SI APLICA)
	if ($r['procedencia'] == 0){ //EL ENVÍO SE CREÓ DE LA MANO DE UN PEDIDO
		$paymentOrigin

		#RECORRER EL PAYMENT ORIGIN Y CONSULTAR CADA UNO DE LOS PEDIDOS DE LOS QUE SE SACÓ PLATA
		
		//ESTADO | IF ISSET REFUND, ESTADO=-1 (O EL QUE SEA PARA "ANULADO", EL PEDIDO "LIBERARÁ"" EL SALDO AL INTERPRETAR QUE SE ANULÓ)
	}

#REEMBOLSO DEL PAGO (CUANDO PROCEDE DE SER SOLO EL SERVICIO DE ENVÍO)
	//PENDIENTE...
	// POR EL MOMENTO NO SE OFRECE EL SERVICIO DE ENVÍO POR SÍ SOLO, LOS ENVÍOS POR AHORA DEBEN GENERARSE SOLAMENTE MEDIANTE LOS PEDIDOS
#ACCIONAR RECARGA DEL BOARD MEDIANTE JS (SI APLICA)
if (isset($_GET['refreshWB'])){ ?>
	<script>

	</script><?php
}
?>