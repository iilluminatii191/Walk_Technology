<?php
	function mVar($mode){ if ($mode == "business"){ $m="Sucursal"; } else{ $m="Dirección"; } return $m; }

	function tipoAdr ($mode){
		$m = mVar($mode); $tipos[0] = "---";
		if ($mode == "business") {
            $tipos[1] = $m; $tipos[2] = "Casa Matriz"; $tipos[3]="Oficina";
            $tipos[4] = "Bodega"; $tipos[5]="Asociado"; $tipos[6]="Franquiciante";
        } else{
            $tipos[1] = $m." Particular"; $tipos[2] = "Bodega";
        }

        return $tipos;
	}

	$estados[1] = "Habilitada"; $estados[0] = "No disponible";

	function addressList ($format, $bus, $bridge, $exception, $plantilla){
		global $accBD; $destinatario=null; $tipo=null;

		if ($plantilla == "withDestinatario"){ $destinatario=", destinatario"; }
		if ($plantilla == "byType" OR $plantilla == "byType-odirs"){ $tipo=", tipo"; }

		$thisAccid = accId_BP($bus, $bridge);
		$get = mysqli_query($accBD, "SELECT adr_id, nick$destinatario, zona, direccion$tipo FROM acc_address WHERE account='$thisAccid'");
		if (mysqli_num_rows($get) > 0){ $direcciones=array();
			while ($data = mysqli_fetch_assoc($get)){
				if($format=="encoded"){ $id=urldecode(encode($data['adr_id'])); } else{ $id=$data['adr_id']; }

				if ($exception != $data['adr_id']){
		            if(!isset($zonas[$data['zona']])){ $zonas[$data['zona']]=getZoneNameById($data['zona']); }

		            if ($plantilla == "byType" OR $plantilla == "byType-odirs"){
		            	if (!empty($bus) && !empty($bridge)){ $tipos=tipoAdr("business"); } else{ $tipos=tipoAdr("p"); }
		            	$dato = $data['direccion'].", ".$zonas[$data['zona']]." (".$tipos[$data['tipo']].")";

		            	if ($plantilla == "byType-odirs"){
		            		$zArr[$id]=$data['zona'];
		            	}
		            } else{
			            $misc=$data['direccion'].", ".$zonas[$data['zona']];
			            if (!empty($data['nick'])){ $dato = $data['nick']." (".$misc.")"; } else{ $dato = $misc; }

			            if ($plantilla == "withDestinatario"){ $dato.=" (".$data['destinatario'].")"; }
			        }

		            $direcciones[$id] = $dato;
				}
	        }

	        if ($plantilla == "byType-odirs"){
	        	$comp=array(); $comp['dirs']=$direcciones; $comp['z']=$zArr;
	        	return $comp;
	        } else{ return @$direcciones; }
		} else{
			return null;
		}
	}

	function listAddress($format, $bus, $bridge, $exception){
		return addressList ($format, $bus, $bridge, $exception, "common");
	}

	function listAddressWithDestinatario($format, $bus, $bridge, $exception){
		return addressList ($format, $bus, $bridge, $exception, "withDestinatario");
	}

	function adrName($id){
		global $accBD, $zonas;

		$id=mysqli_real_escape_string($accBD, htmlspecialchars($id));
		$data=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT nick, direccion, zona FROM acc_address WHERE adr_id='$id'"));
		if (empty($data)){ return null; }

		if(!isset($zonas[$data['zona']])){ $zonas[$data['zona']]=getZoneNameById($data['zona']); }
		$misc=$data['direccion'].", ".$zonas[$data['zona']];
		if (!empty($data['nick'])){ $dato = $data['nick']." (".$misc.")"; } else{ $dato = $misc; }

		return $dato;
	}

	function adrNameV2($id){
		global $accBD, $zonas;

		$id=mysqli_real_escape_string($accBD, htmlspecialchars($id));
		$data=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT direccion, zona FROM acc_address WHERE adr_id='$id'"));
		if (empty($data)){ return null; }

		if(!isset($zonas[$data['zona']])){ $zonas[$data['zona']]=getZoneNameById($data['zona']); }
		$misc=$data['direccion'].", ".$zonas[$data['zona']];

		return $misc; //se me olvidó hacer algo para retornar devuelta el array con las zonas... ups...
	}

	function adrNameFormater($zona, $dir){
		$zona=getZoneNameById($zona); if (!empty($dir)){ $dir=$dir.", "; } else{ $dir=null; }
		return $dir.$zona;
	}

	function addressSellingConf($id){
		global $accBD;

		$id=mysqli_real_escape_string($accBD, htmlspecialchars($id));
		$data=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT preferences, horario FROM acc_address WHERE adr_id='$id'"));

		return $data;
	}

	function getAddressZone($id){
		global $accBD; $id=mysqli_real_escape_string($accBD, htmlspecialchars($id));
		$data=mysqli_fetch_assoc(mysqli_query($accBD,"SELECT zona FROM acc_address WHERE adr_id='$id'"));
		return $data['zona'];
	}
?>