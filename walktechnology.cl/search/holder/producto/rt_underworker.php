<?php

    		$pickup[$invZone][$thisAdrid]['horario'] = guiHorario($baseAdr['horario']);
    		$pickup[$invZone][$thisAdrid]['price'] = 0; //retiro gratis
    		$pickup[$invZone][$thisAdrid]['dir'] = $gThisDir['direccion'];
    		$pickup[$invZone][$thisAdrid]['invId'] = $invId;
    		if ($stockTp == 0){
    			$pickup[$invZone][$thisAdrid]['stock']=$inventory['stock'];
    		} elseif ($stockTp == 1){
    			$pickup[$invZone][$thisAdrid]['stock']=INF;
    		} else{
    			$pickup[$invZone][$thisAdrid]['stock']=null;
    		}

    		if ($adrConf[0]['cvc'] == 1){ //disponibilidad homogénea
    			$sellerId=$inventory['acc_owner'];
				$getAddress=mysqli_query($accBD, "SELECT adr_id, zona, direccion, horario FROM acc_address WHERE account='$sellerId' AND estado=1");
				$c=0; $tolookin=null;
				while ($sellerAddress=mysqli_fetch_assoc($getAddress)){
					$zona=$sellerAddress['zona']; $adrid=$sellerAddress['adr_id'];
					if ($c > 0){ $coma=", "; } else{ $coma=null; } $c++;
					$tolookin.=$coma.$adrid;

					$pickup[$zona][$adrid]['dir']=$sellerAddress['direccion'];
					$pickup[$zona][$adrid]['horario']=guiHorario($sellerAddress['horario']);

					if ($adrConf[0]['psBst']!=null && $adrConf[0]['psBst'] != 0){
						$pickup[$zona][$adrid]['price']=$adrConf[0]['psBst'];
					} else{
						$pickup[$zona][$adrid]['price']=0;
					}
				}

				$get4Inv=mysqli_query($accBD, "SELECT inventor_id, stock, stock_type, address_id, adr_zone_cache FROM pr_inventory WHERE pid='$pid' AND address_id IN ($tolookin) AND acc_owner='$sellerId' AND estado_pub=1");
				while ($res=mysqli_fetch_assoc($get4Inv)){
					$invZone=$res['adr_zone_cache'];
					$adrid=$res['address_id'];

					$pickup[$invZone][$adrid]['invId']=$res['inventor_id'];

					if ($res['stock_type'] == 0){
						$pickup[$invZone][$adrid]['stock']=$res['stock'];
					} elseif ($res['stock_type'] == 1){
						$pickup[$invZone][$adrid]['stock']=INF;
					} else{ $pickup[$invZone][$adrid]['stock']=null; }
				}
    		} elseif ($adrConf[0]['cvc'] == 2){ //parcial
		    	if (!empty($adrConf[0]['cvd'])){ $c=0; $tolookin=null;
			    	foreach ($adrConf[0]['cvd'] as $key => $address){
			    		if ($c > 0){ $coma=", "; } else{ $coma=null; } $c++;
			    		$tolookin.=$coma.$address;
			    	}
		    	}

                #obtener los lugares donde está disponibilizado para retiro
		    	$getAdrInfo=mysqli_query($accBD, "SELECT adr_id, zona, direccion, horario FROM acc_address WHERE adr_id IN ($tolookin) AND estado=1");
		    	while ($res = mysqli_fetch_assoc($getAdrInfo)){
		    		$zona=$res['zona']; $adrid=$res['adr_id'];

					$pickup[$zona][$adrid]['dir']=$res['direccion'];
					$pickup[$zona][$adrid]['horario']=guiHorario($res['horario']);

					if ($adrConf[0]['psBst']!=null && $adrConf[0]['psBst'] != 0){
						$pickup[$zona][$adrid]['price']=$adrConf[0]['psBst'];
					} else{
						$pickup[$zona][$adrid]['price']=0;
					}
		    	}

                #obtener el stock por dirección disponibilizada
				$get4Inv=mysqli_query($alienBD, "SELECT inventor_id, stock, stock_type, address_id, adr_zone_cache FROM pr_inventory WHERE pid='$pid' AND address_id IN ($tolookin) AND acc_owner='$sellerId' AND estado_pub=1");
				while ($res=mysqli_fetch_assoc($get4Inv)){
					$invZone=$res['adr_zone_cache']; $adrid=$res['address_id'];

					$pickup[$invZone][$adrid]['invId']=$res['inventor_id'];

					if ($res['stock_type'] == 0){
						$pickup[$invZone][$adrid]['stock']=$res['stock'];
					} elseif ($res['stock_type'] == 1){
						$pickup[$invZone][$adrid]['stock']=INF;
					} else{ $pickup[$invZone][$adrid]['stock']=null; }
				}
			}

?>