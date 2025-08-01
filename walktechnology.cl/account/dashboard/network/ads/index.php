<?php
$here = "network"; $deleteHubContainer=true; $notExtract=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';
$title = "ANUNCIOS"; ?>
<!-- CUERPO -->
<!--<a onclick="window.history.back();" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: 7px;font-size: 1.34em;">« Volver atrás</a>-->
<div class="medium-container">

    <a href="../?<?=$bedge_cadena?>" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: 10px;">« Volver al menú</a>
    <h1 style="line-height: 39px; margin-bottom: 49px;"><em>Excelente...</em><br><strong style="font-family: Titillium-Bold;">Empecemos por el <u>medio</u> del anuncio</strong></h1>

    <div class="grid-x grid-padding-x">
        <div class="large-2 small-12"></div>
        <div class="large-4 small-12 cell centr-centro-pag">
            <div class="card" style="border-radius: 12px; background: linear-gradient(180deg, #00bfffd9, rgb(20 0 82 / 63%)/*rgb(77 0 82 / 63%)*/);">
                <a href="manage/?<?=$bedge_cadena?>" style="font-size: 1.23em; color: darkslateblue;">
                    <center><img src="<?=$assetsLink?>logo/logo.png" style="height: 95px;"></center>
                    <center style="font-size: 1.55em; font-family: Titillium-Bold; color: azure;"><b>WALK</b></center>
                    <center style="color: #e4c59f;">Los anuncios se mostrarán en distintos puntos de Walk<br><em>(lugares a elección)</em></center>
                </a>
            </div>
        </div>
        <div class="large-4 small-12 cell centr-centro-pag">
            <div class="card" style="border-radius: 12px; background: linear-gradient(180deg, #00bfffd9, rgb(20 0 82 / 63%)/*rgb(77 0 82 / 63%)*/);">
                <a href="manageThirdP/?<?=$bedge_cadena?>" style="font-size: 1.23em; color: darkslateblue;">
                    <center><img src="<?=$assetsLink?>images/satellite-dish-blue.svg" style="height: 95px;"></center>
                    <center style="font-size: 1.55em; font-family: Titillium-Bold; color: azure;"><b>En OTROS Medios</b></center>
                    <center style="color: #e4c59f;">Los anuncios se mostrarán en el medio que escojas<br><em>(TV, radio, diarios, etc.)</em></center>
                </a>
            </div>
        </div>
        <div class="large-2 small-12"></div>
    </div>
</div>
<!-- FIN DEL CUERPO -->
</div> </div> </body>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>