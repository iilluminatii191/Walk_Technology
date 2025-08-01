<?php
    $section = "searcher"; $extract_get = 1; $extract_post = 0; $extract_order="core";
    $modulo[1] = "analytics"; $modulo[2] = "accounts"; $modulo[3] = "zonas"; $modulo[4] = "trabajos";
    $modulo[5] = "profiles"; $modulo[6] = "categories"; $modulo[7] = "sell-items";
    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php'; $searchead=true;

    if (isset($sell)){ header("Location: /account/dashboard/network/"); }
    if (!isset($query)) { header("Location: /"); }

    $searchTerm = $query; $title = "Resultados de la Búsqueda (".htmlspecialchars(trim($query)).")";
    if (isset($_GET['f'])){ $load4="pagination"; } require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/searchEngine.php';

    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';
?>

<body style="background: linear-gradient(15deg, rgb(86 0 255 / 21%), rgb(5 25 255 / 21%)), url(<?=$assetsLink?>images/99433.jpg);background-repeat: no-repeat;background-size: cover;background-attachment: fixed;background-position: bottom;"><!--style="background: linear-gradient(-15deg, rgba(255,255,255,0) 52%, #5F00E5), url(<?=$assetsLink?>images/2352.jpg); background-repeat: no-repeat; background-size: cover; background-attachment: fixed; height: auto;"-->
	<!-- STARTING BREADCRUMB -->
		<div class="breadcrumb desktop-only">
			Estás en: &nbsp; <a href="/" class="white-font wf-hover bold">INICIO</a> &nbsp; >  &nbsp; <b>RESULTADOS PARA:</b> <em><?=htmlspecialchars(trim($query));?></em>
		</div>
	<!-- /end BREADCRUMB -->

	<div class="mobile-only"> <!--Mobile Margin -->
		<br>
	</div>
	
    <div class="medium-container">
        <a onclick="window.history.back();" class="bold-hover wf-hover back-a-btn" style="margin-bottom: -7px;font-size: 1.34em;color: darksalmon;">« Volver atrás</a><?php
        if (isset($result) && $result == false){
            echo'<br><h1 class="center w-100p" style="font-family: Titillium-Bold;">¡TU CONSULTA ES MUY LARGA!</h1>
            <h2 class="center w-100p" style="margin-bottom: 250px;">Por favor utiliza menos palabras 🔪</h2>';
        } else{
            echo'<h1 class="bold">ESTO ES LO QUE HEMOS ENCONTRADO...</h1>'.
            ZoneSlider(null, null).'<br>'; $ok = 0; $cantRes=null;

            if (isset($sTM) && !empty($sTM)){ $ok=$ok+1;
                echo'<div class="grid-x grid-padding-x h4 marg-0 mob-carrierh">
                        <div class="large-9 small-12 cell">
                            <b>MARCAS</b>
                        </div>
                    </div>
                    <div class="slider">
                        <div class="slides p-cate-cards">';
                            foreach ($sTM as $tmId => $array) {
                                echo'<a href="carrier/?marca='.encode($tmId).'"><div class="grid-x white-font bold theme-hover hov-theme-hover" style="background-image: url('.$marcaImg_dir.$sTM[$tmId]['img'].'); height: 77px !important; background-position: center; background-size: contain; background-repeat: no-repeat; background-color: #fefaff; opacity: 0.89;">';
                                if ($sTM[$tmId]['lc'] == 1 OR $sTM[$tmId]['img'] == null){ echo'<div class="w-100p shadow-oneside ccc-label">'.$sTM[$tmId]['name'].'</div>'; } echo'
                                </div></a>';
                            } echo'
                        </div>
                    </div><br>';
            }

            if (isset($searchCats) && !empty($searchCats)) { $ok=$ok+1; $cantRes = count($searchCats);
                $lastOk = "groups";
                echo'<div class="grid-x grid-padding-x h3 mob-carrierh">
                        <div class="large-9 small-12 cell">
                            <b>ENCUENTRA...</b>
                        </div>';
                        if ($cantRes > 4 && !isset($_GET['f'])){
                            echo '<div class="large-3 small-12 cell centr-centro-pag">
                                    <a href="?query='.urlencode($_GET['query']).'&f=groups" class="button primary w-100p mob-w-80p marg-0 bold-hover" style="font-size: 1.25rem;padding: 6px 0;border-radius: 7px;border: 1px solid #fefaff;">Ver Más +</a>
                                </div>';
                        } echo'
                    </div>
                    <div class="grid-x grid-padding-x" style="width: 100%;">'; $echoCounter=0;
                        foreach ($searchCats as $catId => $array){
                            $echoCounter+=1;
                            if (!isset($_GET['f'])){ $max = 4; } else{ $max = $numElementos; }
                            if ($echoCounter <= $max){
                                echo'
                                <div class="large-3 medium-6 small-12 cell" style="opacity: 0.95;">
                                    <div class="finder-item shadow" style="background-image: url('.catImageLocation($searchCats[$catId]['imagen']).'); border-top-left-radius: 5px !important; border-top-right-radius: 5px !important;">
                                        <div class="fi-head sombra" style="border-top-left-radius: 5px !important; border-top-right-radius: 5px !important;">
                                            <h4 class="title"><b>'.$searchCats[$catId]['etiqueta'].'</b></h4>
                                        </div>
                                        <a class="button secondary searcherbtns-formato" style="width: 100%; margin: 0;" href="carrier/?c='.encode($catId).'">VER ESTO</a>
                                        <div class="grid-x" style="width: 100%; margin: 0;">
                                            <div class="medium-6 small-12 cell">
                                                <a class="button primary w-100p" href="carrier/?c='.encode($catId).'&mode=works-simple" style="margin: 0; font-size: .95em; height: 100% !important;">
                                                    VER TRABAJOS
                                                </a>
                                            </div>
                                            <div class="medium-6 small-12 cell">
                                                <a class="button primary w-100p" href="/account/dashboard/network/" style="margin: 0; font-size: .95em;">
                                                    SER PROVEEDOR
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>';
                            }
                        }
                echo'</div><br>';
            }

            if (isset($sPros) && !empty($sPros)){ $ok=$ok+1; $cantRes = count($sPros);
                $lastOk = "productos";
                echo'<div class="grid-x grid-padding-x h3 mob-carrierh">
                        <div class="large-9 small-12 cell">
                            <b>PRODUCTOS</b>
                        </div>';
                        if ($cantRes > 4 && !isset($_GET['f'])){
                            echo '<div class="large-3 small-12 cell centr-centro-pag">
                                    <a href="?query='.urlencode($_GET['query']).'&f=productos" class="button primary w-100p mob-w-80p marg-0 bold-hover" style="font-size: 1.25rem;padding: 6px 0;border-radius: 7px;border: 1px solid #fefaff;">Ver Más +</a>
                                </div>';
                        } echo'
                    </div>
                    <div class="grid-x grid-padding-x w-100p magic-x-slider-container overflow-x-pinkStyle">'; $echoCounter=0;
                        foreach ($sPros as $idProduct => $array) {
                            $echoCounter+=1;
                            if (!isset($_GET['f'])){ $max = 4; } else{ $max = $numElementos; }
                            if ($echoCounter <= $max){
                                sPros_UI_parser($idProduct, $sPros, "large-3 medium-4 small-6 cell magic-x-slider-element", "padding-bottom: 5px;");
                            }
                        } echo'
                    </div><br>';
            }

            if (isset($sWrks) && !empty($sWrks)){ $ok=$ok+1; $cantRes = count($sWrks);
                $lastOk = "trabajos";
                echo'<br><div class="grid-x grid-padding-x h3 marg-0 mob-carrierh">
                        <div class="large-9 small-12 cell">
                            <b>TRABAJOS</b>
                        </div>';
                        if ($cantRes > 4 && !isset($_GET['f'])){
                            echo '<div class="large-3 small-12 cell centr-centro-pag">
                                    <a href="?query='.urlencode($_GET['query']).'&f=trabajos" class="button primary w-100p mob-w-80p marg-0 bold-hover" style="font-size: 1.25rem;padding: 6px 0;border-radius: 7px;border: 1px solid #fefaff;">Ver Más +</a>
                                </div>';
                        } echo'
                    </div>
                    <div class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle" style="width: 100%; margin-top: -13px;">'; $echoCounter=0;
                        foreach ($sWrks as $idWork => $array){
                            $echoCounter+=1;
                            if (!isset($_GET['f'])){ $max = 4; } else{ $max = $numElementos; }
                            if ($echoCounter <= $max){
                                echo jobParser($sWrks,"searcher",$idWork,"large-3 medium-6 small-12",true);
                            }
                        } echo'
                    </div><br>';
            }

            if (isset($sUsrs) && !empty($sUsrs)) { $ok=$ok+1; $cantRes = count($sUsrs);
                $lastOk = "perfiles";
                echo'<br><div class="grid-x grid-padding-x h3 mob-carrierh">
                        <div class="large-9 small-12 cell">
                            <b>PERSONAS Y EMPRESAS</b>
                        </div>';
                        if ($cantRes > 4 && !isset($_GET['f'])){
                            echo '<div class="large-3 small-12 cell centr-centro-pag">
                                    <a href="?query='.urlencode($_GET['query']).'&f=perfiles" class="button primary w-100p mob-w-80p marg-0 bold-hover" style="font-size: 1.25rem;padding: 6px 0;border-radius: 7px;border: 1px solid #fefaff;">Ver Más +</a>
                                </div>';
                        } echo'
                    </div>
                    <div class="grid-x grid-padding-x" style="width: 100%;">'; $echoCounter=0;
                        foreach ($sUsrs as $usrId => $array){
                            $echoCounter+=1;
                            if (!isset($_GET['f'])){ $max = 4; } else{ $max = $numElementos; }
                            if ($echoCounter <= $max){
                                echo profileCard($array, $usrId, null, "large-3 medium-6 small-12 cell", null, 0); //0=sin target
                            }
                        }
                echo'</div><br>';
            }

            if ($ok == 0){
                echo '<br><h1 class="center w-100p" style="font-family: Titillium-Bold; margin-top: -33px;">NADA, NO ENCONTRAMOS LO QUE BUSCASTE 😭</h1>
                <h2 class="center w-100p" style="margin-bottom: 60px;">Es posible que aún no esté en Walk Technology... ¡esta es la tuya ☘!</h2>

                <div class="grid-x grid-padding-x">
                    <div class="large-4 small-12 cell"><a href="/account/dashboard/network/" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font" style="font-family: Titillium-Bold; font-size: 1.3em;">OFRECERLO AHORA</a></div>
                    <div class="large-4 small-12 cell"><a href="/contacto/" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font" style="font-family: Titillium-Bold; font-size: 1.3em;">SOLICITAR AYUDA PARA PUBLICAR</a></div>
                    <div class="large-4 small-12 cell"><a href="/pages/emprende/" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font" style="font-family: Titillium-Bold; font-size: 1.3em;">EMPRENDER EN WALK TECHNOLOGY</a></div>
                </div>';
            } elseif ($ok == 1 && !isset($_GET['f']) && $cantRes > 4){ //redirige a la vista ampliada del único tipo de resultado encontrado (solo si tiene más de 4 resultados)
                echo '<center><h3 class="pager bold">Cargando...</h3></center>
                <script>window.location="?query='.urlencode($_GET['query']).'&f='.$lastOk.'";</script>';
            }
        }
    ?></div><?php
    
    if (isset($_GET['query']) && isset($_GET['f']) && $ok > 0){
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
                <a href="?query='.urlencode($_GET['query']).'&f='.$_GET['f'].'&p='.$noPrePag.'" class="button secondary bold '.$preDisabled.' pag-btn"><img src="'.$assetsLink.'images/chevron-left.svg"> Página anterior</a>
                <a href="?query='.urlencode($_GET['query']).'&f='.$_GET['f'].'&p='.$noPostPag.'" class="button secondary bold '.$postDisabled.' pag-btn">Página siguiente <img src="'.$assetsLink.'images/chevron-right.svg"></a>
            </div>';
        }
    }
    
?></body>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>