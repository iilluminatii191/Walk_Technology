<?php
$here = "network"; $var = "net-pr-p3"; $activateBtn = "disabled"; $link=""; $js[1] = "zepto";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php'; $step=null;

//print_r($_POST); print_r($_GET);
######################################################
# encode: rid | block | invId | draft | bus | bridge #
# base64:           process | actMode                #
######################################################

$actMode = base64_decode($actMode); if (empty($bus)){ $bus=null; } if (empty($bridge)){ $bridge=null; }
if ($actMode == "draft"){
    if (checkAcc4Draft($draft, $bus, $bridge) == false){ exit('🤔'); }
} elseif ($actMode == "update"){
    $updateMe[1223]=true; $draft=encode(0); //no hay draft, es solo para evitar errores/advertencias
} else{ exit("<b>Ha ocurrido un error.</b><br>Cierra la página y vuelve a intentarlo."); }
$thisAccId = accId_BP($bus, $bridge);


if (isset($process) && !empty($process)){ $process = base64_decode($process); }
if (isset($block) && !empty($block)){ $block=decode($block); }
if (isset($invId) && !empty($invId)){ $invId=decode($invId); }

if (isset($rid) && !empty($rid)){
    $rid = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($rid)));

    ####### CHEQUEO DE SOLICITUD DE ELIMINACIÓN #######
    if (isset($_GET['delete']) && $_GET['delete'] == $killKey && $actMode == "update" && $process == "delete" && isset($_GET['invId']) && !empty($_GET['invId']) && isset($_GET['block']) && !empty($_GET['block'])){
        $invId=mysqli_real_escape_string($alienBD, htmlspecialchars($invId));
        $myBlock=mysqli_real_escape_string($alienBD, htmlspecialchars($block));
        if (mysqli_query($alienBD, "DELETE FROM pr_inventory WHERE inventor_id='$invId' AND pid='$rid' AND bloque='$myBlock'")){
            mysqli_query($alienBD, "UPDATE productos SET offers_cache=offers_cache-1 WHERE prid='$rid'");

            echo"<script>location.href='?msg=La oferta ha sido eliminada satisfactoriamente&actMode=".base64_encode("update")."&process=".base64_encode("update")."&rid=".urlencode($_GET['rid'])."&".$bedge_cadena."'</script>";
        } else{ echo"<script>location.href='?msg=Ha ocurrido un error al eliminar la oferta; intenta nuevamente más tarde.&actMode=".base64_encode("update")."&process=".base64_encode("update")."&rid=".urlencode($_GET['rid'])."&".$bedge_cadena."'</script>"; }
    }
    ###################################################


    $chkSeal = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT storability, stby_st, seal_status, seal_type, blocks, variables FROM productos WHERE prid='$rid'"));

    #Obtener los nombres de todas las variables de este producto
        $supVars = json_decode($chkSeal['variables'], true, 512, JSON_BIGINT_AS_STRING);
        $variables=$supVars; if (!empty($variables)){
            foreach ($variables as $var_id => $array){ $thisPrVar[$var_id] = $variables[$var_id]['var']; }
        }

    #Obtener todos los bloques disponibles para este producto, y, asignarles su nombre (las variables a la que pertenece) según las variables correspondientes
        $uiInv = null; $bloques = json_decode($chkSeal['blocks'], true, 512, JSON_BIGINT_AS_STRING); $blockName=null; if (!empty($bloques)){
        foreach ($bloques as $blockId => $blockData) {
            $thisBlockId = $blockId; $i=0; $getInventory=null;

            #Consultar por las variables de este bloque (si tiene) y asignarle el nombre a la var $blockName
                if (!empty($blockData['vars'])){
                    $tivariabilis = explode(";", $blockData['vars']);
                    $blockNumRes = count($variables);
                    foreach ($tivariabilis as $key => $varId){
                        if (!empty($varId)) {
                            ++$i; $coma=null;

                            if (isset($blockName[$thisBlockId])) { //si ya estaba definido, se acumula sobre sí
                                $blockName[$thisBlockId] .= ", " . $thisPrVar[$varId];
                            } else{ //sino, se pone "=" para que no salten los errores de que no existe
                                $blockName[$thisBlockId] = $thisPrVar[$varId];
                            }
                        }
                    }
                } else{ $blockName[$thisBlockId] = "Normal (sin variables)"; }

            #Consulta por el inventario disponible para este bloque
                $getInventory = mysqli_query($alienBD, "SELECT inventor_id, bloque, precio, price_type, divisa, stock, stock_unity, stock_type, estado, address_id, estado_pub FROM pr_inventory WHERE bloque='$thisBlockId' AND pid='$rid' AND acc_owner='$thisAccId'");
                if (!isset($klmc) && mysqli_num_rows($getInventory)){
                    if (isset($updateMe[1223])){
                        $link="/account/dashboard/network/ps-listing/?".$bedge_cadena;
                    } else{ $link = "../../result.php?tmp=".urlencode($_GET['draft'])."&r=".urlencode(base64_encode('successPost'))."&".$bedge_cadena; }
                    $activateBtn="";
                    $b=0; $klmc=1;
                }

            #Acumula datos para generar UI si hay inventario disponible para el bloque en curso
                if (mysqli_num_rows($getInventory)) {
                    if (!empty($blockName[$thisBlockId])) {
                        $bName = $blockName[$thisBlockId]; #Check/X (disp) divisa precio stock
                    } else{ $bName = "Error"; }
                    ++$b;

                    if (isset($block) && $thisBlockId == $block){
                        $checked = "checked";
                    } else{ $checked = null; }

                    $uiInv .= '<div class="acordeon change-Scrolldown">
                            <input type="checkbox" name="inventorBlocks" id="bloque'.$b.'" '.$checked.'>
                            <label for="bloque'.$b.'" class="acordeon-titulo" style="border-radius: 10px;">
                                ' . $bName . '
                                <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                            </label>
                            <div class="acordeon-content white-font" style="font-size: 1.35em;">';
                    while ($invent = mysqli_fetch_assoc($getInventory)){
                        if (isset($invId) && $invId == $invent['inventor_id']){
                            $classChecked = "secondary bold-hover"; $styleChecked=null;
                        } else{
                            $classChecked = "primary"; $styleChecked="border: 1px solid #fefaff;";
                        }
                        //si está seleccionado, es primary hollow
                        $myName="estado".$invent['estado'];
                        if (!isset($$myName)){ $$myName=mb_strtoupper(prEstado_name($invent['estado'])); }

                        $invLabel=null; $invLabel=$$myName." ";
                        $invLabel .= prPrice_Humanread($invent['price_type'], $invent['precio'], 0);

                        $stockName = prStock_Humanread($invent['stock_type'], $invent['stock'], 0);
                        if ($stockName != null){ $invLabel .= " (Stock ".$stockName.")"; }

                        if (base64_decode(urldecode($_GET['actMode'])) == "update"){
                            $squid='?actMode='.base64_encode('update').'&process='.base64_encode('update').'&invId='.encode($invent['inventor_id']).'&block='.encode($invent['bloque']).'&rid='.encode($rid).'&'.$bedge_cadena;
                        } else{ $squid=null; }
                        $uiInv .= '<a href="'.$squid.'" class="button '.$classChecked.' w-100p marg-0 radius-hover" style="margin-bottom: 3px !important; transition: all 0.5s; '.$styleChecked.'">'.$invLabel.'</a>';
                    }
                    $uiInv .= '</div></div>';
                }
        } }
} else{ exit("Error interno"); }
?>

<!-- CUERPO -->
<div class="medium-container"><?php
    if (isset($updateMe[1223])){
        $pr=mysqli_fetch_assoc(mysqli_query($alienBD,"SELECT nombre, images FROM productos WHERE prid='$rid'")); echo'
        <div class="grid-x grid-padding-x" style="margin-bottom: 29px;">
            <div class="large-2 medium-3 small-4" style="background: url('.pr1stImgLoc($pr['images']).'); background-repeat: no-repeat; background-position: center; background-size: cover; border-radius: 9px;"></div>
            <div class="large-7 medium-6 small-8 cell">
                <h3 style="font-family: Titillium-Bold !important; line-height: 29px;">Mis Ofertas de '.$pr['nombre'].'</h3>
                <h5>Aquí puedes mantener actualizadas tus ofertas para este producto <em>(cuando termines, oprime el botón "Volver")</em>.</h5>
            </div>
            <div class="large-3 medium-3 small-12 cell centr-centro-pag">
                <a href="'.$link.'" class="button secondary searcherbtns-formato w-100p mob-marg-top-10px" style="border-radius: 30px; margin-bottom: 0px; font-family: Titillium-Light;">VOLVER</a>
            </div>
        </div>';
    } else{ echo'
        <h1>Ofertas del Producto</h1>
        <div class="step-alignment">
            <div class="grid-x grid-padding-x" style="width: 100%;">
                <div class="large-1 medium-2 small-12 cell">
                    <div class="step">
                        <span class="holder">PASO</span>
                        <span class="no">3</span>
                    </div>
                </div>
                <div class="large-8 medium-10 small-12 cell">
                    <span class="stp-title">Disponibilidad, Entrega y Precios</span>
                    <span class="stp-description">Especifíca el o los lugares dónde el producto está disponible <em>(y en qué proporción)</em> y el/los medio/s de entrega, así como los precios entre otras cosas.</span>
                </div>
                <div class="large-3 medium-12 small-12 cell centr-centro-pag">
                    <div class="mobile-only"><br><br><br></div>
                    <a href="'.$link.'" class="button secondary searcherbtns-formato w-100p" style="border-radius: 30px; margin-bottom: 0px; font-family: Titillium-Light;" '.$activateBtn.'>FINALIZAR</a>
                </div>
            </div>
        </div>';
    } ?>
    
    <div class="grid-x grid-padding-x">
        <div class="large-4 small-12 cell">
            <h4 class="bold">Mis Ofertas:</h4><?php
            if (isset($uiInv)) {
                echo $uiInv;
            } else{
                echo '<center><h5>Aún no publicas ofertas para este producto 😰...</h5></center>';
            }
            ?><div class="mobile-only"></div>
        </div><?php $btnActive = true; $step = null; $nextStep = null;
//Back-end
    if (isset($process) && isset($rid)){ //rid ya limpiado al inicio del script
        if (isset($block) && !empty($now)){
            $block = mysqli_real_escape_string($alienBD, htmlspecialchars($block));
            $draft=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($draft)));

            //Pasarela sí y no
                if ($now == 1) {

                    if ($ask == 0){
                        if ($chkSeal['seal_status'] == 1 && $chkSeal['seal_type'] == 1) {
                            $nextStep = 10;
                        } elseif ($chkSeal['seal_status'] == 1 && $chkSeal['seal_type'] == 0) {
                            $nextStep = 4;
                        } elseif ($chkSeal['seal_status'] == 0){
                            $actLimbo = false;
                            $nextStep = 3;
                        } else{ $nextStep = null; }
                    } elseif ($ask == 1){
                        $nextStep = 2;
                    }

                } elseif ($now == 3) {

                    if ($ask == 0){ //prod NO TIENE VARIABLES

                        #Limpia las variables
                            $block = null;

                        #Se busca que haya un bloque solitario (sin variables)
                            if (!empty($bloques)){
                                foreach ($bloques as $bloqueId => $array){
                                    if (empty($bloques[$bloqueId]['vars'])){
                                        $gotAlone=true; $aloneBlock=$bloqueId;
                                        break;
                                    } else{ $gotAlone=false; }
                                }
                                $lastBlock = array_key_last($bloques);
                            } else{ $lastBlock = 0; }
                            if (isset($gotAlone) && $gotAlone == true) { //si pilla un solitario
                                #Crea inv para él
                                    mysqli_query($alienBD, "INSERT INTO pr_inventory (pid, bloque, acc_owner, fecha_ingreso, last_act, estado_pub) VALUES ('$rid', '$aloneBlock', '$thisAccId', '$fecha_actual', '$fecha_actual', '0')");
                                    $invId = mysqli_insert_id($alienBD);

                                #Enlaza códigos si habían (por la var limbo)
                                    if ($limbo == true){
                                        $chkLimbo = mysqli_query($alienBD, "SELECT reg_id, usr_registrador FROM pr_barcodes WHERE temp_id='$draft'");
                                        while ($ntLimbo = mysqli_fetch_assoc($chkLimbo)){
                                            if ($ntLimbo['usr_registrador'] == $thisAccId){
                                                $thisReg = $ntLimbo['reg_id'];
                                                mysqli_query($alienBD, "UPDATE pr_barcodes SET block_id='$block', temp_id='0' WHERE reg_id='$thisReg'");
                                            }
                                        }
                                    }
                            } else{
                                #Se crea e inserta el bloque sin variables
                                    $newAloneBlock_id = $lastBlock+1;
                                    $bloques[$newAloneBlock_id]["vars"] = null;
                                    $bloques[$newAloneBlock_id]["estado"] = 0;
                                    $bloques[$newAloneBlock_id]["fc"] = $fecha_actual;
                                    $formatingBlocks = mysqli_real_escape_string($alienBD, json_encode($bloques));
                                    mysqli_query($alienBD, "UPDATE productos SET blocks='$formatingBlocks' WHERE prid='$rid'");
                                    $block = $newAloneBlock_id;

                                #Se crea el inventario
                                    mysqli_query($alienBD, "INSERT INTO pr_inventory (pid, bloque, acc_owner, fecha_ingreso, last_act, estado_pub) VALUES ('$rid', '$block', '$thisAccId', '$fecha_actual', '$fecha_actual', '0')");
                                    $invId = mysqli_insert_id($alienBD);

                                #Enlaza códigos si habían (por la var limbo)
                                    if ($limbo == true){
                                        $chkLimbo = mysqli_query($alienBD, "SELECT reg_id, usr_registrador FROM pr_barcodes WHERE temp_id='$draft'");
                                        while ($ntLimbo = mysqli_fetch_assoc($chkLimbo)){
                                            if ($ntLimbo['usr_registrador'] == $thisAccId){
                                                $thisReg = $ntLimbo['reg_id'];
                                                mysqli_query($alienBD, "UPDATE pr_barcodes SET block_id='$block', temp_id='0' WHERE reg_id='$thisReg'");
                                            }
                                        }
                                    }
                            }

                        #Sella el producto sin variables
                            mysqli_query($alienBD, "UPDATE productos SET seal_status=1, seal_type=0 WHERE prid='$rid'");

                        #Define el próximo paso :)
                            $nextStep = 4;

                    } elseif ($ask == 1){ $nextStep = 10; } //SI TIENE...

                } elseif ($now == 6) {
                    //if ($ask == 0){ $nextStep = 999; } elseif ($ask == 1){ $nextStep = 7; }
                    //$nextStep = 7;
                    if ($chkSeal['stby_st'] == 0){
                        $nextStep = 7;
                    } else{ $nextStep = 11; }
                } elseif ($now == 7) {
                    //if ($ask == 0){ $nextStep = 8; } elseif ($ask == 1){ $nextStep = 11; }
                    $ask = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($ask)));
                    mysqli_query($alienBD, "UPDATE productos SET storability='$ask' WHERE prid='$rid'");

                    $nextStep = 11;
                }

            //Puntos de quiebre
                if ($now == 2) {

                    $actLimbo=false;
                    foreach ($codeNum as $key => $code) { //por cada cód. ingresado, buscamos
                        $code = htmlspecialchars(trim($code));
                        $code = mysqli_real_escape_string($alienBD, $code);

                        if ($search = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT pid, block_id, code FROM pr_barcodes WHERE code='$code'")) && !isset($nextStep)){ //si el código tiene vinculado un bloque
                            $blockId = $search['block_id']; $productoId = $search['pid'];

                            if ($productoId == $rid){
                                foreach ($bloques as $key => $array){ //proceso de busqueda del bloque
                                    if ($key == $blockId){
                                        if (!empty($bloques[$key]['vars'])){
                                            $nextStep = 10; //p10 en modo rectificatoria (solo muestra las variables del bloque para que usuario sepa lo que está publicando)
                                        } else{ $nextStep = 4; } //si es 4 se da a suponer que el producto NO TIENE VARIABLES

                                        break;
                                    } else{ $nextStep = 3; }
                                }

                                if (!empty($supVars)){ $nextStep = 10; }
                            } else{
                                $nextStep = 13; //el código coincide con otro producto
                                $fail[$search['code']][]=$productoId;
                            }

                        } else{ //hay que dejar el código en el limbo
                            if (!empty($code) && !empty($codeType[$key])){
                                $code = htmlspecialchars(trim($code));
                                $code = mysqli_real_escape_string($alienBD, $code);
                                $tipo = htmlspecialchars(trim($codeType[$key]));
                                $tipo = mysqli_real_escape_string($alienBD, $tipo);

                                mysqli_query($alienBD, "INSERT INTO pr_barcodes (pid, block_id, code_type, code, usr_registrador, fecha_registro, temp_id) VALUES ('$rid', '0', '$tipo', '$code', '$thisAccId', '$fecha_actual', '$draft')");
                                $actLimbo = true; $limbo=true;
                            }

                            if (!empty($supVars)){ $nextStep = 10; } else{ $nextStep = 3; }
                        }
                    }
                } elseif ($now == 5) {
                    if (!empty($invId)) {
                        //$thisAccId = accId_BP($bus, $bridge);
                        $invId = mysqli_real_escape_string($alienBD, htmlspecialchars($invId));
                        $priceType = htmlspecialchars($priceType);
                        $priceType = mysqli_real_escape_string($alienBD, $priceType);

                        if (mysqli_query($alienBD, "UPDATE pr_inventory SET price_type='$priceType' WHERE inventor_id='$invId' AND acc_owner='$thisAccId' AND pid='$rid' AND bloque='$block'")){
                            //if ($priceType == 0){ $nextStep = 9; } elseif ($priceType > 0){
                                //$nextStep = 6;
                                //$nextStep = 7;
                                $nextStep = 11;
                            //}
                        } else{
                            $nextStep = null;
                        }
                        //print_r(mysqli_error($alienBD));
                    } else{ $nextStep = null; }
                }

            //Flujo estático
                if ($now == 4) {
                    //$thisAccId = accId_BP($bus, $bridge);
                    if (!empty($custEstado)){
                        $custEstado = htmlspecialchars(trim($custEstado));
                        $custEstado = mysqli_real_escape_string($alienBD, $custEstado);
                        mysqli_query($alienBD, "INSERT INTO pr_estados (etiqueta, owner, creado_el) VALUES ('$custEstado', '$thisAccId', '$fecha_actual')");
                        $estado = mysqli_insert_id($alienBD);
                    } else{
                        $estado = htmlspecialchars($estado);
                        $estado = mysqli_real_escape_string($alienBD, $estado);
                    }

                    if (!empty($invId)){ //Actualiza el reg. de inventario si corresponde a la cuenta y bloque en curso
                        $invId=mysqli_real_escape_string($alienBD,htmlspecialchars($invId));

                        if (!mysqli_query($alienBD, "UPDATE pr_inventory SET estado='$estado' WHERE inventor_id='$invId' AND acc_owner='$thisAccId' AND pid='$rid' AND bloque='$block'")){
                            $fakeInventoryId = true;
                        }
                    }
                    if (isset($fakeInventoryId) OR empty($invId)){ //Crea registro de inventario
                        mysqli_query($alienBD, "INSERT INTO pr_inventory (pid, bloque, acc_owner, estado, fecha_ingreso, estado_pub) VALUES ('$rid', '$block', '$thisAccId', '$estado', '$fecha_actual', '0')");
                        $invId = mysqli_insert_id($alienBD);
                    }

                    $nextStep = 5;
                } elseif ($now == 9){
                    if (!empty($invId)) {
                        //$thisAccId = accId_BP($bus, $bridge);
                        $invId = htmlspecialchars($invId);
                        $invId = mysqli_real_escape_string($alienBD, $invId);
                        $precioF = moneyFormat($precio, $divisa); $precioFormat = $precioF;
                        $precioF = mysqli_real_escape_string($alienBD, $precioF);
                        //echo $precioF;

                        if (mysqli_query($alienBD, "UPDATE pr_inventory SET precio='$precioF', divisa='0' WHERE inventor_id='$invId' AND acc_owner='$thisAccId' AND pid='$rid' AND bloque='$block'")){
                            $nextStep = 12;
                        } else{ $nextStep = null; }
                    } else{ $nextStep = null; }
                } elseif ($now == 12){
                    //$nextStep = 6;
                    //$nextStep = 7;
                    $nextStep = 11;
                } elseif ($now == 8){
                    if (!empty($invId)) {
                        //$thisAccId = accId_BP($bus, $bridge);
                        $invId = mysqli_real_escape_string($alienBD, htmlspecialchars($invId));
                        $stockValue = htmlspecialchars(trim($stockValue)); //la cantidad de stock (número)
                        $stockValue = mysqli_real_escape_string($alienBD, $stockValue);
                        if (!empty($stockCust)){
                            $stockCust = htmlspecialchars(trim($stockCust));
                            $stockCust = mysqli_real_escape_string($alienBD, $stockCust);
                            mysqli_query($alienBD, "INSERT INTO pr_stock_units (etiqueta, owner, creado_el) VALUES ('$stockCust', '$thisAccId', '$fecha_actual')");
                            $stockUn = mysqli_insert_id($alienBD);
                        } else{
                            $stockUn = htmlspecialchars($stockUn);
                            $stockUn = mysqli_real_escape_string($alienBD, $stockUn);
                        }

                        if (mysqli_query($alienBD, "UPDATE pr_inventory SET stock='$stockValue', stock_unity='$stockUn' WHERE inventor_id='$invId' AND acc_owner='$thisAccId' AND pid='$rid' AND bloque='$block'")){
                            $nextStep = 999;
                        } else{ $nextStep = null; }
                    } else{ $nextStep = null; }
                } elseif ($now == 10){

                    if (isset($block) && !empty($block)){ //viene con selección automática (Seguramente del 2) => MODO PASARELA
                        //UI: BUSCA Y COMPILA LAS VARIABLES DE BLOQUE (pasado por GET)//

                        #CREA EL INV. CON EL BLOQUE SELECCIONADO
                            mysqli_query($alienBD, "INSERT INTO pr_inventory (pid, bloque, acc_owner, fecha_ingreso, last_act, estado_pub) VALUES ('$rid', '$block', '$thisAccId', '$fecha_actual', '$fecha_actual', '0')");
                            $invId = mysqli_insert_id($alienBD);

                            $nextStep = 4;

                    } elseif ($chkSeal['seal_status'] == 0){ //MODO CREACIÓN DE VARIABLES
                        //UI: NO HAY VARIABLES, POR LO QUE SOLAMENTE APARECE LA OPCIÓN "AGREGAR VARIABLE"//
                        #### IMPORTANTE: AL EJECUTAR ESTA PARTE POR PRIMERA VEZ, PROBABLEMENTE VAN A APARECER ERRORES EN LAS PARTES QUE EJECUTAN EL array_key_last() (416 y 450)  ####

                        #SE RECORREN LAS NUEVAS ETIQUETAS Y VARIABLES
                            $c = 0;
                            foreach ($nvar_enc as $key => $etiqueta) {
                                if (!empty($etiqueta) && !empty($nvar_cont[$key]) && @$new_vars[$key] == 1){
                                    #Creación del padre
                                        $lastVar = array_key_last($variables); $newVar_id = $lastVar+1;
                                        $variables[$newVar_id]["var"] = $etiqueta;
                                        $variables[$newVar_id]["jer"] = 0; $variables[$newVar_id]["dad"]=0;
                                        
                                        $fatherId = $newVar_id;

                                    #Creación del Hijo
                                        $cont = $nvar_cont[$key]; $c++;

                                        $lastVar = array_key_last($variables); $newVar_id = $lastVar+1;
                                        $variables[$newVar_id]["var"] = $cont;
                                        $variables[$newVar_id]["jer"] = 1;
                                        $variables[$newVar_id]["dad"] = $fatherId;
                                        
                                        $resVars[$c] = $newVar_id;

                                    #Almacenamiento de los cambios
                                        $formatedVars=mysqli_real_escape_string($alienBD, json_encode($variables));
                                        mysqli_query($alienBD, "UPDATE productos SET variables='$formatedVars' WHERE prid='$rid'"); 
                                }
                            }

                        #SE TRANSFORMAN LOS IDS RESULTANTES EN FORMATO ALMACENABLE
                            $f=0; $totalVars = count($resVars); $selectedVars = null;
                            foreach ($resVars as $k => $idVar){
                                if ($idVar != null) {
                                    if ($f > 1 OR $f < $totalVars){ $sep=";"; } else{ $sep=null; } $f++;
                                    $selectedVars .= $idVar . $sep;
                                }
                            }

                        #CREACIÓN DEL BLOQUE
                            $block = null;
                            if ($selectedVars != null){
                                if (empty($bloques)){ $lastBlock=0; } else{ $lastBlock = array_key_last($bloques); }
                                $newBlock_id = $lastBlock+1;
                                $bloques[$newBlock_id]["vars"] = $selectedVars;
                                $bloques[$newBlock_id]["estado"] = 0;
                                $bloques[$newBlock_id]["fc"] = $fecha_actual;

                                $formatingBlocks=mysqli_real_escape_string($alienBD, json_encode($bloques));
                                mysqli_query($alienBD, "UPDATE productos SET blocks='$formatingBlocks' WHERE prid='$rid'");

                                $block = $newBlock_id;
                            }

                        #CREACIÓN DEL INVENTARIO Y PASO SIGUIENTE
                            if ($block != null) {
                                mysqli_query($alienBD, "INSERT INTO pr_inventory (pid, bloque, acc_owner, fecha_ingreso, last_act, estado_pub) VALUES ('$rid', '$block', '$thisAccId', '$fecha_actual', '$fecha_actual', '0')");
                                $invId = mysqli_insert_id($alienBD);

                                $nextStep = 4;
                            } else{ $nextStep = null; }

                        #Sella el producto CON variables
                            mysqli_query($alienBD, "UPDATE productos SET seal_status=1, seal_type=1 WHERE prid='$rid'");


                    } elseif ($chkSeal['seal_status'] == 1 && $chkSeal['seal_type'] == 1){ //MODO SELECCIÓN DE COMBINACIÓN
                        $block = null; // ESTE PUNTO PUEDE SER "VULNERADO" SI SE DESACTIVA UN CHECKBOX PADRE; PARA PALIARLO, SI SE DETECTA A ALGUIEN QUE LO HAGA, PUEDE SIGNIFICAR EL BLOQUEO DE SU ACCESO A LA PLATAFORMA //

                        #1.- Transforma la selección en el código de almacenamiento de variables para realizar comparación manual (php NO MYSQL)
                            $selectedVars = null; $totalEncs = count($varEnc); $f=0;
                            foreach ($varEnc as $fatherId => $true) {
                                if (!empty($varOpt[$fatherId]) OR !empty($varOptCust[$fatherId])){
                                    if ($f > 1 OR $f < $totalEncs){ $sep=";"; } else{ $sep=null; } $f++;

                                    if (!empty(trim($varOptCust[$fatherId]))){ //crea la nueva variable hija (si puso algo ahí)
                                        $lastVar = array_key_last($supVars); $newVar_id=$lastVar+1;
                                        $supVars[$newVar_id]['var'] = trim($varOptCust[$fatherId]);
                                        $supVars[$newVar_id]['jer'] = 1; $varUpdate=true;
                                        $supVars[$newVar_id]['dad'] = $fatherId;

                                        $selectedVars .= $newVar_id . $sep;
                                    } else{ //sino le hace caso a la selección
                                        $selectedVars .= $varOpt[$fatherId] . $sep;
                                    }
                                } else{
                                    $nextStep == null;
                                    break;
                                }
                            }

                        #2.- Compara los bloques existentes con lo enviado
                            $gotIt=false; if (!empty($bloques)){ //print_r($bloques);
                                foreach ($bloques as $blockKey => $blockInf) {
                                    if ($blockInf['vars'] == $selectedVars) {
                                        $block = $blockKey; //
                                        $gotIt = true; break;
                                    }
                                }
                            }

                        #3.- Si no existe, se crea el bloque con la combinación (y actualiza el array de variables si se agregó algúna)
                            if ($gotIt == false && $selectedVars != null) {
                                $lastBlock=array_key_last($bloques); $newBlock_id = $lastBlock+1;
                                $bloques[$newBlock_id]["vars"] = $selectedVars;
                                $bloques[$newBlock_id]["estado"] = 0;
                                $bloques[$newBlock_id]["fc"] = $fecha_actual;

                                $formatingBlocks=mysqli_real_escape_string($alienBD, json_encode($bloques));
                                if (isset($varUpdate)){
                                    $formatVars=mysqli_real_escape_string($alienBD,json_encode($supVars));
                                    $sentenciaUpdate=", variables='$formatVars'";
                                } else{ $sentenciaUpdate=""; }

                                mysqli_query($alienBD, "UPDATE productos SET blocks='$formatingBlocks'$sentenciaUpdate WHERE prid='$rid'");

                                $block = $newBlock_id;
                            } else{
                                $nextStep = null; //sino manda a nulo porque se supone que no existían bloques
                            }

                        #4.- Creación del invId y derivación al paso siguiente
                            if ($block != null) {
                                mysqli_query($alienBD, "INSERT INTO pr_inventory (pid, bloque, acc_owner, fecha_ingreso, last_act, estado_pub) VALUES ('$rid', '$block', '$thisAccId', '$fecha_actual', '$fecha_actual', '0')");
                                $invId = mysqli_insert_id($alienBD);

                                $nextStep = 4;
                            } else{ $nextStep = null; }
                    }

                    #RESUELVE CÓDIGOS DE BARRA QUE QUEDARON EN EL LIMBO (SI HAY)
                        if ($limbo == true){
                            $chkLimbo = mysqli_query($alienBD, "SELECT reg_id, usr_registrador FROM pr_barcodes WHERE temp_id='$draft'");
                            while ($ntLimbo = mysqli_fetch_assoc($chkLimbo)){
                                if ($ntLimbo['usr_registrador'] == $thisAccId){
                                    $thisReg = $ntLimbo['reg_id'];
                                    mysqli_query($alienBD, "UPDATE pr_barcodes SET block_id='$block', temp_id='0' WHERE reg_id='$thisReg'");
                                }
                            }
                        }
                } elseif ($now == 11 && !empty($invId)){ //ORDENADOS EN ORDEN DE APARICIÓN
                    $invId=mysqli_real_escape_string($alienBD,htmlspecialchars($invId));
                    $get=mysqli_query($alienBD, "SELECT price_type, fotos FROM pr_inventory WHERE inventor_id='$invId'");
                    $inv=mysqli_fetch_assoc($get);

                    $dir=$_POST['address']; $address=0; $adr_cache=0;
                    if ($dir != '0' && $dir != '-1'){ //si no es "a pedido" (0) o "no almacenable" (-1)
                        if ($address=decode($dir)){
                            $address=mysqli_real_escape_string($alienBD, htmlspecialchars($address));
                            $adr_cache=getAddressZone($address);
                        }
                    } elseif ($dir == '-1'){ $address=-1; }

                    #################################
                    if ($address != '-1'){ //no pueden haber medios de entrega si no es almacenable
                        $ship=array();
                        if ($_POST['peso_unit'] == 1){ //en gramos. PASAR A KILOS (estándar de cálculo)
                            $ship[-1]['peso'] = ($_POST['peso_num'] / 1000);
                        } else{ $ship[-1]['peso']=$_POST['peso_num']; }
                        $ship[-1]['largo']=$_POST['largo']; $ship[-1]['ancho']=$_POST['ancho'];
                        $ship[-1]['alto']=$_POST['alto'];

                        if (isset($mainCf[0])){ $ship[0]=true; } //retiro en tienda
                        if (isset($mainCf[2])){ $ship[2]=true; } //a acordar
                        if (isset($mainCf[1])){ //despacho a domicilio
                            $ship[1]['cf']=true;

                            if (!empty($_POST['ff'])){ //medios de envío habilitados
                                $a=0; foreach ($_POST['ff'] as $key => $value){
                                    if ($key == 1){ //SI SELECCIONÓ MEDIOS DE ENVIO DEL VENDEDOR
                                        if ($value['m'] == true){ $b=0; //ESPECIFICAR CUÁLES
                                            foreach ($_POST['ff'][1] as $key => $value){
                                                if ($key != "m"){
                                                    if ($value != "full"){ $value=decode($value); }
                                                    $ship[1]['smWays'][$b]=$value;

                                                    if ($value == "full"){ break; }
                                                    $b++;
                                                }
                                            }

                                            if ($b > 0){ $data="sm"; } else{ $data=null; }
                                        }
                                    } else{
                                        if ($key == 0){ $data="ws"; } //walk shipping
                                        elseif ($key == 2){ $data="tps"; } //3rd party s.
                                        elseif ($key == 3){ $data="wd"; } //walk delivery
                                    }

                                    if ($data != null){ $ship[1]['w'][$a]=$data; $a++; }
                                }
                            } else{ $ship[1]['w'][0]="ws"; } //si no seleccionó medios de envío, por defecto se automarca walk shipping
                        }

                        $shipConfs=mysqli_real_escape_string($alienBD, json_encode($ship));
                        if ($chkSeal['storability'] == 0){ mysqli_query($alienBD, "UPDATE productos SET storability='1' WHERE prid='$rid'"); }
                    } else{ $shipConfs=null;
                        if ($chkSeal['storability'] == 0){ mysqli_query($alienBD, "UPDATE productos SET storability='-1' WHERE prid='$rid'"); }
                    }
                    ################################

                    $tp_stock=mysqli_real_escape_string($alienBD,htmlspecialchars($_POST['tipo_stock']));
                    if ($tp_stock == '0'){ //stock limitado
                        $stock=mysqli_real_escape_string($alienBD,htmlspecialchars($_POST['stock']));

                        if ($_POST['unity'] == '0'){ $unitName=htmlspecialchars(trim($_POST['new_unity']));
                            $stockCust = mysqli_real_escape_string($alienBD, $unitName);
                            mysqli_query($alienBD, "INSERT INTO pr_stock_units (etiqueta, owner, creado_el) VALUES ('$stockCust', '$thisAccId', '$fecha_actual')");
                            $s_unit = mysqli_insert_id($alienBD);
                        } else{
                            $unity=$_POST['unity'];
                            $s_unit=mysqli_real_escape_string($alienBD,htmlspecialchars(decode($unity)));
                        }
                    } else{ $stock=0; $s_unit=0; }


                    $disp=mysqli_real_escape_string($alienBD,htmlspecialchars($_POST['disponibilidad']));
                    $l_date=null; $nxtrp=null;
                    if ($_POST['disponibilidad'] == '1' && dateCheck($_POST['disp_a_date'])){ //preventa
                        $l_date=mysqli_real_escape_string($alienBD, date("Y-m-d H:i:s", strtotime($_POST['disp_a_date'])));
                    }
                    if ($_POST['prox_rep_list'] == '1'){
                        $nxtrp[0]=htmlspecialchars($_POST['prox_rep_list']);
                        $nxtrp=mysqli_real_escape_string($alienBD, json_encode($nxtrp));
                    } elseif ($_POST['prox_rep_list'] == '2' && dateCheck($_POST['prox_rep'])){
                        $nxtrp[0]=htmlspecialchars($_POST['prox_rep_list']); $nxtrp[1]=$_POST['prox_rep'];
                        $nxtrp=mysqli_real_escape_string($alienBD, json_encode($nxtrp));
                    } else{ $nxtrp=null; }


                    if (!empty($_FILES['imagenes']) OR !empty($_FILES['oldimagenes'])) {
                        $oldImgs=json_decode($inv['fotos'], true, 512, JSON_BIGINT_AS_STRING);
                        if (!empty($_FILES['imagenes'])){ $newFotos=upFotos($_FILES['imagenes'], $oldImgs); }
                        $newFotos=mysqli_real_escape_string($alienBD, json_encode($newFotos));
                    } else{ $newFotos=null; }


                    $facturable=mysqli_real_escape_string($alienBD, htmlspecialchars($_POST['dteStat']));


                    if ($inv['price_type'] == 0){
                        $price=mysqli_real_escape_string($alienBD, htmlspecialchars(moneyFormat($_POST['precio'], 0)));

                        if (!empty($_POST['desc']) OR !empty($_POST['olddesc'])){
                            function arrayDsctos($newDsctos){
                                if (!empty($newDsctos)){ $c=array_key_last($newDsctos); } else{
                                    $c=0; $newDsctos=array();
                                }
                                foreach ($_POST['desc'] as $x => $array){
                                    #PROGRAMACIÓN DEL DESCUENTO (FECHAS)
                                        if (!empty($array['dateFrom']) && dateCheck($array['dateFrom'])){
                                            $newDsctos[$c]['r1']=$array['dateFrom'];
                                        }
                                        if (!empty($array['dateTo']) && dateCheck($array['dateTo'])){
                                            $newDsctos[$c]['r2']=$array['dateTo'];
                                        }

                                    #BASE
                                        $newDsctos[$c]['v']=moneyFormat($array['precio'], 0); //val del dscto
                                        $newDsctos[$c]['tp']=$array['type'];
                                        if (isset($array['operador'])){ $newDsctos[$c]['c']=$array['operador']; }

                                    #CONFIGURACIONES PARTICULARES
                                        if (isset($array['criterio1'])){
                                            $newDsctos[$c]['ct']=$array['criterio1'];
                                        }
                                        if (isset($array['criterio2'])){
                                            $newDsctos[$c]['cr']=$array['criterio2'];
                                        }

                                    $c++;
                                } return $newDsctos;
                            }

                            if (!empty($_POST['desc'])){ $newDsctos=arrayDsctos(null); }
                            if (!empty($_POST['olddesc'])){ $newDsctos=arrayDsctos($newDsctos); }

                            $newDsctos=mysqli_real_escape_string($alienBD, json_encode($newDsctos));
                        } else{ $newDsctos=null; }
                    } else{ $price=0; $newDsctos=null; }


                    $msgSeller=mysqli_real_escape_string($alienBD,trim(htmlspecialchars($_POST['nota'])));

                    if (@$updateMe[1223] == true){ $stp=10000; } else{ $stp=999; } //10000 es actualización \ 999 es nueva oferta
                    if (mysqli_query($alienBD, "UPDATE pr_inventory SET precio='$price', discounts='$newDsctos', stock='$stock', stock_unity='$s_unit', stock_type='$tp_stock', disp='$disp', launch_date='$l_date', next_rep='$nxtrp', fotos='$newFotos', msg_seller='$msgSeller', facturable='$facturable', shipping_configs='$shipConfs', address_id='$address', adr_zone_cache='$adr_cache', last_act='$fecha_actual', estado_pub='1' WHERE inventor_id='$invId'")){ //si el estado_pub es 0, deshabilitamos la oferta
                        if ($stp == 999) { //la oferta está recién activandose, por lo que se apila al caché
                            mysqli_query($alienBD, "UPDATE productos SET offers_cache=offers_cache+1 WHERE prid='$rid'");
                        }
                        
                        $nextStep = $stp;
                    } else{ $nextStep=-12; }
                }

            if (isset($nextStep)){ $step = $nextStep; } else{ $step = -12; }
            $draft = encode($draft);

        } elseif ($process == "initNewBlock") {
            $step = 1;
        } else{ $step = null; }

        if (isset($updateMe[1223]) && !empty($invId) && $process == "update"){ $step=11; }
    } else{
        $step = null;
    }

//Interfaz
if (!isset($block)){ $block=null; } if (!isset($draft)){ $draft=null; } if (!isset($invId)){ $invId=null; }


if ($step == null OR $step == 999 OR $step == 10000 OR $step == -12 OR $step == 9 OR $step == 10 OR $step == 11 OR $step == 12){ $lg=8; } else{ $lg=4; }
if (isset($block) && !empty($block)){ $blockCad='&block='.encode($block); } else{ $blockCad='&block='; }
if (isset($invId) && !empty($invId)){ $invIdCad='&invId='.encode($invId); } else{ $invIdCad='&invId='; }
echo'<div class="large-'.$lg.' small-12"> <div class="box-process marg-0"> <form action="?actMode='.urlencode(base64_encode($actMode)).'&draft='.urlencode($draft).'&rid='.encode($rid).'&process='.urlencode(base64_encode("active")).$blockCad.$invIdCad.'&'.$bedge_cadena.'" method="post">';

if ($step == null){
    if (isset($updateMe[1223])){
        $h3='¡Genial!, vamos a configurar ofertas...';
        $h5='Tus ofertas se encuentran en el lado izquierdo (<img src="'.$assetsLink.'images/chevron-left-white.svg" style="height:20px; margin-top:-3px;">) de la página.<br>Has clic en la que desees editar y modifica los datos que desees.<br><br>

        Si lo deseas, <b>también puedes agregar otra oferta oprimiendo el siguiente botón</b>:';
    } else{
        $h3='¡Ya casi terminas!';
        $h5='Cuando estés preparado, presiona el botón:';
    }
    //
    //
    echo'<div style="padding: 15px;"><h3 style="line-height: 33px; font-weight: bold;">'.$h3.'</h3>
    <h5>'.$h5.'<br><br>
        <center><a href="?actMode='.urlencode(base64_encode($actMode)).'&draft='.urlencode($draft).'&rid='.encode($rid).'&process='.urlencode(base64_encode("initNewBlock")).'&'.$bedge_cadena.'" class="button secondary marg-0" style="font-size: 1.13em; margin-top: 9px !important; padding: 12px 41px; border-radius: 30px;">Agregar Oferta</a></center><!--<br>-->

        <!--Si no estás familiarizado con publicar productos en Walk Technology, te sugerimos ver un breve video que hemos preparado para ti:<br>
        <center><a href="https://www.youtube.com" target="blank_" class="button secondary marg-0" style="font-size: 1.11em; margin-top: 9px !important; padding: 12px;">Ver video</a></center>--></h5></div>';
    $btnActive = false;
} elseif ($step == 999){
    echo'<div style="padding: 15px;"><h3 style="line-height: 33px;">¡Excelente 😄✅!</h3>
    <h5>Tu oferta ya está lista para comenzar a vender.<br><br>
    Si no necesitas agregar o modificar más ofertas, <b>pulsa el botón "Finalizar" que está más arriba</b>.<br><br>
    De lo contario...</h5><center><a href="?actMode='.urlencode(base64_encode($actMode)).'&draft='.urlencode($draft).'&rid='.encode($rid).'&process='.urlencode(base64_encode("initNewBlock")).'&'.$bedge_cadena.'" class="button secondary marg-0" style="font-size: 1.13em;padding: 12px;font-family: Titillium-Bold;border-radius: 30px;">AGREGAR OTRA OFERTA</a></center>
    </div>';
    $btnActive = false;
} elseif ($step == 10000){
    echo'<div style="padding: 15px;"><h3 style="line-height: 33px;">¡Listo ✅!</h3>
    <h5>Los cambios han sido guardados<br><br>
    Ya puedes salir de la página...</h5><br><center><a href="?actMode='.urlencode(base64_encode($actMode)).'&draft='.urlencode($draft).'&rid='.encode($rid).'&process='.urlencode(base64_encode("initNewBlock")).'&'.$bedge_cadena.'" class="button secondary marg-0" style="font-size: 1.13em; margin-top: 9px !important; padding: 12px;">Agregar otra Oferta</a></center>
    </div>';
    $btnActive = false;
} elseif ($step == -12){
    echo'<div style="padding: 15px;"><h3 style="line-height: 33px;">Ups... 😖</h3>
    <h5>Ha ocurrido un error<br><br>
    Intenta retroceder la página.
    </h5><br>
    <center><a onclick="window.history.back();" class="button secondary marg-0" style="font-size: 1.13em; margin-top: 9px !important; padding: 12px;">Volver e intentarlo nuevamente</a></center>
    </div>';
    $btnActive = false;
} elseif ($step == 1) { //PREGUNTA POR CÓDIGO DE BARRAS
    echo'<div class="bp-title">¿El producto tiene código/s de barra?</div>
        <div class="bp-intertitle">
            <!--Si el producto tiene variables,-->Los códigos de barras nos permitirán identificar automáticamente los detalles del producto si ya está ingresado en nuestros sistemas.
        </div>
        <div class="bp-cont">
            <div class="grid-x grid-padding-x">
                <div class="small-12"><center>
                    <div class="bp-overflow" style="height: 81px !important;">
                        <input type="radio" id="fstAskCDB0" name="ask" value="1" required>
                        <label style="font-size: 1.23em;" class="w-100p" for="fstAskCDB0">Sí</label>

                        <input type="radio" id="fstAskCDB1" name="ask" value="0" required>
                        <label style="font-size: 1.23em;" class="w-100p" for="fstAskCDB1">No</label>
                        <input type="hidden" name="now" value="1">
                    </div>
                </center></div>
            </div>
        </div>';
} elseif ($step == 2) { //ESCRIBA CÓDIGO DE BARRAS (PARA BUSCARLO)
    $getCDBs = mysqli_query($alienBD, "SELECT id, etiqueta FROM pr_barcode_types");
    echo'<div class="bp-title">Escribe el/los código/s de barras</div>
        <div class="bp-intertitle"><!--Si aparece más de uno, intenta buscar el que dice: UPC.-->Si solo hay 1 código de barras en el producto, NO cambies la opción UPC.
            <input type="button" class="button secondary bold-hover w-100p dinamic_bp-btn" id="add_CDB()" onClick="addCDB()" value="Agregar Otro Código" />
        </div>
        <input type="hidden" name="now" value="2">
        <div class="bp-cont">
            <div class="grid-x grid-padding-x">
                <div class="small-12"><center>
                    <div class="bp-overflow grid-x grid-padding-x" id="basCDB">
                        <div class="w-100p">
                            <div class="small-4">
                                <select name="codeType[0]" class="marg-0">'; $opts=null;
                                    while ($cdbType = mysqli_fetch_assoc($getCDBs)){
                                        $opts.='<option value="'.$cdbType['id'].'">'.$cdbType['etiqueta'].'</option>';
                                    } echo $opts . '
                                </select>
                            </div>
                            <div class="small-8">
                                <input type="text" name="codeNum[0]" placeholder="Escribe aquí">
                            </div>
                        </div>
                    </div>
                </center></div>
            </div>
        </div>'; ?>
        <script>
            a = 0; b = 0;
            function addCDB(){
                a++;
                var div = document.createElement('div');
                div.setAttribute('class', 'w-100p');
                div.innerHTML = '<div class="small-4"><select name="codeType['+a+']" class="marg-0"><?=$opts?></select></div><div class="small-8"><input type="text" name="codeNum['+a+']" placeholder="Escribe aquí"></div><hr>';
                document.getElementById('basCDB').appendChild(div);document.getElementById('basCDB').appendChild(div);
            }
        </script><?php
} elseif ($step == 3) { //PREGUNTA SI TIENE VARIABLES
    echo'<div class="bp-title">¿El producto tiene variables?</div>
        <div class="bp-intertitle">Por ejemplo, si vendes agua, las variables podrían ser el tamaño (ej.: 1 litro) y la temperatura (ej.: fría).<br><b><u>IMPORTANTE:</u></b> <!--Si seleccionas que NO tiene variables,-->Una vez que confirmes este dato <b>NO PODRÁS MODIFICARLO EN EL FUTURO</b></div>
        <input type="hidden" name="now" value="3">
        <input type="hidden" name="limbo" value="'.$actLimbo.'">
        <div class="bp-cont">
            <div class="grid-x grid-padding-x">
                <div class="small-12"><center>
                    <div class="bp-overflow" style="height: 81px !important;">
                        <input type="radio" id="varAsking0" name="ask" value="1">
                        <label style="font-size: 1.23em;" class="w-100p" for="varAsking0">Sí</label>

                        <input type="radio" id="varAsking1" name="ask" value="0">
                        <label style="font-size: 1.23em;" class="w-100p" for="varAsking1">No</label>
                    </div>
                </center></div>
            </div>
        </div>';
} elseif ($step == 4) { //ESTADO DEL PRODUCTO
    echo'<div class="bp-title">Estado del Producto</div>
        <input type="hidden" name="now" value="4">
        <div class="bp-cont">
            <div class="grid-x grid-padding-x">
                <div class="small-12"><center>
                    <div class="bp-overflow">';
                        $getEstados = mysqli_query($alienBD, "SELECT r_id, etiqueta FROM pr_estados");
                        while ($inf = mysqli_fetch_assoc($getEstados)) {
                            echo'<input type="radio" id="locitem'.$inf['r_id'].'" name="estado" value="'.$inf['r_id'].'" required>
                            <label style="font-size: 1.23em;" class="w-100p" for="locitem'.$inf['r_id'].'">'.$inf['etiqueta'].'</label>';
                        } echo'
                        <input type="radio" id="locitem0" name="estado" value="0" required checked>
                        <label style="font-size: 1.23em;" class="w-100p" for="locitem0"><input type="text" placeholder="Otro..." name="custEstado" class="marg-0"></label>
                    </div>
                </center></div>
            </div>
        </div>';
} elseif ($step == 5) { //CÓMO ES EL PRECIO DEL PRODUCTO (DESPUÉS MANDA AL 11 PARA FINALIZAR INVENTARIO)
    echo'<div class="bp-title">¿Cómo es el precio del producto?</div>
        <div class="bp-intertitle">Si ya tienes el precio, selecciona FIJO.<br><!--Si el precio es muy volátil y requiere que lo cotices cada vez que alguien está interesado, selecciona una de las otras 2 opciones.--></div>
        <input type="hidden" name="now" value="5">
        <div class="bp-cont">
            <div class="grid-x grid-padding-x">
                <div class="small-12"><center>
                    <div class="bp-overflow">
                        <input type="radio" id="prt0" name="priceType" value="0" required>
                        <label style="font-size: 1.23em;" class="w-100p" for="prt0">Fijo</label>

                        <input type="radio" id="prt1" name="priceType" value="1" required>
                        <label style="font-size: 1.23em;" class="w-100p" for="prt1">Requiere Cotización</label>

                        <input type="radio" id="prt2" name="priceType" value="2" required>
                        <label style="font-size: 1.23em;" class="w-100p" for="prt2">A convenir</label>
                    </div>
                </center></div>
            </div>
        </div>';
} elseif ($step == 6) { //PREGUNTA POR TIPO DE STOCK
    echo'<div class="bp-title">¿Este producto cuenta con stock limitado?</div>
    <input type="hidden" name="now" value="6">
        <div class="bp-cont">
            <div class="grid-x grid-padding-x">
                <div class="small-12"><center>
                    <div class="bp-overflow" style="height: 81px !important;">
                        <input type="radio" id="stockType0" name="ask" value="1" required>
                        <label style="font-size: 1.23em;" class="w-100p" for="stockType0">Sí</label>

                        <input type="radio" id="stockType1" name="ask" value="0" required>
                        <label style="font-size: 1.23em;" class="w-100p" for="stockType1">No</label>
                    </div>
                </center></div>
            </div>
        </div>';
} elseif ($step == 7) { //PREGUNTA SI STOCK ES ALMACENABLE
    echo'<div class="bp-title">¿Este producto es almacenable <em>(ej.: en una bodega)</em>?</div>
    <input type="hidden" name="now" value="7">
        <div class="bp-cont">
            <div class="grid-x grid-padding-x">
                <div class="small-12"><center>
                    <div class="bp-overflow" style="height: 81px !important;">
                        <input type="radio" id="stockTalk0" name="ask" value="1">
                        <label style="font-size: 1.23em;" class="w-100p" for="stockTalk0">Sí</label>

                        <input type="radio" id="stockTalk1" name="ask" value="0">
                        <label style="font-size: 1.23em;" class="w-100p" for="stockTalk1">No</label>
                    </div>
                </center></div>
            </div>
        </div>';
} elseif ($step == 8) { //INDICAR STOCK (PARA BLOQUES NO ALMACENABLES)
    //$finishBtn = true; $thisAccId = accId_BP($bus, $bridge);
    echo'<div class="bp-title">Especifícanos el stock que hay disponible ahora mismo</div>
    <input type="hidden" name="now" value="8">
        <div class="bp-cont">
            <div class="grid-x grid-padding-x">
                <div class="small-12"><center>
                    <input type="number" name="stockValue" placeholder="Escribe aquí el stock" value="1" style="width: 90%; margin: 0;" required>
                    <div class="bp-overflow">';
                        $get = mysqli_query($alienBD, "SELECT r_id, etiqueta FROM pr_stock_units WHERE owner='0'");
                        $getOwn = mysqli_query($alienBD, "SELECT r_id, etiqueta FROM pr_stock_units WHERE owner='$thisAccId'");
                        while ($estado = mysqli_fetch_assoc($get)){
                            echo'<input type="radio" id="stockUnit'.$estado['r_id'].'" name="stockUn" value="'.$estado['r_id'].'" required>
                            <label style="font-size: 1.23em;" class="w-100p" for="stockUnit'.$estado['r_id'].'">'.$estado['etiqueta'].'</label>';
                        } while ($estado = mysqli_fetch_assoc($getOwn)){
                            echo'<input type="radio" id="stockUnit'.$estado['r_id'].'" name="stockUn" value="'.$estado['r_id'].'" required>
                            <label style="font-size: 1.23em;" class="w-100p" for="stockUnit'.$estado['r_id'].'">'.$estado['etiqueta'].'</label>';
                        } echo'
                        <input type="radio" id="stockUnit0" name="stockUn" value="0" required>
                        <label style="font-size: 1.23em;" class="w-100p" for="stockUnit0">
                            <input type="text" name="stockCust" placeholder="Otro..." class="marg-0">
                        </label>
                    </div>
                </center></div>
            </div>
        </div>';
} elseif ($step == 9) { //XL: A QUÉ PRECIO LO VENDE
    echo'<div class="bp-title">¿A qué precio lo vendes?</div>
        <div class="bp-intertitle">Recuerda que por cada transacción completada a través de la plataforma se realizará el descuento automático de nuestra comisión. <a href="/pages/comisiones/" class="white-font wf-hover bold-hover cursiva" target="_blank">[Más información]</a></div>
        <input type="hidden" name="now" value="9">
        <div class="bp-cont">
            <div class="grid-x grid-padding-x">
                <div class="small-12"><center>
                    <div class="bp-overflow grid-x grid-padding-x" style="height: 100% !important;">
                        <div class="large-8 medium-6 small-12 cell">
                            <input type="text" name="precio" placeholder="Ej.: 15.000" required>
                        </div>
                        <div class="large-4 medium-6 small-12">
                            <select name="divisa">
                                <option value="0">Pesos</option>
                                <!--<option value="1">Dólares</option>-->
                            </select>
                        </div>
                    </div>
                </center></div>
            </div>
        </div>';
} elseif ($step == 12) { //XL: CONFIRMACIÓN DEL PRECIO INGRESADO
    echo'<div class="bp-title">Confirma que el precio es correcto</div>
        <div class="bp-intertitle">Recuerda que la coma (,) se usa para decimales. <b>(Para montos en pesos chilenos: los decimales se redondean)</b>.</div>
        <input type="hidden" name="now" value="12">
        <div class="bp-cont">
            <div class="grid-x grid-padding-x">
                <div class="small-12"><center>
                    <div class="bp-overflow" style="height: 100% !important;">
                        <h4><b>$'.$precioFormat.'</b></h4>
                        <b>Si el monto es correcto, pulsa siguiente</b>; de lo contrario, vuelve a la página anterior.
                    </div>
                </center></div>
            </div>
        </div>';
} elseif ($step == 10 && isset($rid) && !empty($rid)) { //XL: VARIABLES
    //block y rid desinfectados anteriormente

    if (isset($block) && !empty($block)){ //viene con selección automática (Seguramente del 2) => MODO PASARELA


        #BUSCA Y COMPILA LAS VARIABLES DE BLOQUE (pasado por GET)
            foreach ($bloques as $blockId => $blockData){
                if (!empty($blockData['vars'])){ $varsGot=null;
                    $variabs = explode(";", $blockData['vars']);
                    foreach ($variabs as $varId) {
                        if (!empty($varId)){
                            $varsGot .= '<div class="grid-x grid-padding-x">';

                            if ($supVars[$varId]['jer'] == 1 AND $supVars[$varId]['dad'] > 0){
                                $myFatherId = $supVars[$varId]['dad'];
                                $varsGot .= '<div class="large-6 small-12 cell bold">'.$supVars[$myFatherId]['var'].':</div>';
                            } else{
                                $varsGot .= '<div class="large-6 small-12 cell bold cursiva">--- (Error)</div>';
                            }

                            $varsGot .= '<div class="large-6 small-12 cell cursiva">'.$supVars[$varId]['var'].'</div></div>';
                        }
                    }
                }
            }

        #INDICA QUE ES INAMOVIBLE (ESTO ES LO QUE TENEMOS SEGÚN UNO DE LOS CÓDIGOS INGRESADOS)
            $intertitle = "Los codigos que ingresaste corresponden a esta combinación de variables. Si esto no coincide con tu producto, por favor <a href='/contacto/' target='blank_' class='white-font wf-hover'>contáctanos</a>.";
            $callAct = "Confirma"; $btn = false; $contenido = $varsGot;


    } elseif ($chkSeal['seal_status'] == 0){ //MODO CREACIÓN DE VARIABLES


        #NO HAY VARIABLES, POR LO QUE SOLAMENTE APARECE LA OPCIÓN "AGREGAR VARIABLE"
            $intertitle = 'Selecciona y/o agrega la combinación de variables que corresponda a la oferta que estás ingresando.';
            $callAct = "Agrega"; $btn = true;

        #AJUSTES PARA LA UI
            $contenido='<div class="grid-x grid-padding-x">
                            <div class="small-12 cell" id="vars">
                            </div>
                        </div>';


    } elseif ($chkSeal['seal_status'] == 1 && $chkSeal['seal_type'] == 1){ //MODO SELECCIÓN DE COMBINACIÓN
        //No tiene bloques ni inventario seleccionado, por lo que solamente debe buscar los bloques (combinaciones) disponibles para este producto
        $contenido = null;

        #OBTIENE TODAS LAS OPCIONES (ETIQUETAS Y VARIABLES) DISPONIBLES PARA EL PRODUCTO
            foreach ($variables as $encId => $array){
                if ($variables[$encId]['jer'] == 0){ //jerarquía 0=encabezados
                    $encName[$encId] = $variables[$encId]['var'];
                    $opciones[$encId] = null;

                    //Búsqueda de los hijos de la etiqueta
                    foreach ($variables as $optId => $array){
                        //echo $variables[$optId]['jer']." - ".$variables[$optId]['dad'].":$encId<br><br>";
                        if ($variables[$optId]['jer'] == 1 && $variables[$optId]['dad'] == $encId){
                            $optName = $variables[$optId]['var'];

                            if (!isset($opciones[$encId])){
                                $opciones[$encId] = '<input type="radio" name="varOpt['.$encId.']" id="var'.$encId.'['.$optId.']" value="'.$optId.'" required>
                                <label class="w-100p" for="var'.$encId.'['.$optId.']">'.$optName.'</label>';
                            } else{
                                $opciones[$encId] .= '<input type="radio" name="varOpt['.$encId.']" id="var'.$encId.'['.$optId.']" value="'.$optId.'" required>
                                <label class="w-100p" for="var'.$encId.'['.$optId.']">'.$optName.'</label>';
                            }
                        }
                    }

                    //Contenido
                    $contenido .= '<div class="acordeon usecheckbox">
                    <input type="checkbox" name="varEnc['.$encId.']" id="psr'.$encId.'" value="1" checked required>
                    <label for="psr'.$encId.'" class="acordeon-titulo">'.$encName[$encId].'</label>

                        <div class="acordeon-content white-font" style="margin-top: -3px !important; padding-left: 5px !important;">
                            ' . $opciones[$encId] . '
                            <input type="radio" name="varOpt['.$encId.']" id="var'.$encId.'[0]" value="0" required>
                            <label class="w-100p" for="var'.$encId.'[0]"><input type="text" name="varOptCust['.$encId.']" placeholder="Otro" style="display: inline-block; width: 67% !important;">
                            </label>
                        </div>
                    </div>';
                }
            }

        #QUEBRAR EJECUCIÓN SI NO SE OBTIENE RESPUESTA (DEBIERAN HABERR VARIABLES, SI ESO NO OCURRE, QUIERE DECIR QUE HUBO UN ERROR O INTERVENCIÓN EN ALGÚN MOMENTO)
            if ($contenido == null){ exit("Ha ocurrido un error interno.<br>Lo sentimos :(."); }

        #AJUSTES UI
            $intertitle = 'Agrega la combinación de variables que corresponda a la oferta que estás ingresando.<br><b><u>IMPORTANTE:</u></b> La selección que hagas para este stock <b>NO PODRÁ SER MODIFICADA EN EL FUTURO</b>, por lo que de requerir cambiarlas, deberás realizar todo el proceso nuevamente (nosotros te ayudamos 😉).';
            $callAct = "Selecciona"; $btn = false;
        //DA TAMBIÉN LA OPCIÓN DE AGREGAR UNA VARIABLE NUEVA (NO ETIQUETA) Y CREAR (OBVIAMENTE) UNA NUEVA COMBINACIÓN (SI ES QUE LA COMBINACIÓN NO HABÍA SIDO HECHA ANTES, TAMBIÉN PUEDE QUE USEN ESTE ESPACIO)

    } else{

        echo "Ha ocurrido un error interno.<br>Lo sentimos :(.";
        exit();

    }

    echo'<div class="bp-title">Variables</div>
        <div class="bp-intertitle">
            '.$intertitle.'
        </div>
        <input type="hidden" name="now" value="10">
        <input type="hidden" name="limbo" value="'.@$limbo.'">
        <div class="bp-cont">
            <div class="grid-x grid-padding-x" style="margin: 0.6px; border-bottom: solid 1px #fefaff;">
                <div class="large-7 small-12">
                    <h4>'.$callAct.' las variables</h4>
                </div>'; if ($btn == true) { echo'
                <div class="large-5 small-12 cell">
                    <input type="button" class="button secondary bold-hover w-100p dinamic_bp-btn" style="border-radius: 0 !important;" id="add_var()" onClick="addvar()" value="Agregar Variable" />
                </div>'; } echo'
            </div>

            '.$contenido.'
        </div>';
        if ($btn == true) { ?>
        <script>
            a=0;
            function addvar(){
                a++;
                var div = document.createElement('div');
                div.setAttribute('class', 'acordeon usecheckbox');
                div.innerHTML = '<input type="checkbox" name="new_vars['+a+']" id="new_psr'+a+'" value="1" checked><label for="new_psr'+a+'" class="acordeon-titulo"><input type="text" name="nvar_enc['+a+']" placeholder="ETIQUETA (Ej. Color, Litros, Gasificación, etc.)" style="display: inline-block; width: 80% !important; margin-bottom: 9px;"></label><div class="acordeon-content white-font" style="margin-top: -3px !important; padding-left: 5px !important;"><label class="w-100p" checked><input type="text" name="nvar_cont['+a+']" placeholder="Variable (Ej. Azul; 1 litro; con gas; etc.)" style="display: inline-block; width: 67% !important; margin-bottom: 9px;"></label>';
                document.getElementById('vars').appendChild(div);document.getElementById('vars').appendChild(div);
            }
        </script><?php }
} elseif ($step == 11 OR isset($updateMe[1223]) && isset($rid) && !empty($rid)) { //XL: STOCK POR UBICACIÓN
    $finishBtn = true;
    echo'<div class="bp-title">Configuración de la Oferta</div>';
    if (!isset($updateMe[1223])){ echo'
        <div class="bp-intertitle" style="font-style: normal;"><b>PARA FINALIZAR, debes indicar donde tienes ubicado el stock</b> <em>(no mostraremos la dirección, a no ser que habilites la opción "Retiro en Tienda)</em>.<br><br>
        Alternativamente, <b>puedes elegir ';
        if ($chkSeal['storability'] == 0){
            echo'entre "<u>entrega a acordar</u>"</b> <em>(si no quieres decirnos la dirección donde está almacenado)</em>, <b>o bien, "<u>no es almacenable</u>"</b> <em>(si es un producto no almacenable como una casa)</em>.</b><br><br>
            Si seleccionas que "<u>no es almacenable</u>", no podrás modificarlo ni agregar otras ofertas como almacenables.';
        } else{
            echo'"<u>entrega a acordar</u>"</b> <em>(si no quieres decirnos la dirección donde está almacenado)</em>.';
        } echo'
        
        <br><br>Especificar la dirección es útil, por ejemplo, para coordinar y determinar automáticamente los medios de entrega, gestionar el stock como inventario, segmentación geográfica, etc.</div>';
        $get=mysqli_query($alienBD, "SELECT price_type FROM pr_inventory WHERE inventor_id='$invId'");
        $inv=mysqli_fetch_assoc($get);
    } else{
        $inv=mysqli_fetch_assoc(mysqli_query($alienBD,"SELECT * FROM pr_inventory WHERE inventor_id='$invId'"));
        $disp=json_decode($inv['disp'], true, 512, JSON_BIGINT_AS_STRING);
        $disc=json_decode($inv['discounts'], true, 512, JSON_BIGINT_AS_STRING);
        $fotos=json_decode($inv['fotos'], true, 512, JSON_BIGINT_AS_STRING);
        $shipConf=json_decode($inv['shipping_configs'], true, 512, JSON_BIGINT_AS_STRING);
        $nxtRep=json_decode($inv['next_rep'], true, 512, JSON_BIGINT_AS_STRING);
    } echo'
        <input type="hidden" name="now" value="11">
        <div class="bp-cont">
            <div class="grid-x grid-padding-x" style="margin: 0.6px;">
                <div class="large-6 small-12 cell">
                    <a onclick="document.getElementById(\'addingInfo\').setAttribute(\'style\', \'display: block; font-size: 1.05em;\');" class="button primary w-100p marg-0 centr-centro-pag" style="border: 1px solid #fefaff; font-size: 1.17em;padding: 6px;font-family: Titillium-Bold; height: 51px;"><img src="'.$assetsLink.'images/plus.svg" style="height: 20px;">&nbsp;AGREGAR INVENTARIO EN OTRA DIRECCIÓN</a>
                </div>
                <div class="large-6 small-12 cell">
                    <a href="/account/dashboard/address/?'.$bedge_cadena.'" target="_blank" class="button primary w-100p marg-0 centr-centro-pag" style="border: 1px solid #fefaff; height: 100%;font-size: 1.17em;padding: 6px;font-family: Titillium-Bold;"><img src="'.$assetsLink.'images/address-book.svg" style="height: 20px;">&nbsp;REVISAR AGENDA DE DIRECCIONES</a>
                </div>
                <div class="small-12 cell" style="display: none !important;" id="addingInfo"><center>
                    Cuando termines de ingresar la información, <b>oprime el botón "Guardar" (al final abajo) para poder ingresar más ofertas.</b>
                </center></div>
            </div><br>

            <h5 class="marg-0" style="font-family: Titillium-Bold;">Dónde tienes ubicado el inventario</h5>
            <select class="w-80p marg-0" onchange="storeMagic(this)" name="address" id="address" style="/*background: transparent !important; color: greenyellow;*/ background: greenyellow;" required>
                <option value="0" selected disabled>-- Seleccionar opción --</option>';
                if ($chkSeal['storability'] == 0){ echo'<option value="-1">No es almacenable</option>'; }
                if (@$inv['address_id'] == 0){ $sel0=" selected"; $dat=null; } else{
                    if (isset($inv['address_id'])){ $dat=encode($inv['address_id']); } else{ $dat=null; }
                } echo'
                <option value="0"'.@$sel0.'>Entrega a Acordar</option>'; 
                optReload(listAddress("encoded", $bus, $bridge, null), $dat); echo'
            </select>
            <button type="button" class="green-bg" style="width: 5%;height: 39px;" onclick="syncAddress()"><img src="'.$assetsLink.'images/sync.svg" style="height: 15px;"></button>';
            if (isset($updateMe[1223])){ echo'
                <button type="button" onclick="window.location.hash=\'#sureDelete\'" class="red-bg" style="width: 5%;height: 39px;"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button>';
                $okDelete=true;
            } 

            $dispNone="display: none"; $display[0]=$dispNone; $display[1]=$dispNone; $display[2]=$dispNone;
            if (@$shipConf[0] == true){ $mainCf0="checked"; $display[0]="display: flex;"; }
            if (@$shipConf[1]['cf'] == true){ $mainCf1="checked"; $display[1]="display: flex;"; }
            if (@$shipConf[2] == true){ $mainCf2="checked"; $display[2]="display: flex;"; }

            echo'<hr>

            <div id="ffConfigs" style="margin-top: 5px;"><h5 class="marg-0" style="/*font-family: Titillium-Bold;*/">Selecciona los medios de entrega</h5>
                <input type="checkbox" id="use3" name="mainCf[0]" value="0" onclick="sellingAttr(this, 0)" '.@$mainCf0.'>
                <label style="width: 33.33%; font-size: 1.15em; line-height: 20px; padding: 10px 0;" class="mob-w-100p center" for="use3"><img src="'.$assetsLink.'images/shopping-bag.svg" style="height: 19.5px; margin-top: -3px;" title="Retiro en Tienda">&nbsp; Retiro en Tienda</label>

                <input type="checkbox" id="use2" name="mainCf[1]" value="1" onclick="sellingAttr(this, 1)" '.@$mainCf1.'>
                <label style="width: 33.33%; font-size: 1.15em; line-height: 20px; padding: 10px 0;" class="mob-w-100p center" for="use2"><img src="'.$assetsLink.'images/motorcycle.svg" style="height: 19.5px; margin-top: -3px;" title="Despacho a Domicilio">&nbsp; Despachos</label>

                <input type="checkbox" id="use1" name="mainCf[2]" value="2" onclick="sellingAttr(this, 2)" '.@$mainCf2.'>
                <label style="width: 33.33%; font-size: 1.15em; line-height: 20px; padding: 10px 0;" class="mob-w-100p center" for="use1"><img src="'.$assetsLink.'images/handshake-white.svg" style="height: 19.5px; margin-top: -3px;" title="Entrega a Acordar">&nbsp; A acordar</label>

                <div class="grid-x" style="margin-top: 9px;">
                    <div class="large-6 small-12 cell" id="whConfig" style="'.@$display[0].'">
                        <fieldset style="border: 2px solid #fefaff; margin-bottom: 15px;">
                            <legend><h5 class="marg-0 bold"> &nbsp;<img src="'.$assetsLink.'images/shopping-bag.svg" style="height: 19.5px; margin-top:-3px;" title="Retiro en Tienda"> &nbsp;Retiro en Tienda&nbsp;</h5></legend>

                            Tus clientes podrán solicitar retiro en tienda para esta oferta de acuerdo a los parámetros configurados para la dirección seleccionada.
                        </fieldset>
                    </div>
                    <div class="large-6 small-12 cell usecheckbox" id="dispConfig" style="'.@$display[1].'">
                        <fieldset style="border: 2px solid #fefaff; margin-bottom: 15px;">
                        <legend><h5 class="marg-0 bold"> &nbsp;<img src="'.$assetsLink.'images/motorcycle.svg" style="height: 19.5px; margin-top:-3px;" title="Despachos a Domicilio"> &nbsp;Despachos a Domicilio&nbsp;</h5></legend>

                            <b>Configura los medios de despacho:</b><a class="tipDoor" style="font-size: 0.9em !important;">
                                <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 20px;margin-top: -6px;">
                                <span class="dark-font tipContent" style="line-height: 19px;">Las tarifas, tramos, tiempos, empresas, entre otros factores, serán determinados automáticamente por el sistema.</span>
                            </a>';

                            if (@$shipConf[1]['cf'] == true){
                                foreach ($shipConf[1]['w'] as $key => $value){ //chequear todos los medios de envío seleccionados
                                    if ($value == "ws"){ $masterKey=0; } //walk shipping
                                    elseif ($value == "sm"){ $masterKey=1; } //medios de envío del vendedor
                                    elseif ($value == "tps"){ $masterKey=2; } //3rd party s.
                                    elseif ($value == "wd"){ $masterKey=3; } //walk delivery
                                    $var="dopt".$masterKey; $$var="checked";
                                }

                                if (@$dopt1 == "checked"){
                                    foreach ($shipConf[1]['smWays'] as $key => $value) {
                                        if ($value == "full"){ $smFull="checked"; } else{
                                            $var2="sm".$value; $$var2="checked";
                                        }
                                    }
                                }
                            } echo'
                            <input type="checkbox" name="ff[0]" id="sc0" value="1" '.@$dopt0.'>
                            <label class="w-100p" style="padding: 4px;" for="sc0">Walk Shipping</label>

                            <input type="checkbox" name="ff[3]" id="sc3" value="1" '.@$dopt3.'>
                            <label class="w-100p" style="padding: 4px;" for="sc3">Walk Delivery</label>';

                            $get=mysqli_query($alienBD, "SELECT sird, nname, estado FROM shipping_services WHERE acc_owner='$thisAccId' AND estado=1");
                            if (@mysqli_num_rows($get)){ echo'
                                <input type="checkbox" name="ff[1][m]" id="sc1" value="1" '.@$dopt1.'>
                                <label class="w-100p" style="padding: 4px;" for="sc1">Mis medios de entrega</label>
                                <div class="acordeon-content usecheckbox">
                                    <input type="checkbox" name="ff[1][]" id="sc-10" value="full" '.@$smFull.'>
                                    <label class="w-100p" style="padding: 4px;" for="sc-10">Seleccionar todos</label>';
                                $c=0; while ($ssv=mysqli_fetch_assoc($get)){ $c++; $me="sm".$ssv['sird']; echo'
                                    <input type="checkbox" name="ff[1][]" id="sc-1'.$c.'" value="'.encode($ssv['sird']).'" '.@$$me.'>
                                    <label class="w-100p" style="padding: 4px;" for="sc-1'.$c.'">'.$ssv['nname'].'</label>';
                                } echo'
                                </div>';
                            } echo'
                            
                            <input type="checkbox" name="ff[2]" id="sc2" value="1" '.@$dopt2.'>
                            <label class="w-100p" style="padding: 4px;" for="sc2">Otras empresas de transporte</label>
                        </fieldset>
                    </div>
                    <div class="large-6 small-12 cell" id="pickupConfig" style="'.@$display[2].'">
                        <fieldset style="border: 2px solid #fefaff; /*background: #5011a8 !important;*/">
                            <legend><h5 class="marg-0 bold"> &nbsp;<img src="'.$assetsLink.'images/handshake-white.svg" style="height: 19.5px; margin-top: -3px;" title="Entregas a Acordar"> &nbsp;Entregas a Acordar&nbsp;</h5></legend>

                            Si alguien selecciona Entrega a Acordar, deberás coordinar manualmente medios, fechas, plazos, tarifas, etc. con el comprador.<br>Debido a que pueden producirse problemas en algunas transacciones, <b>es recomendable no seleccionar esta opción <u>salvo que sea realmente necesario</u></b>.
                        </fieldset>
                    </div>
                </div>
            </div>

            <hr>
            <div class="grid-x" style="margin-top: 10px;">
                <div class="large-4 medium-6 small-12" style="padding: 0 7px;">
                    <span style="line-height: 23px;font-size: 1.13em;">Tipo de Stock</span>
                    
                    <div style="margin-top: 5px;">
                        <select name="tipo_stock" class="w-100p marg-0" onchange=\'caterpillar("tipo_stock", this)\'>';
                            $ops[0]="Limitado"; $ops[1]="Ilimitado"; $ops[2]="A pedido (nacional)";
                            $ops[3]="A pedido (internacional)";
                            optReload($ops, @$inv['stock_type']); echo'
                        </select>';
                        if (@$inv['stock_type'] == 0){ $d="flex"; } else{ $d="none"; } echo'
                        <div class="grid-x" id="contLimitedStock" style="display: '.$d.' !important;">
                            <div class="large-6 small-12">
                                <input type="number" name="stock" class="marg-0 w-100p displayBlock" placeholder="20" value="'.@$inv['stock'].'">
                            </div>
                            <div class="large-6 small-12">
                                <select class="w-100p marg-0" name="unity" onchange=\'caterpillar("unity", this)\'>';
                                    $get=mysqli_query($alienBD, "SELECT r_id, etiqueta FROM pr_stock_units WHERE owner IN (0, $thisAccId)");
                                    while ($estado = mysqli_fetch_assoc($get)){
                                        $units[$estado['r_id']]=$estado['etiqueta'];
                                    } echo optReload4Return($units, @$inv['stock_unity'], "encodedKey").'
                                    <option value="0">Otra unidad</option>
                                </select>
                            </div>
                            <div class="small-12" style="display: none !important;">
                                <input type="text" class="w-100p" name="new_unity" placeholder="Unidad" id="new_unity">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="large-4 medium-6 small-12" style="padding: 0 7px;">
                    <span style="line-height: 23px;font-size: 1.13em;">Disponibilidad&nbsp;<a class="tipDoor" style="font-size: 0.77em !important;">
                        <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 20px;margin-top: -6px;">
                        <span class="dark-font tipContent" style="line-height: 19px;">Aquí puedes específicar cuándo quieres que esta oferta esté en circulación.</span>
                    </a></span>
                    
                    <div style="margin-top: 5px;">
                        <select onchange=\'caterpillar("disponibilidad", this)\' name="disponibilidad" class="w-100p marg-0">'; $ops=null;
                            $ops[0]="Inmediata"; $ops[1]="Programada (pre-venta)"; $ops[-1]="Suspendida temporalmente";
                            if (@$inv['disp'] == 1){ $vis=""; } else{ $vis="display: none !important;"; }
                            optReload($ops, @$inv['disp']); echo'
                        </select>
                        <input type="date" id="disp_a_date" value="'.date("Y-m-d", strtotime(@$inv['launch_date'])).'" name="disp_a_date" class="displayBlock w-100p" style="'.$vis.'">
                    </div>
                </div>

                <div class="large-4 medium-6 small-12" style="padding: 0 7px;">
                    <span style="line-height: 23px;font-size: 1.13em;">Próx. Reposición <em>(opcional)</em>&nbsp;<a class="tipDoor" style="font-size: 0.77em !important;">
                        <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 20px;margin-top: -6px;">
                        <span class="dark-font tipContent" style="line-height: 19px;">Si el producto tiene alta demanda, o se encuentra agotado, a los clientes les será de mucha utilidad saber cuando llegarán más unidades.</span>
                    </a></span>
                    
                    <div style="margin-top: 5px;">
                        <select onchange=\'caterpillar("prox_rep", this)\' name="prox_rep_list" class="w-100p marg-0">'; $ops=null;
                            $ops[0]="Sin información (omitir)"; $ops[1]="En camino (sin fecha)";
                            $ops[2]="En fecha (confirmado)"; optReload($ops, $nxtRep[0]);
                            if ($nxtRep[0] == '2'){ $dp="block"; } else{ $dp="none"; } echo'
                        </select>
                        <input type="date" name="prox_rep" value="'.$nxtRep[1].'" class="w-100p" id="dat_a_date" style="display: '.$dp.' !important;">
                    </div>
                </div>
            </div>';
            if ($chkSeal['storability'] == 1 OR $chkSeal['storability'] == 0){
                echo'<hr id="myHr">';
                if (!empty(@$fotos)){
                    echo'<div class="magic-x-slider-container overflow-x-pinkStyle w-100p">';
                    foreach ($fotos as $key => $array){
                        echo'<div class="prod-upimg-frame magic-x-slider-element" id="oldi'.$key.'">
                            <img src="'.$productImg_dir.$array['img'].'">
                            <a href="../../deleteImage.php?of=product&it_id='.urlencode($_GET['rid']).'&img_id='.$key.'&return=msg&'.$bedge_cadena.'" target="_blank"><img src="'.$assetsLink.'images/trash-alt-sp.svg"></a>
                        </div>';
                    }
                    echo'</div>';
                } echo'
                <div class="grid-x" style="margin-top: 29px;" id="storableDiv">
                    <div class="large-4 medium-6 small-12" style="padding: 0 7px;">
                        <span style="line-height: 23px;font-size: 1.13em;">Fotos&nbsp;<a class="tipDoor" style="font-size: 0.77em !important;">
                            <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 20px;margin-top: -6px;">
                            <span class="dark-font tipContent" style="line-height: 19px;">Si por ejemplo vendes unidades usadas y quieres subir fotos para mostrar su estado, puedes hacerlo aquí.</span>
                        </a></span>
                        
                        <div style="margin-top: 5px; margin-bottom: 15px;" id="ups">
                            <a onClick="addUploader()" class="button primary w-100p marg-0" style="font-family: Titillium-Bold; padding: 7px 0; border-radius: 27px; font-size: 1.1em; border: 2px solid #fefa !important;"><img src="'.$assetsLink.'images/upload.svg" style="height: 21px; margin-top: -3px;"> SUBIR IMÁGENES</a>
                        </div>
                    </div>

                    <div class="large-4 medium-6 small-12" style="padding: 0 7px;">
                        <span style="line-height: 23px;font-size: 1.13em;">Medidas <em>(opcional)</em>&nbsp;<a class="tipDoor" style="font-size: 0.77em !important;">
                            <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 20px;margin-top: -6px;">
                            <span class="dark-font tipContent" style="line-height: 19px;">Indicanos aquí las dimensiones en centímetros del paquete (1 un.)</span>
                        </a></span>
                        
                        <div style="margin-top: 5px; margin-bottom: 10px;">
                            <div class="grid-x">
                                <div class="small-3"><input type="number" name="largo" value="'.@$shipConf[-1]['largo'].'" class="w-100p marg-0 displayBlock" style="border-radius: 30px" placeholder="L"></div>
                                <div class="small-1 centr-centro-pag">x</div>
                                <div class="small-3"><input type="number" name="ancho" value="'.@$shipConf[-1]['ancho'].'" class="w-100p marg-0 displayBlock" style="border-radius: 30px" placeholder="An"></div>
                                <div class="small-1 centr-centro-pag">x</div>
                                <div class="small-3"><input type="number" name="alto" value="'.@$shipConf[-1]['alto'].'" class="w-100p marg-0 displayBlock" style="border-radius: 30px" placeholder="Al"></div>
                            </div>
                        </div>
                    </div>

                    <div class="large-4 medium-6 small-12" style="padding: 0 7px;">
                        <span style="line-height: 23px;font-size: 1.13em;">Peso <em>(Opcional)</em>&nbsp;<a class="tipDoor" style="font-size: 0.77em !important;">
                            <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 20px;margin-top: -6px;">
                            <span class="dark-font tipContent" style="line-height: 19px;">Indicanos aquí el peso del paquete</span>
                        </a></span>
                        
                        <div style="margin-top: 5px;">
                            <div class="grid-x">
                                <div class="small-8">
                                    <input type="number" step="any" name="peso_num" class="marg-0 w-100p displayBlock" placeholder="7" value="'.@$shipConf[-1]['peso'].'" style="border-bottom-left-radius: 30px; border-top-left-radius: 30px;">
                                </div>
                                <div class="small-4">
                                    <select class="w-100p" name="peso_unit" style="border-bottom-right-radius: 30px; border-top-right-radius: 30px;">
                                        <option value="0">kg.</option>
                                        <option value="1">gr.</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>';
            } echo'
            <hr>
            <div class="grid-x" style="margin-top: 29px;">
                <div class="large-4 medium-6 small-12" style="padding: 0 7px;">
                    <span style="line-height: 23px;font-size: 1.13em;">Das boleta/factura&nbsp;<a class="tipDoor" style="font-size: 0.77em !important;">
                        <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 20px;margin-top: -6px;">
                        <span class="dark-font tipContent" style="line-height: 19px;">Si para esta oferta emitirás documentos tributarios (boleta o factura), marca la opción Sí o No.</span>
                    </a></span>';

                    if (@$inv['facturable'] == 0){ $dte0="checked"; }
                    if (@$inv['facturable'] == 1){ $dte1="checked"; } echo'
                    
                    <div style="margin-top: 5px;">
                        <input type="radio" id="cp1" name="dteStat" value="1" '.@$dte1.' required>
                        <label style="width: 50%; font-size: .9em;" class="mob-w-100p center" for="cp1">Sí</label>
                        <input type="radio" id="cp2" name="dteStat" value="0" '.@$dte0.' required>
                        <label style="width: 50%; font-size: .9em;" class="mob-w-100p center" for="cp2">No</label>
                    </div>
                </div>';

                if ($inv['price_type'] == 0){ echo'
                    <div class="large-4 medium-6 small-12" style="padding: 0 7px;">
                        <span style="line-height: 23px;font-size: 1.13em;">Precio Normal&nbsp;<a class="tipDoor" style="font-size: 0.77em !important;">
                            <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 20px;margin-top: -6px;">
                            <span class="dark-font tipContent" style="line-height: 19px;">Es el precio que ofreces normalmente (IVA incluido si aplica)</span>
                        </a></span>
                        
                        <div style="margin-top: 5px;">
                            <div class="grid-x">
                                <div class="small-7">
                                    <input type="text" name="precio" class="marg-0 w-100p displayBlock" placeholder="12.000" value="'.number_format(@$inv['precio'], 0, ',', '.').'" style="border-bottom-left-radius: 30px; border-top-left-radius: 30px;" required>
                                </div>
                                <div class="small-5">
                                    <select class="w-100p" style="border-bottom-right-radius: 30px; border-top-right-radius: 30px;"><!--divisa-->
                                        <option value="0">Pesos</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="large-4 medium-6 small-12" style="padding: 0 7px;">
                        <span style="line-height: 23px;font-size: 1.13em;">Descuentos&nbsp;<a class="tipDoor" style="font-size: 0.77em !important;">
                            <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 20px;margin-top: -6px;">
                            <span class="dark-font tipContent" style="line-height: 19px;">Puedes configurar ofertas y descuentos oprimiendo el siguiente botón: (son acumulables entre sí)</span>
                        </a></span>
                        
                        <div style="margin-top: 5px;">
                            <a onclick="addDscto()" class="button primary w-100p" style="font-family: Titillium-Bold;padding: 7px 0;border-radius: 27px;font-size: 1.19em;border: 2px solid #fefa !important;">AGREGAR <img src="'.$assetsLink.'images/plus.svg" style="height: 16px;margin-top: -3px;"></a>
                        </div>
                    </div>';

                    if (!empty(@$disc)){ $style=' style="margin-bottom: 15px;"'; } echo'
                    <div class="small-12 grid-x magic-x-slider-container overflow-x-pinkStyle" id="descuentosTable"'.@$style.'>';
                        if (!empty(@$disc)){
                            foreach ($disc as $id => $dat){ echo'
                                <div class="center magic-x-slider-element large-5 medium-6 small-9" style="padding: 6px;" id="amaOld'.$id.'">
                                    <button type="button" onclick=\'killDiv("amaOld'.$id.'", "descuentosTable")\' class="red-bg" style="width: 19.7%; height: 39px;"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button><select onchange="changeTypeDscto(1, '.$id.', this)" name="olddesc['.$id.'][type]" class="marg-0 bold" style="width: 80% !important;">';
                                        $dopts[0]="Descuento Plano"; $dopts[1]="Descuento por Cantidad";
                                        $dopts[2]="Lleva ... paga ..."; optReload($dopts, $dat['tp']); echo'
                                    </select>
                                    <div class="dark-bg" style="border: 1px solid #fefaff; padding: 3px 9px;">
                                        <div class="grid-x" id="oldcontent'.$id.'">';
                                            if ($dat['tp'] == 0){ echo'
                                                <div class="small-2 centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1.8em; line-height: 0;">-</div>
                                                <div class="small-5"><input name="olddesc['.$id.'][precio]" type="text" value="'.number_format($dat['v'], 0, ',', '.').'" class="marg-0 w-100p displayBlock" placeholder="3.500" style="border-bottom-left-radius: 30px; border-top-left-radius: 30px;"></div>
                                                <div class="small-3">
                                                    <select name="olddesc['.$id.'][operador]" class="marg-0 w-100p" style="border-bottom-right-radius: 30px; border-top-right-radius: 30px;">';
                                                        $dop[0]="Pesos"; $dop[1]="%";
                                                        optReload($dop, $dat['c']); echo'
                                                    </select>
                                                </div>
                                                <div class="small-2 centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1em; line-height: 0;">c/u</div>';
                                            } elseif ($dat['tp'] == 1){ echo'
                                                <div class="small-7">
                                                    <select name="olddesc['.$id.'][criterio1]" class="marg-0 w-100p" style="/*border-bottom-left-radius: 30px; border-top-left-radius: 30px;*/">';
                                                        $cr1[0]="Sobre"; $cr1[1]="Hasta"; $cr1[2]="A partir de";
                                                        optReload($cr1, $dat['ct']); echo'
                                                    </select>
                                                </div>
                                                <div class="small-5">
                                                    <input name="olddesc['.$id.'][criterio2]" type="number" step="any" value="'.$dat['cr'].'" class="marg-0 w-100p displayBlock" placeholder="Cantidad" style="/*border-bottom-right-radius: 30px; border-top-right-radius: 30px;*/">
                                                </div>
                                                <div class="small-2 centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1.8em; line-height: 0;">-</div>
                                                <div class="small-5">
                                                    <input name="olddesc['.$id.'][precio]" value="'.number_format($dat['v'], 0, ',', '.').'" type="text" class="marg-0 w-100p displayBlock" placeholder="3.500" style="border-bottom-left-radius: 30px; border-top-left-radius: 30px;">
                                                </div>
                                                <div class="small-3">
                                                    <select name="olddesc['.$id.'][operador]" class="marg-0 w-100p" style="border-bottom-right-radius: 30px; border-top-right-radius: 30px;">';
                                                        $dop[0]="Pesos"; $dop[1]="%";
                                                        optReload($dop, $dat['c']); echo'
                                                    </select>
                                                </div>
                                                <div class="small-2 centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1em; line-height: 0;">c/u</div>';
                                            } elseif ($dat['tp'] == 2){ echo'
                                                <div class="small-4 centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1.3em; line-height: 0;">Lleva</div>
                                                <div class="small-8">
                                                    <input type="text" name="olddesc['.$id.'][criterio1]" value="'.$dat['ct'].'" class="marg-0 w-100p displayBlock" placeholder="Cantidad" style="/*border-radius: 30px;*/">
                                                </div>
                                                <div class="small-4 centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1.3em; line-height: 0;">Paga</div>
                                                <div class="small-8">
                                                    <input type="text" name="olddesc['.$id.'][criterio2]" value="'.$dat['cr'].'" class="marg-0 w-100p displayBlock" placeholder="Cantidad" style="/*border-radius: 30px;*/">
                                                </div>';
                                            } echo'
                                        </div>
                                    </div>
                                    <select onchange="ProgDisplayDscto(1, '.$id.', this)" class="w-100p marg-0" style="font-size: .9em;">';
                                        if (!empty($array['dateFrom']) OR !empty($array['dateTo'])){ $r=1; }
                                        else{ $r=0; }
                                        $pdops[0]="Disponible de inmediato"; $pdops[1]="Programar descuento";
                                        optReload($pdops, $r); echo'
                                    </select>
                                    <div class="grid-x" id="oldprog'.$id.'">';
                                        if ($r == 1){ echo'
                                            <div class="small-12" style="font-size: 1.09em;">Disponible DESDE
                                                <input type="date" name="olddesc['.$id.'][dateFrom]" value="'.$dat['r1'].'" class="w-100p marg-0 displayBlock" style="border-radius: 30px;">
                                            </div>
                                            <div class="small-12" style="font-size: 1.09em;">HASTA
                                                <input type="date" name="olddesc['.$id.'][dateTo]" value="'.$dat['r2'].'" class="w-100p marg-0 displayBlock" style="border-radius: 30px;">
                                            </div>';
                                        } echo'
                                    </div>
                                </div>';
                            }
                        }
                    echo'
                    </div>'; $okJava=true; //precio fijo
                } echo'
            </div>
            <hr><div class="grid-x" style="margin-top: 10px;">
                <div class="small-12" style="padding: 0 7px;">
                    <span style="line-height: 23px;font-size: 1.13em;">Añade una nota <em>(opcional)</em>&nbsp;<a class="tipDoor" style="font-size: 0.77em !important;">
                        <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 20px;margin-top: -6px;">
                        <span class="dark-font tipContent" style="line-height: 19px;">Puedes dejar un mensaje que los clientes vean si seleccionan esta oferta.</span>
                    </a></span>
                    
                    <div style="margin-top: 5px;"><textarea name="nota" class="w-100p" placeholder="Escribe aquí" rows="3">'.@$inv['msg_seller'].'</textarea></div>
                </div>
            </div>
        </div>'; ?>
        <script>
            function syncAddress(){
                $.ajax({
                  type: "POST", 
                  url: "syncAddress.php?bus=<?=@urlencode($_GET['bus'])?>&bridge=<?=@urlencode($_GET['bridge'])?>",
                  data: {"m":<?=$chkSeal['storability']?>},
                  beforeSend: function () {
                      document.getElementById('address').innerHTML='<option value="0">Cargando...</option>';
                  },
                  success: function (data){
                      document.getElementById('address').innerHTML=data;
                  },
                  error: function (data){
                      document.getElementById('address').innerHTML='<option value="0">Error</option>';
                  }
                });
            }

            function killDiv(nomDiv, padre){
                var padre = document.getElementById(padre);
                var matarA = document.getElementById(nomDiv);
                padre.removeChild(matarA);
            }

            function addUploader(){
                var div = document.createElement('div');
                div.innerHTML='<input type="file" name="imagenes[]" multiple="multiple" class="displayBlock marg-0">';
                document.getElementById('ups').appendChild(div);
            }<?php if (isset($okJava) && $okJava == true){ ?>

            a=0; function addDscto(){ a++;
                var div = document.createElement('div');
                div.setAttribute('class', 'center magic-x-slider-element large-5 medium-6 small-9');
                div.setAttribute('style', 'padding: 6px;');
                div.setAttribute('id', 'amaNew'+a);
                div.innerHTML='<button type="button" onclick=\'killDiv("amaNew'+a+'", "descuentosTable")\' class="red-bg" style="width: 19.7%; height: 39px;"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button><select onchange="changeTypeDscto(0, '+a+', this)" name="desc['+a+'][type]" class="marg-0 bold" style="width: 80% !important;"><option value="0">Descuento Plano</option><option value="1">Descuento por Cantidad</option><option value="2">Lleva ... paga ...</option></select><div class="dark-bg" style="border: 1px solid #fefaff; padding: 3px 9px;"><div class="grid-x" id="content'+a+'"><div class="small-2 centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1.8em; line-height: 0;">-</div><div class="small-5"><input name="desc['+a+'][precio]" type="text" class="marg-0 w-100p displayBlock" placeholder="3.500" style="border-bottom-left-radius: 30px; border-top-left-radius: 30px;"></div><div class="small-3"><select name="desc['+a+'][operador]" class="marg-0 w-100p" style="border-bottom-right-radius: 30px; border-top-right-radius: 30px;"><option value="0">Pesos</option><option value="1">%</option></select></div><div class="small-2 centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1em; line-height: 0;">c/u</div></div></div><select onchange="ProgDisplayDscto(0, '+a+', this)" class="w-100p marg-0" style="font-size: .9em;"><option value="0">Disponible de inmediato</option><option value="1">Programar descuento</option></select><div class="grid-x" id="prog'+a+'"></div>';
                document.getElementById('descuentosTable').appendChild(div);
                document.getElementById('descuentosTable').setAttribute('style', 'margin-bottom: 15px;');
                //window.location.hash = '#amaNew'+a;
            }

            function changeTypeDscto(type, num, chg2){
                var chgTo = chg2.options[chg2.selectedIndex].value;
                if (type == 0) {
                    var name="content"+num; var inptName="desc["+num+"]";
                } else {
                    var name="oldcontent"+num; var inptName="olddesc["+num+"]";
                }

                if (chgTo == 0) {
                    document.getElementById(name).innerHTML='<div class="small-2 centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1.8em; line-height: 0;">-</div><div class="small-5"><input name="'+inptName+'[precio]" type="text" class="marg-0 w-100p displayBlock" placeholder="3.500" style="border-bottom-left-radius: 30px; border-top-left-radius: 30px;"></div><div class="small-3"><select name="'+inptName+'[operador]" class="marg-0 w-100p" style="border-bottom-right-radius: 30px; border-top-right-radius: 30px;"><option value="0">Pesos</option><option value="1">%</option></select></div><div class="small-2 centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1em; line-height: 0;">c/u</div>';
                } else if (chgTo == 1) {
                    document.getElementById(name).innerHTML='<div class="small-7"><select name="'+inptName+'[criterio1]" class="marg-0 w-100p" style="/*border-bottom-left-radius: 30px; border-top-left-radius: 30px;*/"><option value="0">Sobre</option><option value="1">Hasta</option><option value="2">A partir de</option></select></div><div class="small-5"><input name="'+inptName+'[criterio2]" type="number" step="any" class="marg-0 w-100p displayBlock" placeholder="Cantidad" style="/*border-bottom-right-radius: 30px; border-top-right-radius: 30px;*/"></div><div class="small-2 centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1.8em; line-height: 0;">-</div><div class="small-5"><input name="'+inptName+'[precio]" type="text" class="marg-0 w-100p displayBlock" placeholder="3.500" style="border-bottom-left-radius: 30px; border-top-left-radius: 30px;"></div><div class="small-3"><select name="'+inptName+'[operador]" class="marg-0 w-100p" style="border-bottom-right-radius: 30px; border-top-right-radius: 30px;"><option value="0">Pesos</option><option value="1">%</option></select></div><div class="small-2 centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1em; line-height: 0;">c/u</div>';
                } else if (chgTo == 2) {
                    document.getElementById(name).innerHTML='<div class="small-4 centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1.3em; line-height: 0;">Lleva</div><div class="small-8"><input type="text" name="'+inptName+'[criterio1]" class="marg-0 w-100p displayBlock" placeholder="Cantidad" style="/*border-radius: 30px;*/"></div><div class="small-4 centr-centro-pag" style="font-family: Titillium-Bold; font-size: 1.3em; line-height: 0;">Paga</div><div class="small-8"><input type="text" name="'+inptName+'[criterio2]" class="marg-0 w-100p displayBlock" placeholder="Cantidad" style="/*border-radius: 30px;*/"></div><div class="small-12"><center>Ejemplo: 2x1 (Lleva 2, paga 1)</center></div>';
                }
            }

            function ProgDisplayDscto(type, num, chg2){
                var chgTo = chg2.options[chg2.selectedIndex].value;
                if (type == 0) { var name="prog"+num; var inptName="desc["+num+"]"; }
                else { var name="oldprog"+num; var inptName="olddesc["+num+"]"; }

                if (chgTo == 0) {
                    document.getElementById(name).innerHTML='';
                } else if (chgTo == 1) {
                    document.getElementById(name).innerHTML='<div class="small-12" style="font-size: 1.09em;">Disponible DESDE<input type="date" name="'+inptName+'[dateFrom]" class="w-100p marg-0 displayBlock" style="border-radius: 30px;"></div><div class="small-12" style="font-size: 1.09em;">HASTA<input type="date" name="'+inptName+'[dateTo]" class="w-100p marg-0 displayBlock" style="border-radius: 30px;"></div><center>(Solo tendrán efecto los espacios que le ingreses fecha)</center>';
                }
            }

            <?php } ?>function storeMagic(val){
                var selected = val.options[val.selectedIndex].value;
                if (selected == -1) {
                    document.getElementById('storableDiv').setAttribute('style', 'display: none !important;');
                    document.getElementById('myHr').setAttribute('style', 'display: none !important;');

                    document.getElementById('ffConfigs').setAttribute('style', 'display: none; margin-top: 5px;')
                } else if (selected == 0) {
                    document.getElementById('ffConfigs').setAttribute('style', 'display: none; margin-top: 5px;')
                } else{
                    document.getElementById('storableDiv').setAttribute('style', 'display: flex !important;');
                    document.getElementById('myHr').setAttribute('style', 'display: flex !important;');

                    document.getElementById('ffConfigs').setAttribute('style', 'display: block; margin-top: 5px;')
                }
            }

            function caterpillar(what, val){
                var selected = val.options[val.selectedIndex].value;

                if (what == "tipo_stock") {
                    if (selected == 0) {
                        document.getElementById('contLimitedStock').setAttribute('style', "display: flex !important;");
                    } else{
                        document.getElementById('contLimitedStock').setAttribute('style', "display: none !important;");
                    }
                } else if (what == "unity") {
                    if (selected == 0) {
                        document.getElementById('new_unity').setAttribute('style',"display:block !important;");
                    } else{
                        document.getElementById('new_unity').setAttribute('style',"display: none !important;");
                    }
                } else if (what == "disponibilidad") {
                    if (selected == 1) { //dispadate (XD)
                        document.getElementById('disp_a_date').setAttribute('style',"display:block !important;");
                    } else{
                        document.getElementById('disp_a_date').setAttribute('style',"display:none !important;");
                    }
                } else if (what == "prox_rep") {
                    if (selected == 2) {
                        document.getElementById('dat_a_date').setAttribute('style',"display:block !important;");
                    } else{
                        document.getElementById('dat_a_date').setAttribute('style',"display:none !important;");
                    }
                }
            }

            function sellingAttr(action, checkedOpt){
                if (checkedOpt == 0){
                    if(action.checked){
                        document.getElementById('whConfig').style.display = "block";
                    } else{ document.getElementById('whConfig').style.display = "none"; }
                } else if (checkedOpt == 1){
                    if(action.checked){
                        document.getElementById('dispConfig').style.display = "block";
                    } else{ document.getElementById('dispConfig').style.display = "none"; }
                } else if (checkedOpt == 2){
                    if(action.checked){
                        document.getElementById('pickupConfig').style.display = "block";
                    } else{ document.getElementById('pickupConfig').style.display = "none"; }
                }
            }
        </script><?php
} elseif ($step == 13){ //EL CÓDIGO INGRESADO COINCIDE CON OTRO PRODUCTO
    echo'<div class="bp-title">Inconsistencia de Datos</div>
        <div class="bp-intertitle">
            Uno o más códigos no coinciden con este producto.<br>Por favor <b>indícanos cómo proceder</b>.
        </div>
        <div class="bp-cont" style="font-size: 1.09em;">';
        foreach ($fail as $wrongCode => $cont){
            echo'Productos con el código <span style="font-family: Titillium-Bold;">'.$wrongCode.'</span>:
            <ul>';
            foreach ($cont as $productId){ $meta=productInfo($productId, 0);
                echo'<li class="grid-x">
                    <div class="small-4"><img src="'.pr1stImgLoc($meta['images']).'" style="height:35px;"></div>
                    <div class="small-8">
                        <span style="font-size: 1.15em; font-family: Titillium-Bold; width:100%;">'.$meta['nombre'].'</span>
                        <a href="changeProduct.php?draft='.urlencode($_GET['draft']).'&r=1&chanchito='.encode($productId).'&'.$bedge_cadena.'" class="bold-hover"><img src="'.$assetsLink.'images/chevron-right-white.svg" style="height: 15px;"> Vender este producto</a>
                    </div>
                </li>';
            } echo '
            </ul>

            <center><span style="font-family: Titillium-Bold; font-size: 1.19em;" class="bold">¿Ninguna de las opciones anteriores coincide con el producto que quieres ofrecer?</span></center>

            <a href="/account/dashboard/network/res/r1/?actMode='.urlencode(base64_encode('draft')).'&thing='.urlencode(base64_encode("producto")).'&draft='.urlencode($_GET['draft']).'&'.$bedge_cadena.'" class="bold-hover" style="font-size: 1.15em"><img src="'.$assetsLink.'images/chevron-right-white.svg" style="height: 15px;"> Publicar nuevo producto</a>

            <a href="changeProduct.php?draft='.urlencode($_GET['draft']).'&r=2&map='.urlencode(base64_encode($_SERVER['REQUEST_URI'])).'&chanchito='.encode($productId).'&'.$bedge_cadena.'" class="bold-hover" style="font-size: 1.15em"><img src="'.$assetsLink.'images/chevron-right-white.svg" style="height: 15px;"> <b>IGNORAR TODO Y CONTINUAR DE TODAS FORMAS</b></a>
            ';
        } echo'
        </div>';
}

echo '</div>';

if ($btnActive != false) {
    if (isset($finishBtn)){ $btname="Guardar"; } else{ $btname="Siguiente"; }
    echo'<input type="submit" class="button secondary w-100p bold-hover" style="font-size: 1.12em;" value="'.$btname.'">';
}

echo'</form></div>'; ?>
    </div>
</div>
<style> .box-process{ border: solid; border-radius: 4px; } /*el borde 19 se veía bien en los anchos tipo msj grande*/ </style>
<!-- FIN DEL CUERPO -->
</div></div><?php

if (isset($okDelete)){ echo'
    <div class="modal" id="sureDelete">
        <a href="#" class="close"><img src="'.$assetsLink.'images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
        <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; padding: 12px; display: block;">
            <div style="overflow: auto; height: 100%;">
                <div style="margin: 17px;">
                    <h3 style="font-family: Titillium-Bold !important; margin-bottom: -2px;">¿Estás segur@ que deseas eliminar esta oferta?</h3>
                    <h4><b>El proceso es <u>IRREVERSIBLE</u></b>, por lo que si estás segur@ de lo que haces oprime el siguiente botón:</h4>

                    <br><br><center><a href="?actMode='.urlencode(base64_encode("update")).'&rid='.encode($rid).'&process='.urlencode(base64_encode("delete")).$blockCad.$invIdCad.'&'.$bedge_cadena.'&delete='.urlencode($killKey).'" class="button red-bg" style="font-family: Titillium-Bold; font-size: 1.39em;">😨🤯😩 &nbsp; <img src="'.$assetsLink.'images/trash-alt.svg" style="height: 27px; margin-top: -5px;"> CONFIRMAR ELIMINACIÓN &nbsp; 😱😧😰</a></center>
                </div>
            </div>
        </div>
    </div>';
} ?>
</body>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>