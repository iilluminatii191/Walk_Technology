<?php
$section = "carrier"; $searchead=true;
$extract_get = 0; $extract_post = 0; $extract_order="core";
$modulo[1] = "analytics"; $modulo[2] = "security"; $modulo[3] = "accounts"; $modulo[8] = "profiles";
$modulo[4] = "zonas"; $modulo[5] = "dinero"; $modulo[6] = "categories"; $modulo[7] = "trabajos";
$modulo[9] = "sell-items"; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

#Busqueda de la categoría y redirigir a inicio si parámetros son inválidos
    $carrierBg=$assetsLink."images/37778.jpg";
    if (!empty($_GET['c'])) {
        $catId = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['c'])));

        $getCat = mysqli_query($alienBD, "SELECT etiqueta, imagen, c_bg, us34, tipo, display_type, descripcion, reqs_gral_buyer FROM categorias WHERE cid='$catId'");
        if (!mysqli_num_rows($getCat)){ header("Location: /"); }
        else{ $cat=mysqli_fetch_assoc($getCat); } $okCat=true; $filtroPBreak="pr_type='$catId'"; $prFiltro=1; //1=pr_type

        if ($cat['tipo'] == 2 OR $cat['tipo'] == 4){ //servicio o producto a medida
            header("Location: ".$svLink.encode($catId)); exit();
        }

        $carrierBg = $cat['c_bg'] ? $carrierBg_dir.$cat['c_bg'] : $carrierBg; $breadcrumb=catBreadcrumb($catId, 0);
        if (empty($cat['imagen'])){ $imgLoc=$assetsLink."images/37778.jpg"; }
        else{ $imgLoc=catImageLocation($cat['imagen']); }

        #QUERY PARA OBTENER LAS SUBCATEGORÍAS
            $qChilds="SELECT cat_id FROM cat_tree WHERE parent='$catId'";
        
    } elseif (!empty($_GET['marca'])){
        $catId = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['marca'])));

        $getCat = mysqli_query($alienBD, "SELECT marca, img, c_bg, descripcion FROM pr_marcas WHERE marcid='$catId' AND estado=1");
        if (!mysqli_num_rows($getCat)){ header("Location: /"); }
        else{ $cat=mysqli_fetch_assoc($getCat); }

        $cat['etiqueta']=$cat['marca'];
        $carrierBg = $cat['c_bg'] ? $marcaBgImg_dir.$cat['c_bg'] : $carrierBg; //$marcaBgImg_dir;
        $breadcrumb='<a href="/" class="white-font wf-hover bold">INICIO</a>';
        $imgLoc=$marcaImg_dir.$cat['img'];

        $filtroPBreak="marca='$catId'"; $prFiltro=2; //2=marca
    } else{ header("Location: /"); }

#OBTENER BEBÉS (PAGINACIÓN AUN NO RESUELTA)
    if (!isset($modo) && isset($okCat)){
        $getChilds=mysqli_query($alienBD,$qChilds);
        if (!empty($getChilds) && mysqli_num_rows($getChilds)){
            $childSlider=null; $cat4sv=array(); $wawa=array();
            while ($Children=mysqli_fetch_assoc($getChilds)){
                $catInfo = catLookup($Children['cat_id']);
                $childSlider.='<a href="?c='.encode($Children['cat_id']).'"><div class="grid-x white-font bold theme-hover hov-theme-hover" style="background-image: url('.catImageLocation($catInfo['imagen']).');">
                    <div class="w-100p shadow-oneside ccc-label">'.$catInfo['etiqueta'].'</div>
                </div></a>';

                if ($catInfo['tipo'] == 2 OR $catInfo['tipo'] == 4){
                    $cat4sv[$Children['cat_id']]['img']=$catInfo['imagen'];
                    $cat4sv[$Children['cat_id']]['tp']=$catInfo['tipo'];
                    $cat4sv[$Children['cat_id']]['label']=$catInfo['etiqueta'];
                }
                if ($catInfo['tipo'] == 2){ $getServis = true; }
                if ($catInfo['tipo'] == 4){ $getMix = true; }

                #ALMACENAR INFO PARA BUCLE
                    $wawa[$catInfo['tipo']][]=$Children['cat_id'];
                    $vv="vvActivate".$catInfo['tipo'];
                    if (!isset($$vv)){ $$vv=1; }

            }
        }
    }

#OBTENER LOS BEBÉS DE LOS BEBÉS
    if (isset($wawa)){
        $qChilds='SELECT cat_id FROM cat_tree WHERE parent IN (';
        foreach ($wawa as $thipo => $wawxs){
            foreach ($wawxs as $wawx => $vital){
                if (isset($ok2Ask)){ $qChilds.=", "; }
                $qChilds.="'$vital'"; $ok2Ask=true;
            }
        }
        $qChilds.=")";

        $getChildsDeChilds=mysqli_query($alienBD,$qChilds);
        if (!empty($getChildsDeChilds) && mysqli_num_rows($getChildsDeChilds)){
            while ($Children=mysqli_fetch_assoc($getChildsDeChilds)){
                $catInfo = catLookup($Children['cat_id']);

                $wawa[$catInfo['tipo']][]=$Children['cat_id'];
                $vv="vvActivate".$catInfo['tipo'];
                if (!isset($$vv)){ $$vv=1; }

                #trozo repetido/copiado del obtener bebés
                if ($catInfo['tipo'] == 2 OR $catInfo['tipo'] == 4){
                    $cat4sv[$Children['cat_id']]['img']=$catInfo['imagen'];
                    $cat4sv[$Children['cat_id']]['tp']=$catInfo['tipo'];
                    $cat4sv[$Children['cat_id']]['label']=$catInfo['etiqueta'];
                }
                if ($catInfo['tipo'] == 2){ $getServis = true; }
                if ($catInfo['tipo'] == 4){ $getMix = true; }
            }
        }
    }


#BUCLE PARA OBTENER LOS ÍTEMS DE LOS BEBÉS Y NIETOS
    $filtrWk="cat_id='$catId'";
    //ARMAR CONSULTA EN PAQUETE DE LOS PR, SV, Y OTRAS COSAS BAJO LAS CATS. BEBÉS
    if (isset($wawa)){
        #PREPARAR EL IN
            if (isset($vvActivate1)){ //PRODUCTOS
                if ($prFiltro == 1){ $filtroPBreak="pr_type IN ('$catId'"; }
                else{ $filtroPBreak="marca IN ('$catId'"; } //se infiere que el otro es el fitro de marca... sino crucecita...
            }/* elseif (isset($vvActivate3)){*/ //trabajo
                $filtrWk="cat_id IN ('$catId'";
            /*}*/

        #BUCLE
            foreach ($wawa as $thipo => $wawxs){
                foreach ($wawxs as $wawx => $vital){
                    if ($thipo == 1){ $filtroPBreak.=", '$vital'"; } //pr
                    /*elseif ($thipo == 3){*/ $filtrWk.=", '$vital'";/*}*/ //trabajos
                }
            }

        #CERRAR IN
            if (isset($vvActivate1)){ //PRODUCTOS
                $filtroPBreak.=")";
            }/* elseif (isset($vvActivate3)){*/ //trabajo
                $filtrWk.=")";
            /*}*/
    }


#ALMACENAR CONSULTAS
    $modo=@$_GET['modo']; $numElementos=16;
    if (isset($_GET['p'])){ $pagina = $_GET['p']; } else{ $pagina=null; }
    if (isset($_GET['p'])){ $limit = (($pagina - 1) * $numElementos).", ".($numElementos+1); }
    else{ $limit = 5;}

    #PRODUCTOS
        $qProducts="SELECT prid, nombre, images FROM productos WHERE estado=1 AND $filtroPBreak LIMIT $limit";

    if (isset($okCat)){
        #TRABAJOS
            $qWorks="SELECT wid FROM trab_categories WHERE $filtrWk ORDER BY fecha_reg DESC LIMIT $limit";
    }

#EJECUTAR CONSULTAS
    if (!isset($modo) OR $modo == "producto"){
        $getProducts=mysqli_query($alienBD, $qProducts);
    }

    if (isset($okCat) && (!isset($modo) OR $modo == "trabajos")){
        $getTrabajos=mysqli_query($alienBD, $qWorks);
    }

#Configs. para paginación
    if (isset($modo) && isset($_GET['p'])) {
        if (isset($_GET['p'])){ $pagina = $_GET['p']; } else{ $pagina=1; }
        $noPrePag = $pagina - 1; $noPostPag = $pagina + 1; $preDisabled=null; $postDisabled=null;
        if ($pagina == 1){ $noPrePag = $pagina; $preDisabled="disabled"; }
    }

#Dep. ui
$title = ucfirst(mb_strtolower($cat['etiqueta'])); $sombra_var=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';
?>
    
<body class="lightdark-bg">
    <div class="grid-x oneside-shadowcontainer category-bg" style="background: linear-gradient(rgba(24, 6, 46,0.6),rgba(24, 6, 46,0.6)), url(<?=$carrierBg?>); min-height: 90vh;">
        <div class="large-3 medium-12 small-12 shadow-oneside" style="background-color: #4e00bd;/*#4e02ba*/ margin-bottom: 0; opacity: 0.93;border-bottom-left-radius: /*29px*/3px;border-bottom-right-radius: 18px;margin-bottom: 15px;">
            <div class="holder-head" style="background-image: url(<?=$imgLoc?>);">
                <div class="sombra-inv hh-padding" style="opacity: 1;">
                    <?=$title?>
                </div>
            </div><?php

           #if ($cat['tipo'] == 1){ echo'
           #    <p class="pg-price pg-up-marg">
           #        <img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 32px; margin-top: -5px;"> &nbsp; Entre 
           #        <span class="cursiva bold">$5.500</span> y <span class="cursiva bold">$28.300</span>
           #        &nbsp;
           #        <a class="tipDoor white-font">
           #            <img src="'.$assetsLink.'images/question-circle-white.svg">
           #            <span class="dark-font tipContent">El precio dependerá del producto que escojas.</span>
           #        </a>
           #    </p>';
           #}
            
            if (!empty($cat['descripcion'])){
                echo'<p class="he-title"><img src="'.$assetsLink.'images/info-circle.svg" style="margin-top: -3px; height: 21px;">&nbsp; Información</p>
                <div class="he-tcontent" style="line-height: 23px;">'.nl2br(htmlspecialchars_decode($cat['descripcion'])).'</div>';
            }

            if (!empty(@$cat['reqs_gral_buyer'])){
                echo'<p class="he-title">Condiciones de Venta</p>
                <div class="he-tcontent">
                    <ul class="check-list">';

                    $requisitos = json_decode($cat['reqs_gral_buyer'], true, 512, JSON_BIGINT_AS_STRING);
                    foreach ($requisitos as $req){
                        if (!empty($req)){ echo "<li>".trim($req)."</li>"; }
                    }

                echo'</ul></div>';
            }

            ?>
            <!--estos filtros no funcionan, están literalmente de bonito para la demo 
            <p class="he-title">Filtrar resultados por...</p>
            <div class="he-tcontent"><form action="" method="get">
                <input type="submit" class="button secondary bold w-100p" style="margin: 0; font-size: 1.13em; padding: 7px;" href="" value="FILTRAR RESULTADOS">
                <div class="acordeon change-Scrolldown">
                    <input type="radio" name="f-acordeons" id="f1">
                    <label for="f1" class="acordeon-titulo marg-0">
                        Marca
                        <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                    </label>
                    <div class="acordeon-content white-font usecheckbox">
                        <input type="checkbox" name="filtro12" id="f12op1" value="df">
                        <label class="w-100p" for="f12op1">df</label>
                        <input type="checkbox" name="filtro12" id="f12op2" value="dagxc">
                        <label class="w-100p" for="f12op2">sdfz</label>
                    </div>
                </div>
                <div class="acordeon change-Scrolldown">
                    <input type="radio" name="f-acordeons" id="f3">
                    <label for="f3" class="acordeon-titulo marg-0">
                        Tienda / Vendedor
                        <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                    </label>
                    <div class="acordeon-content white-font usecheckbox">
                        <input type="checkbox" name="filtro1" id="f1op1" value="wt">
                        <label class="w-100p" for="f1op1">Walk Technology</label>
                    </div>
                </div>
            </form></div> fin filtros -->
        </div>
        <div class="large-9 medium-12 small-12">
            <div class="desktop-only" style="margin: 28px;">
                Estás en: &nbsp; <?=$breadcrumb?> &nbsp; > &nbsp; <?=$cat['etiqueta']?>
            </div>
            <div class="medium-container" style="padding-top: 0;">
                <div class="mobile-only"><br><br><br></div>
                <div class="zoneRightOp">
                    <div class="large-6 medium-12 right-align" style="line-height: 24px;">
                        Estamos mostrando lo que tenemos disponible en <a href="#changeZone" class="white-font wf-hover cursiva bold"><b><?=$zName=getActualZoneName()?></b>.<br>¿No es tu zona?, <span class="subrayado">haz clic aquí</span>.</a>
                    </div>
                </div><br><br><?php
                
                if (!empty(@$getChilds) && mysqli_num_rows($getChilds)){ //son los hijos de las cats
                    echo'<div class="grid-x grid-padding-x h2 mob-carrierh">
                        <div class="small-12">
                            <b>ENCUENTRA...</b>
                        </div>
                    </div><hr style="margin-top: 0; border-color: #fefaff;">
                    <div class="slider">
                        <div class="slides p-cate-cards">'.$childSlider.'</div>
                    </div><br>';
                }

                if (!empty($getProducts) && mysqli_num_rows($getProducts)){
                    $cantRes=mysqli_num_rows($getProducts);
                    if ($modo == "productos"){
                        echo'<h2 class="marg-0"><b>PRODUCTOS</b></h2>
                        <h4 class="pager">Página 1</h4>';
                        $gridAddin=null; $itemSize="large-3 small-6 cell"; $okPagination=true;
                    } else{
                        echo'<br><div class="grid-x grid-padding-x h2 mob-carrierh">
                            <div class="large-9 small-12">
                                <b>PRODUCTOS</b>
                            </div>';
                            if ($cantRes > 4) { echo'
                                <div class="large-3 small-12 cell centr-centro-pag">
                                    <a href="?c='.urlencode($_GET['c']).'&modo=productos" class="button secondary w-100p mob-w-80p marg-0 bold-hover" style="font-size: 1.25rem; padding: 9px 0;">Ver Más +</a>
                                </div>';
                            } echo'
                        </div><hr style="margin-top: 0; border-color: #fefaff;">';
                        $gridAddin="magic-x-slider-container overflow-x-pinkStyle";
                        $itemSize="large-4 medium-6 small-12 cell magic-x-slider-element";
                    }

                    echo'<div class="grid-x grid-padding-x w-100p '.$gridAddin.'">';
                        $sPros=null; $echoCounter=0; $numElementos = 24;
                        while ($product = mysqli_fetch_assoc($getProducts)){
                            unset($sPros); $sPros=array(); $idProduct = $product['prid'];
                            $sPros[$idProduct]['img'] = pr1stImage($product['images']);
                            $sPros[$idProduct]['nombre'] = $product['nombre'];
                            $sPros[$idProduct]['priceRank'] = pr_priceRank($idProduct, 0);
                            if (isset($okPagination)){
                                $echoCounter+=1;
                                if (!isset($_GET['mode'])){ $max = 4; } else{ $max = $numElementos; }

                                if ($echoCounter <= $max){
                                    sPros_UI_parser($idProduct, $sPros, $itemSize, "padding-bottom: 5px;");
                                }
                            } else{ sPros_UI_parser($idProduct, $sPros, $itemSize, "padding-bottom: 5px;"); }
                        }
                    echo'</div>';
                }

                if (!empty(@$getServis) OR @$cat['tipo'] == 2){
                    echo'<br><div class="grid-x grid-padding-x h2 mob-carrierh">
                        <div class="small-12">
                            <b>SERVICIOS</b>
                        </div>
                    </div><hr style="margin-top: 0;border-color: #fefaff;">';
                    $itemSize="large-4 medium-6 small-12 cell magic-x-slider-element";
                    echo'<div class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle w-100p">';
                        if ($cat['tipo'] == 2){ svGral_UI_parser($catId, $cat, $itemSize, "padding-bottom: 5px;"); }
                        if (!empty($cat4sv)){
                            foreach ($cat4sv as $id => $cont){
                                if ($cont['tp'] == 2){
                                    $data['etiqueta']=$cont['label']; $data['imagen']=$cont['img'];
                                    svGral_UI_parser($id, $data, $itemSize, "padding-bottom: 5px;");
                                    unset($data);
                                }
                            }
                        }
                    echo'</div>';
                }

                if (!empty(@$getMix) OR @$cat['tipo'] == 4){
                    echo'<br><div class="grid-x grid-padding-x h2 mob-carrierh">
                        <div class="small-12">
                            <b>PRODUCTOS PERSONALIZADOS</b>
                        </div>
                    </div><hr style="margin-top: 0;border-color: #fefaff;">';
                    $itemSize="large-4 medium-6 small-12 cell magic-x-slider-element";
                    echo'<div class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle w-100p">';
                        if ($cat['tipo'] == 4){ svGral_UI_parser($catId, $cat, $itemSize, "padding-bottom: 5px;"); }
                        if (!empty($cat4sv)){
                            foreach ($cat4sv as $id => $cont){
                                if ($cont['tp'] == 4){
                                    $data['etiqueta']=$cont['label']; $data['imagen']=$cont['img'];
                                    svGral_UI_parser($id, $data, $itemSize, "padding-bottom: 5px;");
                                    unset($data);
                                }
                            }
                        }
                    echo'</div>';
                }

                if (!empty($getTrabajos) && mysqli_num_rows($getTrabajos)){
                    echo'<br><br><div class="grid-x grid-padding-x h2 mob-carrierh">
                            <div class="large-9 small-12">
                                <b>OFERTAS DE TRABAJO</b>
                            </div>';
                            $cantRes=mysqli_num_rows($getTrabajos); if ($cantRes > 4){ echo'
                                <div class="large-3 small-12 cell centr-centro-pag">
                                    <a href="?c='.urlencode($_GET['c']).'&modo=trabajos" class="button secondary w-100p mob-w-80p marg-0 bold-hover" style="font-size: 1.25rem; padding: 9px 0;">Ver Trabajos</a>
                                </div>';
                            } echo'
                        </div><hr style="margin: 0; border-color: #fefaff;">
                        <div class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle" style="width: 100%;">';

                    while ($trabajo4ThisCat = mysqli_fetch_assoc($getTrabajos)){
                        $thisJobId = $trabajo4ThisCat['wid'];

                        $getJobInfo = mysqli_query($alienBD, "SELECT tid, cargo, empleador, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato, estado FROM trabajos WHERE tid='$thisJobId'");
                        $jobInfo = mysqli_fetch_assoc($getJobInfo);


                        ####FALTA HACER FILTRADO DE ESTADOS!! (QUE SOLO SE MUESTREN LOS TRABAJOS CON ESTADO > 1.) EL MOTOR DE BÚSQUEDA TAMPOCO HACE ESTE FILTRO. CORREGIR ####

                        echo jobParser($jobInfo,"direct",$thisJobId,"large-4 medium-6 small-12",true);
                    }
                    echo'</div>';
                }

                if (isset($okPagination) && isset($_GET['mode'])){
                    if ($cantRes < ($numElementos + 1)){ $noPostPag = $pagina; $postDisabled="disabled"; }

                    if ($preDisabled == "disabled" && $postDisabled == "disabled"){
                        echo'<center><h3 class="pager bold">No tenemos más resultados aquí 😭</h3>
                        <div class="grid-x grid-padding-x w-50p mob-w-100p">
                            <div class="large-6 small-12 cell"><a onclick="history.back(-1)" class="button primary w-100p" style="font-family: Titillium-Bold; font-size: 1.3em; border-radius: 15px; padding: 12px; border: 3px solid #fefaff;">VOLVER ATRÁS</a></div>
                            <div class="large-6 small-12 cell"><a href="/accounts/dashboard/network/" class="button primary w-100p" style="font-size: 1.3em; border-radius: 15px; padding: 12px; border: 3px solid #fefaff;">QUIERO PUBLICAR</a></div>
                        </div></center><br>';
                    } else{
                        echo'<div class="centr-centro-pag">
                            <a href="?p='.$noPrePag.'" class="button secondary bold '.$preDisabled.' pag-btn"><img src="'.$assetsLink.'images/chevron-left.svg"> Página anterior</a>
                            <a href="?p='.$noPostPag.'" class="button secondary bold '.$postDisabled.' pag-btn">Página siguiente <img src="'.$assetsLink.'images/chevron-right.svg"></a>
                        </div>';
                    }
                }
            ?></div>
        </div>

    </div>

<div class="modal" id="changeZone">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; padding: 12px; display: block;">
        <div style="overflow: auto; height: 100%;">
            <div style="margin: 17px;">
                <h3 style="margin-bottom: -2px;">Ver lo disponible en...</h3>
                <?=ZoneSlider(null, null);?>
            </div>
        </div>
    </div>
</div>
<!--</body>-->
<div class="category-bg" style="background: linear-gradient(rgba(24, 6, 46,0.6),rgba(24, 6, 46,0.6)), url(<?=$carrierBg?>);">
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>