<?php
$here = "profile"; $enfasis_color = "dark"; $uploader=true; $deleteHubContainer=true; $minifier=true; //para el agregador de curriculum
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

$thisAcc = accId_BP($bus, $bridge);
$lastInfo1Key=0; $lastAboutUsKey=0; //para los contadores js

#Actualizar registros
if (!empty($_POST)){ //Actualización y/o creación de...
    #Carga de archivos al servidor (si aplica)
        if (!empty($_FILES['curriculum']['name'])){
            uploadCurriculum($_FILES['curriculum']);
        }
        if (!empty($_FILES['profileImage']['name'])){
            if ($res=upload($_FILES['profileImage'], "imagenes", 2, "profiles", null, "jpg,jpeg,png,bmp,tif,tiff")){
                $newImgName = decodeRes4Single($res);
                $newImgName = mysqli_real_escape_string($accBD, $newImgName);
            }
        }

    #Información Base
        $showName=mysqli_real_escape_string($accBD, htmlspecialchars(trim($_POST['showName'])));
        $confVis=mysqli_real_escape_string($accBD, htmlspecialchars($_POST['confVis']));
        $biography=mysqli_real_escape_string($accBD, htmlspecialchars(trim($_POST['biography'])));
        $newConfArray=mysqli_real_escape_string($accBD, json_encode($_POST['config']));

        if (mysqli_query($accBD, "UPDATE accounts SET profile_showname='$showName', profile_visibility='$confVis', profile_bio='$biography', profile_configs='$newConfArray' WHERE wid='$thisAcc'")){
            echo '<script> showMSG("Datos actualizados correctamente"); </script>';
        } else{
            echo '<script> showMSG("Ha ocurrido un error interno. Es posible que no hayamos podido actualizar correctamente la información de tu perfil."); </script>';
        }
        //$msg="Datos actualizados correctamente"; $msg="Ha ocurrido un error interno. Es posible que no hayamos podido actualizar correctamente la información de tu perfil.";
        //echo "Cargando...";echo '<script>window.location="?msg='.$msg.'&'.$bedge_cadena.'";</script>';

    #Nuevo post
        if (!empty($newPostWriting)){
            $thisIsMe = getAccountId();

            #1.- Sube las Imágenes (si hubieran)
                if (!empty($_FILES['imagenes'])){
                    $res = upload($_FILES['imagenes'], "imagenes", 2, "profiles-posts", null, "jpg,jpeg,png,bmp,tif,tiff");

                    $images = res2csv($res);
                    $images = mysqli_real_escape_string($accBD, $images);
                } else{ $images = null; }

            #2.- Sube el post
                $newPostWriting = mysqli_real_escape_string($accBD, trim($newPostWriting));
                mysqli_query($accBD, "INSERT INTO acc_profile_posts (profile_id, posted_by, fecha_post, estado, content, images) VALUES ('$thisAcc', '$thisIsMe', '$fecha_actual', '1', '$newPostWriting', '$images')");
                $postId = mysqli_insert_id($accBD);

            #3.- Si falló algo al subir el post a la bd, se anulan las imágenes subidas
                if ($postId == null || $postId == 0 && $images != null){
                    explode(";", $images);
                    foreach ($images as $img2Del) {
                        deleteFile($base['img2Del'], 2, "profiles-posts");
                        //unlink(dirname($_SERVER['DOCUMENT_ROOT'], 1).'/cdn2.walktechnology.com/profiles/posts/'.$base['img2Del']);
                    }
                }
        }
}

#Obtener Información del Perfil
    $base = getProfileInfo($thisAcc, 2);
    $dats=json_decode($base['dats'], true, 512, JSON_BIGINT_AS_STRING);

    if (!empty($base['profile_cont'])){
        $dynamic=json_decode($base['profile_cont'], true, 512, JSON_BIGINT_AS_STRING);
    } else{ $dynamic=array(); }

    if (!empty($_POST)){
        #BORRAR CURRICULUM (SI APLICA)
            if (isset($_POST['deleteCurriculum']) && $_POST['deleteCurriculum'] == "yes"){
                if (!empty($dats['cf'])){
                    if (deleteFile($dats['cf'], null, "curriculums") == true){
                        $dats['cf']=null; $datsS=mysqli_real_escape_string($accBD, json_encode($dats));
                        mysqli_query($accBD, "UPDATE accounts SET dats='$datsS' WHERE wid='$thisAcc'");
                    }
                }
            }

    #INFORMACIÓN DE LA EMPRESA
        if (isset($_POST['segmento']) && isset($_POST['anoEstab'])){
            $seg=mysqli_real_escape_string($accBD, htmlspecialchars(trim($_POST['segmento'])));
            $anEst=mysqli_real_escape_string($accBD, htmlspecialchars($_POST['anoEstab']));

            $dats['sg']=$seg; $dats['ae']=$anEst;
            $datsS=mysqli_real_escape_string($accBD, json_encode($dats));
            mysqli_query($accBD, "UPDATE accounts SET dats='$datsS' WHERE wid='$thisAcc'");
        }

        #Información dinámica (BAJAR A DESPUÉS DE QUE SE OBTIENEN LOS DATOS DEL PERFIL)
            #LATERAL
                if (!empty(@$_POST['inf'])){ $nC=0; if (isset($dynamic[1])){ unset($dynamic[1]); }
                    foreach ($_POST['inf'] as $key => $value) {
                        if (!empty($_POST['inf'][$key]) && !empty($_POST['continf'][$key])){ $nC++;
                            $encabezado = htmlspecialchars(trim($_POST['inf'][$key]));
                            $content = htmlspecialchars(trim($_POST['continf'][$key]));
                            
                            $dynamic[1][$nC][0] = $encabezado;
                            $dynamic[1][$nC][1] = $content;
                        }
                    }
                }

            #ABOUT US
                if (!empty(@$_POST['aboutUs'])){ $nC=0; if (isset($dynamic[0])){ unset($dynamic[0]); }
                    foreach ($_POST['aboutUs'] as $key => $value) {
                        if (!empty($_POST['aboutUs'][$key]) && !empty($_POST['aboutUsCont'][$key])){ $nC++;
                            $encabezado = htmlspecialchars(trim($_POST['aboutUs'][$key]));
                            $content = htmlspecialchars(trim($_POST['aboutUsCont'][$key]));
                            
                            $dynamic[0][$nC][0] = $encabezado;
                            $dynamic[0][$nC][1] = $content;
                        }
                    }
                }

            #EXPERIENCIA LABORAL (SOLO PERSONA)
                if (!empty($_POST['xp'])){ $nC=0; if (isset($dynamic[2])){ unset($dynamic[2]); }
                    foreach ($_POST['xp'] as $nid => $xpDat){
                        if (empty($xpDat['Cargo']) OR empty($xpDat['EmpleadorNm']) OR empty($xpDat['DesdeYear'])){ continue; } $nC++;

                        if (!is_numeric($xpDat['DesdeMes'])){ $xpDat['DesdeMes']=1; }
                        elseif ($xpDat['DesdeMes'] <= 0 OR $xpDat['DesdeMes'] > 12){ $xpDat['DesdeMes']=1; }

                        if (!is_numeric($xpDat['HastaMes'])){ $xpDat['HastaMes']=1; }
                        elseif ($xpDat['HastaMes'] < 0 OR $xpDat['HastaMes'] > 12){ $xpDat['HastaMes']=1; }
                        if ($xpDat['HastaMes'] == 0){ $xpDat['HastaYear']=null; }

                        $yearActual=date("Y");
                        if (!is_numeric($xpDat['DesdeYear'])){ $xpDat['DesdeYear']=$yearActual; }
                        elseif ($xpDat['DesdeYear'] < 1900){ $xpDat['DesdeYear']=$yearActual; }
                        elseif ($xpDat['DesdeYear'] > $yearActual){ $xpDat['DesdeYear']=$yearActual; }

                        if (!is_numeric($xpDat['HastaYear'])){ $xpDat['HastaYear']=$yearActual; }
                        elseif ($xpDat['HastaYear'] < 1900){ $xpDat['HastaYear']=$yearActual; }
                        elseif ($xpDat['HastaYear'] > $yearActual){ $xpDat['HastaYear']=$yearActual; }


                        $dynamic[2][$nC][0]=htmlspecialchars(trim($xpDat['DesdeMes']));
                        $dynamic[2][$nC][1]=htmlspecialchars(trim($xpDat['DesdeYear']));
                        $dynamic[2][$nC][2]=htmlspecialchars(trim($xpDat['HastaMes']));
                        $dynamic[2][$nC][3]=htmlspecialchars(trim($xpDat['HastaYear']));
                        $dynamic[2][$nC][4]=htmlspecialchars(trim($xpDat['Cargo']));
                        $dynamic[2][$nC][5]=htmlspecialchars(trim($xpDat['Descripcion']));
                        $dynamic[2][$nC][6]=htmlspecialchars(trim($xpDat['EmpleadorNm']));
                    }
                }

            #GUARDAR CAMBIOS
                $dcont=mysqli_real_escape_string($accBD, json_encode($dynamic));
                mysqli_query($accBD, "UPDATE accounts SET profile_cont='$dcont' WHERE wid='$thisAcc'"); unset($dcont);
    }

    $tipo = $base['tipo']; $name = getName($thisAcc, $tipo);
    $showName = profileShowName($base, $name, $thisAcc);

    $img = profileImg($base);
    if (isset($newImgName) && !empty($newImgName)){ //si se subió una nueva imágen...

        if (!empty($base['profile_image'])){ deleteFile($base['profile_image'], 2, "profiles"); }
        //unlink(dirname($_SERVER['DOCUMENT_ROOT'], 1).'/cdn2.walktechnology.com//'.$base['profile_image']);

        mysqli_query($accBD, "UPDATE accounts SET profile_image='$newImgName' WHERE wid='$thisAcc'");
        $img = $profileImgRoute.$newImgName;

        //echo '<script>window.location="?msg=¡Imágen actualizada exitosamente!&'.$bedge_cadena.'";</script>';
        echo '<script> showMSG("¡Imágen actualizada exitosamente!"); </script>';
    }

    $configs = json_decode($base['profile_configs'], true, 512, JSON_BIGINT_AS_STRING);
    if (!empty($configs)) {
        foreach ($configs as $key => $value) {
            if ($value == 1){
                $cfNm = "configs".$key;
                $$cfNm = "checked";
            }
        }
    }

    if ($mode == "business"){
        $busDat=$dats;
    }

#Definición de variables para gui
    if ($mode == "business"){
        $bioDedicatedImg = "users"; $bioDedicatedTitle = "Sobre Nosotros";
        $bioTitle = "Descripción de la Empresa";
        $opShowFnac = "Fecha de Aniversario";
    } else{
        $bioDedicatedImg="user_s"; $bioDedicatedTitle="Sobre Mí";
        $bioTitle = "Acerca de mí <em>(breve)</em>";
        $opShowFnac = "Fecha de Nacimiento";
    }
?>
<!-- CUERPO -->
<form method="post" action="?<?=$bedge_cadena?>" enctype="multipart/form-data">
    <div class="medium-container">
        <div class="grid-x grid-padding-x">
            <div class="large-8 small-12">
                <h2>Perfil de <b><?=$name?></b></h2>
            </div>
            <div class="large-4 small-12 centr-centro-pag">
                <input type="submit" class="button secondary searcherbtns-formato w-100p thisIs-Animation" style="border-radius: 30px; margin-bottom: 0px; background: darkorange/*cyan*//*aquamarine*/; font-family: Titillium-Bold !important; color: azure/*#c13131*/; border: solid brown;" name="action" value="GUARDAR CAMBIOS">
            </div>
        </div>
    </div>
    <div class="grid-x grid-padding-x">
        <div class="large-4 small-12 pfl-bg" style="border-radius: 15px; background: #4e02bab3 !important;">
            <div class="holder-head" style="background-image: url(<?=$img?>); border-top-right-radius: 15px; border-top-left-radius: 15px;">
                <div class="sombra-inv hh-padding" style="opacity: 1; padding-top: 0 !important; background: linear-gradient(to top, rgba(78,2,186,1) 0%, transparent, transparent);">
                    <textarea name="showName" id="showName" placeholder="Aparecerás como..." class="white-font" style="background: transparent; text-align: right; font-size: 0.93em !important; height: 254px; font-family: Titillium-Bold !important; letter-spacing: .7px !important; line-height: 37px !important;padding-top: 52%;overflow: hidden;"><?=$showName?></textarea>
                    <script>
                        var element=document.getElementById("showName");
                        element.scrollTop = element.scrollHeight;
                    </script>
                </div>
            </div>

            <div class="acordeon change-Scrolldown" style="margin-top: 5px;">
                <input type="checkbox" name="f-acordeons" id="img">
                <label for="img" class="acordeon-titulo center marg-0" style="background: linear-gradient(45deg, #0b006a, transparent);">
                    <img src="<?=$assetsLink?>images/pen.svg" style="height: 19px; margin-top: -5px;">
                    Cambiar Imágen
                </label>
                <div class="acordeon-content">
                    <center><p style="font-size: 1.19em; line-height: .89em; margin-bottom: 15px;">Se recomienda que la imágen sea cuadrada.</p>
                    <input type="file" name="profileImage[]" class="marg-0" style="display: block !important; width: auto;">
                    <input type="submit" class="button primary searcherbtns-formato w-80p bold" style="margin-top: 12px; padding: 5px; display: block; border: 1px solid #fefaff; border-radius: 25px;" name="action" value="SUBIR IMÁGEN"></center>
                </div>
            </div><br>

            <!--<div class="he-tcontent" style="margin-bottom: 11px; line-height: 1.3em;">
                Rubros: <a href="/account/dashboard/sellerBox/ofertas-laborales/postulantes/contratar-Paso1.html" class="white-font wf-hover bold">[ Modificar ]</a><br>
                <b>TECNOLOGÍA</b> &#x25aa; <b>SERVICIOS</b> &#x25aa; <b>ARTÍCULOS VARIOS</b>
            </div>-->

            <p class="he-title"><?=$bioTitle?></p>
            <div class="he-tcontent" style="line-height: 1.4em; letter-spacing: .08px;">
                <textarea name="biography" style="border-radius: 7px;" rows="6" placeholder="Opcional"><?=$base['profile_bio']?></textarea>
            </div>

            <p class="he-title"><img src="<?=$assetsLink?>images/info-circle.svg" style="height: 23px; margin-top: -5px;"> &nbsp;Información <em>(opcional)</em></p>
            <div class="he-tcontent" style="line-height: 1.4em; letter-spacing: .08px;" id="infos"><?php
                if ($mode == "business"){
                    echo'<b>Segmento (Tamaño de la Empresa):</b><br>
                    <select name="segmento" style="border-radius: 4px; background: #f0f8ffe6 !important;">';
                        $segmentos[0]="Pyme (Micro Empresas)"; $segmentos[1]="Medianas Empresas"; $segmentos[2]="Grandes Empresas";
                        $selected=@$busDat['sg']; optReload($segmentos, $segmento); echo'
                    </select><br>';

                    if (@$busDat['ae'] == 0){ $ano=null; }
                    else{ $ano=$busDat['ae']; } echo'

                    <b>Año de Establecimiento:</b><br>
                    <input type="number" class="marg-0" style="border-radius: 4px; background: #f0f8ffe6 !important;" name="anoEstab" value="'.$ano.'"><br>';
                }
                if (!empty(@$dynamic[1])) { echo"<br>";
                    foreach ($dynamic[1] as $reg_id => $passing1){ echo'
                        <input type="text" name="inf['.$reg_id.']" value="'.$dynamic[1][$reg_id][0].'"  style="margin: 0; border-top-left-radius: 6px; border-top-right-radius: 6px;" placeholder="Encabezado (Eliminaremos esto si lo dejas en blanco)">
                        <textarea name="continf['.$reg_id.']" rows="1" style="border-bottom-right-radius: 6px; border-bottom-left-radius: 6px;" placeholder="Contenido (Eliminaremos esto si lo dejas en blanco)">'.$dynamic[1][$reg_id][1].'</textarea><br>';
                    } $lastInfo1Key=$reg_id;
                }
                ?><input type="button" class="button secondary bold-hover w-100p dinamic_bp-btn" onClick="addinfos()" value="Agregar Espacio" style="display: block !important;" />
            </div>
        </div>
        <div class="large-8 small-12 cell">
            <div class="acordeon change-Scrolldown" style="margin-top: 5px;">
                <input type="radio" name="f-acordeons" id="p3">
                <label for="p3" class="acordeon-titulo" style="border-radius: 7px; margin-bottom: 0px;">
                    <img src="<?=$assetsLink?>images/tools.svg" style="height: 23px; margin-top: -5px; margin-right: 7px;">
                    Configuraciones y Preferencias
                    <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                </label>
                <div class="acordeon-content usecheckbox">
                    <b>Visibilidad del perfil:</b><br>
                    <select name="confVis" style="border-radius: 4px; background: #f0f8ffe6 !important;"><?php
                        $cVis[1]="Público"; $cVis[0] = "Privado (no mostrar)";
                        echo optReload($cVis, $base['profile_visibility']);
                    ?></select><br>

                    <b>¿Permitir que usuarios me envíen mensajes?:</b><br>
                    <select name="config[allowMessages]" style="border-radius: 4px; background: #f0f8ffe6 !important;"><?php
                        $sMes[1]="Sí"; $sMes[0] = "No";
                        echo optReload($sMes, $configs['allowMessages']);
                    ?></select><br>

                    <b>Mostrar / Hacer público:</b><br><?php
                    //<input type="checkbox" name="config[showMail]" id="show4" value="1" <?=$configsshowMail.'>
                    //<label class="w-100p" for="show4">Correo Electrónico</label> ?>
                    <input type="checkbox" name="config[showPhone]" id="show2" value="1" <?=@$configsshowPhone?>>
                    <label class="w-100p" for="show2">Número de Teléfono</label><?php
                    //<input type="checkbox" name="config[showFechaNac]" id="show3" value="1" '.$configsshowFechaNac.'>
                    //<label class="w-100p" for="show3">'.$opShowFnac.'</label>

                    if ($mode == "business"){
                        echo'<input type="checkbox" name="config[showSucs]" id="show1" value="1" '.@$configsshowSucs.'>
                        <label class="w-100p" for="show1">Sucursales y Horarios</label>';
                    }
                    if ($mode == "persona"){
                        echo'<input type="checkbox" name="config[showOrigNacionality]" id="show5" value="1" '.@$configsshowOrigNacionality.'>
                        <label class="w-100p" for="show5">Nacionalidad de Origen</label><br>

                        <input type="checkbox" name="config[showCurriculum]" id="show6" value="1" '.@$configsshowCurriculum.'>
                        <label class="w-100p" for="show6">Curriculum <em>(solo si subiste uno)</em></label><br>';
                    }

                ?></div>
            </div>
            <div class="acordeon change-Scrolldown" style="margin-top: 5px;">
                <input type="radio" name="f-acordeons" id="p1">
                <label for="p1" class="acordeon-titulo" style="border-radius: 7px; margin-bottom: 0px;">
                    <img src="<?=$assetsLink?>images/<?=$bioDedicatedImg?>.svg" style="height: 23px; margin-top: -5px; margin-right: 7px;">
                    <?=$bioDedicatedTitle?>
                    <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                </label>
                <div class="acordeon-content" id="AbUs">
                    <center><button type="button" class="button secondary bold-hover w-50p dinamic_bp-btn thisIs-Animation" onClick="addAboutUs()" style="display: block !important; font-family: Titillium-Bold !important; font-size: 1.12em; border: solid mediumvioletred;"><img src="<?=$assetsLink?>images/plus-dark.svg" style="height: 23px; margin-top: -4px;">&nbsp; Añadir Sección</button></center><?php

                    if (!empty(@$dynamic[0])) {
                        foreach ($dynamic[0] as $reg_id => $passing2){ echo'
                            <div id="mimimi'.$reg_id.'"><div class="grid-x"><div class="large-11 small-10"> <input type="text" name="aboutUs['.$reg_id.']" value="'.$dynamic[0][$reg_id][0].'" placeholder="Encabezado (Eliminaremos esto si lo dejas en blanco)" style="display: block !important;border-top-left-radius: 6px;/*border-top-right-radius: 6px;*/border-bottom: solid blue !important; background: #f0f8ffe6 !important; border: solid darkblue; border-right: none;" class="marg-0"> </div><div class="large-1 small-2 centr-centro-pag thisIs-Animation" onclick="deleteMev2('.$reg_id.')" style="border-top-right-radius: 6px; background: red; border: solid darkblue; border-bottom: solid blue !important;"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 19px;"></div></div><!--<hr style="margin: 5px auto;">-->
                            <textarea name="aboutUsCont['.$reg_id.']" rows="3" style="border-bottom-left-radius: 6px;border-bottom-right-radius: 6px; background: #f0f8ffe6 !important; border-top: none !important; border: solid darkblue;" placeholder="Contenido (Eliminaremos esto si lo dejas en blanco)">'.$dynamic[0][$reg_id][1].'</textarea>';
                        } $lastAboutUsKey=$reg_id;
                    }

                ?></div>
            </div><?php if ($mode == "persona"){ ?>

            <div class="acordeon change-Scrolldown" style="margin-top: 5px;">
                <input type="radio" name="f-acordeons" id="p4">
                <label for="p4" class="acordeon-titulo" style="border-radius: 7px; margin-bottom: 0px;">
                    <img src="<?=$assetsLink?>images/briefcase.svg" style="height: 23px; margin-top: -5px; margin-right: 7px;">
                    Experiencia Laboral y Curriculum
                    <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                </label>
                <div class="acordeon-content" id="xpace">
                    <div class="sp-box h5 invisible">
                        Si postulas y eres contratado a través de Walk Technology, el empleo aparecerá automáticamente aquí, por lo que no es necesario que lo agregues manualmente.
                    </div>
                    <div class="grid-x grid-padding-x">
                        <div class="large-6 small-12 cell"><?php
                            $sRes=$dats;

                            if (!empty($sRes['cf'])){ ?>
                                <div class="grid-x" style="margin: 0 0 1rem 0 !important; ">
                                    <div class="small-10">
                                        <a href="<?=$curriculum_dir.$sRes['cf']?>" target="blank_" class="button secondary bold-hover w-100p marg-0 thisIs-Animation" style="border: 1px solid transparent !important; padding: 7px 9px !important; border-top-left-radius: 10px; border-bottom-left-radius: 10px;font-size: 1.1em; font-family: Titillium-Bold;">
                                            <img src="<?=$assetsLink?>images/download-dark.svg" style="height: 17px; margin-top: -3px;">&nbsp; <span class="dark-font df-hover">Descargar Curriculum</span>
                                        </a>
                                    </div>
                                    <div class="small-2">
                                        <button onclick="document.getElementById('deleteCurriculum').setAttribute('name', 'deleteCurriculum');" type="submit" class="button secondary searcherbtns-formato marg-0 thisIs-Animation" style="background: red;width: 100%;padding: 6px;display: block;border-top-right-radius: 10px; border-bottom-right-radius: 10px;font-family: Titillium-Bold !important;" name="action">
                                            <img src="<?=$assetsLink?>images/times.svg" style="height: 20px; margin-top: -3px;">
                                        </button>
                                        <input type="hidden" id="deleteCurriculum" value="yes">
                                    </div>
                                </div><?php
                            } else{ ?>
                                <div class="acordeon change-Scrolldown" style="margin-top: 1px;">
                                    <input type="checkbox" name="f-acordeons" id="upCurriculum">
                                    <label for="upCurriculum" class="button secondary bold-hover w-100p noDisplay_onChecked thisIs-Animation" style="margin: 0 0 1rem 0 !important; border: 1px solid transparent !important; padding: 7px 9px !important; border-radius: 10px; font-size: 1.1em; font-family: Titillium-Bold;">
                                        <img src="<?=$assetsLink?>images/upload-dark.svg" style="height: 17px; margin-top: -3px;">&nbsp; <span class="dark-font df-hover">Subir mi curriculum</span>
                                    </label>
                                    <div class="acordeon-content" style="background-color: transparent !important; margin-top: -2px !important;">
                                        <center><h5 class="marg-0" style="margin-bottom: 10px !important;line-height: 24px;letter-spacing: .2px;font-family: Titillium-Regular;">De forma predeterminada, el curriculum no se hará público.<br><u>Si postulas a algún empleo</u> en Walk, <!--solo--> el o los empleadores podrán verlo.</h5>
                                        <input name="curriculum[]" type="file" class="marg-0" style="display: block !important; width: auto;">
                                        <input type="submit" class="button secondary searcherbtns-formato w-80p bold" style="margin-top: 12px;padding: 8px;display: block;border-radius: 17px;font-family: Titillium-Bold !important;" name="action" value="SUBIR"></center>
                                    </div>
                                </div><?php
                            } ?>
                        </div>
                        <div class="large-6 small-12 cell">
                            <center><button type="button" class="button primary bold-hover w-100p thisIs-Animation" onclick="addXP()" style="font-size: 1.012em; padding: 7px 9px; border-radius: 10px; display: block; border: 1px solid #fefaff; font-size: 1.1em; font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/plus.svg" style="height: 17px; margin-top: -3px;">&nbsp; Añadir un Trabajo / Experiencia</button></center>
                        </div>
                    </div><br><?php $xpMold1='

                    <div style="background: #003b9dad/*#00c6d5ad/*#00008bad*/; padding: 3px 16px; border-radius: 9px; border: solid midnightblue; margin-bottom: 30px;" id="heathen'; $xpMold2='">
                        <a onclick="deleteMe('; $xpMold3=')" class="thisIs-Animation" style="position: relative;float: right;z-index: 100;margin-top: -15px;margin-right: -27px;"><img src="'.$assetsLink.'images/times.svg" style="height: 25px;"></a>
                        <div class="grid-x grid-padding-x">
                            <label class="large-6 small-12 cell" style="font-size: 1.19em; display: block !important;"><b>Desde</b>
                                <center><div class="grid-x grid-padding-x w-100p">
                                    <select name="xp['; $xpMold4='][DesdeMes]" class="marg-0 small-9" style="background: #f0f8ffe6 !important; border-top-left-radius: 7px; border-bottom-left-radius: 7px;" required>';
                                        $months[0]="Aún tengo el puesto / Mes";
                                        $months[1]="Enero"; $months[2]="Febrero"; $months[3]="Marzo"; $months[4]="Abril"; $months[5]="Mayo"; $months[6]="Junio"; $months[7]="Julio"; $months[8]="Agosto"; $months[9]="Septiembre"; $months[10]="Octubre"; $months[11]="Noviembre"; $months[12]="Diciembre";
                                        $monthsG=$months; unset($months[0]);
                                        
                                        $xpMold5=optReload4Return($months, @$seleccionado, null); $xpMold6='
                                    </select>
                                    <input type="number" name="xp['; $xpMold7='][DesdeYear]" value="'; $xpMold8='" class="small-3" placeholder="Año" style="display: block;background: #f0f8ffe6 !important;border-top-right-radius: 7px; border-bottom-right-radius: 7px;" required>
                                </div></center>
                            </label>

                            <label class="large-6 small-12 cell" style="font-size: 1.19em; display: block !important;"><b>Hasta</b> <a class="tipDoor">
                                    <img src="'.$assetsLink.'images/question-circle-white.svg" style="margin-top: -3px;">
                                    <span class="dark-font tipContent">Si aún trabajas en esto, puedes dejar este espacio sin contestar.</span>
                                </a>
                                <center><div class="grid-x grid-padding-x w-100p">
                                    <select name="xp['; $xpMold9='][HastaMes]" class="marg-0 small-9" style="background: #f0f8ffe6 !important; border-top-left-radius: 7px; border-bottom-left-radius: 7px;">';
                                        $xpMold10=optReload4Return ($monthsG, @$seleccionado, null); $xpMold11='
                                    </select>
                                    <input type="number" name="xp['; $xpMold12='][HastaYear]" value="'; $xpMold13='" class="small-3" placeholder="Año" style="display: block;background: #f0f8ffe6 !important;border-top-right-radius: 7px; border-bottom-right-radius: 7px;">
                                </div></center>
                            </label>

                            <label class="small-12 cell" style="font-size: 1.19em; display: block !important;"><b>¿Cuál fue tu cargo?</b> <a class="tipDoor">
                                    <img src="'.$assetsLink.'images/question-circle-white.svg" style="margin-top: -3px;">
                                    <span class="dark-font tipContent">Usa el espacio de abajo para describir y agregar cualquier detalle (se recomienda que sea breve y "directo al grano").</span>
                                </a>
                                <input type="text" name="xp['; $xpMold14='][Cargo]" value="'; $xpMold15='" placeholder="Cargo (Ej. Asistente de Oficina)" style="display: block;background: #f0f8ffe6 !important; border-top-left-radius: 9px; border-top-right-radius: 9px; margin-bottom: 0; border-bottom: solid blue !important;">
                                <textarea name="xp['; $xpMold16='][Descripcion]" placeholder="Descripción, resumen del puesto (Ej. Fue un trabajo part-time, etc.)" style="display: block;background: #f0f8ffe6 !important; border-bottom-left-radius: 9px; border-bottom-right-radius: 9px;">'; $xpMold17='</textarea>
                            </label>

                            <label class="small-12 cell" style="font-size: 1.19em; display: block !important;"><b>¿Para quién trabajaste?</b> <em>(opcional)</em> <a class="tipDoor">
                                    <img src="'.$assetsLink.'images/question-circle-white.svg" style="margin-top: -3px;">
                                    <span class="dark-font tipContent">Si el trabajo es/era independiente, no es necesario que contestes a esto.<br><br>Si trabajaste de forma dependiente, se recomienda que contestes esto para que quién vea tu perfil tenga una referencia.</span>
                                </a><center><input type="text" name="xp['; $xpMold18='][EmpleadorNm]" value="'; $xpMold19='" placeholder="Ej. Librería Era Nueva" onchange="askProfiles()" style="display: block;background: #f0f8ffe6 !important; border-radius: 7px;"></center>
                            </label>
                        </div>
                    </div>'; $id=0;

                    if (!empty(@$dynamic[2])){
                        foreach ($dynamic[2] as $id => $xpCt){
                            //5 y 10 son los meses
                            echo $xpMold1.$id.$xpMold2.$id.$xpMold3.$id.$xpMold4.$id.optReload4Return($months, $xpCt[0], null).$xpMold6.$id.$xpMold7.$xpCt[1].$xpMold8.$id.$xpMold9.optReload4Return($monthsG, $xpCt[2], null).$xpMold11.$id.$xpMold12.$xpCt[3].$xpMold13.$id.$xpMold14.$xpCt[4].$xpMold15.$id.$xpMold16.$xpCt[5].$xpMold17.$id.$xpMold18.$xpCt[6].$xpMold19;
                        }
                    }
                    
                    ?><script>
                        function deleteMe(id){
                            if (confirm("¿Estás segur@ que deseas eliminar esto?") == true) {
                                document.getElementById("heathen"+id).innerHTML="";
                                document.getElementById("heathen"+id).removeAttribute("style");
                            }
                        }

                        function askProfiles(){
                            //alert("123");
                        }

                        var xp=<?=$id?>;
                        function addXP(){ xp++;
                            var div = document.createElement('div');
                            div.setAttribute("id", "subxpace"+xp);
                            document.getElementById('xpace').appendChild(div);
                            document.getElementById("subxpace"+xp).innerHTML='<?=minify_html($xpMold1)?>'+xp+'<?=minify_html($xpMold2)?>'+xp+'<?=minify_html($xpMold3)?>'+xp+'<?=minify_html($xpMold4)?>'+xp+'<?=minify_html($xpMold5).minify_html($xpMold6)?>'+xp+'<?=minify_html($xpMold7).minify_html($xpMold8)?>'+xp+'<?=minify_html($xpMold9).minify_html($xpMold10).minify_html($xpMold11)?>'+xp+'<?=minify_html($xpMold12).minify_html($xpMold13)?>'+xp+'<?=minify_html($xpMold14).minify_html($xpMold15)?>'+xp+'<?=minify_html($xpMold16).minify_html($xpMold17)?>'+xp+'<?=minify_html($xpMold18).minify_html($xpMold19)?>';
                        }
                    </script>
                </div>
            </div>

            <?php } ?><div class="acordeon change-Scrolldown" style="margin-top: 5px;">
                <input type="radio" name="f-acordeons" id="p2" checked>
                <label for="p2" class="acordeon-titulo" style="border-radius: 7px; margin-bottom: 0px;">
                    <img src="<?=$assetsLink?>images/newspaper.svg" style="height: 23px; margin-top: -5px; margin-right: 7px;">
                    Publicaciones y Seguidores
                    <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                </label>
                <div class="acordeon-content">
                    <div class="grid-x grid-padding-x">
                        <div class="large-7 small-12">
                            <div class="acordeon change-Scrolldown" style="margin-top: 5px;">
                                <input type="checkbox" name="f-acordeons" id="newPost">
                                <label for="newPost" class="button secondary bold-hover w-50p dinamic_bp-btn noDisplay_onChecked" style="text-align: right; margin: 0 0 1rem 0 !important; border: 1px solid transparent !important; padding: 7px 9px !important; border-radius: 0 !important; border-top-right-radius: 15px !important; border-bottom-right-radius: 15px !important;">
                                    <img src="<?=$assetsLink?>images/edit.svg" style="height: 15px; margin-top: -3px;"> <span class="dark-font df-hover">Nueva Publicación</span>
                                </label>
                                <div class="acordeon-content post-editor" style="background-color: transparent !important;" id="ups">
                                    <h5 class="marg-0">Escribe aquí el contenido de la publicación:</h5>
                                    <textarea name="newPostWriting" style="border-radius: 7px !important;" rows="5" placeholder="Escribe aquí el contenido de la publicación"></textarea>

                                    <div class="grid-x">
                                        <div class="large-6 small-12 centr-centro-pag">
                                            <input type="button" class="button primary bold-hover w-80p" id="add_Uploader()" onclick="addUploader()" value="Añadir Imágen" style="font-size: 1.012em; padding: 7px 9px; border-radius: 10px; display: block; border: 1px solid #fefaff;">
                                        </div>
                                        <div class="large-6 small-12 centr-centro-pag">
                                            <input type="submit" name="action" value="PUBLICAR" class="button secondary bold-hover w-80p" style="font-size: 1.012em; padding: 7px 9px; border-radius: 10px; display: block;">
                                        </div>
                                    </div>
                                </div>
                            </div><?php
                            posts(1, $thisAcc, 15, $bedge_cadena);
                        ?></div>
                        <div class="large-5 small-12 cell">
                            <div class="white-font">
                                <h5 class="bold prs-padding" style="padding-left: 0 !important;">SEGUIDORES</h5>
                                <div class="post-editor" style="margin: 0 !important; max-height: 370px !important; padding: 0 4px;"><?php
                                    if ($base['followers'] == 0){ echo'<center><h5><b>Lo sentimos, nadie te sigue 👻</b></h5></center>'; }
                                    else{  echo'<center><h5>Tienes <b>'.$base['followers'].'</b> seguidores</h5></center>'; }
                                    //$chkFollowers=mysqli_query($accBD, "SELECT reg_id, id_seguidor, estado FROM acc_profile_followers WHERE profile_seguido='$thisAcc'");
                                    //while ($follower = mysqli_fetch_assoc($chkFollowers)) {
                                    //    $finfo = getProfileInfo($follower['id_seguidor'], 1);
                                    //    $a2 = '<a class="white-font bold-hover" href="/profile/?id='.encode($follower['id_seguidor']).'" target="blank_">';
                                    //    echo'<div class="post white-font">
                                    //        <div class="grid-x">
                                    //            <div class="small-4">
                                    //                '.$a2.'
                                    //                    <img src="'.profileImg($finfo).'" style="max-width: 100%;">
                                    //                </a>
                                    //            </div>
                                    //            <div class="small-8" style="padding-left: 10px;">
                                    //                <h5 class="bold marg-0" style="line-height: 19px !important;">'.$a2.''.profileShowName($finfo, null, $follower['id_seguidor']).'</a></h5>
                                    //                '.$a2.'
                                    //                    <img src="'.$assetsLink.'images/user_s.svg" style="height: 17px;">
                                    //                    Ver perfil
                                    //                </a>'; //<br>
                                    //                if ($follower['estado'] == 1){
                                    //                    //echo'<a class="white-font bold-hover" href="foBanUtility.php?ban='.encode($follower['id_seguidor']).'&rg='.encode($follower['reg_id']).'&'.$bedge_cadena.'">
                                    //                    //<img src="'.$assetsLink.'images/ban.svg" style="height: 17px;">
                                    //                    //Bloquear';
                                    //                } elseif ($follower['estado'] == -1){
                                    //                    //echo'<a class="white-font bold-hover" href="foBanUtility.php?ban='.encode($follower['id_seguidor']).'&rg='.encode($follower['reg_id']).'&'.$bedge_cadena.'">
                                    //                    //<img src="'.$assetsLink.'images/unlock-alt.svg" style="height: 17px;">
                                    //                    //Desbloquear';
                                    //                } echo'
                                    //                </a>
                                    //            </div>
                                    //        </div>
                                    //    </div>'; $ofFs=true;
                                    //}
                                    //if (!isset($ofFs)){ echo'<center><h5>Lo sentimos, nadie te sigue 👻</b></h5></center>'; }
                                    //else{ echo'<a href="add-edit-post.html" class="button secondary w-100p bold-hover invisible" style="font-size: 1.25em; padding: 9px 0;">Ver Más</a>'; }
                                ?></div><?php

                                if ($mode == "persona" && isset($cerdosVoladores)){
                                    echo'<h5 class="bold prs-padding" style="padding-left: 0 !important;">A LOS QUE SIGO</h5>
                                    <div class="post-editor" style="margin: 0 !important; max-height: 370px !important;">';

                                        $following=json_decode($base['following'], true, 512, JSON_BIGINT_AS_STRING);
                                        if (empty($following)){ echo'
                                            <center><h5>Aún no sigues a alguien...<br>(<b>¡VE A DIVERTIRTE 👀🌑🐺!</b>)</h5></center>';
                                        } else{
                                            $finfo = getProfileInfo($follower['profile_seguido'], 1);
                                            $a2 = '<a class="white-font bold-hover" href="/profile/?id='.encode($follower['profile_seguido']).'" target="blank_">';
                                            echo'<div class="post white-font">
                                                <div class="grid-x">
                                                    <div class="small-4">
                                                        '.$a2.'
                                                            <img src="'.profileImg($finfo).'" style="max-width: 100%;">
                                                        </a>
                                                    </div>
                                                    <div class="small-8" style="padding-left: 10px;">
                                                        <h5 class="bold marg-0">'.$a2.''.profileShowName($finfo, null, $follower['profile_seguido']).'</a></h5>
                                                        '.$a2.'
                                                            <img src="'.$assetsLink.'images/user_s.svg" style="height: 17px;">
                                                            Ver perfil
                                                        </a><br>
                                                        <a class="white-font bold-hover" href="/profile/?id='.encode($follower['profile_seguido']).'&app=followAct&return2='.base64_encode("/account/dashboard/profile/?msg=Has dejado de seguir ese perfil.&".$bedge_cadena).'"">
                                                            <img src="'.$assetsLink.'images/hand-middle-finger-white.svg" style="height: 17px;">
                                                            Dejar de seguir
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                            <a href="add-edit-post.html" class="button secondary w-100p bold-hover invisible" style="font-size: 1.25em; padding: 9px 0;">Ver Más</a>';
                                        } //$chkFollowers=mysqli_query($accBD, "SELECT reg_id, profile_seguido, estado FROM acc_profile_followers WHERE id_seguidor='$thisAcc'");
                                        //while ($follower = mysqli_fetch_assoc($chkFollowers)){ if ($follower['estado'] == 1){ } } if (!isset($ofMFs)){ no sigues a nadie } else{ echo'ver más btn'; }
                                    echo'</div>';
                                }
                            ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<!-- FIN DEL CUERPO -->
</div></div>

<!--<div class="modal" id="modal1">
    <a href="#1234523" class="close">X</a>
    <div class="content">
        <a href="#modal4" class="controller"><img src="<?=$assetsLink?>images/chevron-left-white.svg"></a>
        <a href="#modal2"><img src="//lorempixel.com/325/698"></a>
        <a href="#modal2" class="controller"><img src="<?=$assetsLink?>images/chevron-right-white.svg"></a>
    </div>
</div>
<div class="modal" id="modal2">
    <a href="#1234523" class="close">X</a>
    <div class="content">
        <a href="#modal1" class="controller"><img src="<?=$assetsLink?>images/chevron-left-white.svg"></a>
        <a href="#modal3"><img src="//lorempixel.com/136/789"></a>
        <a href="#modal3" class="controller"><img src="<?=$assetsLink?>images/chevron-right-white.svg"></a>
    </div>
</div>
<div class="modal" id="modal3">
    <a href="#1234523" class="close">X</a>
    <div class="content">
        <a href="#modal2" class="controller"><img src="<?=$assetsLink?>images/chevron-left-white.svg"></a>
        <a href="#modal4"><img src="//lorempixel.com/725/325"></a>
        <a href="#modal4" class="controller"><img src="<?=$assetsLink?>images/chevron-right-white.svg"></a>
    </div>
</div>-->

<script>
    a = <?=@$lastInfo1Key?>; b = <?=@$lastAboutUsKey?>;

    function addinfos() { a++;
        var div = document.createElement('span');
        div.innerHTML = '<input type="text" name="inf[' + a + ']" placeholder="Encabezado" style="margin: 0; border-top-left-radius: 6px; border-top-right-radius: 6px;"><textarea style="border-bottom-right-radius: 6px; border-bottom-left-radius: 6px;" name="continf[' + a + ']" rows="1" placeholder="Contenido (breve)"></textarea><br>';
        document.getElementById('infos').appendChild(div);
    }
    
    function addAboutUs() { b++;
        var div = document.createElement('span');
        div.innerHTML = '<div id="mimimi' + b + '"><div class="grid-x"><div class="large-11 small-10"> <input type="text" name="aboutUs[' + b + ']" placeholder="Encabezado" style="display: block !important;border-top-left-radius: 6px;/*border-top-right-radius: 6px;*/border-bottom: solid blue !important; background: #f0f8ffe6 !important; border: solid darkblue; border-right: none;" class="marg-0"> </div><div class="large-1 small-2 centr-centro-pag thisIs-Animation" onclick="deleteMev2(' + b + ')" style="border-top-right-radius: 6px; background: red; border: solid darkblue; border-bottom: solid blue !important;"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 19px;"></div></div><!--<hr style="margin: 5px auto;">--><textarea name="aboutUsCont[' + b + ']" rows="3" placeholder="Contenido" style="border-bottom-left-radius: 6px;border-bottom-right-radius: 6px; background: #f0f8ffe6 !important; border-top: none !important; border: solid darkblue;"></textarea>';
        document.getElementById('AbUs').appendChild(div);
    }
    function deleteMev2(id){
        if (confirm("¿Estás segur@ que deseas eliminar esta información?") == true) {
            document.getElementById("mimimi"+id).innerHTML="";
        }
    }

    function addUploader(){
        var div = document.createElement('div');
        div.innerHTML = '<input type="file" name="imagenes[]" multiple="multiple" style="display: block; margin-bottom: 6px;">';
        document.getElementById('ups').appendChild(div);
    }
</script>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>