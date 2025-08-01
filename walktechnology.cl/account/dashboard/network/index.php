<?php
$here = "network"; $deleteHubContainer=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';
//estadísticas - documentos y contratos - erp
?>
<!-- CUERPO -->
<style>
    .mix11-v6-bg{ background: linear-gradient(330deg, #b400f569, #5946e7); }
    .mix11-v7-bg{ background: linear-gradient(30deg, #bb00ff99, #1700c8cc); }
    .mix11-v4-bg{ background: linear-gradient(290deg, #b400f5a3, #110094ba); }
    .mix11-v3-bg{ background: linear-gradient(120deg, #b400f5a3, #1e00ff91); }
    .mix11-v2-inv-bg{ background: linear-gradient(0deg, #240cd5a3, #b400f5ad); }
</style>
<div class="medium-container">
    <h3 style="font-family: Titillium-Bold;letter-spacing: 2px;">Gestionar...</h3>
    <div class="grid-x" style="font-size: 1.59em;">
        <div class="large-4 medium-6 small-12" style="padding: 9px;">
            <a href="ps-listing/?<?=$bedge_cadena?>">
                <div class="card white-font mix11-v6-bg w-100p marg-0 center" style="border-radius: 6px; /*box-shadow: -5px -3px 7px 3px #00ffef;*/ box-shadow: 0px 0 7px 2.15px #65ddff/*#00ffef*/; font-family: Titillium-Regular;">
                    <center><img src="<?=$assetsLink?>images/concierge-bell.svg" style="display: block; height: 49px;"></center>
                    Productos y Servicios
                </div>
            </a>
        </div>
        <div class="large-4 medium-6 small-12" style="padding: 9px;">
            <a href="trabajos/ofertas/?<?=$bedge_cadena?>">
                <div class="card white-font mix11-v7-bg w-100p marg-0 center" style="border-radius: 6px; /*box-shadow: 0 -3px 7px 3px #00ffef;*/ box-shadow: 0px 0 7px 2.15px #65ddff/*#00ffef*/; font-family: Titillium-Regular;">
                    <center><img src="<?=$assetsLink?>images/briefcase.svg" style="display: block; height: 49px;"></center>
                    Ofertas de Trabajo
                </div>
            </a>
        </div>
        <div class="large-4 medium-6 small-12" style="padding: 9px;">
            <a href="trabajos/empleados/?<?=$bedge_cadena?>">
                <div class="card white-font mix11-v6-bg w-100p marg-0 center" style="border-radius: 6px; /*box-shadow: 5px -3px 7px 3px #00ffef;*/ box-shadow: 0px 0 7px 2.15px #65ddff/*#00ffef*/; font-family: Titillium-Regular;">
                    <center><img src="<?=$assetsLink?>images/sitemap.svg" style="display: block; height: 49px;"></center><?php
                    if ($mode == "business"){ echo'Empleados'; }
                    else{ echo'Relaciones Laborales'; } ?>
                </div>
            </a>
        </div>
        <div class="large-4 medium-6 small-12" style="padding: 9px;">
            <a href="trademarks/?<?=$bedge_cadena?>">
                <div class="card white-font mix11-v4-bg w-100p marg-0 center" style="border-radius: 6px; /*box-shadow: -8px 0 7px 0 #00ffef;*/ box-shadow: 0px 0 7px 2.15px #65ddff/*#00ffef*/; font-family: Titillium-Regular;">
                    <center><img src="<?=$assetsLink?>images/trademark.svg" style="display: block; height: 49px;"></center>
                    Mis Marcas
                </div>
            </a>
        </div>
        <div class="large-4 medium-6 small-12" style="padding: 9px;">
            <a href="ads/?<?=$bedge_cadena?>">
                <div class="card white-font mix11-v3-bg w-100p marg-0 center" style="border-radius: 6px;  /*box-shadow: -1px 0 7px 5px #00ffef;*/ box-shadow: 0px 0 7px 2.15px #65ddff/*#00ffef*/; font-family: Titillium-Regular;">
                    <center><img src="<?=$assetsLink?>images/satellite-dish.svg" style="display: block; height: 49px;"></center>
                    Walk Ads (Publicidad)
                </div>
            </a>
        </div>
        <div class="large-4 medium-6 small-12" style="padding: 9px;">
            <a href="../address/?<?=$bedge_cadena?>">
                <div class="card white-font mix11-v4-bg w-100p marg-0 center" style="border-radius: 6px; /*box-shadow: 8px 0 7px 0 #00ffef;*/ box-shadow: 0px 0 7px 2.15px #65ddff/*#00ffef*/; font-family: Titillium-Regular;"><?php
                    if ($mode == "business"){
                        echo'<center><img src="'.$assetsLink.'images/warehouse.svg" style="display: block; height: 49px;"></center>
                        Sucursales y Bodegas';
                    } elseif ($mode == "persona"){
                        echo'<center><img src="'.$assetsLink.'images/home.svg" style="display: block; height: 49px;"></center>
                        Mis Direcciones';
                    }
                ?></div>
            </a>
        </div>
        <div class="large-4 medium-6 small-12" style="padding: 9px;">
            <a href="shipping-services/?<?=$bedge_cadena?>">
                <div class="card white-font mix11-v4-bg w-100p marg-0 center" style="border-radius: 6px; /*box-shadow: -5px 3px 7px 3px #00ffef;*/ box-shadow: 0px 0 7px 2.15px #65ddff/*#00ffef*/; font-family: Titillium-Regular;">
                    <center><img src="<?=$assetsLink?>images/shipping-fast.svg" style="display: block; height: 49px;"></center>
                    <!--Medios de Envío--><!--Zona Transportistas-->Servicios de Envío
                </div>
            </a>
        </div>
        <div class="large-4 medium-6 small-12" style="padding: 9px;">
            <a href="walkDelivery/?<?=$bedge_cadena?>">
                <div class="card white-font mix11-v3-bg w-100p marg-0 center" style="border-radius: 6px; /*box-shadow: 0 3px 7px 3px #00ffef;*/ box-shadow: 0px 0 7px 2.15px #65ddff/*#00ffef*/; font-family: Titillium-Regular;">
                    <center><img src="<?=$assetsLink?>images/biking.svg" style="display: block; height: 49px;"></center>
                    Walk Delivery
                </div>
            </a>
        </div>
        <div class="large-4 medium-6 small-12" style="padding: 9px;">
            <a href="configuraciones/?<?=$bedge_cadena?>">
                <div class="card white-font mix11-v2-inv-bg w-100p marg-0 center" style="border-radius: 6px; /*box-shadow: 5px 3px 7px 3px #00ffef;*/ box-shadow: 0px 0 7px 2.15px #65ddff/*#00ffef*/; font-family: Titillium-Regular;">
                    <center><img src="<?=$assetsLink?>images/tools.svg" style="display: block; height: 49px;"></center>
                    Ajustes y Funciones
                </div>
            </a>
        </div>
    </div>
</div>
<!-- FIN DEL CUERPO -->
</div></div></body>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>