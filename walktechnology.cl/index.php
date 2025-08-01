<?php
    if (isset($_GET['redir_to'])){ header('Location: '.base64_decode($_GET['redir_to'])); exit(); }
    $section = "home"; $extract_get = 0; $extract_post = 0; $extract_order=null; $modulo[10]="minifier";
    if (isset($_COOKIE['walker_session'])){ $useAdsDB=true; } //para los anuncios de posicionamiento pagados
    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';

    if (@$enable_dashboard == true){
        $nombre=" ".mb_strtoupper(getName(getAccountId(), 0));
        $horaActual=time();
        $fechaActual=date("Y-m-d", time());

        $las12=strtotime($fechaActual.' 00:00:00'."+ 12 hours");
        $las18=strtotime($fechaActual.' 00:00:00'."+ 18 hours");

        if ($horaActual > $las12 && $horaActual < $las18){
            $saludo="Buenas tardes";
        } elseif ($horaActual < $las12){
            $saludo="Buenos días";
        } else{
            $saludo="Buenas noches";
        }

        $pregunta="¿Que podemos hacer por ti hoy?";
    } else{
        $nombre=null; $saludo="Te estabamos esperando";
        $pregunta="¿HOY VIENES POR...?";
    }
?>
<style>
/* CHEVRON ANIMADO HACIA ABAJO(HOME) */
    .invitetoscrolldown-container {
      position: relative;
      justify-content: center;
      align-items: center;
      width: 100%;
      height:30px;
      bottom: 77px;
      left: 50%;
      width: 17px;
      height:30px;
      margin-left: -7.68px;
    }

    .chevron {
      position: absolute;
      width: 2.1rem;
      height: 0.48rem;
      opacity: 0;
      -webkit-transform: scale(0.3);
              transform: scale(0.3);
      -webkit-animation: move-chevron 3s ease-out infinite;
              animation: move-chevron 3s ease-out infinite;
    }

    .chevron:first-child {
      -webkit-animation: move-chevron 3s ease-out 1s infinite;
              animation: move-chevron 3s ease-out 1s infinite;
    }

    .chevron:nth-child(2) {
      -webkit-animation: move-chevron 3s ease-out 2s infinite;
              animation: move-chevron 3s ease-out 2s infinite;
    }

    .chevron:before,
    .chevron:after {
      content: '';
      position: absolute;
      top: 0;
      height: 100%;
      width: 50%;
      background: #fefaff;
    }

    .chevron:before {
      left: 0;
      -webkit-transform: skewY(30deg);
              transform: skewY(30deg);
    }

    .chevron:after {
      right: 0;
      width: 50%;
      -webkit-transform: skewY(-30deg);
              transform: skewY(-30deg);
    }

    @-webkit-keyframes move-chevron {
      25% {
        opacity: 1;
      }
      33.3% {
        opacity: 1;
        -webkit-transform: translateY(2.28rem);
                transform: translateY(2.28rem);
      }
      66.6% {
        opacity: 1;
        -webkit-transform: translateY(3.12rem);
                transform: translateY(3.12rem);
      }
      100% {
        opacity: 0;
        -webkit-transform: translateY(4.8rem) scale(0.5);
                transform: translateY(4.8rem) scale(0.5);
      }
    }

    @keyframes move-chevron {
      25% {
        opacity: 1;
      }
      33.3% {
        opacity: 1;
        -webkit-transform: translateY(2.28rem);
                transform: translateY(2.28rem);
      }
      66.6% {
        opacity: 1;
        -webkit-transform: translateY(3.12rem);
                transform: translateY(3.12rem);
      }
      100% {
        opacity: 0;
        -webkit-transform: translateY(4.8rem) scale(0.5);
                transform: translateY(4.8rem) scale(0.5);
      }
    }
</style>
<body style="/*#551af4e8*/background: linear-gradient(15deg, #551af4f5, rgb(5 82 255 / 49%)), url(<?=$assetsLink?>images/181624.jpg); background-repeat: no-repeat; background-size: cover; background-attachment: fixed; background-position: top;/*https://image.freepik.com/free-photo/vertical-shot-beautiful-starry-sky_181624-25916.jpg*/">
    <div class="breadcrumb desktop-only">Estás en: &nbsp; INICIO</div>
    <div class="mobile-only"> <br></div>
    <form action="/search/" method="get">
        <div class="container" style="padding-bottom: 0 !important;">
            <h1><b>¡HOLA<?=$nombre?>!</b></h1>
            <h3><?=$saludo?>...</h3>

            <center><h4 id="wPhrase"><?=$pregunta?></h4></center><br>
          </div>
        <div class="container mob-icontainer" style="padding-top: 0 !important;">
            <center>
              <input type="radio" id="radio1" name="where" checked>
              <label style="width: 50%; font-size: 1.23em; border-top-left-radius: 7px;" for="radio1">COSAS</label>

              <input type="radio" id="radio2" name="where" value="trabajo">
              <a style="width: 50%; font-size: 1.23em; border-top-right-radius: 7px;" class="selector" href="/search/works/?ref=<?=$section?>">TRABAJO</a>
            </center>
            <div class="search-box"><input type="text" name="query" id="searcher" style="border-bottom-right-radius: 7px; border-bottom-left-radius: 7px;" placeholder="Escribe aquí lo que necesitas..." required autofocus/></div>
            <div style="text-align: center;">
              <input class="button secondary searcherbtns-formato" name="search" type="submit" value="BUSCAR" style="border-top-left-radius: 4px; border-bottom-left-radius: 4px;"> &nbsp;
              <input class="button secondary searcherbtns-formato" name="surprise" type="submit" value=";)"> &nbsp;
              <input class="button secondary searcherbtns-formato" name="sell" type="submit" value="OFRECER" style="border-top-right-radius: 4px; border-bottom-right-radius: 4px;">
            </div>
        </div>
    </form><br><br><br><br><br>
    <div class="invitetoscrolldown-container">
        <div class="chevron"></div>
        <div class="chevron"></div>
        <div class="chevron"></div>
    </div><?php

    if (@$enable_dashboard != true){ //mostrar área informativa cuando NO se ha iniciado sesión (probablemente sea usuario nuevo, por ello la entrada debe ser INFORMATIVA mas no objetiva (que vaya directo a ofrecer cosas)) ?>
      <!-- SECCIÓN INFORMATIVA -->
      <div class="darkmix2-bg" style="background: linear-gradient(210deg, #00a1b585, #370182de);/*linear-gradient(90deg, #4b00b5d6, #370182de);*/">
          <div class="container">
              <center>
                  <h1><b>WALK TECHNOLOGY ES...</b></h1>
                  <h5>La SOLUCIÓN ESPERADA por</h5>
              </center>
          </div>
          <div class="medium-container" style="margin-top: -27px;">
              <div class="grid-x grid-padding-x" style="width: 100%;">
                  <div class="large-3 medium-12 cell">
                      <div class="card shadow hov-theme-hover dark-bg white-font" style="border-radius: 2px;"> <span class="icon"><center><img src="<?=$assetsLink?>images/couch.svg"></center></span>
                          <p class="card-title">CESANTES</p>
                          <p class="card-description">Encuentra el trabajo que mejor se adapte a ti</p>
                          <center><a href="/pages/beneficios/#trabajadores" class="white-font wf-hover center-align card-action-call">VER MÁS +</a></center>
                      </div>
                  </div>
                  <div class="large-3 medium-12 cell">
                      <div class="card shadow hov-theme-hover dark-bg white-font" style="border-radius: 2px;"> <span class="icon"><center><img src="<?=$assetsLink?>images/cogs.svg"></center></span>
                          <p class="card-title">EMPRENDIMIENTOS Y EMPRESAS</p>
                          <p class="card-description">Haz crecer tu empresa con la sinergia Walk<!--+--></p>
                          <center><a href="/pages/beneficios/#empresas" class="white-font wf-hover center-align card-action-call">VER MÁS +</a></center>
                      </div>
                  </div>
                  <div class="large-3 medium-12 cell">
                      <div class="card shadow hov-theme-hover dark-bg white-font" style="border-radius: 2px;"> <span class="icon"><center><img src="<?=$assetsLink?>images/grin-beam.svg"></center></span>
                          <p class="card-title">PERSONAS</p>
                          <p class="card-description">Obtén y ofrece todo lo que se te ocurra con <b><u>confianza</u></b></p>
                          <center><a href="/pages/beneficios/#consumidores" class="white-font wf-hover center-align card-action-call">VER MÁS +</a></center>
                      </div>
                  </div>
                  <div class="large-3 medium-12 cell">
                      <div class="card shadow hov-theme-hover dark-bg white-font" style="border-radius: 2px;"> <span class="icon"><center><img src="<?=$assetsLink?>images/walking.svg"></center></span>
                          <p class="card-title">TRABAJADORES INDEPENDIENTES</p>
                          <p class="card-description">Encuentra clientes y lo que necesites</p>
                          <center><a href="/pages/beneficios/#independientes" class="white-font wf-hover center-align card-action-call">VER MÁS +</a></center>
                      </div>
                  </div>
              </div>
          </div>
      </div><?php
    }

    $fundidoSUP_NOVS='<div style="height:  40px; background: linear-gradient(15deg, rgb(0 8 255 / 12%), rgb(26 0 132 / 77%)), url('.$assetsLink.'images/1318135.jpg); background-repeat: no-repeat; background-size: cover; background-attachment: fixed; background-position: center; filter: blur(3px); z-index: 1; position: relative;"></div>';
    $fundidoINF_PROM='<div style="height:  40px; background: linear-gradient(180deg, rgb(0 8 255 / 12%), rgb(26 0 132 / 77%)), url('.$assetsLink.'images/15511.jpg); background-repeat: no-repeat; background-size: cover; background-attachment: fixed; background-position: top; filter: blur(3px); z-index: 1; position: relative;"></div>';

    $fundidoSUP_PROM='<div style="height:  40px; background: linear-gradient(15deg, rgb(0 8 255 / 12%), rgb(26 0 132 / 77%)), url('.$assetsLink.'images/15511.jpg); background-repeat: no-repeat; background-size: cover; background-attachment: fixed; background-position: center; filter: blur(3px); z-index: 1; position: relative;"></div>';
    $fundidoINF_NOVS='<div style="height:  40px; background: linear-gradient(180deg, rgb(0 8 255 / 12%), rgb(26 0 132 / 77%)), url('.$assetsLink.'images/1318135.jpg); background-repeat: no-repeat; background-size: cover; background-attachment: fixed; background-position: top; filter: blur(3px); z-index: 1; position: relative;"></div>';

    $INF_MGFIX=' margin-top: -70px;';


    $spPromoP1='    <div style="background: linear-gradient(15deg, rgb(0 8 255 / 12%), rgb(26 0 132 / 54%)), url('.$assetsLink.'images/15511.jpg); background-repeat: no-repeat; background-size: cover; background-attachment: fixed; background-position: top;'; $spPromoP2='">
      <!--FUNDIDO INFERIOR-->'.PHP_EOL; $spPromoP3=PHP_EOL.'<!--/FUNDIDO--><br>

      <!-- CONTENIDO DEL DIV (PROMOCIONADOS) -->
        <!--VENDEDORES -->
          <div class="medium-container mob-apply-containerv2" style="/*background: #00fafa7a/*#00fafa47/*#00fa9a47;*//*background: linear-gradient(144deg, #00fafa7a, #0085857a, #005e5e7a);*/background: linear-gradient(/*144*/105deg, #003afa91, #001c587a, #00035e7a);border-radius: 7px;margin-bottom: 26px;">
            <h1 class="center-align" style="font-family: Titillium-Bold; text-shadow: -3px -3px 3px #0045df, 3px -3px 3px #0000df, -3px 3px 3px #0000df, 3px 3px 3px #9700df/*#0000df*/;">✨ PERFILES<!--TIENDAS Y VENDEDORES--> DESTACADOS ✨</h1>

            <div id="loading-prom-1" class="w-100p centr-centro-pag" style="font-size: 1.9em;font-family: Titillium-Light;letter-spacing: 1px;"><img src="'.$assetsLink.'infinity-loader.svg" style="height: 159px;"><p style="margin-left: 23px;font-style: italic;">Cargando...</p></div>
            <br><div id="prom-1" style="display: none !important;" class="grid-x grid-padding-x magic-x-slider-container overflow-x-greenStyle w-100p"></div>
          </div>
        <!-- FIN ESPACIO VENDEDORES -->

        <!-- CONTENIDO PROM -->
          <br><div class="medium-container mob-apply-containerv2" style="background: linear-gradient(177deg, #00bbfa9e, #005a857a, #005e5e7a)/*linear-gradient(144deg, #00fafa7a, #0085857a, #005e5e7a)*/;border-radius: 7px;margin-bottom: 16px;">
            <h1 class="center-align" style="font-family: Titillium-Bold; text-shadow: -3px -3px 3px #0045df, 3px -3px 3px #0000df, -3px 3px 3px #0000df, 3px 3px 3px #0000df;">🏷️ TENDENCIAS 🏷️</h1><?php //por el momento son solo artículos con promoción pagada. NOTA PARA FUTURA VERSIÓN: En base a las cats. más visitadas, y en relación a los cuestiones promocionadas, generar "tendencias" personalizadas en base al usuario. Si no ha iniciado sesión, el mecanismo es igual a la versión actual (solo stocks promocionados) ?>
            <div id="loading-prom-2" class="w-100p centr-centro-pag" style="font-size: 1.9em;font-family: Titillium-Light;letter-spacing: 1px;"><img src="'.$assetsLink.'infinity-loader.svg" style="height: 159px;"><p style="margin-left: 23px;font-style: italic;">Cargando...</p></div>
            <br><div id="prom-2" style="display: none !important;" class="grid-x grid-padding-x magic-x-slider-container overflow-x-greenStyle w-100p"></div>
          </div>
        <!-- FIN DEL CONTENIDO PROM -->

        <br><br> <!-- MÁRGEN INFERIOR -->
      <!-- FIN DEL CONTENIDO PROMOCIONADO -->'; $spPromoP4='
    </div>';

    $spNovsP1='<!-- SECCIÓN NOVEDADES -->
      <div style="background: linear-gradient(15deg, rgb(0 8 255 / 12%), rgb(26 0 132 / 77%)), url('.$assetsLink.'images/1318135.jpg); background-repeat: no-repeat; background-size: cover; background-attachment: fixed; background-position: center;'; $spNovsP2='">'; $spNovsP3='
        <br><center>
            <span class="h1 marg-0" style="font-family: Titillium-Bold; color: rgb(218, 122, 235); background-image: -webkit-linear-gradient(left, rgb(138 255 255), rgb(195 149 255), rgb(255 99 250)); background-color: initial; -webkit-text-fill-color: transparent; -webkit-background-clip: text; -webkit-text-fill-color: transparent;">NOVEDADES</span>
            <div style="background: #9e98ff; height: 23px; clip-path: polygon(8% 34%, 90% 32%, 9% 52%);"></div>
        </center>

        <!-- PRODUCTOS -->
        <div class="medium-container mob-apply-containerv2">
          <div class="grid-x" style="margin-bottom: 17px;">
            <div class="large-9 medium-9 small-12 mob-center">
              <span class="marg-0 mob-center" style="font-size: 2.31em !important;font-family: Titillium-Bold;">PRODUCTOS</span>
            </div>
            <div class="large-3 medium-3 small-12 centr-centro-pag">
              <button type="button" onclick="doNexplain()" class="button secondary w-100p marg-0 right-align" style="border-radius: 35px; padding: 10px; font-size: 1.4em; background: rgb(247 129 255); font-family: Titillium-Bold; color: #000864;">BUSCAR&nbsp;<img src="'.$assetsLink.'images/search.svg" style="height: 16px; margin-top: -4px;">&nbsp;&nbsp;</button>
            </div>
          </div>

          <div id="loading-novs-1" class="w-100p centr-centro-pag" style="font-size: 1.9em;font-family: Titillium-Light;letter-spacing: 1px;"><img src="'.$assetsLink.'infinity-loader.svg" style="height: 159px;"><p style="margin-left: 23px;font-style: italic;">Cargando...</p></div>
          <div id="novs-1" style="display: none !important;" class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle w-100p"></div>
        </div><br><br><br>

        <!-- SERVICIOS Y PRODUCTOS PERSONALIZADOS -->
        <div class="medium-container mob-apply-containerv2">
          <div class="grid-x" style="margin-bottom: 17px;">
            <div class="large-9 medium-9 small-12 mob-center">
              <span class="marg-0 mob-center" style="font-size: 2.31em !important; font-family: Titillium-Bold;">SERVICIOS Y PRODUCTOS PERSONALIZADOS</span>
            </div>
            <div class="large-3 medium-3 small-12 centr-centro-pag">
              <button type="button" onclick="doNexplain()" class="button secondary w-100p marg-0 right-align" style="border-radius: 35px;padding: 10px;font-size: 1.4em;background: rgb(247 129 255);font-family: Titillium-Bold; color: #000864;">BUSCAR&nbsp;<img src="'.$assetsLink.'images/search.svg" style="height: 16px; margin-top: -4px;">&nbsp;&nbsp;</button>
            </div>
          </div>

          <div id="loading-novs-2" class="w-100p centr-centro-pag" style="font-size: 1.9em;font-family: Titillium-Light;letter-spacing: 1px;"><img src="'.$assetsLink.'infinity-loader.svg" style="height: 159px;"><p style="margin-left: 23px;font-style: italic;">Cargando...</p></div>
          <div id="novs-2" style="display: none !important;" class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle w-100p"></div>
        </div><br><br><br>

        <!-- TRABAJOS -->
        <div class="medium-container mob-apply-containerv2">
          <div class="grid-x" style="margin-bottom: 17px;">
            <div class="large-9 medium-9 small-12 mob-center">
              <span class="marg-0 mob-center" style="font-size: 2.31em !important; font-family: Titillium-Bold;">TRABAJOS</span>
            </div>
            <div class="large-3 medium-3 small-12 centr-centro-pag">
              <button type="button" onclick="doNexplain()" class="button secondary w-100p marg-0 right-align" style="border-radius: 35px;padding: 10px;font-size: 1.4em;background: rgb(247 129 255);font-family: Titillium-Bold; color: #000864;">BUSCAR&nbsp;<img src="'.$assetsLink.'images/search.svg" style="height: 16px; margin-top: -4px;">&nbsp;&nbsp;</button>
            </div>
          </div>

          <div id="loading-novs-3" class="w-100p centr-centro-pag" style="font-size: 1.9em;font-family: Titillium-Light;letter-spacing: 1px;"><img src="'.$assetsLink.'infinity-loader.svg" style="height: 159px;"><p style="margin-left: 23px;font-style: italic;">Cargando...</p></div>
          <div id="novs-3" style="display: none !important;/*margin-top: -25px !important;*/" class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle w-100p"></div>
        </div>

        <!--FUNDIDO-->'; $spNovsP4='<!--/FUNDIDO-->
      </div>';

      if (@$enable_dashboard == true){ //si se inició sesión
        echo $spPromoP1.' padding: 45px; padding-bottom: 0;'.$spPromoP2.$spPromoP3.$fundidoSUP_PROM.$spPromoP4;
      } else{ //si no se ha iniciado sesión
        echo $spNovsP1.$spNovsP2.$spNovsP3.$fundidoSUP_NOVS.$spNovsP4;
      }

    ?><!-- FUNDA FIX SOMBRA -->
    <div style="height: 70px;background: linear-gradient(180deg, rgb(0 9 30 / 0%), rgb(8 0 39 / 77%));margin-top: -70px;z-index: 100; position: relative;"></div>
    <div style="height: 70px;background: linear-gradient(180deg, rgb(8 0 39 / 77%), rgb(0 9 30 / 0%)); position: relative;z-index: 100;"></div>
    <!-- /FIN FUNDA --><?php

      if (@$enable_dashboard == true){ //si se inició sesión
        echo $spNovsP1.$INF_MGFIX.$spNovsP2.$fundidoINF_NOVS.$spNovsP3.$spNovsP4;
      } else{ //si no se ha iniciado sesión
        echo $spPromoP1.$INF_MGFIX.' padding: 45px; padding-top: 0;'.$spPromoP2.$fundidoINF_PROM.$spPromoP3.$spPromoP4;
      } ?>


  <div class="centr-centro-pag" style="background: linear-gradient(15deg, rgb(0 8 255 / 12%), rgb(26 0 132 / 77%)/*rgb(18 0 90 / 77%)*/), url(<?=$assetsLink?>images/59423.jpg);background-repeat: no-repeat;background-size: cover;background-attachment: fixed;background-position: center;height: 49vh;">
    <div class="medium-container mob-apply-containerv2 w-100p">
      <center>
        <h1 style="letter-spacing: .9px;color: burlywood;margin-bottom: 40px;text-shadow: 5px -2px 20px black;">¿Necesitas hacer seguimiento de un paquete?</h1>
        <h3 style="/* font-style: italic; */color: aquamarine;font-family: 'GlacialIndifference-Regular';letter-spacing: .6px;text-shadow: 0px 2px 20px #9d2eff;margin-bottom: 17px;">👇🏻 Escribe aquí el número de seguimiento 👇🏻</h3>

        <form method="get" action="/tracking/">
          <input type="number" name="envio" placeholder="Escríbelo aquí" class="w-50p mob-w-80p" style="border-radius: 19px;border: solid brown;background: #5f9ea085;height: 49px;font-size: 1.75em;text-align: center;letter-spacing: 1.29px;box-shadow: 0px 3px 20px 2px purple;">
          <button type="submit" style="border-radius: 55px;width: 22%;background: #604fc7f0;font-size: 1.29em;height: 44px;font-family: 'Titillium-Bold';color: beige;box-shadow: -2px -5px 20px 4px #1f1652;margin-top: 6px;border: solid blueviolet;">SEGUIR PAQUETE</button>
        </form>
      </center>
    </div>
  </div>

<script>
  function doNexplain(){
    document.getElementById("wPhrase").innerHTML='Escribe aquí lo que quieres buscar 👇';
    document.getElementById('searcher').focus();
  }
</script><?php
#COMIENZO DE LA CARGA DE DATOS CON DESFASE

  #SECCIÓN NOVEDADES 
    #NOVEDADES 1 PR
          $acumulado=null;

          $latest=mysqli_query($alienBD, "SELECT prid, nombre, images FROM productos WHERE estado=1 ORDER BY prid DESC LIMIT 12");
          while ($pr=mysqli_fetch_assoc($latest)){
            $sPros=array(); $thisPr=$pr['prid'];
            $sPros[$thisPr]['nombre']=htmlspecialchars($pr['nombre'], ENT_QUOTES);
            $sPros[$thisPr]['img']=pr1stImage($pr['images']);
            $sPros[$thisPr]['priceRank']=null;
            $sPros[$thisPr]['return']=true;
            //$sPros[$thisPr]['blank']=true;

            $acumulado.=sPros_UI_parser($thisPr, $sPros, 'large-3 medium-4 small-6 cell magic-x-slider-element', null); //'opacity: 0.85 !important;'
            unset($sPros);
          } ?>

          <script>
            document.getElementById("loading-novs-1").setAttribute("style", "display: none !important;");
            document.getElementById("novs-1").removeAttribute("style");
            document.getElementById("novs-1").innerHTML='<?=minify_html($acumulado)?>';
          </script><?php





    #NOVEDADES 2 SV
          $acumulado=null;


          $latest=mysqli_query($alienBD, "SELECT cid, etiqueta, imagen FROM categorias WHERE estado=1 AND (tipo=2 OR tipo=4) ORDER BY cid DESC LIMIT 12");
          while ($sv=mysqli_fetch_assoc($latest)){ //$cat['blank']=true;
            $sv['return']=true;
            $acumulado.=svGral_UI_parser($sv['cid'], $sv, 'large-3 medium-4 small-6 cell magic-x-slider-element', "padding-bottom: 5px;");
          } ?>

          <script>
            document.getElementById("loading-novs-2").setAttribute("style", "display: none !important;");
            document.getElementById("novs-2").removeAttribute("style");
            document.getElementById("novs-2").innerHTML='<?=minify_html($acumulado)?>';
          </script><?php






    #NOVEDADES 3 TR
          $acumulado=null;

          $latest=mysqli_query($alienBD, "SELECT tid, empleador, cargo, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato FROM trabajos WHERE estado=1 ORDER BY tid DESC LIMIT 12");
          while ($w=mysqli_fetch_assoc($latest)){
            $acumulado.=jobParser($w, "direct", $w['tid'], "large-3 medium-5 small-9 cell", true);
          } ?>

          <script>
            document.getElementById("loading-novs-3").setAttribute("style", "display: none !important;");
            document.getElementById("novs-3").setAttribute("style", "margin-top: -25px !important;");
            document.getElementById("novs-3").innerHTML='<?=minify_html($acumulado)?>';
          </script><?php























  #SECCIÓN PROMOCIONADOS

    #PROM 1 VENDEDORES
          $acumulado=null;

          #obtener los destacados, si no hay, poner las cuentas más antiguas ACTIVAS (beneficio para los primeros en registrarse)
            //OBTENER IDS DE LOS ÚLITMOS 12 DESTACADOS
              $destacados=mysqli_query($adsBD, "SELECT ad_id FROM ads LIMIT 1"); //TABLA DE BONITO, CAMBIARLA DESPUÉS
              if (empty($destacados) OR mysqli_num_rows($destacados) < 12){ $fillWithDogs=true; }#NO HAY XDXD

            #BUCLE CON LOS DESTACADOS PRIMERO (SI QUEDAN ESPACIOS, SE COMPLETAN CON LOS DOGS)

          #Obtener los dogs (los primeros clientes de walk)
                ###########################################################
                ### IMPORTANTE PARA FUTURA VERSIÓN!!
                ### SON HOYOS GRANDES DE SEGURIDAD DEJAR LAS CONEXIONES "A LA VISTA" (HACER QUE CARGUEN NO EN EL MISMO EJECUTABLE Y MEDIANTE UN ENLACE SEGURO)
                ##############################################################
                @$cantidaddpromos=mysqli_num_rows($destacados); $cantidadddogs=12-$cantidaddpromos;
                $dogs=mysqli_query($accBD, "SELECT wid, profile_showname, profile_image, tipo FROM accounts WHERE estado=0 AND wid!=0 AND profile_visibility=1 ORDER BY wid ASC LIMIT $cantidadddogs");

                #RELLENAR CON LOS DOGS LOS ÚLTIMOS ESPACIOS
                while ($dogs4fill=mysqli_fetch_assoc($dogs)){
                  $acumulado.=profileCard($dogs4fill, $dogs4fill['wid'], $dogs4fill['tipo'], "large-3 medium-6 small-12 cell", null, 0); //0=sin target
                } ?>

          <script>
            document.getElementById("loading-prom-1").setAttribute("style", "display: none !important;");
            document.getElementById("prom-1").setAttribute("style", "background: linear-gradient(45deg, #009aff94, #00538994);padding-top: 20px;border-radius: 17px;");
            document.getElementById("prom-1").innerHTML='<?=minify_html($acumulado)?>';
          </script><?php






    #PROM 2 VARIOS
          $acumulado=null; ?>

          <script>
            document.getElementById("loading-prom-2").setAttribute("style", "display: none !important;");
            document.getElementById("prom-2").setAttribute("style", "background: linear-gradient(45deg, #009aff94, #00538994);padding-top: 20px;border-radius: 17px;");
            document.getElementById("prom-2").innerHTML='<?=minify_html(@$acumulado)?>';
          </script><?php











  #SECCIÓN BANNER
          $acumulado=null;







  #SECCIÓN "SOCIAL" (PUBLICACIONES)
          $acumulado=null;


#CARGA DEL FOOTER ?>
<div style="background: url(<?=$assetsLink?>images/181624.jpg);/*59423*/"><?php //el div no lo cierra el footer, vamos con fe que el navegador termina la pega
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; echo '</body>'; ?>