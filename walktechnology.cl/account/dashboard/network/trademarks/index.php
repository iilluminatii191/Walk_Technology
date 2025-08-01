<?php
$here = "network"; $var = "net-marcas"; $js[1] = "sorttable"; $deleteHubContainer=true; $notExtract=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php'; ?>

<!-- CUERPO -->
<div class="medium-container">
    <div class="grid-x">
        <div class="large-8 small-7">
            <a href="../?<?=$bedge_cadena?>" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: 0px;">« Volver al menú</a>
            <h2 style="font-family: Titillium-Bold; line-height: 1.05em;">Mis Marcas</h2>
        </div>
        <div class="large-4 small-5 centr-centro-pag" style="justify-content: flex-end;">
            <a href="alt/?<?=$bedge_cadena?>" class="button secondary searcherbtns-formato w-100p marg-0 bold-hover" style="border-radius: 30px; font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/plus-dark.svg" style="height: 23px; margin-top: -4px;">&nbsp; Registrar Marca</a>
        </div>
    </div><!--<hr style="margin-bottom: 16px; margin-top: 5px;">--><?php

    $getInv=mysqli_query($alienBD, "SELECT marcid, marca, img, estado FROM pr_marcas WHERE owner='$account'");

    if (@mysqli_num_rows($getInv) > 0){ echo'
        <table class="sortable table-bordered striped" style="margin-top: 17px; opacity: .9;">
            <thead>
                <tr>
                    <th>Logo</th>
                    <th>Marca</th>
                    <th class="desktop-only">---</th>
                </tr>
            </thead>
            <tbody>';
            while ($mcInfo=mysqli_fetch_assoc($getInv)){
                if (empty($mcInfo['img'])){ $mcInfo['img']=$errImg_link; } else{
                    $mcInfo['img']=$marcaImg_dir.$mcInfo['img'];
                } echo'

                <tr style="height: 77px;">
                    <td sorttable_customkey="0" style="background: url('.$mcInfo['img'].'); background-repeat: no-repeat; background-position: center; background-size: cover;"></td>
                    <td sorttable_customkey="'.mb_strtoupper($mcInfo['marca']).'" class="center mob-dblock">
                        <h4 class="marg-0">'.$mcInfo['marca'].'</h4>
                    </td>';
                    if ($mcInfo['estado'] != 1){ echo '
                        <td sorttable_customkey="0" class="mob-dblock">
                            <center><b>Contáctanos</b></center>';
                    } else{ echo'
                        <td sorttable_customkey="1" class="mob-dblock">
                            <a href="alt/?m='.encode($mcInfo['marcid']).'&'.$bedge_cadena.'" style="font-size: 0.96em; border-radius: 30px; border: 1px solid #fefaff; padding: 6px 0;" class="button primary white-font w-100p bold-hover marg-0">
                                <img src="'.$assetsLink.'images/pen.svg" style="height: 13px; margin-top: -4px;"> &nbsp;EDITAR
                            </a>';
                    } echo'
                        </td>
                </tr>';
            } echo'
            </tbody>
        </table>';
    } else{
        echo '<br><center><h3>Aún no tienes tus marcas en Walk...</h3></center><br>
        <center class="h3" style="font-family: Titillium-Bold;">¡VAMOS A AGREGARLAS 🤩!</center><br>';
    }
?></div>
<!-- FIN DEL CUERPO -->
</div> </div> </body>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>