<?php
$here = "info"; $var = "address"; $js[1] = "sorttable"; $deleteHubContainer=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';
if($mode=="business"){ $title="Sucursales y Direcciones"; } else{ $title="Mis Direcciones"; }
?><!-- CUERPO -->
<div class="medium-container">
    <a href="../network/?<?=$bedge_cadena?>" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: -3px;">« Volver al menú</a>

    <div class="grid-x">
        <div class="large-8 small-12">
            <h2 style="font-family: Titillium-Bold;"><?=$title?></h2>
        </div>
        <div class="large-4 small-12 centr-centro-pag">
            <a href="alt/?<?=$bedge_cadena?>" class="button secondary searcherbtns-formato w-100p marg-0 bold-hover" style="border-radius: 30px; font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/plus-dark.svg" style="height: 23px; margin-top: -4px;">&nbsp; Agregar Nueva Dirección</a>
        </div>
    </div><?php
    $thisAccid = accId_BP($bus, $bridge); $tipos = tipoAdr($mode);
    $get = mysqli_query($accBD, "SELECT adr_id, nick, direccion, zona, tipo, estado FROM acc_address WHERE account='$thisAccid'");

    if (!mysqli_num_rows($get)){
        echo '<br><center><h3><b>No tienes direcciones registradas aún 🙁</b></h3></center>';
    } else{ ?>
    <div class="table-container" id="flip-scroll">
        <table class="sortable table-bordered striped">
            <thead>
                <tr>
                    <th style="opacity: 0;">-</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody><?php
                while ($data = mysqli_fetch_assoc($get)){
                    if(!isset($zonas[$data['zona']])){ $zonas[$data['zona']]=getZoneNameById($data['zona']); }
                    echo'<tr>
                        <td>'.$data['nick'].'</td>
                        <td>'.$data['direccion'].'</td>
                        <td>'.$zonas[$data['zona']].'</td>
                        <td>'.$tipos[$data['tipo']].'</td>
                        <td>'.$estados[$data['estado']].'</td>
                        <td><a href="alt/?rid='.encode($data['adr_id']).'&'.$bedge_cadena.'" class="white-font bold wf-hover">Editar</a></td>
                    </tr>';
                }
            ?></tbody>
        </table>
    </div><?php } ?>
</div>
<!-- FIN DEL CUERPO -->
</div> </div> </body>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>