<?php
$here = "network"; $var = "net-sv"; $js[1] = "sorttable"; $deleteHubContainer=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

if (empty($bus)){ $bus=null; } if (empty($bridge)){ $bridge=null; }
$me = accId_BP($bus, $bridge);

if ($mode == "business"){ $link2new="add/?".$bedge_cadena; } else{ $link2new="../new.php?op=productos&".$bedge_cadena; }
$link2new="../new.php?op=productos&".$bedge_cadena;
?>
<!-- CUERPO -->
<div class="medium-container">
    <a href="../?<?=$bedge_cadena?>" class="bold-hover white-font wf-hover back-a-btn" style="margin-bottom: 3px;">« Volver al menú</a>

    <div class="grid-x">
        <div class="large-9 small-7"><h1 class="marg-0" style="line-height: 1.05em; font-family: Titillium-Light;">Mis Productos y Servicios</h1></div>
        <div class="large-3 small-5 centr-centro-pag" style="justify-content: flex-end;"><a href="<?=$link2new?>" class="button secondary bold-hover marg-0 w-100p" style="font-size: 1.49em; padding: 8px 25px; border-radius: 30px; font-family: Titillium-Bold;">AGREGAR &nbsp;<img src="<?=$assetsLink?>images/plus-dark.svg" style="height: 18px; margin-top: -4px;"></a></div>
    </div><hr style="margin-bottom: 16px; margin-top: 5px;"><?php

    $getInv=mysqli_query($alienBD, "SELECT DISTINCT pid FROM pr_inventory WHERE acc_owner='$me' ORDER BY inventor_id DESC");
    $getSv=mysqli_query($alienBD, "SELECT DISTINCT categoria FROM sv_plantillas WHERE seller_id='$me' ORDER BY t_id DESC");

    if (@mysqli_num_rows($getInv) > 0 OR @mysqli_num_rows($getSv) > 0){ ?>
        <!--<form action="?filters=get" method="post">
            <div class="grid-x grid-padding-x desktop-only" style="margin-bottom: 20px;">
                <div class="large-2 small-12 cell centr-centro-pag bold" style="justify-content: flex-start; font-size: 1.19em;">Buscar ítem:</div>
                <div class="large-4 small-12">
                    <input class="marg-0" style="border-radius: 30px;" type="text" name="termino" placeholder="Ej.: Reloj Despertador Acme">
                </div>
                <div class="large-2 small-12 cell centr-centro-pag bold" style="justify-content: flex-start; font-size: 1.19em;">Filtrar por:</div>
                <div class="large-2 small-12">
                    <select name="estado" class="marg-0" style="border-radius: 30px;" required disabled>
                        <option value="1">---</option>
                        <option value="1">Disponible</option>
                        <option value="0">En revisión</option>
                        <option value="-1">Restringido</option>
                        <option value="-2">No disponible</option>
                    </select>
                </div>
                <div class="large-2 small-12 cell">
                    <div class="mobile-only"><br></div>
                    <button onclick="" class="button secondary bold-hover w-100p marg-0" style="border-radius: 30px;">Filtrar</button>
                </div>
            </div>
            <div class="acordeon change-Scrolldown mobile-only w-100p" style="margin-bottom:20px;margin-top:-16px;">
                <input type="checkbox" name="f-acordeons" id="panelF">
                <label for="panelF" class="acordeon-titulo center marg-0">
                    Filtrar&nbsp;<img src="<?=$assetsLink?>images/filter.svg" style="height: 19px; margin-top: -5px;">
                </label>
                <div class="acordeon-content marg-0">
                    <div class="grid-x grid-padding-x" style="margin-top: 10px;">
                        <div class="large-2 small-12 cell centr-centro-pag bold" style="justify-content: flex-start; font-size: 1.19em;">Buscar ítem:</div>
                        <div class="large-4 small-12 centr-centro-pag">
                            <input class="marg-0 displayBlock" style="border-radius: 30px;" type="text" name="termino" placeholder="Ej.: Reloj Despertador Acme">
                        </div>
                        <div class="large-2 small-12 cell centr-centro-pag bold" style="justify-content: flex-start; font-size: 1.19em;">Filtrar por:</div>
                        <div class="large-2 small-12 centr-centro-pag">
                            <select name="estado" class="marg-0" style="border-radius: 30px;" required disabled>
                            <option value="1">---</option>
                            <option value="1">Disponible</option>
                            <option value="0">En revisión</option>
                            <option value="-1">Restringido</option>
                            <option value="-2">No disponible</option>
                            </select>
                        </div>
                        <div class="large-2 small-12 cell centr-centro-pag">
                            <button onclick="" class="button secondary bold-hover w-100p marg-0" style="border-radius: 30px; margin-top: 5px !important;">Filtrar</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>--><?php
        $estado[-2]='No disponible'; $estado[-1]='Restringido';
        $estado[0]='En revisión'; $estado[1]='Disponible';

        if (@mysqli_num_rows($getInv) > 0){ echo'
            <div style="padding: 1%;background: #00008b7d;border-radius: 10px;padding-top: .3%; margin-top: 29px !important; box-shadow: 0 0 18px 3px #8fb1d9a8;">
                <h3 style="font-family: Titillium-Bold;"><img src="'.$assetsLink.'images/box.svg" style="height: 32px;margin-top: -4px;">&nbsp; Mis Productos</h3>
                <table class="sortable table-bordered striped">
                    <thead>
                        <tr>
                            <th>Imágen</th>
                            <th>Ítem</th>
                            <th class="desktop-only">Estado</th>
                            <th class="desktop-only">Acción</th>
                        </tr>
                    </thead>
                    <tbody>';

                    //consultar info de todos los productos en una sola consulta para ahorrar recursos
                    $prArr=array(); $coma=null; $cc=0; $prIN=null;
                    while ($inv=mysqli_fetch_assoc($getInv)){
                        $thisPr=$inv['pid']; ++$cc; if ($cc > 1){  $coma=", "; } else{ $coma=null; }
                        $prIN.=$coma.$thisPr;
                    } mysqli_data_seek($getInv, 0);

                    if (!empty($prIN)){
                        $sun=mysqli_query($alienBD, "SELECT prid, nombre, images, estado, owner FROM productos WHERE prid IN ($prIN)");
                        while ($moon = mysqli_fetch_assoc($sun)){ $prArr[$moon['prid']]=$moon; }
                    }

                    while ($inv=mysqli_fetch_assoc($getInv)){
                        $thisPr=$inv['pid']; $c=mysqli_query($alienBD, "SELECT inventor_id FROM pr_inventory WHERE acc_owner='$me' AND pid='$thisPr'"); //para saber cuántas ofertas tiene
                        $ofertas=mysqli_num_rows($c); if ($ofertas==null){ $ofertas=0; }
                        if ($ofertas > 1){ $s="s"; } else{ $s=null; }
                        $pr=$prArr[$thisPr];

                        $p3Link='../productos/p3/?actMode='.base64_encode("update").'&process='.base64_encode("update").'&rid='.encode($thisPr).'&'.$bedge_cadena; echo'
                        <tr>
                            <td sorttable_customkey="0" style="background: url('.pr1stImgLoc($pr['images']).'); background-repeat: no-repeat; background-position: center; background-size: cover;"></td>
                            <td sorttable_customkey="'.mb_strtoupper($pr['nombre']).'" class="mob-dblock">
                                <h4 class="marg-0"><a href="/search/holder/producto/?me='.encode($thisPr).'" target="_blank" class="white-font wf-hover" style="font-family: Titillium-Regular;">'.$pr['nombre'].'</a></h4>
                                <h5 style="margin-top: -3px; margin-bottom: 3px;"><a href="'.$p3Link.'" target="_blank" class="white-font wf-hover">'.$ofertas.' oferta'.$s.'</a></h5>
                            </td>';
                            if ($pr['owner'] == $me){
                                $btnKey=2; $editorBtn='<a href="../productos/p2/?actMode='.base64_encode("update").'&it_id='.encode($thisPr).'&'.$bedge_cadena.'" style="font-size: 0.96em; border-radius: 30px; border: 1px solid #fefaff; padding: 6px 0;" class="button primary white-font w-80p bold-hover marg-0">
                                        <img src="'.$assetsLink.'images/pen.svg" style="height: 13px; margin-top: -4px;"> &nbsp;EDITAR
                                    </a>';
                                $mobile="mob-sp-disponibilidad2";
                            } else{ $mobile="mob-sp-disponibilidad"; $btnKey=0; $editorBtn=null; } echo'
                            <td sorttable_customkey="'.$pr['estado'].'" class="center '.$mobile.'">'.$estado[$pr['estado']].'
                            </td>
                            <td sorttable_customkey="'.$btnKey.'" class="mob-sp-btn">
                                <center>'.$editorBtn.'<a href="'.$p3Link.'" style="font-size: 0.96em; border-radius: 30px; border: 1px solid #fefaff; padding: 6px 0;" class="button primary white-font w-80p bold-hover marg-0">
                                        <img src="'.$assetsLink.'images/tags.svg" style="height: 13px; margin-top: -4px;"> &nbsp;MIS OFERTAS
                                    </a></center>
                            </td>
                        </tr>'; $editorBtn=null; $btnKey=0;
                    } echo'
                    </tbody>
                </table>
            </div>'; $imHere=true;
        }

        if (@mysqli_num_rows($getSv) > 0){ $margSUP=@$imHere ? 44 : 29; /*if(isset($imHere)){ echo'<hr>'; }*/ echo'
            <div style="padding: 1%;background: #00008b7d;border-radius: 10px;padding-top: .3%; margin-top: '.$margSUP.'px !important; box-shadow: 0 0 18px 3px #8fb1d9a8;">
                <h3 style="font-family: Titillium-Bold;/* margin-top: 29px;*/"><img src="'.$assetsLink.'images/concierge-bell.svg" style="height: 33px;margin-top: -4px;">&nbsp; Mis Servicios</h3>
                <table class="sortable table-bordered striped">
                    <thead>
                        <tr>
                            <th>Imágen</th>
                            <th>Ítem</th>
                            <th class="desktop-only">Estado</th>
                            <th class="desktop-only">Acción</th>
                        </tr>
                    </thead>
                    <tbody>';

                    //consultar cats de un tirón para ahorro
                    $catArr=array(); $coma=null; $cc=0; $catIN=null;
                    while ($stock=mysqli_fetch_assoc($getSv)){
                        $cid=$stock['categoria']; ++$cc; if ($cc > 1){  $coma=", "; } else{ $coma=null; }
                        $catIN.=$coma.$cid;
                    } mysqli_data_seek($getSv, 0);

                    if (!empty($catIN)){
                        $sun=mysqli_query($alienBD, "SELECT cid, etiqueta, imagen, estado FROM categorias WHERE cid IN ($catIN)");
                        while ($moon = mysqli_fetch_assoc($sun)){ $catArr[$moon['cid']]=$moon; }
                    }

                    while ($stock=mysqli_fetch_assoc($getSv)){
                        $cid=$stock['categoria']; $c=mysqli_query($alienBD, "SELECT t_id FROM sv_plantillas WHERE categoria='$cid' AND seller_id='$me'"); //para saber cuántas ofertas tiene
                        $ofertas=mysqli_num_rows($c); if ($ofertas==null){ $ofertas=0; }
                        if ($ofertas > 1){ $s="s"; } else{ $s=null; }
                        $cat = $catArr[$cid];

                        $p3Link='../servicios/p3/?actMode='.base64_encode("update").'&ret=none&cat='.encode($cid).'&'.$bedge_cadena; echo'
                        <tr>
                            <td sorttable_customkey="0" style="background: url('.catImageLocation($cat['imagen']).'); background-repeat: no-repeat; background-position: center; background-size: cover;"></td>
                            <td sorttable_customkey="'.mb_strtoupper($cat['etiqueta']).'" class="mob-dblock">
                                <h4 class="marg-0"><a href="/search/holder/servicio/?sc='.encode($cid).'" target="_blank" class="white-font wf-hover" style="font-family: Titillium-Regular;">'.mb_strtoupper($cat['etiqueta']).'</a></h4>
                                <h5 style="margin-top: -3px; margin-bottom: 3px;"><a href="'.$p3Link.'" target="_blank" class="white-font wf-hover">'.$ofertas.' oferta'.$s.'</a></h5>
                            </td>
                            <td sorttable_customkey="0" class="center mob-sp-disponibilidad">'.$estado[$cat['estado']].'</td>
                            <td sorttable_customkey="0" class="mob-sp-btn">
                                <center><a href="'.$p3Link.'" target="blank_" style="font-size: 0.96em; border-radius: 30px; border: 1px solid #fefaff; padding: 6px 0;" class="button primary white-font w7f-hover w-80p bold-hover marg-0">
                                        <img src="'.$assetsLink.'images/tags.svg" style="height: 13px; margin-top: -4px;"> &nbsp;MIS OFERTAS
                                </a></center>
                            </td>
                        </tr>';
                    } echo'
                    </tbody>
                </table>
            </div>';
        }
    } else{
        echo '<br><center><h3>Aún no ofreces productos ni servicios en Walk Technology 😭</h3><br></center>';
    }
?></div>
<!-- FIN DEL CUERPO -->
</div> </div> </body>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>