<?php
#####################################################
##   NOTA PARA EL QUE ACTUALICE ESTO EN EL FUTURO:
##
##   PARA OPTIMIZAR EL USO DE RECURSOS AL TRAER LOS ÍTEMS QUE TIENE EL VENDEDOR
##   SI EL VENDEDOR TIENE SOBRE X RESULTADOS, QUE EL BUSCADOR PASE DE SER 100% JS
##   A SER UN BUSCADOR "MANUAL" (QUE LA PERSONA OPRIMA UN BOTÓN BUSCAR Y QUE 
##   EL SERVIDOR SEA EL QUE PROCESE LA BÚSQUEDA)
##   DE ESTE MODO NOS AHORRAMOS EXCESIVAS CONSULTAS Y AGOTAMIENTO DE LA BD
#####################################################

#ANALISAR QUE EL POST SEA UNA PETICIÓN VÁLIDA
if (empty($_GET)){ exit(); } if (!isset($_GET['aguita']) OR !isset($_GET['oh'])){ exit(); }
if ( !( isset($_POST['syncId'])  ) ){ exit(); } //el dato no es relevante, pero sí el hecho de que haya llegado el post (es menos probable que alguien inexperto trate de hacer algo si ni siquiera sabe mandar un post)

$vaciarSyncSpaces='<script> document.getElementById("syncSpace2").innerHTML=""; document.getElementById("syncSpace3").innerHTML=""; </script>';

if ($_GET['aguita'] == "loadItemsOfMe") {
    if (!is_numeric($_GET['oh'])){ exit();}
    if ($_GET['oh'] < 1 OR $_GET['oh'] > 9) { exit("Petición inválida (Error: ADS-OHNo"); }

    if ($_GET['oh'] == 8){ echo'
       <input type="hidden" name="ad_what" value="8">
       <input type="hidden" name="ad_element_id" id="ad_element_id" value="8">'.$vaciarSyncSpaces;
        $_GET['aguita']="goStp2"; $_GET['dato2']=8;
        require "ask.php"; exit();
    }

    if ($_GET['oh'] == 7){ /*FRASE DE INICIO*/ echo'
        <div style="padding: 18px;background: #001c1bb5;border-radius: 20px;margin: 15px;">
            <b class="h5 marg-0" style="font-size: 1.7em; font-family: Titillium-Bold; margin-bottom: 9px !important; display: block;">Escribe la frase que quieres promocionar...</b>

            <input type="text" id="frase2promo" placeholder="Ej.: Los mejores helados 🍧🍦 son los de nuestra marca 👌😎😋" style="border-radius: 7px;background: #fffffffc/*#ffffffd6*/; border: solid 3px rgb(0 255 184);">
            <button type="submit" class="button secondary" onclick="checkNotEmpty4Wish(\'frase2promo\', \'goStp2\', 7, \'1\', 2); document.getElementById(\'syncSpace3\').innerHTML=\'\';" style="border-radius: 50px;font-family: Titillium-Bold;font-size: 1.15em;padding:  10px 20px;border: solid cadetblue;">CONTINUAR</button><br><br>

            <h5 class="marg-0 bold">Notas:</h5>
            <ul>
                <li>El texto <b><u>no debe ser largo</u></b></li>
                <li>Puedes incluir <b><u>emojis</u></b></li>
                <li>El mensaje no debe ser ofensivo ni incluir lenguaje sexualmente explícito. <b><u>Evita términos soeces</u></b>.</li>
                <li>La frase debe ser dirigida a un <b><u>público general</u></b> <em>(todos los que entren a Walk lo verán)</em></li>
            </ul>
        </div>
       <input type="hidden" name="ad_what" value="7">
       <input type="hidden" name="ad_element_id" value="7">'; //agregar algo para que en algún momento, por ejemplo, las frases aparezcan solo a quienes han mostrado interés en determinado agrupador (como valor agregado, por supuesto)
    } else{ //muestra el selector de ítem
        if ($_POST['syncId'] != 22){ //esto es para cuando por ejemplo seleccionamos busquedas específicas en el syncsp21 del banner (reutilizamos el mismo procedimiento de resultados del buscador de categorías del paso 1)
            $ohs[1]="el producto"; $ohs[2]="el servicio"; $ohs[3]="el puesto"; $ohs[4]="el archivo del banner"; $ohs[5]="la publicación"; $ohs[6]="el agrupador"; $ohs[9]="la marca"; echo'
            <div style="padding: 18px;background: #001c1bb5;border-radius: 20px;margin: 15px;">
                <b class="h5 marg-0" style="font-size: 1.7em; font-family: Titillium-Bold; margin-bottom: 9px !important; display: block;">Selecciona '.$ohs[$_GET['oh']].' a promocionar</b>
                    <input type="hidden" name="ad_what" value="'.$_GET['oh'].'">';
                if (!($_GET['oh'] == 5 OR $_GET['oh'] == 4 OR $_GET['oh'] == 6)){ echo'
                    <div class="grid-x grid-padding-x" style="margin-bottom: 44px;">
                        <div class="large-3 small-12 cell centr-centro-pag" style="justify-content: end !important;font-size: 1.3em;font-weight: bold;font-style: italic;">
                            Buscar
                        </div>
                        <div class="large-9 small-12 cell centr-centro-pag">
                            <input type="text" id="myInput" onkeyup="findDory()" style="border-radius: 50px; margin-bottom: 0;" placeholder="Escribe aquí...">
                        </div>
                    </div>';
                }
                if ($_GET['oh'] == 6){
                    if ($_GET['dato2'] == 0){ unset($_GET['dato2']); } echo '
                    <div class="grid-x grid-padding-x">
                        <div class="large-9 small-12">
                            <input type="text" id="searchme" style="border-radius: 5px; border: solid 3px rgb(0 255 184);" placeholder="Escribe aquí para buscar" value="'.trim(htmlspecialchars(@$_GET['dato2'])).'">
                        </div>
                        <div class="large-3 small-12 cell">
                            <button type="button" onclick="var pink=document.getElementById(\'searchme\').value; iWish(\'loadItemsOfMe\', 6, pink, 1); document.getElementById(\'syncSpace2\').innerHTML=\'\'; document.getElementById(\'syncSpace3\').innerHTML=\'\';" style="border-radius: 30px;font-size: 1.23em;font-family: Titillium-Bold;background: darkorange;width: 100%;height: 39px;color: whitesmoke;">Buscar </button>
                        </div>
                    </div>';
                }
                if ($_GET['oh'] == 4){ echo'
                   <input type="hidden" name="ad_what" value="4">
                   <input type="hidden" name="ad_element_id" value="4">';
                } echo'

                <section id="mySection">'; $closeSection=true;
            }
    }
} elseif ($_GET['aguita'] == "showItemSelected") {
    if (!is_numeric($_GET['oh'])){ exit();} if ($_GET['oh'] == 4){ exit(); }
    if (empty($_GET['dato2'])){ exit("Lo sentimos, ha ocurrido un error interno (E-ADS-ND2)"); }

    $ohs[1]="el siguiente producto"; $ohs[2]="el siguiente servicio"; $ohs[3]="el siguiente puesto"; $ohs[4]="el siguiente banner"; $ohs[5]="la siguiente publicación"; $ohs[9]="la siguiente marca"; echo'
    <div style="padding: 18px;background: #001c1bb5;border-radius: 20px;margin: 15px;">
       <b class="h5 marg-0" style="font-size: 1.7em; font-family: Titillium-Bold; margin-bottom: 9px !important; display: block;">Entonces... Vamos a promocionar '.$ohs[$_GET['oh']].':</b>
       <input type="hidden" name="ad_what" value="'.$_GET['oh'].'">
       <input type="hidden" name="ad_element_id" id="ad_element_id" value="'.htmlspecialchars($_GET['dato2']).'">'; $closeDiv=true;
} elseif ($_GET['aguita'] == "goStp2") {
    if (!is_numeric($_GET['oh'])){ exit();}
    if (empty($_GET['dato2'])){ exit("Lo sentimos, ha ocurrido un error interno (E-ADS-ND3)"); }

    if ($_GET['oh'] == 6 && !empty($_GET['dato2'])){
        echo '<input type="hidden" name="ad_element_id" value="'.htmlspecialchars($_GET['dato2']).'">';
    }

    if ($_GET['oh'] == 4){ //si es banner
        if (empty($_FILES['imagen'])){ exit('<script> alert("Debes seleccionar una imagen para continuar"); </script>'); }
        if ($_FILES['imagen']['error'][0] == 1){ exit('<script> alert("Ocurrió un error al subir el archivo, por favor vuelve a intentarlo. Si el problema persiste por favor contáctanos."); </script>'); }

        //verificar que la imágen cumpla con los requisitos
            $bannerSizes=getimagesize($_FILES['imagen']['tmp_name'][0]);

            //ancho
                if ($bannerSizes[0] < 960) {
                    echo '<script> alert("El ancho del banner es menor a 960px, por lo que no cumple con este requisito. Rectifíca y vuelve a intentar."); </script>'; $nc=true;
                }

                if ($bannerSizes[0] > 1920) {
                    echo '<script> alert("El ancho del banner es mayor a 1920px, excediendo el límite, por lo que no cumple con este requisito. Rectifíca y vuelve a intentar."); </script>'; $nc=true;
                }

            //alto
                if ($bannerSizes[1] < 120) {
                    echo '<script> alert("El alto del banner es menor a 120px, por lo que no cumple con este requisito. Rectifíca y vuelve a intentar."); </script>'; $nc=true;
                }

                if ($bannerSizes[1] > 300) {
                    echo '<script> alert("El alto del banner es mayor a 300px, excediendo el límite, por lo que no cumple con este requisito. Rectifíca y vuelve a intentar."); </script>'; $nc=true;
                }

            //formato
                $formato=explode(".", $_FILES['imagen']['name'][0]);
                $formato=end($formato); //para que no alaraquée el php de que deberían pasarle solo variables
                $formato=mb_strtolower($formato);
                if (!($formato == "jpg" OR $formato == "png" OR $formato == "gif")) {
                    echo '<script> alert("La extensión del archivo no cumple con los requisitos, debe ser jpg, png o gif (se admiten gifs animados)."); </script>'; $nc=true;
                } //de todas formas después la imágen se transforma, por lo que si es inválida, el sistema devolverá false y se le rechazará la subida al cliente

            //devolver mensaje y seguir o parar script
                if (isset($nc)){ //si No Cumple con algun requisito, hasta aquí llega el "amor"
                    exit('<script> document.getElementById("checkingResult").innerHTML="El archivo <u>NO CUMPLE</u> con los requisitos, verifica que se cumplen los parámetros indicados y vuelve a intentarlo. Si el problema persiste, <a href=\'/contacto/\' class=\'cursiva\' style=\'font-weight: bolder; color: palevioletred;\'>contáctanos</a>."; document.getElementById("checkingResult").setAttribute("style", "text-align: center; color: orangered; font-weight: bold; font-size: 1.15em;"); </script>');
                } else{
                    echo '<script> document.getElementById("checkingResult").innerHTML="El archivo cumple con los requisitos,<br>BAJA AL PASO 2"; document.getElementById("checkingResult").setAttribute("style", "text-align: center; color: greenyellow; font-weight: bold; font-size: 1.15em;"); </script>';
                }
    }

    echo'
    <hr><b class="h5 marg-0" style="font-size: 1.99em; font-family: Titillium-Bold; margin-bottom: 9px !important; display: block;">2. Dónde quieres que aparezca</b>'; //$closeDiv=true;
} elseif ($_GET['aguita'] == "goP3") {
    if (!is_numeric($_GET['oh'])){ exit();}
    if (!is_numeric($_GET['dato2'])){ exit("Lo sentimos, ha ocurrido un error interno (E-ADS-ND4)"); }

} elseif ($_GET['aguita'] == "goStp3") {
    if (!is_numeric($_GET['oh'])){ exit();}
    if (!is_numeric($_GET['dato2'])){ exit("Lo sentimos, ha ocurrido un error interno (E-ADS-ND5)"); }

    if ($_GET['oh'] == 6 && ($_GET['dato2'] == 1 OR $_GET['dato2'] == 2)){
        if (empty($_FILES['imagen'])){ exit('<script> alert("Debes seleccionar una imagen para continuar"); </script>'); }

            //formato
                $formato=explode(".", $_FILES['imagen']['name'][0]);
                $formato=end($formato); //para que no alaraquée el php de que deberían pasarle solo variables
                $formato=mb_strtolower($formato);
                if (!($formato == "jpg" OR $formato == "png" OR $formato == "jpeg")) {
                    echo '<script> alert("La extensión del archivo no cumple con los requisitos, debe ser jpg o png."); </script>'; //$nc=true;
                }
    } echo'

    <hr><b class="h5 marg-0" style="font-size: 1.99em; font-family: Titillium-Bold; margin-bottom: 9px !important; display: block;">3. Por último... el dinero 🤑</b>
    <b style="font-size: 1.2em; margin-top: -8px; display: block;">Es importante que sepas que <u>TÚ ERES QUIÉN DECIDE</u> cuánto nos vas a pagar</b><br>'; //$closeDiv=true;
} elseif ($_GET['aguita'] == "review") {
    if (!is_numeric($_GET['oh'])){ exit("Pillín pillín"); }
    if (empty($_GET['dato2'])){ exit("Pillín pillín"); }

    echo'
    <hr><b class="h5 marg-0" style="font-size: 1.99em; font-family: Titillium-Bold; margin-bottom: 9px !important; display: block;">Muy bien, confirmemos entonces...</b>
    <p style="font-size: 1.19em; margin-top: -10px; font-style: italic;">El anuncio no lo podrás modificar una vez en circulación (aunque sí se puede dar de baja)</p>';
} else{ exit("Sonríe, te estam0s graband0 (XD; en serio déjate de intentar vulnerar el sistema)"); }

#REALIZAR CONEXIÓN Y CHEQUEO DE LA SESIÓN
$extract_get = 0; $extract_post = 0; $extract_order="core"; 
$modulo[1]="accounts"; $modulo[2]="sell-items"; $modulo[3]="categories"; $modulo[4]="profiles";
$modulo[5]="zonas"; $modulo[6]="trabajos"; $modulo[7]="dinero";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

    #CHEQUEO DE SESIÓN
    if(session_logged($_COOKIE['walker_session']) == false){ exit(); } $a = accId_BP(@$_GET['bus'], @$_GET['bridge']); //getAccountId();
    #SI LA SESIÓN ES VÁLIDA...
    if (!is_null($a)){

        if ($_GET['aguita'] == "loadItemsOfMe") { //listar ítems disponibles para promocionar
            if ($_POST['syncId'] != 22) { echo $vaciarSyncSpaces; }
            echo '<script> document.getElementById("uploadInput").value=0; </script>'; //por defecto se desactiva el input de subida (el fc. findelawea no va a funcionar si se seleccionó banner y después se cambia a otro, porque uploadInput dice que tiene que hacer submit del form de subida)

            if ($_GET['oh'] == 1){ //productos

                $getInv=mysqli_query($alienBD, "SELECT DISTINCT pid FROM pr_inventory WHERE acc_owner='$a' ORDER BY inventor_id DESC");

                $prArr=array(); $coma=null; $cc=0; $prIN=null;
                while ($inv=mysqli_fetch_assoc($getInv)){
                    $thisPr=$inv['pid']; ++$cc; if ($cc > 1){  $coma=", "; } else{ $coma=null; }
                    $prIN.=$coma.$thisPr;
                } mysqli_data_seek($getInv, 0);

                if (!empty($prIN)){
                    $sun=mysqli_query($alienBD, "SELECT prid, nombre, images FROM productos WHERE prid IN ($prIN)");
                    while ($moon = mysqli_fetch_assoc($sun)){ $prArr[$moon['prid']]=$moon; }
                }

                while ($item=mysqli_fetch_assoc($getInv)){ $prid=$item['pid']; $pr=$prArr[$prid]; $okidoki=true; echo'
                    <!-- ÍTEM CARD -->
                        <div class="card" style="background: #4dedb7/*aquamarine*/;border-radius: 19px;padding: 11px 15px;">
                            <a style="color: darkblue;" onclick="iWish(\'showItemSelected\', 1, \''.encode($prid).'\', 1); document.getElementById(\'syncSpace2\').innerHTML=\'\'; document.getElementById(\'syncSpace3\').innerHTML=\'\';">
                                <div class="grid-x">
                                    <div class="medium-2 small-3 centr-centro-pag">
                                        <img src="'.pr1stImgLoc($pr['images']).'" style="height: 50px; margin-top: -11px; margin-bottom: -11px;">
                                    </div>
                                    <div class="medium-9 small-8 cell">
                                        <h1 id="titulo-buscador" style="font-size: 1.4em;margin: 0;">&nbsp;&nbsp;'.htmlspecialchars($pr['nombre'], ENT_QUOTES).'</h1>
                                    </div>
                                    <div class="medium-1 small-12 centr-centro-pag">
                                        <span class="small-only">Ver detalles</span> <img src="'.$assetsLink.'images/chevron-right.svg" style="height: 23px;">
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- FIN DE LA TARJETA -->';
                }
                if (!isset($okidoki)){ echo'<center style="font-size: 1.45em; font-style: italic; margin-bottom: 25px;"><b>No tienes ofertas de productos publicadas y/o vigentes</b></center>'; }
                
            } elseif ($_GET['oh'] == 2){ //servicio

                $getSv=mysqli_query($alienBD, "SELECT DISTINCT categoria FROM sv_plantillas WHERE seller_id='$a' ORDER BY t_id DESC");

                $catArr=array(); $coma=null; $cc=0; $catIN=null;
                while ($stock=mysqli_fetch_assoc($getSv)){
                    $cid=$stock['categoria']; ++$cc; if ($cc > 1){  $coma=", "; } else{ $coma=null; }
                    $catIN.=$coma.$cid;
                } mysqli_data_seek($getSv, 0);

                if (!empty($catIN)){
                    $sun=mysqli_query($alienBD, "SELECT cid, etiqueta, imagen FROM categorias WHERE cid IN ($catIN)");
                    while ($moon = mysqli_fetch_assoc($sun)){ $catArr[$moon['cid']]=$moon; }
                }

                while ($stock=mysqli_fetch_assoc($getSv)){ $cid=$stock['categoria']; $cat = $catArr[$cid]; $okidoki=true; echo'
                    <!-- ÍTEM CARD -->
                        <div class="card" style="background: #4dedb7/*aquamarine*/;border-radius: 19px;padding: 11px 15px;">
                            <a style="color: darkblue;" onclick="iWish(\'showItemSelected\', 2, \''.encode($cid).'\', 1); document.getElementById(\'syncSpace2\').innerHTML=\'\'; document.getElementById(\'syncSpace3\').innerHTML=\'\';">
                                <div class="grid-x">
                                    <div class="medium-2 small-3 centr-centro-pag">
                                        <div  style="background: url('.catImageLocation($cat['imagen']).'); background-repeat: no-repeat; background-position: center; background-size: cover; height: 53.35px; width: 100%; margin-top: -11px; margin-bottom: -11px;"></div>
                                        <!--<img src="'.catImageLocation($cat['imagen']).'" style="height: 50px;">-->
                                    </div>
                                    <div class="medium-9 small-8 cell">
                                        <h1 id="titulo-buscador" style="font-size: 1.4em;margin: 0;">&nbsp;&nbsp;'.htmlspecialchars(mb_strtoupper($cat['etiqueta']), ENT_QUOTES).'</h1>
                                    </div>
                                    <div class="medium-1 small-12 centr-centro-pag">
                                        <span class="small-only">Ver detalles</span> <img src="'.$assetsLink.'images/chevron-right.svg" style="height: 23px;">
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- FIN DE LA TARJETA -->';
                }
                if (!isset($okidoki)){ echo'<center style="font-size: 1.45em; font-style: italic; margin-bottom: 25px;"><b>No tienes ofertas de servicios publicadas y/o vigentes</b></center>'; }

            } elseif ($_GET['oh'] == 3){ //trabajo

                $g=mysqli_query($alienBD, "SELECT tid, cargo, fecha_pub FROM trabajos WHERE empleador='$a' AND estado=1 ORDER BY tid DESC");
                while ($tt=mysqli_fetch_assoc($g)){ $okidoki=true; echo'
                    <!-- ÍTEM CARD -->
                        <div class="card" style="background: #4dedb7/*aquamarine*/;border-radius: 19px;padding: 11px 15px;">
                            <a style="color: darkblue;" onclick="iWish(\'showItemSelected\', 3, \''.encode($tt['tid']).'\', 1); document.getElementById(\'syncSpace2\').innerHTML=\'\'; document.getElementById(\'syncSpace3\').innerHTML=\'\';">
                                <div class="grid-x">
                                    <div class="medium-11 small-11 cell">
                                        <h1 id="titulo-buscador" style="font-size: 1.4em;margin: 0; display: inline-block; font-weight: bold;">'.htmlspecialchars($tt['cargo'], ENT_QUOTES).'</h1>
                                        <h6 style="display: inline-block; font-style: italic; margin: 0;">&nbsp; (Publicado el '.date("d/m/Y", strtotime($tt['fecha_pub'])).')</h6>
                                    </div>
                                    <div class="medium-1 small-12 centr-centro-pag">
                                        <span class="small-only">Ver detalles</span> <img src="'.$assetsLink.'images/chevron-right.svg" style="height: 23px;">
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- FIN DE LA TARJETA -->';
                }
                if (!isset($okidoki)){ echo'<center style="font-size: 1.45em; font-style: italic; margin-bottom: 25px;"><b>No tienes ofertas de puestos laborales publicadas y/o vigentes</b></center>'; }

            } elseif ($_GET['oh'] == 4){ /*banner*/ echo'
                <form enctype="multipart/form-data" id="uploader" method="post">
                    <div class="grid-x grid-padding-x">
                        <div class="large-4 small-12">
                            <input type="file" name="imagen[]" id="uploadImage1" onchange="previewImage(1);" required>
                            <script> document.getElementById("uploadInput").value=1; </script>
                            <input type="hidden" name="syncId" value="2">
                            <button type="submit" onclick="fileUploader(2, \'goStp2\', 4, 1)" class="button secondary" style="border-radius: 50px;font-family: Titillium-Bold;font-size: 1.15em;padding:  10px 20px;border: solid cadetblue;">VERIFICAR Y CONTINUAR</button>
                            <p id="checkingResult"></p>
                        </div>
                        <div class="large-8 small-12 cell centr-centro-pag">
                            <img id="uploadPreview1" style="max-height: 300px !important;"  /><!--src="images/image_not_available.jpg"-->
                        </div>
                    </div>
                </form>
                <br><br>
                <h5 class="marg-0 bold">Requisitos:</h5>
                <ul>
                    <li>El archivo debe estar en <b>jpg, png o gif</b>, de lo contrario es posible que el sistema lo rechace</li>
                    <li>El <b>ancho</b> mínimo del banner es de <b>960px</b> y máximo <b>1920px</b></li>
                    <li>El <b>alto</b> mínimo es de <b>120px</b> y máximo <b>300px</b><!--<em>(sobre 170px de alto el costo es mayor)</em>--></li>
                </ul><br>
                <h5 class="marg-0 bold">Consideraciones previas:</h5>
                <ul>
                    <li>TODOS los banners pasan a <b>revisión manual</b> previo a ser publicados, el proceso puede tardar desde unos minutos hasta algunas horas (hábiles)</li>
                    <li>Archivos en formato gif tienen recargo</li>
                    <li>Banners sobre 170px tienen un mayor costo de publicación</li>
                </ul>'; ?>
                <script>
                    function previewImage(nb) {        
                        var reader = new FileReader();         
                        reader.readAsDataURL(document.getElementById('uploadImage'+nb).files[0]);         
                        reader.onload = function (e) {             
                            document.getElementById('uploadPreview'+nb).src = e.target.result;         
                        };     
                    }
                </script><?php
            } elseif ($_GET['oh'] == 5){ /*publicación (social net)*/ echo'
                <div class="grid-x grid-padding-x">
                    <div class="large-3 small-12"></div>
                    <div class="large-6 small-12 cell">'; //le vamos a colocar los ent quotes a los posts??? (!)
                        posts(2, $a, null, "bus=".urlencode(@$_GET['bus'])."&bridge=".urlencode(@$_GET['bridge'])); echo'
                    <div>
                    <div class="large-3 small-12"></div>
                </div>';
            } elseif ($_GET['oh'] == 6){ /* agrupador de ítems */

                if (!empty($_GET['dato2'])) {

                    #EJECUTAR CONSULTA
                        $searchTerm=mysqli_real_escape_string($alienBD, htmlspecialchars($_GET['dato2']));
                        $search_query = mysqli_query($alienBD, "SELECT cid, etiqueta, imagen, MATCH (etiqueta) AGAINST ('%".$searchTerm."%' IN BOOLEAN MODE ) AS puntuacion FROM categorias WHERE estado=1 AND MATCH (etiqueta) AGAINST ('%".$searchTerm."%' IN BOOLEAN MODE ) ORDER BY puntuacion DESC LIMIT 30"); //EXTRAÍDO DEL MOTOR DE BÚSQUEDA
                    
                    #MOSTRAR RESULTADOS
                    while ($res = mysqli_fetch_assoc($search_query)){
                        if ($_POST['syncId'] != 22) { //instrucciones n1 (las que le aparecen al selector dueño de este procedimiento, ese del agrupador paso 1)
                            $onclickDO='iWish(\'loadItemsOfMe\', 6, \''.htmlspecialchars($res['etiqueta'], ENT_QUOTES).'\', 1); setTimeout(function (){ iWish(\'goStp2\', 6, \''.encode($res['cid']).'\', 2); }, 150); document.getElementById(\'syncSpace3\').innerHTML=\'\';';
                        } else{ //el que reutiliza el procedimiento en el syncspace 21
                            $onclickDO='document.getElementById(\'syncSpace3\').innerHTML=\'\'; var what=document.getElementsByName(\'ad_what\')[0].value; var elid=document.getElementById(\'ad_position\').value; iWish(\'loadItemsOfMe\', 6, \''.htmlspecialchars($res['etiqueta'], ENT_QUOTES).'\', 22); setTimeout(function (){ iWish(\'goStp3\', what, elid, 3); }, 150); document.getElementById(\'searchme\').value=\''.htmlspecialchars($res['etiqueta'], ENT_QUOTES).'\'; document.getElementById(\'ad_stock_id\').value=\''.encode($res['cid']).'\';'; //2 suponiendo que el único que hace este llamado es el del banner (4-2 en búsquedas específicas)
                            //iWish(\'goStp3\', '.htmlspecialchars($_GET['oh']).', \''.htmlspecialchars($_GET['dato2']).'\', 3)
                        } echo'

                        <!-- ÍTEM CARD -->
                            <div class="card" style="background: linear-gradient(90deg, #4dedb7, rgb(0 0 0 / 60%)), url('.catImageLocation($res['imagen']).'); background-size: cover; background-repeat: no-repeat; background-attachment: fixed !important;background-position: center; border-radius: 19px;padding: 11px 15px;">
                                <a style="color: azure;" onclick="'.$onclickDO.'">
                                    <div class="grid-x">
                                        <div class="medium-11 small-11 cell">
                                            <h1 style="font-size: 1.4em;margin: 0; display: inline-block; font-weight: bold;">'.htmlspecialchars($res['etiqueta'], ENT_QUOTES).'</h1>
                                        </div>
                                        <div class="small-1 centr-centro-pag">
                                            <img src="'.$assetsLink.'images/chevron-right-white.svg" style="height: 23px;">
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <!-- FIN DE LA TARJETA -->';
                     }
                }
                
            } elseif ($_GET['oh'] == 7){ //frase de inicio
                //no hay más que cargar, es solo el mini form para que se ingrese el texto
            } elseif ($_GET['oh'] == 9){ //marcas

                $getInv=mysqli_query($alienBD, "SELECT marcid, marca, img FROM pr_marcas WHERE owner='$a' AND estado=1");

                while ($marca=mysqli_fetch_assoc($getInv)){ $okidoki=true; echo'
                    <!-- ÍTEM CARD -->
                        <div class="card" style="background: #4dedb7/*aquamarine*/;border-radius: 19px;padding: 11px 15px;">
                            <a style="color: darkblue;" onclick="iWish(\'showItemSelected\', 9, \''.encode($marca['marcid']).'\', 1); document.getElementById(\'syncSpace2\').innerHTML=\'\'; document.getElementById(\'syncSpace3\').innerHTML=\'\';">
                                <div class="grid-x">
                                    <div class="medium-2 small-3 centr-centro-pag">
                                        <img src="'.$marcaImg_dir.$marca['img'].'" style="height: 50px; margin-top: -11px; margin-bottom: -11px;">
                                    </div>
                                    <div class="medium-9 small-8 cell">
                                        <h1 id="titulo-buscador" style="font-size: 1.4em;margin: 0;">&nbsp;&nbsp;'.htmlspecialchars($marca['marca'], ENT_QUOTES).'</h1>
                                    </div>
                                    <div class="medium-1 small-12 centr-centro-pag">
                                        <span class="small-only">Seleccionar</span> <img src="'.$assetsLink.'images/chevron-right.svg" style="height: 23px;">
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- FIN DE LA TARJETA -->';
                }
                if (!isset($okidoki)){ echo'<center style="font-size: 1.45em; font-style: italic; margin-bottom: 25px;"><b>Aun no registras marcas con nosotros :(</b></center>'; }
                
            } else{ exit("Petición inválida"); }


        } elseif ($_GET['aguita'] == "showItemSelected"){ echo $vaciarSyncSpaces;

            ################################################
            ### VERIFICAR QUE EL ÍTEM/OFERTA TENGA COMO DUEÑO AL USUARIO QUE ACCEDE ($A)
            #################################################

            if ($_GET['oh'] == 1){ //productos
                $pr=productInfo(decode($_GET['dato2']), 1); echo'
                <div class="grid-x grid-padding-x">
                    <div class="medium-4 small-12 cell">';
                        $sPros=array(); $thisPr=htmlspecialchars($_GET['dato2']);
                        $sPros[$thisPr]['nombre']=htmlspecialchars($pr['nombre'], ENT_QUOTES);
                        $sPros[$thisPr]['img']=pr1stImage($pr['images']);
                        $sPros[$thisPr]['priceRank']=null;
                        $sPros[$thisPr]['return']=true;
                        $sPros[$thisPr]['blank']=true; echo

                        sPros_UI_parser($thisPr, $sPros, null, null).'
                    </div>
                    <div class="medium-8 small-12 cell">
                        <span class="h5 marg-0" style="font-size: 1.7em; margin-bottom: 9px !important; display: block;     line-height: 27px;">Para continuar, selecciona <u>QUÉ OFERTA</u> es la que vas a promocionar <a class="tipDoor white-font">
                            <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 27px !important;">
                            <span class="dark-font tipContent" style="font-size: .9em; line-height: 29px;">Un mismo producto puede ser vendido por MUCHAS personas y tiendas. Cuando una persona se tope con tu anuncio, será llevado directo a la oferta que seleccionaste, aumentando la probabilidad de que la persona te compre a ti.<!--, no tiene sentido que pagues para que otros tengan beneficio directo, por eso debes elegir cuál de las ofertas que tienes publicadas va a ser la que promocionarás.--><br><br>Aunque promociones inventario, si el valor de venta es muy alto o tienes políticas de venta abusivas, es muy probable que la gente le compre a un competidor.</span>
                            </a>
                        </span>';

                        #PREPARAR NOMBRES DE LOS BLOQUES
                        $var=json_decode($pr['variables'], true, 512, JSON_BIGINT_AS_STRING);
                        $blocks=json_decode($pr['blocks'], true, 512, JSON_BIGINT_AS_STRING);
                        $blockNames=blockarray_compiler($blocks, $var, 1);

                        $thisPr=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['dato2'])));
                        $getInventory = mysqli_query($alienBD, "SELECT inventor_id, bloque, precio, price_type, divisa, stock, stock_unity, stock_type, estado, address_id, estado_pub FROM pr_inventory WHERE pid='$thisPr' AND acc_owner='$a'");

                        if (mysqli_num_rows($getInventory)){ $x=0;
                            while ($thinv=mysqli_fetch_assoc($getInventory)){
                                if ($thinv['estado_pub'] != 1){ continue; }$x++;
                                if (!empty($blockNames[$thinv['bloque']])){
                                    $conjuntoBloque=$blockNames[$thinv['bloque']]." | ";
                                } else{ $conjuntoBloque=null; } echo'

                                <input type="radio" id="radio'.$x.'" name="where">
                                <label onclick="document.getElementById(\'ad_stock_id\').value=\''.htmlspecialchars(encode($thinv['inventor_id'])).'\'; iWish(\'goStp2\', 1, \''.htmlspecialchars($_GET['dato2']).'\', 2); document.getElementById(\'syncSpace3\').innerHTML=\'\';" class="radio-fm" style="background: #1779ba;" for="radio'.$x.'">'.$conjuntoBloque.prEstado_name($thinv['estado'])." | ".prPrice_Humanread($thinv['price_type'], $thinv['precio'], $lang)." <em>(Stock ".prStock_Humanread($thinv['stock_type'], $thinv['stock'], $lang).')</em></label>';
                            }
                        } else{
                            echo '<span style="display: block; text-align: center; width: 100%; margin-top: 27px; font-size: 1.14em;">Hmm..., esto es muuy raro...<br>Pareciera que no tienes ofertas publicadas para este producto 🤔.<br><br>Reinicia la página y vuelve a intentarlo; si el problema persiste, <a href="/contacto/" class="cursiva" style="font-weight: bolder;">contáctanos</a>.';
                        }

                        //<!--<a class="w-100p" style="border-radius: 19px;background: coral;display: block;padding: 5px 12px;color: antiquewhite;font-size: 1.15em;">Block. Var. Conjunto. | Estado | Precio (Stock)</a>-->

                        //<input type="radio" id="radio1" name="where">
                        /*<label class="radio-fm" style="border-radius: 19px;background: coral;display: block;padding: 5px 12px !important;color: antiquewhite !important;font-size: 1.15em;margin: 0;margin-bottom: 7px !important;width: 100% !important;" for="radio1">Block. Var. Conjunto. | Estado | Precio (Stock)</label>*/ echo'
                    </div>
                </div>';

            } elseif ($_GET['oh'] == 2){ /*servicio*/ echo'
                <div class="grid-x grid-padding-x">
                    <div class="medium-4 small-12 cell">';

                        $cid=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['dato2'])));
                        $svInf = serviceInfo($cid, 0); $cat=array();
                        $cat['etiqueta'] = htmlspecialchars($svInf['etiqueta'], ENT_QUOTES);
                        $cat['imagen']=htmlspecialchars($svInf['imagen'], ENT_QUOTES);
                        $cat['blank']=true; $cat['return']=true; echo

                        svGral_UI_parser($cid, $cat, null, null).'

                    </div>
                    <div class="medium-8 small-12 cell">
                        <span class="h5 marg-0" style="font-size: 1.7em; margin-bottom: 9px !important; display: block;     line-height: 27px;">Para continuar, selecciona <u>QUÉ OFERTA</u> es la que vas a promocionar <a class="tipDoor white-font">
                            <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 27px !important;">
                            <span class="dark-font tipContent" style="font-size: .9em; line-height: 29px;">Un mismo servicio puede ser ofrecido por MUCHAS personas y tiendas. Cuando una persona se tope con tu anuncio, será llevado directo a la oferta que seleccionaste, aumentando la probabilidad de que la persona te compre o contrate a ti.<br><br>Aunque promociones, si los valores son muy altos o tienes mala reputación, es muy probable que la gente no contrate tu/s servicios <!--contacte a un competidor que ofrezca esto-->.</span>
                            </a>
                        </span>';

                        #CONSULTAR LAS OFERTAS DEL SERVICIO (QUE SON BASADAS EN LA UBICACIÓN)
                        $getOffers=mysqli_query($alienBD, "SELECT t_id, stock_loc, loc_type, adr_id FROM sv_plantillas WHERE seller_id='$a' AND categoria='$cid'");

                        if (mysqli_num_rows($getOffers)){ $x=0;
                            while ($thof=mysqli_fetch_assoc($getOffers)){ $x++;
                                $offerfcTempArr=svOfferLabel_Name ($thof['loc_type'], $thof['stock_loc'], $thof['adr_id'], @$zone, null);
                                $zone=$offerfcTempArr['cacheZonas']; $invLabel=$offerfcTempArr['label']; echo'

                                <input type="radio" id="radio'.$x.'" name="where">
                                <label onclick="document.getElementById(\'ad_stock_id\').value=\''.htmlspecialchars(encode($thof['t_id'])).'\'; iWish(\'goStp2\', 2, \''.htmlspecialchars($_GET['dato2']).'\', 2); document.getElementById(\'syncSpace3\').innerHTML=\'\';" class="radio-fm" style="background: #1779ba;" for="radio'.$x.'">'.$invLabel.'</label>';
                            }
                        } else{
                            echo '<span style="display: block; text-align: center; width: 100%; margin-top: 27px; font-size: 1.14em;">Hmm..., esto es muuy raro...<br>Pareciera que no tienes ofertas publicadas para este servicio 🤔.<br><br>Reinicia la página y vuelve a intentarlo; si el problema persiste, <a href="/contacto/" class="cursiva" style="font-weight: bolder;">contáctanos</a>.';
                        }

                        //<!--<a class="w-100p" style="border-radius: 19px;background: coral;display: block;padding: 5px 12px;color: antiquewhite;font-size: 1.15em;">Block. Var. Conjunto. | Estado | Precio (Stock)</a>-->

                        //<input type="radio" id="radio1" name="where">
                        /*<label class="radio-fm" style="border-radius: 19px;background: coral;display: block;padding: 5px 12px !important;color: antiquewhite !important;font-size: 1.15em;margin: 0;margin-bottom: 7px !important;width: 100% !important;" for="radio1">Block. Var. Conjunto. | Estado | Precio (Stock)</label>*/ echo'
                    </div>
                </div>';

            } elseif ($_GET['oh'] == 3){ /*trabajo*/ echo'
                <div class="grid-x grid-padding-x">
                    <div class="medium-8 small-12 cell">';

                        $tid=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['dato2'])));
                        $w=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT cargo, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato FROM trabajos WHERE tid='$tid' AND empleador='$a' AND estado=1")); $w['blank']=true; $w['cardNoMarg-Top']=true;
                        if (empty($w)){
                            echo '<span style="display: block; text-align: center; width: 100%; margin-top: 27px; font-size: 1.14em;">Hmm..., esto es un tanto extraño...<br>Ocurrió un error al verificar tu selección 🤔.<br><br>Reinicia la página y vuelve a intentarlo; si el problema persiste, <a href="/contacto/" class="cursiva" style="font-weight: bolder;">contáctanos</a>.</div></div>';
                        } else{ echo
                                    jobParser($w, "directNoSeller", $tid, null, false).'
                                </div>
                                <div class="medium-4 small-12 cell">
                                    <span class="h5 marg-0 center bold" style="font-size: 1.7em; margin-bottom: 16px !important; display: block; line-height: 27px;">¿Es correcto?</span>
                                    <button type="button" onclick="iWish(\'goStp2\', 3, \''.htmlspecialchars($_GET['dato2']).'\', 2); document.getElementById(\'syncSpace3\').innerHTML=\'\';" class="button secondary w-100p" style="border-radius: 50px;font-family: Titillium-Bold;font-size: 1.2em;padding:  7px 20px;border: solid cadetblue; margin-bottom: 7px;">Sí, es correcto</button>
                                    <a onclick="iWish(\'loadItemsOfMe\', 3, 0, 1); document.getElementById(\'syncSpace2\').innerHTML=\'\'; document.getElementById(\'syncSpace3\').innerHTML=\'\';" style="text-align: center;width: 100% !important;display: block;color: antiquewhite;font-style: italic;">No, volver atrás</a>
                                </div>
                            </div>';
                        }
            } elseif ($_GET['oh'] == 4){ //banner
            } elseif ($_GET['oh'] == 5){ /*publicación (social net)*/ echo'
                <div class="grid-x grid-padding-x">
                    <div class="medium-6 small-12 cell">';

                        $parametros['blank']=true; $parametros['accCheck']=$a; $parametros['return']=1; $postGUI=
                        singlePost_GUI(decode($_GET['dato2']), @$class, @$style, @$parametros);
                        if ($postGUI == null) {
                            echo '<span style="display: block; text-align: center; width: 100%; margin-top: 27px; font-size: 1.14em;">Hmm..., esto es un tanto extraño...<br>Ocurrió un error al cargar la publicación o bien, esta no la publicaste tú 🤔.<br><br>Reinicia la página y vuelve a intentarlo; si el problema persiste, <a href="/contacto/" class="cursiva" style="font-weight: bolder;">contáctanos</a>.';
                            exit("</div></div>");
                        } else{ echo $postGUI; } echo'

                    </div>
                    <div class="medium-6 small-12 cell">
                        <span class="h5 marg-0 center bold" style="font-size: 1.7em; margin-bottom: 16px !important; display: block; line-height: 27px;">¿Es correcto?</span>
                        <button type="button" onclick="iWish(\'goStp2\', 5, \''.htmlspecialchars($_GET['dato2']).'\', 2); document.getElementById(\'syncSpace3\').innerHTML=\'\';" class="button secondary w-100p" style="border-radius: 50px;font-family: Titillium-Bold;font-size: 1.2em;padding:  7px 20px;border: solid cadetblue; margin-bottom: 7px;">Sí, es correcto</button>
                        <a onclick="iWish(\'loadItemsOfMe\', 5, 0, 1); document.getElementById(\'syncSpace2\').innerHTML=\'\'; document.getElementById(\'syncSpace3\').innerHTML=\'\';" style="text-align: center;width: 100% !important;display: block;color: antiquewhite;font-style: italic;">No, volver atrás</a>
                    </div>
                </div>';
            } elseif ($_GET['oh'] == 9){ /*marca*/ echo'
                <div class="grid-x grid-padding-x">
                    <div class="medium-4 small-12 cell">';

                        $tid=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['dato2'])));
                        $marcaCuadrito=marcaParser_MINI(true, $tid, true, true, null, "margin-top: 17px;", null, null);

                        if (is_null($marcaCuadrito)){
                            echo '<span style="display: block; text-align: center; width: 100%; margin-top: 27px; font-size: 1.14em;">Hmm..., esto es un tanto extraño...<br>Ocurrió un error al verificar tu selección 🤔.<br><br>Reinicia la página y vuelve a intentarlo; si el problema persiste, <a href="/contacto/" class="cursiva" style="font-weight: bolder;">contáctanos</a>.</div></div>';
                        } else{ echo
                                    $marcaCuadrito.'
                                </div>
                                <div class="medium-8 small-12 cell">
                                    <span class="h5 marg-0 center bold" style="font-size: 1.7em; margin-bottom: 16px !important; display: block; line-height: 27px;">¿Es correcto?</span>
                                    <button type="button" onclick="iWish(\'goStp2\', 9, \''.htmlspecialchars($_GET['dato2']).'\', 2); document.getElementById(\'syncSpace3\').innerHTML=\'\';" class="button secondary w-100p" style="border-radius: 50px;font-family: Titillium-Bold;font-size: 1.2em;padding:  7px 20px;border: solid cadetblue; margin-bottom: 7px;">Sí, es correcto</button>
                                    <a onclick="iWish(\'loadItemsOfMe\', 3, 0, 1); document.getElementById(\'syncSpace2\').innerHTML=\'\'; document.getElementById(\'syncSpace3\').innerHTML=\'\';" style="text-align: center;width: 100% !important;display: block;color: antiquewhite;font-style: italic;">No, volver atrás</a>
                                </div>
                            </div>';
                        }
            } else{ exit("Petición inválida"); }

        } elseif ($_GET['aguita'] == "goStp2"){

            require "adPositions.php"; echo'
            <div class="magic-x-slider-container overflow-x-pinkStyle w-100p" style="border-radius: 10px !important; margin-bottom: 10px !important;">';
                foreach ($adPositions[$_GET['oh']] as $itId => $value) { $var="itPosSelected".$itId; echo'
                    <input type="radio" id="opPosition-'.$itId.'" name="bananon" value="'.$itId.'" required '.@$$var.'>
                    <label class="magic-x-slider-element" onclick="iWish(\'goP3\', '.htmlspecialchars($_GET['oh']).', '.$itId.', 21); document.getElementById(\'syncSpace3\').innerHTML=\'\'; document.getElementById(\'ad_position\').value=\''.$itId.'\';" style="width: 25%; line-height: 25px;" for="opPosition-'.$itId.'"><center style="padding-bottom: 6px;">
                        <img src="'.$assetsLink.'images/'.$adPositionsIco[$_GET['oh']][$itId].'.svg" style="height: 40px; /*margin-bottom: -6px;*/ margin-top: 6px; display: block;">
                        '.$value.'
                    </center></label>';
                } echo'<input type="hidden" name="ad_position" id="ad_position">
            </div>';

            #INCRUSTAR EL SYNC "SUB" SPACE
            echo '<div id="syncSpace21"></div>';

        } elseif ($_GET['aguita'] == "goP3"){ require "adPositions.php"; echo'
            <script> document.getElementById("syncSpace3").innerHTML=""; </script>
            <div style="padding: 18px;background: #001c1bb5;border-radius: 20px;margin: 15px;">
                <div class="grid-x grid-padding-x">
                    <div class="large-6 small-12 centr-centro-pag"><div>
                        <div><b class="h5 marg-0 center" style="font-size: 1.7em; font-family: Titillium-Bold; margin-bottom: 9px !important; display: block;">Entonces... aparecerá '.mb_strtoupper($adPositions[$_GET['oh']][$_GET['dato2']]).'</b></div>';
                        if (isset($adPositionsClick[$_GET['oh']][$_GET['dato2']])){
                            $accionador=$adPositionsClick[$_GET['oh']][$_GET['dato2']];

                            if ($accionador == "selectorCategorias"){ echo'
                                <center><div class="w-80p center">
                                    <em>Para continuar, especifíca el agrupador en el que quieres que aparezca</em>
                                    <a class="tipDoor white-font">
                                        <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 27px !important;">
                                        <span class="dark-font tipContent" style="font-size: 1.15em; line-height: 29px;">Mientras más específico sea el agrupador, más probable es que el anuncio de resultados; sin embargo, esto depende del enfoque del anuncio.<br><br>Un ejemplo de agrupador específico sería "smartphones"; mientras que su agrupador general o inespecífico sería "dispositivos electrónicos".</span>
                                    </a>
                                </div></center>';
                            } elseif ($accionador == "uploader"){ echo'
                                <center><div class="w-80p center">
                                    <em>Para continuar, selecciona la imagen que te gustaría que aparezca en el segmento a promocionar<br><b>(no hay requisitos de dimensiones ni peso; debe ser jpg o png)</b></em>
                                </div></center>';
                            }
                        } echo'
                    </div></div>
                    <div class="large-6 small-12 cell">';
                        if (@$accionador == "selectorCategorias"){
                            if (@$_GET['dato2'] == 2 OR @$_GET['dato2'] == 1){ unset($_GET['dato2']); } echo'
                            <input type="text" id="searchme" style="border-radius: 5px; border: solid 3px rgb(0 255 184);" placeholder="Escribe aquí para buscar" value="'.trim(htmlspecialchars(@$_GET['dato2'])).'">
                            <button type="button" onclick="var pink=document.getElementById(\'searchme\').value; iWish(\'loadItemsOfMe\', 6, pink, 22); document.getElementById(\'syncSpace3\').innerHTML=\'\'; document.getElementById(\'ad_stock_id\').value=\'\';" style="border-radius: 30px;font-size: 1.23em;font-family: Titillium-Bold;background: darkorange;width: 100%;height: 39px;color: whitesmoke; margin-bottom: 17px; margin-top: -9px;">Buscar </button>
                            <div id="syncSpace22"></div>';
                        } elseif (@$accionador == "uploader") { echo'
                            <form enctype="multipart/form-data" id="uploader" method="post"><center>
                                <input type="file" name="imagen[]" id="uploadImage1" onchange="previewImage(1);" required>
                                <script> document.getElementById("uploadInput").value=1; </script>
                                <input type="hidden" name="syncId" value="3">
                            </center></form>
                            <center>
                                <button type="submit" form="uploader" onclick="fileUploader(3, \'goStp3\', '.$_GET['oh'].', '.$_GET['dato2'].')" class="button secondary" style="border-radius: 50px;font-family: Titillium-Bold;font-size: 1.15em;padding:  10px 20px;border: solid cadetblue;">SÍ, CONTINUAR</button>
                                <p id="checkingResult"></p>
                                <img id="uploadPreview1" style="max-height: 300px !important;"  /><!--src="images/image_not_available.jpg"-->
                            </center>'; ?>
                            <script>
                                function previewImage(nb) {        
                                    var reader = new FileReader();         
                                    reader.readAsDataURL(document.getElementById('uploadImage'+nb).files[0]);         
                                    reader.onload = function (e) {             
                                        document.getElementById('uploadPreview'+nb).src = e.target.result;         
                                    };     
                                }
                            </script><?php
                        } else { echo'
                            <span class="h5 marg-0 center bold" style="font-size: 1.7em; margin-bottom: 16px !important; display: block; line-height: 27px;">¿Es correcto?</span>
                            <button type="button" onclick="iWish(\'goStp3\', '.htmlspecialchars($_GET['oh']).', \''.htmlspecialchars($_GET['dato2']).'\', 3)" class="button secondary w-100p" style="border-radius: 50px;font-family: Titillium-Bold;font-size: 1.2em;padding:  7px 20px;border: solid cadetblue; margin-bottom: 7px;">Sí, es correcto</button>
                            <a onclick="document.getElementById(\'syncSpace21\').innerHTML=\'\'; document.getElementById(\'syncSpace3\').innerHTML=\'\';" style="text-align: center;width: 100% !important;display: block;color: antiquewhite;font-style: italic;">No, volver a elegir</a>';
                        } echo'
                    </div>
                </div>
            </div>';
        } elseif ($_GET['aguita'] == "goStp3") { /*para el banner el mínimo diario es de $50.000; para la frase de inicio $77.000*/
            require "cuotasMinimas.php"; $pagoMinimo=$cuotaMinima[$_GET['oh']][$_GET['dato2']]; echo'
            <div style="padding: 18px; background: #009f99b5; border-radius: 12px; margin: 15px; border: solid;">
                <center>
                    <h4 style="font-family: Titillium-Bold; margin: 0;">¿CUÁNTO PAGARÍAS POR ESTE ANUNCIO?</h4>
                    <h5 class="cursiva">EL PRESUPUESTO MÍNIMO DIARIO ES DE $'.number_format(moneyFormat ($pagoMinimo, 0), 0, ',', '.').' PESOS</h5><br>
                    <div class="w-80p mob-w-100p">
                        <div class="grid-x grid-padding-x">
                            <div class="large-1 small-2 cell centr-centro-pag">
                                <img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 32px;">
                            </div>
                            <div class="large-4 small-10 cell">
                                <input type="text" name="ad_amount" onchange="checkPayConfig(1, '.$pagoMinimo.')" id="adAmount" style="text-align: center; border-radius: 50px; font-weight: bold; font-size: 1.17em;" class="marg-0" placeholder="'.number_format(moneyFormat ($pagoMinimo, 0), 0, ',', '.').'" value="'.number_format(moneyFormat ($pagoMinimo, 0), 0, ',', '.').'">
                            </div>
                            <div class="small-2 cell centr-centro-pag" style="font-size: 1.15em;">para</div>
                            <div class="large-3 small-10 cell">
                                <input type="number" name="ad_days" onkeyup="checkPayConfig(2, '.$pagoMinimo.')" id="adDays" style="text-align: center; border-radius: 50px; font-size: 1.17em; font-style: italic;" class="marg-0" placeholder="7" value="1">
                            </div>
                            <div class="large-2 small-12 cell centr-centro-pag" style="font-size: 1.15em;">días</div>
                        </div>
                    </div>
                </center>
            </div>
            <em><u>LETRA PEQUEÑA:</u> El monto que pagues se utiliza para determinar el orden y prioridad del anuncio; si un competidor tiene un anuncio de mayor presupuesto, se mostrará primero que el tuyo<!--El servicio de anuncios aun se encuentra en fase experimental-->.</em>

            <div class="grid-x grid-padding-x" style="margin-top: 30px;">
                <div class="large-6 small-12 cell">
                    <span style="display: inline-block;font-size: 1.1em;font-style: italic;">Poner en circulación&nbsp;&nbsp;</span>
                    <select name="ad_booking_opt" style="display: inline-block;width: auto;border-radius: 15px;background: aliceblue;opacity: .85; font-style: italic;" onchange="datingDiv(this)">
                        <option value="1">Lo antes posible</option>
                        <option value="2">A partir de una fecha<!--Agendar/Programar circulación--></option>
                    </select>
                    <div style="display: block; width: 100%;" id="datingDiv"><input type="hidden" name"ad_booking" id="ad_booking" value=""></div>
                </div>
                <div class="large-6 small-12">
                    <div class="centr-centro-pag" style="justify-content: flex-end !important;">
                        <button type="button" onclick="go2review('.$pagoMinimo.')" class="button secondary" style="border-radius: 9px;font-family: Titillium-Bold;font-size: 1.2em;padding: 9px 18px;border: solid #ffe634;margin-bottom: 7px;background: rgb(0 255 184);color: blue;">Confirmo 👌, SIGUIENTE</button>
                    </div>
                </div>
            </div>
            <!--<div style="padding: 18px;background: #001c1bb5;border-radius: 12px;margin: 15px;">
                <b class="h5 marg-0" style="font-size: 1.7em; font-family: Titillium-Bold; margin-bottom: 9px !important; display: block;">Antes de ver eso; en resumen...</b>
            </div>
            <h5>Para esta combinación tenemos las siguientes modalidades-->
            <div id="syncSpace31"></div>';
        } elseif ($_GET['aguita'] == "review") { require "adWays.php"; require "adPositions.php";
            //"ad_what": ad_what, "ad_element_id": ad_element_id, "ad_position": ad_position, "ad_booking": ad_booking, "ad_amount": ad_amount, "ad_days": ad_days
            //print_r($_POST);


            if (!isset($adPositionsIco[$_POST['ad_what']][$_POST['ad_position']])){ //para corregir un bug que se da al ejecutar el send: el radio de la posición se deselecciona por alguna razón
                exit("<script> alert('Ups, por favor vuelve a completar el paso 2...'); document.getElementById('syncSpace31').innerHTML=''; </script>");
            } //aprovechando el paso, hacer verificación de que todos vengan y existan

            if (!isset($adWhat[0][$_POST['ad_what']])){
                exit("<script> alert('Ups, por favor vuelve a completar el paso 1...'); document.getElementById('syncSpace31').innerHTML=''; </script>");
            }
            if (empty(moneyFormat($_POST['ad_amount'], 0))){
                exit("<script> alert('Ups, por favor vuelve a completar el paso 3...'); document.getElementById('syncSpace31').innerHTML=''; </script>");
            }
            if (empty(intval($_POST['ad_days'])) OR intval($_POST['ad_days']) < 1) {
                exit("<script> alert('Ups, por favor vuelve a completar el paso 3...'); document.getElementById('syncSpace31').innerHTML=''; </script>");
            } echo '


            <div style="padding: 18px;background: #37c12eb3/*#029f00b5*/;border-radius: 12px;margin: 15px;border: solid;">
                <div class="grid-x grid-padding-x">
                    <div class="large-3 medium-4 small-6 cell" style="padding-top: 15px; padding-bottom: 15px;">
                        <span style="width: 100%; text-align: center; display: block; font-size: 1.07em; font-style: italic; line-height: 22px;">PROMOCIONAREMOS</span>
                        <center><img src="'.$assetsLink.'images/'.$adWhatIco[0][$_POST['ad_what']].'.svg" style="height: 40px; margin: 7px 0; display: block;"></center>
                        <span style="width: 100%; text-align: center; display: block; font-family: Titillium-Bold; font-size: 1.19em; line-height: 22px;">'.mb_strtoupper($adWhat[0][$_POST['ad_what']]).'</span>
                    </div>

                    <div class="large-3 medium-4 small-6 cell" style="padding-top: 15px; padding-bottom: 15px;">
                        <span style="width: 100%; text-align: center; display: block; font-size: 1.07em; font-style: italic; line-height: 22px;">APARECERÁ</span>
                        <center><img src="'.$assetsLink.'images/'.$adPositionsIco[$_POST['ad_what']][$_POST['ad_position']].'.svg" style="height: 40px; margin: 7px 0; display: block;"></center>
                        <span style="width: 100%; text-align: center; display: block; font-family: Titillium-Bold; font-size: 1.19em; line-height: 22px;">'.mb_strtoupper($adPositions[$_POST['ad_what']][$_POST['ad_position']]).'</span>
                    </div>

                    <div class="large-3 medium-4 small-6 cell" style="padding-top: 15px; padding-bottom: 15px;">
                        <span style="width: 100%; text-align: center; display: block; font-size: 1.07em; font-style: italic; line-height: 22px;">GASTARÁS</span>
                        <center><img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 40px; margin: 7px 0; display: block;"></center>
                        <span style="width: 100%; text-align: center; display: block; font-family: Titillium-Bold; font-size: 1.19em; line-height: 22px;">$ '.number_format(moneyFormat ($_POST['ad_amount'], 0), 0, ',', '.').' pesos<br><em>(en total)</em></span>
                    </div>

                    <div class="large-3 medium-4 small-6 cell" style="padding-top: 15px; padding-bottom: 15px;">
                        <span style="width: 100%; text-align: center; display: block; font-size: 1.07em; font-style: italic; line-height: 22px;">DURARÁ</span>
                        <center><img src="'.$assetsLink.'images/clock-white.svg" style="height: 40px; margin: 7px 0; display: block;"></center>
                        <span style="width: 100%; text-align: center; display: block; font-family: Titillium-Bold; font-size: 1.19em; line-height: 22px;">'.intval($_POST['ad_days']).' días</span>
                    </div>';

                    if (!empty($_POST['ad_booking'])) { echo'
                        <div class="large-3 medium-4 small-6 cell" style="padding-top: 15px; padding-bottom: 15px;">
                            <span style="width: 100%; text-align: center; display: block; font-size: 1.07em; font-style: italic; line-height: 22px;">DEBUTARÁ</span>
                            <center><img src="'.$assetsLink.'images/calendar-alt-white.svg" style="height: 40px; margin: 7px 0; display: block;"></center>
                            <span style="width: 100%; text-align: center; display: block; font-family: Titillium-Bold; font-size: 1.19em; line-height: 22px;">EL '.date("d-m-Y", strtotime($_POST['ad_booking'])).'</span>
                        </div>';
                    } echo'
                </div>
            </div><br>

            <script> document.getElementById("fuckingBug").value=1; </script>
            <div class="grid-x grid-padding-x">
                <div class="large-5 small-12 cell">
                    <h4>VISTA PREVIA DEL ANUNCIO<!--ESTE ES EL AGRUPADOR DE ÍTEMS--></h4>';
                    //$ohs[1]="el producto"; $ohs[2]="el servicio"; $ohs[3]="el puesto"; $ohs[4]="el archivo del banner"; $ohs[5]="la publicación"; $ohs[6]="el agrupador";
                    if ($_POST['ad_what'] == 1){ //producto
                        $sPros=array(); $thisPr=decode(htmlspecialchars($_POST['ad_element_id']));
                        $pr=productInfo($thisPr, 0);
                        $sPros[$thisPr]['nombre']=htmlspecialchars($pr['nombre'], ENT_QUOTES);
                        $sPros[$thisPr]['img']=pr1stImage($pr['images']);
                        $sPros[$thisPr]['priceRank']=null; //el precio de la oferta promocionada se obtiene mediante esta misma fc
                        $sPros[$thisPr]['return']=true;
                        $sPros[$thisPr]['blank']=true;
                        $sPros[$thisPr]['promocionado']=decode(htmlspecialchars($_POST['ad_stock_id']));
                        $sPros[$thisPr]['adPreview']=true;
                        $sPros[$thisPr]['promotedBy']=$a;

                        $gui=sPros_UI_parser($thisPr, $sPros, null, null);
                        if ($gui == false){
                            exit("La oferta seleccionada presenta un inconveniente para ser promocionada, o bien, ha ocurrido un error interno. Por favor cierra la página e intenta nuevamente.<br>Si el problema persiste, contáctanos para revisar qué sucede.");
                        } else{ echo $gui; }
                    } elseif ($_POST['ad_what'] == 2){ //servicio
                        $cid=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_POST['ad_element_id'])));
                        $svInf = serviceInfo($cid, 0); $cat=array();
                        $cat['etiqueta'] = htmlspecialchars($svInf['etiqueta'], ENT_QUOTES);
                        $cat['imagen']=htmlspecialchars($svInf['imagen'], ENT_QUOTES);
                        $cat['blank']=true; $cat['return']=true; $cat['promocionado']=true; echo

                        svGral_UI_parser($cid, $cat, null, null);
                    } elseif ($_POST['ad_what'] == 3){ //trabajo
                        $tid=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_POST['ad_element_id'])));
                        $w=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT cargo, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato FROM trabajos WHERE tid='$tid' AND empleador='$a' AND estado=1"));

                        $w['blank']=true; $w['empleador']=$a; $w['promocionado']=true;
                        echo jobParser($w, "direct", $tid, null, false);
                    } elseif ($_POST['ad_what'] == 4){ /*banner*/ echo'
                        <div id="previewClone"></div>
                        <script>
                            $(function(){
                                var $button = $(\'#uploadPreview1\').clone();
                                $(\'#previewClone\').html($button);
                            });
                        </script>';
                    } elseif ($_POST['ad_what'] == 5){ //publicación
                        $parametros['blank']=true;
                        $parametros['promocionado']=true; echo

                        singlePost_GUI(decode($_POST['ad_element_id']), null, "margin-top: 40px; display: block;", @$parametros);
                    } elseif ($_POST['ad_what'] == 6){ //agrupador de ítems
                        $cid=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_POST['ad_element_id'])));
                        $svInf = serviceInfo($cid, 0); $cat=array();
                        $cat['etiqueta'] = htmlspecialchars($svInf['etiqueta'], ENT_QUOTES);
                        $cat['imagen']=htmlspecialchars($svInf['imagen'], ENT_QUOTES);
                        $cat['blank']=true; $cat['return']=true; $cat['promocionado']=true; echo

                        catHomeGUI($cid, $cat, null, null);
                    } elseif ($_POST['ad_what'] == 7){ //frase de inicio
                        echo '<img src="previews/home.jpeg" style="height: 184.51px !important;">
                        <p style="margin-top: -106px;text-align: center;font-size: .7em;">'.htmlspecialchars($_POST['frase2promo']).'</p>';
                    } elseif ($_POST['ad_what'] == 8){ //perfil
                        echo profileCard(null, $a, "ok", null, "margin-bottom: -25px;", true);
                    } elseif ($_POST['ad_what'] == 9){ //marca
                        $cid=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_POST['ad_element_id'])));
                        echo marcaParser_MINI(true, $cid, true, true, null, "margin-top: 17px;", null, null);
                    } else{ exit("Reinicia la página y has todo el proceso nuevamente."); } echo'
                    <br><em><u>La otra letra pequeña:</u> Por seguridad revisamos TODOS los anuncios antes de publicarlos.</em>
                </div>
                <div class="large-1"></div>
                <div class="large-6 small-12 cell --centr-centro-pag--" style="background: #6060daab;padding: 17px;border-radius: 15px;border: 1px solid;">
                    <div class="w-100p">
                        <span class="h5 marg-0 center bold" style="font-size: 1.7em; margin-bottom: 16px !important; display: block; line-height: 27px;">¿La información que tenemos es correcta?</span>
                        <button type="submit" form="uploader" onclick="finDeLaWea('.$_GET['dato2'].');" class="button secondary w-100p" style="border-radius: 50px;font-family: Titillium-Bold;font-size: 1.45em;padding:  7px 20px;border: solid cadetblue; margin-bottom: 7px;">Sí, finalizar</button>
                        <p style="text-align: center; font-style: italic;">Al finalizar te redirigiremos para completar el pago</p><br>
                        <p style="font-size: 1.1em; text-align: center;">Si la información no es correcta, puedes subir y modificar lo que está erróneo.<br>Si los datos no coinciden con lo que ingresaste, <a href="/contacto/" class="wf-hover cursiva" style="font-weight: bolder; color: aliceblue;">contáctanos</a>.</p>
                    </div>
                </div>
            </div>
            <div id="syncSpace32"></div>'; //formato fecha mysql "Y-m-d"
        } else{ exit("E-ADS-300"); }

    } else{
        exit('<script> alert("Ha ocurrido un error. Cierra todas las ventanas y vuelve a iniciar sesión."); </script>');
    }

    if (@$closeSection == true){ echo '</section></div>'; }
    if (@$closeDiv == true){ echo'</div>'; }
?>