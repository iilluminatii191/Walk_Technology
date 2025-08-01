<?php
$here = "network"; $var = "net-sv-p2";

$extract_get = 0; $extract_post = 0; $extract_order="core";
$modulo[1] = "analytics"; $modulo[2] = "security"; $modulo[3] = "accounts"; $modulo[4] = "zonas";
$modulo[5] = "address";
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

if (session_logged($_COOKIE['walker_session']) == false){ header("Location: /"); }

#Rectifíca qué "cosa" solicita este recurso
    $thing = base64_decode($_GET['thing']);
    if ($thing == "producto" OR $thing == "servicio" OR $thing == "trabajo"){

        $nxtVar2U = '?actMode='.urlencode(@$_GET['actMode']).'&draft='.urlencode(@$_GET['draft']).'&bus='.urlencode(@$_GET['bus']).'&bridge='.urlencode(@$_GET['bridge']);
        $actMode = base64_decode(@$_GET['actMode']);
        if (isset($_GET['draft'])){ $draft = decode(@$_GET['draft']); }

    } else{ header('Location: '.$error_link); }

    if ($thing == "producto" && !isset($_GET['it_id'])) { //$thing producto viene en representación de los ítems: NO SIGNIFICA QUE SE ESTÉ CONFIGURANDO LA INFORMACIÓN DE LOCALIZACIÓN DE UN PRODUCTO

        $catId = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['pro_type'])));
        $catCatch= mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT us34, tipo FROM categorias WHERE cid='$catId'"));

        if (!empty($catCatch)){
            if ($catCatch['us34'] == 0){ //si es usable continúa...
                if ($catCatch['tipo'] == 1){ //error porque el tráfico para agregar productos fijos es en el p2, no r2
                    exit("Corrupted data");
                } elseif ($catCatch['tipo'] == 2){ //servicio
                    $op_title = "Ofrecer un Servicio";

                    $step_Title = "Especifíca dónde y cómo ofrecerás el servicio";
                    $step_Descrip = "Una vez que completes esta información, oprime \"Continuar\".<br>Si necesitas más espacios, recuerda oprimir los botones verdes (con el signo +).";

                    $destination = '../../servicios/p3/'.$nxtVar2U."&pro_type=".urlencode($_GET['pro_type']);
                } elseif ($catCatch['tipo'] == 4){ //producto a medida
                    $op_title = "Ofrecer un Producto a Medida";

                    $step_Title = "Especifíca dónde y cómo ofrecerás tu producto a medida";
                    $step_Descrip = "Podrás agregar opciones de entrega (si aplica), entre otros detalles en el paso siguiente.<br>Si necesitas más espacios, recuerda oprimir los botones verdes (con el signo +).";

                    $destination = '../../servicios/p3/'.$nxtVar2U."&pro_type=".urlencode($_GET['pro_type'])."&su=".encode($catCatch['tipo']);
                }
            } else{ //de lo contrario lanza error por incoherencia de datos
                exit("ERROR INTERNO: Datos corruptos");
            }
        }

    } else{ //se da por hecho que se está haciendo una actualización de un dato
        $okUp=true;
        if(isset($_GET['f']) && base64_decode($_GET['f']) == "new"){ $loadMode = "new"; }
        else{ $loadMode = "update"; }
    }

#Procesamiento de la solicitud (Si aplica)
    if (isset($_POST['next']) && isset($actMode)) {
        #almacena y/o actualiza las localizaciones del elemento (draft o item en producción)
        if ($actMode == "draft" && isset($draft) && $draft > 0 && checkAcc4Draft($_GET['draft'], @$_GET['bus'], @$_GET['bridge']) == true){
            $draft = mysqli_real_escape_string($alienBD, htmlspecialchars($draft));

            $get_draft = mysqli_query($alienBD, "SELECT item_type, item_num, estado, act_stp FROM drafts WHERE draft_id='$draft'");
            $draft_dat = mysqli_fetch_assoc($get_draft);

            if ($draft_dat['item_type'] == 2 OR $draft_dat['item_type'] == 4 && $draft_dat['item_num'] > 0 && $draft_dat['estado'] == 1 && $draft_dat['act_stp'] == 2){ //solamente se procesa si ESTÁ EN EL PASO 2 (p evitar duplicados)
                $hid = $draft_dat['item_num']; $ok2draft=true; $saveId=0;
                $holder = $draft_dat['item_type']; //2=servicio | 4=producto a medida
            } elseif ($draft_dat['act_stp'] != 2 OR $draft_dat['act_stp'] != 3) {
                header("Location: ".$error_link);
            }
        } elseif ($actMode == "update"){
            $saveId=0; $hid=mysqli_real_escape_string($alienBD,htmlspecialchars(decode($_GET['it_id'])));
        } elseif ($actMode == "new"){
            $saveId=1; $catId=mysqli_real_escape_string($alienBD,htmlspecialchars(decode($_GET['it_id'])));
        }

        if (isset($_POST['nDisp']) && !empty($_POST['nDisp'])){
            foreach ($_POST['nDisp'] as $nAbuelo => $papis){
                #######################################
                $nArr4D=0; $newDispPreArr=null;

                foreach ($papis as $key => $nDisp){
                    if ($key == "loc"){
                        if (is_numeric($nDisp)){ //es una zona
                            $data2save[$nAbuelo]['locat'] = $nDisp;
                            $data2save[$nAbuelo]['locType'] = 0;
                        } else{ //es una dirección
                            $data2save[$nAbuelo]['locat'] = decode($nDisp);
                            $data2save[$nAbuelo]['locType'] = 1;
                        }
                    } else{ //sino es el id que contiene lo configurado en el "nietoC"
                        $nArr4D=$nArr4D+1; $sndLevArc=0;

                        $newDispPreArr[$nArr4D]["md"] = $nDisp["mod"];
                        $newDispPreArr[$nArr4D]["dp"] = $nDisp["dType"];
                        if ($nDisp["dType"] == 1 && !empty($nDisp["horario"])){ //Si es en horario específico (1)
                            foreach ($nDisp["horario"] as $key => $h){
                                $sndLevArc=$sndLevArc+1;
                                $newDispPreArr[$nArr4D]["h"][$sndLevArc]["d"] = $nDisp["horario"][$key]["day"];
                                $newDispPreArr[$nArr4D]["h"][$sndLevArc]["t1"] = $nDisp["horario"][$key]["t1"];
                                $newDispPreArr[$nArr4D]["h"][$sndLevArc]["t2"] = $nDisp["horario"][$key]["t2"];
                            }
                        }
                    }
                }

                $data2save[$nAbuelo]['disp'] = $newDispPreArr;
                #######################################
            }
            
            if (isset($data2save) && !empty($data2save)){
                $acid=accId_BP(@$_GET['bus'], @$_GET['bridge']); $me=getAccountId();
                $getBase=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT categoria FROM sv_plantillas WHERE t_id='$hid'"));
                $catId=$getBase['categoria'];

                foreach ($data2save as $key => $value){ $saveId++;
                    //print_r($data2save); exit();
                    $disp=mysqli_real_escape_string($alienBD,json_encode($data2save[$key]['disp']));
                    $loc=mysqli_real_escape_string($accBD,htmlspecialchars($data2save[$key]['locat']));
                    $locType=mysqli_real_escape_string($alienBD, $data2save[$key]['locType']);
                    $adrid=null;
                    if ($locType == 1){ //obtiene la zona de la dirección para almacenarla en caché
                        $get=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT zona FROM acc_address WHERE adr_id='$loc'"));
                        $adrid=$loc;
                        $loc=$get['zona'];
                    }

                    if ($saveId == 1){ //actualiza la plantilla ya existente con estos datos
                        mysqli_query($alienBD, "UPDATE sv_plantillas SET disponibilidad='$disp', stock_loc='$loc', loc_type='$locType', adr_id='$adrid' WHERE t_id='$hid'");
                    } else{ //crea otra plantilla con los datos de la nueva zona
                        mysqli_query($alienBD, "INSERT INTO sv_plantillas (categoria, seller_id, disponibilidad, stock_loc, loc_type, adr_id, fecha_creacion, created_by) VALUES ('$catId', '$acid', '$disp', '$loc', '$locType', '$adrid', '$fecha_actual', '$me')");
                        if(isset($okUp)){
                            $new2P3=mysqli_insert_id($alienBD); break;
                        }
                    }
                }
            }
        } else{ $msg="Debes completar con la información requerida para poder continuar."; }

        if(isset($ok2draft)){ mysqli_query($alienBD, "UPDATE drafts SET act_stp='3' WHERE draft_id='$draft'"); }

        if(isset($okUp)){
            if(isset($_GET['f']) && base64_decode($_GET['f']) == "new"){
                $loadMode = "new";
                $destination = '../../servicios/p3/?actMode='.urlencode(base64_encode("newOferta")).'&it_id='.encode($new2P3);
            } else{
                $loadMode = "update";
                $destination = '../../servicios/p3/?msg=Información guardada exitosamente&ret=none&actMode='.urlencode(base64_encode("update")).'&cat='.urlencode($_GET['cat']);
            }
        }

        header('Location: '.$destination);
    }

#Impresión de la cabecera y carga de funciones
    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

    if (!isset($thing)){ $thing = null; }
    if ($actMode == "draft") {
        if (checkAcc4Draft($_GET['draft'], @$_GET['bus'], @$_GET['bridge']) == false OR !isset($thing)){
            //echo '🤔';
            header("Location: ".$error_link); $thing = null;
        }
    }
?>

<form action="" method="post">
    <div class="medium-container"><?php
        if (!isset($loadMode)){ echo'<h1>'.$op_title.'</h1>'; } ?>
        <div class="step-alignment">
            <div class="grid-x grid-padding-x" style="width: 100%;"><?php
                if (isset($loadMode) && $loadMode == "update"){
                    $acid=accId_BP(@$_GET['bus'], @$_GET['bridge']);
                    $it=mysqli_real_escape_string($alienBD,htmlspecialchars(decode($_GET['it_id'])));
                    if($get=mysqli_query($alienBD, "SELECT disponibilidad, stock_loc, loc_type, adr_id FROM sv_plantillas WHERE t_id='$it' AND seller_id='$acid'")){
                        $datos=mysqli_fetch_assoc($get); echo'
                        <div class="large-9 small-12 cell" style="margin-bottom: 30px;">
                            <h1 class="marg-0">Actualizar Disponibilidad</h1>
                            <span class="stp-description">Cuando termines de realizar los cambios, oprime el botón Guardar.</span>
                        </div>'; $btnVal="GUARDAR";
                    } else{ echo'
                        <div class="small-12 cell" style="margin-bottom: 30px;">
                            <h1 class="marg-0">Ups... Ha ocurrido un error 😰</h1>
                            <span class="stp-description"><b>No hemos podido obtener los datos de la oferta seleccionada.</b> Cierra la página e intenta nuevamente más tarde.</span>
                        </div>'; exit();
                    }
                } elseif (isset($loadMode) && $loadMode == "new"){ echo'
                    <div class="large-9 small-12 cell" style="margin-bottom: 30px;">
                        <h1 class="marg-0">Agregar oferta</h1>
                        <span class="stp-description"><!--A continuación, indicanos la disponibilidad que tienes.--><b>Cada localización que ingreses (Ej. Lautaro, IX Región.) es considerada como una oferta.</b><br>Si es necesario, aunque no se recomienda, puedes agregar más de 1 oferta en el mismo espacio geográfico (ej. 2 ofertas en Lautaro, IX Región).</span>
                    </div>'; $btnVal="GUARDAR";
                } else{ echo'
                    <div class="large-1 medium-2 small-12 cell">
                        <div class="step">
                            <span class="holder">PASO</span>
                            <span class="no">2</span>
                        </div>
                    </div>
                    <div class="large-8 medium-10 small-12 cell">
                        <span class="stp-title">'.$step_Title.'</span>
                        <span class="stp-description">'.$step_Descrip.'</span>
                    </div>'; $btnVal = "CONTINUAR";
                }
                ?><div class="large-3 small-12 cell centr-centro-pag">
                    <div class="mobile-only"><br><br><br></div>
                    <input type="submit" name="next" value="<?=$btnVal?>" class="button secondary searcherbtns-formato w-100p" style="border-radius: 30px; margin-bottom: 0px; font-family: Titillium-Light;">
                </div>
            </div>
        </div>

        <style>
            .acordeon-content{ padding: 0 !important; }
            .acordeon input:checked ~ .acordeon-content{ padding: 13px 12px !important; }
        </style>
        <div id="locations"><?php $abueId=1; $nep=1;
            $dirs=listAddress("encoded",@$_GET['bus'],@$_GET['bridge'],null); $zts=ZoneSelectOpts(true);
            if(isset($datos)){ echo'
                <div class="acordeon change-Scrolldown" id="abuelo'.$abueId.'">
                    <input type="radio" name="plocs" id="loc'.$abueId.'" checked>
                    <label for="loc'.$abueId.'" class="acordeon-titulo marg-0">
                        <select name=\'nDisp['.$abueId.'][loc]\' class="marg-0 w-100p" style="color: #fefaff; background: lightcoral;">';
                            if($datos['loc_type'] == 1){ //es dirección
                                $dirSel=$datos['stock_loc'];
                            } elseif($datos['loc_type'] == 2){ //es zona
                                $zSel=$datos['stock_loc'];
                            }
                            optReload($dirs, @$dirSel); optReload($zts, @$zSel); echo'
                        </select>'; //<button type="button" onclick="newGrandpa()" class="green-bg" style="width: 7%; height: 39px;"><img src="'.$assetsLink.'images/plus.svg" style="height: 20px;"></button>
                        //<img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                        echo'
                    </label>
                    <div class="acordeon-content white-font theme-medium marg-0" id="'.$abueId.'daddy">';
                        $oldDisp=json_decode($datos['disponibilidad'], true, 512, JSON_BIGINT_AS_STRING);
                        if(!empty($oldDisp)){
                            $mod[1]="A domicilio"; $mod[2]="Retiro en Tienda/Punto de Encuentro";
                            $mod[0]="A distancia (digitalmente)"; $mod[3]="Otro (a acordar)";

                            $dType[0]="A toda hora (siempre)"; $dType[1]="En horario específico";
                            $dType[2]="En el horario de la sucursal (si seleccionaste sucursal)";
                            //$dType[3]="Cuando me quiera conectar";
                            $dType[4]="A acordar"; $dType[5]="Según agenda (definir en paso siguiente)";
                            $nep=0; foreach($oldDisp as $key => $cont){ $nep++; echo'
                                <div class="grid-x grid-padding-x" id="'.$abueId.'nietoC'.$nep.'">
                                    <div class="small-1 h5">
                                        <b style="visibility: hidden;">1</b>';
                                        if($nep == 1){ echo'
                                            <button type="button" class="green-bg w-100p" style="height: 39px;" onclick="newFather('.$abueId.')"><img src="'.$assetsLink.'images/plus.svg" style="height: 20px; margin-top: -3px;"></button>';
                                        } else{ echo'
                                            <button type="button" onclick="killDiv(\''.$abueId.'nietoC'.$nep.'\', \''.$abueId.'daddy\')" class="red-bg w-100p" style="height: 39px;"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button>';
                                        } echo'
                                    </div>
                                    <div class="large-5 small-4 cell h5" style="font-family: Titillium-Bold;">
                                        <b>Modalidad</b>
                                        <select name=\'nDisp['.$abueId.']['.$key.'][mod]\' class="marg-0">';
                                            optReload($mod, $cont['md']); echo'
                                        </select>
                                    </div>
                                    <div class="small-4 cell h5" style="font-family: Titillium-Bold;">
                                        <b>Disponible</b>
                                        <select name=\'nDisp['.$abueId.']['.$key.'][dType]\' class="marg-0" name="dispPanel" id="'.$abueId.'dp'.$key.'" onchange="dispSwitch('.$key.', '.$abueId.')">';
                                            optReload($dType, $cont['dp']); echo'
                                        </select>
                                    </div>
                                    <div class="large-2 small-3 h5">
                                        <b style="visibility: hidden;">1</b>
                                        <button type="button" class="green-bg w-100p white-font wf-hover marg-0" style="height: 39px;display: none;" id="'.$abueId.'new'.$key.'" onclick="addHorario(\''.$abueId.'subwrapper'.$key.'\', '.$abueId.', '.$key.')"><img src="'.$assetsLink.'images/plus.svg" style="height: 15px; margin-top: -3px;"> Horario</button>
                                    </div>
                                    <fieldset class="small-12 cell" style="display: none;" id="'.$abueId.'subwrapper'.$key.'"/>
                                </div>';
                            }
                        } echo'
                    </div>
                </div>'; $abueId=2; //la oferta actual suma 1 al id
            } else{ ?>
            <div class="acordeon change-Scrolldown" id="abuelo<?=$abueId?>">
                <input type="radio" name="plocs" id="loc<?=$abueId?>" checked>
                <label for="loc<?=$abueId?>" class="acordeon-titulo marg-0">
                    <select name='nDisp[<?=$abueId?>][loc]' class="marg-0" style="width: 83% !important;"><?php
                        optReload($dirs, null); optReload($zts, null);
                    ?></select><button type="button" onclick="newGrandpa()" class="green-bg" style="width: 7%; height: 39px;"><img src="<?=$assetsLink?>images/plus.svg" style="height: 20px;"></button>
                    <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                </label>
                <div class="acordeon-content white-font theme-medium marg-0" id="<?=$abueId?>daddy">
                    <div class="grid-x grid-padding-x" id="<?=$abueId?>nietoC1">
                        <div class="small-1 h5">
                            <b style="visibility: hidden;">1</b>
                            <button type="button" class="green-bg w-100p" style="height: 39px;" onclick="newFather(<?=$abueId?>)"><img src="<?=$assetsLink?>images/plus.svg" style="height: 20px; margin-top: -3px;"></button>
                        </div>
                        <div class="large-5 small-4 cell h5" style="font-family: Titillium-Bold;">
                            <b>Modalidad</b>
                            <select name='nDisp[<?=$abueId?>][1][mod]' class="marg-0">
                                <option value='1'>A domicilio</option>
                                <option value='2'>Retiro en Tienda/Punto de Encuentro</option>
                                <option value='0'>A distancia (digitalmente)</option>
                                <option value='3'>Otro (a acordar)</option>
                            </select>
                        </div>
                        <div class="small-4 cell h5" style="font-family: Titillium-Bold;">
                            <b>Disponible</b>
                            <select name='nDisp[<?=$abueId?>][1][dType]' class="marg-0" name="dispPanel" id="<?=$abueId?>dp1" onchange="dispSwitch(1, <?=$abueId?>)">
                                <option value='0'>A toda hora (siempre)</option>
                                <option value='1'>En horario específico</option>
                                <option value="2">En el horario de la sucursal (si seleccionaste sucursal)</option>
                                <!--<option value='3'>Cuando me quiera conectar</option>-->
                                <option value='4'>A acordar</option>
                                <option value='5'>Según agenda (definir en paso siguiente)</option>
                            </select>
                        </div>
                        <div class="large-2 small-3 h5">
                            <b style="visibility: hidden;">1</b>
                            <button type="button" class="green-bg w-100p white-font wf-hover marg-0" style="height: 39px;display: none;" id="<?=$abueId?>new1" onclick="addHorario('<?=$abueId?>subwrapper1', <?=$abueId?>, 1)"><img src="<?=$assetsLink?>images/plus.svg" style="height: 15px; margin-top: -3px;"> Horario</button>
                        </div>
                        <fieldset class="small-12 cell" style="display: none;" id="<?=$abueId?>subwrapper1"/>
                    </div>
                </div>
            </div>
        <?php } ?>
        </div>

        <div class="centr-centro-pag invisible">
            <a onclick="newGrandpa()" class="button secondary" style="font-family: Titillium-Bold; margin: 15px; border-radius: 21px; padding:13px; font-size: 1.1em;">Agregar Espacio para Otro Lugar</a>
        </div>
    </div>
</form>
</div></div></body>

<script>
    function killDiv(nomDiv, padre){
        var padre = document.getElementById(padre);
        var matarA = document.getElementById(nomDiv);
        padre.removeChild(matarA);
    }

    function dispSwitch(elementId, father){
        var select=document.getElementById(father+"dp"+elementId);
        var selectedOption = select.options[select.selectedIndex].value;
        if (selectedOption == 1){
            document.getElementById(father+"new"+elementId).style.display="block";
            document.getElementById(father+"subwrapper"+elementId).style.display="block";
        } else { // if (selectedOption == 0)
            document.getElementById(father+"new"+elementId).style.display="none";
            document.getElementById(father+"subwrapper"+elementId).style.display="none";
        }
    }

    gid=<?=$abueId?>; function newGrandpa(){ gid++;
        var div = document.createElement('div'); div.setAttribute('class', 'acordeon change-Scrolldown');
        div.setAttribute('id', 'abuelo'+gid);
        div.innerHTML = '<input type="radio" name="plocs" id="loc'+gid+'"><label for="loc'+gid+'" class="acordeon-titulo marg-0"><select name="nDisp['+gid+'][loc]" class="marg-0" style="width: 83% !important;"><?php echo optReload4Return($dirs, null, "valueFormat").optReload4Return($zts, null, "valueFormat"); ?></select><button type="button" onclick="killDiv(\'abuelo'+gid+'\', \'locations\')" class="red-bg" style="width: 7%; height: 39px;"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button><img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down"></label>                                                                             <div class="acordeon-content white-font theme-medium marg-0" id="'+gid+'daddy"><div class="grid-x grid-padding-x" id="'+gid+'nietoC1"><div class="small-1 h5"><b style="visibility: hidden;">1</b><button type="button" class="green-bg w-100p" style="height: 39px;" onclick="newFather('+gid+')"><img src="<?=$assetsLink?>images/plus.svg" style="height: 20px; margin-top: -3px;"></button></div><div class="large-5 small-4 cell h5" style="font-family: Titillium-Bold;"><b>Modalidad</b><select name="nDisp['+gid+'][1][mod]" class="marg-0"><option value="1">A domicilio</option><option value="2">Retiro en Tienda/Punto de Encuentro</option><option value="0">A distancia (digitalmente)</option><option value="3">Otro (a acordar)</option></select></div><div class="small-4 cell h5" style="font-family: Titillium-Bold;"><b>Disponible</b><select name="nDisp['+gid+'][1][dType]" class="marg-0" name="dispPanel" id="'+gid+'dp1" onchange="dispSwitch(1, '+gid+')"><option value="0">A toda hora (siempre)</option><option value="1">En horario específico</option><option value="2">En el horario de la sucursal (si seleccionaste sucursal)</option><!--<option value="3">Cuando me quiera conectar</option>--><option value="4">A acordar</option><option value="5">Según agenda (definir en paso siguiente)</option></select></div><div class="large-2 small-3 h5"><b style="visibility: hidden;">1</b><button type="button" class="green-bg w-100p white-font wf-hover marg-0" style="height: 39px;display: none;" id="'+gid+'new1" onclick="addHorario(\''+gid+'subwrapper1\', '+gid+',1)"><img src="<?=$assetsLink?>images/plus.svg" style="height: 15px; margin-top: -3px;"> Horario</button></div><fieldset class="small-12 cell" style="display: none;" id="'+gid+'subwrapper1"/></div></div>';

        document.getElementById('locations').appendChild(div);
    }

    myId=1; function addHorario(father,idAbuelo,idFather){ myId++;
        var div = document.createElement('div'); div.setAttribute('class', 'grid-x grid-padding-x');
        div.setAttribute('id', gid+'nietoH'+myId);
        div.innerHTML = "<div class=\"small-1\"></div><div class=\"large-2 small-10\"><select name='nDisp["+idAbuelo+"]["+idFather+"][horario]["+myId+"][day]' class=\"marg-0\"><option value='0'>Todos los días</option><option value='1'>Lunes</option><option value='2'>Martes</option><option value='3'>Miércoles</option><option value='4'>Jueves</option><option value='5'>Viernes</option> <option value='6'>Sábado</option><option value='7'>Domingo</option></select></div>                                                                                                                        <button type=\"button\" class=\"small-1 red-bg\" onclick=\"killDiv('"+gid+"nietoH"+myId+"', '"+father+"')\"><img src=\"<?=$assetsLink?>images/trash-alt.svg\" style=\"height: 15px;\"></button>                                                                                                                 <div class=\"large-1 small-3 centr-centro-pag\">De</div><div class=\"large-2 small-3\"><input type='time' name='nDisp["+idAbuelo+"]["+idFather+"][horario]["+myId+"][t1]' class=\"displayBlock marg-0 w-100p center\"></div><div class=\"large-1 small-2 centr-centro-pag\">a</div><div class=\"large-2 small-3\"><input type='time' name='nDisp["+idAbuelo+"]["+idFather+"][horario]["+myId+"][t2]' class=\"displayBlock marg-0 w-100p center\"></div><div class=\"large-2 small-1 centr-centro-pag\">&nbsp;hrs.</div>";

        document.getElementById(father).appendChild(div);
    }

    nieto=<?=$nep?>; function newFather(abuelo){ nieto++;
        var div = document.createElement('div'); div.setAttribute('class', 'grid-x grid-padding-x');
        div.setAttribute('id', abuelo+'nietoC'+nieto);
        div.innerHTML = '<div class="small-1 h5"><b style="visibility: hidden;">1</b><button type="button" onclick="killDiv(\''+abuelo+'nietoC'+nieto+'\', \''+abuelo+'daddy\')" class="red-bg w-100p" style="width: 7%; height: 39px;"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button></div><div class="large-5 small-4 cell h5" style="font-family: Titillium-Bold;"><b>Modalidad</b><select name="nDisp['+abuelo+']['+nieto+'][mod]" class="marg-0"><option value="1">A domicilio</option><option value="2">Retiro en Tienda/Punto de Encuentro</option><option value="0">A distancia (digitalmente)</option><option value="3">Otro (a acordar)</option></select></div><div class="small-4 cell h5" style="font-family: Titillium-Bold;"><b>Disponible</b><select name="nDisp['+abuelo+']['+nieto+'][dType]" class="marg-0" name="dispPanel" id="'+abuelo+'dp'+nieto+'" onchange="dispSwitch('+nieto+', '+abuelo+')"><option value="0">A toda hora (siempre)</option><option value="1">En horario específico</option><option value="2">En el horario de la sucursal (si seleccionaste sucursal)</option><!--<option value="3">Cuando me quiera conectar</option>--><option value="4">A acordar</option><option value="5">Según agenda (definir en paso siguiente)</option></select></div><div class="large-2 small-3 h5"><b style="visibility: hidden;">1</b><button type="button" class="green-bg w-100p white-font wf-hover marg-0" style="height: 39px;display: none;" id="'+abuelo+'new'+nieto+'" onclick="addHorario(\''+abuelo+'subwrapper'+nieto+'\', '+abuelo+', '+nieto+')"><img src="<?=$assetsLink?>images/plus.svg" style="height: 15px; margin-top: -3px;"> Horario</button></div><fieldset class="small-12 cell" style="display: none;" id="'+abuelo+'subwrapper'+nieto+'"/>';

        document.getElementById(abuelo+'daddy').appendChild(div);
    }
</script>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>