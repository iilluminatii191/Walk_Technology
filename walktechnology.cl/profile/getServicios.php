<?php echo '<script>';
if (empty($_GET['wn'])){ exit('alert("Ha ocurrido un error interno. Cierra todo y vuelve a acceder a la página.");</script>'); }

//Conexión al núcelo
$modulo[1]="accounts"; $modulo[2]="profiles"; $modulo[3]="trabajos"; $modulo[4]="minifier";
$modulo[5]="sell-items"; $modulo[6]="categories";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

//Realizar consulta
if (isset($_GET['p']) && is_numeric($_GET['p']) && $_GET['p'] > 1){
    $pagina = mysqli_real_escape_string($alienBD, htmlspecialchars($_GET['p']));
} else{ $pagina=1; }
$numElementos=16;

$wn=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['wn'])));
$getSv=mysqli_query($alienBD, "SELECT DISTINCT categoria FROM sv_plantillas WHERE seller_id='$wn' AND estado=1 ORDER BY t_id DESC");
$cantRes=mysqli_num_rows($getSv);

//Mostrar resultados
echo 'document.getElementById("landingSide").setAttribute("style", "display: none !important;");'.PHP_EOL;
echo 'document.getElementById("servSide").removeAttribute("style");'.PHP_EOL;
//echo 'document.getElementById("odin").setAttribute("style", "background-color: rgb(58 0 222 / 21%);");'.PHP_EOL;

if (mysqli_num_rows($getSv) > 0){ $showed=0;
	$f='<br><div class="grid-x grid-padding-x">';
    while ($stock=mysqli_fetch_assoc($getSv)){ $showed++;
    	if ($showed <= $numElementos){  } else{ break; }


        $cid=$stock['categoria']; $cat = serviceInfo($cid, 0);
        //$cat = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT etiqueta, imagen FROM categorias WHERE cid='$cid'"));
        $cat['blank']=true; $cat['return']=true;

        $f.=svGral_UI_parser($cid, $cat, 'large-3 medium-4 small-6 cell magic-x-slider-element"', "padding-bottom: 5px;"); // target="_blank
    }
	$f.='</div>';

	//Paginación
	    if ($showed > 0){
	    	$f.='<div style="margin-top: 26px; visibility: hidden;">.</div>';

	        $noPrePag = $pagina - 1; $noPostPag = $pagina + 1; $preDisabled=null; $postDisabled=null;
	        if ($pagina == 1){ $noPrePag = $pagina; $preDisabled="disabled"; }
	        if ($cantRes < ($numElementos + 1)){ $noPostPag = $pagina; $postDisabled="disabled"; } //cantRes trae un resultado adicional que no se muestra para hacer comparativa al numElementos+1, si ese resultado adicional no llega, quiere decir que se acabaron los resultados

	        $sv="\'sv\'";
	        if ($preDisabled == "disabled" && $postDisabled == "disabled"){
	            $f.='<center><h3 class="pager bold">No hay más resultados aquí 🤞</h3>
	            <div class="grid-x grid-padding-x w-50p mob-w-100p">
	                <div class="large-6 small-12 cell"><a onclick="goPage('.($pagina-1).', '.$sv.')" class="button primary w-100p" style="font-family: Titillium-Bold; font-size: 1.3em; border-radius: 15px; padding: 12px; border: 3px solid #fefaff;">VOLVER ATRÁS</a></div>
	                <div class="large-6 small-12 cell"><a href="/contacto/" class="button primary w-100p" style="font-size: 1.3em; border-radius: 15px; padding: 12px; border: 3px solid #fefaff;">SOLICITAR AYUDA</a></div>
	            </div></center><br>';
	        } else{
	            $f.='<center><h4 class="pager marg-0">Estamos en la <b>Página '.$pagina.'</b></h4></center>
	            <div class="centr-centro-pag">
	                <a onclick="goPage('.$noPrePag.', '.$sv.')" class="button secondary bold '.$preDisabled.' pag-btn"><img src="'.$assetsLink.'images/chevron-left.svg"> Página anterior</a>
	                <a onclick="goPage('.$noPostPag.', '.$sv.')" class="button secondary bold '.$postDisabled.' pag-btn">Página siguiente <img src="'.$assetsLink.'images/chevron-right.svg"></a>
	            </div>';
	            echo 'history.pushState(null, "", "?id='.urlencode($_GET['wn']).'&p='.$_GET['p'].'&t=sv");';
	        }
	    }

	//Mostrar gui generada
	echo 'document.getElementById("servSideCT").innerHTML=\''.minify_html($f).'\';';
} else{
	echo 'document.getElementById("servSideCT").innerHTML=\'<br><br><center><h3 style="font-family: Titillium-Bold;">Este perfil no tiene puestos de trabajos disponibles 😭</h3></center>\';';
}
echo '</script>';
?>