<?php
$here = "network"; $var = "op-result";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

if (!isset($r)){ $r = null; echo "Error interno"; } else{ $r=base64_decode($r); }
//if (checkAcc4Draft($_GET['tmp'], $_GET['bus'], $_GET['bridge']) == false){ echo "banana"; }
if (isset($_GET['tmp']) && checkAcc4Draft($_GET['tmp'], @$_GET['bus'], @$_GET['bridge']) == true){ //draft

    $draft = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($tmp)));
    $drInfo = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT item_type, estado FROM drafts WHERE draft_id='$draft'"));
    if ($drInfo['item_type'] == 1){
        $backTo = "productos y servicios"; $thing = "Producto"; $comp="el " . $thing;
        $link = "/account/dashboard/network/ps-listing/?".$bedge_cadena;
    } elseif ($drInfo['item_type'] == 2){
        $backTo = "productos y servicios"; $thing = "Servicio"; $comp="el " . $thing;
        $link = "/account/dashboard/network/ps-listing/?".$bedge_cadena;
    } elseif ($drInfo['item_type'] == 3){
        $backTo = "ofertas laborales"; $thing = "Oferta de Trabajo"; $comp="la " . $thing;
        $link = "/account/dashboard/network/trabajos/ofertas/?".$bedge_cadena;
    } elseif ($drInfo['item_type'] == 4){
        $backTo = "productos y servicios"; $thing = "Producto a Medida"; $comp="el " . $thing;
        $link = "/account/dashboard/network/ps-listing/?".$bedge_cadena;
    }

    //$thisAccId = accId_BP($bus, $bridge);
    mysqli_query($alienBD, "UPDATE drafts SET estado='2', fecha_finalizacion='$fecha_actual' WHERE draft_id='$draft'"); // AND acc_owner='$thisAccId'

    #UI
        echo'<div class="medium-container"><a href="'.$link.'" class="bold-hover white-font wf-hover back-a-btn">«  Volver a mis '.$backTo.'</a>
                <div class="grid-x grid-padding-x">';
            if ($r == "successPost" OR $drInfo['estado'] == 2){ //listo
                echo'<div class="large-3 small-12"><img src="'.$assetsLink.'images/check-circle.svg" alt="¡Listo!" style="width: 100%;"></div>
                <div class="large-9 small-12 cell">
                    <h4 style="font-family: Titillium-Bold;">¡Listo!, hemos publicado exitosamente tu '.$thing.'</h4>
                    <h5>Lo revisaremos manualmente y te notificaremos por correo electrónico acerca el estado de la publicación 😉.</h5><br>';
                   #<h5 class="cursiva bold">OPCIONALMENTE, puedes promocionar la publicación para llegar a más personas:</h5>
                   #<center>
                   #    <a href="/transac-flow/payment-zone/" class="button secondary w-100p" style="font-size: 1.23em; display: inline-block;">
                   #        <span class="bold" style="font-size: 1.23em;">$1.500 pesos</span><br>
                   #        <em>Aparecer en los primeros resultados por 1 semana</em>
                   #    </a>
                   #    <a href="/transac-flow/payment-zone/" class="button secondary w-100p" style="font-size: 1.23em; display: inline-block;">
                   #        <span class="bold" style="font-size: 1.23em;">$3.000 pesos</span><br>
                   #        <em>Aparecer en la página principal (3 días)</em>
                   #    </a>
                   #    <a href="/transac-flow/payment-zone/" class="button secondary w-100p" style="font-size: 1.23em; display: inline-block;">
                   #        <span class="bold" style="font-size: 1.23em;">$5.500 pesos</span><br>
                   #        <em>Aparecer en nuestro próximo newsletter (1 vez).</em>
                   #    </a>
                   #</center>
                echo'</div>';
            } elseif ($r == "error" OR $drInfo['estado'] == -1){ //error
                echo'<div class="large-3 small-12"><img src="'.$assetsLink.'images/times-circle-white.svg" alt="¡Listo!" style="width: 100%;"></div>
                <div class="large-9 small-12 cell">
                    <h4 style="font-family: Titillium-Bold;">Oh oh, no hemos podido publicar correctamente '.$comp.'</h4>
                    <h5>Puedes intentar nuevamente oprimiendo el siguiente botón; si el error persiste, por favor intenta nuevamente más tarde o <a href="/contacto/" class="white-font bold-hover cursiva">comunícate con nosotros</a>.</h5><br>
                    <a onclick="history.back(-1)" class="button secondary" style="font-size: 1.23em; display: inline-block;">Volver e Intentarlo Nuevamente</a>
                </div>';
            } else{
                echo "Ha ocurrido un error interno 😥.";
                echo'<script type="text/javascript">window.location="'.$error_link.'";</script>';
            }
        echo'</div></div>';
}

echo '</div> </div> </body>';
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>