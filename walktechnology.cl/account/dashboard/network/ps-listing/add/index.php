<?php
$here = "network"; $var = "net-sv"; $deleteHubContainer=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';
?>
<!-- CUERPO -->
<div class="small-container">
    <h2 class="bold">AGREGAR EN...</h2>
    <div class="grid-x grid-padding-x">
        <div class="large-6 small-12 cell">
            <div class="card main-theme" style="border-radius: 12px;">
                <a href="../../new.php?op=productos&<?=$bedge_cadena?>" class="white-font wf-hover"><center>
                    <img src="<?=$assetsLink?>images/parachute-box.svg" style="height: 150px; margin-bottom: 13px;">
                    <h2 style="margin-bottom: -5px; font-family: Titillium-Bold;">MODO FÁCIL</h2>
                    <h4 class="bold" style="line-height: 27px; margin-bottom: 17px;">Recomendado para la mayoría de las personas</h4>
                    <h5>Ideal para agregar productos individualmente.<br>Se realiza mediante un proceso guiado que consta de 3 simples pasos.</h5>
                </center></a>
            </div>
        </div>
        <div class="large-6 small-12 cell">
            <div class="card main-theme" style="border-radius: 12px;">
                <a href="multiple/?<?=$bedge_cadena?>" class="white-font wf-hover"><center>
                    <img src="<?=$assetsLink?>images/boxes.svg" style="height: 150px; margin-bottom: 13px;">
                    <h2 style="margin-bottom: -5px; font-family: Titillium-Bold;">MODO AVANZADO</h2>
                    <h4 class="bold" style="line-height: 27px; margin-bottom: 17px;">Recomendado para personas con conocimientos informáticos avanzados</h4>
                    <h5>Ideal para agregar varios ítems de una sola vez.<br>El proceso se realiza mediante una plantilla en formato CSV.</h5>
                </center></a>
            </div>
        </div>
    </div>
</div>
<!-- FIN DEL CUERPO -->
</div></body>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>