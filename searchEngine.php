<?php

//Requiere que se haya llamado previamente a core.php para funcionar
$searchTerm = mysqli_real_escape_string($alienBD, htmlspecialchars(trim(mb_strtoupper($searchTerm))));

//después de todas las capas de búsqueda, se cuenta la cantidad de veces que aparece un resultado, y según eso se determina quién va primero y quién al final

if ($searchTerm<>''){
	$trozos=explode(" ",$searchTerm); $numero=count($trozos); //CUENTA EL NUMERO DE PALABRAS
	
	if ($numero < 16){ //GENERACIÓN DE BÚSQUEDA si término no supera las 15 palabras
		#PRE-SENTENCIAS PARA PAGINACIÓN
			if (isset($load4)){
				$unlockTM = false; $unlockCats = false; $unlockPr = false; $unlockWorks = false;
				$unlockProfiles = false;

				if ($load4 == "pagination"){
					if (isset($_GET['p']) && is_numeric($_GET['p']) && $_GET['p'] > 1){
						$pagina = mysqli_real_escape_string($alienBD, htmlspecialchars($_GET['p']));
					} else{ $pagina=1; }
					$unlockCBs = false; //no debe buscar en los códigos de barra

					if ($_GET['f'] == "groups"){ //categorías
						$numElementos = 12; $unlockCats = true;
						$limit4cats = "LIMIT ".(($pagina - 1) * $numElementos).", ".($numElementos+1);

					} elseif ($_GET['f'] == "productos"){
						$numElementos = 24; $unlockPr = true;
						$limit4products = "LIMIT ".(($pagina - 1) * $numElementos).", ".($numElementos+1);

					} elseif ($_GET['f'] == "trabajos"){
						$numElementos = 12; $unlockWorks = true;
						$limit4works = "LIMIT ".(($pagina - 1) * $numElementos).", ".($numElementos+1);

					} elseif ($_GET['f'] == "perfiles"){
						$numElementos = 12; $unlockProfiles = true;
						$limit4profiles = "LIMIT ".(($pagina - 1) * $numElementos).", ".($numElementos+1);

					}
				} elseif ($load4 == "r1_Conf"){
					$unlockCats = true; $unlockPr = true; $unlockCBs = true; $lockPriceLoad=true;
					$limit4cats = ""; $limit4products = "";
				}
			} else{ //carga de buscador básica
				$limit4cats = "LIMIT 5"; $limit4products = "LIMIT 5"; $limit4works = "LIMIT 5";
				$limit4profiles = "LIMIT 5";

				$unlockTM = true; $unlockCats = true; $unlockPr = true; $unlockWorks = true;
				$unlockProfiles = true; $unlockCBs = false;
			}

		#BUSQUEDA EN EL BOOKWORM (INDEXADOR DE PALABRAS CLAVE)

		#BUSQUEDA EN DIRECTORIO DE CÓDIGOS DE BARRA
			if ($unlockCBs == true){
				$cbs_query = mysqli_query($alienBD, "SELECT pid, block_id FROM pr_barcodes WHERE UPPER(code)='$searchTerm'");
			}

		#BUSQUEDA DIRECTA EN CATEGORÍAS
			if ($unlockCats == true){
				$search_query = mysqli_query($alienBD, "SELECT cid, etiqueta, imagen, tipo, MATCH (etiqueta) AGAINST ('%".$searchTerm."%' IN BOOLEAN MODE ) AS puntuacion FROM categorias WHERE estado=1 AND MATCH (etiqueta) AGAINST ('%".$searchTerm."%' IN BOOLEAN MODE ) ORDER BY puntuacion DESC ".$limit4cats);
			}

		#BUSQUEDA EN PRODUCTOS
			if ($unlockPr == true){
				$pr_query = mysqli_query($alienBD, "SELECT prid, nombre, images, MATCH (nombre) AGAINST ('%".$searchTerm."%' IN BOOLEAN MODE ) AS puntuacion FROM productos WHERE estado=1 AND MATCH (nombre) AGAINST ('%".$searchTerm."%' IN BOOLEAN MODE ) ORDER BY puntuacion DESC ".$limit4products);
			}

		#BUSQUEDA EN TRABAJOS
			if ($unlockWorks == true){
				$wk_query = mysqli_query($alienBD, "SELECT tid, cargo, empleador, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato, estado, MATCH (cargo) AGAINST ('%".$searchTerm."%' IN BOOLEAN MODE ) AS puntuacion FROM trabajos WHERE MATCH (cargo) AGAINST ('%".$searchTerm."%' IN BOOLEAN MODE ) ORDER BY puntuacion DESC ".$limit4works);
			}

		#BUSQUEDA DE MARCAS
			if ($unlockTM == true){
				$tm_query = mysqli_query($alienBD, "SELECT marcid, marca, img, lc, MATCH (marca) AGAINST ('%".$searchTerm."%' IN BOOLEAN MODE ) AS puntuacion FROM pr_marcas WHERE MATCH (marca) AGAINST ('%".$searchTerm."%' IN BOOLEAN MODE ) AND estado=1 ORDER BY puntuacion DESC");
			}

		#BUSQUEDA DE PERFILES
			if ($unlockProfiles == true){
				$usr_query = mysqli_query($accBD, "SELECT wid, profile_showname, profile_image, tipo, MATCH (profile_showname) AGAINST ('%".$searchTerm."%' IN BOOLEAN MODE ) AS puntuacion FROM accounts WHERE MATCH (profile_showname) AGAINST ('%".$searchTerm."%' IN BOOLEAN MODE ) AND estado=0 AND profile_visibility=1 ORDER BY puntuacion DESC ".$limit4profiles);
			}

		#SI EL USUARIO NO CONFIGURÓ SU ZONA, SE REALIZA BUSQUEDA DE ZONAS SI ALGUNA PARTE DEL TÉRMINO BUSCADO INCLUÍA ESTO
			if (!isset($disableZoneSearch) && getActualZoneId() == null) {
				//$zoneST = ucwords(mb_strtolower($searchTerm));
				$zoneST=null;
				foreach ($trozos as $termino){
					if (!empty($termino) && strlen($termino) > 3){
						$zoneST .= $termino . " ";
					}
				}
				//$zoneST = $searchTerm;
				if (!empty($zoneST)){
					$zonasSimilares=zSearchFull($query);
					$chgTo = array_key_first($zonasSimilares); $return_to=false;
					if (!empty($zonasSimilares)){ include $_SERVER["DOCUMENT_ROOT"].'/alterZone/index.php'; }
					/*$zone_sq = mysqli_query($commonBD, "SELECT zid, MATCH (etiqueta, extension) AGAINST ('%".$zoneST."%' IN BOOLEAN MODE ) AS puntuacion FROM zonas_w WHERE MATCH (etiqueta, extension) AGAINST ('%".$zoneST."%' IN BOOLEAN MODE ) ORDER BY puntuacion DESC LIMIT 1");
					if (mysqli_num_rows($zone_sq)){
						$zoneRes = mysqli_fetch_assoc($zone_sq);
						if ($zoneRes['puntuacion'] > 0){
							$chgTo = $zoneRes['zid']; $return_to=false;
							include $_SERVER["DOCUMENT_ROOT"].'/alterZone/index.php';
						}
					}*/
				}
			}

		#ARMADO Y DESPACHO
			if (!empty($cbs_query) && mysqli_num_rows($cbs_query)) {
				while ($codeRes=mysqli_fetch_assoc($cbs_query)){
				    $sBarcodes[$codeRes['pid']]['block'] = $codeRes['block_id'];
				}
			}

			if (!empty($search_query) && mysqli_num_rows($search_query)) {
				while ($result=mysqli_fetch_assoc($search_query)){
				    $searchCats[$result['cid']]['etiqueta'] = $result['etiqueta'];
				    $searchCats[$result['cid']]['imagen'] = $result['imagen'];
				}
			}

			if (!empty($pr_query) && mysqli_num_rows($pr_query)){
				while ($pros = mysqli_fetch_assoc($pr_query)){
					$sPros[$pros['prid']]['nombre'] = $pros['nombre'];
					$sPros[$pros['prid']]['img'] = pr1stImage($pros['images']);
					if (!isset($lockPriceLoad)){
						$sPros[$pros['prid']]['priceRank'] = pr_priceRank($pros['prid'], 0);
					}
				}
			}

			if (!empty($wk_query) && mysqli_num_rows($wk_query)){
				while ($trabajo = mysqli_fetch_assoc($wk_query)){
					$sWrks[$trabajo['tid']]['empleador'] = $trabajo['empleador'];
					$sWrks[$trabajo['tid']]['cargo'] = $trabajo['cargo'];
					$sWrks[$trabajo['tid']]['salario'] = $trabajo['salario'];
					$sWrks[$trabajo['tid']]['divisa_salario'] = $trabajo['divisa_salario'];
					$sWrks[$trabajo['tid']]['exactitud_salario'] = $trabajo['exactitud_salario'];
					$sWrks[$trabajo['tid']]['tiempo_salario'] = $trabajo['tiempo_salario'];
					$sWrks[$trabajo['tid']]['tipo_contrato'] = $trabajo['tipo_contrato'];
					$sWrks[$trabajo['tid']]['estado'] = $trabajo['estado'];
				}
			}

			if (!empty($tm_query) && mysqli_num_rows($tm_query)){
				while ($marca = mysqli_fetch_assoc($tm_query)){
					$sTM[$marca['marcid']]['name'] = $marca['marca'];
					$sTM[$marca['marcid']]['img'] = $marca['img'];
					$sTM[$marca['marcid']]['lc'] = $marca['lc'];
				}
			}

			if (!empty($usr_query) && mysqli_num_rows($usr_query)){
				while ($user = mysqli_fetch_assoc($usr_query)){
					$sUsrs[$user['wid']]['name'] = $user['profile_showname'];
					$sUsrs[$user['wid']]['image'] = $user['profile_image'];
					$sUsrs[$user['wid']]['tipo'] = $user['tipo'];
				}
			}
			
	} else{ $result = false; }
}