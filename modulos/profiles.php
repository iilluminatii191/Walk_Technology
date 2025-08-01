<?php

function posts ($mode, $accountId, $limit, $bedge_cadena){
	global $accBD, $profilePostImg_dir, $assetsLink;
	$thisAcc = mysqli_real_escape_string($accBD, $accountId);

	if ($limit != null){ $limite = "LIMIT " . $limit; } else{ $limite=null; }
    $getPosts = mysqli_query($accBD, "SELECT id_post, fecha_post, estado, content, images FROM acc_profile_posts WHERE profile_id='$thisAcc' ORDER BY id_post DESC $limite");
    if (mysqli_num_rows($getPosts)){
    	if ($mode == 1) {
	        echo'<div class="post-editor white-font">';
	        $endPH=true;
    	}
    } else{
    	if ($mode == 1){
    		echo'<center><h4 style="padding: 7%;">No has escrito publicaciones aún, <b>¡ANÍMATE 👽<!--🗒🖋-->!</b></h4></center>';
    	} elseif ($mode == 0) {
    		echo'<center><h4 style="padding: 7%;">Lo sentimos, no hay reportes del área 51 👽</b></h4></center>';
    	} elseif ($mode == 2){
            echo'<center><h4>No has escrito publicaciones, para promocionar debes tener al menos una.<br>Ve a <a href="/account/dashboard/profile/?'.$bedge_cadena.'">Mi Cuenta</a> y oprime "Nueva publicación".</b></h4></center>';
        }
    }

    while ($post = mysqli_fetch_assoc($getPosts)){
        if ($post['estado'] == 1) {
            $promoLink='/account/dashboard/network/ads/manage/new/?selected[post]='.encode($post['id_post']).'&'.$bedge_cadena;
            echo'<div class="post white-font" style="background-color: #6397f0e3/*#6397f0*/; font-size: 1.12em;">
                <p class="metadata" style="background: #0c00bf;padding: 9px;border-radius: 6px;margin-left: -16px;margin-top: -21px;">
                    <img src="'.$assetsLink.'images/clock-white.svg" style="height: 17px;">
                    Publicado el '.date("d/m/Y", strtotime($post['fecha_post'])).' a las '.date("H:i", strtotime($post['fecha_post'])).'hrs.<br>';
                    if ($mode == 1){ echo'<a href="post-editor/?post='.encode($post['id_post']).'&'.$bedge_cadena.'" class="white-font wf-hover bold"><img src="'.$assetsLink.'images/pen.svg" style="height: 17px;"> &nbsp;Editar Publicación</a> &nbsp; | &nbsp; <a href="'.$promoLink.'" class="white-font wf-hover bold"><img src="'.$assetsLink.'images/star.svg" style="height: 17px;"> &nbsp;Promocionar</a>'; } elseif ($mode == 2){ echo '<a href="'.$promoLink.'" class="white-font wf-hover bold" style="text-align: center; width: 100%; display: block; color: #00f2ff !important;"><img src="'.$assetsLink.'images/star.svg" style="height: 17px;"> &nbsp;PROMOCIONAR AHORA</a>'; } echo'
                </p>

                '.nl2br($post['content']).'

                <a href="#g'.encode($post['id_post']).'">';
                if (!empty($post['images'])){
                    $images = explode(";", $post['images']);
                    
                    echo'<div class="thumbs" style="max-height: 222px !important;">';
                        foreach ($images as $image) {
                            if (!empty($image)){ echo'<img loading="lazy" src="'.$profilePostImg_dir.$image.'">'; }
                        }
                    echo'</div>';
                } echo'
                </a>
            </div>';
        }
    }
    if (isset($endPH)){ echo'</div>'; }
}

function getProfileInfo($thisAcc, $mode){
	global $accBD; $thisAcc = mysqli_real_escape_string($accBD, htmlspecialchars($thisAcc));

	$sel = "dats, profile_showname, profile_visibility, profile_image, profile_bio, profile_configs, profile_cont, tipo";
	if ($mode == 0) { $sel .= ", fecha_incorp, fono, fecha_nacimiento"; }
    elseif ($mode == 2){ $sel .= ", following, followers"; }
    elseif ($mode == 3){ $sel .= ", fecha_incorp, fono, fecha_nacimiento, following"; }
    elseif ($mode == 4){ $sel="profile_showname, profile_image, tipo"; }

    $getBase = mysqli_query($accBD, "SELECT $sel FROM accounts WHERE wid='$thisAcc'");
    return mysqli_fetch_assoc($getBase);
}

function profileShowName($base, $gotName, $thisAcc){ //para ejecutar esta función, se debe haber invocado previamente a la función getProfileInfo y enviarla mediante la var $base

    if (!empty($base['profile_showname'])){ $showName=$base['profile_showname']; } else{
    	if (!empty($gotName)){ //si ya se había recuperado el nombre de la cuenta, se muestra ese en vez de hacer nuevamente la consulta
    		$showName = $gotName;
    	} else{
    		$tipo = $base['tipo'];
    		$showName = getName($thisAcc, $tipo);
    	}
    }

    return $showName;
}

$notImgProfile=$assetsLink."images/noImgProfile.jpg";
function profileImg ($base){//para ejecutar esta función, se debe haber invocado previamente a la función getProfileInfo y enviarla mediante la var $base
    global $profileImgRoute, $notImgProfile;
    if (!empty($base['profile_image'])){ $img = $profileImgRoute.$base['profile_image']; } else{
        $img = $notImgProfile;
    }

    return $img;
}

function directProfileName($acc){
    $base=getProfileInfo($acc, 1);
    return profileShowName($base, null, $acc);
}

function directProfileImage($acc){
    $base=getProfileInfo($acc, 1);
    return profileImg ($base);
}

function profileCard($data, $id2find, $promocionado, $class, $style, $linkTarget){ //id2find es el número de usuario, independiente si se vaya a buscar o no
    if (empty($id2find) OR !is_numeric($id2find)){ exit("p-f-pc-ni2f"); } //dejar errores al salir, así se facilita trabajo de servicio al cliente
    if ($data == null){
        //obtener todos los datos en base al id2find
            $base=getProfileInfo($id2find, 4);
            $dat['name']=htmlspecialchars(trim($base['profile_showname']));
            $dat['image']=$base['profile_image']; //profileImg ($base);
            $dat['tipo']=$base['tipo'];
    } else{
        if (!isset($data['name'])){ $data['name']=$data['profile_showname']; }
        if (!isset($data['image'])){ $data['image']=$data['profile_image']; }
    }

    #CONFIGURAR TARGET DEL <A>
        if ($linkTarget == 1){ $target=' target="_blank"'; } else{ $target=null; }

    #GENERAR TARJETA
        $usrId=$id2find; if (!isset($dat)){ $dat=$data; }
        if ($dat['image'] != null){ $dir['profile_image'] = $dat['image']; } else{ $dir['profile_image'] = null; }
        if ($dat['tipo'] == 0){ $seeBtn = "PERFIL"; } else{ $seeBtn = "EMPRESA"; }
        if (empty($dat['name'])){ $dat['name']="-"; }
        if ($promocionado == "ok"){ $prom='<div class="centr-centro-pag" style="justify-content: end !important;margin-top: -44.4px;"><p style="background: lightgray;border-radius: 9px;padding: 2px 9px;font-size: .8em;color: black;opacity: .7;margin: 10px 8px;">ANUNCIO</p></div>'; }
        return '<div class="'.$class.'" style="'.$style.' opacity: 0.9;">
            <div class="finder-item shadow" style="background-image: url('.profileImg($dir).'); border-top-left-radius: 5px !important; border-top-right-radius: 5px !important;">
                <div class="fi-head sombra" style="border-top-left-radius: 5px !important; border-top-right-radius: 5px !important;">
                    <h4 class="title"><b>'.$dat['name'].'</b></h4>
                </div>'.@$prom.'
                <a class="button secondary searcherbtns-formato" style="width: 100%; margin: 0; border-bottom-left-radius: 5px; border-bottom-right-radius: 5px;" href="/profile/?id='.encode($usrId).'"'.$target.'>VER '.$seeBtn.'</a>
            </div>
        </div>';
}

function postInfo($postId, $toCall){
    global $accBD;

    if ($toCall == 1){
        $waaa="profile_id, estado";
    } else{
        $waaa="profile_id, fecha_post, estado, content, images";
    }

    $postId=mysqli_real_escape_string($accBD, htmlspecialchars($postId, ENT_QUOTES));
    $post = mysqli_fetch_assoc(mysqli_query($accBD, "SELECT $waaa FROM acc_profile_posts WHERE id_post='$postId'"));
    if (empty($post)){ return null; } else{ return $post; }
}

function singlePost_GUI($postId, $class, $style, $param){
    if (empty($postId)){ return null; } global $accBD, $assetsLink, $profilePostImg_dir;

    #INFO DEL POST
        $post=postInfo($postId, 0);
        if (empty($post)){ return null; }

    #VERIFICACIÓN DEL QUE PUBLICÓ (SI SE REQUIERE)
        if (!empty(@$param['accCheck'])){
            if ($post['profile_id'] != $param['accCheck']){
                return null;
            }
        }

    #INFO DEL PERFIL QUE PUBLICÓ
        $profile=getProfileInfo($post['profile_id'], 1);

    /* LA INTERFAZ */
    if (isset($param['blank'])){ $target=' target="_blank"'; }
    if (isset($param['promocionado'])){ $promo=" · PROMOCIONADO"; } $echoo='

    <div class="'.$class.'" style="'.$style.'">
        <div class="contact-card mix9-bg shadow-oneside" style="border-radius: 17px;border-top-right-radius: 5px !important;margin-top: 30px;">
            <div style="display: block;">
                <img src="'.profileImg($profile).'" class="circulo white-bg" style="display: inline-block;width: 55px;height: 55px;margin-top: -30px;">
                <div style="display: inline-block;margin-top: -38.5px !important;margin-left: 7px;padding-bottom: 7px !important;">
                    <a href="/profile/?id='.encode($post['profile_id']).'"'.@$target.' class="white-font wf-hover" style="font-size: 1.5em;display: block;margin-bottom: -7px;"><b class="ellipsis-break">'.profileShowName($profile, null, $post['profile_id']).'</b></a>
                    <em style="display: block;/* margin-bottom: 7px !important; */color: #dadada;">Publicado por'.@$promo.'</em>
                </div>
            </div>

            <a href="#g'.htmlspecialchars(encode($postId)).'" style="margin-top: 10px; display: block; margin-bottom: 6px;">';
            if (!empty($post['images'])){
               $images = explode(";", $post['images']);
               
               $echoo.='<div class="thumbs" style="background: #8080801f;border-radius: 50px;">';
                   foreach ($images as $image) {
                       if (!empty($image)){ $echoo.='<img style="height: /*150*/111px; opacity: .92;" loading="lazy" src="'.$profilePostImg_dir.$image.'">'; }
                   }
               $echoo.='</div>';
            } $echoo.='
            </a>

            <p style="margin: 0;font-size: 1.16em;">'.nl2br(htmlspecialchars($post['content'], ENT_QUOTES)).'</p>
            <span style="font-style: italic;color: lightgray;margin-top: 17px !important;display: block;text-align: right;"><img src="'.$assetsLink.'images/clock-white.svg" class="compact-fa">&nbsp;Publicado el '.strftime("%d", strtotime($post['fecha_post'])).' '.strftime("%B", strtotime($post['fecha_post'])).' de '.date("Y", strtotime($post['fecha_post'])).'<!-- a las '.date("H:i", strtotime($post['fecha_post'])).'hrs.--></span>
        </div>
    </div>';

    if (isset($param['return'])){
        return $echoo;
    } else{ echo $echoo; }
}

?>