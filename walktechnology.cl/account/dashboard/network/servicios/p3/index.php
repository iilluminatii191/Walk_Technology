<?php
$here = "network"; $var = "net-sv-p3"; $passo = 1; $js[1] = "zepto";
if (isset($_POST['wh'])){ $wh=$_POST['wh']; } else{ $wh=null; }

#Carga Inicial
    if (isset($_GET['actMode'])){ $actMode = base64_decode($_GET['actMode']); } else{ $actMode=null; }

    if ($actMode == "draft" && isset($_GET['draft'])) {
        if (isset($_GET['su'])){ $thisItemType=4; $t="Producto a Medida"; } else{ $thisItemType = 2; $t="Servicio"; }
        $modulo[20] = "draft"; //este es el filtro de seguridad

        if (isset($_GET['pro_type'])){
            $pro_type = $_GET['pro_type'];
        } else{ $pro_type=null; $proType_human=null; }
    } elseif ($actMode == "update"){
        $chkUpdateSec=true; if (isset($_GET['su'])){ $proccessSu=true; }
    } elseif ($actMode == "kill" && isset($_GET['it_id']) && isset($_GET['delete']) && !empty($_GET['it_id'])){
        #El código para la eliminación está después de llamar al header
        $exeDelete=true;
    } else{
        exit('🤔🤔'); $load_auth=false;
    }

#Carga del Núcleo
    $uploader=true; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';
    if (isset($pro_type)){
        $proType_human = decode($pro_type); $catId = $proType_human;
        $template_id = $pr_num;
    } else{ $template_id = null; }

    if (isset($_GET['su'])){ $thisItemType=decode($_GET['su']); } else{ $thisItemType=2; }
    if ($thisItemType == 4){ $t="Producto a Medida"; } else{ $t="Servicio"; }

#Ejecución del Registro si se solicita su eliminación
    if (isset($exeDelete)){ if (isset($_GET['it_id']) && isset($_GET['delete']) && $_GET['delete'] == $killKey){
        $acid=accId_BP(@$_GET['bus'], @$_GET['bridge']);
        $reg_id=mysqli_real_escape_string($alienBD, htmlspecialchars(trim(decode($_GET['it_id']))));

        $get=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT categoria, photos FROM sv_plantillas WHERE t_id='$reg_id' AND seller_id='$acid'")); #Chequear a qué categoría pertenece el que se quiere eliminar

        if (!empty($get)){ $catid=$get['categoria'];
            if (mysqli_query($alienBD, "DELETE FROM sv_plantillas WHERE t_id='$reg_id' AND seller_id='$acid'")){
                //BORRAR FOTOS
                $imagenes=json_decode($get['photos'], true, 512, JSON_BIGINT_AS_STRING);
                if (!empty($imagenes)){ $c=null;
                    foreach ($imagenes as $key => $array){
                        deleteFile($imagenes[$key]['img'], 1, "servicios");
                    }
                }
                
                //REDIRIGIR
                $more=mysqli_num_rows(mysqli_query($alienBD, "SELECT t_id FROM sv_plantillas WHERE categoria='$catid' AND seller_id='$acid' LIMIT 2")); #eliminación exitosa, CHEQUEAR si hay más ofertas
                if ($more > 0 OR $more != null){ //enviar al editor de ofertas para esa categoría
                    echo"Eliminación exitosa. <b>Cargando...</b>
                    <script>window.location=\"?msg=La oferta fue eliminada exitosamente.&actMode=".urlencode(base64_encode("update"))."&cat=".encode($catid)."&ret=none&".$bedge_cadena."\"</script>";
                } else{ //enviar al ps-listing ya que no hay más ofertas con esa categoría
                    echo"Eliminación exitosa. <b>Cargando...</b>
                    <script>window.location=\"../../ps-listing/?msg=La oferta fue eliminada exitosamente.&".$bedge_cadena."\"</script>";
                }
            } else{ //Loc con error
                echo"Ha ocurrido un error al intentar eliminar la oferta. <b>Por favor espere un momento...</b>
                    <script>window.location=\"../../ps-listing/?msg=Ha ocurrido un error al eliminar la oferta, por favor vuelve a intentarlo. Si el problema persiste, contáctanos.&".$bedge_cadena."\"</script>";
            }
        } else{ exit("Error al ejecutar eliminación. (EC_DE:34)"); }
    } }
    
#Chequeo de Seguridad
    if ($actMode == "update" || isset($chkUpdateSec)) {
        if (isset($chkUpdateSec)){
            if (isset($_GET['it_id']) && decode($_GET['it_id']) > 0){ $template_id = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['it_id']))); }
            if (isset($_GET['cat']) && decode($_GET['cat']) > 0){ $catId = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['cat']))); }
            $loadMode = "update";
        } else{ exit("Acceso de actualización denegado (E-20)"); $load_auth=false; }
    }
    #Info Base
        if (!isset($loadMode) OR isset($_GET['it_id'])){
            $get_base = mysqli_query($alienBD, "SELECT categoria, seller_id, estado, estructura, disponibilidad, requisitos, price_configs, shipping_configs, photos, agenda, msg_plantilla, facturable, walk_del FROM sv_plantillas WHERE t_id='$template_id'"); $base=mysqli_fetch_assoc($get_base);
            $catId = $base['categoria'];
            $userForm = json_decode($base['estructura'], true, 512, JSON_BIGINT_AS_STRING);
            $agenda = json_decode($base['agenda'], true, 512, JSON_BIGINT_AS_STRING);
            $formulario = json_decode($base['estructura'], true, 512, JSON_BIGINT_AS_STRING);
            $modalidades = json_decode($base['disponibilidad'], true, 512, JSON_BIGINT_AS_STRING);

            $pro_type = encode($catId); $proType_human = $catId;
        }

    #Categorías
        $getCat = mysqli_query($alienBD, "SELECT etiqueta, descripcion, requisitos, form_base, msg4f_stp_sv FROM categorias WHERE cid='$catId'"); $cat=mysqli_fetch_assoc($getCat);
        $catDescripcion = $cat['descripcion'];
        $catReqs = json_decode($cat['requisitos'], true, 512, JSON_BIGINT_AS_STRING);
        $form = json_decode($cat['form_base'], true, 512, JSON_BIGINT_AS_STRING);

#Configuración para las query mysql
    $acid=accId_BP(@$_GET['bus'], @$_GET['bridge']); //si está el loadMode, estamos en UPDATE
    if (!isset($loadMode)){ $where = "seller_id='".$acid."' AND categoria='$catId' AND estado=0"; } else{ $where = "t_id='".$template_id."'"; }
    #el where seller_id en draft es para que todas las conf. iniciales se apliquen a TODOS los "stocks" creados. por eso si el shake detecta que ya está creado para este vendedor, devuelve al updater en vez de crear nuevamente una oferta.

#Paso 1
if ($wh == 1){
    if (isset($_POST['agenda']) && !empty($_POST['agenda'])){
        $newAgenda=array(); $newAgenda[1]['rf']=@$_POST['agendaReq']; $a=0;
        foreach ($_POST['agenda'] as $key => $value){
            if (!empty($value['dia']) && !empty($value['hora'])){ $a++;
                $newAgenda[0][$a]["dia"] = $value['dia']; #almacena configs.
                $newAgenda[0][$a]["hora"] = $value['hora']; #almacena estructura para el formulario
                $newAgenda[0][$a]["valor"] = moneyFormat($value['precio'], 0);
                //$newAgenda[1]["v"][$a] = $value['dia']." a las ".$value['hora']."hrs."; $a++;
            }
        }
        $newAgenda=mysqli_real_escape_string($alienBD, json_encode($newAgenda));
    } else{ $newAgenda=null; }

    if (isset($nform) OR !empty($form)){ $okChanges = true;
        $nArrC = 0; $newForm=null;
        if (isset($nform)){
            foreach ($nform as $tmpkey => $contHolder){
                if (trim($nform[$tmpkey]["spName"]) != null){
                    $nArrC=$nArrC+1; $varAc = 0;
                    $newForm[$nArrC]["tp"] = $nform[$tmpkey]["type"];
                    $newForm[$nArrC]["rf"] = $nform[$tmpkey]["reqforce"];
                    $newForm[$nArrC]["nm"] = $nform[$tmpkey]["spName"];

                    if ($nform[$tmpkey]["type"] == 10 OR $nform[$tmpkey]["type"] == 11){ //si contempla opciones
                        foreach ($nform[$tmpkey]["vars"] as $key => $var){
                            if (trim($var) != null){
                                $varAc=$varAc+1; $newForm[$nArrC]["v"][$varAc] = trim($var);
                            }
                        }
                    }
                }
            }
        }

        if (!empty($newForm) OR empty($newForm) && !empty($form)){
            $newForm = mysqli_real_escape_string($alienBD, json_encode($newForm));
        } else{ echo"<center><h5><b>Ha ocurrido un error interno.</b></h5></center>"; $newForm=null; }
    } else{ $newForm=null; }

    if(mysqli_query($alienBD, "UPDATE sv_plantillas SET estructura='$newForm', agenda='$newAgenda' WHERE $where")){ $okChanges=true; }
    $passo = 2;
}

#Paso 2
if ($wh == 2){
    if (isset($nReq) && !empty($nReq)){
        $nReqArr = null;
        foreach ($nReq as $key => $requisito){
            if (trim($requisito) != null){
                $nReqArr[] = trim(htmlspecialchars($requisito));
            }
        }

        if (!empty($nReqArr)){
            $nReqArr = mysqli_real_escape_string($alienBD, json_encode($nReqArr));
            $submit["userRequisitos"] = true;
        }
    }

    $qExt=null;
    if (isset($submit['userRequisitos'])){ $qExt.=", requisitos='".$nReqArr."'"; } else{ $qExt=null; }
    $ofInfo = mysqli_real_escape_string($alienBD, htmlspecialchars($_POST['ofInfo']));

    if (isset($_FILES['imagenes']) && !empty($_FILES['imagenes'])){
        $res = upload($_FILES['imagenes'], "imagenes", 1, "servicios", null, "jpg,jpeg,png,gif,bmp");
        if (!empty($res)){
            $newIMGs=json_decode($base['photos'], true, 512, JSON_BIGINT_AS_STRING);
            if (!empty($newIMGs)){ $counter=array_key_last($newIMGs); } else{
                $counter=0; $newIMGs=array();
            }

            foreach ($res as $new_img => $upload_status) {
                if ($upload_status == 1){ $counter++;
                    $newIMGs[$counter]['img'] = $new_img;
                    $newIMGs[$counter]['st'] = 1;
                    $newIMGs[$counter]['fc'] = $fecha_actual;
                }
            }

            $newIMGs = mysqli_real_escape_string($alienBD, json_encode($newIMGs));
            $qExt.=", photos='".$newIMGs."'";
        }
    }

    if(mysqli_query($alienBD, "UPDATE sv_plantillas SET msg_plantilla='$ofInfo'$qExt WHERE $where")){ $okChanges=true; }
    $passo = 3;
}

#Paso 3
if ($wh == 3){
    $priceConf = null;
    $thisWexx=getAccountId(); $priceConf[0]['ub'] = $thisWexx; $priceConf[0]['ud'] = $fecha_actual;
    $msgEmpty="<center><h5><b>Debes completar con la información requerida para poder continuar.</b></h5></center>";

    if (@$_POST['pTp'] == "pl"){
        $priceConf[0]['ct'] = 1;
        $priceConf[1]['pv'] = moneyFormat($_POST['price'], 0); //0=CLP
        $priceConf[1]['pc'] = htmlspecialchars($_POST['priceComment']);

    } elseif (@$_POST['pTp'] == "dy"){
        $priceConf[0]['ct'] = 2; $myCounter=0; //pb = Precio Base (opcional)
        if (!empty($_POST['price'])){ $priceConf[0]['pb'] = moneyFormat($_POST['price'], 0); }

        foreach ($dyC as $x => $value){
            if ($value['criteria'] != 0){
                $myCounter += 1;

                $priceConf[$myCounter]['cr'] = $value['criteria'];
                $priceConf[$myCounter]['op'] = $value['operator'];
                if ($value['criteria'] != 24) {
                    $priceConf[$myCounter]['co'][1] = @$value['condition'];
                    if (isset($dyC[$x]['condition2'])){ $priceConf[$myCounter]['co'][2]=$value['condition2']; }
                } else{ $priceConf[$myCounter]['co'][1] = $value['condition2']; }
                $priceConf[$myCounter]['pi'] = $value['priceOperator'];
                if ($value['priceOperator'] < 2) {
                    $priceConf[$myCounter]['pv'] = moneyFormat($value['priceVal'], 0);
                }
            }
        }

        if (empty(@$_POST['dyC'])){ $stayHere=true; echo $msgEmpty; }

    } elseif (@$_POST['pTp'] == "mn"){
        $priceConf[0]['ct'] = 0;
    } else{ $stayHere=true; echo $msgEmpty; }


    if (!empty($priceConf)){
        $priceConf = mysqli_real_escape_string($alienBD, json_encode($priceConf));
        if(mysqli_query($alienBD, "UPDATE sv_plantillas SET price_configs='$priceConf' WHERE $where")){ $okChanges=true; }

        if (isset($stayHere)){ $passo=3; } else{ $passo = 4; }
    } else{
        echo "<center><h5><b>¡Ups!, ha ocurrido un error interno 😭. Intenta nuevamente actualizando la página para no perder los cambios.</b></h5></center>";
    }
}

#Paso 4
if ($wh == 4){
    $thisWexx=accId_BP(@$_GET['bus'], @$_GET['bridge']);

    if (isset($_FILES['imagenes']) && !empty($_FILES['imagenes'])){
        $res = upload($_FILES['imagenes'], "imagenes", 2, "sv-docs-verif", null, "jpg,jpeg,png,gif,bmp");
        if (!empty($res)){
            foreach ($res as $new_img => $upload_status) {
                if ($upload_status == 1){
                    $doc = mysqli_real_escape_string($alienBD, $new_img);
                    mysqli_query($accBD, "INSERT INTO files (file_type, estado, acc_owner, file, fecha_subida, identifier) VALUES ('4', '1', '$thisWexx', '$doc', '$fecha_actual', '$template_id')");
                }
            }
        }
    }

    $selFact=mysqli_real_escape_string($alienBD, htmlspecialchars($_POST['fact_Sel']));
    if (isset($_POST['walkd_Sel'])){ $selWD=mysqli_real_escape_string($alienBD, htmlspecialchars($_POST['walkd_Sel'])); } else{ $selWD=null; }
    if(mysqli_query($alienBD, "UPDATE sv_plantillas SET facturable='$selFact', walk_del='$selWD' WHERE $where")){ $okChanges=true; }

    if (!isset($loadMode)){
        echo"Cargando!!...<script>location.href='../../result.php?tmp=".urlencode($_GET['draft'])."&r=".urlencode(base64_encode('successPost'))."&".$bedge_cadena."';</script>";
    }
}
?>

<style>
    .box-process{ border: solid; border-radius: 9px; }
    .bp-title{ border-top-left-radius: 9px; border-top-right-radius: 9px; }
    .fixthiswea{ border-bottom-left-radius: 9px; border-bottom-right-radius: 9px; }
</style>
<!-- CUERPO -->
<form action="" method="post" enctype="multipart/form-data">
    <div class="medium-container"><?php
        if (!isset($loadMode)){ echo'<h1>Ofrecer un '.$t.'</h1>'; }
        ?><div class="step-alignment">
            <div class="grid-x grid-padding-x" style="width: 100%;"><?php
                if (!isset($loadMode)){ echo'
                    <div class="large-1 medium-2 small-12 cell">
                        <div class="step">
                            <span class="holder">PASO</span>
                            <span class="no">3</span>
                        </div>
                    </div>
                    <div class="large-11 medium-12 small-12 cell">';
                        if ($thisItemType == 2){
                            echo'<span class="stp-title">Verificación y Oferta</span>
                            <span class="stp-description">Verifica que los datos corresponden a tu servicio. Si todo está correcto, puedes agregar tu oferta según los parámetros que estimes adecuados.</span>';
                        } elseif ($thisItemType == 4){ $inCustPr=true;
                            echo'<span class="stp-title">Configuración de la Oferta</span>
                            <span class="stp-description">En este punto debes configurar los detalles para que los clientes soliciten el producto según los parametros que indiques.</span>';
                        }
                    echo'</div>';
                } else{ echo'
                    <div class="large-9 small-12 cell">
                        <h1 class="marg-0">Actualizar Ofertas</h1>
                        <span class="stp-description">Selecciona qué quieres modificar y modifícalo. Cuando estés seguro de los cambios realizados oprime el botón guardar (los cambios que hagas <b>NO SON REVERSIBLES</b>).</span>
                    </div>
                    <div class="large-3 small-12 cell centr-centro-pag"><a href="../../ps-listing/?'.$bedge_cadena.'" class="button secondary searcherbtns-formato w-100p" style="border-radius: 30px; margin-bottom: 0px; font-family: Titillium-Light;">VOLVER</a></div>';

                    if(isset($_GET['open'])){ $passo=$_GET['open']; } else{ $passo=null; }
                }
            ?></div>
        </div>
        
        <div class="grid-x grid-padding-x">
            <div class="large-4 small-12 cell">
                <div class="box-process" style="border-radius: 3px; border: none !important;"><?php
                    if (!isset($rid)){ $rid = null; }
                    if (!isset($loadMode)){ $tt='Ofrecerás esto'; } else{ $tt='Servicio seleccionado'; }
                    ?><div class="bp-title" style="border-top-left-radius: 3px; border-top-right-radius: 3px;"><?=$tt?></div>
                    <div class="bp-cont" style="padding: 0; border-bottom-left-radius: 3px; border-bottom-right-radius: 3px;">
                        <input type="text" style="border-bottom-left-radius: 3px; border-bottom-right-radius: 3px;" class="marg-0" value="<?=ucfirst(mb_strtolower($cat['etiqueta']))?>" placeholder="Nombre del Servicio" required disabled><?php //catName($proType_human) ?>
                        <input type="hidden" name="parent" value="<?=$pro_type?>" required>
                    </div>
                </div><?php

                if(!isset($loadMode)){ echo'
                    <hr class="hr-bp">
                    
                    <div class="box-process">
                        <div class="bp-title">De qué se trata...</div>
                        <div class="bp-cont" style="padding: 0;">
                            <textarea class="marg-0" rows="4" placeholder="Sin información" disabled>'.$catDescripcion.'</textarea>
                        </div>
                    </div>';

                    if (!empty($catReqs)){
                        echo'<hr class="hr-bp">
                        <div class="box-process">
                            <div class="bp-title">Requisitos para Ofrecerlo</div>
                            <div class="bp-intertitle">Si no cumples con algún requisito, contáctanos (o a tu ejecutivo) para evaluar tu caso. De lo contrario, es posible que rechazemos tu oferta.</div>
                            <div class="bp-cont" style="padding-top: 0; padding-bottom: 0;">
                                <div class="grid-x grid-padding-x">';

                            foreach ($catReqs as $value) {
                                echo'<div class="small-12 usecheckbox">
                                    <input type="checkbox" disabled checked>
                                    <label class="w-100p" for="psr1" style="font-size: 1.16em !important;">'.$value.'</label>
                                </div>';
                            }

                        echo'</div> </div> </div>';
                    }
                }

                $getList=mysqli_query($alienBD, "SELECT t_id, stock_loc, loc_type, adr_id FROM sv_plantillas WHERE seller_id='$acid' AND categoria='$catId'"); $styleChecked=null; $disp=null;
                while ($myStock = mysqli_fetch_assoc($getList)){
                    $invLabel=null;

                    $offerfcTempArr=svOfferLabel_Name ($myStock['loc_type'], $myStock['stock_loc'], $myStock['adr_id'], @$zone, null);
                    $zone=$offerfcTempArr['cacheZonas']; $invLabel=$offerfcTempArr['label'];


                    if (!isset($loadMode)){ //si no hay loadMode, quiere decir que estamos en draft
                        $link = null;
                    } else{
                        $link='?actMode='.urlencode(base64_encode('update')).'&it_id='.encode($myStock['t_id']).'&'.$bedge_cadena;
                    }

                    if (isset($_GET['it_id']) && decode(@$_GET['it_id']) == $myStock['t_id']){
                        $classChecked = "secondary"; $styleChecked=null;
                    } else{
                        $classChecked = "primary"; $styleChecked="border: 1px solid #fefaff;";
                    }

                    $disp.='<a href="'.$link.'" class="button '.$classChecked.' bold-hover radius-hover w-100p marg-0" style="margin-bottom: 3px !important; transition: all 0.5s; font-size: 1.18em; padding: 9px; '.@$styleChecked.'">'.$invLabel.'</a>';
                }
                $link='?actMode='.urlencode(base64_encode('update')).'&it_id='.@$_GET['it_id'].'&'.$bedge_cadena;

                echo'<hr class="hr-bp">';
                if (!isset($loadMode) && !empty($disp)){ // OR isset($_GET['actMode']) && $_GET['actMode'] == "fullUpdate"
                    echo'<h6>Para facilitar el proceso, los datos que ingreses ahora se aplicarán a todos los lugares donde ofreces este servicio<!-- (edición global)-->:<br><b>(Podrás modificarlos individualmente al finalizar).</b></h6>
                    <!--<a href="" class="button primary w-100p marg-0" style="margin-bottom: 3px !important; border: 1px solid #fefaff;">EDICIÓN GLOBAL</a>-->';
                } else{ echo'<h4 class="bold">Mis Ofertas:</h4>'; }
                echo $disp;

                if (isset($loadMode)){ //si estamos en actualización, mostrar botón para agregar otra oferta
                    $newOferLink='../p2/?thing='.urlencode(base64_encode("servicio")).'&cat='.encode($catId).'&actMode='.urlencode(base64_encode("new")).'&f='.urlencode(base64_encode("new")).'&'.$bedge_cadena;
                    echo'<a href="'.$newOferLink.'" class="button primary marg-0 w-100p" style="font-size: 1.13em; padding: 7px; border-radius: 30px; background: #370182; border: 2px solid deeppink; margin-top: 9px !important;"><img src="'.$assetsLink.'images/plus-deeppink.svg" style="height: 15px; margin-top: -4px !important;"> &nbsp;Agregar Oferta</a>';
                }
            ?></div>
            <div class="large-8 small-12 cell"><?php
            if (isset($loadMode) && @$_GET['ret'] == "none"){ echo'
                <br><div class="box-process marg-0">
                    <div style="padding: 15px;"><h3 style="line-height: 33px;">¡Genial!, vamos a configurar ofertas...</h3>
                    <h5>Tus ofertas se encuentran en el lado izquierdo (<img src="'.$assetsLink.'images/chevron-left-white.svg" style="height:20px; margin-top:-3px;">) de la página.<br>Has clic en la que desees editar y modifica los datos que desees.<br><br>

                    Si lo deseas, <b>también puedes agregar otra oferta oprimiendo el siguiente botón</b>:<br>

                    <center><a href="'.$newOferLink.'" class="button secondary marg-0 radius-hover" style="font-size: 1.13em; margin-top: 9px !important; padding: 12px; border-radius: 6px; transition: all 0.5s;">Agregar Oferta</a></center></h5></div>
                </div>';
            } else{
                if(isset($loadMode)){
                    if(isset($_GET['open']) && !empty($_POST)){ echo'
                        <div class="w-100p white-bg dark-font centr-centro-pag" style="padding: 18px; font-family: Titillium-Bold; margin-top: 13px; margin-bottom: -12px;">
                            <img src="'.$assetsLink.'images/check-circle-dark.svg" style="height: 24px; margin-top: 3px;"> &nbsp;';
                            if (isset($okChanges)){ echo "Los cambios fueron guardados exitosamente."; $passo=0; }
                            else{ echo "Ha ocurrido un error al guardar los cambios 😥. Por favor intenta nuevamente más tarde, si el problema persiste, contáctanos."; } echo'
                        </div>';
                    }

                    $pup='onclick="location.href=\''.$link.'&open=';
                    $swatch1 = $pup.'1\'"'; $swatch2 = $pup.'2\'"';
                    $swatch3 = $pup.'3\'"'; $swatch4 = $pup.'4\'"';
                    $disableNow = "swatch" . $passo;
                    $$disableNow = "checked"; echo'
                    <div class="acordeon change-Scrolldown" style="margin-top: 27px; margin-left: 0;">
                        <input type="radio" name="f-acordeons" id="m0" onclick="location.href=\'../p2/?thing='.urlencode(base64_encode("producto")).'&it_id='.encode($template_id).'&actMode='.urlencode(base64_encode("update")).'&f='.urlencode(base64_encode("update")).'&'.$bedge_cadena.'\'">
                        <label for="m0" class="acordeon-titulo" style="margin-left: 0; border-radius: 3px;">
                            Disponibilidad y Ubicación
                            <img src="'.$assetsLink.'images/external-link-square-alt.svg" class="toReplace ac-lab-down">
                        </label>
                        <div class="acordeon-content usecheckbox">'; echo"<div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Cargando...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(espera un momento</em> 😬<em>)</em></h3></div>"; echo'</div>
                    </div>';
                } else{
                    $disTXT="disabled"; $swatch1=$disTXT; $swatch2=$disTXT; $swatch3=$disTXT; $swatch4=$disTXT;
                    $disableNow = "swatch" . $passo;
                    $$disableNow = "checked"; $btn=" Y CONTINUAR"; $btnF=" y Finalizar";
                } ?>
                <!-- PASO 1 -->
                <div class="acordeon change-Scrolldown" style="margin-top: 27px; margin-left: 0;">
                    <input type="radio" name="f-acordeons" id="m1" <?=$swatch1?>>
                    <label for="m1" class="acordeon-titulo" style="margin-left: 0; border-radius: 3px;"><?php
                        if (!isset($loadMode)){ echo'Paso 1: '; } ?>
                        Formulario y Agenda
                        <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                    </label>
                    <div class="acordeon-content usecheckbox"><?php if ($swatch1 == "checked"){ ?>
                        <input type="hidden" name="wh" value="1">
                        <div class="box-process marg-0" style="background: transparent;">
                            <div class="bp-title">Estructura del Formulario</div>
                            <div class="bp-intertitle" style="background: #7f24ff;">
                                Aquí deberás definir la información que las personas te enviarán cuando soliciten tu servicio.
                                <div class="grid-x grid-padding-x">
                                    <div class="large-4 medium-6 small-12 cell">
                                        <input type="button" class="button primary bold-hover w-100p dinamic_bp-btn marg-0" id="add_info()" onClick="addinfo()" value="Información" style="display: block !important; border: 1px solid #fefaff;" />
                                    </div>
                                    <div class="large-4 medium-6 small-12 cell">
                                        <button type="button" class="button primary bold-hover w-100p dinamic_bp-btn marg-0" style="display: block !important; border: 1px solid #fefaff;" id="add">Opciones</button>
                                    </div>
                                    <div class="large-4 small-12 cell mob-medium-marg-top-05p">
                                        <input type="button" class="button primary bold-hover w-100p dinamic_bp-btn marg-0" id="add_file()" onClick="addfile()" value="Archivos" style="display: block !important; border: 1px solid #fefaff;" />
                                    </div>
                                </div>
                            </div>
                            
                            <div style="padding-top: 15.6px; padding-bottom: 0;" id="dform" role="listitem"><?php
                                if(!empty($form) OR !empty($userForm)){
                                    function replayF($form, $tip, $editar){
                                        if($tip == true){ $dis="disabled"; $xd="d"; } else{ $dis=null; }

                                        foreach($form as $key => $content){ $szTx=6; $szTxSm=12; $szSub=12;
                                            $nameNa=null; $addBtn=null; $deleteBtn=null;

                                            $nameTp='nform[x'.@$xd.$key.'][type]';
                                            $nameNa='nform[x'.@$xd.$key.'][spName]';
                                            $nameRf='nform[x'.@$xd.$key.'][reqforce]';
                                            $nameVr='nform[x'.@$xd.$key.'][vars][]';
                                            if ($editar == true){
                                                $id='id="rec'.$key.'"'; $id2='id="subrec'.$key.'"';
                                                $sis2='subrec'.$key;
                                                $szTx=5; $szTxSm=11; $szSub=11;
                                                $deleteBtn='<button onclick=\'killdiv("rec'.$key.'")\' type="button" class="remove small-1 red-bg" style="margin: 0 0 1rem;"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button>';
                                            } echo'
                                            <div class="grid-x grid-padding-x w-100p marg-0" '.@$id.'>
                                                <div class="large-3 small-12 cell cellleft-0 mob-cellleft-normal">
                                                    <select class="mobmarg-0" name="'.@$nameTp.'" '.$dis.'>';
                                                        if($content['tp'] <= 6){
                                                            $tp[0]="Texto Corto"; $tp[1]="Texto Largo";
                                                            $tp[2]="Números"; $tp[3]="Resp. Múltiple";
                                                            $tp[4]="Dirección"; $tp[5]="Fecha"; $tp[6]="Hora";
                                                        } elseif($content['tp'] <= 9){
                                                            $tp[7]="Imágenes"; $tp[8]="Documentos";
                                                            $tp[9]="Otros archivos";
                                                        } else{
                                                            $tp[10]="Opc. Múltiple"; $tp[11]="Alternativas";
                                                            if(isset($deleteBtn)){
                                                                //se le resta 1 para hacerle espacio
                                                                $szTx-=1; $szTxSm-=2;
                                                                $addBtn="<button onclick='add2rec(\"".@$sis2."\", ".$key.")' type='button' class='new green-bg large-1 small-2' style='margin: 0 0 1rem;'><img src='".$assetsLink."images/plus.svg' style='height: 15px;'></button>";
                                                            }
                                                        }
                                                        
                                                        optReload($tp, $content['tp']); echo'
                                                    </select>
                                                </div>
                                                <div class="large-3 small-12 mob-cell mob-cell-medium">
                                                    <select class="mobmarg-0" name="'.@$nameRf.'" '.$dis.'>';
                                                        $rqF[0]="Opcional"; $rqF[1]="Obligatorio";
                                                        optReload($rqF, $content['rf']); echo'
                                                    </select>
                                                </div>
                                                <div class="large-'.@$szTx.' small-'.@$szTxSm.' cell cellright-0">
                                                    <input type="text" name="'.@$nameNa.'" class="displayBlock" placeholder="Error al obtener la información" value="'.$content['nm'].'" '.$dis.'>
                                                </div>'.@$addBtn.@$deleteBtn;
                                                if($content['tp'] == 10 OR $content['tp'] == 11){ echo'
                                                    <fieldset class="small-12 cell" style="margin-top: -16px;">
                                                        <aside class="small-12 grid-x grid-padding-x subfield" style="padding-left: 15px;" '.@$id2.'>';
                                                            if(!empty($content['v'])){
                                                                foreach ($content['v'] as $ky => $text){
                                                                    if(isset($deleteBtn)){ $id3="sub".$ky; } echo'
                                                                    <div class="grid-x small-12" id="'.@$id3.'">
                                                                        <input type="text" class="opcion displayBlock small-'.@$szSub.' marg-0" name="'.@$nameVr.'" placeholder="Error al obtener la información" value="'.$text.'" '.$dis.'>';
                                                                        if(isset($deleteBtn)){ echo'
                                                                            <button onclick=\'killbill("'.@$id3.'", "subrec'.$key.'")\' type="button" class="remove small-1 red-bg"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button>';
                                                                        } echo'
                                                                    </div>';
                                                                }
                                                            } echo'
                                                        </aside>
                                                    </fieldset>';
                                                } echo'
                                            </div>';
                                        }
                                    }
                                    if (!isset($loadMode)){ //el form predeterminado se muestra solo en los borradores para que se guarde en la estructura del form editable
                                        replayF($form, true, false); $banana=count($form);
                                    } else { $banana=0; }
                                    if(!empty($userForm)){
                                        replayF($userForm, false, true); $banana+=count($userForm);
                                    }
                                } else{ $banana=0; }
                            ?></div>
                        </div>

                        <hr class="hr-bp">

                        <div class="box-process marg-0" id="agenda" style="background: transparent;">
                            <div class="bp-title">Agenda <em>(opcional)</em></div>
                            <div class="bp-intertitle" style="background: #7f24ff;">
                                <div class="grid-x grid-padding-x">
                                    <div class="large-7 small-12 cell">
                                        Si funcionas en base a reservaciones previas, puedes agregar tu agenda horaria.<br>A medida que se reserven las horas, estas dejarán de estar disponibles.
                                    </div>
                                    <div class="large-5 small-12 cell centr-centro-pag">
                                        <center><button type="button" class="button primary bold-hover w-100p dinamic_bp-btn displayBlock" onClick="addreq()" style="border: 1px solid #fefaff; margin-top: 10px;" /><img src="<?=$assetsLink?>images/plus.svg" style="height: 15px; margin-top: -3px;"> Agregar Hora</center>
                                    </div>
                                </div>
                                Si alguna hora posee valor adicional (ej. agendar en hora punta es $100 pesos más caro que en horario normal), puedes indicarlo después del signo $ de cada hora.
                            </div><?php if (empty($agenda)){ $dis="style='display: none;'"; } echo'
                            <div class="grid-x grid-padding-x" id="agendaReqForce" '.@$dis.'>
                                <div class="large-3 small-12 cell centr-centro-pag"><h5 class="marg-0">Pedir hora es...</h5></div>
                                <div class="large-9 small-12 cell">
                                    <select name="agendaReq" class="marg-0 w-100p">';
                                        $reqForces[0]="Opcional"; $reqForces[1]="Obligatorio";
                                        optReload($reqForces, @$agenda[1]['rf']); echo'
                                    </select>
                                </div>
                            </div>';
                            if (!empty($agenda)){
                                foreach ($agenda[0] as $key => $data){ echo'
                                    <div class="grid-x" id="agendiv'.$key.'">
                                        <div class="small-11 grid-x">
                                            <div class="large-5 small-7">
                                                <input type="date" name="agenda['.$key.'][dia]" value="'.$data['dia'].'" class="displayBlock w-100p marg-0" required>
                                            </div>
                                            <div class="large-4 small-5">
                                                <input type="time" name="agenda['.$key.'][hora]" value="'.$data['hora'].'" class="w-100p displayBlock marg-0" required>
                                            </div>
                                            <div class="large-3 small-12 grid-x">
                                                <div class="small-2 centr-centro-pag"><img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 23px;"></div>
                                                <div class="small-10"><input type="text" placeholder="(opcional)" name="agenda['.$key.'][precio]" value="'.number_format($data['valor'], 0, ',', '.').'" class="w-100p marg-0 displayBlock"></div>
                                            </div>
                                        </div>
                                        <button type="button" class="small-1 red-bg" onclick="killbill(\'agendiv'.$key.'\', \'agenda\')"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button>
                                    </div>';
                                }
                                $agKey=array_key_last($agenda[0])+1;
                            } else{ $agKey=0; }
                        ?></div>

                        <div style="display:flex;justify-content:center;align-items:center;margin-top:27px;">
                            <button type="submit" class="button secondary bold-hover displayBlock" style="font-size: 1.15em; border-radius: 30px !important;">&nbsp;&nbsp;GUARDAR<?=@$btn?> &nbsp;<img src="<?=$assetsLink?>images/chevron-right.svg" style="height: 23px; margin-top: -5px;">&nbsp;&nbsp;
                            </button>
                        </div>
                    <?php } else{ echo "<div><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Cargando...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(espera un momento</em> 😬<em>)</em></h3></div></div>"; } ?></div>
                </div>
                <!-- FIN PASO 1 -->
                <!-- PASO 2 -->
                <div class="acordeon change-Scrolldown" style="margin-top: 27px; margin-left: 0;">
                    <input type="radio" name="f-acordeons" id="m2" <?=$swatch2?>>
                    <label for="m2" class="acordeon-titulo" style="margin-left: 0; border-radius: 3px;"><?php
                        if (!isset($loadMode)){ echo'Paso 2: '; } ?>
                        Información y Detalles
                        <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                    </label>
                    <div class="acordeon-content usecheckbox"><?php if ($swatch2 == "checked"){ ?>
                        <input type="hidden" name="wh" value="2"><?php

                        //if (isset($inCustPr)){
                            echo'
                            <div class="box-process marg-0">
                                <div class="bp-title">Fotos <em>(opcional)</em></div>
                                <div class="bp-intertitle">Aquí puedes adjuntar fotos referenciales<!-- del producto--> a tu oferta.</div>
                                <div class="bp-cont">
                                    <div class="puif-father" id="ups">
                                        <div class="prod-upimg-frame">
                                            <a onClick="addUploader()"><center>
                                                <img src="'.$assetsLink.'images/upload-image.svg" style="margin-top:6.7px; height: 100%; width: 70%;" class="marg-0">
                                            </center></a>
                                        </div>';
                                        if (isset($base)){
                                            $imagenes=json_decode($base['photos'], true, 512, JSON_BIGINT_AS_STRING);
                                            if (!empty($imagenes)){ $c=null;
                                                foreach ($imagenes as $key => $array){
                                                    echo'<div class="prod-upimg-frame">
                                                        <img src="'.$svImg_dir.$imagenes[$key]['img'].'">
                                                        <a href="../../deleteImage.php?of=servicio&it_id='.encode($template_id).'&img_id='.$key.'&return=close&'.$bedge_cadena.'" target="_blank"><img src="'.$assetsLink.'images/trash-alt-sp.svg"></a>
                                                    </div>';
                                                }
                                            }
                                        } echo'
                                    </div>
                                </div>
                            </div>

                            <hr class="hr-bp">';
                        //} ?>

                        <div class="box-process marg-0">
                            <div class="bp-title">Información y Detalles <em>(opcional)</em></div>
                            <div class="bp-intertitle">
                                Aquí puedes agregar información que el cliente deba saber antes y/o para contratarte. Se recomienda completarlo, aunque no es obligatorio.
                            </div>
                            <textarea name="ofInfo" rows="3" placeholder="Ej.: Ofrecemos un servicio flexible. Cuéntanos cómo te gustaría el pastel." class="marg-0 fixthiswea"><?=@$base['msg_plantilla']?></textarea>
                        </div>

                        <hr class="hr-bp">

                        <div class="box-process marg-0" id="reqs">
                            <div class="bp-title">Requisitos <em>(opcional)</em></div>
                            <div class="bp-intertitle">
                                <div class="grid-x grid-padding-x">
                                    <div class="large-7 small-12 cell">
                                        El cliente deberá cumplir con estos requisitos para poder solicitarte el servicio.
                                    </div>
                                    <div class="large-5 small-12 cell">
                                        <center><button type="button" class="button primary bold-hover w-100p dinamic_bp-btn displayBlock" id="add_req()" onClick="addreq()" style="border: 1px solid #fefaff; margin-top: 10px;" /><img src="<?=$assetsLink?>images/plus.svg" style="height: 15px; margin-top: -3px;"> Agregar Nuevo Requisito</center>
                                    </div>
                                </div>
                            </div><?php
                            $myReqs=json_decode($base['requisitos'], true, 512, JSON_BIGINT_AS_STRING);
                            if(!empty($myReqs)){
                                $lastReq=array_key_last($myReqs)+1;
                                $a=0; foreach($myReqs as $req){ $a++;
                                    if(!empty($req)){
                                        echo'<div class="grid-x" id="recReq'.$a.'"><div class="small-11"><input class="displayBlock marg-0" style="/*border-top-left-radius: 9px; border-bottom-left-radius: 9px;*/" placeholder="Escribelo aquí (si queda en blanco será omitido)" value="'.trim($req).'" name="nReq['.$a.']" type="text"/></div><button type="button" class="small-1 red-bg" style="/*border-top-right-radius: 9px; border-bottom-right-radius: 9px;*/" onclick="killbill(\'recReq'.$a.'\', \'reqs\')"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button></div>';
                                    }
                                }
                            } else{ $lastReq=0; }
                        ?></div>

                        <div style="display:flex;justify-content:center;align-items:center;margin-top:27px;">
                            <button type="submit" class="button secondary bold-hover displayBlock" style="font-size: 1.15em;">GUARDAR<?=@$btn?> &nbsp;<img src="<?=$assetsLink?>images/chevron-right.svg" style="height: 23px; margin-top: -5px;">
                            </button>
                        </div>
                    <?php } else{ echo "<div><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Cargando...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(espera un momento</em> 😬<em>)</em></h3></div></div>"; } ?></div>
                </div>
                <!-- FIN PASO 2 -->
                <!-- PASO 3 -->
                <div class="acordeon change-Scrolldown" style="margin-top: 27px; margin-left: 0;">
                    <input type="radio" name="f-acordeons" id="m3" <?=$swatch3?>>
                    <label for="m3" class="acordeon-titulo" style="margin-left: 0; border-radius: 3px;"><?php
                        if (!isset($loadMode)){ echo'Paso 3: '; } ?>
                        Criterios de Cobro y Precios
                        <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                    </label>
                    <div class="acordeon-content"><?php if ($swatch3 == "checked"){ ?>
                        <input type="hidden" name="wh" value="3">
                        <div class="box-process marg-0" style="background: transparent;">
                            <div class="bp-title">Criterios de Cobro</div>
                            <div class="bp-intertitle">
                                <div class="grid-x grid-padding-x">
                                    <div class="small-12 cell centr-centro-pag">
                                        Primero, explícanos cómo cobrarás por el servicio
                                    </div>
                                    <div class="large-4 small-12 cell">
                                        <center><button type="button" class="button primary bold-hover w-100p dinamic_bp-btn displayBlock" style="border: 1px solid #fefaff; margin-top: 10px; margin-bottom: 0;" onClick="fstAb(0)">Tarifa Única (Plana)</button></center>
                                    </div>
                                    <div class="large-4 small-12 cell">
                                        <center><button type="button" class="button primary bold-hover w-100p dinamic_bp-btn displayBlock" style="border: 1px solid #fefaff; margin-top: 10px; margin-bottom: 0;" onClick="fstAb(1)">Tarifa Variable</button></center>
                                    </div>
                                    <div class="large-4 small-12 cell">
                                        <center><button type="button" class="button primary bold-hover w-100p dinamic_bp-btn displayBlock" style="border: 1px solid #fefaff; margin-top: 10px; margin-bottom: 0;" onClick="fstAb(2)">A Criterio Humano</button></center>
                                    </div>
                                </div>
                            </div><?php if (!isset($loadMode)){ $dsp=""; } else{ $dsp="display: block;"; } ?>
                            <div id="tfDisp" style="<?=@$dsp?>"><?php
                                if (isset($loadMode) && !empty($base)){ $txt="Esta es tu configuración tarifaria actual..."; } else{ $txt="¡Muy bien!, ahora cuéntanos cuánto cobras..."; }
                                ?><center id="tfTx"><h5><br><?=$txt?></h5></center>
                                <div id="spHM"><?php
                                    if (isset($loadMode) && !empty($base)){
                                        $prices = json_decode($base['price_configs'], true, 512, JSON_BIGINT_AS_STRING);
                                        if ($prices[0]['ct'] == 1){ //tarifa plana
                                            echo'<center>
                                            <img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 32px; margin-top: -5px; display: inline-block;">&nbsp;&nbsp;<input type="text" name="price" value="'.number_format($prices[1]['pv'], 0, ',', '.').'" class="w-50p marg-0" style="display: inline-block;" placeholder="10.000" required>
                                            <input type="text" value="'.trim($prices[1]['pc']).'" class="displayBlock w-80p" name="priceComment" placeholder="¿Algo que decir respecto al precio?" style="text-align: center; border-radius: 30px;">
                                            </center>
                                            <input type="hidden" name="pTp" value="pl">';
                                        } elseif ($prices[0]['ct'] == 2){ //tarifa dinámica
                                            echo '<div class="grid-x">
                                                <div class="large-7 small-12 mobOnly-centr-centro-pag">
                                                    <h5 class="marg-0"><b>Precio Base (opcional)</b></h5>
                                                    <img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 32px; margin-top: -5px; display: inline-block;">&nbsp;&nbsp;<input type="text" name="price" value="'.number_format($prices[0]['pb'], 0, ',', '.').'" class="w-80p" style="display: inline-block;" placeholder="0">
                                                </div>
                                                <div class="large-5 small-12 centr-centro-pag">
                                                    <button type="button" class="button secondary bold-hover w-100p dinamic_bp-btn displayBlock marg-0" style="margin-top: 3px;" onClick="addCrit()"><img src="'.$assetsLink.'images/plus-dark.svg" style="height: 15px; margin-top: -3px;"> AGREGAR CRITERIO DE COBRO</button>
                                                </div>
                                            </div>
                                            <input type="hidden" name="pTp" value="dy">
                                            <br class="mobile-only">';

                                            $pOp[0]="Aumenta"; $pOp[1]="Disminuye"; $pOp[2]="Queda pendiente (para cálculo manual)";

                                            #Operadores de Form
                                            $operador[0]="Está completado";
                                            $operador[1]="No está completado";
                                            $operador[2]="Es igual a";
                                            $operador[3]="Es menor a";
                                            $operador[4]="Es mayor a";
                                            $operador[5]="Es diferente de";
                                            $operador[6]="La cantidad de espacios es";
                                            $operador[7]="Hubo respuesta/s";
                                            $operador[8]="No respondió";
                                            $operador[9]="Está en";
                                            $operador[10]="No está en";
                                            $operador[11]="Es el mismo día";
                                            $operador[12]="Es al día siguiente";
                                            $operador[13]="Es en";
                                            $operador[14]="Escribe cualquier fecha";
                                            $operador[15]="No escribe fecha";
                                            $operador[16]="Es \"ahora\"";
                                            $operador[17]="Es en";
                                            $operador[18]="Es antes de las";
                                            $operador[19]="Es después de las";
                                            $operador[20]="Escribe una hora";
                                            $operador[21]="No escribe hora";
                                            $operador[22]="Selecciona";
                                            $operador[23]="No selecciona";
                                            $operador[24]="La cantidad de selecciones es";
                                            $operador[25]="La cantidad de espacios es mayor que";
                                            $operador[26]="La cantidad de espacios es menor que";
                                            $operador[27]="Es en (o más)";
                                            $operador[28]="Es en (o menos)";
                                            $operador[29]="Es en (o más)";
                                            $operador[30]="Es en (o menos)";
                                            $operador[31]="Por cada espacio";
                                            $operador[32]="Por cada selección";

                                            #Operadores de Modalidad
                                            $modOperador[0]="Es"; $modOperador[1]="No es";

                                            #Modalidades
                                            $omod[1]="A domicilio"; $omod[2]="Retiro en Tienda/Punto de Encuentro"; $omod[0]="A distancia"; $omod[3]="Otro (a acordar)";
                                            foreach ($modalidades as $kv => $array) {
                                                $mod[$kv]=$omod[$modalidades[$kv]["md"]];
                                            }


                                            //key0 almacena las configuraciones grales.
                                            foreach ($prices as $key => $data){ if ($key != 0){ echo'
                                            <div class="grid-x" id="recCrit'.$key.'">
                                                <div class="small-11 grid-x">
                                                    <div class="large-2 small-1 h5 centr-centro-pag marg-0">Si</div>
                                                    <div class="small-4">
                                                        <select name="dyC[x'.$key.'][criteria]" class="marg-0" readonly>';
                                                            if ($data['cr'] == -12){ //criterio es una modalidad
                                                                echo'<option value="-12">Modalidad (cumplimiento)</option>';
                                                            } else{
                                                                echo'<option value="'.$data['cr'].'">'.$userForm[$data['cr']]["nm"].'</option>';
                                                            } echo'
                                                        </select>
                                                    </div>
                                                    <div class="small-3">
                                                        <select name="dyC[x'.$key.'][operator]" class="marg-0" readonly>';
                                                            if($data['cr'] == -12){
                                                                $thisOp=$modOperador[$data['op']];
                                                            } else{ $thisOp=$operador[$data['op']]; } echo'
                                                            <option value="'.@$data['op'].'"">'.$thisOp.'</option>
                                                        </select>
                                                    </div>
                                                    <div class="large-3 small-4">'; if($data['cr'] != -12){
                                                        if ($data['op'] == 0 OR $data['op'] == 1 OR $data['op'] == 7 OR $data['op'] == 8 OR $data['op'] == 11 OR $data['op'] == 12 OR $data['op'] == 14 OR $data['op'] == 15 OR $data['op'] == 16 OR $data['op'] == 20 OR $data['op'] == 21 OR $data['op'] == 31 OR $data['op'] == 32){
                                                            echo "<input type='text' class='marg-0 displayBlock' readonly>"; //0
                                                        } elseif ($data['op'] == 2 OR $data['op'] == 3 OR $data['op'] == 4 OR $data['op'] == 5 OR $data['op'] == 6 OR $data['op'] == 25 OR $data['op'] == 26){
                                                            echo "<input type='number' name='dyC[x".$key."][condition]' value='".$data['co'][1]."' class='marg-0 displayBlock' readonly>";//1
                                                        } elseif ($data['op'] == 9 OR $data['op'] == 10){
                                                            //nada
                                                        } elseif ($data['op'] == 13 OR $data['op'] == 27 OR $data['op'] == 28){
                                                            echo "<div class='grid-x'>
                                                            <div class='small-6'><input name='dyC[x".$key."][condition]' value='".$data['co'][1]."' type='number' class='marg-0 displayBlock' readonly></div>
                                                            <div class='small-6'>
                                                                <select name='dyC[x".$key."][condition2]' class='marg-0' readonly>";
                                                                    $tarr[0]="Días"; $tarr[1]="Semanas";
                                                                    optReload($tarr, $data['co'][2]); echo"
                                                                </select>
                                                            </div>
                                                            </div>";//2
                                                        } elseif ($data['op'] == 17 OR $data['op'] == 29 OR $data['op'] == 30){
                                                            echo "<div class='grid-x'>
                                                            <div class='small-6'><input name='dyC[x".$key."][condition]' value='".$data['co'][1]."' type='number' class='marg-0 displayBlock' readonly></div>
                                                            <div class='small-6'>
                                                                <select name='dyC[x".$key."][condition2]' class='marg-0' readonly>";
                                                                    $tarr[0]="Horas"; $tarr[1]="Minutos";
                                                                    optReload($tarr, $data['co'][2]); echo"
                                                                </select>
                                                            </div>
                                                            </div>"; //3
                                                        } elseif ($data['op'] == 18 OR $data['op'] == 19){
                                                            echo "<input name='dyC[x".$key."][condition]' value='".$data['co'][1]."' type='time' class='marg-0 displayBlock' readonly>"; //4
                                                        } elseif ($data['op'] == 22 OR $data['op'] == 23){
                                                            echo "<select name='dyC[x".$key."][condition]' class='marg-0'>";
                                                                foreach ($formulario[$data['cr']]['v'] as $varKey => $nom){
                                                                    if ($data['co'][1] == $varKey){ $selected="selected"; } else{ $selected=null; }
                                                                    echo '<option value=\''.$varKey.'\' '.$selected.'>'.$nom.'</option>';
                                                                }
                                                            echo '</select>'; //id='ncondElem\"+elementId+\"'
                                                        } elseif ($data['op'] == 24){
                                                            echo"<input type='number' name='dyC[x".$key."][condition2]' value='".$data['co'][1]."' class='marg-0' style='display: none;'>"; //id='extraFinger\"+elementId+\"'
                                                        }
                                                        } else{
                                                           echo "<select class='marg-0' name='dyC[x".$key."][condition]' readonly>
                                                           <option value='".$data['co'][1]."'>".$mod[$data['co'][1]]."</option>
                                                           </select>";
                                                        } echo'
                                                    </div>

                                                    <div class="small-3 h5 centr-centro-pag marg-0">El precio</div>
                                                    <div class="large-3 small-4">
                                                        <select name="dyC[x'.$key.'][priceOperator]" class="marg-0" onchange=\'priceSwitch("x'.$key.'")\' id="prswtx'.$key.'">';
                                                            optReload($pOp, $data['pi']);
                                                            if ($data['pi'] == 2){ $disabled="disabled"; } echo'
                                                        </select>
                                                    </div>
                                                    <div class="large-1 small-2" style="display: flex; justify-content: flex-end;"><img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 32px; margin-top: 2px;">&nbsp;&nbsp;</div>
                                                    <div class="large-5 small-3">
                                                        <input name="dyC[x'.$key.'][priceVal]" value="'.number_format(@$data['pv'], 0, ',', '.').'" type="text" class="marg-0 displayBlock" id="priceSwtx'.$key.'" placeholder="10.000" '.@$disabled.'>
                                                    </div>
                                                </div>
                                                <button type="button" class="small-1 red-bg" onclick="killdiv(\'recCrit'.$key.'\')"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button>
                                            </div><br>';
                                            } }
                                        } elseif ($prices[0]['ct'] == 0){ //tarifa manual
                                            echo '<h5 class="marg-0" style="margin-top: 23px !important;"><center>Tarifa manual <em>(a criterio)</em></center></h5>
                                            <input type="hidden" name="pTp" value="mn">';
                                        }
                                    }

                                ?></div>

                                <div style="display:flex;justify-content:flex-end;align-items:center;margin-top:27px;"><br><button type="submit" class="button secondary bold-hover displayBlock" style="font-size: 1.15em; padding-top: 7px; padding-bottom: 7px; margin-right: 17px;">Guardar<?=@$btnF?> &nbsp;<img src="<?=$assetsLink?>images/dark-check-solid.svg" style="height: 20px; margin-top: -5px;"></button></div>
                            </div>
                        </div>
                    <?php } else{ echo "<div><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Cargando...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(espera un momento</em> 😬<em>)</em></h3></div></div>"; } ?></div>
                </div>
                <!-- FIN PASO 3 -->
                <!-- PASO 4 -->
                <div class="acordeon change-Scrolldown" style="margin-top: 27px; margin-left: 0;">
                    <input type="radio" name="f-acordeons" id="m4" <?=$swatch4?>>
                    <label for="m4" class="acordeon-titulo" style="margin-left: 0; border-radius: 3px;"><?php
                        if ($thisItemType == 2){ $tp4="Configuraciones y Documentos"; }
                        elseif ($thisItemType == 4){ $tp4="Configuraciones y Documentos";}

                        if (!isset($loadMode)){ echo'Paso 4: '; } echo $tp4; ?>
                        <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                    </label>
                    <div class="acordeon-content usecheckbox"><?php if ($swatch4 == "checked"){
                        $shippingConf=json_decode($base['shipping_configs'],true,512,JSON_BIGINT_AS_STRING); ?>
                        <input type="hidden" name="wh" value="4">

                        <div class="box-process marg-0" id="reqs">
                            <div class="bp-title">Adjuntar documentación</div>
                            <div class="bp-intertitle">
                                <div class="grid-x grid-padding-x">
                                    <div class="large-7 small-12 cell"><?php
                                        if (!empty($base['msg4f_stp_sv'])){
                                            echo nl2br($base['msg4f_stp_sv']);
                                        } else{
                                            echo "Este tipo de ".mb_strtolower($t)." no requiere que nos envíes documentación.";
                                        }
                                    ?></div>
                                    <div class="large-5 small-12 cell">
                                        <center><button type="button" class="button primary bold-hover w-100p dinamic_bp-btn displayBlock" onClick="add_doc()" style="border: 1px solid #fefaff; margin-top: 10px;" /><img src="<?=$assetsLink?>images/plus.svg" style="height: 15px; margin-top: -3px;"> Agregar Archivo</center>
                                    </div>
                                </div>
                            </div>
                            <div id="docBucket"><?php
                                if (isset($loadMode)){ //si estamos en actualización, obtener los documentos que subió para acreditar esta actividad
                                    $checkFiles=mysqli_query($accBD, "SELECT file, file_nick FROM files WHERE file_type=4 AND acc_owner='$acid'");
                                    if (mysqli_num_rows($checkFiles) > 0){ echo'
                                        <div class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle">';
                                        while ($myFile=mysqli_fetch_assoc($checkFiles)){
                                            if (!empty($myFile['file'])){
                                                $downloadLink=$svVerifDocs.$myFile['file'];
                                                if (!empty(trim($myFile['file_nick']))){
                                                    $fileName=trim($myFile['file_nick']);
                                                } else{
                                                    $exp=explode(".", $myFile['file']);
                                                    $extension=mb_strtoupper(end($exp));
                                                    $fileName="Archivo ".$extension;
                                                }
                                                echo'
                                                <div class="large-3 medium-4 small-6 magic-x-slider-element">
                                                    <a href="'.$downloadLink.'" target="_blank" class="w-100p centr-centro-pag"><img src="'.$assetsLink.'images/file.svg" style="height: 34px;"></a>
                                                    <a href="'.$downloadLink.'" target="_blank" class="centr-centro-pag w-100p white-font wf-hover bold-hover">'.$fileName.'</a>
                                                </div>';
                                            }
                                        } echo'
                                        </div>';
                                    }
                                }  
                            ?></div>
                        </div>

                        <hr class="hr-bp">

                        <div class="box-process marg-0"><?php $snOps[0]="No"; $snOps[1]="Sí"; ?>
                            <div class="bp-title">Configuraciones de la Publicación</div>
                            <div class="bp-cont" style="font-size: 1.16em;">
                                <span>¿Es facturable?&nbsp;
                                    <a class="tipDoor white-font" style="font-family: Titillium-Bold;">
                                        <img src="<?=$assetsLink?>images/question-circle-white.svg" style="margin-top: -5px;">
                                        <span class="dark-font tipContent" style="margin-bottom: -9px !important;">Si emitirás boleta/factura por este servicio, selecciona Sí.</span>
                                    </a>
                                </span><br><?php if (!empty($base['facturable'])){ $r=1; } else{ $r=$base['facturable']; } ?>
                                <select name="fact_Sel" style="border-radius: 4px;"><?php optReload($snOps, $r); ?></select><br><?php

                                if ($thisItemType == 4){ echo'
                                    <span>Habilitar Walk Delivery&nbsp;
                                        <a class="tipDoor white-font" style="font-family: Titillium-Bold;">
                                            <img src="'.$assetsLink.'images/question-circle-white.svg" style="margin-top: -5px;">
                                            <span class="dark-font tipContent" style="margin-bottom: -9px !important;">Si el producto es tangible (como un sandwish) puedes habilitar Walk Delivery como medio de entrega dentro de la misma ciudad.</span>
                                        </a>
                                    </span><br>
                                    <select name="walkd_Sel">'; optReload($snOps, @$base['walk_del']); echo'</select>';
                                }
                                    
                            ?></div>
                        </div>

                        <div style="display:flex;justify-content:center;align-items:center;margin-top:27px;">
                            <button type="submit" class="button secondary bold-hover displayBlock" style="font-size: 1.15em; border-radius: 30px !important; font-family: Titillium-Bold; letter-spacing: 1px;">GUARDAR &nbsp;<img src="<?=$assetsLink?>images/dark-check-solid.svg" style="height: 17px; margin-top: -5px;"></button>
                        </div>
                    <?php } else{ echo "<div><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Cargando...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(espera un momento</em> 😬<em>)</em></h3></div></div>"; } ?></div>
                </div>
                <!-- FIN PASO 4 --><?php
                if(isset($loadMode) && isset($_GET['it_id'])){ echo'
                    <div class="acordeon change-Scrolldown" style="margin-top: 27px; margin-left: 0;">
                        <input type="checkbox" name="f-acordeons" id="m5">
                        <label for="m5" class="acordeon-titulo" style="margin-left: 0; border-radius: 3px;">
                            ELIMINAR OFERTA
                            <img src="'.$assetsLink.'images/trash-alt.svg" class="toReplace ac-lab-down">
                        </label>
                        <div class="acordeon-content usecheckbox">
                            <h3 style="font-family: Titillium-Bold !important; margin-bottom: -2px; line-height: 29px;">¿Estás segur@ que deseas eliminar esta oferta?</h3>
                            <h4><b>El proceso es <u>IRREVERSIBLE</u></b>, por lo que si estás segur@ de lo que haces oprime el siguiente botón:</h4>

                            <div class="centr-centro-pag" style="justify-content: flex-end !important; margin-top: 20px;"><a href="?actMode='.urlencode(base64_encode('kill')).'&it_id='.@$_GET['it_id'].'&delete='.urlencode($killKey).'&'.$bedge_cadena.'" class="button red-bg" style="font-family: Titillium-Bold; border-radius: 30px;">😨🤯😩 &nbsp; <img src="'.$assetsLink.'images/trash-alt.svg" style="height: 13px; margin-top: -4px;"> ELIMINAR OFERTA &nbsp; 😱😧😰</a></div>
                        </div>
                    </div>';
                }
            } ?>
            </div>
        </div><?php

        //if (isset($inCustPr)){
        echo'
            <!--<div class="modal" id="upload">
                <a href="#" class="close"><img src="'.$assetsLink.'images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
                <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; padding: 12px; display: block;">
                    <div style="overflow: auto; height: 100%;">
                        <div style="margin: 17px;" id="ups">
                            <h3 style="margin-bottom: -2px;"><!-Agrega Fotografías a Este Producto->Selecciona las imágenes que vas a subir.</h3><center><br><input type="button" class="button secondary bold-hover w-80p" id="add_Uploader()" onClick="addUploader()" value="Agregar Otra Foto" style="font-size: 1.012em; padding: 7px 9px; border-radius: 15px;" /></center>
                        </div>
                    </div>
                </div>
            </div>-->';
        //}

    ?></div>
</form><?php
//if (isset($inCustPr)){ ?>
    <script> var banana=0;
        function addUploader(){ banana++;
            var div = document.createElement('div');
            div.setAttribute("style", "width: 177px !important; display: inline-block; margin-top: 6px;");
            div.innerHTML = '<input type="file" style="margin: 0; display: block !important;" name="imagenes[]" id="uploadImage'+banana+'" onchange="previewImage('+banana+');"> <div class="prod-upimg-frame"> <img id="uploadPreview'+banana+'"> </div>'; //multiple="multiple" deshabilitado en pos de la vista previa
            document.getElementById('ups').appendChild(div);
        }

        function previewImage(nb) {        
            var reader = new FileReader();         
            reader.readAsDataURL(document.getElementById('uploadImage'+nb).files[0]);         
            reader.onload = function (e) {             
                document.getElementById('uploadPreview'+nb).src = e.target.result;         
            };     
        }
    </script>
<?php //} ?>
<!-- FIN DEL CUERPO -->
</div></div></body><?php

if (@$swatch1 == "checked"){ ?>
<script>
    b=<?=$banana?>; c=<?=$banana?>; d=0;
    
    function addinfo(){
        var div = document.createElement('div'); b++;
        div.setAttribute('class', 'grid-x grid-padding-x w-100p marg-0');
        div.setAttribute('id', 'infoDiv'+b);
        div.innerHTML = '<div class="large-3 small-12 cell cellleft-0 mob-cellleft-normal"><select name="nform[i'+b+'][type]" class="mobmarg-0"><option value="0">Texto Corto</option><option value="1">Texto Largo</option><option value="2">Números</option><option value="3">Resp. Múltiple</option><option value="4">Dirección</option><option value="5">Fecha</option><option value="6">Hora</option></select></div><div class="large-3 small-12 mob-cell mob-cell-medium"><select name="nform[i'+b+'][reqforce]" class="mobmarg-0"><option value="0">Opcional</option><option value="1">Obligatorio</option></select></div><div class="large-5 small-11 cell cellright-0"><input type="text" class="displayBlock" name="nform[i'+b+'][spName]" placeholder="Nombre del Espacio"></div><button type="button" class="small-1 red-bg" style="margin: 0 0 1rem;" onclick="killdiv(\'infoDiv'+b+'\')"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button>';
        document.getElementById('dform').appendChild(div);
    }
    function addfile(){
        var div = document.createElement('div'); c++;
        div.setAttribute('class', 'grid-x grid-padding-x w-100p marg-0');
        div.setAttribute('id', 'sp2fileDiv'+c);
        div.innerHTML = '<div class="large-3 small-12 cell cellleft-0 mob-cellleft-normal"><select name="nform[f'+c+'][type]" class="mobmarg-0"><option value="7">Imágenes</option><option value="8">Documentos</option><option value="9">Otros</option></select></div><div class="large-3 small-12 mob-cell mob-cell-medium"><select name="nform[f'+c+'][reqforce]" class="mobmarg-0"><option value="0">Opcional</option><option value="1">Obligatorio</option></select></div><div class="large-5 small-11 cell cellright-0"><input type="text" class="displayBlock" name="nform[f'+c+'][spName]" placeholder="Nombre del Espacio"></div><button type="button" class="small-1 red-bg" style="margin: 0 0 1rem;" id="add_info()" onclick="killdiv(\'sp2fileDiv'+c+'\')"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button>';
        document.getElementById('dform').appendChild(div);
    }

    a=<?=$agKey?>; function addreq(){ //agregar horario
        var div = document.createElement('div'); a++;
        div.setAttribute('class', 'grid-x');
        div.setAttribute('id', 'agendiv'+a);
        div.innerHTML = '<div class="small-11 grid-x"><div class="large-5 small-7"><input type="date" name="agenda['+a+'][dia]" class="displayBlock w-100p marg-0" required></div><div class="large-4 small-5"><input type="time" name="agenda['+a+'][hora]" class="w-100p displayBlock marg-0" required></div><div class="large-3 small-12 grid-x"><div class="small-2 centr-centro-pag"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 23px;"></div><div class="small-10"><input type="text" placeholder="(opcional)" name="agenda['+a+'][precio]" class="w-100p marg-0 displayBlock"></div></div></div><button type="button" class="small-1 red-bg" onclick="killbill(\'agendiv'+a+'\', \'agenda\')"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button>';
        document.getElementById('agenda').appendChild(div);
        document.getElementById('agendaReqForce').setAttribute('style', 'display: flex;');
    }

    function killdiv(nomDiv){
        var padre = document.getElementById("dform");
        var matarA = document.getElementById(nomDiv);
        padre.removeChild(matarA);
    }

    function killbill(nomDiv, father){
        var padre = document.getElementById(father);
        var matarA = document.getElementById(nomDiv);
        padre.removeChild(matarA);
    }

    function add2rec(id, num){
        var div = document.createElement('div'); d++;
        div.setAttribute('class', 'grid-x small-12');
        div.setAttribute('id', 'newUnderSub'+d);
        div.innerHTML = '<input type="text" class="opcion displayBlock small-11 marg-0" name="nform[d'+num+'][vars][]" placeholder="Opción" required><button onclick=\'killbill("newUnderSub'+d+'", "'+id+'")\' type="button" class="remove small-1 red-bg"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button>';
        document.getElementById(id).appendChild(div);
    }

    $(document).ready(function() {
        $("#add").click(function() {
            var intId = $("#dform  div").length + 1; 
            var fieldWrapper = $("<div class=\"grid-x grid-padding-x w-100p marg-0\" role=\"list\" id=\"field" + intId + "\"/>");
            var spType = $("<div class=\"large-3 small-12 cell cellleft-0 mob-cellleft-normal\"><select name='nform[d"+intId+"][type]' class=\"displayBlock large-3 small-12 marg-0\"><option value='10'>Opc. Múltiple</option><option value='11'>Alternativas</option></select></div>");
            var fName = $("<div class=\"large-4 small-9 cell cellright-0 mob-cellright-normal\"><input type=\"text\" name='nform[d"+intId+"][spName]' class=\"fieldname displayBlock large-4 small-9 marg-0\" placeholder=\"Nombre del Espacio\" /></div>");
            var reqType = $("<div class=\"large-3 small-12 mob-cell\"><select name='nform[d"+intId+"][reqforce]' class=\"displayBlock large-3 small-12 marg-0\"><option value='0'>Opcional</option><option value='1'>Obligatorio</option></select></div>");
            var subWrapper = $("<fieldset class=\"small-12 cell\" id=\"subwrapper"+intId+"\"/>");

            var newButton = $("<button type=\"button\" class=\"new green-bg large-1 small-2\" id=\"new"+intId+"\"><img src=\"<?=$assetsLink?>images/plus.svg\" style=\"height: 15px;\"></button>");
            newButton.click(function() {
                var Id = $("#subwrapper"+intId+" aside").length + 1;

                var subfield = $("<aside class=\"small-12 grid-x grid-padding-x subfield\" style=\"padding-left: 15px;\" id=\"subfield" + Id + "\"/>");
                var Name = $("<input type=\"text\" name='nform[d"+intId+"][vars][]' class=\"opcion displayBlock small-11 marg-0\" placeholder=\"Opción\" />");
                var value = $("<input type=\"number\" name=\"valor"+Id+""+intId+"\" class=\"valor\" placeholder=\" Valor\" />");
                var removeButton1 = $("<button type=\"button\" class=\"remove small-1 red-bg\"><img src=\"<?=$assetsLink?>images/trash-alt.svg\" style=\"height: 15px;\"></button>");

                removeButton1.click(function(){ $(this).parent().remove(); });
                var subdato = $("<input type=\"hidden\" name = \"numero1\" class=\"fieldname form-control\" value=\""+Id+"\" required />");

                subfield.append(Name);
                subfield.append(value);
                subfield.append(removeButton1);
                subfield.append(subdato);

                $("#subwrapper"+intId).append(subfield);
            });
              
            var removeButton = $("<button type=\"button\" id=\"remove\" class=\"remove small-1 red-bg\"><img src=\"<?=$assetsLink?>images/trash-alt.svg\" style=\"height: 15px;\"></button>");
            removeButton.click(function(){ $(this).parent().remove(); });

            var dato = $("<input type=\"hidden\" name = \"numero\" class=\"fieldname displayBlock\" value=\""+intId+"\" required />");

            fieldWrapper.append(spType);
            fieldWrapper.append(reqType);
            fieldWrapper.append(fName);
            fieldWrapper.append(newButton);
            fieldWrapper.append(removeButton);
            fieldWrapper.append(subWrapper);
            fieldWrapper.append(dato);
          
            $("#dform").append(fieldWrapper);
        });

        $(".remove").click(function(){ $(this).parent().remove(); });
    });
</script>
<?php } elseif (@$swatch2 == "checked"){ ?>
<script>
    a = <?=$lastReq?>; 
    function addreq(){
        var div = document.createElement('div'); a++;
        div.setAttribute('class', 'grid-x');
        div.setAttribute('id', 'reqDiv'+a);
        div.innerHTML = '<div class="small-11"><input class="displayBlock marg-0" style="/*border-top-left-radius: 9px; border-bottom-left-radius: 9px;*/" placeholder="Escribelo aquí (si queda en blanco será omitido)" name="nReq['+a+']" type="text"/></div><button type="button" style="/*border-top-right-radius: 9px; border-bottom-right-radius: 9px;*/" class="small-1 red-bg" onclick="killdiv(\'reqDiv'+a+'\')"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button>';
        document.getElementById('reqs').appendChild(div);
    }

    function killdiv(nomDiv){
        var padre = document.getElementById("reqs");
        var matarA = document.getElementById(nomDiv);
        padre.removeChild(matarA);
    }

    function killbill(nomDiv, father){
        var padre = document.getElementById(father);
        var matarA = document.getElementById(nomDiv);
        padre.removeChild(matarA);
    }

    function dispSwitch(elementId){
        var select=document.getElementById("dp"+elementId);
        var selectedOption = select.options[select.selectedIndex].value;
        //alert(selectedOption + ':u:' + elementId + '\n\n');
        if (selectedOption == 1){
            document.getElementById("new"+elementId).style.display="block";
            document.getElementById("subwrapper"+elementId).style.display="block";
        } else if (selectedOption == 0){
            document.getElementById("new"+elementId).style.display="none";
            document.getElementById("subwrapper"+elementId).style.display="none";
        }
    }

    $(document).ready(function() {
        $("#add").click(function() {
            var intId = $("#dform  div").length + 1; 
            var fieldWrapper = $("<div class=\"grid-x grid-padding-x w-100p marg-0\" role=\"list\" id=\"field"+intId+"\"/>");
            <?php if ($thisItemType == 2){ $dirVar="En Dirección/Sucursal"; } elseif ($thisItemType == 4){ $dirVar="Retiro en Tienda/Dirección"; } ?>
            var spMods = $("<div class=\"large-5 small-12 cell cellleft-0 mob-cellleft-normal\"><label>Modalidad<select name='nDisp["+intId+"][mod]' class=\"marg-0\"><option value='1'>A domicilio</option><option value='2'><?=$dirVar?></option><option value='0'>A distancia (digitalmente)</option><option value='3'>Otro (a acordar)</option></select></label></div>");
            var spDisp = $("<div class=\"large-4 small-9 cell cellright-0 mob-cellright-normal\"><label>Disponible<select name='nDisp["+intId+"][dType]' class=\"marg-0\" name=\"dispPanel\" id=\"dp"+intId+"\" onchange=\"dispSwitch("+intId+")\"><option value='0'>A toda hora (siempre)</option><option value='1'>En horario específico</option><option value='2'>En el horario de la sucursal</option><!--<option value='3'>Cuando me quiera conectar</option>--><option value='4'>A acordar</option><option value='5'>Según agenda</option> </select></label></div>");
            var subWrapper = $("<fieldset class=\"small-12 cell\" style=\"display: none;\" id=\"subwrapper"+intId+"\"/>");

            var newButton = $("<button type=\"button\" class=\"new green-bg large-2 white-font df-hover small-2\" style=\"height: 39px; margin-top: 35px; display: none;\" id=\"new"+intId+"\"><img src=\"<?=$assetsLink?>images/plus.svg\" style=\"height: 15px;\"> Horario</button>");
            newButton.click(function() {
                var Id = $("#subwrapper"+intId+" aside").length + 1;

                var subfield = $("<aside class=\"small-12 grid-x grid-padding-x subfield\" style=\"padding-left: 15px; margin-bottom: 6px;\" id=\"subfield" + Id + "\"/>");
                var spRango = $("<div class=\"large-1 small-3 centr-centro-pag\">De</div><div class=\"large-2 small-3\"><input type='time' name='nDisp["+intId+"][horario]["+Id+"][t1]' class=\"displayBlock marg-0 w-100p center\"></div><div class=\"large-1 small-2 centr-centro-pag\">a</div><div class=\"large-2 small-3\"><input type='time' name='nDisp["+intId+"][horario]["+Id+"][t2]' class=\"displayBlock marg-0 w-100p center\"></div><div class=\"large-2 small-1 centr-centro-pag\">&nbsp;hrs.</div>");
                var daySelector = $("<div class=\"mobile-only small-1\"></div><div class=\"large-3 small-10\"><select name='nDisp["+intId+"][horario]["+Id+"][day]' class=\"marg-0\"><option value='0'>Todos los días</option><option value='1'>Lunes</option><option value='2'>Martes</option><option value='3'>Miércoles</option><option value='4'>Jueves</option><option value='5'>Viernes</option><option value='6'>Sábado</option><option value='7'>Domingo</option></select></div>");
                var removeButton1 = $("<button type=\"button\" class=\"remove small-1 red-bg\"><img src=\"<?=$assetsLink?>images/trash-alt.svg\" style=\"height: 15px;\"></button>");

                removeButton1.click(function(){ $(this).parent().remove(); });
                var subdato = $("<input type=\"hidden\" name = \"numero1\" class=\"fieldname form-control\" value=\""+Id+"\" required />");

                subfield.append(daySelector);
                subfield.append(removeButton1);
                subfield.append(spRango);
                subfield.append(subdato);

                $("#subwrapper"+intId).append(subfield);
            });
              
            var removeButton = $("<button type=\"button\" id=\"remove\" class=\"remove small-1 red-bg\" style=\"height: 39px; margin-top: 35px;\"><img src=\"<?=$assetsLink?>images/trash-alt.svg\" style=\"height: 15px;\"></button");
            removeButton.click(function(){ $(this).parent().remove(); });

            var dato = $("<input type=\"hidden\" name = \"numero\" class=\"fieldname displayBlock\" value=\""+intId+"\" required />");

            fieldWrapper.append(spMods);
            fieldWrapper.append(spDisp);
            fieldWrapper.append(newButton);
            fieldWrapper.append(removeButton);
            fieldWrapper.append(subWrapper);
            fieldWrapper.append(dato);
          
            $("#dform").append(fieldWrapper);
        });

        $(".remove").click(function(){ $(this).parent().remove(); });
    });
</script>
<?php } elseif (@$swatch3 == "checked"){
    $criteriaOpts=null; $condOpts=null;

    if(!empty($formulario)){ foreach ($formulario as $key => $array){ $criteriaOpts .= '<option value="'.$key.'">'.$formulario[$key]["nm"].'</option>'; } }
    if (!empty($modalidades)){ $criteriaOpts .= '<option value="-12">Modalidad (cumplimiento)</option>'; } ?>
<script>
    //GUI
        function fstAb(hc){
            document.getElementById("tfDisp").style.display="block";
            document.getElementById("tfTx").style.display="block";
            if (hc == 0){ //Tarifa Plana
                document.getElementById("spHM").innerHTML='<center><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 32px; margin-top: -5px; display: inline-block;">&nbsp;&nbsp;<input type="text" name="price" class="w-50p marg-0" style="display: inline-block;" placeholder="10.000" required><input type="text" class="displayBlock w-80p" name="priceComment" placeholder="¿Algo que decir respecto al precio?" style="text-align: center; border-radius: 30px;"></center><input type="hidden" name="pTp" value="pl">';
            } else if (hc == 1){ //Tarifa Dinámica
                document.getElementById("spHM").innerHTML='<div class="grid-x"><div class="large-7 small-12 mobOnly-centr-centro-pag"><h5 class="marg-0"><b>Precio Base (opcional)</b></h5><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 32px; margin-top: -5px; display: inline-block;">&nbsp;&nbsp;<input type="text" name="price" class="w-80p" style="display: inline-block;" placeholder="0"></div><div class="large-5 small-12 centr-centro-pag"><button type="button" class="button secondary bold-hover w-100p dinamic_bp-btn displayBlock marg-0" style="margin-top: 3px;" onClick="addCrit()"><img src="<?=$assetsLink?>images/plus-dark.svg" style="height: 15px; margin-top: -3px;"> AGREGAR CRITERIO DE COBRO</button></div></div><br class="mobile-only"><input type="hidden" name="pTp" value="dy">';
            } else if (hc == 2){ //Tarifa a Criterio
                document.getElementById("tfTx").style.display="none";
                document.getElementById("spHM").innerHTML='<h5 class="marg-0" style="margin-top: 23px !important;"><center>El precio lo determinarás manualmente.</center></h5><h6><br>Los prestadores de servicios que no muestran su precio de inmediato suelen tener menores conversiones (solicitudes) que los que sí lo hacen.<br><br><b>Puedes utilizar nuestra herramienta <em>"Tarifa Variable"</em> para que nuestro sistema calcule el precio a cobrar automáticamente según tus propios criterios de cobro</b> <u>(opción recomendada)</u>.<br><br>Si estás segur@ de querer cobrar a criterio humano, oprime el botón "Guardar y Finalizar" (lo puedes cambiar más adelante).</h6><input type="hidden" name="pTp" value="mn">';
            }
        }

    //Condicionador Dinámico
    a = 0; function addCrit(){
        var div = document.createElement('div'); a++;
        div.setAttribute('class', 'grid-x');
        div.setAttribute('id', 'criteriaDiv'+a);
        div.setAttribute('style', 'margin-bottom: 23px;');
        div.innerHTML = '<div class="small-11 grid-x"><div class="large-2 small-1 h5 centr-centro-pag marg-0">Si</div><div class="small-4"><select name="dyC['+a+'][criteria]" class="marg-0" id="criteria'+a+'" onchange="condSwitch('+a+')"><option value="0">---</option><?=$criteriaOpts?></select></div><div class="small-3" id="noper'+a+'"><input type="text" class="marg-0 displayBlock" disabled></div><div class="large-3 small-4" id="ncond'+a+'"><input type="text" class="marg-0 displayBlock" disabled></div>                                                                                                              <div class="small-3 h5 centr-centro-pag marg-0">El precio</div><div class="large-3 small-4"><select name="dyC['+a+'][priceOperator]" class="marg-0" onchange="priceSwitch('+a+')" id="prswt'+a+'"><option value="0">Aumenta</option><option value="1">Disminuye</option><option value="2">Queda pendiente (para cálculo manual)</option></select></div><div class="large-1 small-2" style="display: flex; justify-content: flex-end;"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 32px; margin-top: 2px;">&nbsp;&nbsp;</div><div class="large-5 small-3"><input name="dyC['+a+'][priceVal]" type="text" class="marg-0 displayBlock" id="priceSwt'+a+'" placeholder="10.000"></div>       </div><button type="button" class="small-1 red-bg" onclick="killdiv(\'criteriaDiv'+a+'\')"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button><br>';
        document.getElementById('spHM').appendChild(div);
    }

    function killdiv(nomDiv){
        var padre = document.getElementById("spHM");
        var matarA = document.getElementById(nomDiv);
        padre.removeChild(matarA);
    }

    function condSwitch(elementId){
        var select=document.getElementById("criteria"+elementId);
        var selectedOption = select.options[select.selectedIndex].value;
        <?php

        $counter = 0;
        if(!empty($formulario)){
            foreach ($formulario as $key => $array){
                if ($formulario[$key]["tp"] < 7 OR $formulario[$key]["tp"] > 9){
                    if ($counter > 0){ $else="else "; } else{ $else=null; }

                    echo PHP_EOL.$else.'if (selectedOption == '.$key.') {'.PHP_EOL;

                        if ($formulario[$key]["tp"] == 0 OR $formulario[$key]["tp"] == 1){
                            echo'document.getElementById("noper"+elementId).innerHTML="<select name=\'dyC["+elementId+"][operator]\' class=\'marg-0\'><option value=\'0\'>Está completado</option><option value=\'1\'>No está completado</option></select>";';
                            echo'document.getElementById("ncond"+elementId).innerHTML="<input name=\'dyC["+elementId+"][condition]\' type=\'text\' class=\'marg-0 displayBlock\' disabled>";';
                        } elseif ($formulario[$key]["tp"] == 2){ //números
                            echo'document.getElementById("noper"+elementId).innerHTML="<select name=\'dyC["+elementId+"][operator]\' onchange=\'operatorSwitch("+elementId+")\' id=\'opa"+elementId+"\' class=\'marg-0\'><option value=\'2\'>Es igual a</option><option value=\'3\'>Es menor a</option><option value=\'4\'>Es mayor a</option><option value=\'5\'>Es diferente de</option></select>";';
                            echo'document.getElementById("ncond"+elementId).innerHTML="<input name=\'dyC["+elementId+"][condition]\' type=\'number\' class=\'marg-0 displayBlock\'>";';
                        } elseif ($formulario[$key]["tp"] == 3){ //resp. múltiple
                            echo'document.getElementById("noper"+elementId).innerHTML="<select name=\'dyC["+elementId+"][operator]\' onchange=\'operatorSwitch("+elementId+")\' id=\'opa"+elementId+"\' class=\'marg-0\'><option value=\'6\'>La cantidad de espacios es</option><option value=\'25\'>La cantidad de espacios es mayor que</option><option value=\'26\'>La cantidad de espacios es menor que</option><option value=\'31\'>Por cada espacio</option><option value=\'7\'>Hubo respuesta/s</option><option value=\'8\'>No respondió</option></select>";';
                            echo'document.getElementById("ncond"+elementId).innerHTML="<input name=\'dyC["+elementId+"][condition]\' type=\'number\' class=\'marg-0 displayBlock\'>";';
                        } elseif ($formulario[$key]["tp"] == 4){ //dirección
                            echo'document.getElementById("noper"+elementId).innerHTML="<select name=\'dyC["+elementId+"][operator]\' onchange=\'operatorSwitch("+elementId+")\' id=\'opa"+elementId+"\' class=\'marg-0\'><option value=\'9\'>Está en</option><option value=\'10\'>No está en</option></select>";';
                            if (!isset($dirOptions)){
                                $dirOptions=optReload4Return(CitiesSelectOpts(), getActualZoneId(), "js");
                            }
                            echo 'document.getElementById("ncond"+elementId).innerHTML="<select name=\'dyC["+elementId+"][condition]\' class=\'marg-0\'>'.$dirOptions.'</select>";';
                        } elseif ($formulario[$key]["tp"] == 5){ // - fecha
                            echo'document.getElementById("noper"+elementId).innerHTML="<select name=\'dyC["+elementId+"][operator]\' onchange=\'operatorSwitch("+elementId+")\' id=\'opa"+elementId+"\' class=\'marg-0\'><option value=\'11\'>Es el mismo día</option><option value=\'12\'>Es al día siguiente</option><option value=\'13\'>Es en</option><option value=\'27\'>Es en (o más)</option><option value=\'28\'>Es en (o menos)</option><option value=\'14\'>Escribe cualquier fecha</option><option value=\'15\'>No escribe fecha</option></select>";';
                            echo'document.getElementById("ncond"+elementId).innerHTML="<input name=\'dyC["+elementId+"][condition]\' type=\'text\' class=\'marg-0 displayBlock\' disabled>";';
                        } elseif ($formulario[$key]["tp"] == 6){ // - hora
                            echo'document.getElementById("noper"+elementId).innerHTML="<select name=\'dyC["+elementId+"][operator]\' onchange=\'operatorSwitch("+elementId+")\' id=\'opa"+elementId+"\' class=\'marg-0\'><!--<option value=\'16\'>Es \"ahora\"</option>--><option value=\'17\'>Es en</option><option value=\'29\'>Es en (o más)</option><option value=\'30\'>Es en (o menos)</option><option value=\'18\'>Es antes de las</option><option value=\'19\'>Es después de las</option><option value=\'20\'>Escribe una hora</option><option value=\'21\'>No escribe hora</option></select>";';
                            echo'document.getElementById("ncond"+elementId).innerHTML="<input name=\'dyC["+elementId+"][condition]\' type=\'text\' class=\'marg-0 displayBlock\' disabled>";';
                        } elseif ($formulario[$key]["tp"] == 10 OR $formulario[$key]["tp"] == 11){
                            echo'document.getElementById("noper"+elementId).innerHTML="<select name=\'dyC["+elementId+"][operator]\' onchange=\'operatorSwitch("+elementId+")\' id=\'opa"+elementId+"\' class=\'marg-0\'><option value=\'22\'>Selecciona</option><option value=\'23\'>No selecciona</option>';
                            if ($formulario[$key]["tp"] == 10){ //si es selección múltiple
                                echo'<option value=\'24\'>La cantidad de selecciones es</option><option value=\'32\'>Por cada selección</option>';
                                $extraInput = "<input type='number' name='dyC[\"+elementId+\"][condition2]' class='marg-0' id='extraFinger\"+elementId+\"' style='display: none;'>";
                            } else{ $extraInput=null; }
                            echo'</select>";';

                            $condOpts = "<select name='dyC[\"+elementId+\"][condition]' class='marg-0' id='ncondElem\"+elementId+\"'>";
                                foreach ($formulario[$key]["v"] as $varKey => $array){ $condOpts .= '<option value=\''.$varKey.'\'>'.$formulario[$key]["v"][$varKey].'</option>'; }
                            $condOpts .= '</select>';

                            echo PHP_EOL.'document.getElementById("ncond"+elementId).innerHTML="'.$condOpts.$extraInput.'";';
                        }

                    echo '}';

                    $counter += 1;
                }
            }
        }
        if (!empty($modalidades)){
            if ($counter > 0){ $else="else "; } else{ $else=null; } $modalityCondOpts=null;

            echo PHP_EOL.$else.'if (selectedOption == -12){'.PHP_EOL;

                foreach ($modalidades as $kv => $array) {
                    if ($modalidades[$kv]["md"] == 1){ $modalidad = "A domicilio"; }
                    elseif($modalidades[$kv]["md"] == 2){ $modalidad="Retiro en Tienda/Punto de Encuentro"; }
                    elseif ($modalidades[$kv]["md"] == 0){ $modalidad = "A distancia"; }
                    elseif ($modalidades[$kv]["md"] == 3){ $modalidad = "Otro (a acordar)"; }

                    $modalityCondOpts .= '<option value=\"'.$kv.'\">'.$modalidad.'</option>';
                }
                echo'document.getElementById("noper"+elementId).innerHTML="<select name=\'dyC["+elementId+"][operator]\' class=\'marg-0\'><option value=\'0\'>Es</option><option value=\'1\'>No es</option></select>";';
                echo'document.getElementById("ncond"+elementId).innerHTML="<select name=\'dyC["+elementId+"][condition]\' class=\'marg-0\'>'.$modalityCondOpts.'</select>";';

            echo '}';

        } ?> else{
            document.getElementById("noper"+elementId).innerHTML="<input type='text' class='marg-0 displayBlock' disabled>";
            document.getElementById("ncond"+elementId).innerHTML="<input type='text' class='marg-0 displayBlock' disabled>";
        }
    }

    function operatorSwitch(elementId){
        var select=document.getElementById("opa"+elementId);
        var selectedOption = select.options[select.selectedIndex].value;

        if (selectedOption == 0 || selectedOption == 1 || selectedOption == 7 || selectedOption == 8 || selectedOption == 11 || selectedOption == 12 || selectedOption == 14 || selectedOption == 15 || selectedOption == 16 || selectedOption == 20 || selectedOption == 21 || selectedOption == 31 || selectedOption == 32){
            document.getElementById("ncond"+elementId).innerHTML="<input type='text' class='marg-0 displayBlock' disabled>";
        } else if (selectedOption == 2 || selectedOption == 3 || selectedOption == 4 || selectedOption == 5 || selectedOption == 6 || selectedOption == 25 || selectedOption == 26){
            document.getElementById("ncond"+elementId).innerHTML="<input name='dyC["+elementId+"][condition]' type='number' class='marg-0 displayBlock'>";
        } else if (selectedOption == 9 || selectedOption == 10){
            //nada
        } else if (selectedOption == 13 || selectedOption == 27 || selectedOption == 28){
            document.getElementById("ncond"+elementId).innerHTML="<div class='grid-x'><div class='small-6'><input name='dyC["+elementId+"][condition]' type='number' class='marg-0 displayBlock'></div><div class='small-6'><select name='dyC["+elementId+"][condition2]' class='marg-0'><option value='0'>Días</option><option value='1'>Semanas</option></select></div></div>";
        } else if (selectedOption == 17 || selectedOption == 29 || selectedOption == 30){
            document.getElementById("ncond"+elementId).innerHTML="<div class='grid-x'><div class='small-6'><input name='dyC["+elementId+"][condition]' type='number' class='marg-0 displayBlock'></div><div class='small-6'><select name='dyC["+elementId+"][condition2]' class='marg-0'><option value='0'>Horas</option><option value='1'>Minutos</option></select></div></div>";
        } else if (selectedOption == 18 || selectedOption == 19){
            document.getElementById("ncond"+elementId).innerHTML="<input name='dyC["+elementId+"][condition]' type='time' class='marg-0 displayBlock'>";
        } else if (selectedOption == 22 || selectedOption == 23){
            document.getElementById("ncondElem"+elementId).style.display = "block";
            document.getElementById("extraFinger"+elementId).style.display = "none";
        } else if (selectedOption == 24){
            document.getElementById("ncondElem"+elementId).style.display = "none";
            document.getElementById("extraFinger"+elementId).style.display = "block";
        }
        //document.getElementById("ncond"+elementId).innerHTML=selectedOption;
    }

    function priceSwitch(elementId){
        var select=document.getElementById("prswt"+elementId);
        var selectedOption = select.options[select.selectedIndex].value;

        if (selectedOption == 2){
            document.getElementById("priceSwt"+elementId).disabled = true;
        } else{
            document.getElementById("priceSwt"+elementId).disabled = false;
        }
    }
</script>
<?php }  elseif (@$swatch4 == "checked"){ ?>
<script>
    function add_doc(){
        var div = document.createElement('div');
        div.innerHTML = '<input type="file" name="imagenes[]" class="w-100p displayBlock" multiple="multiple">';
        document.getElementById('docBucket').appendChild(div);
    }
</script>
<?php } require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>