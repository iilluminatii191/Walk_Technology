<?php  if (empty($_POST)/* OR !isset($_POST['regiones'])*/ OR !isset($_POST['time'])){ header("Location: /search/works/"); }

//Carga del núcelo
$modulo[0]="analytics"; $modulo[1]="accounts"; $modulo[2]="profiles"; $modulo[3]="trabajos";
$modulo[4] = "zonas"; $modulo[5] = "dinero";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

//Carga de la cabecera
$section = "sworks-results"; $extract_get = 0; $extract_post = 0; $extract_order=null;
$title="Buscar Trabajos"; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';

#FILTROS DE ZONA
    if (!empty($_POST['regiones'])){
        $zFilters="AND ("; $zC=0; $knownRegs=array();

        foreach ($_POST['regiones'] as $key => $region){
            if (empty($region) OR !is_numeric($region) OR $region <= 0){ continue; } $region=mysqli_real_escape_string($alienBD, $region);

            if (isset($knownRegs[$region])){ continue; } $knownRegs[$region]=true;
            $cList="r".$region."-ciudades";

            #COMPILAR LISTA DE CIUDADES DE ESTA REGIÓN
                if (empty(@$_POST[$$cList])){ //SI NO TIENE CIUDADES SELECCIONADAS, ES TODA LA REGIÓN
                    #LISTAR EL NÚMERO DE LA REGIÓN
                        $zFilters.="JSON_SEARCH(zonas, 'one', '$region')";

                    #LISTAR CIUDADES DE LA REGIÓN SELECCIONADA
                        $ciudadesOfThisRegion=getChildTree($region);
                        foreach ($ciudadesOfThisRegion as $cityKey => $cityDat){
                            $zFilters.=" OR JSON_SEARCH(zonas, 'one', '".$cityKey."')";
                        }
                        /*$gg=mysqli_query($commonBD, "SELECT zid FROM zonas_w WHERE padre='$region' ORDER BY zid ASC");
                        while ($baby = mysqli_fetch_assoc($gg)){
                            $zFilters.=" OR JSON_SEARCH(zonas, 'one', '".$baby['zid']."')";
                        }*/

                } else{
                    foreach ($_POST[$$cList] as $keyy => $city){
                        if (!empty($city) && is_numeric($city) && $city > 0){
                            $city=mysqli_real_escape_string($alienBD, $city);

                            $zC++; if ($zC > 1){ $zFilters.=" OR "; }
                            $zFilters.="JSON_SEARCH(zonas, 'one', '$city')";
                        }
                    }
                }
        }

        $zFilters.=")";
    } else{ $zFilters=null; }

#FILTROS DE CARGA HORARIA
    if ($_POST['time'] == "part"){ $timeFilter="AND tipo_contrato=2"; }
    elseif ($_POST['time'] == "full"){ $timeFilter="AND tipo_contrato=1"; }
    else{ $timeFilter=null; } //tipo contrato 3=otro y 4=no aplica

#CONFIGURAR PAGINACIÓN
    if (isset($_GET['p']) && is_numeric($_GET['p']) && $_GET['p'] > 1){
        $pagina = mysqli_real_escape_string($alienBD, htmlspecialchars($_GET['p']));
    } else{ $pagina=1; }
    $numElementos=16;
    $pagComandos="LIMIT ".(($pagina - 1) * $numElementos).",".($numElementos+1);

#EJECUTAR CONSULTA
    if ($bb=mysqli_query($alienBD, "SELECT tid, empleador, cargo, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato, fecha_pub FROM trabajos WHERE estado=1 $timeFilter $zFilters ORDER BY tid DESC $pagComandos")){ //16 es el límite de resultados por página
    $cantRes=mysqli_num_rows($bb); }
    
//SI NO HAY RESULTADOS, MOSTRAR LAS ÚLTIMAS OFERTAS (CON PAGINACIÓN) Y MOSTRAR AVISO DE QUE NO SE ENCONTRÓ NADA CON SUS FILTROS
    if (@$cantRes == 0){
        $alert='<div class="w-100p white-bg dark-font centr-centro-pag" style="padding: 18px; font-family: Titillium-Bold; margin-top: 13px; margin-bottom: 20px; border-radius: 4px;">
            <img src="'.$assetsLink.'images/check-circle-dark.svg" style="height: 24px; margin-top: -1px;"> &nbsp;No encontramos empleos con los filtros indicados, por lo que te estamos mostrando todas nuestras ofertas laborales.
        </div>';

        $bb=mysqli_query($alienBD, "SELECT tid, empleador, cargo, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato, fecha_pub FROM trabajos WHERE estado=1 ORDER BY tid DESC $pagComandos");
    }

//echo json_encode(array(1, 2, 13)); ?>
<body style="background: linear-gradient(rgb(0 2 117 / 40%), rgb(0 0 0 / 20%)), url(<?=$assetsLink?>images/3128610.jpg); background-size: cover; background-repeat: no-repeat; background-attachment: fixed !important; background-position: bottom;"><div style="background-color: rgb(58 0 222 / 21%);">
	<!-- STARTING BREADCRUMB -->
		<div class="breadcrumb desktop-only">
			Estás en: &nbsp; <a href="/" class="white-font wf-hover bold">INICIO</a> &nbsp; > &nbsp; <a href="../" class="white-font wf-hover bold">BUSCADOR DE TRABAJOS</a> &nbsp; > &nbsp; RESULTADOS
		</div>
	<!-- /end BREADCRUMB --><br>

    <div class="medium-container">
        <h2 class="bold marg-0">ESTO ES LO QUE HEMOS ENCONTRADO...</h2>
        <!--<h3>Página <?=$pagina?></h3>-->
        <?=@$alert?>
        <div class="grid-x grid-padding-x" style="margin-top: -16px;"><?php $showed=0;
            while ($w=mysqli_fetch_assoc($bb)){ $showed++; //echo $showed;
                //if ($showed == ($numElementos - 1)){ break; } $showed++;
                if ($showed <= $numElementos){  } else{ break; }

                echo jobParser($w, "direct", $w['tid'], "large-4 medium-6 small-12 cell", true);
            }
        ?></div>

        <div style="margin-top: 26px; visibility: hidden;">.</div><?php
        if ($showed > 0){
            $noPrePag = $pagina - 1; $noPostPag = $pagina + 1; $preDisabled=null; $postDisabled=null;
            if ($pagina == 1){ $noPrePag = $pagina; $preDisabled="disabled"; }
            if ($cantRes < ($numElementos + 1)){ $noPostPag = $pagina; $postDisabled="disabled"; } //cantRes trae un resultado adicional que no se muestra para hacer comparativa al numElementos+1, si ese resultado adicional no llega, quiere decir que se acabaron los resultados

            if ($preDisabled == "disabled" && $postDisabled == "disabled"){
                echo'<center><h3 class="pager bold">No hay más resultados aquí 🤞</h3>
                <div class="grid-x grid-padding-x w-50p mob-w-100p">
                    <div class="large-6 small-12 cell"><a onclick="history.back(-1)" class="button primary w-100p" style="font-family: Titillium-Bold; font-size: 1.3em; border-radius: 15px; padding: 12px; border: 3px solid #fefaff;">VOLVER ATRÁS</a></div>
                    <div class="large-6 small-12 cell"><a href="/contacto/" class="button primary w-100p" style="font-size: 1.3em; border-radius: 15px; padding: 12px; border: 3px solid #fefaff;">SOLICITAR AYUDA</a></div>
                </div></center><br>';
            } else{
                echo'<center><h4 class="pager marg-0">Estamos en la <b>Página '.$pagina.'</b></h4></center>
                <div class="centr-centro-pag">
                    <a onclick="goPage('.$noPrePag.')" class="button secondary bold '.$preDisabled.' pag-btn"><img src="'.$assetsLink.'images/chevron-left.svg"> Página anterior</a>
                    <a onclick="goPage('.$noPostPag.')" class="button secondary bold '.$postDisabled.' pag-btn">Página siguiente <img src="'.$assetsLink.'images/chevron-right.svg"></a>
                </div>';

                echo '<form name="bebeTiempo" method="POST">';
                    foreach ($_POST as $key => $data){
                        if (is_array($data)){
                            foreach ($data as $ky => $value) {
                                echo'<input type="hidden" name="'.$key.'['.$ky.']" value="'.$value.'">';
                            }
                        } else{
                            echo'<input type="hidden" name="'.$key.'" value="'.$data.'">';
                        }
                    }
                echo '</form>'; ?>
                <script>
                    function goPage(p){
                        document.bebeTiempo.setAttribute("action", "?p="+p);
                        document.bebeTiempo.submit();
                    }
                </script><?php
            }
        }
    ?></div>
</div></body>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>