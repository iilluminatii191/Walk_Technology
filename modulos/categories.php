<?php

function catName ($catId){
	global $alienBD;

    $mId = mysqli_real_escape_string($alienBD, htmlspecialchars($catId));
    $catName=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT etiqueta FROM categorias WHERE cid='$mId'"));

    return $catName['etiqueta'];
}

function catLookup($catId){
	global $alienBD; $mId = mysqli_real_escape_string($alienBD, htmlspecialchars($catId));
    $catInfo=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT etiqueta, imagen, tipo FROM categorias WHERE cid='$mId'"));
    return $catInfo;
}

function catImageLocation($imageName){ global $catImg_dir, $assetsLink;
	if (!empty($imageName)){ return $catImg_dir.$imageName; }
	else{ return $assetsLink."noImage.gif"; }
}

function catBreadcrumb($catId, $type){
	global $alienBD; $breadcrumb='<a href="/" class="white-font wf-hover bold">INICIO</a>';
	$catId=mysqli_real_escape_string($alienBD, htmlspecialchars($catId));
	
	$parent=mysqli_fetch_assoc(mysqli_query($alienBD,"SELECT parent FROM cat_tree WHERE cat_id='$catId'"));
	if (@$parent['parent'] != null){ $padre=$parent['parent']; $dat=catLookup($padre);
		$breadcrumb.=' &nbsp; > &nbsp;<a href="/search/carrier/?c='.encode($padre).'" class="white-font wf-hover bold">'.$dat['etiqueta'].'</a>';

		for ($g=mysqli_query($alienBD,"SELECT parent FROM cat_tree WHERE cat_id='$padre'"); mysqli_num_rows($g) != null; 1==1){ $get=mysqli_fetch_assoc($g);
			if (isset($get['parent']) && $get['parent'] != null && $dat=catLookup($get['parent'])){
				$breadcrumb.=' &nbsp; > &nbsp;<a href="/search/carrier/?c='.encode($get['parent']).'" class="white-font wf-hover bold">'.$dat['etiqueta'].'</a>';
			} else{ break; }
		}
		//EL FOR EN COMENTARIO LO PUSE POR SI LLEGA A FALLAR EL QUE ESTÁ ACTUALMENTE (LO CAMBIÉ PORQUE EL DE ABAJO LANZA ADVERTENCIAS DE QUE SE TRATA DE ACCEDER A ARRAY VACÍO)
		//for ($get=mysqli_fetch_assoc(mysqli_query($alienBD,"SELECT parent FROM cat_tree WHERE cat_id='$padre'")); $get['parent'] != null; 1==1){ $dat=catLookup($get['parent']);
	}

	if ($type == 1){ //se trae también el nombre del cat pasado por la variable (suponiendo que viene algo después)
		$me=catLookup($catId);
		$breadcrumb.=' &nbsp; > &nbsp;<a href="/search/carrier/?c='.encode($catId).'" class="white-font wf-hover bold">'.$me['etiqueta'].'</a>';
	}

	return $breadcrumb;
}

?>