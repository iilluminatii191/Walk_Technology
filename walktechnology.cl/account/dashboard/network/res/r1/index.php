<?php
$here = "network"; $var = "res-r1"; extract($_GET);
if (base64_decode($thing) == "producto" OR base64_decode($thing) == "servicio" OR base64_decode($thing) == "trabajo"){ } else{ header('Location: /account/dashboard/network/?error=1'); $thing=null; }

require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php'; $opc=12;

if (!isset($thing)){ $thing = null; } //seguro por si de todas formas se viola el primer filtro
if (base64_decode($actMode) == "draft") {
    if (checkAcc4Draft($draft, $bus, $bridge) == false OR !isset($thing)) {
        echo '🤔'; $thing = null;
    }
}

if (!empty($_POST['st_M'])){ //término de búsqueda
    $load4 = "r1_Conf"; $searchTerm = $_POST['st_M'];
    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/searchEngine.php';
} elseif (!empty($_GET['c4t'])){ //muestra los hijos de esa categoría previo analisis si corresponde a pasarela
    $modeRecTree=true; $cat2getChildren = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['c4t'])));
    $getChildren = mysqli_query($alienBD, "SELECT cat_id FROM cat_tree WHERE parent='$cat2getChildren'");
}

if (base64_decode($thing) == "producto") {

    $title = "Publicar un Producto o Servicio";

    $step_Title = 'Busca el ítem que quieres publicar';
    $step_Descrip = 'Si no lo encuentras, selecciona qué tipo de producto/servicio es (agrupador). Si tampoco aparece, oprime el botón "Agregar agrupador" al final de los resultados <b>(busca algo y aparecerá el botón)</b>.';

    if (!isset($modeRecTree)) {
        $enableExplain = true; $explain_Title = "Cómo buscar <em>(ejemplos)</em>";
        $srchExample='<div class="acordeon change-Scrolldown">
                        <input type="radio" name="how2" id="h2producto">
                        <label for="h2producto" class="acordeon-titulo marg-0" style="margin-bottom: 6px !important; line-height: 27px; border-radius: 5px;">
                            Si quieres publicar un PRODUCTO
                            <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down" style="margin-top: -1px;">
                        </label>
                        <div class="acordeon-content">Si por ejemplo vendes una cámara fotográfica de marca X modelo 123, debes empezar buscando la "cámara modelo 123" de la marca X; si la encuentras, seleccionala para subir tu oferta.<br><b>Si el producto tiene código de barra, escríbelo para encontrarlo más facilmente.</b><br><br>Si no lo encuentras, debes buscar el tipo de producto (agrupador), que en este caso sería "cámara fotográfica", y seleccionarlo. En el paso siguiente podrás agregar la información que corresponda.<br><br> Si tampoco encontraras el agrupador "cámara fotográfica", oprime el botón "Agregar agrupador" al final de los resultados de la búsqueda y sigue las instrucciones.</div>
                    </div>
                    <div class="acordeon change-Scrolldown">
                        <input type="radio" name="how2" id="h2prc">
                        <label for="h2prc" class="acordeon-titulo marg-0" style="margin-bottom: 6px !important; line-height: 27px; border-radius: 5px;">
                            Si quieres publicar un PRODUCTO A MEDIDA
                            <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down" style="margin-top: -1px;">
                        </label>
                        <div class="acordeon-content">Si por ejemplo vendes productos a medida o personalizados (como la pizza o sushi con ingredientes a elección), debes empezar buscando el tipo de producto que quieres vender, que en este caso podría ser "pizza"; si lo encuentras, selecciona el cuadro (oprimir botón "SELECCIONAR") y sigue las instrucciones que aparezcan en pantalla para subir tu oferta.<br><br>Si no lo encuentras (procura buscar con distintas palabras clave), oprime el botón "Agregar agrupador" al final de los resultados de la búsqueda y sigue las instrucciones.</div>
                    </div>
                    <div class="acordeon change-Scrolldown">
                        <input type="radio" name="how2" id="h2servicio">
                        <label for="h2servicio" class="acordeon-titulo marg-0" style="margin-bottom: 6px !important; line-height: 27px; border-radius: 5px;">
                            Si quieres publicar un SERVICIO
                            <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down" style="margin-top: -1px;">
                        </label>
                        <div class="acordeon-content">Si por ejemplo quieres ofrecer tu servicio de limpieza a domicilio, debes empezar buscando el servicio que vas a ofrecer, en este caso sería "limpieza a domicilio"; si lo encuentras, selecciona el cuadro (oprimir botón "SELECCIONAR").<br><br>Si no encuentras el servicio (procura buscar con distintas palabras clave), oprime el botón "Agregar agrupador" al final de los resultados de la búsqueda y sigue las instrucciones.</div>
                    </div>';
    } else{
        $enableExplain=true; $explain_Title = "¡Muy bien 😄!";
        $srchExample="Ahora debes especificar tu elección...";
    }

    $dstSizeLg4Step = 11; //8
    $dstSizeLg4Next = 3;
    $btnContinuar = false; //true para que aparezca el botón
    $dstSizeMd4Step = 10;
    $dstSizeMd4Next = 12;

} elseif (base64_decode($thing) == "servicio") {

    $title = "Ofrecer un Servicio";

    $step_Title = 'Busca <a class="invisible">y/o selecciona a qué corresponde</a> tu Servicio';
    $step_Descrip = 'Si no encuentras tu servicio... ¡eres el primero que lo ofrece en Walk Technology!.  En ese caso, oprime el botón "Agregar mi Servicio en Walk" al final de los resultados <b>(busca algo y aparecerá el botón)</b>.';

    $enableExplain = false;

    $dstSizeLg4Step = 11; //8
    $dstSizeLg4Next = 3;
    $btnContinuar = false; //true para que aparezca el botón
    $dstSizeMd4Step = 10;
    $dstSizeMd4Next = 12;

} elseif (base64_decode($thing) == "trabajo") {

    $title = "Publicar Nueva Oferta Laboral";

    $step_Title = 'Selecciona las Áreas de Desempeño';
    $step_Descrip = 'Cuando alguien busque en las áreas que selecciones, el puesto aparecerá allí.<br>Si no encuentras el área, oprime el botón "AGREGAR ÁREA" que se encuentra al final de los resultados <em>(después de buscar algo)</em>.';

    $nxtVar2U = '?actMode='.urlencode($_GET['actMode']).'&thing='.urlencode($_GET['thing']).'&draft='.urlencode($_GET['draft']).'&'.$bedge_cadena;
    $destination = 'shake.php'.$nxtVar2U."&sel=".randomString(6)."&i=c&opc=9"; $opc=9;

    $enableExplain = false;
    $srchExample = null;

    $draftInternal = decode($draft);
    $ckD=mysqli_query($alienBD, "SELECT item_num FROM drafts WHERE draft_id='$draftInternal'");
    $infDraft = mysqli_fetch_assoc($ckD); $work_id=$infDraft['item_num'];
    if ($work_id > 0){
        $btnContinuar = true;
        $dstSizeLg4Step = 8; $dstSizeLg4Next = 3;
        $dstSizeMd4Step = 10; $dstSizeMd4Next = 12;
    } else{
        $btnContinuar = false;
        $dstSizeLg4Step = 11; $dstSizeLg4Next = 3;
        $dstSizeMd4Step = 10; $dstSizeMd4Next = 12;
    }

} else{
    echo'<script type="text/javascript">window.location="/account/dashboard/network/?error=1";</script>';
} ?>

<div class="medium-container">
    <h1><?=$title?></h1>
    <div class="step-alignment">
        <div class="grid-x grid-padding-x" style="width: 100%;">
            <div class="large-1 medium-2 small-12 cell">
                <div class="step">
                    <span class="holder">PASO</span>
                    <span class="no">1</span>
                </div>
            </div>
            <div class="large-<?=$dstSizeLg4Step?> medium-<?=$dstSizeMd4Step?> small-12 cell">
                <span class="stp-title"><?=$step_Title?></span>
                <span class="stp-description"><?=$step_Descrip?></span>
            </div><?php if ($btnContinuar == true && isset($destination)) { ?>
            <div class="large-<?=$dstSizeLg4Next?> medium-<?=$dstSizeMd4Next?> small-12 cell centr-centro-pag">
                <div class="mobile-only"><br><br><br></div>
                <a href="<?=$destination?>" class="button secondary searcherbtns-formato w-100p" style="border-radius: 30px; margin-bottom: 0px; font-family: Titillium-Light;">CONTINUAR</a>
            </div>
        <?php } ?></div>
    </div><hr><?php if ($enableExplain == true && !is_null($explain_Title) && !is_null($srchExample)) { ?>
        
        <div style="border: solid 3px #fefaff; margin: 2%; padding: 7px; border-radius: 3px;">
            <h3 class="bold"><?=$explain_Title?></h3>
            <h5><?=$srchExample?></h5>
        </div>

    <?php } ?><br><?php $thing = base64_decode($thing);
        if ($thing == "trabajo" && $work_id > 0){ //si ya se le asignó un número de publicación
            echo'<div class="grid-x grid-padding-x">
            <div class="large-3 medium-5 small-12 cell">
                <h4>Áreas Seleccionadas</h4>';
                $chkSels=mysqli_query($alienBD, "SELECT cat_id FROM trab_categories WHERE wid='$work_id'");
                while ($selectedCats = mysqli_fetch_assoc($chkSels)) {
                    $nomEtiqueta = catName($selectedCats['cat_id']); $ok=1;

                    echo'<div class="area-ticket dark-font">
                        '.ucfirst(mb_strtolower($nomEtiqueta)).'
                        &nbsp;&nbsp;<a href="shake.php?actMode='.urlencode($actMode).'&thing='.urlencode(base64_encode($thing)).'&draft='.urlencode($draft).'&bus='.urlencode($bus).'&bridge='.urlencode($bridge).'&sel='.encode($selectedCats['cat_id']).'&i=c&opc=42" class="dark-font df-hover">X</a>
                    </div>';
                } if (!isset($ok)){ echo "No hay áreas vinculadas a la publicación.<br>Esto podría provocar que menos gente vea este anuncio."; } echo'
            </div>
            <div class="large-9 medium-7 small-12 cell">';
            $ending = "</div></div>";
        } else{ $ending = null; }
        ?><div class="grid-x grid-padding-x">
            <div class="small-12 cell">
                <form action="" method="post"><div class="grid-x grid-padding-x">
                    <div class="large-9 small-12 cell"><?php
                        if ($thing == "producto" OR $thing == "servicio") {
                            $tThing = "el nombre o tipo de ítem";
                        } else{
                            $tThing = "el/las área/s que creas que corresponde/n al cargo";
                        }
                        ?>
                        <input class="w-100p" style="border-radius: 4px !important;" name="st_M" type="text" placeholder="Escribe aquí <?=$tThing?>" required>
                    </div>
                    <div class="large-3 small-12 cell">
                        <input class="w-100p button secondary bold" type="submit" value="BUSCAR" style=" border-radius: 4px; font-family: 'Titillium-Bold' !important; font-size: 1.14em; padding: 9px;">
                    </div>
                </div></form><?php
                if (!empty($_POST['st_M']) OR isset($modeRecTree)){
                    $link='shake.php?actMode='.urlencode($actMode).'&thing='.urlencode(base64_encode($thing)).'&draft='.urlencode($draft).'&'.$bedge_cadena;
                    echo'<br>
                    <div class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle w-100p">';
                        if (!empty($_POST['st_M']) && !empty($searchCats)){
                            foreach ($searchCats as $catId => $array) {
                                echo'<div class="large-4 medium-6 small-12 cell magic-x-slider-element">
                                    <div class="finder-item shadow" style="background-image: url('.$catImg_dir.$searchCats[$catId]['imagen'].'); margin-bottom: 0 !important;">
                                        <div class="fi-head sombra">
                                            <h4 class="title"><b>'.$searchCats[$catId]['etiqueta'].'</b></h4>
                                        </div>
                                        <a class="button secondary searcherbtns-formato" style="width: 100%; margin: 0;" href="'.$link.'&sel='.encode($catId).'&i=c&opc=12">SELECCIONAR</a>
                                    </div>
                                </div>';
                            }
                        } elseif (isset($modeRecTree)){
                            if (mysqli_num_rows($getChildren)){
                                while ($children = mysqli_fetch_assoc($getChildren)){
                                    $idHijo = $children['cat_id'];
                                    $hijo=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT imagen, etiqueta FROM categorias WHERE cid='$idHijo'")); echo'
                                    <div class="large-4 medium-6 small-12 cell magic-x-slider-element">
                                        <div class="finder-item shadow" style="background-image: url('.$catImg_dir.$hijo['imagen'].'); margin-bottom: 0 !important;">
                                            <div class="fi-head sombra">
                                                <h4 class="title"><b>'.$hijo['etiqueta'].'</b></h4>
                                            </div>
                                            <a class="button secondary searcherbtns-formato" style="width: 100%; margin: 0;" href="'.$link.'&sel='.encode($idHijo).'&i=c&opc=12">SELECCIONAR</a>
                                        </div>
                                    </div>';
                                }
                            } else{
                                echo "<h3><b>Esto es extraño 🤔...</b></h3><h4>Tenemos un bug 🐞 husmeando nuestros sistemas 😭.<br<br>Por favor intenta nuevamente más tarde, si el error persiste, por favor contáctanos.</h4>";
                            }
                        } echo'
                    </div>';
                    if ($thing != "trabajo" && !empty($sBarcodes)){ echo'
                        <h3 class="marg-0" style="font-family: Titillium-Bold;">Resultados por código de barra</h3>
                        <div class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle w-100p">';
                            foreach ($sBarcodes as $productId => $arraywBlock){
                                $prodInfo=productInfo($productId, 0); echo'
                                <div class="large-4 medium-6 small-12 cell magic-x-slider-element" style="opacity: 0.9;">
                                    <div class="product-card shadow-oneside dark-font marg-0" style="background: white;"><a class="dark-font df-hovernone" href="/search/holder/producto/?me='.encode($productId).'">
                                        <div class="centr-centro-pag pc-image"><img loading="lazy" src="'.$productImg_dir.pr1stImage($prodInfo['images']).'"></div>
                                        <div class="mg-container" style="background: #fefaff !important; padding-top: 5px;">
                                            <p class="pc-title"><b>'.$prodInfo['nombre'].'</b></p>
                                            <a class="pc-btn dark-font df-hover" href="'.$link.'&sel='.encode($productId).'&i=p&opc=12">Seleccionar <img src="'.$assetsLink.'images/chevron-right.svg" style="height: 23px;"></a>
                                        </div>
                                    </a></div>
                                </div>';
                            } echo'
                        </div>';
                    }
                    if ($thing != "trabajo" && !empty($sPros)){ echo'<br>
                        <h3 class="marg-0" style="font-family: Titillium-Bold;">Productos encontrados</h3>
                        <div class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle w-100p">';
                            foreach ($sPros as $idProduct => $arraywBlock){ echo'
                                <div class="large-4 medium-6 small-12 cell magic-x-slider-element" style="opacity: 0.9;">
                                    <div class="product-card shadow-oneside dark-font marg-0" style="background: white;"><a class="dark-font df-hovernone" href="'.$link.'&sel='.encode($idProduct).'&i=p&opc=12">
                                        <div class="centr-centro-pag pc-image"><img src="'.$productImg_dir.$sPros[$idProduct]['img'].'"></div>
                                        <div class="mg-container" style="background: #fefaff !important; padding-top: 5px;">
                                            <p class="pc-title"><b>'.$sPros[$idProduct]['nombre'].'</b></p>
                                            <a class="pc-btn dark-font df-hover" href="'.$link.'&sel='.encode($idProduct).'&i=p&opc=12">Seleccionar <img src="'.$assetsLink.'images/chevron-right.svg" style="height: 23px;"></a>
                                        </div>
                                    </a></div>
                                </div>';
                            } echo'
                        </div>';
                    } echo'
                    <center style="font-size: 1.27em; margin-top: 15px !important;">¿Lo que quieres ofrecer no aparece?... oprime el siguiente botón:
                    <a href="#newTree" class="button secondary w-50p mob-w-80p bold-hover" style="font-size: 1.21em; padding: 7px 9px; border-radius: 29px; display: block; color: yellowgreen; background: brown; font-weight: bold;">Agregar agrupador</a></center>';
                }
                ?>
            </div>
        </div><?=$ending?>
    </div>
</div></div></body>

<div class="modal" id="newTree">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; border-radius: 12px;">
        <div style="overflow: auto; height: 100%;">
            <div style="margin: 17px;">
                <h3 style="font-family: Titillium-Bold; margin: 0;">¡Muy bien!, vamos a agregar un agrupador...</h3>
                <h5 class="marg-0"><u>CONSIDERACIONES PREVIAS:</u></h5>
                <h6><ul>
                    <li>El agrupador corresponde a <b style="font-size: 1.15em;"><u>QUÉ ES</u></b> eso que vas a publicar o a qué ámbito tiene <b>relación</b>.</li>
                    <li>El agrupador AGRUPA Y DESCRIBE artículos (muchos) bajo su nombre, por lo que <b style="font-size: 1.15em;">SU NOMBRE ES EN <u>PLURAL</u></b> <em>(por ejemplo <b style="color: lightgreen;">"lápices de madera"</b> está en plural, mientras que "lápiz de madera" no)</em></li>
                    <li><b><u>EJEMPLO:</u></b> Si lo que publicas es un producto, y por ejemplo este fuera una planta, su agrupador sería "Plantas" <em>(plural de planta)</em>.</li><br>
                    <li>Recuerda <b><u>REVISAR QUE NO EXISTA</u></b> uno parecido o igual, de lo contrario se ocasionarán retrasos en la publicación de tu artículo.</li>
                    <li><em>Una vez agregado el agrupador, no podrá ser modificado.</em></li>
                    <!--<li>Si lo que publicas fuera por ejemplo "pizza", su agrupador sería comida italiana</li>-->
                    <!-- para el que lea, el detalle está en que hay palabras que no funcionan en plural, como pizza... Si eres de la competencia mirando esto, jódete :)  -->
                </ul></h6><?php

                if ($thing == "trabajo"){
                    $vars='wk=1&act='.base64_encode($link);
                } else{
                    $vars='act='.base64_encode($link.'&i=c&opc='.$opc);
                }

                ?><form action="newTree.php?<?=$vars?>" method="post" style="margin-top: 29px;">
                    <div class="grid-x grid-padding-x">
                        <div class="large-6 small-12 cell h4 marg-0">
                            <b>NOMBRE DEL AGRUPADOR</b>
                            <input type="text" style="border-radius: 4px;" name="agrupador" placeholder="Ej. Comida Italiana" required>
                        </div>
                        <div class="large-6 small-12 cell h4 marg-0">
                            <b>CORRESPONDE AL SECTOR</b>
                            <select class="marg-0" style="border-radius: 4px;" name="type" required>
                                <option value="951" disabled>-- Seleccionar Opción --</option>
                                <option value="951">Productos</option>
                                <option value="423">Productos a Medida (personalizados)</option>
                                <option value="687">Servicios</option>
                            </select>
                        </div>
                        <div class="small-12 cell h4 marg-0">
                            <b>DESCRIPCIÓN</b>
                            <textarea name="descrip" style="border-radius: 4px;" rows="2" placeholder="Ej. La comida italiana se basa en ingredientes ... y es muy nutritiva... (etc.)" required></textarea>
                        </div>
                    </div>

                    <center style="margin-top: 12px/*27*/;"><input type="submit" class="button secondary marg-0" value="CREAR AGRUPADOR Y CONTINUAR" style="font-family: Titillium-Bold !important; padding: 15px; font-size: 1.09em !important; border-radius: 30px;"></center>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>