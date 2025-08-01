<?php
$here = "network"; $var = "net-pr-p2"; $uploader = true; $js[1] = "zepto"; $deleteHubContainer=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

if (empty($bus)){ $bus=null; } if (empty($bridge)){ $bridge=null; }
$thisAcc = accId_BP($bus, $bridge);
$get_base = false; $root_level = false; $load_auth = true; $disable_inputs = false;

if (isset($actMode)){ $actMode = base64_decode($actMode); }
if (isset($it_id)){ $it_id = decode($_GET['it_id']); }

if ($actMode == "draft" && isset($draft)) {
    if (checkAcc4Draft($draft, $bus, $bridge) == false){ echo '🤔'; $load_auth=false; } else{
        $draft = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($draft)));
        if (isset($_GET['pro_type'])){
            $pro_type = $_GET['pro_type'];
            $proType_human = decode($pro_type);
        } else{
            $pro_type = null; $proType_human = null;
        }

        $get_draft = mysqli_query($alienBD, "SELECT item_num, estado, item_type FROM drafts WHERE draft_id='$draft'");
        $draft_res = mysqli_fetch_assoc($get_draft);
        if (!empty($draft_res) && $draft_res['item_type'] == 1){
            if ($draft_res['item_num'] > 0 && $draft_res['estado'] == 1){
                $pr_num = $draft_res['item_num'];
                $get_base = true;
                $disable_inputs = true;
            }
        } else{ header("Location: ".$error_link); }

        //pregunta el número de producto al draft
        //consulta por el producto y sus ramas de información derivadas
    }
} elseif ($actMode == "update" && $it_id > 0) {
    $get_base = true; $pr_num = htmlspecialchars($it_id);
} else{ echo '🤔🤔'; $load_auth=false; }

if ($get_base == true) {
    $pr_num = mysqli_real_escape_string($alienBD, $pr_num);
    //Obtención de la info. base
        $get_pr = mysqli_query($alienBD, "SELECT pr_type, nombre, marca, descripcion, ft, estado, created_by, owner, images FROM productos WHERE prid='$pr_num'");
        $pr_base = mysqli_fetch_assoc($get_pr);

        if ($pr_base['created_by'] == $thisAcc OR $pr_base['owner'] == $thisAcc){ $root_level = true; } else{ $disable_inputs=true; }

        //Declaración de las variables
            $pro_type = encode($pr_base['pr_type']); $proType_human = $pr_base['pr_type'];
            $nombre = $pr_base['nombre'];
            $marca = $pr_base['marca'];
            $descripcion = $pr_base['descripcion'];

        //Obtención del nombre de la marca
            $chkMarca = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT marca FROM pr_marcas WHERE marcid='$marca'"));
            $marca = $chkMarca['marca'];

    //Obtención de las observaciones
        //$get_obs = mysqli_query($alienBD, "SELECT id, holder, observacion, estado FROM tps_obs WHERE id_holder='$pr_num' AND acid='$thisAcc'");
} else{
    $nombre = null; $marca = null; $descripcion = null; $get_obs = null; $get_imgs = null;
    if (!isset($pro_type) OR empty($pro_type)){ $pro_type=null; }
}

if ($disable_inputs == true){ $dis = "disabled"; } else{ $dis = null; }

if ($load_auth == true) {
    if ($actMode == "draft" && isset($draft) && !empty($draft)){
        $identifier="&draft=".encode($draft); $mode = 1;
        $title = "Agregar un Producto"; $btnVal="SIGUIENTE";
        if (isset($pr_num)){ $title="Publicar ofertas de un Producto"; $modeMod=true; }
    } elseif ($actMode == "update"){
        $identifier="&it_id=".encode($it_id); $mode = 2;
        $title = "Actualizar Producto"; $btnVal="GUARDAR";
    } else{ $identifier=null; }
?>
<form action="draftSealer.php?actMode=<?=urlencode(base64_encode($actMode)).$identifier?>&thing=<?=urlencode(base64_encode("producto"))?>&bus=<?=urlencode($bus)?>&bridge=<?=urlencode($bridge)?>" method="post" enctype="multipart/form-data">
    <div class="medium-container"><?php
        if ($mode == 1) { echo '<h1>'.$title.'</h1>'; }
        ?><div class="step-alignment" style="margin-bottom: 17px;">
            <div class="grid-x grid-padding-x" style="width: 100%;"><?php
                if ($mode == 1) {
                    echo'<div class="large-1 medium-2 small-12 cell">
                        <div class="step">
                            <span class="holder">PASO</span>
                            <span class="no">2</span>
                        </div>
                    </div><div class="large-8 medium-10 small-12 cell">';
                        if (!isset($modeMod)){ echo'
                            <span class="stp-title">Ingresa la información</span>
                            <span class="stp-description">Usa cuantos espacios sean necesarios para describir íntegramente el producto.</span>';
                        } else{ echo'
                            <span class="stp-title">Verificación del Producto</span>
                            <span class="stp-description">Si la descripción del producto coincide con el que quieres ofertar oprime el botón SIGUIENTE.</span>';
                        } echo'
                    </div>';
                } else{
                    echo'<div class="large-9 medium-12 small-12 cell">
                        <h1 class="marg-0">'.$title.'</h1>
                        <span class="stp-description">Si actualizas el producto, es posible que deje de estar en circulación por un breve período de tiempo (revisión manual de los cambios realizados).</span>
                    </div>';
                }
                ?><div class="large-3 medium-12 small-12 cell centr-centro-pag">
                    <div class="mobile-only"><br><br><br></div>
                    <input type="submit" class="button secondary searcherbtns-formato w-100p" style="border-radius: 30px; margin-bottom: 0px; font-family: Titillium-Light;" value="<?=$btnVal?>">
                </div>
            </div>
        </div>
        
        <div class="puif-father" id="ups"><?php
            if ($disable_inputs != true){ echo'
                <div class="prod-upimg-frame">
                    <a onClick="addUploader()"><center>
                        <img src="'.$assetsLink.'images/upload-image.svg" style="margin-top:6.7px; height: 100%; width: 70%;" class="marg-0">
                    </center></a>
                </div>';
            }

            if ($get_base == true){
                $imagenes = json_decode($pr_base['images'], true, 512, JSON_BIGINT_AS_STRING);
                if (!empty($imagenes)){ $c=null;
                    foreach ($imagenes as $key => $array) {
                        if ($disable_inputs == true){ echo'
                            <div class="prod-upimg-frame">
                                <img src="'.$productImg_dir.$imagenes[$key]['img'].'">
                                <a href="#bannedImage"><img src="'.$assetsLink.'images/ban-sp.svg" title="No puedes interactuar con esta imágen"></a>
                            </div>';
                        } else{ echo'
                            <div class="prod-upimg-frame">
                                <img src="'.$productImg_dir.$imagenes[$key]['img'].'">
                                <a href="../../deleteImage.php?of=product&it_id='.urlencode($_GET['it_id']).'&img_id='.$key.'&'.$bedge_cadena.'"><img src="'.$assetsLink.'images/trash-alt-sp.svg"></a>
                            </div>';
                        }
                    }
                }
            }
        ?></div>

        <style>
            .box-process{ border-radius: 7px; margin: 40px 0 !important; }
            .bp-title{ border-top-left-radius: 7px; border-top-right-radius: 7px; }
            .bp-cont{ border-bottom-left-radius: 7px; border-bottom-right-radius: 7px; }
        </style>
        
        <div class="grid-x grid-padding-x">
            <div class="large-7 small-12 cell">
                <div class="box-process">
                    <div class="bp-title">El producto es...</div>
                    <div class="bp-cont">
                        <input type="text" style="border-radius: 3px;" class="marg-0" value="<?=ucfirst(mb_strtolower(catName($proType_human)))?>" placeholder="Tipo de Producto" required disabled>
                        <input type="hidden" name="parent" value="<?=$pro_type?>" required>
                    </div>
                </div>
                
                <div class="box-process">
                    <div class="bp-title">Su nombre es...</div>
                    <div class="bp-cont">
                        <input type="text" style="border-radius: 3px;" value="<?=$nombre?>" name="nombre" class="marg-0" value="Té Malfüln de Naranja" placeholder="Nombre del Producto" required <?=$dis?>>
                    </div>
                </div>
                
                <div class="box-process">
                    <div class="bp-title">Su marca es...</div>
                    <div class="bp-intertitle">
                        1. Escribela aquí; si no tiene, deja el espacio en blanco.<br>
                        2. Espera unos instántes para que cargue una lista.<br>
                        3. Si la marca aparece en la lista: <b>selecciónala</b>, de lo contrario, (si aparece una lista) pon la opción "no aparece en la lista".
                    </div>
                    <div class="bp-cont">
                        <script>
                            function buscar(){
                                var pattern = document.getElementById('buscar').value;
                                var solicitud = new XMLHttpRequest();
                                var data  = new FormData();
                                var url = 'buscaMarca.php';

                                data.append("pattern", pattern);
                                solicitud.open('POST',url, true);
                                solicitud.send(data);

                                solicitud.addEventListener('load', function(e){

                                    var cajadatos = document.getElementById('datos');
                                    cajadatos.innerHTML = e.target.responseText;
                                    
                                }, false);
                            }

                            window.addEventListener('load', function(){
                                document.getElementById('buscar').addEventListener('input', buscar, false);
                            }, false);
                        </script>
                        <input style="border-radius: 3px;" type="text" value="<?=$marca?>" name="marca" id="buscar" class="marg-0" placeholder="Escribe aquí la marca" <?=$dis?>>
                        <div id="datos"><?php
                            if (!empty(@$pr_base)){ echo'
                                <input type="hidden" name="m_confirm" value="'.encode($pr_base['marca']).'">';
                            }
                        ?></div>
                    </div>
                </div>
                
                <hr class="hr-bp">
                
                <div class="box-process">
                    <div class="bp-title">Descripción del Producto</div>
                    <div class="bp-intertitle">
                        Si eres un usuario avanzado, puedes incluir html.
                    </div>
                    <div class="bp-cont">
                        <textarea style="border-radius: 3px;" name="descripcion" class="marg-0" rows="6" placeholder="Escribe aquí" required <?=$dis?>><?=$descripcion?></textarea>
                    </div>
                </div>
                
                <hr class="hr-bp">
                
                <div class="box-process">
                    <div class="bp-title">Ficha Técnica</div>
                    <div class="bp-intertitle" style="display: none !important;" id="ft-hint">
                        Para borrar algún elemento de la ficha, solo borra el dato <em>(encabezado y especificación)</em> y guarda los cambios.
                    </div>
                    <div class="bp-cont">
                        <div class="grid-x grid-padding-x" id="ft"><?php
                            if ($get_base == true){
                                $ft = json_decode($pr_base['ft'], true, 512, JSON_BIGINT_AS_STRING);
                                if (!empty($ft)){
                                    foreach ($ft as $key => $array){ $ok=true;
                                        echo'<div class="large-6 small-12 cell">
                                            <input class="w-100p" style="border-radius: 4px;" type="text" value="'.$ft[$key]['lb'].'" name="ft_tit['.$key.']" placeholder="Encabezado" '.$dis.'>
                                            <input class="w-100p" style="border-radius: 4px;" type="text" value="'.$ft[$key]['ct'].'" name="ft_esp['.$key.']" placeholder="Especificación" '.$dis.'>
                                            <hr>
                                        </div>';
                                    }

                                    if (isset($ok)){
                                        echo PHP_EOL.'<script> document.getElementById("ft-hint").removeAttribute("style"); </script>';
                                    }
                                }
                            } ?>
                            <div class="large-6 small-12 cell centr-centro-pag" style="min-height: 90px;">
                                <button type="button" class="button secondary bold-hover w-100p dinamic_bp-btn" id="add_ft()" onClick="addft()" style="font-weight: bold;" />Agregar Nuevo Espacio</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="large-5 small-12 cell"><?php
            if ($actMode == "update") { ?>
                <a href="../p3/?actMode=<?=base64_encode("update")?>&process=<?=base64_encode("update")?>&rid=<?=urlencode($_GET['it_id'])?>&<?=$bedge_cadena?>" class="button secondary searcherbtns-formato w-100p bold-hover" style="border-radius: 3px; font-size: 1em; margin: 27px 0px; margin-bottom: 0;">Editar Inventario</a>
                <hr class="hr-bp">
                <!--<a href="" class="button secondary searcherbtns-formato w-100p" style="border-radius: 3px; font-size: 1em;">Editar Agregados</a>--><?php
            }

            if ($actMode != "update"){
                echo'
                <div class="box-process">
                    <div class="bp-title">Derechos de Propiedad</div>
                    <div class="bp-intertitle">
                        <b>Si no sabes qué es esto, ignora este espacio.</b><br>
                        Si declaras ser el propietario (es de tu propia manufactura, posees licencia o derechos, etc.), solo tú podrás modificar los detalles del producto más adelante.
                    </div>
                    <div class="bp-cont">
                        <select name="pubKingdom" style="border-radius: 3px;" class="marg-0">
                            <option value="0">No tengo relación con este producto</option>
                            <option value="1">Sí, declaro ser el propietario de este producto</option>
                        </select>
                    </div>
                </div>';
            }

            if ($actMode == "update" && isset($cerdosVoladores)) { //función a construir ?>
                <!--<hr class="hr-bp">-->
                <div class="box-process">
                    <div class="bp-title">Variantes (opcional)</div>
                    <div class="bp-intertitle">
                        <b>Son productos que están vinculados a este (ej. por la misma marca), pero <u>NO SON LO MISMO.</u></b><br><br>
                        Esto aplicaría (por ejemplo) cuando este mismo producto lo puedes encontrar en edición "Normal", "Plus", "Premium", etc.<br>O en otros casos (ej. el agua), podrías encontrarla con gas, sin gas, o con poco gas.
                        <!--* Por ejemplo, si estás vendiendo agua mineral, las <b>varia<u>NT</u>es</b> podrían ser (si es el caso): "con gas", "sin gas" y/o "con poco gas".<br>Las <b>varia<u>BL</u>es</b> (ej. el tamaño de la botella) las definirás más adelante.-->
                    </div>
                    
                    <div class="bp-cont">
                        <div class="grid-x grid-padding-x">
                            <div class="large-4 small-12 cell">
                                <img style="max-height: 99px;" src="//lorempixel.com/325/698">
                            </div>
                            <div class="large-8 small-12 cell">
                                <h5 style="font-family: Titillium-Bold; line-height: 23px;">Té Malfüln con cascaras de limón</h5>
                                <a href="" target="_blank" class="white-font bold wf-hover"><img src="<?=$assetsLink?>images/chevron-right-white.svg" style="height: 15px;"> Vender este también</a><br>
                                <a href="" class="white-font bold wf-hover"><img src="<?=$assetsLink?>images/chevron-right-white.svg" style="height: 15px;"> Este es el que quiero vender</a>
                            </div>
                        </div>

                        <br><a href="/account/dashboard/network/new.php?op=productos&bus=<?=$bus?>&bridge=<?=$bridge?>" class="button secondary bold-hover w-100p dinamic_bp-btn">Crear nueva variante</a>
                        <a href="/account/dashboard/network/res/r1/?actMode=linkVariant&for=<?php //id del producto (ya creado) ?>" class="button secondary bold-hover w-100p dinamic_bp-btn">Enlazar una variante (ya existente)</a>
                    </div>
                </div><?php

                #########################################
                ### AGREGAR PRODUCTOS COMPLEMENTARIOS ###
                ###      (SIMILAR A LAS VARIANTES)    ###
                #########################################

            }
            ?></div>
        </div>
        
        <!--<div class="modal" id="upload">
            <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
            <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; padding: 12px; display: block;">
                 PASO 1
                <div style="overflow: auto; height: 100%;">
                    <div style="margin: 17px;" id="ups">
                        <h3 style="margin-bottom: -2px;">Agrega Fotografías a Este Producto</h3><center><br><input type="button" class="button secondary bold-hover w-80p" id="add_Uploader()" onClick="addUploader()" value="Agregar Otra Foto" style="font-size: 1.012em; padding: 7px 9px; border-radius: 15px;" /></center>
                    </div>
                </div>
            </div>
        </div>-->

        <div class="modal" id="bannedImage">
            <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
            <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; padding: 12px; display: block;">
                <!-- PASO 1 -->
                <div style="overflow: auto; height: 100%;">
                    <div style="margin: 17px;">
                        <h3 style="margin-bottom: -2px;">Lo sentimos 😥</h3>
                        <h4>No tienes permitido borrar esta fotografía...</h4>
                        <h4>Si realmente crees que esa fotografía no debería estar allí, contacta a tu ejecutivo (o a nosotros si no tienes uno).</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    a = 0; b = 0; c = 0; banana=0;
    function addft(){
        a++;
        var div = document.createElement('div');
        div.setAttribute('class', 'large-6 small-12 cell');
        div.innerHTML = '<input class="w-100p" type="text" style="border-radius: 4px;" name="neft_tit['+a+']" placeholder="Encabezado" <?=$dis?>><input class="w-100p marg-0" type="text" style="border-radius: 4px;" name="neft_esp['+a+']" placeholder="Especificación" <?=$dis?>><hr>';
        document.getElementById('ft').appendChild(div);
    }

    function addUploader(){ banana++;
        var div = document.createElement('div');
        div.setAttribute("style", "width: 177px !important; display: inline-block; margin-top: 6px;");
        div.innerHTML = '<input type="file" style="margin: 0;" name="imagenes[]" id="uploadImage'+banana+'" onchange="previewImage('+banana+');" <?=$dis?>> <div class="prod-upimg-frame"> <img id="uploadPreview'+banana+'"> </div>'; //multiple="multiple" deshabilitado en pos de la vista previa
        document.getElementById('ups').appendChild(div);
    }

    function addobs(){
        c++;
        var div = document.createElement('div');
        div.innerHTML='<input type="text" name="nobs['+c+']" placeholder="Escribe aquí la observación">';
        document.getElementById('obs').appendChild(div);
    }

    $(document).ready(function() {
        $("#add").click(function() {
            var intId = $("#dform  div").length + 1; 
            var fieldWrapper = $("<div class=\"grid-x grid-padding-x w-100p marg-0\" role=\"list\" id=\"field" + intId + "\"/>");
            var fName = $("<div class=\"large-8 small-9 cell cellright-0 mob-cellright-normal\"><input type=\"text\" name='newVars["+intId+"][name]' class=\"fieldname displayBlock large-4 small-9 marg-0\" placeholder=\"Nombre del Grupo (Ej. Color)\" required /></div>");
            var subWrapper = $("<fieldset class=\"small-12 cell\" id=\"subwrapper"+intId+"\"/>");

            var newButton = $("<button type=\"button\" class=\"new green-bg large-3 small-2 df-hover\" id=\"new"+intId+"\"><img src=\"<?=$assetsLink?>images/plus.svg\" style=\"height: 15px;\">&nbsp;Variable</button>");
            newButton.click(function() {
                var Id = $("#subwrapper"+intId+" aside").length + 1;

                var subfield = $("<aside class=\"small-12 grid-x grid-padding-x subfield\" style=\"padding-left: 15px;\" id=\"subfield" + Id + "\"/>");
                var Name = $("<div class='small-1'></div>");
                var value = $("<input type=\"text\" name=\"newVars["+intId+"]["+Id+"]\" class=\"valor small-10 marg-0\" placeholder=\"Variable (Ej. Azul)\" required />");
                var removeButton1 = $("<button type=\"button\" class=\"remove small-1 red-bg\"><img src=\"<?=$assetsLink?>images/trash-alt.svg\" style=\"height: 15px;\"></button");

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

            fieldWrapper.append(fName);
            fieldWrapper.append(newButton);
            fieldWrapper.append(removeButton);
            fieldWrapper.append(subWrapper);
            fieldWrapper.append(dato);
          
            $("#dform").append(fieldWrapper);
        });

        $(".remove").click(function(){ $(this).parent().remove(); });
    });

    function previewImage(nb) {        
        var reader = new FileReader();         
        reader.readAsDataURL(document.getElementById('uploadImage'+nb).files[0]);         
        reader.onload = function (e) {             
            document.getElementById('uploadPreview'+nb).src = e.target.result;         
        };     
    }
</script>

<?php } echo'</div></div></body>'; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>