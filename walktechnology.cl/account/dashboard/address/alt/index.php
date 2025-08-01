<?php
$here = "info"; $var = "address"; $deleteHubContainer=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

$btn = "Guardar"; $acid = accId_BP ($bus, $bridge); $ok=false; $btn="Guardar";
if (!empty($_POST)) {
    if (!empty($estado) && !empty($tipo) && !empty($address)){ //es nuevo registro
        $preferences=array(); $newHorario=array();

        $c=0; if (isset($_POST['horario']) && !empty($_POST['horario'])){
            foreach ($_POST['horario'] as $key => $array){ $c++; $newHorario[$c] = $array; }
        } if (isset($_POST['oldHorario']) && !empty($_POST['oldHorario'])){
            foreach ($_POST['oldHorario'] as $key => $array){ $c++; $newHorario[$c] = $array; }
        }

        if (isset($mainCf[0])){
            $preferences[0]['cvc'] = $_POST['cvc'];
            if ($preferences[0]['cvc'] == 2){
                $c=0; foreach ($_POST['cvd'] as $key => $value){
                    $preferences[0]['cvd'][$c] = decode($value);
                    $c++;
                }
            } else{ $preferences[0]['cvd']=null; }
            $preferences[0]['psBst'] = moneyFormat($_POST['psBst'], 0);
        }
        if (isset($mainCf[1])){
            $preferences[1]['pTime'][0] = $_POST['pTime'][0];
            $preferences[1]['pTime'][1] = $_POST['pTime'][1];
        }
        if (isset($mainCf[2])){
            $preferences[2]['pickupAv'] = $_POST['pickupAv'];
            $preferences[2]['note'] = $_POST['note'];
        }

        $nick = $nname; $direccion = $address; $email = $mailSuc; $tel = $fono; $cod_postal = $cp;
        $nname = mysqli_real_escape_string($accBD, htmlspecialchars(trim($nname)));
        $cp = mysqli_real_escape_string($accBD, htmlspecialchars(trim($cp)));
        $destinatario = mysqli_real_escape_string($accBD, htmlspecialchars(trim($destinatario)));
        $address = mysqli_real_escape_string($accBD, htmlspecialchars(trim($address)));
        $zona = mysqli_real_escape_string($accBD, htmlspecialchars(trim($_POST['zona'])));
        $tipo = mysqli_real_escape_string($accBD, htmlspecialchars($tipo));
        $estado = mysqli_real_escape_string($accBD, htmlspecialchars($estado));
        $fono = mysqli_real_escape_string($accBD, htmlspecialchars(trim($fono)));
        $mailSuc = mysqli_real_escape_string($accBD, htmlspecialchars(trim($mailSuc)));
        $newHorario = mysqli_real_escape_string($accBD, json_encode(@$newHorario));
        $preferences = mysqli_real_escape_string($accBD, json_encode($preferences));

        if (isset($rid)){
            $uprid = mysqli_real_escape_string($accBD, htmlspecialchars(decode($rid)));

            #1.- Chequear la zona de la dirección previo al cambio (para actualizar items, si tiene)
                $original=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT zona FROM acc_address WHERE adr_id='$uprid' AND account='$acid'"));

            #2.- Actualizar items si aplica
                if ($original['zona'] != $zona){
                    mysqli_query($alienBD, "UPDATE pr_inventory SET adr_zone_cache='$zona' WHERE address_id='$uprid' AND acc_owner='$acid'");
                    mysqli_query($alienBD, "UPDATE sv_plantillas SET stock_loc='$zona' WHERE loc_type=1 AND seller_id='$acid' AND adr_id='$uprid'");
                }

            #3.- Actualizar información de la dirección
                if (!mysqli_query($accBD, "UPDATE acc_address SET nick='$nname', destinatario='$destinatario', zona='$zona', direccion='$address', cod_postal='$cp', tipo='$tipo', estado='$estado', tel='$fono', email='$mailSuc', preferences='$preferences', horario='$newHorario' WHERE adr_id='$uprid' AND account='$acid'")){
                    $err = true;
                } else{ $err = false; $msggg="Datos actualizados correctamente"; }
        } else{
            if (mysqli_query($accBD, "INSERT INTO acc_address (account, nick, destinatario, zona, direccion, cod_postal, tipo, estado, tel, email, preferences, horario) VALUES ('$acid', '$nname', '$destinatario', '$zona', '$address', '$cp', '$tipo', '$estado', '$fono', '$mailSuc', '$preferences', '$newHorario')")){
                $rid = encode(mysqli_insert_id($accBD)); $_GET['rid']=$rid; $err = false;
                $msggg="Agregado correctamente";
                if (isset($_GET['return2']) && !empty($_GET['return2'])){
                    echo"<script>window.location=\"".base64_decode($_GET['return2'])."&id=".$rid."\"</script>";
                }
            } else{ $err = true; }
        }

        if ($err == true){ $error = "Ups!, nuestros sistemas han fallado....<br>No hemos podido procesar tu solicitud; por favor intenta nuevamente más tarde."; }
    } else{ //esto no debiera ocurrir...
        $error = "No has ingresado la información requerida, completa los espacios para continuar.";
    }
}
if (!empty($rid)) {
    $irid = mysqli_real_escape_string($accBD, htmlspecialchars(decode($rid)));
    $get_address=mysqli_query($accBD,"SELECT * FROM acc_address WHERE adr_id='$irid' AND account='$acid'");
    $res_base = mysqli_fetch_assoc($get_address);

    if (!empty($res_base)){
        $ok = true; $btn = "Actualizar";

        $nick = $res_base['nick']; $destinatario = $res_base['destinatario']; $estado=$res_base['estado'];
        $direccion = $res_base['direccion']; $cod_postal = $res_base['cod_postal']; $tel=$res_base['tel'];
        $email = $res_base['email']; $zona = $res_base['zona']; $tipo = $res_base['tipo'];
    } else{
        $nick = null; $destinatario = null; $direccion = null; $cod_postal = null; $tel = null; $email = null; $estado = null; $tipo = null; $zona = null; $rid=null;
        exit("Cargando...<script>window.location=\"".$error_link2."\"</script>");
    }
} else{ //si está creando una dirección...
    $nick = null; $destinatario = null; $direccion = null; $cod_postal = null; $tel = null; $email = null; $estado = 1; $tipo = null; $zona = null;
}

if (isset($rid)){ $rid="&rid=".urlencode($_GET['rid']); } else{ $rid = null; }
$m = mVar($mode);

echo'<form action="?'.$bedge_cadena.$rid.'" method="post"><div class="medium-container">
<a href="../?'.$bedge_cadena.'" class="bold-hover white-font wf-hover back-a-btn">« Volver a la Lista de Direcciones</a>';
if (isset($error)){
    echo '<script> showMSG("'.$error.'"); </script>';
    /*echo'<div class="w-100p white-bg dark-font centr-centro-pag" style="padding: 18px; font-family: Titillium-Bold; margin-top: 13px; border-radius: 50px;">
        <img src="'.$assetsLink.'images/exclamation-triangle.svg" style="height: 24px; margin-top: 3px;"> &nbsp;'.$error.'
    </div>';*/
    //echo'<div class="white-bg w-100p"><h4 class="error bold">'.$error.'</h4></div>';
} elseif (isset($msggg)){
    echo '<script> showMSG("'.$msggg.'"); </script>';
    /*echo'<div class="w-100p white-bg dark-font centr-centro-pag" style="padding: 18px; font-family: Titillium-Bold; margin-top: 13px; border-radius: 50px;">
        <img src="'.$assetsLink.'images/check-circle-dark.svg" style="height: 24px; margin-top: 3px;"> &nbsp;'.$msggg.'
    </div>';*/
}

if ($nick != null) { $titulo = $m . " " . trim($nick); } elseif ($direccion != null){
    $titulo = $m . ": " . $direccion;
} else{ $titulo = "Agregar " . $m; }
?>
    
<div class="grid-x">
    <div class="large-8 small-12">
        <h2 style="font-family: Titillium-Bold;"><?=$titulo?></h2>
    </div>
    <div class="large-4 small-12 centr-centro-pag">
        <input type="submit" value="<?=$btn?> <?=$m?>" class="button secondary searcherbtns-formato w-100p marg-0" style="border-radius: 30px; font-family: Titillium-Bold !important;">
    </div>
</div>
<div class="grid-x">
    <div class="large-6 small-12">
        <label><b>Apodo de la <?=$m?> <em>(opcional)</em></b>
            <div class="grid-x">
                <div class="small-12 cell" style="padding: 0 7px 0 7px;"><?php
                    if ($mode == "business"){
                        $pl="Sucursal 7";
                    } else{ $pl="Casa de la Tía Inés"; }
                    ?><input type="text" name="nname" placeholder="Ej.: <?=$pl?>" value="<?=$nick?>" style="border-radius: 4px;">
                </div>
            </div>
        </label>
    </div>
    <div class="large-6 small-12">
        <?php if ($mode == "business"){ $to="Encargado"; } else{ $to="Dueñ@ de Casa"; } ?>
        <label><b>Destinatario/<?=$to?> <em>(opcional)</em></b>
            <div class="grid-x">
                <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                    <input type="text" name="destinatario" placeholder="Ej.: Pedro Marmol" value="<?=$destinatario?>" style="border-radius: 4px;">
                </div>
            </div>
        </label>
    </div>
    <div class="large-3 small-12">
        <label><b>Estado</b>
            <div class="grid-x">
                <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                    <select name="estado" style="border-radius: 4px;" required><?php
                        echo optReload ($estados, $estado);
                    ?></select>
                </div>
            </div>
        </label>
    </div>
    <div class="large-3 small-12">
        <label><b>Tipo</b>
            <div class="grid-x">
                <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                    <select name="tipo" style="border-radius: 4px;"><?php
                        $tipos = tipoAdr($mode);
                        echo optReload ($tipos, $tipo);
                    ?></select>
                </div>
            </div>
        </label>
    </div>
    <div class="large-6 small-12">
        <label><b>Dirección</b>
            <div class="grid-x">
                <div class="large-6 small-12 cell" style="padding: 0 7px 0 7px;">
                    <input type="text" name="address" placeholder="Ej.: J.M. Balmaceda #1234" value="<?=$direccion?>" class="marg-0" style="border-radius: 4px;" required>
                </div>
                <div class="large-6 small-12 cell" style="padding: 0 7px 0 7px;">
                    <select name="zona" style="border-radius: 4px;">
                        <?=optReload(ZoneSelectOpts(false), $zona);?>
                    </select>
                </div>
            </div>
        </label>
    </div>
    <div class="large-2 small-12">
        <label><b>Cód. Postal</b>
            <div class="grid-x">
                <div class="small-12 cell" style="padding: 0 7px 0 7px;"><?php
                    if ($cod_postal > 0){ $cod_postal = $cod_postal; } else{ $cod_postal=null; }
                    ?><input type="number" name="cp" placeholder="(Opcional)" value="<?=$cod_postal?>" style="border-radius: 4px;">
                </div>
            </div>
        </label>
    </div>
    <div class="large-4 small-12">
        <label><b>Número de Teléfono</b> (Opcional)
            <div class="grid-x">
                <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                    <input type="number" name="fono" placeholder="4521234567" value="<?=$tel?>" style="border-radius: 4px;">
                </div>
            </div>
        </label>
    </div>
    <div class="large-6 small-12">
        <label><b>Correo Electrónico</b> (Opcional)
            <div class="grid-x">
                <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                    <input type="email" name="mailSuc" placeholder="tienda@tuempresa.com" value="<?=$email?>" style="border-radius: 4px;">
                </div>
            </div>
        </label>
    </div>
</div>
<hr>
    <div class="large-8 small-12">
        <label>
            <span class="bold marg-0" style="font-size: 1.234rem;">Horario de Funcionamiento <em>(Opcional)</em></span> &nbsp; <a onclick="addHorario()" class="white-font wf-hover cursiva">[Agregar]</a>
            <div id="hour_St"><?php
                $horario = json_decode(@$res_base['horario'], true, 512, JSON_BIGINT_AS_STRING);
                if (!empty($horario['horario']) && $horario['horario'] != null){
                    $msg=null; foreach ($horario as $key => $nxtarray){ echo'
                        <div class="grid-x" id="oldHorario'.$key.'">
                            <div class="small-11 grid-x">
                                <div class="large-5 small-12">
                                    <select name="horario['.$key.'][day]" class="marg-0" required>';
                                        optReload($days, $nxtarray['day']); echo'
                                    </select>
                                </div>
                                <div class="large-1 small-2 centr-centro-pag">De</div>
                                <div class="large-2 small-3"><input type="time" name="horario['.$key.'][t1]" class="displayBlock marg-0 w-100p center" value="'.$nxtarray['t1'].'" required></div>
                                <div class="large-1 small-2 centr-centro-pag">a</div>
                                <div class="large-2 small-3"><input type="time" name="horario['.$key.'][t2]" value="'.$nxtarray['t2'].'" class="displayBlock marg-0 w-100p center" required></div>
                                <div class="large-1 small-1"> &nbsp;hrs.</div>
                            </div>
                            <button type="button" onclick="killdiv(\'oldHorario'.$key.'\')" class="small-1 red-bg"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button>
                        </div>';
                    }
                } else{
                    $msg="Aún no configuras un horario para esta ".mb_strtolower($m)." 🧐.<br>Si no lo configuras, consideraremos que está siempre disponible.";
                }
            ?></div>
            <div id="noHor" class="h5 center" style="line-height: 23px;"><?=$msg?></div>
        </label>
    </div>
<hr>

<h4 class="bold">Si desea habilitar <?=mb_strtolower($m)?> para ventas...</h4>
<div class="grid-x grid-padding-x">
    <div class="small-12">
        <label><b>Habilitar para...</b><?php
            $adOps=listAddress("encoded", $bus, $bridge, decode(@$_GET['rid']));

            $dis="disabled"; $chk="checked"; $dspNone="display: none;";
            $display[0]=$dspNone; $display[1]=$dspNone; $display[2]=$dspNone;
            $mainCf0=""; $mainCf1=""; $mainCf2="";

            //pref[0]
            $cvc0="checked"; $cvc1=""; $cvc2="";
            $cvd=null; $cvd[0]=null; $cvdContainer=$dspNone;
            $psBst=null; $psBst_vis=$dspNone;

            //pref[1]
            $pTime[0]=null; $pTime[1]=null;

            //pref[2]
            $pickupAv1=null; $pickupAv2=null;
            $note=null;

            if (!empty($res_base['preferences'])){
                $pref = json_decode($res_base['preferences'], true, 512, JSON_BIGINT_AS_STRING);

                if (isset($pref[0])){
                    $display[0]="";
                    $mainCf0=$chk;
                    $cvcVar="cvc".$pref[0]['cvc']; $$cvcVar = $chk;
                    if ($pref[0]['cvc'] == 2){ $cvdContainer=""; }
                    if ($pref[0]['cvc'] > 0){
                        $psBst=number_format($pref[0]['psBst'], 0, ',', '.'); $psBst_vis="";
                    }
                }
                if (isset($pref[1])){
                    $display[1]="";
                    $mainCf1=$chk;
                    $pTime[0] = $pref[1]['pTime'][0];
                    $pTime[1] = $pref[1]['pTime'][1];
                }
                if (isset($pref[2])){
                    $display[2]="";
                    $mainCf2=$chk;
                    $pickupAv_VAR="pickupAv".$pref[2]['pickupAv']; $$pickupAv_VAR=$chk;
                    $note=$pref[2]['note'];
                }
            } $mainCf0=$chk; $display[0]=""; //independiente de cualquier cosa, el almacenamiento va a estar siempre activado
            $mainCf1=$chk; $display[1]=""; $mainCf2=$chk; $display[2]=""; //todas las opciones se mantendrán siempre activas
            ?><div class="grid-x">
                <div class="small-12 cell" style="padding: 0 7px 23px 7px;">
                    <div class="grid-x">
                        <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                            <input type="radio" id="use3" name="mainCf[0]" value="0" onclick="sellingAttr(this, 0)" <?=$mainCf0?>>
                            <label style="width: 33.33%; font-size: .9em;" class="mob-w-100p" for="use3"><img src="<?=$assetsLink?>images/warehouse.svg" style="height: 19.5px; margin-top: -3px;" title="Almacenamiento">&nbsp; Almacenamiento</label><?php

                            if ($mode == "business") {
                                $distTitle = "Distribución";
                            } else{ $distTitle = "Hacer envíos"; }
                            ?><input type="radio" id="use2" name="mainCf[1]" value="1" onclick="sellingAttr(this, 1)" <?=$mainCf1?>>
                            <label style="width: 33.33%; font-size: .9em;" class="mob-w-100p" for="use2"><img src="<?=$assetsLink?>images/truck-loading.svg" style="height: 19.5px; margin-top: -3px;" title="<?=$distTitle?>">&nbsp; <?=$distTitle?></label>

                            <input type="radio" id="use1" name="mainCf[2]" value="2" onclick="sellingAttr(this, 2)" <?=$mainCf2?>>
                            <label style="width: 33.33%; font-size: .9em;" class="mob-w-100p" for="use1"><img src="<?=$assetsLink?>images/store.svg" style="height: 19.5px; margin-top: -3px;" title="Retiro en Tienda/Punto de Encuentro">&nbsp; Punto de Retiro/Encuentro</label>
                        </div>
                    </div>
                </div>
            </div>
        </label>
    </div>

    <div class="large-6 small-12 cell" id="whConfig" style="<?=$display[0]?>">
        <fieldset style="border: 2px solid #fefaff; margin-bottom: 15px;">
            <legend><h5 class="marg-0 bold"> &nbsp;<img src="<?=$assetsLink?>images/warehouse.svg" style="height: 19.5px; margin-top:-3px;" title="Almacenamiento"> &nbsp;Configuración para Almacenamiento&nbsp;</h5></legend>

            <label>Cobertura del Inventario&nbsp; <a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                    <img src="<?=$assetsLink?>images/question-circle-white.svg" style="height: 23px; margin-top: -6px;">
                    <span class="dark-font tipContent">Si seleccionas <u>homogénea</u>, todo lo que se encuentre aquí se encontrará disponible también en TODAS las otras <?=mb_strtolower($m)?>es; es decir, si un cliente de Magallanes (donde no quedan unidades en su tienda preferida o la bodega que almacena los productos para esa tienda) solicita un producto almacenado en Santiago, el sistema le permitirá hacer la compra con aviso que los ítems deben ser trasladados/despachados desde allá (avisos de retiro u otros se deben emitir manualmente).<br>En cambio, si seleccionas <u>parcial</u>, ocurrirá lo mismo que en homogénea PERO tú especifícas el alcance que tiene esta ubicación respecto a las demás.</span>
                </a>
                <div class="grid-x">
                    <div class="small-12 cell" style="padding: 0 7px 23px 7px;">
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="radio" id="inveCovType0" name="cvc" value="0" onclick="coverType(this, 0)" <?=$cvc0?>>
                                <label style="font-size: .9em; margin-bottom: 0 !important;" class="w-100p" for="inveCovType0"><img src="<?=$assetsLink?>images/thumbtack.svg" style="height: 19.5px; margin-top: -3px;" title="Solo aquí">&nbsp; Solo aquí</label>

                                <input type="radio" id="inveCovType1" name="cvc" value="1" onclick="coverType(this, 1)" <?=$cvc1?>>
                                <label style="font-size: .9em; margin-bottom: 0 !important;" class="w-100p" for="inveCovType1"><img src="<?=$assetsLink?>images/infinity-white.svg" style="height: 19.5px; margin-top: -3px;" title="Homogénea">&nbsp; Homogénea</label>

                                <input type="radio" id="inveCovType2" name="cvc" value="2" onclick="coverType(this, 2)" <?=$cvc2?>>
                                <label style="font-size: .9em; margin-bottom: 0 !important;" class="w-100p" for="inveCovType2"><img src="<?=$assetsLink?>images/pallet.svg" style="height: 19.5px; margin-top: -3px;" title="Parcial">&nbsp; Parcial</label>
                            </div>
                        </div>
                    </div>
                </div>
            </label>

            <label id="parcialCover" style="margin-bottom: 20px; <?=$cvdContainer?>">Direcciones que cubre
                <div class="grid-x" style="margin-top: -5px !important;" id="cvdSpace">
                    <div class="small-12 cell grid-x" style="padding: 3px 7px 0 7px;">
                        <div class="large-11 small-10">
                            <select name="cvd[]" class="marg-0"><?php
                                optReload($adOps, urldecode(encode($pref[0]['cvd'][0])));
                            ?></select>
                        </div>
                        <button type="button" onclick="cobZone()" class="large-1 small-2 green-bg"><img src="<?=$assetsLink?>images/plus.svg" style="height: 21px;"></button>
                    </div><?php
                    if (!empty($pref[0]['cvd'])){
                        foreach ($pref[0]['cvd'] as $key => $sel){
                            if ($key > 0){ echo'
                                <div class="small-12 cell grid-x" style="padding: 3px 7px 0 7px;" id="oldmeCvd'.$key.'"">
                                    <div class="large-11 small-10">
                                        <select name="cvd[]" class="marg-0" required>';
                                            optReload($adOps, urldecode(encode($sel))); echo'
                                        </select>
                                    </div>
                                    <button type="button" onclick="killbill_vol2(\'oldmeCvd'.$key.'\')" class="large-1 small-2 red-bg"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button>
                                </div>';
                            }
                        }
                    }
                ?></div>
            </label>

            <label id="price4trbetwStores" style="<?=$psBst_vis?>">Precio por traslado entre tiendas <em>(opcional)</em>&nbsp; <a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                    <img src="<?=$assetsLink?>images/question-circle-white.svg" style="height: 23px; margin-top: -6px;">
                    <span class="dark-font tipContent">Si por efectuar el traslado de los productos adquiridos hasta otra tienda realizarás un cobro, aquí puedes indicar el precio</span>
                </a>
                <div class="grid-x">
                    <div class="small-12 cell" style="padding: 0 7px 23px 7px;">
                        <div class="grid-x">
                            <div class="small-12 cell centr-centro-pag" style="padding: 0 7px 0 7px;">
                                 &nbsp; <img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 29px; margin-top: -15px;"> &nbsp; 
                                <input type="text" name="psBst" value="<?=$psBst?>">
                            </div>
                        </div>
                    </div>
                </div>
            </label>
        </fieldset>
    </div>
    <div class="large-6 small-12 cell" id="dispConfig" style="<?=$display[1]?>">
        <fieldset style="border: 2px solid #fefaff; margin-bottom: 15px;">
        <legend><h5 class="marg-0 bold"> &nbsp;<img src="<?=$assetsLink?>images/truck-loading.svg" style="height: 19.5px; margin-top:-3px;" title="<?=$distTitle?>"> &nbsp;Configuración para <?=$distTitle?>&nbsp;</h5></legend>

            <label>Tiempo de Procesamiento Promedio&nbsp; <a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                <img src="<?=$assetsLink?>images/question-circle-white.svg" style="height: 23px; margin-top: -6px;">
                <span class="dark-font tipContent">Es el tiempo que tardas en procesar el pedido hasta que lo envías<!--se tarda en confirmar el pedido para despacho (o generar la orden de envío si usas un medio de envío propio)--></span>
            </a>
                <div class="grid-x">
                    <div class="large-6 small-12 cell" style="padding: 0 7px 0 7px;">
                        <input type="number" class="marg-0" name="pTime[0]" value="<?=$pTime[0]?>" placeholder="1">
                    </div>
                    <div class="large-6 small-12 cell" style="padding: 0 7px 0 7px;">
                        <select name="pTime[1]"><?php
                            $ptops[1]="Horas hábiles"; $ptops[2]="Días hábiles"; $ptops[3]="Días calendario";
                            optReload($ptops, $pTime[1]);
                        ?></select>
                    </div>
                </div>
            </label>
        </fieldset>
    </div>
    <div class="large-6 small-12 cell" id="pickupConfig" style="<?=$display[2]?>">
        <fieldset style="border: 2px solid #fefaff; /*background: #5011a8 !important;*/">
            <legend><h5 class="marg-0 bold"> &nbsp;<img src="<?=$assetsLink?>images/store.svg" style="height: 19.5px; margin-top: -3px;" title="Retiro en Tienda/Punto de Encuentro"> &nbsp;Configuración para el Pto. de Retiro/Encuentro&nbsp;</h5></legend>
            

            <label>Disponibilidad de Retiro&nbsp; <a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                    <img src="<?=$assetsLink?>images/question-circle-white.svg" style="height: 23px; margin-top: -6px;">
                    <span class="dark-font tipContent">Si la <?=mb_strtolower($m)?> tiene horario, le indicaremos al cliente que respete ese horario para concurrir al lugar.<br>Aunque configures retiro inmediato, si la <?=mb_strtolower($m)?> no tiene stock el pedido quedará pendiente de aviso de retiro.</span>
                </a>
                <div class="grid-x">
                    <div class="small-12 cell" style="padding: 0 7px 23px 7px;">
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="radio" id="pickup1" name="pickupAv" value="1" <?=$pickupAv1?>>
                                <label style="width: 50%; font-size: .9em;" class="mob-w-100p" for="pickup1"><img src="<?=$assetsLink?>images/clipboard-check.svg" style="height: 19.5px; margin-top: -3px;" title="Inmediata">&nbsp; Inmediata</label>

                                <input type="radio" id="pickup2" name="pickupAv" value="2" <?=$pickupAv2?>>
                                <label style="width: 50%; font-size: .9em;" class="mob-w-100p" for="pickup2"><img src="<?=$assetsLink?>images/clock-white.svg" style="height: 19.5px; margin-top: -3px;" title="Con Aviso de Retiro">&nbsp; Con Aviso de Retiro</label>
                            </div>
                        </div>
                    </div>
                </div>
            </label>

            <label>Nota para los clientes <em>(opcional)</em>&nbsp; <a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                    <img src="<?=$assetsLink?>images/question-circle-white.svg" style="height: 23px; margin-top: -6px;">
                    <span class="dark-font tipContent">Si escribes un mensaje (sobre lo que se debe tener en consideración al realizar la compra), cuando alguien solicite retiro en tienda lo verá.</span>
                </a>
                <div class="grid-x">
                    <div class="small-12 cell" style="padding: 0 7px 23px 7px;">
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <textarea name="note" rows="3" placeholder="Ej. Recuerda llevar tu carnet de identidad al momento de retirar."><?=$note?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </label>
        </fieldset>
    </div>
</div>

<?php if (isset($rid)){ echo'<div class="centr-centro-pag" style="justify-content: flex-end !important; margin-top: 20px;"><a href="killer.php?delete='.urlencode($_GET['rid']).'&killCode='.urlencode($killKey).'&'.$bedge_cadena.'" class="button red-bg" style="font-family: Titillium-Bold;">😨🤯😩 &nbsp; <img src="'.$assetsLink.'images/trash-alt.svg" style="height: 13px; margin-top: -4px;"> ELIMINAR DIRECCIÓN &nbsp; 😱😧😰</a></div>'; } ?>
    
</div></div></div></form></body>
<script>
    Id=0; function addHorario(){ Id++;
        var div = document.createElement('div');
        div.setAttribute('class', 'grid-x');
        div.setAttribute('id', 'horario'+Id);
        div.innerHTML = '<div class="small-11 grid-x"><div class="large-5 small-12"><select name="horario['+Id+'][day]" class="marg-0" required><option value="0">Todos los días</option><option value="1">Lunes</option><option value="2">Martes</option><option value="3">Miércoles</option><option value="4">Jueves</option><option value="5">Viernes</option><option value="6">Sábado</option><option value="7">Domingo</option></select></div>  <div class="large-1 small-2 centr-centro-pag">De</div><div class="large-2 small-3"><input type="time" name="horario['+Id+'][t1]" class="displayBlock marg-0 w-100p center" required></div><div class="large-1 small-2 centr-centro-pag">a</div><div class="large-2 small-3"><input type="time" name="horario['+Id+'][t2]" class="displayBlock marg-0 w-100p center" required></div><div class="large-1 small-1"> &nbsp;hrs.</div></div><button type="button" onclick="killdiv(\'horario'+Id+'\')" class="small-1 red-bg"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button>';
        document.getElementById('hour_St').appendChild(div);

        document.getElementById('noHor').style.display = "none";
    }

    di=0; function cobZone(){ di++;
        var div = document.createElement('div');
        div.setAttribute('class', 'small-12 cell grid-x');
        div.setAttribute('style', 'padding: 3px 7px 0 7px;');
        div.setAttribute('id', 'meCvd'+di);
        div.innerHTML = '<div class="large-11 small-10"><select name="cvd[]" class="marg-0" required><?=optReload($adOps, null)?></select></div><button type="button" onclick="killbill_vol2(\'meCvd'+di+'\')" class="large-1 small-2 red-bg"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button>';
        document.getElementById('cvdSpace').appendChild(div);
    }

    function killdiv(nomDiv){
        var padre = document.getElementById("hour_St");
        var matarA = document.getElementById(nomDiv);
        padre.removeChild(matarA);
    }

    function killbill_vol2(nomDiv){
        var padre = document.getElementById("cvdSpace");
        var matarA = document.getElementById(nomDiv);
        padre.removeChild(matarA);
    }

    function sellingAttr(action, checkedOpt){
        if (checkedOpt == 0){
            if(action.checked){
                document.getElementById('whConfig').style.display = "block";
            } else{ document.getElementById('whConfig').style.display = "none"; }
        } else if (checkedOpt == 1){
            if(action.checked){
                document.getElementById('dispConfig').style.display = "block";
            } else{ document.getElementById('dispConfig').style.display = "none"; }
        } else if (checkedOpt == 2){
            if(action.checked){
                document.getElementById('pickupConfig').style.display = "block";
            } else{ document.getElementById('pickupConfig').style.display = "none"; }
        }
    }

    function coverType(action, checkedOpt){
        if (checkedOpt == 1 || checkedOpt == 2){
            document.getElementById('price4trbetwStores').style.display = "block";
        } else{ document.getElementById('price4trbetwStores').style.display = "none"; }
        if (checkedOpt == 2){
            if(action.checked){
                document.getElementById('parcialCover').style.display = "block";
            } else{ document.getElementById('parcialCover').style.display = "none"; }
        } else{
            document.getElementById('parcialCover').style.display = "none";
        }
    }
</script>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>