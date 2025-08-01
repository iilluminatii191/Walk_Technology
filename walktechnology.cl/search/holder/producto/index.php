<?php $imgSrc=-1;
    $section = "pr_holder"; $js[1]="zepto"; $searchead=true;
    $extract_get = 0; $extract_post = 0; $extract_order="core";
    $modulo[1] = "analytics"; $modulo[2] = "security"; $modulo[3] = "accounts";
    $modulo[4] = "zonas"; $modulo[5] = "dinero"; $modulo[6] = "sell-items"; $modulo[7] = "categories";
    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

    $pid = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['me'])));

    $getBasis = mysqli_query($alienBD, "SELECT pr_type, nombre, marca, descripcion, ft, estado, images, variables FROM productos WHERE prid='$pid' AND estado='1'");
    $basis = mysqli_fetch_assoc($getBasis);
    if (empty($basis)){ header("Location: /"); }

    $title = $basis['nombre']; $thisAccZone=getActualZoneId();

    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';
?>

<body class="category-bg" style="background: linear-gradient(rgba(24, 6, 46,0.6),rgba(24, 6, 46,0.6)), url(<?=$assetsLink?>images/1764.jpg);">
	<!-- STARTING BREADCRUMB -->
		<div class="breadcrumb desktop-only">
			Estás en: &nbsp; <?=catBreadcrumb($basis['pr_type'], 1)?> &nbsp; >  &nbsp; <?=mb_strtoupper($title)?>
		</div>
        <div class="acc-side">
            <div class="mobile-only"><br><br></div>
            <div class="large-6 medium-12 right-align acc-side" style="line-height: 24px;">
                Estamos mostrando lo que tenemos disponible en <a href="#changeZone" class="white-font wf-hover cursiva bold"><b id="zName1"><?=$zoneName=getZoneNameById($thisAccZone)?></b>.<br>¿No es tu zona?, <span class="subrayado">haz clic aquí</span>.</a>
            </div>
        </div>
	<!-- /end BREADCRUMB -->

	<div class="mobile-only"> <!--Mobile Margin -->
		<br>
	</div>
    
    <a href="#modal1">
        <div class="thumbs" style="min-height: 340px;"><?php
            $imagenes = json_decode($basis['images'], true, 512, JSON_BIGINT_AS_STRING);
            if (!empty($imagenes)){ $c=null; $imgSrc=1;
                foreach ($imagenes as $key => $array) {
                    if ($imagenes[$key]['st'] == 1){
                        echo '<img style="height: 340px; opacity: .92;" src="'.$productImg_dir.$imagenes[$key]['img'].'">';
                        $c+=1; $imgPack[$c] = $imagenes[$key]['img'];
                    }
                }
            } else{
                echo '<img style="height: 340px; opacity: .92;" src="'.$errImg_link.'">';
                $c=1; $imgPack[$c] = null;
            }
        ?></div>
    </a>
    <div class="helping-thumbtag">Selecciona una imágen para ampliarla</div>
    
    <div class="mob-modern-pargin" style="padding-top: 0; padding-bottom: 0;">
        <div class="grid-x oneside-shadowcontainer" style="background: rgba(24, 6, 46,0.6);"><?php
            $variables = json_decode($basis['variables'], true, 512, JSON_BIGINT_AS_STRING);

            #Inventario y Precios
                $precio = "No hay ofertas para este producto."; $exeThis = false; $alertaStock = null;
                if (!isset($_GET['f']) OR $_GET['f'] == 0 OR $_GET['f'] == null){
                    $precio = pr_priceRank($pid, 1);

                } elseif ($_GET['f'] == 1){ //obtener invid específico
                    $thisInvId = decode($_GET['vml']);
                    $selectedInv=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT precio, stock, stock_type FROM pr_inventory WHERE inventor_id='$thisInvId' AND estado_pub=1"));
                    if (empty($selectedInv)){
                        $precio = pr_priceRank($pid, 1);
                    } else{
                        if ($selectedInv['stock_type'] == 0){ //limitado
                            if ($selectedInv['stock'] == 0){
                                $precio = pr_priceRank($pid, 1);
                            } else{ $okDo=true; }
                        } else{ $okDo=true; }

                        if (isset($okDo)){ $precio="$".number_format($selectedInv['precio'], 0, ',', '.'); $hideHint=true; }
                    }

                } elseif ($_GET['f'] == 2){ //obtener lo que tiene disponible un seller específico

                    $seller = decode($_GET['vml']);
                    $selectedInv=mysqli_query($alienBD, "SELECT bloque, precio, price_type, discounts, stock, stock_unity, disp, launch_date, next_rep, estado, facturable, adr_zone_cache FROM pr_inventory WHERE acc_owner='$seller' AND pid='$pid' AND estado_pub=1");

                }

            #UI del acordeon descripciones
                $chk = "checked";
                if (isset($get_obs) && mysqli_num_rows($get_obs)){
                    $get_obstauts = true; $chkDescrip = null; $chkObs = $chk;
                } else{ $get_obstauts = false; $chkDescrip = $chk; $chkObs = null; }
            
            #UI
            echo'<div class="large-4 small-12 G-marg">';

                if (!empty($basis['descripcion'])){ //Las imágenes que vayan a ser ingresadas a la descripcion deben ser revisadas, desinfectadas y subidas al servidor manualmente para prevenir ataques al cliente o al servidor.
                    echo'<br><div class="acordeon change-Scrolldown">
                        <input type="radio" name="f-acordeons" id="f1" '.$chkDescrip.'>
                        <label for="f1" class="acordeon-titulo">
                            Descripción
                            <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                        </label>
                        <div class="acordeon-content white-font usecheckbox" style="font-size: 1.05em;">
                            '.nl2br(strip_tags(htmlspecialchars_decode($basis['descripcion']), "<b><u><em><strike><img><h1><h2><h3><h4><h5><h6><span><p><div>")).'
                        </div>
                    </div>';
                }

                $ft = json_decode($basis['ft'], true, 512, JSON_BIGINT_AS_STRING);
                if (!empty($ft)){
                    echo'<br><div class="acordeon change-Scrolldown">
                        <input type="radio" name="f-acordeons" id="f2">
                        <label for="f2" class="acordeon-titulo">
                            Ficha Técnica
                            <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                        </label>
                        <div class="acordeon-content white-font usecheckbox">';
                            foreach ($ft as $key => $array){
                                if (!empty($ft[$key]['lb']) && !empty($ft[$key]['ct'])) {
                                    echo'<div class="grid-x ft-config">
                                        <div class="large-6 small-12 center cabecera">
                                            '.$ft[$key]['lb'].'
                                        </div>
                                        <div class="large-6 small-12 center cursiva" style="font-weight: normal !important;">
                                            '.$ft[$key]['ct'].'
                                        </div>
                                    </div>';
                                }
                            }
                        echo'</div>
                    </div>';
                }
                
                if ($get_obstauts == true){
                    echo'<br><div class="acordeon change-Scrolldown">
                        <input type="radio" name="f-acordeons" id="f3" '.$chkObs.'>
                        <label for="f3" class="acordeon-titulo">
                            Observaciones
                            <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                        </label>
                        <div class="acordeon-content white-font">
                            <ul style="list-style: square;">';
                                while($obs = mysqli_fetch_assoc($get_obs)) {
                                    if (!empty($obs['observacion'])) {
                                        echo '<li><h5>'.$obs['observacion'].'</h5></li>';
                                    }
                                } echo'
                            </ul>
                        </div>
                    </div>';
                }

                if (isset($filters)){
                    echo'mostrando este vendedor...';
                }

            ?></div>
            <div class="large-8 small-12 G-marg2 shadow-oneside main-theme" style="border-top-left-radius: 50px; background: rgba(85, 26, 244, .8);" id="varsContainer"><?php
                $noMarca = $basis['marca']; $chkMarca = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT marca FROM pr_marcas WHERE marcid='$noMarca'"));
                ?><p class="pg-marca"><a href="/search/carrier/?marca=<?=encode($noMarca)?>" class="white-font wf-hover"><?=$chkMarca['marca']?></a></p>
                <p class="pg-name"><?=$basis['nombre']?></p>
                <p class="pg-price pg-up-marg">
                    <img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 32px; margin-top: -3px;"> &nbsp; <?=$precio?><?php
                    if (!isset($hideHint)){ ?>
                        &nbsp;
                        <a class="tipDoor white-font">
                            <img src="<?=$assetsLink?>images/question-circle-white.svg">
                            <span class="dark-font tipContent">Te mostramos un rango de precios para que tengas una idea del valor del producto.<br><b>Es tú decisión a qué proveedor y a qué precio lo comprarás.</b></span>
                        </a><?php
                    } ?>
                </p>
                <?=$alertaStock?>

<? ### RELACIONADOS ?>
                <!--<p class="marg-0 pg-var-holder">O elige otra variedad...</p>
                <hr class="marg-0">
                <div class="grid-x">
                    <div class="large-4 medium-6 small-12">
                        <a href="" class="grid-x white-font varbtn">
                            <div class="medium-10 small-11 vb-s1">
                                Cachantún sin Gas
                            </div>
                            <div class="medium-2 small-1 vb-s2">
                                <img src="<?=$assetsLink?>images/chevron-right-white.svg">
                            </div>
                        </a>
                    </div>
                    <div class="large-4 medium-6 small-12">
                        <a href="" class="grid-x white-font varbtn">
                            <div class="medium-10 small-11 vb-s1">
                                Cachantún con Gas Ligero
                            </div>
                            <div class="medium-2 small-1 vb-s2">
                                <img src="<?=$assetsLink?>images/chevron-right-white.svg">
                            </div>
                        </a>
                    </div>
                </div>--><?php

                if (isset($okDo)){
                    $urlExtension="&f=".$_GET['f']."&vml=".htmlspecialchars($_GET['vml']);
                }
                
                ?><form action="check-in.php?me=<?=urlencode($_GET['me'])?><?=@$urlExtension?>" method="post" id="selForm">
                    <div class="grid-x"><?php
                        echo'<input type="hidden" name="zn" id="zn3" value="'.base64_encode($zoneName).'">';
                        echo'<input type="hidden" name="zid" value="'.base64_encode($thisAccZone).'">';
                        if (!empty($variables) && $precio != "No hay ofertas para este producto.") {
                            $contenido = null;
                            foreach ($variables as $encId => $array){
                                if ($variables[$encId]['jer'] == 0){ //jerarquía 0=encabezados
                                    $encName[$encId] = $variables[$encId]['var'];
                                    $opciones[$encId] = null;

                                    if (!isset($encRank)){ $encRank = $encId; } else{ $encRank.=",".$encId; }

                                    //Búsqueda de los hijos de la etiqueta
                                    foreach ($variables as $optId => $array){
                                        //echo $variables[$optId]['jer']." - ".$variables[$optId]['dad'].":$encId<br><br>";
                                        if ($variables[$optId]['jer'] == 1 && $variables[$optId]['dad'] == $encId){
                                            $optName = $variables[$optId]['var'];

                                            if (!isset($opciones[$encId])){
                                                $opciones[$encId] = '<input type="radio" name="selections['.$encId.']" id="var'.$optId.'" value="'.$optId.'" required checked>
                                                <label class="w-100p" for="var'.$optId.'">'.$optName.'</label>';
                                            } else{
                                                $opciones[$encId] .= '<input type="radio" name="selections['.$encId.']" id="var'.$optId.'" value="'.$optId.'" required>
                                                <label class="w-100p" for="var'.$optId.'">'.$optName.'</label>';
                                            }
                                        }
                                    }

                                    //Contenido
                                    $contenido.='<div class="large-4 medium-6 small-12 pgvh-separator usecheckbox">
                                        <p class="marg-0 pg-var-holder">Elige '.$encName[$encId].'</p>
                                        <hr class="marg-0 pgvh-var">
                                        '.$opciones[$encId].'
                                    </div>';
                                }
                            } echo $contenido;
                            echo'<input type="hidden" name="encRank" value="'.base64_encode($encRank).'">';
                            echo'<input type="hidden" name="zeVal" value="'.base64_encode($precio).'">';
                        } ?><div class="large-4 medium-6 small-12 pgvh-separator usecheckbox invisible">
                            <p class="marg-0 pg-var-holder">Cantidad</p>
                            <hr class="marg-0 pgvh-var">
                                <div class="pgvhi-var">
                                    <input type="number" name="cantidad" placeholder="Escribe aquí la cantidad" style="margin-bottom: 13px;" required value="1">
                                </div>
                        </div>
                        <div class="large-4 medium-6 small-12 pgvh-separator" id="btn2focus"><?php
                            if ($precio == "No hay ofertas para este producto."){ echo'
                                <div class="centr-centro-pag" style="height: 100%;"><a href="/account/dashboard/network/" class="button secondary w-100p marg-0" style="font-size: 1.12em; height: 47.9px; font-family: Titillium-Bold;border-radius: 30px;">OFRECER ESTE PRODUCTO</a></div>';
                            } else{
                                if (isset($okDo)) { ?>
                                    <br><input type="radio" id="btn1" name="actLever" value="sponsoredSale" onclick='$("#selForm").submit();'>
                                    <label for="btn1" class=" marg-0 centr-centro-pag w-100p pg-orderbtn bold" style="font-size: 1.39em; background: #fefaff !important; color: #4b00b5 !important;height: 47.9px; font-family: Titillium-Bold; border-radius: 7px;">COMPRAR AHORA</label>

                                    <input type="radio" id="btn2" name="actLever" value="VER OFERTAS" onclick='$("#selForm").submit();'>
                                    <label for="btn2" class=" marg-0 centr-centro-pag w-100p" style="font-size: .9em;background: transparent !important;color: #fefaff96/*#fefaffb0*/ !important;height: 47.9px;margin-bottom: 13px !important; margin-top: -6px !important;">VER MÁS VENDEDORES</label>
                                     <?php
                                } else{ ?>
                                    <br><input type="radio" id="btn1" name="actLever" value="VER OFERTAS" onclick='$("#selForm").submit();'>
                                    <label for="btn1" class=" marg-0 centr-centro-pag w-100p pg-orderbtn" style="font-size: 1.12em; background: transparent !important; color: #fefaff !important; height: 47.9px; border: 1px solid #fefaff; margin-bottom: 13px !important;">VER OFERTAS</label>

                                    <input type="radio" id="btn2" name="actLever" value="COMPRA RÁPIDA" onclick='$("#selForm").submit();'>
                                    <label for="btn2" class=" marg-0 centr-centro-pag w-100p pg-orderbtn bold" style="font-size: 1.12em; background: #fefaff !important; color: #4b00b5 !important;height: 47.9px;">COMPRA RÁPIDA</label><br><?php
                                }
                            } ?>
                        </div>
                    </div>
                </form>
            </div>

            <div class="small-12 main-theme" id="seller" style="display: none;">Easter egg en bandeja XD😆</div>
        </div>
    </div>
    
    <div class="modal" id="error-NotAvailableInZone">
        <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
        <div class="content center" style="background: rgb(0,0,0,.78); display: block;">
            <br><h1>Oopss, lo sentimos...</h1>
            <h4>Este producto con las especificaciones seleccionadas no se encuentra disponible en la zona especificada <em>(Araucanía, Lautaro)</em>.<br>A continuación te mostraremos lo disponible en esta zona.</h4>
            <a href="" class="button primary" style="font-size: 1.3em;">VER LO DISPONIBLE EN MI ZONA</a>
        </div>
    </div>

    <div class="modal" id="zoneFilter-Incident">
        <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
        <div class="content center" style="background: rgb(0,0,0,.78); display: block;">
            <br><h1>Lo sentimos...</h1>
            <h4>No tenemos ofertas disponibles <!--en el país--> <!--en tu zona (Lautaro, IX Región)--> <!--ni con despacho hasta acá-->; <!--sin embargo, podemos mostrarte ofertas que tenemos disponibles en otras zonas (puedes enviarles mensajes a los vendedores para llegar a un acuerdo de despacho)--> <!--¿quieres que te mostremos las ofertas que tenemos a nivel nacional para llegar a un acuerdo de despacho del producto con un vendedor?--></h4>
            <a href="" class="button primary" style="font-size: 1.3em;">BTN VAL</a>
        </div>
    </div>
    
    <div class="modal" id="changeZone">
        <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
        <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; padding: 12px; display: block;">
            <div style="overflow: auto; height: 100%;">
                <div style="margin: 17px;">
                    <h3 style="margin-bottom: -2px;">Necesitas este producto disponible en...</h3>
                    <?=ZoneSlider(null, null);?>
                </div>
            </div>
        </div>
    </div><?php

    echo imgModalPrinter(@$imgPack, $imgSrc, @$c);
?><div id="imageZone"></div>

<script>
$('#selForm').submit(function (ev) {
    $.ajax({
      type: $('#selForm').attr('method'), 
      url: $('#selForm').attr('action'),
      data: $('#selForm').serialize(),
      beforeSend: function () {
          document.getElementById("seller").style.display="block";
          window.location.hash = '#seller';
          $("#seller").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Cargando...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(espera un momento</em> 😬<em>)</em></h3></div></div>"); //alert('wait...');
      },
      success: function (data){
          window.location.hash = '#seller';
          $("#seller").html(data);
      },
      error: function (data){
          window.location.hash = '#seller';
          $("#seller").html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
      }
    });
    ev.preventDefault();
});
</script>
</body><?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>