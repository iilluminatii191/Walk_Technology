<?php
$here = "network"; $var = "net-marcas-alt"; $js[1] = "sorttable"; $uploader=true; $deleteHubContainer=true; $notExtract=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

if ((!empty($_POST) && !empty($_POST['new_marca'])) OR !empty($_FILES['new_logo']) OR !empty($_FILES['logo2'])){
    //SUBIR IMÁGEN
    $newImgQ=null;
    if (!empty($_FILES['new_logo']['name'][0])){
        //DESTROZAR LOGO ANTERIOR SI LA MARCA YA ESTABA AGREGADA (DEBE HACERSE PRIMERO PARA NO QUEDARNOS CON EL CACHO SI NO SE PUDO ELIMINAR A LA PRIMERA)
            if (isset($_GET['m'])) {
                $m=mysqli_real_escape_string($alienBD, htmlspecialchars(decode(trim($_GET['m']))));
                $g=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT img FROM pr_marcas WHERE marcid='$m' AND owner='$account'"));
                if (!empty($g['img'])){
                    deleteFile($g['img'], 1, "marcas");
                }
            }

        //SUBIR NUEVO LOGO
        $res=upload($_FILES['new_logo'], "imagenes", 1, "marcas", null, "limit1");
        foreach ($res as $fileName => $estadoUp){
            if ($estadoUp == true){
                $newImgQ.=", img='$fileName'";
            }
            break;
        }
    }

    #IMÁGEN 2 (falta verificación plan)
        if (!empty($_FILES['logo2']['name'][0]) && !empty(@$_GET['m'])){
            $m=mysqli_real_escape_string($alienBD, htmlspecialchars(decode(trim($_GET['m']))));
            $g=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT img2 FROM pr_marcas WHERE marcid='$m' AND owner='$account'"));

            //SUBIR NUEVO LOGO
            if (empty($g)){
                echo '<script> showMSG("Debes seleccionar una marca para subir un logo secundario."); </script>';
            } else{
                if (!empty($g['img2'])){
                    deleteFile($g['img2'], 1, "marcas");
                }

                $res=upload($_FILES['logo2'], "imagenes", 1, "marcas", null, "limit1");
                foreach ($res as $fileName => $estadoUp){
                    if ($estadoUp == true){
                        $newImgQ.=", img2='$fileName'";
                    }
                    break;
                }
            }
        }

    if (@$_POST['killLogo2'] == true && empty($_FILES['logo2']['name'][0])){
        if (isset($_GET['m'])) {
            $m=mysqli_real_escape_string($alienBD, htmlspecialchars(decode(trim($_GET['m']))));
            $g=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT img2 FROM pr_marcas WHERE marcid='$m' AND owner='$account'"));

            if (!empty($g['img2'])){
                if (deleteFile($g['img2'], 1, "marcas")){
                    $newImgQ.=", img2=''";
                }
            }
        }
    }

    //guardar cambios
        $marca=mysqli_real_escape_string($alienBD, htmlspecialchars(trim($_POST['new_marca'])));
        $label=mysqli_real_escape_string($alienBD, htmlspecialchars(trim($_POST['label'])));
        $descrip=mysqli_real_escape_string($alienBD, htmlspecialchars(trim($_POST['descrip'])));

    if (isset($_GET['m'])) {
        $m=mysqli_real_escape_string($alienBD, intval(htmlspecialchars(decode(trim($_GET['m'])))));
        $color=mysqli_real_escape_string($alienBD, htmlspecialchars(trim($_POST['color'])));
        $color2=mysqli_real_escape_string($alienBD, htmlspecialchars(trim($_POST['color2'])));
        $size=mysqli_real_escape_string($alienBD, htmlspecialchars(trim($_POST['size'])));

        if (mysqli_query($alienBD, "UPDATE pr_marcas SET marca='$marca', lc='$label', descripcion='$descrip', color='$color', colorb='$color2', size='$size'$newImgQ WHERE marcid='$m' AND owner='$account' AND estado=1")){
            //exit('<script>window.location.href="?msg=Cambios guardados correctamente.&'.$bedge_cadena.'&m='.htmlspecialchars($_GET['m']).'"; </script>'); //../
            echo '<script> showMSG("Cambios guardados correctamente"); </script>';
        } else{
            //exit('<script>window.location.href="../?msg=Ha ocurrido un error al registrar los cambios. Por favor intenta nuevamente más tarde.&'.$bedge_cadena.'"; </script>');
            echo '<script> showMSG("Ha ocurrido un error al registrar los cambios. Por favor intenta nuevamente más tarde."); </script>';
        }
    } else{
        if (mysqli_query($alienBD, "INSERT INTO pr_marcas (marca, img, lc, descripcion, creado_el, owner) VALUES ('$marca', '$fileName', '$label', '$descrip', '$fecha_actual', '$account')")){
            exit('<script>window.location.href="?msg=Marca registrada correctamente.&'.$bedge_cadena.'&m='.htmlspecialchars(encode(mysqli_insert_id($alienBD))).'";</script>'); //../
        } else{
            //exit('<script>window.location.href="../?msg=Ha ocurrido un error al registrar la marca. Por favor intenta nuevamente más tarde.&'.$bedge_cadena.'";</script>');
            echo '<script> showMSG("Ha ocurrido un error al registrar la marca. Por favor intenta nuevamente más tarde."); </script>';
        }
    }
}

$title="AGREGAR"; $logoUp="Subir";
if (isset($_GET['m'])){
    $m=mysqli_real_escape_string($alienBD, htmlspecialchars(decode(trim($_GET['m']))));
    $g=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT marcid, marca, img, img2, c_bg, descripcion, lc, color, colorb, size, linkin FROM pr_marcas WHERE marcid='$m' AND owner='$account' AND estado=1"));
    if (!empty($g)){ $ok=1;
        $title="MODIFICAR"; $logoUp="Actualizar";
        $marcaNm=$g['marca'];
        if (empty($g['img'])){ $logo=$errImg_link; }
        else{ $logo=$marcaImg_dir.$g['img']; }
    }
}
?>

<div class="medium-container">
    <div class="grid-x">
        <div class="large-5 small-12">
            <a href="../?<?=$bedge_cadena?>" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: -3px;">« Volver a la lista</a>
            <h2 style="font-family: Titillium-Bold;"><?=$title?> MARCA</h2>
        </div><?php
        if (isset($ok)){ ?>
            <div class="large-7 small-12" style="text-align: right; padding: 5px 2%;">
                <h4>¿Necesitas registrar <u>LEGALMENTE</u> tu marca?</h4>

            </div><?php
        } ?>
    </div>
    <br>

    <form action="" method="post" enctype="multipart/form-data" style="background: #00017494;padding: 13px 7px;border-radius: 9px;">
        <div class="grid-x grid-padding-x"><?php
            $opts[0]="No"; $opts[1]="Sí"; //opciones de refuerzo visual
            $refuerzoVisual_INPUT='<b class="h5 marg-0" style="font-family: Titillium-Regular;">Activar refuerzo visual&nbsp; <a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 23px; margin-top: -6px;">
                <span class="dark-font tipContent">Si el nombre de la marca no está implicito en el logo, o el logo no es claro, puedes activar esta opción para que aparezca el nombre de la marca sobre el logo en los resultados de la búsqueda (si no tienes logo se activará <!--por defecto-->de todas formas el refuerzo visual).</span>
            </a></b>
            <select name="label" class="w-100p" style="border-radius: 4px;">'
                .optReload4Return($opts, @$g['lc'], null).'
            </select>';

            if (isset($ok)){ ?>
                <div class="large-6 small-12 cell">
                    <!--<b class="h5 marg-0" style="font-family: Titillium-Regular;">Logo actual</b>-->
                    <center><img src="<?=$logo?>" style="max-height: 150px;"></center>
                    <hr>

                    <h4 style="font-family: Titillium-Regular;">ASÍ APARECERÁ EN LAS BUSQUEDAS:</h4>
                    <?=marcaParser_MINI(false, $g, false, true, null, null, null, null)?>

                    <div class="acordeon change-Scrolldown" style="margin-top: 13px;">
                        <input type="checkbox" name="f-acordeons" id="tmAppAcordeon">
                        <label for="tmAppAcordeon" class="acordeon-titulo center marg-0 thisIs-Animation" style="border-radius: 23px; background: linear-gradient(45deg, #3a45cd, #012cff) !important;">
                            <img src="<?=$assetsLink?>images/tools.svg" style="height: 19px; margin-top: -5px;">&nbsp; Editar Apariencia
                        </label>
                        <div class="acordeon-content">
                            <?=$refuerzoVisual_INPUT?>

                            <b class="h5 marg-0" style="font-family: Titillium-Regular;">Tamaño del Logo</b>
                            <select name="size" class="w-100p" style="border-radius: 4px;"><?php
                                $optsSize[0]="Ajustado al cuadro"; $optsSize[1]="Que cubra el cuadro";
                                optReload($optsSize, @$g['size']);
                            ?></select>

                            <b class="h5 marg-0" style="font-family: Titillium-Regular;">Color de fondo&nbsp; <a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                                <img src="<?=$assetsLink?>images/question-circle-white.svg" style="height: 23px; margin-top: -6px;">
                                <span class="dark-font tipContent">
                                    Útil si por ejemplo el logotipo posee color corporativo distintivo.<br><br>
                                    Solo aparecerá si el tamaño del logo es "<?=$optsSize[0]?>".
                                </span>
                            </a></b>
                            <input type="color" name="color" style="display: block; border-radius: 4px;" value="<?=$g['color'] ? $g['color'] : '#86FEC6';?>">

                            <b class="h5 marg-0" style="font-family: Titillium-Regular;">Color del Borde&nbsp; <a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                                <img src="<?=$assetsLink?>images/question-circle-white.svg" style="height: 23px; margin-top: -6px;">
                                <span class="dark-font tipContent">
                                    El color por defecto es blanco azulado.
                                </span>
                            </a></b>
                            <input type="color" name="color2" style="display: block; border-radius: 4px;" value="<?=$g['colorb'] ? $g['colorb'] : '#f0ffff';?>">

                            <b class="h5 marg-0" style="font-family: Titillium-Regular;">Logo secundario&nbsp; <a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                                <img src="<?=$assetsLink?>images/question-circle-white.svg" style="height: 23px; margin-top: -6px;">
                                <span class="dark-font tipContent">El logo secundario es el que aparecerá en las busquedas relacionadas y anuncios.<br><br>FUNCIÓN DISPONIBLE SOLO PARA USUARIOS CON PLAN SUPERIOR AL "WALKER".</span>
                            </a></b>
                            <div class="grid-x" id="killDiv"><?php
                                //if (@$plan > 0) {  } ?>
                                <div class="small-10 centr-centro-pag"><input type="file" name="logo2[]" class="displayBlock marg-0"></div><?php
                                if (!empty($g['img2'])){ /* && @$plan > 0*/ ?>
                                    <div class="small-2 centr-centro-pag" style="background: red;border-radius: 5px; height: 40px;">
                                        <a onclick="document.getElementById('killLogo2').setAttribute('value', '1'); /*alert('Para confirmar la eliminación del logo secundario debes guardar los cambios.');*/ document.getElementById('killDiv').innerHTML='<h5><em>El logo secundario será eliminado una vez que guardes los cambios.</em></h5>';" class="delete thisIs-Animation" style="width: 100%;text-align: center;"><img src="<?=$assetsLink?>images/trash-alt.svg" style="width: 20px;margin: 7px 0;"></a><!-- en pantalla 1920x1080, con basurero ancho 23px se ve una animación bastante interesante... tal vez por error de los pixeles de la pantalla?... replicar-->
                                    </div><?php
                                } ?>
                            </div><input type="hidden" name="killLogo2" id="killLogo2" value="0">

                            <br><center><em>Los cambios se verán una vez que guardes los cambios.</em></center>
                        </div>
                    </div>
                </div><?php
            }

            ?><div class="large-6 small-12 cell">
                <b class="h5 marg-0" style="font-family: Titillium-Regular;">Nombre de la Marca</b>
                <input type="text" name="new_marca" placeholder="Escribir aquí" value="<?=@$marcaNm?>" style="border-radius: 4px;"><?php

                if (!isset($ok)) { //solo si se está recién registrando la marca
                    echo $refuerzoVisual_INPUT;
                }

                $logo1Ndescrip_INPUTS='
                    <b class="h5 marg-0" style="font-family: Titillium-Regular;">'.$logoUp.' Logo Principal&nbsp; <a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                        <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 23px; margin-top: -6px;">
                        <span class="dark-font tipContent">El logo principal aparecerá a tamaño completo cuando la gente busque cosas de la marca.<br><br>Se podría considerar como la "foto de perfil" de la marca.</span>
                    </a></b>
                    <input type="file" name="new_logo[]">

                    <b class="h5 marg-0" style="font-family: Titillium-Regular;">Descripción <em>(opcional)</em></b>
                    <textarea rows="2" name="descrip" style="border-radius: 4px;" placeholder="Nuestros juguetes Baby High Price son los mejores del mercado desde 1912.">'.@$g['descripcion'].'</textarea>';

                if (isset($ok)){ /*interfaz para edición*/
                    echo $logo1Ndescrip_INPUTS;
                }
            ?></div><?php
            if (!isset($ok)){ echo'
                <div class="large-6 small-12 cell">
                    '.$logo1Ndescrip_INPUTS.'
                </div>';
            }
            ?><div class="small-12 cell">
                <br>
                <div class="centr-centro-pag">
                    <button type="submit" class="button secondary mob-w-100p w-50p marg-0" style="font-family: Titillium-Bold !important; font-size: 1.3em; padding: 11.4px; background: #9ccbf7; border-radius: 77px; margin-bottom: 5px !important;"><img src="<?=$assetsLink?>images/save.svg" style="height: 25px; margin-top: -4px;"> GUARDAR CAMBIOS</button>
                </div>
            </div>
        </div>
    </form><?php
    
    if (isset($ok)){ ?>
        <center style="margin-top: 4px;"><em>* Recuerda que aunque registres tu marca en este formulario, LEGALMENTE CUALQUIERA PUEDE RECLAMARLA.<br>Si necesitas/quieres registrarla legalmente, <a href="/pages/registro-de-marca/?ref=formTM<?php echo @$_GET['m'] ? '&m='.htmlspecialchars($_GET['m']) : null; ?>" style="color: #4dffa4 !important;"><u>CONTÁCTANOS</u></a> para revisar la factibilidad y eventualmente registrarla.</em></center><?php
    } ?>
</div>
<!-- FIN DEL CUERPO -->
</div> </div> </body>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>