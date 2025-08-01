<?php
$here = "network"; $var = "res-r2";

$extract_get = 0; $extract_post = 1; $extract_order="core";
$modulo[1] = "analytics"; $modulo[2] = "security"; $modulo[3] = "accounts";
$modulo[5] = "dates"; $modulo[6] = "zonas";
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

if (session_logged($_COOKIE['walker_session']) == false){ header("Location: /"); }

#Rectifíca qué "cosa" solicita este recurso
    $thing = base64_decode($_GET['thing']);
    if ($thing == "producto" OR $thing == "servicio" OR $thing == "trabajo"){

        $nxtVar2U = '?actMode='.urlencode($_GET['actMode']).'&draft='.urlencode($_GET['draft']).'&bus='.urlencode($_GET['bus']).'&bridge='.urlencode($_GET['bridge']);
        $actMode = base64_decode($_GET['actMode']);
        if (isset($_GET['draft'])){ $draft = decode($_GET['draft']); }

    } else{ header('Location: '.$error_link); }

#Declaración de detalles
    if ($thing == "producto") { //$thing producto viene en representación de los ítems: NO SIGNIFICA QUE SE ESTÉ CONFIGURANDO LA INFORMACIÓN DE LOCALIZACIÓN DE UN PRODUCTO

        $catId = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['pro_type'])));
        $catCatch= mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT us34, tipo FROM categorias WHERE cid='$catId'"));

        if (!empty($catCatch)){
            if ($catCatch['us34'] == 0){ //si es usable continúa...
                if ($catCatch['tipo'] == 1){ //error porque el tráfico para agregar productos fijos es en el p2, no r2
                    exit("Corrupted data");
                } elseif ($catCatch['tipo'] == 2){ //servicio
                    $op_title = "Ofrecer un Servicio";

                    $step_Title = "Especifíca la/s zonas en las que el servicio estará disponible";
                    $step_Descrip = "En otras palabras, el o los lugares dónde estes operativo/disponible y puedas llevar a cabo el servicio. <b>Si abarcas TODO CHILE, simplemente oprime el botón Continuar</b>.";

                    $destination = '../../servicios/p3/'.$nxtVar2U."&pro_type=".urlencode($_GET['pro_type']);
                } elseif ($catCatch['tipo'] == 4){ //producto a medida
                    $op_title = "Ofrecer un Producto a Medida";

                    $step_Title = "Especifíca la/s zonas en las que ofreces el producto a medida";
                    $step_Descrip = "Si la entrega es coordinada con el cliente, o si abarcas TODO CHILE, <b>solo oprime el botón Continuar</b>. Podrás agregar opciones de entrega en el paso siguiente.";

                    $destination = '../../servicios/p3/'.$nxtVar2U."&pro_type=".urlencode($_GET['pro_type'])."&su=".encode($catCatch['tipo']);
                }
            } else{ //de lo contrario lanza error por incoherencia de datos
                exit("ERROR INTERNO: Datos corruptos");
            }
        }

    } elseif ($thing == "servicio") { //legacy-code

        $op_title = "Ofrecer un Servicio";

        $step_Title = "Especifíca la/s zonas en las que estás disponible";
        $step_Descrip = "En otras palabras, el o los lugares dónde te encuentras disponible y puedes llevar a cabo tu servicio.";

        $destination = '../../servicios/p3/'.$nxtVar2U."&pro_type=".urlencode($_GET['pro_type']);

    } elseif ($thing == "trabajo") {

        $op_title = "Publicar Nueva Oferta Laboral";

        $step_Title = "Especifíca la ubicación del puesto laboral";
        $step_Descrip = "En otras palabras, el o los lugares dónde será desempeñado/ejecutado.<br>Si esto no aplica y/o se desempeña en todo Chile, oprime el botón CONTINUAR.";

        $destination = '../../trabajos/ofertas/p3/'.$nxtVar2U;

    }

#Redirección si aplica
    if (isset($_POST['next']) && isset($actMode)) {
        #almacena y/o actualiza las localizaciones del elemento (draft o item en producción)
        if ($actMode == "draft" && isset($draft) && $draft > 0 && checkAcc4Draft($_GET['draft'], $_GET['bus'], $_GET['bridge']) == true){
            $draft = htmlspecialchars($draft);
            $draft = mysqli_real_escape_string($alienBD, $draft);

            $get_draft = mysqli_query($alienBD, "SELECT item_type, item_num, estado, act_stp FROM drafts WHERE draft_id='$draft'");
            $draft_dat = mysqli_fetch_assoc($get_draft);

            if ($draft_dat['item_type'] == 2 OR $draft_dat['item_type'] == 3 OR $draft_dat['item_type'] == 4 && $draft_dat['item_num'] > 0 && $draft_dat['estado'] == 1 && $draft_dat['act_stp'] == 2) {
                $hid = $draft_dat['item_num']; //solamente hace el registro de zona si ESTÁ EN EL PASO 2 (para evitar registros duplicados)

                $holder=$draft_dat['item_type']; //2=servicio | 4=producto a medida | 3=trabajo

                //obtener las zonas almacennadas
                $newZonas=array();
                $zzz=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT zonas FROM trabajos WHERE tid='$hid'"));
                $newZonas=$zzz['zonas'];

                //seguir con las otras instrucciones
                if (empty($loci) && !empty($location)){ //si no se mandaron las ciudades (especificaciones); solamente las regiones completas
                    foreach ($location as $akey => $value) {
                        $upZone = htmlspecialchars($value);
                        $upZone = mysqli_real_escape_string($alienBD, $upZone);

                        //mysqli_query($alienBD, "INSERT INTO ts_zonas (holder, holder_id, zona, fecha_vinculacion, estado) VALUES ('$holder', '$hid', '$upZone', '$fecha_actual', '0')");
                        $newZonas[]=$upZone;

                        $upZone = null;
                    }
                }

                if (!empty($loci)) {
                    foreach ($loci as $bkey => $value) { //si se mandaron especificadas (región-ciudad/es)
                        $blocked = "me" . $value;
                        if (in_array($value, $location)) { //si el seleccionado es toda la región ($value), y a su vez es un location (padre)
                            # obtiene sus hijos, y como está selecciona, registra bloqueo para que evite generar información corrupta (evitar que por ejemplo guarde que seleccionó toda la región y a la vez solo limita a 1 ciudad)

                            //echo $value . "<br><br>---<br>";

                            /*$value = mysqli_real_escape_string($commonBD, htmlspecialchars($value));*/
                            $value=intval(htmlspecialchars($value));

                            $get_ciudades=getChildTree($value);
                            foreach ($get_ciudades as $cityKey => $cityData){
                                $blocked = "me".$cityKey;
                                $$blocked = true; //emite bloqueo para hijos
                            }
                            /*$get_ciudades = mysqli_query($commonBD, "SELECT zid FROM zonas_w WHERE padre='$value' ORDER BY zid ASC");
                            while ($act_cities = mysqli_fetch_assoc($get_ciudades)){
                                $blocked = "me" . $act_cities['zid'];
                                $$blocked = true; //emite bloqueo para hijos
                                //echo $blocked . " - " . $$blocked . "<br>---<br>";
                            }*/

                            $blocked = "me" . $value;
                            $$blocked = false; //emite desbloqueo para el padre

                            $get_ciudades = null; $act_cities = null;
                        } else{
                            if (!isset($$blocked)) {
                                $$blocked = false;
                            }
                        }

                        if (isset($$blocked) && $$blocked == false) {
                            $upZone = htmlspecialchars($value);
                            $upZone = mysqli_real_escape_string($alienBD, $upZone);

                            //mysqli_query($alienBD, "INSERT INTO ts_zonas (holder, holder_id, zona, fecha_vinculacion, estado) VALUES ('$holder', '$hid', '$upZone', '$fecha_actual', '0')");
                            $newZonas[]=$upZone;

                            $upZone = null;
                        }
                    }
                }

                //exit("log");
                if (empty($location) && empty($loci)){ //si no se mandaron datos (selecciones)
                    #se interpreta que seleccionó a todo el país
                    #como tal, no crea el registro y simplemente se deja llevar para que el redireccionador lo mande al paso 3
                }

                $newZonas=mysqli_real_escape_string($alienBD, json_encode($newZonas));
                mysqli_query($alienBD, "UPDATE trabajos SET zonas='$newZonas' WHERE tid='$hid'");
                mysqli_query($alienBD, "UPDATE drafts SET act_stp='3' WHERE draft_id='$draft'");
            } elseif ($draft_dat['act_stp'] != 2 OR $draft_dat['act_stp'] != 3) {
                header("Location: ".$error_link);
            }
        }
        header('Location: '.$destination);
    }

#Impresión de la cabecera y carga de funciones
    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

    if (!isset($thing)){ $thing = null; }
    if ($actMode == "draft") {
        if (checkAcc4Draft($_GET['draft'], $_GET['bus'], $_GET['bridge']) == false OR !isset($thing)){
            //echo '🤔';
            header("Location: ".$error_link); $thing = null;
        }
    }
?>

<form action="" method="post">
    <div class="medium-container">
        <h1><?=$op_title?></h1>
        <div class="step-alignment">
            <div class="grid-x grid-padding-x" style="width: 100%;">
                <div class="large-1 medium-2 small-12 cell">
                    <div class="step">
                        <span class="holder">PASO</span>
                        <span class="no">2</span>
                    </div>
                </div>
                <div class="large-8 medium-10 small-12 cell">
                    <span class="stp-title"><?=$step_Title?></span>
                    <span class="stp-description"><?=$step_Descrip?></span>
                </div>
                <div class="large-3 medium-12 small-12 cell centr-centro-pag">
                    <div class="mobile-only"><br><br><br></div>
                    <input type="submit" name="next" value="CONTINUAR" class="button secondary searcherbtns-formato w-100p" style="border-radius: 30px; margin-bottom: 0px; font-family: Titillium-Light;">
                </div>
            </div>
        </div>
        
        <div class="grid-x grid-padding-x">
            <div class="large-6 small-12 cell"><?php
            if (!isset($action)){ $t4a = "Región"; } else{ $t4a = "Región/es Seleccionadas"; } ?>
                <h4><?=$t4a?></h4>
                <div class="stp-description" style="overflow: auto; height: 196px !important;"><?php
                    /*$get_regiones = mysqli_query($commonBD, "SELECT zid, etiqueta, extension FROM zonas_w WHERE jerarquia=1 AND pais=1 ORDER BY zid ASC");*/

                    if (isset($location)) {
                        foreach ($location as $lokey => $reg_checked) {
                            $nv = "checked" . $reg_checked;
                            $$nv = true;
                        }
                    }
                    $checked = null;

                    $regiones=getBaseZones();
                    foreach ($regiones as $regionKey => $region){
                    /*while ($region = mysqli_fetch_assoc($get_regiones)) {*/
                        $extension = $region['extension'] ? " ".$region['extension'] : null;

                        //Rehacer variables que están seleccionadas
                            $thisNv = "checked" . $regionKey;
                            if (isset($$thisNv)) {
                                $rv = $$thisNv; //rv es la reconstruccion de nv
                            }

                        //Chequear variables si fueron seleccionadas
                            if (isset($$thisNv)) {
                                if ($rv == $regionKey){
                                    $checked = "checked";
                                } else{ $checked = null; }
                            }

                        echo'<input type="checkbox" id="locitem'.$regionKey.'" name="location[]" value="'.$regionKey.'" '.$checked.'>
                        <label style="font-size: 1.23em;" class="w-100p" for="locitem'.$regionKey.'">'.$region['etiqueta'].$extension.'</label>';

                        $p_var = "regionTicketNo" . $regionKey;
                        $$p_var = $region['etiqueta'];

                        $checked = null; $rv = null; $extension = null;
                    }
                ?></div><?php
                if (!isset($action)){ ?>
                    <input type="submit" class="button secondary w-100p bold-hover" style="font-size: 1.12em;" name="action" value="Confirmar Regiones y Especificar Ciudades">
                <?php } ?>
            </div>
            <div class="large-6 small-12 cell"><?php
                if (isset($action) && $action == "Confirmar Regiones y Especificar Ciudades") {
                    echo'<h4 class="bold">Especificar Cobertura</h4>
                    <div class="stp-description" style="overflow: auto; height: 196px !important;">';

                        if (isset($loci)) {
                            foreach ($loci as $lokey => $ciu_checked) {
                                $nv = "checked" . $ciu_checked;
                                $$nv = true;
                            }
                        }
                        $checked = null;

                        foreach ($location as $lkey => $reg_padre) {
                            $pX_var = "regionTicketNo" . $reg_padre;
                            if (isset($$pX_var)) {
                                $parent_Ticket = $$pX_var;
                            } else{ $parent_Ticket = null; }

                            echo "------ $parent_Ticket ------";
                            echo '<input type="checkbox" id="loccitem'.$reg_padre.'" name="loci[]" value="'.$reg_padre.'" '.$checked.'><label style="font-size: 1.23em;" class="w-100p bold" for="loccitem'.$reg_padre.'">TODA la '.$parent_Ticket.'</label>';

                            $get_ciudades=getChildTree($reg_padre);
                            /*$get_ciudades = mysqli_query($commonBD, "SELECT zid, etiqueta, padre FROM zonas_w WHERE padre='$reg_padre' ORDER BY zid ASC");
                            while ($act_cities = mysqli_fetch_assoc($get_ciudades)){*/
                            foreach ($get_ciudades as $cityKey => $act_cities){
                                $pi_var = "regionTicketNo" . $act_cities['padre'];
                                if (isset($$pi_var)) {
                                    $parent_Ticket = $$pi_var;
                                } else{ $parent_Ticket = null; }
                                
                                //Rehacer variables que están seleccionadas
                                    $thisNv = "checked" . $cityKey;
                                    if (isset($$thisNv)) {
                                        $rv = $$thisNv; //rv es la reconstruccion de nv
                                    }

                                //Chequear variables si fueron seleccionadas
                                    if (isset($$thisNv)) {
                                        if ($rv == $cityKey){
                                            $checked = "checked";
                                        } else{ $checked = null; }
                                    }

                                echo '<input type="checkbox" id="loccitem'.$cityKey.'" name="loci[]" value="'.$cityKey.'" '.$checked.'>
                                <label style="font-size: 1.23em;" class="w-100p" for="loccitem'.$cityKey.'">'.$act_cities['etiqueta'].' ('.$parent_Ticket.')</label>';

                                $parent_Ticket = null; $checked = null;
                            }

                            $parent_Ticket = null;
                        }
                    echo'</div>';
                } else{
                    echo '<h5><b>Una vez que selecciones las regiones:</b><br><br>
                    <p style="font-size: 0.83em;">* <b>Si <u>estará</u> disponible en toda la región</b> (o regiones, si seleccionas más de una), oprime el botón "Continuar".</p>
                    <p style="font-size: 0.83em;">* Si <b><u>no estará</u> disponible en toda la región</b> (en otras palabras, en algunas ciudades de esa/s región/es), deberás oprimir el botón "Confirmar Regiones y Especificar Ciudades" y a continuación, detallar región por región la cobertura que deberá tener la publicación.
                    </h5>';
                } 
            ?></div>
        </div>
    </div>
</form>

</div> </div> </body>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>