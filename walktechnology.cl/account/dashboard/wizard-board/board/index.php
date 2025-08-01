<?php
$here = "tracking"; $disableAcHeader=true; $js[1]="zepto"; $notExtract=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

if ($_GET['ch'] == 1){
    $title="Pizarra de Pedidos";
} elseif ($_GET['ch'] == 2){
   //if ($_GET['f'] == "approval"){ $title="Aprobación de Ordenes de Transporte"; }
   //elseif ($_GET['f'] == "pickup"){ $title="Modo Recolector / Recepción de Cargas"; }
   //elseif ($_GET['f'] == "hub"){ $title="Control del Centro de Tránsito"; }
   //elseif ($_GET['f'] == "transportista"){ $title="Modo Transportista"; }
   //elseif ($_GET['f'] == "repartidor"){ $title="Modo Repartidor"; }

    if ($_GET['mod'] == "wd"){ $title="Modo Repartidor"; }
    else{ $title="Pizarra de Envíos"; }
} else{
    exit('<script>window.location.href="/";</script>');
} ?>
<style>
    .rqBTN{ background: darkslateblue; }
    .rqBTN:hover{ background: mediumpurple; }
    .rqBTN:active, .rqBTN-selected{  background: blueviolet !important; }
</style>
<input id="lastSelected" type="hidden">
<div class="medium-container centr-centro-pag">
    <div class="w-100p">
        <div class="grid-x"><?php
            if ($_GET['ch'] == 1){ $titledivSize=12; } else{ $titledivSize=7; } ?>
            <div class="large-<?=$titledivSize?> small-12">
                <a href="../?<?=$bedge_cadena?>" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: -7px;" id="btnBack">« Volver al menú</a>
                <h1 style="font-family: Titillium-Bold;"><?=$title?></h1>
            </div><?php
            if ($_GET['ch'] == 2){ ?>
                <div class="large-5 small-12">
                    <div class="acordeon change-Scrolldown w-100p" style="margin-bottom: 8px;">
                        <input type="checkbox" name="tools" id="configs">
                        <label for="configs" class="acordeon-titulo center marg-0 mix7-bg" style="border-radius: 7px !important;"><?php
                            if ($_GET['mod'] == "wd"){ echo'
                                <img src="'.$assetsLink.'images/power-off-white.svg" style="height: 18px; margin-top: -5px;">&nbsp;Desconectarme de Walk Delivery';
                                $configsSp='<center class="w-100p">
                                    <h4 class="marg-0">¿Estás segur@?</h4>
                                    <h5>Dejarás de recibir envíos inmediatamente al desconectarte.</h5>

                                    <a href="" class="button secondary" style="border-radius: 14px; padding: 7px; font-size: 1.09em;">Confirmar Desconexión</a>
                                </center>';
                            } else{ echo'
                                <img src="'.$assetsLink.'images/tools.svg" style="height: 18px; margin-top: -5px;">&nbsp;Configuraciones';
                                $configsSp='<form method="get" action="">
                                    <div class="grid-x grid-padding-x">
                                        <div class="large-6 small-12 cell">
                                        
                                        </div>
                                    </div>
                                </form>';
                                if (!isset($_GET['config1']) OR !isset($_GET['config2'])){ $requireConfigs=true; }
                            }
                        ?></label>
                        <div class="acordeon-content marg-0">
                            <div class="grid-x grid-padding-x" style="margin-top: 10px;">
                                <?=$configsSp?>
                            </div>
                        </div>
                    </div>

                    <div class="acordeon change-Scrolldown w-100p" style="margin-bottom: 16px;">
                        <input type="checkbox" name="tools" id="filtros">
                        <label for="filtros" class="acordeon-titulo center marg-0 mix5-bg" style="border-radius: 7px !important;">
                            Filtros&nbsp;<img src="<?=$assetsLink?>images/filter.svg" style="height: 18px; margin-top: -5px;">
                        </label>
                        <div class="acordeon-content marg-0">
                            <div class="grid-x grid-padding-x" style="margin-top: 10px;">
                                <?=$filtrosf[1]?>
                            </div>
                        </div>
                    </div>
                </div><?php
            } ?>
        </div> <?php

        if ($_GET['ch'] == 1){ //si es pizzara de pedidos (canal 1) ?>
            <form method="post"><?php
                $filtrosP1='
                    <div class="large-2 small-12 cell centr-centro-pag bold" style="justify-content: flex-start; font-size: 1.19em;">Ordenar por:</div>
                    <div class="large-2 small-12 mob-cell">
                        <select class="marg-0" style="border-radius: 30px;" id="filtroAntiguedad'; $filtrosP2='" onchange="orderBy('; $filtrosP3=')">
                            <option value="0">Antigüos primero</option>
                            <option value="1" selected>Nuevos primero</option>
                        </select>
                        <div class="mobile-only"><span style="display: block; height: 6px;"></span></div>
                    </div>
                    <div class="large-3 small-12 cell">
                        <select class="marg-0" style="border-radius: 30px;" id="filtroEstado'; $filtrosP4='" onchange="orderBy('; $filtrosP5=')">
                            <option value="0" selected>Cualquier estado</option>
                            <option value="1">Pagados</option>
                            <option value="2">En proceso</option>
                            <option value="3">Anulados</option>
                        </select>
                        <div class="mobile-only"><br></div>
                    </div>
                    <div class="large-2 small-12 cell centr-centro-pag bold" style="justify-content: flex-start; font-size: 1.19em;">Ver pedido N°</div>
                    <div class="large-2 small-10">
                        <input placeholder="Ej.: 1324456577789" id="pedidoNum'; $filtrosP6='" type="number" class="marg-0 displayBlock" style="border-radius: 30px;" required>
                    </div>
                    <div class="large-1 small-2 cell">
                        <button onclick="searchOrder('; $filtrosP7=')" class="button secondary bold-hover marg-0" style="border-radius: 50px; padding: 7px; height: 39px; width: 39px;"><img src="'.$assetsLink.'images/chevron-right.svg" style="height: 25px;"></button>
                    </div>';

                    $deskCode=0; $mobileCode=1;
                    $filtrosf[0]=$filtrosP1.$deskCode.$filtrosP2.$deskCode.$filtrosP3.$deskCode.$filtrosP4.$deskCode.$filtrosP5.$deskCode.$filtrosP6.$deskCode.$filtrosP7;
                    $filtrosf[1]=$filtrosP1.$mobileCode.$filtrosP2.$mobileCode.$filtrosP3.$mobileCode.$filtrosP4.$mobileCode.$filtrosP5.$mobileCode.$filtrosP6.$mobileCode.$filtrosP7;
                ?><div class="grid-x grid-padding-x desktop-only" style="margin-bottom: 20px;">
                    <?=$filtrosf[0]?>
                </div>
                <div class="acordeon change-Scrolldown mobile-only w-100p" style="margin-bottom:20px; margin-top:-10px;">
                    <input type="checkbox" name="f-acordeons" id="panelF">
                    <label for="panelF" class="acordeon-titulo center marg-0">
                        Filtros&nbsp;<img src="<?=$assetsLink?>images/filter.svg" style="height: 18px; margin-top: -5px;">
                    </label>
                    <div class="acordeon-content marg-0">
                        <div class="grid-x grid-padding-x" style="margin-top: 10px;">
                            <?=$filtrosf[1]?>
                        </div>
                    </div>
                </div>
            </form><?php
        }

        if (!isset($requireConfigs)){ ?>

        <h5 class="cursiva marg-0">&nbsp;&nbsp;<img src="<?=$assetsLink?>images/clock-white.svg" style="height: 16px; margin-top: -3px;">&nbsp; Información actualizada a las <span id="lastUpdate"><?=date("H:i", time())?></span>hrs.</h5>

        <div class="grid-x" style="font-size: 1.78em; opacity: .95;">
            <div class="large-4 small-12" style="padding: 9px;"><?php
                if ($_GET['ch'] == 2){ ?>
                    <form id="flor">
                        <div class="grid-x grid-padding-x">
                            <div class="large-9 small-10">
                                <h4 class="marg-0">Seleccionar envío/s:</h4><?php
                                $florInputP1='<input type="number" onfocus="addCapullo('; $florInputP2=')" name="capullo'; $florInputP3='" id="florcilla'; $florInputP4='" placeholder="Escribe el número de envío" class="displayBlock" style="border-radius: 7px; opacity: 0.91;">';
                                echo $florInputP1."1".$florInputP2."1".$florInputP3."1".$florInputP4; ?>
                                <div id="infinityInputs"></div>
                            </div>
                            <div class="large-3 small-2 centr-centro-pag">
                                <div>
                                    <button onchange="searchOrder(0)" type="button" class="button secondary bold-hover marg-0" style="border-radius: 50px; padding: 7px; height: 39px; width: 39px;"><img src="<?=$assetsLink?>images/chevron-right.svg" style="height: 25px;"></button>
                                    <div class="invisible" id="killInputs" style="display: block;">
                                        <button onclick="killInputs()" type="button" class="button secondary bold-hover marg-0" style="border-radius: 50px; padding: 7px; height: 39px; width: 39px;"><img src="<?=$assetsLink?>images/trash-alt-dark.svg" style="height: 25px;"></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form><hr style="margin: 12px !important;">
                    <script>
                        var lastCapullo=1; var lastBuc=1;
                        function addCapullo(me) {
                                lastCapullo++;
                                var div = document.createElement('div');
                                div.setAttribute("id", "capullo"+lastCapullo);
                                div.innerHTML = '<?=$florInputP1?>'+lastCapullo+'<?=$florInputP2?>'+lastCapullo+'<?=$florInputP3?>'+lastCapullo+'<?=$florInputP4?>';
                                document.getElementById('infinityInputs').appendChild(div);

                                document.getElementById("killInputs").removeAttribute("class");
                        }

                        function killInputs(){
                            lastCapullo=1; document.getElementById('infinityInputs').innerHTML="";
                            document.getElementById("killInputs").setAttribute("class", "invisible");
                        }
                    </script><?php
                } ?>
                <div id="syncSpace"><?php
                
                $loadingGUI='<center class="w-100p" style="font-size: 1.67em; font-family: Titillium-Bold; letter-spacing: 1px;"><br><img src="'.$assetsLink.'infinity-loader.svg" style="height: 115px;"><p style="margin-top: -34px; padding-bottom: 15px;">Cargando...</p></center><br>';
                echo $loadingGUI;
            
                ?></div>
            </div>
            <div class="large-8 small-12" style="padding: 9px;">
                <iframe name="spaceWindow" src="welcome.php?w=<?=urlencode(trim($_GET['ch']))?>" class="w-100p overflow-x-pinkStyle" style="border: none; height: 80vh; border-radius: 12px; opacity: .95;">Hmmm... Algo no está funcionando...<br>Esta herramienta solo es accesible en navegadores modernos y actualizados, intenta acceder desde Chrome, Firefox o Safari.<br><br>Si sigues teniendo problemas no dudes en contactarnos.</iframe>
            </div>
        </div><?php
        } else{ echo '<hr class="w-100p" style="margin-left: 0; margin-right: 0; max-width: none;">
            <h3>Para continuar, por favor configura la pizarra y oprime el botón continuar.</h3>
            '.$configsSp;
        }
    ?></div>
</div>
<!-- FIN DEL CUERPO -->
</div></div></body>
<script>
    function tamVentana() {
      var tam = [0, 0];
      if (typeof window.innerWidth != 'undefined')
      {
        tam = [window.innerWidth,window.innerHeight];
      }
      else if (typeof document.documentElement != 'undefined'
          && typeof document.documentElement.clientWidth !=
          'undefined' && document.documentElement.clientWidth != 0)
      {
        tam = [
            document.documentElement.clientWidth,
            document.documentElement.clientHeight
        ];
      }
      else   {
        tam = [
            document.getElementsByTagName('body')[0].clientWidth,
            document.getElementsByTagName('body')[0].clientHeight
        ];
      }
      return tam;
    }

    var thisWindow=tamVentana();
    function hashFix(q){
        //BOTÓN
        document.getElementById("forStyle"+q).setAttribute("class", "card white-font w-100p marg-0 grid-x rqBTN rqBTN-selected");
        var btn=document.getElementById("lastSelected").value;
        if (btn == "none"){  } else {
            document.getElementById("forStyle"+btn).setAttribute("class", "card white-font w-100p marg-0 grid-x rqBTN");
        }
        document.getElementById("lastSelected").value=q;

        //VENTANA
        if (thisWindow[0] >= 1013.6){
            setTimeout(function(){
                window.location.href='#btnBack';
            }, 500);
        }
    }<?php

    if ($_GET['ch'] == 1){ ?>
        function iWish(action, interfaz) {
            document.getElementById("lastSelected").value="none";

            var solicitud = new XMLHttpRequest();
            var data  = new FormData();

            if (action == true){
                var f1=document.getElementById('filtroAntiguedad'+interfaz);
                var f2=document.getElementById('filtroEstado'+interfaz);
                data.append("filtroAntiguedad", f1.options[f1.selectedIndex].value);
                data.append("filtroEstado", f2.options[f2.selectedIndex].value);
            } else if (action == 2) {
                data.append("findOrder", document.getElementById('pedidoNum'+interfaz).value);
            } else {
                data.append("initialLoad", true);
            }
            
            solicitud.open('POST','genius.php?ch=<?=@$_GET['ch']?>&f=<?=@$_GET['f']?>&<?=$bedge_cadena?>', true);
            solicitud.send(data);

            solicitud.addEventListener('load', function(e){
                document.getElementById('syncSpace').innerHTML = e.target.responseText;
            }, false);
        }

        iWish(false, false);<?php
    } elseif ($_GET['ch'] == 2){ //si es el canal vista walk delivery ?>
        function iWish(action, interfaz) {
            document.getElementById("lastSelected").value="none";

            var solicitud = new XMLHttpRequest();
            var data  = new FormData();

            if (action == true){
                var f1=document.getElementById('filtroAntiguedad'+interfaz);
                var f2=document.getElementById('filtroEstado'+interfaz);
                data.append("filtroAntiguedad", f1.options[f1.selectedIndex].value);
                data.append("filtroEstado", f2.options[f2.selectedIndex].value);
            } else if (action == 2) {
                data.append("findOrder", document.getElementById('pedidoNum'+interfaz).value);
            } else {
                data.append("initialLoad", true);
            }
            
            solicitud.open('POST','rgb.php?mod=<?=@$_GET['mod']?>&f=<?=@$_GET['f']?>&<?=$bedge_cadena?>', true);
            solicitud.send(data);

            solicitud.addEventListener('load', function(e){
                document.getElementById('syncSpace').innerHTML = e.target.responseText;
            }, false);
        }

        iWish(false, false);<?php
    } ?>

    function putInLoading(){ document.getElementById('syncSpace').innerHTML='<?=$loadingGUI?>'; }
    function orderBy(interfaz){ putInLoading(); iWish(1, interfaz); }
    function searchOrder(interfaz){ putInLoading(); iWish(2, interfaz); }
</script>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>