<?php
$here = "network"; $var = "net-wk-ofertas"; $trabajos=true; $js[1] = "sorttable"; $deleteHubContainer=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php'; ?>

<!-- CUERPO -->
<div class="medium-container">
    <a href="../../?<?=$bedge_cadena?>" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: -3px;">« Volver al menú</a>
    <div class="grid-x">
        <div class="large-8 small-12"><h1 class="marg-0" style="font-family: Titillium-Bold;">Mis Ofertas Laborales</h1></div>
        <div class="large-4 small-12 centr-centro-pag right-align" style="justify-content: flex-end !important;">
            <a href="/account/dashboard/network/new.php?op=trabajos&<?=$bedge_cadena?>" class="button secondary w-100p thisIs-Animation" style="font-size: 1.49em;padding: 10px 25px;margin-top: 6px;margin-bottom: 0;border-radius: 30px;font-family: Titillium-Bold;border: solid 3px royalblue;"><img src="<?=$assetsLink?>images/plus-dark.svg" style="height: 18px; margin-top: -4px;">&nbsp; PUBLICAR OFERTA</a>
        </div>
    </div><br>

    <table class="sortable table-bordered striped" id="tb2kill">
        <thead>
            <tr>
                <th>Cargo</th>
                <!--<th class="desktop-only">Jornada</th>-->
                <th class="desktop-only">Estado</th>
                <th class="desktop-only">Publicado el</th>
                <th class="desktop-only">---</th>
            </tr>
        </thead>
        <tbody><?php
            $estados[-2]="Anulada"; $estados[-1]="Rechazada"; $estados[0]="En Revisión";
            $estados[1]="Disponible"; $estados[2]="Completado"; $estados[3]="Completado"; //el 3 es cuando le ponen manualmente que está completado
            $g=mysqli_query($alienBD, "SELECT tid, cargo, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato, estado, fecha_pub, postulantes FROM trabajos WHERE empleador='$account' ORDER BY tid DESC");
            $c=0; while ($work=mysqli_fetch_assoc($g)){ $c++;
                $postulantes=json_decode($work['postulantes'], true, 512, JSON_BIGINT_AS_STRING);
                if (empty($postulantes)){ $postulantes=array(); }
                $cantPostulantes=count($postulantes); echo'

                <tr>
                    <td sorttable_customkey="'.mb_strtoupper($work['cargo']).'" class="mob-dblock">
                        <h4 class="marg-0" style="font-family: Titillium-Bold;"><a href="'.$workPubLink.encode($work['tid']).'" target="_blank" class="white-font wf-hover">'.$work['cargo'].'</a></h4>
                        <h5 style="margin-top: -3px; margin-bottom: 3px;">'.$cantPostulantes.' Postulantes</h5>
                    </td>
                    <!--<td class="center desktop-only">'.job($work, "tipoContrato").'</td>-->
                    <td sorttable_customkey="'.$work['estado'].'" class="center desktop-only">'.$estados[$work['estado']].'</td>
                    <td sorttable_customkey="0" class="center desktop-only">'.date("d-m-Y", strtotime($work['fecha_pub'])).'</td>
                    <td sorttable_customkey="0" class="mob-sp-btn mob-w-100p">
                        <center>
                            <a href="p3/?actMode='.base64_encode("update").'&rid='.encode($work['tid']).'" style="font-size: 0.96em; border-radius: 30px; border: 1px solid #fefaff; padding: 6px 0;" class="button primary white-font w-80p bold-hover marg-0">
                                <img src="'.$assetsLink.'images/pen.svg" style="height: 13px; margin-top: -4px;"> &nbsp;EDITAR
                            </a>

                            <a href="p3/?actMode='.base64_encode("update").'&rid='.encode($work['tid']).'" style="font-size: 0.96em; border-radius: 30px; border: 1px solid #fefaff; padding: 6px 0;" class="button primary white-font w7f-hover w-80p bold-hover marg-0">
                                    <img src="'.$assetsLink.'images/users.svg" style="height: 13px; margin-top: -4px;"> &nbsp;VER POSTULANTES
                            </a>
                        </center>
                    </td>
                </tr>';
            }
        ?></tbody>
    </table><?php
    if ($c == 0){ echo '<br><center><h3>Aún no publicas ofertas de trabajo</h3><br></center>
    <script> document.getElementById("tb2kill").innerHTML=""; document.getElementById("tb2kill").removeAttribute("class", ""); </script>'; }
    ?><div class="grid-x grid-padding-x invisible">
        <div class="large-6 small-12 cell">
            <div class="card shadow mix14-bg white-font">
                <h4 class="marg-0 bold">Gerente de Finanzas</h4>
                <h5 class="marg-0">En: <span class="bold">Administración &#x25aa; Contabilidad</span></h5><br>
                
                <div class="bold" style="font-size: 1.19em;">
                    <img src="<?=$assetsLink?>images/file-contract.svg" class="compact-fa">&nbsp;
                    Full-Time<br>

                    <img src="<?=$assetsLink?>images/money-bill-wave-white.svg" class="compact-fa">&nbsp;
                    $22.361.124 al mes<br>

                    <img src="<?=$assetsLink?>images/circle.svg" class="compact-fa">&nbsp;
                    Disponible<br>
                    
                    <img src="<?=$assetsLink?>images/chart-bar.svg" class="compact-fa">&nbsp;
                    7 postulantes<br>
                </div>
                
                <br><a href="p3/?actMode=update&rid=1" style="font-size: 1.10em;" class="button secondary w-100p bold-hover marg-0">ADMINISTRAR PUBLICACIÓN</a>
            </div>
        </div>
    </div>
</div>
<!-- FIN DEL CUERPO -->
</div></div></body>

<div class="modal" id="successAdd">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; overflow: auto; height: 100%;">
        <h2>¡Listo!</h2>
        <h5>Hemos publicado exitosamente tu oferta laboral; ésta pasará por un proceso de revisión de entre 24 a 48 horas antes de ser publicada definitivamente. Si no deseas esperar tanto, ¡por solo $500 estará publicada en menos de 8 horas!.</h5>
        
        <br><a href="#" class="button secondary bold marg-0" style="font-size: 1.14em; padding: 9px 13px;">Ok</a>
        <a href="/transac-flow/payment-zone/" class="button secondary bold marg-0" style="font-size: 1.14em; padding: 9px 13px;">Acelerar Por $500</a>
    </div>
</div>


<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>