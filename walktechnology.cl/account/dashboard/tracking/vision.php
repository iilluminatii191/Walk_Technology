<?php if (!isset($_GET['what']) OR !isset($_GET['channel'])){ exit(); }

#PARÁMETROS GLOBALES
$modulo[1]="accounts"; $modulo[2]="transactions"; $useOrdersDB=true; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
$a=mysqli_real_escape_string($ordersBD, accId_BP(@$_GET['bus'], @$_GET['bridge']));

#PRE-GENERAR PAGINACIÓN (SI APLICA)
if ($_GET['what'] == 0){
	$paginacion="LIMIT 7";
} else{
	if (isset($_GET['p']) && is_numeric($_GET['p']) && $_GET['p'] > 1){
	    $pagina = mysqli_real_escape_string($ordersBD, htmlspecialchars($_GET['p']));
	} else{ $pagina=1; }
	$numElementos=10;

	$paginacion="LIMIT ".(($pagina - 1) * $numElementos).",".($numElementos+1);
}

#CONSULTAS
$dt[1][1]['q']="SELECT order_id, estado, total, content, submit_date FROM pedidos WHERE customer='$a' ORDER BY order_id DESC $paginacion";
$dt[1][1]['secTitle']="MIS PEDIDOS"; $dt[1][1]['secNoCont']="Todavía no has hecho pedidos";

$dt[1][2]['q']="SELECT req_id, estado, content, submit_date FROM requests WHERE customer='$a' AND tipo=2 ORDER BY req_id DESC $paginacion";
$dt[1][2]['secTitle']="MIS COTIZACIONES"; $dt[1][2]['secNoCont']="No has pedido cotizaciones aún";

$dt[1][3]['q']="SELECT req_id, estado, content, submit_date FROM requests WHERE customer='$a' AND tipo=3 ORDER BY req_id DESC $paginacion";
$dt[1][3]['secTitle']="MIS NEGOCIACIONES"; $dt[1][3]['secNoCont']="No has pedido negociar con vendedores aún";

$dt[1][4]['q']=null; $dt[1][4]['secTitle']="MIS SUSCRIPCIONES"; $dt[1][4]['secNoCont']="No tienes suscripciones";

require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/visionQuerys.php';
$dt[2][1]['q']=$transacQ[2][1].' ORDER BY order_id DESC '.$paginacion;
$dt[2][1]['secTitle']="MIS VENTAS"; $dt[2][1]['secNoCont']="Aún no tienes ventas";

$dt[2][2]['q']=$transacQ[2][2]." ORDER BY req_id DESC $paginacion";
$dt[2][2]['secTitle']="COTIZACIONES"; $dt[2][2]['secNoCont']="Todavía nadie ha solicitado que cotices lo que ofreces";

$dt[2][3]['q']=$transacQ[2][3]." ORDER BY req_id DESC $paginacion";
$dt[2][3]['secTitle']="NEGOCIACIONES"; $dt[2][3]['secNoCont']="Nadie ha solicitado negociar contigo aún";

$dt[2][4]['q']=$transacQ[2][4]." ORDER BY track_id DESC $paginacion";
$dt[2][4]['secTitle']="ENVÍOS"; $dt[2][4]['secNoCont']="Nadie ha solicitado tus servicios de transporte aún";

#GENERAR CONSULTA
	$key=$_GET['what'];
	if ($_GET['channel'] == 1){ //lado comprador

		if ($key == 1){ //PEDIDOS (LADO CLIENTE)
	        $q=$dt[1][1]['q'];
	        $secTitle=$dt[1][1]['secTitle']; $secNoCont=$dt[1][1]['secNoCont'];

	    } elseif ($key == 2){ //COTIZACIONES (LADO CLIENTE)
	        $q=$dt[1][2]['q'];
	        $secTitle=$dt[1][2]['secTitle']; $secNoCont=$dt[1][2]['secNoCont'];

	    } elseif ($key == 3){ //NEGOCIACIONES (LADO CLIENTE)
	        $q=$dt[1][3]['q'];
	        $secTitle=$dt[1][3]['secTitle']; $secNoCont=$dt[1][3]['secNoCont'];

	    } elseif ($key == 4){ //SUSCRIPCIONES
	        //$q="SELECT  FROM  WHERE ='$'  ORDER BY  DESC";
	        #SIN CONFIGURACIÓN AÚN
	        $q=$dt[1][4]['q'];
	        $secTitle=$dt[1][4]['secTitle']; $secNoCont=$dt[1][4]['secNoCont'];
	    }

	} elseif ($_GET['channel'] == 2){ //lado vendedor

	    if ($key == 1){ //VENTAS (PEDIDOS LADO VENDEDOR)
	        $q=$dt[2][1]['q'];
	        $secTitle=$dt[2][1]['secTitle']; $secNoCont=$dt[2][1]['secNoCont'];

	    } elseif ($key == 2){ //COTIZACIONES (LADO VENDEDOR)
	        $q=$dt[2][2]['q'];
	        $secTitle=$dt[2][2]['secTitle']; $secNoCont=$dt[2][2]['secNoCont'];

	    } elseif ($key == 3){ //NEGOCIACIONES (LADO VENDEDOR)
	        $q=$dt[2][3]['q'];
	        $secTitle=$dt[2][3]['secTitle']; $secNoCont=$dt[2][3]['secNoCont'];

	    } elseif ($key == 4){ //ORDENES DE TRANSPORTE
	        $q=$dt[2][4]['q'];
	        $secTitle=$dt[2][4]['secTitle']; $secNoCont=$dt[2][4]['secNoCont'];

	    }

	} else{ exit(); }

$showDelmanBTN='<a href="/account/dashboard/wizard-board/?mode=dMan-RouteMap&vision=0&bus='.@$_GET['bus'].'&bridge='.@$_GET['bridge'].'" class="button secondary searcherbtns-formato w-100p marg-0" style="border-radius: 43px;padding: 5px;font-family: Titillium-Bold;margin-top: 15px !important;background: green;"><h5 style="margin: 0;color: #ffff;"><img src="'.$assetsLink.'images/location-arrow.svg" style="height: 20px;margin-top: -4px;"> &nbsp;IR AL MODO REPARTIDOR</h5></a>';

#EJECUTAR CONSULTA Y GENERAR INTERFAZ
	if ($_GET['channel'] == 1){ $s=0; } elseif ($_GET['channel'] == 2){ $s=1; }

	if ($_GET['what'] == 0){ //EJECUTAR Y ALMACENAR CONSULTAS (MOSTRAR LIMITADAMENTE UN POCO DE TODO)
		$d=array();
		foreach ($dt[$_GET['channel']] as $what => $info){
			if (empty($info['q'])){ continue; } //el query que viene vacio es el de las suscripciones
			$d[$what]=mysqli_query($ordersBD, $info['q']);
		}
	} else{
		$d=mysqli_query($ordersBD, $q); $cantRes=@mysqli_num_rows($d);
		echo'<p style="font-size: 3em; font-family: Titillium-Bold; margin: 0;"><b>'.$secTitle.'</b></p>
		<div class="grid-x grid-padding-x" style="opacity: .9;">'; $showed=0;
		    if ($_GET['channel'] == 2 && $key == 4){
		    	$size="medium-6 small-12";
		    	if (@mysqli_num_rows($d)){ echo '<div class="small-12" style="margin-top: -20px; margin-bottom: 23px;">'.@$showDelmanBTN.'</div>'; }
		    } else{
		    	$size="large-12 medium-6 small-12";
		    }

		    while ($c = @mysqli_fetch_assoc($d)){ $okContent=true; $showed++;
    			if ($showed <= $numElementos){  } else{ break; }

		        echo parseThing($s, $c, $a, @$_GET['bus'], @$_GET['bridge'], $size." cell", "padding-bottom: 15px;", $key);
		    }

		    if ($showed == 0){
		    	echo'<div class="small-12"><center><h4>'.$secNoCont.' 😭</h4></center></div>';
		    } else{
		    	echo '<div class="small-12" style="margin-top: 26px; visibility: hidden;">.</div>
		    	<div class="small-12">';

		        $noPrePag = $pagina - 1; $noPostPag = $pagina + 1; $preDisabled=null; $postDisabled=null;
		        if ($pagina == 1){ $noPrePag = $pagina; $preDisabled="disabled"; }
		        if ($cantRes < ($numElementos + 1)){ $noPostPag = $pagina; $postDisabled="disabled"; } //cantRes trae un resultado adicional que no se muestra para hacer comparativa al numElementos+1, si ese resultado adicional no llega, quiere decir que se acabaron los resultados

		        if ($preDisabled == "disabled" && $postDisabled == "disabled"){
		            echo '<center><h3 class="pager bold">No hay más cosas aquí 🤞</h3>
		            <div class="grid-x grid-padding-x w-100p">
		                <div class="large-6 small-12 cell"><a onclick="sameAjax('.$_GET['what'].', '.$_GET['channel'].', '.($pagina-1).')" class="button primary w-100p" style="font-family: Titillium-Bold; font-size: 1.3em; border-radius: 15px; padding: 12px; border: 3px solid #fefaff;">VOLVER ATRÁS</a></div>
		                <div class="large-6 small-12 cell"><a href="/contacto/" class="button primary w-100p" style="font-size: 1.3em; border-radius: 15px; padding: 12px; border: 3px solid #fefaff;">SOLICITAR AYUDA</a></div>
		            </div></center><br>';
		        } else{
		            echo '<center><h4 class="pager marg-0">Estamos en la <b>Página '.$pagina.'</b></h4></center>
		            <div class="centr-centro-pag">
		                <a onclick="sameAjax('.$_GET['what'].', '.$_GET['channel'].', '.$noPrePag.')" class="button secondary bold '.$preDisabled.' pag-btn"><img src="'.$assetsLink.'images/chevron-left.svg"> Página anterior</a>
		                <a onclick="sameAjax('.$_GET['what'].', '.$_GET['channel'].', '.$noPostPag.')" class="button secondary bold '.$postDisabled.' pag-btn">Página siguiente <img src="'.$assetsLink.'images/chevron-right.svg"></a>
		            </div>';
		            //echo 'history.pushState(null, "", "?id='.urlencode($_GET['wn']).'&p='.$_GET['p'].'&t=pr");';
		        } echo'</div>';
		    } echo'
		</div>';
	}

//GENERAR INTERFAZ PARA EL WHAT=0
if ($_GET['what'] == 0){

	if ($_GET['channel'] == 2){ echo '
		<a href="/account/dashboard/wizard-board/?bus='.@$_GET['bus'].'&bridge='.@$_GET['bridge'].'" class="button secondary searcherbtns-formato w-100p marg-0" style="border-radius: 43px; padding: 5px; font-family: Titillium-Bold; background: crimson;"><h5 style="margin: 0;color: #ffff;"><img src="'.$assetsLink.'images/magic.svg" style="height: 20px;margin-top: -4px;"> &nbsp;IR AL WIZARD BOARD</h5></a>
		<p class="marg-0 center" style="margin-bottom: 15px !important;padding: 1%;margin-top: -3px !important;font-family: Titillium-Regular;letter-spacing: 0.2px;font-size: 1.05em;"><!--Similar a la producción en cadena, -->Gestiona ventas y envíos desde el inicio hasta el final de la cadena de cumplimiento con Wizard Board. Útil si tienes muchas ventas o necesitas manejar la información en tiempo real.</p>';
	}

	foreach ($dt[$_GET['channel']] as $what => $info){
		if ($_GET['channel'] == 2 && $what == 4){
			$lh=' line-height: 32px;'; $mgFix=-10;
		} else{
			$lh=null; $mgFix=-19;
		} echo '
		<div class="medium-container shadow" style="opacity: .9 !important; border-radius: 3px/*27*/; margin-bottom: 25px; margin-bottom: 25px; background: #00ffffa6; padding-bottom: 19px;">
		    <div class="grid-x desktop-only" style="width: 100%; margin-top: '.$mgFix.'px;">
		        <div class="large-8 small-12">
		            <p style="font-size: 2.15em; font-family: Titillium-Bold; margin: 0;'.@$lh.'"><b>'.$info['secTitle'].'</b></p>
		        </div>
		        <div class="large-4 small-12 centr-centro-pag">
		            <a onclick="changeWhat('.$what.', '.$_GET['channel'].')" class="button secondary searcherbtns-formato w-100p marg-0" style="border-radius: 43px; padding: 5px;font-family: Titillium-Bold;"><h5 style="margin: 0;">VER TODOS</h5></a>
		        </div>
		    </div>
		    <div class="grid-x mobile-only-flex" style="width: 100%; margin-top: -19px; padding: 15px;">
		        <div class="large-10 small-12">
		            <p style="font-size: 2em; font-family: Titillium-Bold; line-height: 34px !important; margin: 9px 0;"><b>'.$info['secTitle'].'</b></p>
		        </div>
		        <div class="large-2 small-12 centr-centro-pag">
		            <a onclick="changeWhat('.$what.', '.$_GET['channel'].')" class="button secondary searcherbtns-formato w-100p marg-0" style="border-radius: 43px; padding: 5px;font-family: Titillium-Bold;"><h5 style="margin: 0;">VER TODOS</h5></a>
		        </div>
		    </div>';

		    if ($_GET['channel'] == 2 && $what == 4){ echo'
		    	<div class="invisible" id="jack-jack">'.$showDelmanBTN.'<br><br></div>';
		    } echo '

		    <div class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle w-100p">';
		    while ($c = @mysqli_fetch_assoc($d[$what])){ $okContent=true;
		        echo parseThing($s, $c, $a, @$_GET['bus'], @$_GET['bridge'], "large-10 medium-6 small-12 cell magic-x-slider-element", null, $what);
		    } echo'
		    </div>';

		    if (!isset($okContent)){
		    	echo'<div class="small-12"><center><h4>'.$info['secNoCont'].' 😭</h4></center></div>';
		    } else{
		    	if ($_GET['channel'] == 2 && $what == 4){ echo '
		    		<script>document.getElementById("jack-jack").removeAttribute("class");</script>';
		    	} unset($okContent);
		    } echo'
		</div>';
	}
}

mysqli_close($ordersBD); mysqli_close($alienBD);
?>