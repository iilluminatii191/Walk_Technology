<?php
$extract_get = 0; $extract_post = 0; $extract_order="core"; $js[1]="zepto"; $searchead=true;
$modulo[1] = "analytics"; $modulo[2] = "accounts"; $modulo[3]="profiles"; $modulo[4]="sell-items";
$modulo[5]="categories"; $modulo[6]="zonas";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

if (!empty($_GET['id'])){ $id_decoded=decode($_GET['id']);
    $profile_id = mysqli_real_escape_string($accBD, htmlspecialchars($id_decoded));
    if ($profileInfo = getProfileInfo($profile_id, 3)) {
        if ($profileInfo['profile_visibility'] == 1) {
            $showName = profileShowName($profileInfo, null, $profile_id);
            $img = profileImg($profileInfo);

            $title = $showName; $section = "profile"; $sombra_var=true;
            $dynamic=json_decode($profileInfo['profile_cont'], true, 512, JSON_BIGINT_AS_STRING);
            $dats=json_decode($profileInfo['dats'], true, 512, JSON_BIGINT_AS_STRING);
        } else{ $title = "Perfil Inactivo"; $section = "off-profile"; }
    } else{ $title = "Perfil Inactivo"; $section = "off-profile"; }
    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';

    if ($section == "off-profile"){ exit('<body><br><br><br><br><br><center><h3>Lo sentimos, el perfil que estás buscando se encuentra inactivo 😥</h3></center></body>'); }

    $shareText = "¡Mira!, encontré a $showName en Walk Technology!!!";
    $shareUrl = "https://www.walktechnology.cl/profile/?id=".urlencode($_GET['id']);

    #Chequear si este user está siguiendo a este perfil o no
        if ($enable_dashboard == true){
            $walker_acid = getAccountId(); $myAcid = mysqli_real_escape_string($accBD, $walker_acid);
        } else{ $walker_acid=null; $myAcid=null; }

        if ($walker_acid == decode($_GET['id'])){ $enable_editing = true; }
        if ($enable_dashboard == true && !isset($enable_editing)){ //si la sesión está iniciada y no es el mismo usuario, hace el check de si es seguidor
            $follow = false;

            if ($profile_id != $myAcid) {
                $myInfo=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT following FROM accounts WHERE wid='$myAcid'"));
                $siguiendo=json_decode($myInfo['following'], true, 512, JSON_BIGINT_AS_STRING);
                if (!empty($siguiendo)){
                    if (isset($siguiendo[$profile_id])){
                        $follow = true; $estadoFollowing = $siguiendo[$profile_id];

                        if ($estadoFollowing === -1){ exit('<body><br><br><br><br><br><center><h3>Lo sentimos, ya no puedes interactuar con este perfil 😥</h3></center></body>'); } //el bloqueo puede ocurrir de cualquier manera (si se había suscrito, o bien, a petición del usuario y/o administrador)
                    }
                }

                if (isset($_GET['app']) && $_GET['app'] == "followAct") {
                    if ($follow == false) {
                        $siguiendo[$profile_id]=true;
                        $siguiendo=mysqli_real_escape_string($accBD, json_encode($siguiendo));

                        if (mysqli_query($accBD, "UPDATE accounts SET following='$siguiendo' WHERE wid='$myAcid'")){
                            $follow = true;
                            mysqli_query($accBD, "UPDATE accounts SET followers=followers+1 WHERE wid='$profile_id'");
                        }
                    } else{ //si está bloqueado, simplemente no ejecuta porque la interfaz no lo debería haber dejado oprimir el botón
                        if ($estadoFollowing == true){
                            unset($siguiendo[$profile_id]);
                            $siguiendo=mysqli_real_escape_string($accBD, json_encode($siguiendo));

                            if (mysqli_query($accBD, "UPDATE accounts SET following='$siguiendo' WHERE wid='$myAcid'")){
                                $follow = false;
                                mysqli_query($accBD, "UPDATE accounts SET followers=followers-1 WHERE wid='$profile_id'");
                            }

                            if (isset($_GET['return2'])){ exit('<h4>Redirigiendo... Espera unos instántes</h4>'.PHP_EOL.'<script>window.location.href="'.base64_decode($_GET['return2']).'";</script>'); }
                        }
                    }
                }
            }
        }
} else{
    header("Location: /?error=1");
    echo 12000; exit();
}
?>

<body class="lightdark-bg" style="background: url(<?=$assetsLink?>images/1212.jpg); background-repeat: no-repeat; background-size: cover; background-attachment: fixed;">
    <div class="grid-x oneside-shadowcontainer">
        <div class="large-3 medium-12 small-12 shadow-oneside pfl-bg" style="opacity: .9;">
            <div class="holder-head" style="background-image: url(<?=$img?>);">
                <div class="sombra-inv hh-padding" style="opacity: 1;">
                    <?=$showName?>
                </div>
            </div>
            
            <!--<p class="he-tcontent" style="margin-bottom: 11px; line-height: 1.3em;"><?php
                if ($profileInfo['tipo'] == 1){ echo'EMPRESA DE '; } ?>
                <b>TECNOLOGÍA</b> &#x25aa; <b>SERVICIOS</b> &#x25aa; <b>ARTÍCULOS VARIOS</b>
            </p>-->
            <p class="he-tcontent" style="margin-bottom: 11px; line-height: 1.3em;"><?php
                if ($profileInfo['tipo'] == 1){ echo'<!--<img src="'.$assetsLink.'images/star.svg" style="height: 17px;"> 5.0 &nbsp; | &nbsp;-->'; }
                ?> Miembro desde <b><?=strftime("%B", strtotime($profileInfo['fecha_incorp']))?> de <?=date("Y", strtotime($profileInfo['fecha_incorp']))?></b>
            </p><?php

            #LEER CONFIGURACIONES DEL PERFIL
            $configs=json_decode($profileInfo['profile_configs'], true, 512, JSON_BIGINT_AS_STRING);
            if (isset($configs['showMail']) && $configs['showMail'] == true){ $shMail=true; }
            if (isset($configs['showPhone']) && $configs['showPhone'] == true){ $shFono=true; }
            if (isset($configs['showFechaNac']) && $configs['showFechaNac'] == true){ $shFechaNac=true; }
            if (isset($configs['showSucs']) && $configs['showSucs'] == true){ $shSucs=true; }
            if (isset($configs['showOrigNacionality']) && $configs['showOrigNacionality'] == true){ $shNacion=true; }
            if (isset($configs['allowMessages']) && $configs['allowMessages'] == true){ $btnMsg=true; }

            ?><div class="grid-x grid-padding-x"><?php
                if ($enable_dashboard == true) {
                    if ($profileInfo['tipo'] == 1){
                        $chkBusInfo = $dats;
                    }

                    //BOTÓN IR A SITIO WEB
                    if (@$chkBusInfo['wb'] != null){
                        $pag=$chkBusInfo['wb'];

                        if (strpos($pag, "http://") OR strpos($pag, "https://")){ }
                        else{ $pag="https://".$pag; }
                        $webLink = '<a target="blank_" href="'.$pag.'" class="button secondary w-100p bold-hover" style="font-size: 1em; padding-left: 2px; padding-right: 2px;"><img src="'.$assetsLink.'images/external-link-alt.svg" style="height: 17px;"> &nbsp; IR AL SITIO WEB</a>';
                        $medSize = "medium-6 small-12 cell";
                    } else{ $webLink=null; $medSize = "small-12 cell"; }
                    $webLink = '<div class="'.$medSize.'">'.$webLink.'</div>';

                    //BOTÓN EDITAR PERFIL O DEJAR DE SEGUIR
                    if (isset($enable_editing)){
                        echo'<div class="'.$medSize.'"><a href="/account/dashboard/profile/" class="button secondary w-100p bold-hover" style="font-size: 1em; padding-left: 2px; padding-right: 2px;"><img src="'.$assetsLink.'images/edit.svg" style="height: 17px;"> &nbsp; EDITAR MI PERFIL</a></div>';
                    } else{
                        echo $webLink.'<div class="'.$medSize.'"><a href="?id='.urlencode($_GET['id']).'&app=followAct" class="button secondary w-100p bold-hover" style="font-size: 1em; padding-left: 2px; padding-right: 2px;">';
                            if ($follow == true){
                                echo'<img src="'.$assetsLink.'images/hand-middle-finger.svg" style="height: 17px;"> &nbsp;DEJAR DE SEGUIR';
                            } else{
                                echo'<img src="'.$assetsLink.'images/handshake.svg" style="height: 17px;"> &nbsp; SEGUIR';
                            }
                        echo'</a></div>';
                    }

                    //BOTÓN ENVIAR MENSAJE
                    if (!isset($enable_editing) && isset($btnMsg)){
                        echo'<div class="small-12 cell"><a href="#sendMessage" class="button secondary w-100p bold-hover" style="font-size: 1em; padding-left: 2px; padding-right: 2px;"><img src="'.$assetsLink.'images/envelope-dark.svg" style="height: 17px;"> &nbsp; ENVIAR UN MENSAJE</a></div>';
                    }
                }
                ?><div class="small-12 cell" style="margin-top: -7px;">
                    <p style="font-size: 1em; padding-left: 2px; padding-right: 2px; display: inline-block;">COMPARTIR: &nbsp;</p>
                    <a target="blank_" href="https://www.facebook.com/sharer/sharer.php?u=<?=$shareUrl?>" title="COMPARTIR EN FACEBOOK"><img src="<?=$assetsLink?>images/facebook-f.svg" style="height: 19px; margin-top: -5px;"></a>&nbsp;
                    <a target="blank_" href="https://www.twitter.com/share?text=<?=$shareText?>&url=<?=$shareUrl?>" title="COMPARTIR EN TWITTER"><img src="<?=$assetsLink?>images/twitter.svg" style="height: 19px; margin-top: -5px;"></a>&nbsp;
                    <a target="blank_" href="whatsapp://send?text=<?=$shareText.$shareUrl?>" title="COMPARTIR POR WHATSAPP"><img src="<?=$assetsLink?>images/whatsapp.svg" style="height: 19px; margin-top: -5px;"></a>&nbsp;
                    <!--<a href="" title="COMPARTIR POR WECHAT"><img src="<?=$assetsLink?>images/weixin.svg" style="height: 19px;"></a>&nbsp;
                    <a href="" title="COMPARTIR POR SKYPE"><img src="<?=$assetsLink?>images/skype.svg" style="height: 19px;"></a>&nbsp;-->
                    <a target="blank_" href="http://pinterest.com/pin/create/button/?url=<?=$shareUrl?>&description=<?=$shareText?>&media=" title="COMPARTIR EN PINTEREST"><img src="<?=$assetsLink?>images/pinterest.svg" style="height: 19px; margin-top: -5px;"></a>&nbsp;
                    <a target="blank_" href="https://www.linkedin.com/shareArticle?mini=true&url=<?=$shareUrl?>&title=<?=$shareText?>" title="COMPARTIR EN LINKEDIN"><img src="<?=$assetsLink?>images/linkedin.svg" style="height: 19px; margin-top: -5px;"></a>
                </div>
            </div><?php

            if ($profileInfo['tipo'] == 1){ $d="nosotros"; } else{ $d="mí"; }
            if (!empty($profileInfo['profile_bio'])){ echo'
                <p class="he-title">Acerca de '.$d.'</p>
                <p class="he-tcontent" style="line-height: 1.4em; letter-spacing: .08px;">
                    '.nl2br($profileInfo['profile_bio']).'
                </p>';
            }

            // OR isset($shMail) OR isset($shFechaNac)
            if (!empty($dynamic) OR $profileInfo['tipo'] == 1 OR isset($shFono) OR isset($shSucs) OR isset($shNacion)){ echo'
                <p class="he-title"><img src="'.$assetsLink.'images/info-circle.svg" style="height: 23px; margin-top: -5px;"> &nbsp;Información</p>
                <div class="he-tcontent" style="line-height: 1.4em; letter-spacing: .08px;">';

                if ($profileInfo['tipo'] == 1 && !empty(@$chkBusInfo)){
                    $segmentos[0]="Pyme"; $segmentos[1]="Medianas Empresas"; $segmentos[2]="Grandes Empresas";
                    echo'<b>Segmento (Tamaño de la Empresa):</b><br>
                    '.$segmentos[$chkBusInfo['sg']].'<br><br>';

                    if (!empty($chkBusInfo['ae'])){ echo'
                        <b>Año de Establecimiento:</b><br>
                        '.$chkBusInfo['ae'].'<br><br>';
                    }
                    //<!--<b>Sede Central:</b><br> Lautaro, IX Región, Chile.-->
                }

                //if (isset($shMail)){ echo'<b>Correo Electrónico:</b><br>'.$.'<br><br>'; }
                if (isset($shFono)){ echo'<b>Teléfono:</b><br>'.$profileInfo['fono'].'<br><br>'; }
                //if (isset($shFechaNac)){
                    //if ($profileInfo['tipo'] == 1){ $fnName="Aniversario"; } else{ $fnName="Nacimiento"; }
                    //echo'<b>:</b><br>'.$.'<br><br>';
                //}
                if (isset($shSucs) && $profileInfo['tipo'] == 1){
                    $get=mysqli_query($accBD, "SELECT zona, direccion FROM acc_address WHERE account='$profile_id' AND estado=1");

                    if (mysqli_num_rows($get) > 0){ echo'
                        <b>Sucursales:</b><br>
                        <ul style="list-style-type: square !important;">';
                            while ($suc=mysqli_fetch_assoc($get)){
                                $zona=$suc['zona']; $dir=$suc['direccion'];
                                if (!empty($dir)){
                                    if (!isset($z[$zona])){ $z[$zona]=getZoneNameById($zona); }
                                    echo '<li>'.$dir.", <b>".$z[$zona]."</b></li>";
                                }
                            } echo'
                        </ul>
                        <br><br>';
                    }
                }

                if (!empty(@$dynamic[1])) {
                    foreach ($dynamic[1] as $reg_id => $passing1){
                        echo'<b>'.$dynamic[1][$reg_id][0].'</b><br>
                        '.$dynamic[1][$reg_id][1].'<br><br>';
                    }
                } echo'

                </div>';
            } ?>
        </div>
        <div class="large-9 medium-12 small-12" id="odin" style="background-color: rgb(58 0 222 / 21%);">
            <div class="desktop-only" style="margin: 28px;">
                Estás en: &nbsp; <a href="/" class="white-font wf-hover bold">INICIO</a> &nbsp; >  &nbsp; PERFIL DE <?=mb_strtoupper($showName)?>
            </div>
            <div class="medium-container marg-0" style="padding-top: 0;">
                <div class="grid-x grid-padding-x" id="landingSide">
                    <div class="large-7 medium-12 small-12"><?php

                        if (!empty(@$dynamic[0])){ ?>
                            <div class="acordeon change-Scrolldown" style="margin-top: 5px;">
                                <input type="radio" name="f-acordeons" id="p3">
                                <label for="p3" class="acordeon-titulo" style="border-radius: 7px;">
                                    <img src="<?=$assetsLink?>images/user_s.svg" style="height: 23px; margin-top: -5px; margin-right: 7px;">
                                    Sobre <?=$d?>
                                    <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                                </label>
                                <div class="acordeon-content"><?php
                                    foreach ($dynamic[0] as $reg_id => $passing2){
                                        echo'<h4 class="marg-0" style="font-family: Titillium-Bold;">'.$dynamic[0][$reg_id][0].'</h4>
                                        <hr class="marg-0">
                                        <h5>'.nl2br($dynamic[0][$reg_id][1]).'</h5>';
                                    }
                                ?></div>
                            </div><?php
                        }

                        if ($profileInfo['tipo'] == 0){ //persona ?>
                            <div class="acordeon change-Scrolldown" style="margin-top: 5px;">
                                <input type="radio" name="f-acordeons" id="p2">
                                <label for="p2" class="acordeon-titulo" style="border-radius: 7px;">
                                    <img src="<?=$assetsLink?>images/briefcase.svg" style="height: 23px; margin-top: -5px; margin-right: 7px;">
                                    Experiencia Laboral
                                    <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                                </label>
                                <div class="acordeon-content"><?php //cf=curriculum file
                                    if (!empty($dats['cf']) OR !empty($dynamic[2])){
                                        if (!empty($dats['cf']) && @$configs['showCurriculum'] == true){
                                            echo'<div class="centr-centro-pag"><a href="'.$curriculum_dir.$dats['cf'].'" class="button secondary bold" style="font-size: 1.14em; padding: 7.89px; border-radius: 30px;"><img src="'.$assetsLink.'images/file-download.svg" style="height: 21px; margin-top: -4px; margin-left: 3px;">&nbsp;&nbsp;Descargar Curriculum</a></div>';
                                        }

                                        $dt=array(); $dt[1]="01"; $dt[2]="02"; $dt[3]="03"; $dt[4]="04"; $dt[5]="05"; $dt[6]="06"; $dt[7]="07"; $dt[8]="08"; $dt[9]="09"; $dt[10]="10"; $dt[11]="11"; $dt[12]="12";

                                        if (!empty($dynamic[2])) { echo'
                                            <div class="grid-x">';
                                                foreach ($dynamic[2] as $ky => $xp){
                                                    if ($xp[2] > 0){ $hasta=' al <b>'.$dt[$xp[2]].'/'.$xp[3].'</b>'; }
                                                    else{ $hasta=null; } echo'

                                                    <div class="large-6 small-12 card" style="padding: 4px;">
                                                        <div style="background: #fafad2a3;padding: 13px;border-radius: 11px;color: mediumblue;">
                                                            <p style="font-size: 1.4em;font-family: Titillium-Bold;margin: 0;color: darkblue;line-height: 21px;">'.$xp[4].'</p>
                                                            <p style="margin-top: 4px;font-size: 1.05em;font-style: italic;margin-bottom: 4px;letter-spacing: .5px;color: blue;line-height: 16px;">En '.$xp[6].'</p>
                                                            <p style="font-family: Titillium-Regular;line-height: 19px;margin-bottom: 15px;text-align: end;margin-top: 11px;padding-right: 2px;font-size: 1.09em;">'.$xp[5].'</p>
                                                            <p style="margin-top: -6px;font-size: .85em;font-style: italic;margin-bottom: 4px;letter-spacing: .5px;text-align: end;font-family: Titillium-Thin;margin-right: -2px !important;color: darkblue;">Desde el <b>'.$dt[$xp[0]].'/'.$xp[1].'</b>'.$hasta.'</p>
                                                        </div>
                                                    </div>';
                                                } echo'
                                            </div>';
                                        }
                                    } else{
                                        echo'<div class="centr-centro-pag h4">Sin información</div>';
                                }
                                    
                                    ?><!--<h4>2017</h4>
                                    <div style="padding-right: .9375rem; padding-left: .9375rem;    margin-bottom: 18px;">
                                        <div class="card mix10-bg white-font marg-0">
                                            <div class="grid-x">
                                                <div class="large-7 small-12">
                                                    <a class="white-font wf-hover" href="/search-flow/carrier/works/" style="font-size: 1.43em;">Asesor de Accionistas</a>&nbsp;
                                                    <a class="tipDoor">
                                                        <img src="<?=$assetsLink?>images/question-circle-regular.svg" style="margin-top: -10px;">
                                                        <span class="dark-font tipContent">No hemos podido verificar directamente que este dato sea verídico.</span>
                                                    </a><br>
                                                    <span style="font-size: 1.21em;">En <em>Independiente <b>(sin empleador)</b></em>.</span>
                                                </div>
                                                <div class="large-5 small-12" style="font-size: 1.12em; text-align: right;">
                                                    <img src="<?=$assetsLink?>images/flag.svg" style="height: 13px; margin-top: -6px;"> &nbsp; Desde <b>Julio 2018</b><br>
                                                    <img src="<?=$assetsLink?>images/flag-checkered.svg" style="height: 13px; margin-top: -6px;"> &nbsp; Hasta <b>Hoy</b> <em>(vigente)</em>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="acordeon change-Scrolldown" style="margin-top: 5px;">
                                            <input type="checkbox" name="dif" id="d1">
                                            <label for="d1" class="acordeon-titulo marg-0" style="margin-top: -6.3px !important; background: #b400f5;">Ver Detalles<img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                                            </label>
                                            <div class="acordeon-content">
                                                gsdfgdfsg
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <h4>2016</h4>
                                    <div style="padding-right: .9375rem; padding-left: .9375rem;">
                                        <div class="card mix10-bg white-font">
                                            <div class="grid-x">
                                                <div class="large-7 small-12">
                                                    <a class="white-font wf-hover" href="/search-flow/carrier/works/" style="font-size: 1.43em;">Bibliotecario/a</a>&nbsp;
                                                    <a class="tipDoor">
                                                        <img src="<?=$assetsLink?>images/check-circle.svg" style="margin-top: -10px;">
                                                        <span class="dark-font tipContent">Esta información ha sido corroborada por Walk Technology, por lo que es VERÍDICA.</span>
                                                    </a><br>
                                                    <span style="font-size: 1.21em;">En <a class="white-font wf-hover" href="/social/profile/empresa.html">Librería La Vela</a>, Valdivia.</span>
                                                </div>
                                                <div class="large-5 small-12" style="font-size: 1.12em; text-align: right;">
                                                    <img src="<?=$assetsLink?>images/flag.svg" style="height: 13px; margin-top: -6px;"> &nbsp; Desde <b>Noviembre 2016</b><br>
                                                    <img src="<?=$assetsLink?>images/flag-checkered.svg" style="height: 13px; margin-top: -6px;"> &nbsp; Hasta <b>Diciembre 2021</b>
                                                </div>
                                            </div>
                                        </div>
                                    </div>-->
                                </div>
                            </div><?php
                        } ?>

                        <div class="acordeon change-Scrolldown" style="margin-top: 5px;">
                            <input type="radio" name="f-acordeons" onclick="getTrabajos()" id="p4"><!-- onclick="window.location.href=''"-->
                            <label for="p4" class="acordeon-titulo" style="border-radius: 7px;">
                                <img src="<?=$assetsLink?>images/globe.svg" style="height: 23px; margin-top: -5px; margin-right: 7px;">
                                Ofertas de Trabajo
                                <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                            </label>
                            <div class="acordeon-content" id="trabajos">
                                <center style="font-size: 1.9em; background: #0006; border-radius: 100px; font-family: Titillium-Bold; letter-spacing: 1px;"><img src="<?=$assetsLink?>infinity-loader.svg" style="height: 93px;"><p style="margin-top: -20px; padding-bottom: 15px;">Cargando...</p></center>
                                <!--<div class="card shadow dark-bg white-font">
                                    <div class="grid-x">
                                        <div class="large-8 medium-12 small-12">
                                            <h4 class="bold">Gerente de Finanzas</h4>
                                            <p style="line-height: 19px; margin: 0;">Lorem ipsum lorem ipsum lorem ipsum lorem ipsum lorem ipsum lorem ipsum lorem ipsum lorem ipsum lorem ipsum lorem ipsum lorem ipsum lorem ipsum lor...</p>
                                        </div>
                                        <div class="large-4 medium-12 small-12" style="font-size: 1.12em;">
                                            <img src="<?=$assetsLink?>images/file-contract.svg"  class="compact-fa">&nbsp;
                                            Full-Time<br>
                                            
                                            <img src="<?=$assetsLink?>images/money-bill-wave-white.svg"  class="compact-fa">&nbsp;
                                            $22.361.124 al mes<br>
                                            
                                            <img src="<?=$assetsLink?>images/star.svg" class="compact-fa">&nbsp;
                                            Sin calificaciones
                                        </div>
                                    </div>
                                    <br><a href="/search-flow/carrier/works/" style="font-size: 1.25em; padding: 7px; border: 1px solid #fefaff;" class="button primary w-100p bold-hover marg-0">VER MÁS DETALLES &nbsp;<img src="<?=$assetsLink?>images/arrow-right.svg" style="height: 21px; margin-top: -3px;"></a>
                                </div>
                                
                                <br><center><a href="" style="font-size: 1.4em; padding: 9px 7px; border-radius: 30px; border: 2px solid #5F00E5;" class="button secondary w-80p bold marg-0">&nbsp; Ver todas las ofertas laborales&nbsp;</a></center>-->
                            </div>
                        </div>

                        <div class="acordeon change-Scrolldown" style="margin-top: 5px;">

                            <input type="radio" name="f-acordeons" id="p1" checked>
                            <label for="p1" class="acordeon-titulo" style="border-radius: 7px;">
                                <img src="<?=$assetsLink?>images/concierge-bell.svg" style="height: 23px; margin-top: -5px; margin-right: 7px;">
                                Productos y Servicios
                                <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                            </label>
                            <?php //AGREGAR BUSCADOR DE ÍTEMS ?>
                            <div class="acordeon-content marg-0" style="width: 100%; padding: 0 6px; padding-top: 19px;"><?php
                                $getInv=mysqli_query($alienBD, "SELECT DISTINCT pid FROM pr_inventory WHERE acc_owner='$profile_id' AND estado=1 ORDER BY inventor_id DESC LIMIT 7");
                                $getSv=mysqli_query($alienBD, "SELECT DISTINCT categoria FROM sv_plantillas WHERE seller_id='$profile_id' ORDER BY t_id DESC LIMIT 7");

                                if (@mysqli_num_rows($getInv) > 0 OR @mysqli_num_rows($getSv) > 0){

                                    if (@mysqli_num_rows($getInv) > 0){ $enableFcProd=true; echo'
                                        <div class="w-100p" style="/* border: solid 1.5px #551af4; */padding: 0 15px; padding-top: 9px; background: #00000047;"><!--mix8-v-bg-->
                                            <div class="grid-x grid-padding-x">
                                                <h3 class="large-6 small-12 cell bold marg-0">Productos</h3>
                                                <a onclick="getProductos(1)" class="large-6 small-12 cell h4 marg-0 right-align white-font wf-hover" style="padding-top: 3.9px;">
                                                    Ver todos <img src="'.$assetsLink.'images/arrow-right.svg" style="height: 23px; margin-top: -5px; margin-right: 7px;"></a>

                                                <div class="small-12"><hr style="margin-bottom: 15px; border-bottom: 1px solid #fefaff; margin-top: 3px;"></div>
                                            </div>

                                            <div class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle">';
                                                while ($inv=mysqli_fetch_assoc($getInv)){
                                                    $thisPr=$inv['pid'];
                                                    $pr=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT nombre, images FROM productos WHERE prid='$thisPr'"));

                                                    $sPros=array();
                                                    $sPros[$thisPr]['nombre']=$pr['nombre'];
                                                    $sPros[$thisPr]['img']=pr1stImage($pr['images']);
                                                    $sPros[$thisPr]['priceRank']=null;
                                                    $sPros[$thisPr]['blank']=true;

                                                    sPros_UI_parser($thisPr, $sPros, 'large-4 medium-6 small-12 cell magic-x-slider-element', "padding-bottom: 5px;");
                                                    unset($sPros);
                                                } echo'
                                            </div>
                                        </div>'; $okProducts=true;
                                    }

                                    if (@mysqli_num_rows($getSv) > 0){ $enableFcServ=true;
                                        if (isset($okProducts)){ echo'<br>'; } echo'
                                        <div class="w-100p" style="/* border: solid 1.5px #551af4; */padding: 0 15px; padding-top: 9px; background: #00000047;"><!--mix8-v-bg-->
                                            <div class="grid-x grid-padding-x">
                                                <h3 class="large-6 small-12 cell bold marg-0">Servicios</h3>
                                                <a onclick="getServicios(1)" class="large-6 small-12 cell h4 marg-0 right-align white-font wf-hover" style="padding-top: 3.9px;">
                                                    Ver todos <img src="'.$assetsLink.'images/arrow-right.svg" style="height: 23px; margin-top: -5px; margin-right: 7px;"></a>

                                                <div class="small-12"><hr style="margin-bottom: 15px; border-bottom: 1px solid #fefaff; margin-top: 3px;"></div>
                                            </div>

                                            <div class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle">';
                                            while ($stock=mysqli_fetch_assoc($getSv)){
                                                $cid=$stock['categoria'];
                                                $cat = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT etiqueta, imagen FROM categorias WHERE cid='$cid'"));
                                                $cat['blank']=true;

                                                svGral_UI_parser($cid, $cat, 'large-4 medium-6 small-12 cell magic-x-slider-element"', "padding-bottom: 5px;"); // target="_blank
                                            } echo'
                                            </div>
                                        </div>';
                                    }
                                } else{
                                    echo '<br><center><h3>Este perfil no ofrece productos ni servicios en Walk Technology 😭</h3><br></center>';
                                }
                            ?></div>
                        </div>

                    </div>
                    <div class="large-5 medium-12 small-12 cell mob-marg-top-30px mob-semcell-left" style="opacity: .86;">
                        <div class="shadow-oneside profile-rightside white-font" style="border-radius: 3px !important;">
                            <h5 class="bold prs-padding">PUBLICACIONES</h5><?php
                            posts(0, $profile_id, 12, null);
                        ?></div>
                            <hr style="margin-left: 13px; margin-right: 13px;">
                        <div class="shadow-oneside profile-rightside white-font" style="border-radius: 3px !important;">
                            <h5 class="bold prs-padding">CALIFICACIONES Y RESEÑAS</h5>
                            
                            <center><h4 style="padding: 7%;">No hay calificaciones ni reseñas para este perfil 😊.</b></h4></center>
                            <!--<div class="post white-font">
                                <p class="metadata">
                                    <img src="<?=$assetsLink?>images/user.svg" style="height: 17px;">
                                    Publicado por <b>Juanito Pérez</b><br>
                                    
                                    <img src="<?=$assetsLink?>images/calendar-alt.svg" style="height: 17px;">
                                    27/04/2021 a las 18:23hrs.<br>
                                    
                                    <img src="<?=$assetsLink?>images/star.svg" style="height: 17px;">
                                    <b>5.0 estrellas</b><br>
                                </p>
                                Lorem ipsum dolor sit amet lorem ipsum dolor sit amet lorem ipsum dolor sit amet
                            </div>
                            <div class="post white-font">
                                <p class="metadata">
                                    <img src="<?=$assetsLink?>images/user.svg" style="height: 17px;">
                                    Publicado por <b>Juanito Pérez</b><br>
                                    
                                    <img src="<?=$assetsLink?>images/calendar-alt.svg" style="height: 17px;">
                                    27/04/2021 a las 18:23hrs.<br>
                                    
                                    <img src="<?=$assetsLink?>images/star.svg" style="height: 17px;">
                                    <b>5.0 estrellas</b><br>
                                </p>
                                Lorem ipsum dolor sit amet lorem ipsum dolor sit amet lorem ipsum dolor sit amet
                            </div>
                            <div class="post white-font">
                                <p class="metadata">
                                    <img src="<?=$assetsLink?>images/user.svg" style="height: 17px;">
                                    Publicado por <b>Juanito Pérez</b><br>
                                    
                                    <img src="<?=$assetsLink?>images/calendar-alt.svg" style="height: 17px;">
                                    27/04/2021 a las 18:23hrs.<br>
                                    
                                    <img src="<?=$assetsLink?>images/star.svg" style="height: 17px;">
                                    <b>5.0 estrellas</b><br>
                                </p>
                                Lorem ipsum dolor sit amet lorem ipsum dolor sit amet lorem ipsum dolor sit amet
                            </div>
                            <div class="post white-font">
                                <p class="metadata">
                                    <img src="<?=$assetsLink?>images/user.svg" style="height: 17px;">
                                    Publicado por <b>Juanito Pérez</b><br>
                                    
                                    <img src="<?=$assetsLink?>images/calendar-alt.svg" style="height: 17px;">
                                    27/04/2021 a las 18:23hrs.<br>
                                    
                                    <img src="<?=$assetsLink?>images/star.svg" style="height: 17px;">
                                    <b>5.0 estrellas</b><br>
                                </p>
                                Lorem ipsum dolor sit amet lorem ipsum dolor sit amet lorem ipsum dolor sit amet
                            </div>-->
                        </div>
                    </div>
                </div>
                <div id="workerSide" style="display: none;">
                    <br class="mobile-only">
                    <h1 class="marg-0" style="font-family: Titillium-Bold;">TRABAJOS DISPONIBLES</h1>
                    <a onclick="backLanding()" class="h4 bold cursiva wf-hover"><img src="<?=$assetsLink?>images/chevron-left-white.svg" style="height: 14px; margin-top: -4px;"> &nbsp;Volver atrás</a>
                    <div id="workerSideCT"></div>
                </div>
                <div id="productSide" style="display: none;">
                    <br class="mobile-only">
                    <h1 class="marg-0" style="font-family: Titillium-Bold;">CATÁLOGO DE PRODUCTOS</h1>
                    <a onclick="backLandingPr()" class="h4 bold cursiva wf-hover"><img src="<?=$assetsLink?>images/chevron-left-white.svg" style="height: 14px; margin-top: -4px;"> &nbsp;Volver atrás</a>
                    <br><div id="productSideCT">
                        <center style="font-size: 1.9em; background: #0006; border-radius: 100px; font-family: Titillium-Bold; letter-spacing: 1px;"><img src="<?=$assetsLink?>infinity-loader.svg" style="height: 93px;"><p style="margin-top: -20px; padding-bottom: 15px;">Cargando...</p></center>
                    </div>
                </div>
                <div id="servSide" style="display: none;">
                    <br class="mobile-only">
                    <h1 class="marg-0" style="font-family: Titillium-Bold;">CATÁLOGO DE SERVICIOS</h1>
                    <a onclick="backLandingSv()" class="h4 bold cursiva wf-hover"><img src="<?=$assetsLink?>images/chevron-left-white.svg" style="height: 14px; margin-top: -4px;"> &nbsp;Volver atrás</a>
                    <br><div id="servSideCT">
                        <center style="font-size: 1.9em; background: #0006; border-radius: 100px; font-family: Titillium-Bold; letter-spacing: 1px;"><img src="<?=$assetsLink?>infinity-loader.svg" style="height: 93px;"><p style="margin-top: -20px; padding-bottom: 15px;">Cargando...</p></center>
                    </div>
                </div>
            </div>
        </div>
    </div><?php
if ($enable_dashboard == true && !isset($enable_editing) && isset($btnMsg)){ ?>
    <script>
        function sendMsg(){
            $.ajax({
                type: 'POST', 
                url: 'sendMessage.php?mr=<?=urlencode($_GET['id'])?>',
                data: $('#msgForm').serialize(),
                beforeSend: function () {
                    window.location.hash = '#sending';
                },
                success: function (data){
                    $("#nepal").html(data);
                    window.location.hash = '#';
                },
                error: function (data){ //window.history.back(1);
                    alert("Ha ocurrido un error de conexión al intentar enviar el mensaje 😭. Por favor intenta nuevamente más tarde.");
                    window.location.hash = '#';
                }
            });
        }
    </script>
    <div id="nepal"></div>
    <div class="modal" style="top: 0 !important;" id="sending">
        <div class="centr-centro-pag">
            <span style="font-family: Titillium-Bold;position: absolute;font-size: 2em;">ENVIANDO MENSAJE...</span>
            <img src="<?=$assetsLink?>loading.svg" style="width: 30vw;">
        </div>
    </div>
    <div class="modal modal-centr-centro-pag" style="top: 0 !important; background: rgb(0 114 255 / 92%)/*rgb(0 184 255 / 95%)*/ !important;" id="sendMessage">
        <div class="content" style="justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; max-height: unset !important; margin-top: 110px;">
            <div class="overflow-x-pinkStyle" style="overflow: auto; height: 100%;">
                <span style="font-size: 2em; font-family: Titillium-Bold; line-height: 30px; margin-bottom: 15px; display: block;">¡Vamos a enviarle un mensaje 🤩!</span>
                

                <form id="msgForm" method="post" enctype="multipart/form-data">
                    
                    <label for="asunto" class="displayBlock bold" style="font-size: 1.4em;">¿De qué trata? (Asunto)</label>
                    <input type="text" id="asunto" name="asunto" placeholder="Escribe aquí el asunto del mensaje" required>
    
                    <label for="mensaje" class="displayBlock bold" style="font-size: 1.4em;">¿Qué le quieres decir?</label>
                    <textarea id="mensaje" name="mensaje" placeholder="Escribe aquí el mensaje" required rows="6"></textarea>
    
                    <div class="grid-x grid-padding-x" style="margin-top: 40px !important;">
                        <div class="large-8 small-12 cell">
                            <button onclick="sendMsg()" type="button" class="button primary w-100p" style="font-size: 1.19em; font-family: Titillium-Bold; border: solid 4px; border-radius: 60px;"><img src="<?=$assetsLink?>images/rss.svg" style="height: 17px;margin-top: -7px;"> &nbsp;ENVIAR MENSAJE</button>
                        </div>
                        <div class="large-4 small-12 cell">
                            <a href="#" class="button secondary w-100p" style="font-size: 1.19em; font-family: Titillium-Bold; border: solid 4px; border-radius: 60px;">MEJOR NO 😥</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div><?php
} ?>
<div id="indonesia"></div>
<!-- TRABAJOS -->
<script id="inador">
    function getTrabajos(){
        $.ajax({
            type: 'POST', 
            url: 'getWorks.php?wn=<?=urlencode($_GET['id'])?>',
            data: null,
            success: function (data){
                $("#indonesia").html(data);
            },
            error: function (data){ //window.history.back(1);
                alert("Ha ocurrido un error de conexión 😭. Por favor intenta nuevamente más tarde o cambia a una conexión más estable.");
                let banana=document.getElementById('p4'); banana.checked = !banana.checked;
                let banano=document.getElementById('p1'); banano.checked = !banano.checked;
            }
        });
    }
</script>
<script>
    var ornitorrinco=false;
    function backLanding(){
        let banana=document.getElementById('p4'); banana.checked = !banana.checked;
        let banano=document.getElementById('p1'); banano.checked = !banano.checked;

        document.getElementById("landingSide").removeAttribute("style");
        document.getElementById("workerSide").setAttribute("style", "display: none !important;");
        //document.getElementById("odin").removeAttribute("style");

        if (ornitorrinco == false) {
            document.getElementById("inador").innerHTML="pe rry (musiquita)";
            document.getElementById("p4").setAttribute("onclick", "reshowTrabajos()");
        }
        ornitorrinco=true;
    }

    function reshowTrabajos(){
        //document.getElementById("odin").setAttribute("style", "background-color: rgb(58 0 222 / 21%);");
        document.getElementById("workerSide").removeAttribute("style");
        document.getElementById("landingSide").setAttribute("style", "display: none !important;");
    }
</script>
<!-- PRODUCTOS Y SERVICIOS -->
<script><?php
if (isset($enableFcProd)){ ?>
    function getProductos(p){
        if (p < 1) { alert("Error"); } else{
            $.ajax({
                type: 'POST', 
                url: 'getProductos.php?wn=<?=urlencode($_GET['id'])?>&p='+p,
                data: null,
                beforeSend: function (){
                    document.getElementById("landingSide").setAttribute("style", "display: none !important;");
                    document.getElementById("productSide").removeAttribute("style");
                },
                success: function (data){
                    $("#indonesia").html(data);
                },
                error: function (data){ //window.history.back(1);
                    alert("Ha ocurrido un error de conexión 😭. Por favor intenta nuevamente más tarde o cambia a una conexión más estable.");
                    if (p == 1) {
                        document.getElementById("productSide").setAttribute("style", "display: none !important;");
                        document.getElementById("landingSide").removeAttribute("style");
                    }
                }
            });
        }
    }

    function backLandingPr(){
        document.getElementById("productSide").setAttribute("style", "display: none !important;");
        document.getElementById("landingSide").removeAttribute("style");
    }<?php
}

if (isset($enableFcServ)){ ?>
    function getServicios(p){
        if (p < 1) { alert("Error"); } else{
            $.ajax({
                type: 'POST', 
                url: 'getServicios.php?wn=<?=urlencode($_GET['id'])?>&p='+p,
                data: null,
                beforeSend: function (){
                    document.getElementById("landingSide").setAttribute("style", "display: none !important;");
                    document.getElementById("servSide").removeAttribute("style");
                },
                success: function (data){
                    $("#indonesia").html(data);
                },
                error: function (data){ //window.history.back(1);
                    alert("Ha ocurrido un error de conexión 😭. Por favor intenta nuevamente más tarde o cambia a una conexión más estable.");
                    if (p == 1) {
                        document.getElementById("servSide").setAttribute("style", "display: none !important;");
                        document.getElementById("landingSide").removeAttribute("style");
                    }
                }
            });
        }
    }

    function backLandingSv(){
        document.getElementById("servSide").setAttribute("style", "display: none !important;");
        document.getElementById("landingSide").removeAttribute("style");
    }<?php
}

if (isset($enableFcProd) OR isset($enableFcServ)){ ?>
    function goPage(p, tipo){
        if (p <= 0) {
            if (tipo == "pr") {
                backLandingPr();
            } else{
                backLandingSv();
            }
        } else{
            if (tipo == "pr") {
                var nm="Productos"; var sub="product";
            } else{
                var nm="Servicios"; var sub="serv";
            }

            $.ajax({
                type: 'POST', 
                url: 'get'+nm+'.php?wn=<?=urlencode($_GET['id'])?>&p='+p,
                data: null,
                beforeSend: function (){
                    document.getElementById("landingSide").setAttribute("style", "display: none !important;");
                    document.getElementById(sub+"Side").removeAttribute("style");
                },
                success: function (data){
                    $("#indonesia").html(data);
                },
                error: function (data){ //window.history.back(1);
                    alert("Ha ocurrido un error de conexión 😭. Por favor intenta nuevamente más tarde o cambia a una conexión más estable.");
                    if (p == 1) {
                        document.getElementById(sub+"Side").setAttribute("style", "display: none !important;");
                        document.getElementById("landingSide").removeAttribute("style");
                    }
                }
            });
        }
    }<?php
}
?></script>
<div style="background: linear-gradient(152deg, #4e02ba, transparent, transparent);"><?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>