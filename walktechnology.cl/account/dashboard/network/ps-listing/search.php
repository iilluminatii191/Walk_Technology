<?php
#LLAMADAS INTERNAS, NO DEBERÍA SER LLAMADO POR EL LADO DEL CLIENTE
if (!isset($alienBD)){ exit(); }
$sRes=array(); $resCount=0;

//HACER BÚSQUEDA DE LOS ÍTEMS CON EL SEARCH ENGINE
	$searchTerm = $_POST['st_M']; $disableZoneSearch=true;

	if (isset($seekType)){ //hacer paginación
		$load4 = "pagination"; $_GET['f']=$seekType; //groups=>categorías (servicios) || productos
	    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/searchEngine.php';
	} else{ //búsqueda general
		$load4 = "r1_Conf"; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/searchEngine.php';
	}

//PREPARAR RESULTADOS DE LA BÚSQUEDA
    $sv_in=null; $pr_in=null;

    if (!empty(@$searchCats)){
        $c=0; foreach ($searchCats as $catId => $array){ $c++;
        	if ($c > 1){ $coma=", "; } else{ $coma=null; }

        	$sv_in=$coma.$catId;
        } unset($c);
    }
    if (!empty(@$sPros)){
        $c=0; foreach ($sPros as $idProduct => $array){ $c++;
        	if ($c > 1){ $coma=", "; } else{ $coma=null; }

        	$pr_in=$coma.$idProduct;
        } unset($c);
    }

//HACER BÚSQUEDA DE LAS OFERTAS DEL VENDEDOR RESTRINGIENDO A LOS ÍTEMS ENCONTRADOS
    if ($pr_in != null){
    	$getPr=mysqli_query($alienBD, "SELECT DISTINCT pid FROM pr_inventory WHERE acc_owner='$me' AND pid IN ($pr_in) ORDER BY inventor_id DESC");

    	#COMPILAR RESULTADOS
    	while ($pr=mysqli_fetch_assoc($getPr)){ $resCount++;
    		$pid=$pr['pid'];
    		$sRes[$pid]=$sPros[$pid];
    	}
    	unset($sPros);
    }

    if ($sv_in != null){
    	$getSv=mysqli_query($alienBD, "SELECT DISTINCT categoria FROM sv_plantillas WHERE seller_id='$me' AND categoria IN ($sv_in) ORDER BY t_id DESC");

    	#COMPILAR RESULTADOS
    	while ($sv=mysqli_fetch_assoc($getSv)){ $resCount++;
    		$categoria=$sv['categoria'];
    		$sRes[$categoria]=$sPros[$categoria];
    	}
    	unset($searchCats);
    }

#VERIFICAR QUE LA CANTIDAD DE RESULTADOS CUBRA LA PÁGINA ACTUAL
if (isset($seekType)){ //hacer paginación
	if ($resCount > 0){ //verificar que resultados sean suficientes
	    if ($resCount < $numElementos){ //LLAMARSE A SÍ MISMO PARA OBTENER LOS RESULTADOS DE LA PÁGINA SIGUIENTE
	    	$uroboros=true; require "search.php"; //UROBOROS ES UN VESTIGIO
	    }
	} //si es 0, no hay más resultados
}

?>