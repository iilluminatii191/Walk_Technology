<?php
$here = "tracking"; $disableAcHeader=true; $js[1]="zepto"; unset($_GET['mode']); //por alguna razón este parámetro afecta el breadcrumb del header
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

if (@$_GET['channel'] == 2){
    $baseLink="board/?ch=2&mod=";
    $wbLink=$baseLink."wd&".$bedge_cadena; $redirSS='
    <h1 style="font-family: Titillium-Bold;">Cargando...</h1>
    <script> window.location.href="'.$baseLink.'ss&'.$bedge_cadena.'"; </script>';

    #HACER EL CHEQUEO DE LOS MODOS DISPONIBLES
        if ($mode != "business"){ //si es persona...
            #VERIFICAR SI ESTÁ CONECTADO AL WALK DELIVERY
            @$get=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT zona FROM walk_delivery WHERE profile_id='$account_id'"));
            if (!empty($get)){ ?>
                <div class="medium-container centr-centro-pag" style="height: 70vh;">
                    <div class="w-100p">
                        <a href="?<?=$bedge_cadena?>" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: -7px;">« Volver atrás</a>
                        <h1 style="font-family: Titillium-Bold;">¿Qué quieres revisar?</h1>
                        <div class="grid-x" style="font-size: 1.78em; opacity: .95;">
                            <div class="medium-6 small-12" style="padding: 9px;">
                                <a href="<?=$wbLink?>">
                                    <div class="card white-font mix5-bg w-100p marg-0 center" style="font-family: Titillium-Bold; border-radius: 16px;">
                                        <center><img src="<?=$assetsLink?>images/biking.svg" style="display: block; height: 60px;"></center>
                                        Walk Delivery
                                    </div>
                                </a>
                            </div>
                            <div class="medium-6 small-12" style="padding: 9px;">
                                <a href="<?=$baseLink?>ss&<?=$bedge_cadena?>">
                                    <div class="card white-font mix5-bg w-100p marg-0 center" style="font-family: Titillium-Bold; border-radius: 16px;">
                                        <center><img src="<?=$assetsLink?>images/shipping-fast.svg" style="display: block; height: 60px;"></center>
                                        Otros Fletes
                                    </div>
                                </a>
                            </div>
                            <div class="small-12" style="padding: 9px;">
                                <a href="<?=$baseLink?>join&<?=$bedge_cadena?>">
                                    <div class="card white-font mix7-bg w-100p marg-0 center" style="font-family: Titillium-Bold; border-radius: 9px; padding: 10px;">
                                        <img src="<?=$assetsLink?>images/shipping-fast.svg" style="height: 26px; margin-top: -5px;">
                                        Ambos
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div><?php

            } else{
                echo $redirSS;
            }
        } else{ //es empresa, redirigir directamente a la vista ss
            echo $redirSS;
        }

    #EJECUTAR LO QUE SEA MÁS AD-HOC AL CASO
?>
    <!--<div class="medium-container">
        <div class="w-100p">
            <a href="?<?=$bedge_cadena?>" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: -7px;">« Volver al menú</a>
            <h1 style="font-family: Titillium-Bold;">Ir a la Posición<!-- en la cadena de cumplimiento--><!--...</h1><br>
            <h3 class="marg-0" style="font-family: Titillium-Bold;">4. Cumplimiento del Servicio (Entrega de la carga)</h3>
            <div class="grid-x" style="font-size: 1.78em; opacity: .95;">
                <div class="large-4 medium-6 small-12" style="padding: 9px;">
                    <a href="board/?ch=2&f=repartidor&<?=$bedge_cadena?>">
                        <div class="card white-font mix5-bg w-100p marg-0 center" style="border-radius: 15px;">
                            <center><img src="<?=$assetsLink?>images/biking.svg" style="display: block; height: 60px;"></center>
                            Repartidor
                        </div>
                    </a>
                </div>
            </div>

            <br><h3 class="marg-0" style="font-family: Titillium-Bold;">3. Tránsito de la carga desde origen a destino</h3>
            <div class="grid-x" style="font-size: 1.78em; opacity: .95;">
                <div class="large-4 medium-6 small-12" style="padding: 9px;">
                    <!--Centro de Clasificación / Distribución--><!--
                    <a href="board/?ch=2&f=hub&<?=$bedge_cadena?>">
                        <div class="card white-font mix5-bg w-100p marg-0 center" style="border-radius: 15px;">
                            <center><img src="<?=$assetsLink?>images/random.svg" style="display: block; height: 60px;"></center>
                            Centro de Tránsito
                        </div>
                    </a>
                </div>
                <div class="large-4 medium-6 small-12" style="padding: 9px;">
                    <a href="board/?ch=2&f=transportista&<?=$bedge_cadena?>">
                        <div class="card white-font mix5-bg w-100p marg-0 center" style="border-radius: 15px;">
                            <center><img src="<?=$assetsLink?>images/shipping-fast.svg" style="display: block; height: 60px;"></center>
                            Transportista / Camionero
                        </div>
                    </a>
                </div>
            </div>

            <br><h3 class="marg-0" style="font-family: Titillium-Bold;">2. Ingreso de cargas a la red de transporte</h3>
            <div class="grid-x" style="font-size: 1.78em; opacity: .95;">
                <div class="large-4 medium-6 small-12" style="padding: 9px;">
                    <a href="board/?ch=2&f=pickup&<?=$bedge_cadena?>">
                        <div class="card white-font mix5-bg w-100p marg-0 center" style="border-radius: 15px;">
                            <center><img src="<?=$assetsLink?>images/people-carry.svg" style="display: block; height: 60px;"></center>
                            Recolección de Envíos
                        </div>
                    </a>
                </div>
            </div>

            <br><h3 class="marg-0" style="font-family: Titillium-Bold;">1. Recepción de Ordenes de Transporte</h3>
            <div class="grid-x" style="font-size: 1.78em; opacity: .95;">
                <div class="large-4 medium-6 small-12" style="padding: 9px;">
                    <!--Envíos Pendientes de Aprobación--><!--
                    <a href="board/?ch=2&f=approval&<?=$bedge_cadena?>">
                        <div class="card white-font mix5-bg w-100p marg-0 center" style="border-radius: 15px;">
                            <center><img src="<?=$assetsLink?>images/handshake-white.svg" style="display: block; height: 60px;"></center>
                            Aprobación de Envíos
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>--><?php
} else { ?>
    <div class="medium-container centr-centro-pag" style="height: 70vh;">
        <div class="w-100p">
            <a href="../?<?=$bedge_cadena?>" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: -7px;">« Volver atrás</a>
            <h1 style="font-family: Titillium-Bold;">Gestionar...</h1>
            <div class="grid-x" style="font-size: 1.78em; opacity: .95;">
                <div class="medium-6 small-12" style="padding: 9px;">
                    <a href="board/?ch=1&<?=$bedge_cadena?>">
                        <div class="card white-font mix7-bg w-100p marg-0 center" style="font-family: Titillium-Bold; border-radius: 16px;">
                            <center><img src="<?=$assetsLink?>images/handshake-white.svg" style="display: block; height: 60px;"></center>
                            Pedidos (Ventas)
                        </div>
                    </a>
                </div>
                <div class="medium-6 small-12" style="padding: 9px;">
                    <a href="?channel=2&<?=$bedge_cadena?>">
                        <div class="card white-font mix7-bg w-100p marg-0 center" style="font-family: Titillium-Bold; border-radius: 16px;">
                            <center><img src="<?=$assetsLink?>images/shipping-fast.svg" style="display: block; height: 60px;"></center>
                            Envíos
                        </div>
                    </a>
                </div>
            </div>
            <h4 class="center-align cursiva">(Aquí solo aparecerán los pedidos y envíos ACTIVOS y PAGADOS)</h4>
        </div>
    </div><?php
} ?>
<!-- FIN DEL CUERPO -->
</div></div></body>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>