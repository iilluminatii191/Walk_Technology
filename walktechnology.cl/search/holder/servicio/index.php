<?php
    $section = "carrier_serv"; $sombra_var = 1; $js[1]="zepto"; $searchead=true;
    $extract_get = 0; $extract_post = 0; $extract_order="core";
    $modulo[1] = "analytics"; $modulo[2] = "security"; $modulo[3] = "accounts"; $modulo[8] = "profiles";
    $modulo[4] = "zonas"; $modulo[5] = "dinero"; $modulo[6] = "categories"; $modulo[7] = "forms";
    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

    if (!isset($_GET['sc'])){ header("Location: /"); }
    $catId=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['sc'])));
    $getCat = mysqli_query($alienBD, "SELECT etiqueta, descripcion, display_type, imagen, c_bg, form_base, reqs_gral_buyer, estado FROM categorias WHERE cid='$catId'");
    $cat=mysqli_fetch_assoc($getCat); if ($cat['estado'] == 0){ header("Location: /"); }

    $title = ucfirst(mb_strtolower($cat['etiqueta']));
    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';
?>
    
<body class="theme-hub">
    <style>
        .thisIs-Content{ background: linear-gradient(45deg, #4b00b5d1, #3400b1bf, #005aff85) !important; }
        .selector-card input:checked ~ .thisIs-Content{ box-shadow: 0 0 8px 3px #00e8ff/*#009b83*/; background: #370182c2 !important; }
    </style>
    <div class="grid-x oneside-shadowcontainer category-bg" style="background: linear-gradient(rgba(24, 6, 46,0.6),rgba(24, 6, 46,0.6)), url(<?=$assetsLink?>images/1764.jpg); min-height: 97vh !important;">
        <div class="large-3 medium-12 small-12 shadow-oneside theme-hub" style="/*background-color: #4e02ba;*/ margin-bottom: 0; opacity: .9;">
            <div class="holder-head" style="background-image: url(<?=catImageLocation($cat['imagen'])?>); margin-bottom: 0 !important;">
                <div class="sombra-inv hh-padding" style="opacity: 1;">
                    <?=$title?>
                </div>
            </div>
                <!--<p class="pg-price pg-up-marg">
                    <img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 32px;"> &nbsp; Entre 
                    <span class="cursiva bold">$5.500</span> y <span class="cursiva bold">$28.300</span>
                    &nbsp;
                    <a class="tipDoor white-font">
                        <img src="<?=$assetsLink?>images/question-circle-white.svg">
                        <span class="dark-font tipContent">Te confirmaremos el precio cuando selecciones a tu proveedor.</span>
                    </a>
                </p><br>--><?php
                if (!empty($cat['descripcion'])){ echo'
                    <div class="acordeon change-Scrolldown">
                        <input type="radio" name="f-acordeons" id="f1" checked>
                        <label for="f1" class="acordeon-titulo marg-0">
                            Descripción
                            <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                        </label>
                        <div class="acordeon-content white-font usecheckbox">
                            '.nl2br(htmlspecialchars_decode($cat['descripcion'])).'
                        </div>
                    </div><br>';
                }

                $requis=json_decode($cat['reqs_gral_buyer'], true, 512, JSON_BIGINT_AS_STRING);
                if (!empty($requis)) { echo'
                    <div class="acordeon change-Scrolldown">
                        <input type="radio" name="f-acordeons" id="f3">
                        <label for="f3" class="acordeon-titulo marg-0">
                            Observaciones del Servicio
                            <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                        </label>
                        <div class="acordeon-content white-font">
                            <ul style="list-style: square;">
                                <li><h5>
                                    <b>Requisitos</b>
                                    <ul style="list-style: disc; font-size: .9em; line-height: 20px;">';
                                        foreach ($requis as $req){
                                            if (!empty($req)){ echo'<li>'.trim($req).'</li>'; }
                                        } echo'
                                    </ul>
                                </h5></li>
                            </ul>
                        </div>
                    </div>';
                } ?>

                <div id="sellingData"></div>
        </div>
        <div class="large-9 medium-12 small-12" style="/*padding-bottom: 50px;*/">
            <div class="desktop-only" style="margin: 28px;">
                Estás en: &nbsp; <?=catBreadcrumb($catId, 0)?> &nbsp; > &nbsp; <a href="/search/carrier/?c=<?=urlencode($_GET['sc'])?>" class="white-font wf-hover bold"><?=$cat['etiqueta']?></a> &nbsp; > &nbsp; SERVICIO
            </div>
            <div class="medium-container" style="padding-top: 0;">
                <div style="align-content: right; font-size: 1.23em;">
                    <div class="mobile-only"></div>
                    <div class="large-6 medium-12 right-align" style="line-height: 24px;"><?php
                        $thisZoneId=getActualZoneId(); ?>
                        Estás buscando en <a href="#changeZone" class="white-font wf-hover cursiva bold"><b id="zName1"><?=getZoneNameById($thisZoneId)?></b>.<br>¿No es tu zona?, <span class="subrayado">haz clic aquí</span>.</a>
                    </div>
                </div><br class="mobile-only"><br class="mobile-only">

                <br><?php
                    $form_base = json_decode($cat['form_base'], true, 512, JSON_BIGINT_AS_STRING);
                    if ($cat['display_type'] == 1 && !empty($form_base)){ echo'
                        <form action="ondemandSubmit.php?f='.urlencode($_GET['sc']).'" method="post" enctype="multipart/form-data" id="selForm">
                            <h3 class="bold">INDICANOS LO SIGUIENTE PARA SOLICITAR ESTE SERVICIO</h3>
                            <div class="grid-x">'; formParser($estructura, "baseOpts"); echo'
                                <div class="large-4 medium-6 small-12 pgvh-separator">
                                    <input type="submit" value="SOLICITAR OFERTAS" class="button secondary w-100p pg-orderbtn bold marg-0" style="font-size: 1.12em;">
                                    <h5>Al solicitar ofertas, le enviaremos una notifiación a todos los que se encuentren activos y ofrezcan el servicio en tu zona.<br>Te mostraremos las ofertas al mismo tiempo que las recibamos.</h5>
                                </div>
                            </div>
                        </form>
                        <div id="seller"></div>';
                        ?><script>
                            $('#selForm').submit(function (ev) {
                                $.ajax({
                                  type: $('#selForm').attr('method'), 
                                  url: $('#selForm').attr('action'),
                                  data: $('#selForm').serialize(),
                                  beforeSend: function () {
                                    window.location.hash = '#seller';
                                      $("#seller").html("<div style='margin-top: 40px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Creando solicitud 📲...</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'><em>(NO CIERRES ESTA PÁGINA)</em></h3></div></div>"); //alert('wait...');
                                  },
                                  success: function (data){
                                      window.location.hash='#seller'; $("#seller").html(data);
                                  },
                                  error: function (data){
                                      window.location.hash = '#seller';
                                      $("#seller").html("<div style='margin-top: 40px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
                                  }
                                });
                                ev.preventDefault();
                            });
                        </script><?php //FUNCIÓN A ELIMINAR???
                    } else{
                        $internal_f=decode($_GET['sc']); require('check-in.php');
                    }
            ?></div>
        </div>
    </div>
</body>

<div class="modal" id="changeZone">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; padding: 12px; display: block;">
        <div style="overflow: auto; height: 100%;">
            <div style="margin: 17px;">
                <h3 style="margin-bottom: -2px;">Necesitas este servicio disponible en...</h3>
                <?=ZoneSlider(null, null);?>
            </div>
        </div>
    </div>
</div>
<div class="modal" id="productFrame">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; display: block;">
        <iframe id="productSpace"></iframe>
    </div>
</div>
<div id="imageZone"></div>

<script>
    function killdiv(fatherName, nomDiv){
        var padre = document.getElementById(fatherName);
        var matarA = document.getElementById(nomDiv);
        padre.removeChild(matarA);
    }<?php
    if ($thisZoneId == null){ echo"window.location.hash='#changeZone';"; }
?></script>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>