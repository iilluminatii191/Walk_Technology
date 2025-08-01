<?php
$here = "profile"; $enfasis_color = "dark"; $uploader=true; $notExtract=true; $deleteHubContainer=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

$thisAcc=$account; //$thisAcc=accId_BP($bus, $bridge);
$post=mysqli_real_escape_string($accBD, htmlspecialchars(decode($_GET['post']))); $postId=$post;
$getPost=mysqli_query($accBD, "SELECT content, images, profile_id FROM acc_profile_posts WHERE id_post='$post'");
$post = mysqli_fetch_assoc($getPost); $images = explode(";", $post['images']);
if ($post['profile_id'] != $thisAcc){
    $unauth=true; exit('<script>window.location="../?msg=No tienes autorización para modificar esa publicación.&'.$bedge_cadena.'";</script>');
}

if (isset($_GET['deletePost'])) {
    if (mysqli_query($accBD, "DELETE FROM acc_profile_posts WHERE id_post='$postId' AND profile_id='$thisAcc'")){
        foreach ($images as $image){
            deleteFile($image, 2, "profiles-posts");
            //unlink(dirname($_SERVER['DOCUMENT_ROOT'], 1).'/cdn2.walktechnology.com/profiles/posts/'.$image);
        }

        echo '<script>window.location="../?msg=¡La publicación ha sido borrada exitosamente!&'.$bedge_cadena.'";</script>';
    } else{
        exit('<center><h4>Ha ocurrido un error interno y no hemos podido eliminar la publicación; <b>por favor intenta nuevamente más tarde</b>.</h4></center>');
    }
} elseif (isset($_GET['deleteIMG'])){
    foreach ($images as $image){
        if ($image != base64_decode($_GET['deleteIMG'])){ $newComas[] = $image; } else{
            deleteFile(base64_decode($_GET['deleteIMG']), 2, "profiles-posts");
            //unlink(dirname($_SERVER['DOCUMENT_ROOT'], 1).'/cdn2.walktechnology.com/profiles/posts/'.base64_decode($_GET['deleteIMG']));
            $unlinked = true;
        }
    }
    if (isset($newComas) && !empty($newComas)){
        $cantNewImgs = count($newComas); $newImgArray=null;
        foreach ($newComas as $key => $imgName){
            if (!empty($imgName)) {
                if ($key < $cantNewImgs-1 && $cantNewImgs > 1){ $coma=";"; } else{ $coma=null; }
                $newImgArray .= $imgName . $coma;
            }
        }
    }

    if (!empty($newImgArray) OR isset($unlinked)){
        #Actualiza el registro
            if (!isset($newImgArray)){ $newImgArray = null; } else{
                $newImgArray = mysqli_real_escape_string($accBD, $newImgArray);
            }
            mysqli_query($accBD, "UPDATE acc_profile_posts SET images='$newImgArray', fecha_lupdate='$fecha_actual' WHERE id_post='$postId' AND profile_id='$thisAcc'");

        #Recarga la información del post
            $getPost=null; $post = null;
            $getPost=mysqli_query($accBD, "SELECT content, images, profile_id FROM acc_profile_posts WHERE id_post='$postId'");
            $post = mysqli_fetch_assoc($getPost);
    }
}

if (isset($_POST['content'])){
    #Si hay imágenes, las sube
        if (!empty($_FILES['imagenes'])){
            $res = upload($_FILES['imagenes'], "imagenes", 2, "profiles-posts", null, "jpg,jpeg,png,bmp,tif,tiff");
            $base = $post['images'] . ";";
            $imgs = mysqli_real_escape_string($accBD, $base.res2csv($res));
        } else{
            $imgs = $post['images'];
        }

    #Actualiza el post
        $contenido = mysqli_real_escape_string($accBD, trim($_POST['content']));
        if (mysqli_query($accBD, "UPDATE acc_profile_posts SET content='$contenido', images='$imgs', fecha_lupdate='$fecha_actual' WHERE id_post='$postId' AND profile_id='$thisAcc'")){
            echo '<script>window.location="../?msg=¡La publicación ha sido modificada exitosamente!&'.$bedge_cadena.'";</script>';
        } else{
            exit('<center><h4>Ha ocurrido un error interno y no hemos podido modificar la publicación; <b>por favor intenta nuevamente más tarde</b>.</h4></center>');
        }
}

?><!-- CUERPO -->
<form action="?post=<?=urlencode($_GET['post'])?>&<?=$bedge_cadena?>" method="post" enctype="multipart/form-data">
    <div class="medium-container">
        <div class="grid-x grid-padding-x" style="margin-bottom: 15px;">
            <div class="large-6 small-12">
                <h2 style="font-family: Titillium-Bold; margin: 0 !important;">Editar Publicación</h2>
            </div>
            <div class="large-4 small-12 cell centr-centro-pag">
                <button type="submit" class="button secondary searcherbtns-formato w-100p marg-0" style="border-radius: 40px; font-family: Titillium-Bold; border: solid;"><img src="<?=$assetsLink?>images/check-circle-dark.svg" style="height: 23px; margin-top: -4px;">&nbsp; Guardar Cambios</button>
            </div>
            <div class="large-2 small-12 cell centr-centro-pag">
                <a href="../?<?=$bedge_cadena?>" class="button primary searcherbtns-formato w-100p cursiva marg-0" style="border-radius: 20px; border: 1px solid #fefaff;">Volver</a><!--onclick="history.back(-1)"-->
            </div>
        </div><br>
        <div class="grid-x grid-padding-x">
            <div class="large-7 medium-6 small-12 cell">
                <textarea name="content" rows="7" style="border-radius: 10px !important; background: #f0f8ffe6 !important;" placeholder="Ha ocurrido un error"><?=$post['content']?></textarea>
                <div class="acordeon change-Scrolldown" style="margin-top: 5px;">
                    <input type="checkbox" name="f-acordeons" id="noPost">
                    <label for="noPost" class="button secondary bold-hover w-50p dinamic_bp-btn noDisplay_onChecked" style="text-align: center; margin: 0 0 1rem 0 !important; padding: 7px 9px !important;">
                        <img src="<?=$assetsLink?>images/trash-alt-dark.svg" style="height: 15px; margin-top: -3px;"> <span class="dark-font df-hover">Eliminar publicación</span>
                    </label>
                    <div class="acordeon-content post-editor" style="background-color: transparent !important;">
                        <h5>La eliminación de la publicación es un proceso PERMANENTE y <b>no se puede deshacer</b>. Si estás segur@, oprime el siguiente botón:</h5>
                        <a href="?post=<?=$_GET['post']?>&deletePost=1&<?=$bedge_cadena?>" class="button secondary searcherbtns-formato w-100p bold" style="border-radius: 5px;">CONFIRMAR ELIMINACIÓN</a>
                    </div>
                </div>
            </div>
            <div class="large-5 medium-6 small-12">
                <h5>Tu <a href="/account/dashboard/billing/?<?=$bedge_cadena?>" class="white-font wf-hover bold subrayado">plan</a> te permite subir solo 1 imágen.</h5>
                <center><input type="button" class="button primary bold-hover w-80p" id="add_Uploader()" onclick="addUploader()" value="Añadir Imágen" style="font-size: 1.012em; padding: 7px 9px; border-radius: 10px; display: block; border: 1px solid #fefaff;"></center>
                <div id="ups"></div>
                <div class="puif-father"><center><?php
                $images = explode(";", $post['images']);
                foreach ($images as $image) {
                    if (!empty($image)) {
                        $imgId = urlencode(base64_encode($image));
                        echo'<div class="prod-upimg-frame">
                                <img src="'.$profilePostImg_dir.$image.'">
                                <a href="?post='.$_GET['post'].'&deleteIMG='.$imgId.'&'.$bedge_cadena.'"><img src="'.$assetsLink.'images/trash-alt.svg"></a>
                            </div>';
                    }
                }  
                ?></center></div>
            </div>
        </div>
    </div>
</form>
<!-- FIN DEL CUERPO -->
</div></div></body>

<script>
    function addUploader(){
        var div = document.createElement('div');
        div.innerHTML = '<input type="file" name="imagenes[]" multiple="multiple" style="display: block; margin-bottom: 6px;">';
        document.getElementById('ups').appendChild(div);
    }
</script>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>