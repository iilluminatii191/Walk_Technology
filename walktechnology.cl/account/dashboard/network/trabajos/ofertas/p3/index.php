<?php
$here = "network"; $var = "net-wk-ofertas-p3"; $js[1]="zepto"; $deleteHubContainer=true;

$extract_get = 0; $extract_post = 1; $extract_order="core";
$modulo[1]="analytics"; $modulo[2]="security"; $modulo[3]="accounts"; $modulo[10]="dinero";
$modulo[5]="dates"; $modulo[6]="zonas"; $modulo[7]="trabajos"; $modulo[8]="profiles";
$modulo[9]="categories";
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

$authLoad = false; //if (!isset($_GET['actMode'])){ header("Location: ".$error_link); }
$actMode = base64_decode($_GET['actMode']);

if ($actMode == "draft"){
    $draft = decode($_GET['draft']);
    if ($draft > 0 && checkAcc4Draft($_GET['draft'], $_GET['bus'], $_GET['bridge']) == true){
        $draft = htmlspecialchars($draft);
        $draft = mysqli_real_escape_string($alienBD, $draft);

        $get_draft = mysqli_query($alienBD, "SELECT item_type, item_num, estado, act_stp FROM drafts WHERE draft_id='$draft'");
        $draft_dat = mysqli_fetch_assoc($get_draft);

        if ($draft_dat['item_type'] == 3 && $draft_dat['estado'] == 1 && $draft_dat['act_stp'] == 3) {
            $tid = $draft_dat['item_num']; //$tid=1;

            //Si se envía el formulario: ACTUALIZA Y REDIRIGE
            if (!empty($title) && isset($resumenDesc)){
                $title = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($title)));
                $slMonto = mysqli_real_escape_string($alienBD, moneyFormat(htmlspecialchars($slMonto), 0));
                $slDivisa = mysqli_real_escape_string($alienBD, htmlspecialchars($slDivisa));
                $slExtSalario = mysqli_real_escape_string($alienBD, htmlspecialchars($slExtSalario));
                $slDet = mysqli_real_escape_string($alienBD, htmlspecialchars($slDet));
                $tipoContrato = mysqli_real_escape_string($alienBD, htmlspecialchars($tipoContrato));

                if (!empty($_GET['bus'])){ $bus=$_GET['bus']; } if (!empty($_GET['bridge'])){ $bus=$_GET['bridge']; }
                $empleadorId = accId_BP($bus, $bridge);

                $reqJSON=array();
                if (isset($req)){
                    $c=0; foreach ($req as $key => $newR){
                        if (!empty($newR)){ $c++;
                            $newR = mysqli_real_escape_string($alienBD, htmlspecialchars($newR));

                            $reqJSON[$c]['r']=$newR;
                            $reqJSON[$c]['d']=$fecha_actual;
                        }
                    }
                }
                $reqJSON=mysqli_real_escape_string($alienBD, json_encode($reqJSON));

                $descripciones=array();
                if (isset($sectionTitle) && isset($sectionContent)) {
                    $c=0; foreach ($sectionTitle as $newSecArr => $Titulo) {
                        if (!empty($Titulo) && !empty($sectionContent[$newSecArr])){ $c++;
                            $sTitle = htmlspecialchars($Titulo);
                            $sCont = htmlspecialchars($sectionContent[$newSecArr]);

                            $descripciones[$c]['t']=$sTitle;
                            $descripciones[$c]['c']=$sCont;
                            $descripciones[$c]['d']=$fecha_actual;
                        }
                    }
                }
                $descripciones=mysqli_real_escape_string($alienBD, json_encode($descripciones));

                if (mysqli_query($alienBD, "UPDATE trabajos SET cargo='$title', salario='$slMonto', divisa_salario='$slDivisa', exactitud_salario='$slExtSalario', tiempo_salario='$slDet', tipo_contrato='$tipoContrato', resumen='$resumenDesc', estado='1', fecha_pub='$fecha_actual', empleador='$empleadorId', requisitos='$reqJSON', descripciones='$descripciones' WHERE tid='$tid'")){

                    $result = "successPost"; //la publicación queda publicada de inmediato (estado 1)
                } else{
                    $result = "error";
                }

                mysqli_query($alienBD, "UPDATE drafts SET estado='2', fecha_finalizacion='$fecha_actual' WHERE draft_id='$draft'");
                header("Location: ../../../result.php?tmp=".urlencode($_GET['draft'])."&r=".urlencode(base64_encode($result))."&bus=".urlencode(@$_GET['bus'])."&bridge=".urlencode(@$_GET['bridge']));
            }
        } else{
            header("Location: ".$error_link);
        }
    }
}

$updateLayout = false;
if ($actMode == "update" && isset($_GET['rid'])) {
    $tid = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['rid'])));
    $rid = $tid; $updateLayout = true;

    if (!empty($title) && isset($resumenDesc)) {
        $title = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($title)));
        $slMonto = mysqli_real_escape_string($alienBD, moneyFormat(htmlspecialchars($slMonto), 0));
        $slDivisa = mysqli_real_escape_string($alienBD, htmlspecialchars($slDivisa));
        $slExtSalario = mysqli_real_escape_string($alienBD, htmlspecialchars($slExtSalario));
        $slDet = mysqli_real_escape_string($alienBD, htmlspecialchars($slDet));
        $tipoContrato = mysqli_real_escape_string($alienBD, htmlspecialchars($tipoContrato));

        $reqJSON=array();
        if (isset($req)){
            $c=0; foreach ($req as $key => $newR){
                if (!empty($newR)){ $c++;
                    $newR = mysqli_real_escape_string($alienBD, htmlspecialchars($newR));

                    $reqJSON[$c]['r']=$newR;
                    $reqJSON[$c]['d']=$fecha_actual;
                }
            }
        }
        $reqJSON=mysqli_real_escape_string($alienBD, json_encode($reqJSON));

        $descripciones=array();
        if (isset($sectionTitle) && isset($sectionContent)) {
            $c=0; foreach ($sectionTitle as $newSecArr => $Titulo) {
                if (!empty($Titulo) && !empty($sectionContent[$newSecArr])){ $c++;
                    $sTitle = htmlspecialchars($Titulo);
                    $sCont = htmlspecialchars($sectionContent[$newSecArr]);

                    $descripciones[$c]['t']=$sTitle;
                    $descripciones[$c]['c']=$sCont;
                    $descripciones[$c]['d']=$fecha_actual;
                }
            }
        }
        $descripciones=mysqli_real_escape_string($alienBD, json_encode($descripciones));

        if ($_POST['estadoPub'] == -2 OR $_POST['estadoPub'] == 1 OR $_POST['estadoPub'] == 3){
            $nEstado=mysqli_real_escape_string($alienBD, $_POST['estadoPub']);
            $estUpdate=", estado='$nEstado'";
        } else{ $estUpdate=null; }

        $empleadorId = accId_BP(@$_GET['bus'], @$_GET['bridge']);
        if (mysqli_query($alienBD, "UPDATE trabajos SET cargo='$title', salario='$slMonto', divisa_salario='$slDivisa', exactitud_salario='$slExtSalario', tiempo_salario='$slDet', tipo_contrato='$tipoContrato', resumen='$resumenDesc', requisitos='$reqJSON', descripciones='$descripciones'$estUpdate  WHERE tid='$tid' AND empleador='$empleadorId'")){

            header("Location: ../?msg=Publicación actualizada exitosamente.&bus=".urlencode(@$_GET['bus'])."&bridge=".urlencode(@$_GET['bridge']));
        } else{
            header("Location: ".$error_link);
        }
    }

    $thisWork = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT estado, cargo, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato, resumen, postulantes, requisitos, descripciones FROM trabajos WHERE tid='$rid'"));
    if (!empty($thisWork)) {
        $cargo=$thisWork['cargo']; $salario=$thisWork['salario']; $divisa_salario=$thisWork['divisa_salario']; $exactitud_salario=$thisWork['exactitud_salario']; $tiempo_salario=$thisWork['tiempo_salario']; $tipo_contrato=$thisWork['tipo_contrato']; $resumen=$thisWork['resumen'];

        $authLoad = true;
    } else{ header("Location: ".$error_link); }
} else{
    $rid = null;

    $cargo=null; $salario=null; $divisa_salario=null; $exactitud_salario=null; $tiempo_salario=null; $tipo_contrato=null; $resumen=null;
}

require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php'; //    border: solid #2c00ff 2px;
?>
<form action="" method="post">
<!-- CUERPO -->
    <div class="medium-container">
        <a href="../?<?=$bedge_cadena?>" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: -4px;">« Volver atrás</a><?php
        if ($updateLayout == true) {
            echo '<div class="grid-x grid-padding-x">
                <div class="large-9 small-12">
                    <h1 style="font-family: Titillium-Bold;">Administrar Oferta Laboral</h1>
                </div>
                <div class="large-3 medium-12 small-12 cell centr-centro-pag">
                    <div class="mobile-only"><br><br><br></div>
                    <input type="submit" value="GUARDAR" class="button secondary searcherbtns-formato w-100p thisIs-Animation" style="border-radius: 30px; margin-bottom: 0px; font-family: Titillium-Bold !important;">
                </div>
            </div>';
        } else{ echo'
            <h1 style="font-family: Titillium-Bold;">Publicar Nueva Oferta Laboral</h1>
            <div class="step-alignment">
                <div class="grid-x grid-padding-x" style="width: 100%;">
                    <div class="large-1 medium-2 small-12 cell">
                        <div class="step">
                            <span class="holder">PASO</span>
                            <span class="no">3</span>
                        </div>
                    </div>
                    <div class="large-8 medium-10 small-12 cell">
                        <span class="stp-title">Completa la información que sea necesaria</span>
                        <span class="stp-description">Ahora debes completar la publicación con la información que estimes conveniente.</span>
                    </div>
                    <div class="large-3 medium-12 small-12 cell centr-centro-pag">
                        <div class="mobile-only"><br><br><br></div>
                        <input type="submit" value="FINALIZAR" class="button secondary searcherbtns-formato w-100p thisIs-Animation" style="border-radius: 30px; margin-bottom: 0px; font-family: Titillium-Light;">
                    </div>
                </div>
            </div>';
        } ?><hr style="margin-top: 0 !important;">

        <div class="grid-x grid-padding-x">
            <div class="large-8 small-12 cell"><?php
                //if ($updateLayout == true){ echo'<h4 class="title mg5px-right">Información del Puesto</h4>'; } ?>
                <div style="background: #0013ff87; padding: 1.3%; border-radius: 16px;">
                    <label style="font-family: Titillium-Bold; font-size: 1.37em; margin-bottom: 23px;">Cargo que ofreces
                        &nbsp;<a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                            <img src="<?=$assetsLink?>images/question-circle-white.svg" style="height: 21px; margin-top: -9px;">
                            <span class="dark-font tipContent">Si no ofreces un "cargo" como tal, no es necesario que te compliques inventando uno.<br>La única exigencia es que el "cargo" sea claro para quien lo busca.<br><br>Supongamos que buscas un pintor, el cargo sería simplemente "Pintor".
                            </span>
                        </a><br>
                        <input type="text" style="border-radius: 4px; background: #f2f5ff;" placeholder="Ej.: Director Ejecutivo" name="title" value="<?=$cargo?>">
                    </label>

                    <label style="font-family: Titillium-Bold; font-size: 1.37em; margin-bottom: 23px;">Contrato<br>
                        <select name="tipoContrato" style="border-radius: 4px; background: #f2f5ff;"><?php
                            echo optReload ($tpContrato, $tipo_contrato);
                        ?></select>
                    </label><?php

                    if ($authLoad == true){
                        //<label style="font-family: Titillium-Bold; font-size: 1.37em; margin-bottom: 23px;">
                            //Ubicaciones&nbsp; <img src="'.$assetsLink.'images/map-marker-alt.svg" style="height: 19px; margin-top: -4px;">
                            //<a href="../../../res/r2/?actMode='.urlencode(base64_encode("update")).'&thing='.urlencode(base64_encode("trabajo")).'&rid='.encode($rid).'&'.$bedge_cadena.'" class="button secondary w-100p" style="font-size: .96em; padding: 10px;">Ver/Editar</a>
                        //</label>
                    }
                
                    ?><label style="font-family: Titillium-Bold; font-size: 1.37em; margin-bottom: 23px;">Salario <em>(Opcional)</em>
                        <div class="grid-x" style="margin-bottom: 2rem !important;">
                            <div class="large-1 small-2 centr-centro-pag"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 27px; margin: 4px 2px;"></div>
                            <div class="large-3 small-6 centr-centro-pag"><input type="text" name="slMonto" value="<?=number_format($salario, 0, ',', '.')?>" placeholder="Monto" class="w-100p marg-0" style="display: inline-block; border-top-left-radius: 4px; border-bottom-left-radius: 4px; background: #f2f5ff;"></div>
                            <div class="large-2 small-4">
                                <select name="slDivisa" class="marg-0" style="border-top-right-radius: 4px; border-bottom-right-radius: 4px; width: 96%; background: #f2f5ff;" disabled><?php
                                    echo optReload ($divisas, $divisa_salario);
                                ?></select>
                            </div>

                            <div class="large-3 small-6">
                                <select name="slExtSalario" class="w-100p marg-0" style="border-top-left-radius: 4px; border-bottom-left-radius: 4px; background: #f2f5ff;"><?php
                                    echo optReload ($extSalario, $exactitud_salario);
                                ?></select>
                            </div>
                            <div class="large-3 small-6">
                                <select name="slDet" class="w-100p marg-0" style="border-top-right-radius: 4px; border-bottom-right-radius: 4px; background: #f2f5ff;"><?php
                                    echo optReload ($detailSalario, $tiempo_salario);
                                ?></select>
                            </div>
                        </div>
                    </label>
                
                    <label style="font-family: Titillium-Bold; font-size: 1.37em; /*margin-bottom: 23px;*/">Resumen del Puesto<br>
                        <textarea name="resumenDesc" style="border-radius: 4px; background: #f2f5ff;" placeholder="Escribe aquí" cols="30" rows="4" required><?=$resumen?></textarea>
                    </label>
                </div>

                <br><div style="background: #f0ffff3b; padding: 1%; border-radius: 16px; padding-top: 2%; padding-bottom: 3px;">
                    <p style="font-family: Titillium-Bold; font-size: 1.37em; margin-bottom: 23px;"><button type="button" class="button secondary thisIs-Animation marg-0" onclick="adddiac()" style="font-size: .94em;padding: 7px 9px;border-radius: 50px;font-family: Titillium-Regular;background: #72a4ff;border: solid #3affde;letter-spacing: .2px;color: #010028;font-weight: bold;"><img src="<?=$assetsLink?>images/plus-dark.svg" style="height: 17px;margin-top: -4px;"> &nbsp;AGREGAR</button>&nbsp; Descripción detallada del puesto
                        <a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                            <img src="<?=$assetsLink?>images/question-circle-white.svg" style="height: 21px; margin-top: -9px;">
                            <span class="dark-font tipContent">Toda la información que necesites agregar puedes incluirlas como quieras en estos espacios.
                            </span>
                        </a>
                    </p>

                
                    <div id="dinamic-acs"><?php
                        $lastDescId=0;
                        if ($authLoad == true) {
                            $desc=json_decode($thisWork['descripciones'], true, 512, JSON_BIGINT_AS_STRING);
                            if (!empty($desc)){
                                foreach ($desc as $key => $rc){ echo'
                                    <div class="acordeon change-Scrolldown" id="descId'.$key.'">
                                        <input type="radio" name="f-acordeons" id="f'.$key.'" checked>
                                        <label for="f'.$key.'" class="acordeon-titulo" style="border-radius: 30px; margin-bottom: 7px;">
                                            <div style="display: inline-block; width: 90%;">
                                                <div class="grid-x">
                                                    <div class="small-11"><input class="marg-0 displayBlock" style="background: #ecf6ff00; color: aliceblue; border-top-left-radius: 15px; border-bottom-left-radius: 15px;" placeholder="Escribe aquí el Encabezado" name="sectionTitle['.$key.']" value="'.$rc['t'].'" type="text"></div>
                                                    <button type="button" class="small-1 red-bg centr-centro-pag thisIs-Animation" style="border-top-right-radius: 15px; border-bottom-right-radius: 15px;" onclick="killDiv(\'descId'.$key.'\', \'dinamic-acs\')"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 18px;"></button>
                                                </div>
                                            </div>
                                            <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                                        </label>
                                        <div class="acordeon-content">
                                            <textarea style="border-radius: 4px;" placeholder="Escribe aquí..." name="sectionContent['.$key.']" rows="7">'.$rc['c'].'</textarea>
                                        </div>
                                    </div>';
                                } $lastDescId=$key;
                            }
                        }
                    ?></div>
                </div><?php
                if ($updateLayout == false) {
                    echo'</div>
                    <div class="large-4 small-12 cell">'; //el div de este termina donde debería terminar el "padre"
                } else{ print '<br>'; }
                ?>

                <div style="background: #f0ffff3b; padding: 1%; border-radius: 16px; padding-top: 2%; padding-bottom: 3px;">
                    <label style="font-family: Titillium-Bold; font-size: 1.37em; margin-bottom: 23px;"><button type="button" class="button secondary thisIs-Animation marg-0" onclick="addreq()" style="font-size: .94em;padding: 7px 9px;border-radius: 50px;font-family: Titillium-Regular;background: #72a4ff;border: solid #3affde;letter-spacing: .2px;color: #010028;font-weight: bold;"><img src="<?=$assetsLink?>images/plus-dark.svg" style="height: 17px;margin-top: -4px;"> &nbsp;AGREGAR</button>&nbsp; Requisitos<br>
                    </label>
                    <div id="req"><?php
                        $lastReqId=0;
                        if ($authLoad == true) {
                            $reqs=json_decode($thisWork['requisitos'], true, 512, JSON_BIGINT_AS_STRING);
                            if (!empty($reqs)){
                                foreach ($reqs as $key => $rd){
                                    echo '<div class="grid-x" id="reqId'.$key.'"><div class="small-11"><input placeholder="Escribe aquí el requisito" style="border-top-left-radius: 4px; border-bottom-left-radius: 4px; background: #f2f5ff;" value="'.$rd['r'].'" name="req['.$key.']" type="text"/></div><button type="button" class="small-1 red-bg thisIs-Animation" style="margin-bottom: 16px !important; border-top-right-radius: 4px; border-bottom-right-radius: 4px;" onclick="killDiv(\'reqId'.$key.'\', \'req\')"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button></div>';
                                } $lastReqId=$key;
                            }
                        }
                    ?></div>
                </div>
            </div><?php

            if ($updateLayout == true){ //$c=0;
                echo'<div class="large-4 small-12 cell">
                    <div class="mobile-only"><br><br><br></div>
                    <h4 class="title mg5px-right"><img src="'.$assetsLink.'images/users.svg" style="height: 19px; margin-top: -4px;">&nbsp; Postulantes</h3>';

                $postulantes=json_decode($thisWork['postulantes'], true, 512, JSON_BIGINT_AS_STRING);
                if (!empty($postulantes)){
                    foreach ($postulantes as $key => $postulante) {
                        //if ($c > 0){ echo '<hr>'; } $c++;

                        echo'<div class="grid-x thisIs-Animation" style="background: linear-gradient(45deg, #490070ab, #035cffb5, #1919ff7d)/*linear-gradient(45deg, #490070cf, #035cfff0, #1919ffb0)*//*#00008ba1*/; box-shadow: 0 0 20px 3px /*#44c6ff#0062f9*/#0095f9; border-radius: 12px; margin-top: 14px; margin-bottom: 30px;">
                            <div class="small-5 centr-centro-pag" style="padding: 0 10px;">
                                <div style="background: url('.directProfileImage($postulante['id']).');background-size: cover;background-position: center;height: 77px;width: 77px;border-radius: 300px;margin: 6%;"></div>
                            </div>
                            <!--<div class="large-5 small-12 centr-centro-pag">
                                <img class="sellBox-imgOverview" src="">
                            </div>-->
                            <div class="small-7" style="padding-right: 5%;">
                                <a target="_blank" href="/profile/?id='.encode($postulante['id']).'"><h5 style="line-height: 1em;margin-bottom: 4px;font-family: Titillium-Bold;margin-top: 4px; color: #fefaff;" class="bold ellipsis-break wf-hover">' . ucwords(mb_strtolower(getName($postulante['id'], 0))) . '</h5></a>
                                <h5 style="line-height: 1em;"><!--<img src="'.$assetsLink.'images/briefcase.svg" class="compact-fa" style="margin-top: -5px !important; padding-right: 3px !important;"><b>Estado:</b> --><em>' . $postulacionEstado[$postulante['st']] . '</em></h5>
                                <a href="../postulante-detail/?wk='.encode($tid).'&id='.encode($postulante['id']).'&'.$bedge_cadena.'" style="font-size: 1.10em;padding: 5px 0;font-family: Titillium-Regular;border-radius: 9px;background: #ff0050;color: azure;border-top-left-radius: 4px;border-bottom-right-radius: 4px;" class="button secondary w-100p bold-hover marg-0 cursiva">Revisar</a>
                            </div>
                        </div>';
                    }
                } else{ echo'
                    <center><h4>Nadie ha postulado para este puesto aún.</h4></center>';
                } echo'

                <br><div id="categorias">
                    <h4 class="title mg5px-right"><img src="'.$assetsLink.'images/sign.svg" style="height: 19px; margin-top: -4px;">&nbsp; Publicado en</h4>'; //signs-post (la otra opción de ícono)
                    $gg=mysqli_query($alienBD, "SELECT reg_id, cat_id FROM trab_categories WHERE wid='$tid'");
                    $cc=0; while ($tc=mysqli_fetch_assoc($gg)){ $cc++; echo'
                        <div class="area-ticket dark-font thisIs-Animation" style="background: #2b9ae296;color: aliceblue !important;padding-left: 4%;font-family: Titillium-Regular;" id="cat'.$cc.'">
                            '.catName($tc['cat_id']).'
                            &nbsp;&nbsp;<a onclick=\'killCat("'.encode($tc['reg_id']).'", "'.encode($tid).'", '.$cc.')\' class="dark-font df-hover bold"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 19px;margin-top: -3px;margin-left: 2%;"></a>
                        </div>';
                    } echo'
                </div>

                <br><h4 class="title mg5px-right"><img src="'.$assetsLink.'images/circle-notch.svg" style="height: 19px; margin-top: -4px;">&nbsp; Estado de la Publicación
                    &nbsp;<a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                        <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 21px; margin-top: -9px;">
                        <span class="dark-font tipContent">La oferta solo será visible públicamente si está "Disponible".</span>
                    </a>
                </h4>';
                    if ($thisWork['estado'] == -1){ echo'
                        <select class="w-100p" style="border-radius: 4px; background: #f2f5ff;" disabled>
                            <option>Rechazada</option>
                        </select>';
                    } elseif ($thisWork['estado'] == 0){ echo'
                        <select class="w-100p" style="border-radius: 4px; background: #f2f5ff;" disabled>
                            <option>En Revisión</option>
                        </select>';
                    } elseif ($thisWork['estado'] == 2){ echo'
                        <select class="w-100p" style="border-radius: 4px; background: #f2f5ff;" disabled>
                            <option>Completado</option>
                        </select>';
                    } else{ echo'
                        <select name="estadoPub" style="border-radius: 4px; background: #f2f5ff;" class="w-100p">';
                            $estados[-2]="No disponible"; $estados[1]="Disponible";
                            $estados[3]="Completado";
                            optReload($estados, $thisWork['estado']); echo'
                        </select>';
                    } echo '

                </div>';
            }
        ?></div>
    </div>
<!-- FIN DEL CUERPO -->
</form></div></div></body>
<div id="sondoong"></div>
<script>
    a = <?=$lastReqId?>; b = <?=$lastDescId?>;

    function addreq(){
        a++;
        var div = document.createElement('div');
        div.setAttribute('class', 'grid-x');
        div.setAttribute('id', 'reqId'+a);
        div.innerHTML = '<div class="small-11"><input placeholder="Escribe aquí el requisito" name="req['+a+']" style="border-top-left-radius: 4px; border-bottom-left-radius: 4px; background: #f2f5ff;" type="text"/></div><button type="button" class="small-1 red-bg thisIs-Animation" style="margin-bottom: 16px !important; border-top-right-radius: 4px; border-bottom-right-radius: 4px;" onclick="killDiv(\'reqId'+a+'\', \'req\')"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button>';
        document.getElementById('req').appendChild(div);
    }

    function adddiac(){
        b++;

        var div = document.createElement('div');
        div.setAttribute('class', 'acordeon change-Scrolldown');
        div.setAttribute('id', 'descId'+b);
        div.innerHTML = '<input type="radio" name="f-acordeons" id="f'+b+'" checked><label for="f'+b+'" class="acordeon-titulo" style="border-radius: 30px; margin-bottom: 7px;"> <div style="display: inline-block; width: 90%;"> <div class="grid-x"> <div class="small-11"><input class="marg-0 displayBlock" style="background: #ecf6ff00; color: aliceblue; border-top-left-radius: 15px; border-bottom-left-radius: 15px;" placeholder="Escribe aquí el Encabezado" name="sectionTitle['+b+']" type="text"></div> <button type="button" class="small-1 red-bg centr-centro-pag thisIs-Animation" style="border-top-right-radius: 15px; border-bottom-right-radius: 15px;" onclick="killDiv(\'descId'+b+'\', \'dinamic-acs\')"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 18px;"></button> </div> </div> <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down"></label><div class="acordeon-content"> <textarea style="border-radius: 4px;" placeholder="Escribe aquí..." name="sectionContent['+b+']" rows="7"></textarea> </div>';
        document.getElementById('dinamic-acs').appendChild(div);
                        
    }

    function killDiv(nomDiv, padre){
        if (confirm("¿Realmente deseas eliminarlo?\n\nPara confirmar estos cambios debes guardar los cambios.")) {
            var padre = document.getElementById(padre);
            var matarA = document.getElementById(nomDiv);
            padre.removeChild(matarA);
        }
    }<?php

    if (@$cc > 0){ ?>
        function killCat(mi, a, u){
            if (confirm("¿Realmente deseas desvincular la publicación de esta área/agrupador?")) {
                $.ajax({
                    type: 'POST', 
                    url: 'deleteCat.php?mi='+mi+'&a='+a+'&u='+u,
                    data: null,
                    success: function (data){ //window.location.hash = '#focusme';
                        $("#sondoong").html(data);
                    },
                    error: function (data){
                        alert("Ha ocurrido un error de conexión. Por favor intenta nuevamente.");
                    }
                });
            }
        }<?php
    }
?></script>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>