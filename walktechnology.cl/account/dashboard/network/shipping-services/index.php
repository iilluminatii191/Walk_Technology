<?php
$here = "network"; $var = "net-shipping-sv"; $js[1] = "sorttable";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php'; $bus=null; $bridge=null;

if(!empty($bus)){ $bus=$_GET['bus']; } if(!empty($bridge)){ $bridge=$_GET['bridge']; }
$acid=accId_BP($bus, $bridge);
?>
<!-- CUERPO -->
<div class="medium-container">
    <div class="grid-x">
        <div class="large-8 small-12">
            <h2 style="font-family: Titillium-Bold">Mis Servicios de Tranporte</h2>
        </div>
        <div class="large-4 small-12 centr-centro-pag">
            <a href="alt/?<?=$bedge_cadena?>" class="button secondary searcherbtns-formato w-100p marg-0 bold-hover" style="border-radius: 30px; letter-spacing: .01em;"><img src="<?=$assetsLink?>images/plus-dark.svg" style="height: 16px; margin-top: -4px;"> Agregar Servicio</a>
        </div>
    </div>
    <hr class="marg-0 mob-marg-top-10px" style="margin-bottom: 15px !important; border-color: #fefaff;"><?php

    $query=mysqli_query($alienBD,"SELECT sird, nname, estado FROM shipping_services WHERE acc_owner='$acid'");
    if (mysqli_num_rows($query)){ echo'
        <table class="sortable table-bordered striped">
            <thead>
                <tr>
                    <th>Nombre del Servicio</th>
                    <th>Estado</th>
                    <th class="desktop-only">-</th>
                </tr>
            </thead>
            <tbody>';
        while ($result = mysqli_fetch_assoc($query)){
            if ($result['estado']==1){ $est="Activo"; } elseif ($result['estado']==2){ $est="Deshabilitado"; }
            echo'<tr>
                    <td sorttable_customkey="Khebab Delivery" class="h5">'.$result['nname'].'</td>
                    <td sorttable_customkey="1" class="mob-dblock marg-0 h5 center">'.$est.'</td>
                    <td sorttable_customkey="0" class="mob-sp-btn-full">
                        <center><a href="alt/?rid='.encode($result['sird']).'&'.$bedge_cadena.'" style="font-size: 0.96em; border-radius: 30px; border: 1px solid #fefaff; padding: 6px 0;" class="button primary white-font w7f-hover w-80p mob-w-100p bold-hover marg-0">
                            <img src="'.$assetsLink.'images/pen.svg" style="height: 13px; margin-top: -4px;"> &nbsp;EDITAR
                        </a></center>
                    </td>
                </tr>';
        } echo'
            </tbody>
        </table>';
    } else{
        echo'<center><h4 style="line-height: 32px;">Aún no ofreces servicios de transporte 🤫...<br><b>Recuerda que no es necesario que agregues uno, tus clientes podrán elegir Walk Shipping al finalizar su compra.</b></h4></center>';
    }

?></div>
<!-- FIN DEL CUERPO -->
</div> </div> </body>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>