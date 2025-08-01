<?php
$here = "network"; $var = "net-courier-alt";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

$bus=null;$bridge=null; $ok=false; $btn="Guardar";
if(!empty($bus)){ $bus=$_GET['bus']; } if(!empty($bridge)){ $bridge=$_GET['bridge']; }
$acid = accId_BP($bus, $bridge);

if (isset($_GET['rid'])){ $rid=mysqli_real_escape_string($alienBD, htmlspecialchars($_GET['rid'])); } else{ $rid=null; }

if (isset($_GET['delete']) && $_GET['delete'] == $killKey){
    $deRided=decode($rid);
    if(mysqli_query($alienBD, "DELETE FROM shipping_services WHERE sird='$deRided' AND acc_owner='$acid'")){
        exit("Eliminando registros...<script>window.location='../?msg=¡Lo borramos exitosamente 😄!. (Recuerda que esa información es ahora irrecuperable)&".$bedge_cadena."'</script>");
    } else{ $error="Ha ocurrido un error al eliminar"; }
}

if ($_POST){
    $sname = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($_POST['sname'])));
    $estado = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($_POST['estado'])));
    $use2 = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($_POST['use2'])));
    $delivery = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($_POST['delivery'])));
    $mod = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($_POST['mod'])));
    $glosa = mysqli_real_escape_string($alienBD, htmlspecialchars(trim($_POST['glosa'])));
    $max = mysqli_real_escape_string($alienBD, json_encode($_POST['max']));
    $dt = mysqli_real_escape_string($alienBD, json_encode($_POST['dt']));
    if (isset($_POST['newTarifa'])){
        $thisId=0; $tarifas=array();
        if (isset($_POST['newTarifa']) && !empty($_POST['newTarifa'])){
            foreach ($_POST['newTarifa'] as $key => $data){
                $thisId += 1; $oldArray = $_POST['newTarifa'];

                $tarifas[$thisId]['fr'] = $oldArray[$key]['from'];
                $tarifas[$thisId]['to'] = $oldArray[$key]['to'];
                $tarifas[$thisId]['tp'] = $oldArray[$key]['type'];
                foreach ($data as $kName => $nxtArray){
                    if ($kName === 'from' || $kName === 'to' || $kName === 'type'){ } else{

                        if ($tarifas[$thisId]['tp'] == 1 && $kName == "price"){
                            $nxtArray = moneyFormat($nxtArray, 0);
                        } elseif ($tarifas[$thisId]['tp'] == 2 OR $tarifas[$thisId]['tp'] == 3){

                            if ($kName == "configs"){
                                $nxtArray[2] = moneyFormat($nxtArray[2], 0);
                                $nxtArray[3] = moneyFormat($nxtArray[3], 0);
                            } elseif ($kName == "wSentences"){
                                foreach ($nxtArray as $x => $darray){ $nxtArray[$x][4] = moneyFormat($nxtArray[$x][4], 0); }
                            } elseif ($kName == "volCharges"){
                                foreach ($nxtArray as $x => $darray){ $nxtArray[$x][0] = moneyFormat($nxtArray[$x][0], 0); }
                            }

                        } elseif ($tarifas[$thisId]['tp'] == 4){
                            if ($kName == "basePrice"){
                                $nxtArray = moneyFormat($nxtArray, 0);
                            } elseif ($kName == "extraBulkPrice"){
                                $nxtArray = moneyFormat($nxtArray, 0);
                            }
                        } elseif ($tarifas[$thisId]['tp'] == 5){
                            $nxtArray['val1'] = moneyFormat($nxtArray['val1'], 0);
                            $nxtArray['val2'] = moneyFormat($nxtArray['val2'], 0);
                            $nxtArray['price'] = moneyFormat($nxtArray['price'], 0);
                        }

                        $tarifas[$thisId]['cf'][$kName] = $nxtArray;
                    }
                }
            }
        }
        $newTar_Sealed=mysqli_real_escape_string($alienBD, json_encode($tarifas));
    } else{ $newTar_Sealed=null; }
} else{
    $sname = null; $estado = null; $use2 = null; $delivery = null; $mod = null; $glosa = null;
    $max['alto']=null; $max['largo']=null; $max['ancho']=null; $max['peso']=null; $max['pesoUnit']=null;
    $dt['opt']=null; $dt['val']=null;
}

if ($_POST){
    $err = false;
    if (isset($rid)){
        $thisRid=decode($rid);
        if (!mysqli_query($alienBD, "UPDATE shipping_services SET nname='$sname', estado='$estado', pub_use='$use2', fulfillment='$delivery', modalidad='$mod', delivery_time='$dt', limits='$max', glosa='$glosa' WHERE sird='$thisRid' AND acc_owner='$acid'")){ $err = true; } else{
            
            $thisId=0; $tarifas=array();
            if (isset($_POST['oldTarifa']) && !empty($_POST['oldTarifa'])){
                foreach ($_POST['oldTarifa'] as $key => $data){
                    $thisId += 1; $oldArray = $_POST['oldTarifa'];

                    $tarifas[$thisId]['fr'] = $oldArray[$key]['from'];
                    $tarifas[$thisId]['to'] = $oldArray[$key]['to'];
                    $tarifas[$thisId]['tp'] = $oldArray[$key]['type']; 
                    foreach ($data as $kName => $nxtArray){
                        if ($kName === 'from' || $kName === 'to' || $kName === 'type'){ } else{

                            if ($tarifas[$thisId]['tp'] == 1 && $kName == "price"){
                                $nxtArray = moneyFormat($nxtArray, 0);
                            } elseif ($tarifas[$thisId]['tp'] == 2 OR $tarifas[$thisId]['tp'] == 3){

                                if ($kName == "configs"){
                                    $nxtArray[2] = moneyFormat($nxtArray[2], 0);
                                    $nxtArray[3] = moneyFormat($nxtArray[3], 0);
                                } elseif ($kName == "wSentences"){
                                    foreach ($nxtArray as $x => $darray){$nxtArray[$x][4] = moneyFormat($nxtArray[$x][4], 0); }
                                } elseif ($kName == "volCharges"){
                                    foreach ($nxtArray as $x => $darray){ $nxtArray[$x][0] = moneyFormat($nxtArray[$x][0], 0); }
                                }

                            } elseif ($tarifas[$thisId]['tp'] == 4){
                                if ($kName == "basePrice"){
                                    $nxtArray = moneyFormat($nxtArray, 0);
                                } elseif ($kName == "extraBulkPrice"){
                                    $nxtArray = moneyFormat($nxtArray, 0);
                                }
                            } elseif ($tarifas[$thisId]['tp'] == 5){
                                $nxtArray['val1'] = moneyFormat($nxtArray['val1'], 0);
                                $nxtArray['val2'] = moneyFormat($nxtArray['val2'], 0);
                                $nxtArray['price'] = moneyFormat($nxtArray['price'], 0);
                            }

                            $tarifas[$thisId]['cf'][$kName] = $nxtArray;
                        }
                    }
                }
            }
            if (isset($_POST['newTarifa']) && !empty($_POST['newTarifa'])){
                foreach ($_POST['newTarifa'] as $key => $data){
                    $thisId += 1; $oldArray = $_POST['newTarifa'];

                    $tarifas[$thisId]['fr'] = $oldArray[$key]['from'];
                    $tarifas[$thisId]['to'] = $oldArray[$key]['to'];
                    $tarifas[$thisId]['tp'] = $oldArray[$key]['type'];
                    foreach ($data as $kName => $nxtArray){
                        if ($kName === 'from' || $kName === 'to' || $kName === 'type'){ } else{
                        //print_r($kName); echo PHP_EOL."<br>----<br>";

                            if ($tarifas[$thisId]['tp'] == 1 && $kName == "price"){
                                $nxtArray = moneyFormat($nxtArray, 0);
                            } elseif ($tarifas[$thisId]['tp'] == 2 OR $tarifas[$thisId]['tp'] == 3){

                                if ($kName == "configs"){
                                    $nxtArray[2] = moneyFormat($nxtArray[2], 0);
                                    $nxtArray[3] = moneyFormat($nxtArray[3], 0);
                                } elseif ($kName == "wSentences"){
                                    foreach ($nxtArray as $x => $darray){$nxtArray[$x][4] = moneyFormat($nxtArray[$x][4], 0); }
                                } elseif ($kName == "volCharges"){
                                    foreach ($nxtArray as $x => $darray){ $nxtArray[$x][0] = moneyFormat($nxtArray[$x][0], 0); }
                                }

                            } elseif ($tarifas[$thisId]['tp'] == 4){
                                if ($kName == "basePrice"){
                                    $nxtArray = moneyFormat($nxtArray, 0);
                                } elseif ($kName == "extraBulkPrice"){
                                    $nxtArray = moneyFormat($nxtArray, 0);
                                }
                            } elseif ($tarifas[$thisId]['tp'] == 5){
                                $nxtArray['val1'] = moneyFormat($nxtArray['val1'], 0);
                                $nxtArray['val2'] = moneyFormat($nxtArray['val2'], 0);
                                $nxtArray['price'] = moneyFormat($nxtArray['price'], 0);
                            }

                            $tarifas[$thisId]['cf'][$kName] = $nxtArray;
                        }
                    }
                }
            }

            if (isset($tarifas) && !empty($tarifas)){
                $fTarifas = mysqli_real_escape_string($alienBD, json_encode($tarifas));
                mysqli_query($alienBD, "UPDATE shipping_services SET tarifas='$fTarifas' WHERE sird='$thisRid' AND acc_owner='$acid'");
            }
        }
    } else{
        if (!mysqli_query($alienBD, "INSERT INTO shipping_services (acc_owner, nname, estado, pub_use, fulfillment, modalidad, delivery_time, limits, glosa, tarifas) VALUES ('$acid', '$sname', '$estado', '$use2', '$delivery', '$mod', '$dt', '$max', '$glosa', '$newTar_Sealed')")){ $err=true;
        } else{ $rid = encode(mysqli_insert_id($alienBD)); }
    }

    if ($err == true){ $error="Ups!, nuestros sistemas han fallado....<br>Por favor intenta más tarde."; }
}

if (isset($rid) && !empty($rid)){
    $decdedRid=decode($rid);
    $get=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT nname, estado, pub_use, fulfillment, modalidad, delivery_time, limits, glosa, tarifas FROM shipping_services WHERE sird='$decdedRid' AND acc_owner='$acid'"));
    if (!empty($get)){
        $ok = true; $btn = "Actualizar";

        $sname=$get['nname']; $estado=$get['estado']; $use2=$get['pub_use']; $delivery=$get['fulfillment'];
        $mod=$get['modalidad']; $glosa=$get['glosa'];

        $maxData = json_decode($get['limits'], true, 512, JSON_BIGINT_AS_STRING);
        $dtData = json_decode($get['delivery_time'], true, 512, JSON_BIGINT_AS_STRING);
        $tarifas = json_decode($get['tarifas'], true, 512, JSON_BIGINT_AS_STRING); //print_r($tarifas);
        $max=null; $dt=null;

        $max['alto']=$maxData['alto']; $max['largo']=$maxData['largo']; $max['ancho']=$maxData['ancho']; $max['peso']=$maxData['peso']; $max['pesoUnit']=$maxData['pesoUnit'];
        $dt['opt']=$dtData['opt']; $dt['val']=$dtData['val'];
    } else{
        exit("Por favor espera...<script>window.location='?".$bedge_cadena."'</script>");
    }
}

if (isset($rid)){ $rid="rid=".urlencode($rid)."&"; } else{ $rid=null; }
$link=$rid.$bedge_cadena;
echo'<form action="?'.$link.'" method="post"><div class="medium-container">
<a href="../?'.$bedge_cadena.'" class="bold-hover white-font wf-hover back-a-btn">« Volver a la Lista</a>';
if (isset($error)){ echo'<div class="white-bg w-100p"><h4 class="error bold">'.$error.'</h4></div>'; }

if (isset($sname) && !empty($sname)){ $titulo="Servicio ".$sname; } else{ $titulo="Agregar Servicio de Transporte"; }
?>
    
<div class="grid-x">
    <div class="large-8 small-12">
        <h2 style="line-height: 39px; font-family: Titillium-Bold;"><?=$titulo?></h2>
    </div>
    <div class="large-4 small-12 centr-centro-pag">
        <input type="submit" value="<?=$btn?>" class="button primary searcherbtns-formato w-100p marg-0" style="border-radius: 30px; border: solid 1px #fefaff;">
    </div>
</div>
<div class="grid-x">
    <div class="large-6 small-12">
        <label><b>Nombre del Servicio</b>
            <div class="grid-x">
                <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                    <input type="text" name="sname" placeholder="Ej. Overnight; En 1 hora; Al día siguiente; etc." value="<?=$sname?>" style="border-radius: 4px;" required>
                </div>
            </div>
        </label>
    </div>
    <div class="large-3 small-12">
        <label><b>Estado</b><a class="tipDoor white-font">
                <img src="<?=$assetsLink?>images/question-circle-white.svg" style="margin-top: -5px;">
                <span class="dark-font tipContent">Si seleccionas "inactivo" dejarás de recibir ordenes de transporte (no anulará las que se encuentren activas).</span>
            </a>
            <div class="grid-x">
                <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                    <select name="estado" style="border-radius: 4px;" required><?php $estados=null;
                        $estados[1]="Activo"; $estados[2]="Inactivo";
                        echo optReload ($estados, $estado);
                    ?></select>
                </div>
            </div>
        </label>
    </div>
    <div class="large-3 small-12">
        <label><b>Para repartos</b>
            <a class="tipDoor white-font">
                <img src="<?=$assetsLink?>images/question-circle-white.svg" style="margin-top: -5px;">
                <span class="dark-font tipContent">Si quieres transportar envíos de otros vendedores selecciona "De cualquiera", en cambio, si solo vas a transportar los pedidos hechos a esta empresa selecciona "Solo de nosotros".</span>
            </a>
            <div class="grid-x">
                <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                    <select name="use2" style="border-radius: 4px;" required><?php
                        $usos[1]="De cualquiera"; $usos[2]="Solo de nosotros";
                        echo optReload ($usos, $use2);
                    ?></select>
                </div>
            </div>
        </label>
    </div>
    <div class="large-3 small-12">
        <label><b>Entrega</b>
            <div class="grid-x">
                <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                    <select name="delivery" style="border-radius: 4px;" required><?php
                        $entregas[1]="Entrega a Domicilio"; //$entregas[2]="Con retiro en Sucursal";
                        echo optReload ($entregas, $delivery);
                    ?></select>
                </div>
            </div>
        </label>
    </div>
    <div class="large-3 small-12">
        <label><b>Modalidad</b>
            <a class="tipDoor white-font">
                <img src="<?=$assetsLink?>images/question-circle-white.svg" style="margin-top: -5px;">
                <span class="dark-font tipContent" style="font-size: .9em;">Aquí configuras quién se hará responsable del pago del flete.<br>Si es prepagado, el envío lo paga el vendedor (si el vendedor configura envío gratis, el valor del envío de todas formas te será pagado).<br>Si es con pago en destino, el cliente pagará solo el costo flete al recibir o retirar el pedido.</span>
            </a>
            <div class="grid-x">
                <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                    <select name="mod" style="border-radius: 4px;" required><?php
                        $modalidades[1]="Prepagado (por el remitente)"; //$modalidades[2]="Pago en destino";
                        echo optReload ($modalidades, $mod);
                    ?></select>
                </div>
            </div>
        </label>
    </div>
    <div class="large-3 small-12">
        <label><b>Tiempo de Entrega</b>
            <div class="grid-x">
                <div class="small-3 cell" style="padding: 0 0 0 7px;">
                    <input type="number"  style="border-top-left-radius: 4px; border-bottom-left-radius: 4px;" name="dt[val]" placeholder="10" value="<?=$dt['val']?>" required>
                </div>
                <div class="small-9 cell" style="padding: 0 7px 0 0;">
                    <select name="dt[opt]" style="border-top-right-radius: 4px; border-bottom-right-radius: 4px;" class="marg-0" required><?php
                        $toptions[1]="Minutos apróx."; $toptions[2]="Hora/s"; $toptions[3]="Día/s Hábil/es";
                        $toptions[4]="Día/s calendario";
                        echo optReload ($toptions, $dt['opt']);
                    ?></select>
                </div>
            </div>
        </label>
    </div>
    <div class="large-3 small-12">
        <label><b>Límites</b>
            <a class="tipDoor white-font">
                <img src="<?=$assetsLink?>images/question-circle-white.svg" style="margin-top: -5px;">
                <span class="dark-font tipContent" style="font-size: .9em;">Si este servicio de transporte tiene límites de volumen y/o peso, escríbelo en los siguientes recuadros. Lo que quede en blanco no tendrá límite.</span>
            </a> <em>(opcional; en cm.)</em>
            <div class="grid-x">
                <div class="small-3 cell" style="padding: 0 0 0 7px;"><input type="number" placeholder="Al" class="marg-0" name="max[alto]" value="<?=$max['alto']?>" style="border-top-left-radius: 4px; border-bottom-left-radius: 4px;"></div>
                <div class="small-1 cell h5 marg-0 centr-centro-pag" style="padding: 0 0 0 7px;">x</div>
                <div class="small-3 cell" style="padding: 0 0 0 7px;"><input type="number" placeholder="An" class="marg-0" name="max[ancho]" value="<?=$max['ancho']?>"></div>
                <div class="small-1 cell h5 marg-0 centr-centro-pag" style="padding: 0 0 0 7px;">x</div>
                <div class="small-4 cell" style="padding: 0 7px 0 7px;"><input type="number" placeholder="L" class="marg-0" name="max[largo]" value="<?=$max['largo']?>" style="border-top-right-radius: 4px; border-bottom-right-radius: 4px;"></div>
                <div class="small-9 cell" style="padding: 0 0 0 7px;">
                    <input type="number" placeholder="Peso máximo (números)" class="marg-0" name="max[peso]" value="<?=$max['peso']?>" style="border-top-left-radius: 4px; border-bottom-left-radius: 4px;">
                </div>
                <div class="small-3 cell" style="padding: 0 7px 0 0;">
                    <select name="max[pesoUnit]" class="marg-0" style="border-top-right-radius: 4px; border-bottom-right-radius: 4px;"><?php
                        $maxPesoOps[1]="kg."; $maxPesoOps[2]="g.";
                        echo optReload ($maxPesoOps, $max['pesoUnit']);
                    ?></select>
                </div>
            </div>
        </label>
    </div>
    <div class="small-12 mob-marg-top-10px">
        <label><b>Glosa</b>
            <a class="tipDoor white-font">
                <img src="<?=$assetsLink?>images/question-circle-white.svg" style="margin-top: -5px;">
                <span class="dark-font tipContent" style="font-size: .9em;">Explica en breves palabras lo que entrega el servicio (un texto largo puede espantar a tus futuros clientes).</span>
            </a> <em>(opcional)</em>
            <div class="grid-x">
                <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                    <textarea placeholder="Ej. Entrega al día siguiente antes de las 12:00" name="glosa" style="border-radius: 4px;"><?=$glosa?></textarea>
                </div>
            </div>
        </label>
    </div>
</div><br>
<span class="bold marg-0" style="font-size: 1.234rem; font-family: Titillium-Bold;">Tarifas </span>
<a class="tipDoor white-font">
    <img src="<?=$assetsLink?>images/exclamation-circle.svg" style="margin-top: -5px;">
    <span class="dark-font tipContent">Este servicio se mostrará solamente en las zonas/direcciones que configures tarifa.</span>
</a> &nbsp;<a onclick="addContainer()" style="font-size: 1.09em;" class="white-font wf-hover cursiva">[Agregar Tarifa]</a>
<style>
    .acordeon-content{ padding: 0 !important; }
    .acordeon input:checked ~ .acordeon-content{ padding: 13px 12px !important; }
</style>
<div id="newTtar"><?php
    $zoneOpts=ZoneSelectOpts(true);

    if (!empty($tarifas)){
        $emptyMsg=null;

        foreach ($tarifas as $key => $content){ echo'
            <div class="acordeon change-Scrolldown" id="ot'.$key.'">
                <input type="radio" name="tarifas" id="otar'.$key.'" checked>
                <label for="otar'.$key.'" class="acordeon-titulo mix13-bg marg-0">
                    <select class="marg-0" name="oldTarifa['.$key.'][type]" id="tfSelConf[0]['.$key.']" onchange="tarifaConfigs('.$key.', 0, this)" style="width:83% !important;" required>';

                        $tcfOp[1]="Tarifa plana (precio fijo)"; $tcfOp[2]="Por peso"; $tcfOp[3]="Por piezas, peso y dimensiones"; $tcfOp[4]="Por cantidad de piezas/bultos"; $tcfOp[5]="Según el monto del pedido (SIN envío)";
                        echo optReload ($tcfOp, $content['tp']); echo'

                    </select>
                    <button type="button" onclick="killDiv(\'ot'.$key.'\', \'newTtar\')" class="red-bg" style="width: 7%; height: 39px;"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button>
                    <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                </label>
                <div class="acordeon-content lightdark-bg marg-0">
                    <h5 style="font-family: Titillium-Bold;">Para envíos</h5>
                    <div class="grid-x">
                        <div class="large-2 small-3" style="font-size: 1.09em; display: flex !important; align-items: center !important;">Desde</div>
                        <div class="large-3 small-9 grid-x">
                            <select name="oldTarifa['.$key.'][from][]" class="small-10 marg-0">';
                                optReload($zoneOpts, $content['fr'][0]); echo'
                            </select>
                            <button type="button" class="green-bg small-2" style="height: 39px;" onclick="addLocationSp(0, '.$key.', 0)"><img src="'.$assetsLink.'images/plus.svg" style="height: 20px;"></button>
                        </div>
                        <div class="large-7 small-12 grid-x magic-x-slider-container overflow-x-pinkStyle" id="oldfromExt'.$key.'">';
                            foreach ($content['fr'] as $frkey => $selectedZone){
                                if ($frkey > 0){ echo'
                                    <div class="large-4 small-6 grid-x magic-x-slider-element" id="oldfrom'.$key.$frkey.'">
                                        <select class="small-10 marg-0" name="oldTarifa['.$key.'][from]['.$frkey.']">';
                                            optReload($zoneOpts, $selectedZone); echo'
                                        </select>
                                        <button type="button" class="red-bg small-2" style="height: 39px;" onclick="killDiv(\'oldfrom'.$key.$frkey.'\', \'oldfromExt'.$key.'\')"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button>
                                    </div>';
                                }
                            } echo'
                        </div>
                    </div>
                    <div class="grid-x">
                        <div class="large-2 small-3" style="font-size: 1.09em; display: flex !important; align-items: center !important;">Hacia</div>
                        <div class="large-3 small-9 grid-x">
                            <select class="small-10 marg-0" name="oldTarifa['.$key.'][to][]">';
                                optReload($zoneOpts, $content['to'][0]); echo'
                            </select>
                            <button type="button" class="green-bg small-2" style="height: 39px;" onclick="addLocationSp(1, '.$key.', 0)"><img src="'.$assetsLink.'images/plus.svg" style="height: 20px;"></button>
                        </div>
                        <div class="large-7 small-12 grid-x magic-x-slider-container overflow-x-pinkStyle" id="oldtoExt'.$key.'">';
                            foreach ($content['to'] as $tokey => $selectedZone){
                                if ($tokey > 0){ echo'
                                    <div class="large-4 small-6 grid-x magic-x-slider-element" id="oldto'.$key.$tokey.'">
                                        <select class="small-10 marg-0" name="oldTarifa['.$key.'][to]['.$tokey.']">';
                                            optReload($zoneOpts, $selectedZone); echo'
                                        </select>
                                        <button type="button" class="red-bg small-2" style="height: 39px;" onclick="killDiv(\'oldto'.$key.$tokey.'\', \'oldtoExt'.$key.'\')"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button>
                                    </div>';
                                }
                            } echo'
                        </div>
                    </div>
                    <hr><div id="oldtarConf'.$key.'">';

                        if ($content['tp'] == 1){
                            echo'<fieldset style="border: 1.3px solid #fefaff;"><legend class="marg-0" style="font-family: Titillium-Bold; font-size: 1.2em;">Precio del envío</legend><div class="grid-x"><div class="small-2 centr-centro-pag"><img src="'.$assetsLink.'images/dollar-sign.svg" style="height:27px;"></div><div class="small-5"><input type="text" value="'.number_format($content['cf']['price'], 0, ',', '.').'" placeholder="2.000" name="oldTarifa['.$key.'][price]" class="marg-0 displayBlock"></div><div class="small-5"><select class="marg-0"><option>Pesos</option></select></div></div></fieldset>';
                        } elseif ($content['tp'] == 2 OR $content['tp'] == 3){ echo'
                            <fieldset style="border: 1.3px solid #fefaff;">
                                <legend class="marg-0" style="font-family: Titillium-Bold; font-size: 1.2em;">Configuración Tarifaria</legend>
                                <div class="grid-x">
                                    <div class="large-3 small-12">
                                        <label style="font-size: 1.09em; line-height: 22px;"><b>Basar en</b>
                                            <a class="tipDoor white-font">
                                                <img src="'.$assetsLink.'images/question-circle-white.svg" style="margin-top: -5px;">
                                                <span class="dark-font tipContent" style="font-size: .9em;">Puedes cálcular tus tarifas según el peso bruto (ej. el que muestra una pesa/balanza) o el peso volumétrico (teórico, se basa en la cantidad de espacio que ocupa el envío)</span>
                                            </a>
                                            <div class="grid-x">
                                                <div class="small-12 cell">
                                                    <select class="marg-0" name="oldTarifa['.$key.'][configs][0]" onchange="uiHelper(23, \'oldfactorSpn_'.$key.'\', this)">';
                                                        $bcfOps[1]='Peso bruto';
                                                        $bcfOps[2]='Peso volumétrico';
                                                        $bcfOps[3]='Peso que sea mayor';
                                                        $bcfOps[4]='Peso que sea menor';
                                                        optReload($bcfOps,$content['cf']['configs'][0]);echo'
                                                    </select>
                                                </div>
                                            </div>
                                        </label>
                                    </div>';
                                    if ($content['cf']['configs'][0] == 1){ $hd='display: none;'; } else{ $hd=null; } echo'
                                    <div class="large-2 small-12 mob-marg-top-10px" id="oldfactorSpn_'.$key.'" style="'.$hd.'">
                                        <label style="font-size: 1.09em; line-height: 22px;"><b>Factor</b>
                                            <a class="tipDoor white-font">
                                                <img src="'.$assetsLink.'images/question-circle-white.svg" style="margin-top: -5px;">
                                                <span class="dark-font tipContent" style="font-size: .9em;">Número por el que se divide el volúmen total del envío para obtener el peso volumétrico.<br>Si no lo tienes o no sabes qué es, déjalo en 400<!-- (para envíos internacionales reemplazalo por 5000)-->.</span>
                                            </a>
                                            <div class="grid-x">
                                                <div class="small-12 cell">
                                                    <input type="number" class="marg-0 displayBlock" value="400" name="oldTarifa['.$key.'][configs][1]" value="'.$content['cf']['configs'][1].'" placeholder="Factor volumétrico">
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="large-3 small-6 mob-marg-top-10px">
                                        <label style="font-size: 1.09em; line-height: 22px;"><b>Precio base</b> <em>(opcional)</em>
                                            <a class="tipDoor white-font desktop-only" style="visibility: hidden !important;">
                                                <img src="'.$assetsLink.'images/question-circle-white.svg" style="margin-top: -5px;">
                                                <span class="dark-font tipContent" style="font-size: .9em;">123</span>
                                            </a>
                                            <div class="grid-x">
                                                <div class="small-2 centr-centro-pag">
                                                    <img src="'.$assetsLink.'images/dollar-sign.svg" style="height:27px;"></div><div class="small-10">
                                                    <input type="text" placeholder="2.500" name="oldTarifa['.$key.'][configs][2]" value="'.number_format($content['cf']['configs'][2], 0, ',', '.').'" class="marg-0 displayBlock">
                                                </div>
                                            </div>
                                        </label>
                                    </div>';
                                    if ($content['tp'] == 3){
                                        echo'<div class="large-4 small-6 mob-marg-top-10px">
                                            <label style="font-size: 1.09em; line-height: 22px;"><b>Precio por pieza adicional</b>
                                                <a class="tipDoor white-font">
                                                    <img src="'.$assetsLink.'images/question-circle-white.svg" style="margin-top: -5px;">
                                                    <span class="dark-font tipContent" style="font-size: .9em;">Si el envío tiene más de 1 pieza/bulto, puedes establecer un recargo fijo por paquete adicional aquí</span>
                                                </a>
                                                <div class="grid-x">
                                                    <div class="large-2 small-3 centr-centro-pag">&nbsp;<img src="'.$assetsLink.'images/plus.svg" style="height:21px;"> &nbsp;<img src="'.$assetsLink.'images/dollar-sign.svg" style="height:27px;">&nbsp;</div>
                                                    <div class="large-10 small-9"><input type="text" placeholder="2.500" name="oldTarifa['.$key.'][configs][3]" value="'.number_format($content['cf']['configs'][3], 0, ',', '.').'" class="marg-0 displayBlock"></div>
                                                </div>
                                            </label>
                                        </div>';
                                    } echo'
                                </div>
                            </fieldset>

                            <br>
                            <fieldset style="border: 1.3px solid #fefaff;" id="o'.$key.'_2">
                                <legend class="marg-0" style="font-family: Titillium-Bold; font-size: 1.2em;">Criterios de Cobro</legend>';
                                $lastChildws=array_key_last($content['cf']['wSentences']); $c=0;
                                foreach ($content['cf']['wSentences'] as $idConf => $dat){ echo'
                                    <div class="grid-x" id="me21o'.$idConf.'">
                                        <div class="small-11 grid-x">
                                            <div class="large-3 small-7">
                                                <select class="marg-0" name="oldTarifa['.$key.'][wSentences]['.$idConf.'][0]">';
                                                    $wsOps[1]="Por cada";
                                                    $wsOps[2]="Si el peso es mayor a";
                                                    $wsOps[3]="Si el peso es menor a";
                                                    $wsOps[4]="Si el peso es igual a";
                                                    optReload($wsOps, $dat[0]); echo'
                                                </select>
                                            </div>
                                            <div class="large-1 small-2">
                                                <input type="number" placeholder="1" name="oldTarifa['.$key.'][wSentences]['.$idConf.'][1]" value="'.$dat[1].'" class="marg-0 displayBlock">
                                            </div>
                                            <div class="large-2 small-3">
                                                <select class="marg-0" name="oldTarifa['.$key.'][wSentences]['.$idConf.'][2]">';
                                                    $units[1]="Kilogramos (kg.)"; $units[2]="Gramos (g.)";
                                                    optReload($units, $dat[2]); $units=null; echo'
                                                </select>
                                            </div>
                                            <div class="large-2 small-3 h5 marg-0 centr-centro-pag">El precio</div>
                                            <div class="large-2 small-4">
                                                <select class="marg-0" name="oldTarifa['.$key.'][wSentences]['.$idConf.'][3]">';
                                                    $priceController[1]="Aumenta";
                                                    $priceController[2]="Disminuye";
                                                    $priceController[3]="Queda en (ignorar precio base, si aplica)";
                                                    optReload($priceController, $dat[3]); echo'
                                                </select>
                                            </div>
                                            <div class="large-2 small-5 centr-centro-pag">
                                                <img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 27px; margin-right: 6px; margin-left: 4px;">
                                                <input type="text" placeholder="2.000" name="oldTarifa['.$key.'][wSentences]['.$idConf.'][4]" value="'.number_format($dat[4], 0, ',', '.').'" class="marg-0 displayBlock">
                                            </div>
                                        </div>'; $c++;
                                        if ($c > 1){
                                            echo'<button type="button" onclick="killDiv(\'me21o'.$idConf.'\', \'o'.$key.'_2\')" class="remove small-1 red-bg"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button>';
                                        } else{
                                            echo'<button type="button" onclick="addChildren(\'o'.$key.'_2\', 21, 0, '.$key.', '.$lastChildws.')" class="small-1 green-bg"><img src="'.$assetsLink.'images/plus.svg" style="height: 20px;"></button>';
                                        } echo'
                                    </div>';
                                } echo'
                            </fieldset>';

                            if ($content['tp'] == 3){ echo'<br>
                                <fieldset style="border: 1.3px solid #fefaff;" id="o'.$key.'_3">
                                    <legend class="marg-0" style="font-family: Titillium-Bold; font-size: 1.2em;">Recargos por Volúmen</legend>';
                                    $lastChildvc=array_key_last($content['cf']['volCharges']); $c=0;
                                    foreach ($content['cf']['volCharges'] as $idConf => $dat){ echo'
                                        <div class="grid-x" id="me32o'.$idConf.'">
                                            <div class="small-11 grid-x">
                                                <div class="large-2 small-12 centr-centro-pag">
                                                    <img src="'.$assetsLink.'images/plus.svg" style="height: 21px; margin: 0 4px;">
                                                    <img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 27px; margin: 0 4px;">
                                                    <input type="text" placeholder="1.000" name="oldTarifa['.$key.'][volCharges]['.$idConf.'][0]" value="'.number_format($dat[0], 0, ',', '.').'" class="marg-0 displayBlock" style="width: 95%;">
                                                </div>
                                                <div class="large-3 small-6 h5 marg-0 centr-centro-pag">Si una pieza excede</div>
                                                <div class="large-2 small-6">
                                                    <select class="marg-0" name="oldTarifa['.$key.'][volCharges]['.$idConf.'][1]" onchange="uiHelper(34, \'old'.$idConf.'\', this)">';
                                                        $prefVcOps[1]="Peso y Dimensiones (en cm.)";
                                                        $prefVcOps[2]="Dimensiones (en cm.)";
                                                        $prefVcOps[3]="Peso";
                                                        optReload($prefVcOps, $dat[1]); echo'
                                                    </select>
                                                </div>
                                                <div class="large-3 small-6 grid-x" id="meRPVn2_old'.$idConf.'">
                                                    <div class="small-3"><input type="number" placeholder="Al" class="marg-0 displayBlock" name="oldTarifa['.$key.'][volCharges]['.$idConf.'][2][al]" value="'.$dat[2]['al'].'"></div>
                                                    <div class="small-1 h5 marg-0 centr-centro-pag">x</div>
                                                    <div class="small-4"><input type="number" placeholder="An" class="marg-0 displayBlock" name="oldTarifa['.$key.'][volCharges]['.$idConf.'][2][an]" value="'.$dat[2]['an'].'"></div>
                                                    <div class="small-1 h5 marg-0 centr-centro-pag">x</div>
                                                    <div class="small-3"><input type="number" placeholder="L" class="marg-0 displayBlock" name="oldTarifa['.$key.'][volCharges]['.$idConf.'][2][la]" value="'.$dat[2]['la'].'"></div>
                                                </div>
                                                <div class="large-2 small-6 grid-x" id="meRPVn3_old'.$idConf.'">
                                                    <div class="small-8">
                                                        <input type="number" placeholder="Peso máximo (números)" class="marg-0 displayBlock" name="oldTarifa['.$key.'][volCharges]['.$idConf.'][3][val]" value="'.$dat[3]['val'].'">
                                                    </div>
                                                    <div class="small-4">
                                                        <select class="marg-0" name="oldTarifa['.$key.'][volCharges]['.$idConf.'][3][unit]">';
                                                            $units[1]="kg."; $units[2]="g.";
                                                            optReload($units, $dat[3]['unit']); echo'
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>'; $c++;
                                            if ($c > 1){
                                                echo'<button type="button" onclick="killDiv(\'me32o'.$idConf.'\', \'o'.$key.'_3\')" class="remove small-1 red-bg"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button>';
                                            } else{
                                                echo'<button type="button" onclick="addChildren(\'o'.$key.'_3\', 32, 0, '.$key.', '.$lastChildvs.')" class="small-1 green-bg"><img src="'.$assetsLink.'images/plus.svg" style="height: 20px;"></button>';
                                            } echo'
                                        </div>';
                                    } echo'
                                </fieldset>';
                            }
                        } elseif ($content['tp'] == 4){
                            echo'<fieldset style="border: 1.3px solid #fefaff;"><legend class="marg-0" style="font-family: Titillium-Bold; font-size: 1.2em;">Configuración Tarifaria</legend><div class="grid-x"><div class="large-1 small-2 centr-centro-pag"><img src="'.$assetsLink.'images/dollar-sign.svg" style="height:27px; margin-left: 32.5px;"></div><div class="large-3 small-7"><input type="text" placeholder="2.500" name="oldTarifa['.$key.'][basePrice]" value="'.number_format($content['cf']['basePrice'], 0, ',', '.').'" class="marg-0 displayBlock"></div><div class="large-2 small-3 h5 marg-0 centr-centro-pag">Por envío</div><div class="large-1 small-2 centr-centro-pag"><img src="'.$assetsLink.'images/plus.svg" style="height:27px;">&nbsp; &nbsp;<img src="'.$assetsLink.'images/dollar-sign.svg" style="height:27px;"></div><div class="large-2 small-6"><input type="text" placeholder="1.000" name="oldTarifa['.$key.'][extraBulkPrice]" value="'.number_format($content['cf']['extraBulkPrice'], 0, ',', '.').'" class="marg-0 displayBlock"></div><div class="large-3 small-4 h5 marg-0 centr-centro-pag"><center>Por pieza adicional</center></div></div></fieldset>';
                        } elseif ($content['tp'] == 5){ $c=0; echo'
                            <fieldset style="border: 1.3px solid #fefaff;" id="o'.$key.'">
                                <legend class="marg-0" style="font-family: Titillium-Bold; font-size: 1.2em;">Configuración Tarifaria</legend>';
                            $lastChild=array_key_last($content['cf']);
                            foreach ($content['cf'] as $idConf => $dat){ echo'
                                <div class="grid-x" id="meOld'.$idConf.'">
                                    <div class="small-11 grid-x">
                                        <div class="large-2 small-4">
                                            <select class="marg-0" name="oldTarifa['.$key.']['.$idConf.'][cd]" onchange="uiHelper(5, \'o0_'.$idConf.'\', this)">';
                                                $bwOps[1]="Entre"; $bwOps[2]="Sobre";
                                                optReload($bwOps, $dat['cd']); echo'
                                            </select>
                                        </div>
                                        <div class="large-2 small-8 centr-centro-pag">
                                            <img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 27px; margin: 0 4px;">
                                            <input type="text" placeholder="30.000" value="'.number_format($dat['val1'], 0, ',', '.').'" name="oldTarifa['.$key.']['.$idConf.'][val1]" class="marg-0 w-100p displayBlock">
                                        </div>';
                                        if ($dat['cd'] == 1 && !empty($dat['val2'])){ $hid=""; } else{ $hid="display: none !important;"; } echo'
                                        <div class="large-3 small-12 centr-centro-pag" id="o0_'.$idConf.'" style="'.$hid.'">
                                            <span>y</span>
                                            <img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 27px; margin: 0 4px;">
                                            <input type="text" placeholder="50.000" name="oldTarifa['.$key.']['.$idConf.'][val2]" value="'.number_format($dat['val2'], 0, ',', '.').'" class="marg-0 w-80p displayBlock">
                                        </div>
                                        <div class="large-2 small-5 h5 marg-0 centr-centro-pag" style="padding: 6px 0;">el envío cuesta</div>
                                        <div class="large-3 small-7 centr-centro-pag">
                                            <img src="'.$assetsLink.'images/dollar-sign.svg" style="height: 27px; margin: 0 4px;">
                                            <input type="text" placeholder="3.000" name="oldTarifa['.$key.']['.$idConf.'][price]" value="'.number_format($dat['price'], 0, ',', '.').'" class="marg-0 w-100p displayBlock">
                                        </div>
                                    </div>'; $c++;
                                    if ($c > 1){
                                        echo'<button type="button" onclick="killDiv(\'meOld'.$idConf.'\', \'o'.$key.'\')" class="remove small-1 red-bg"><img src="'.$assetsLink.'images/trash-alt.svg" style="height: 15px;"></button>';
                                    } else{
                                        echo'<button type="button" onclick="addChildren(\'o'.$key.'\', 55, 0, '.$key.', '.$lastChild.')" class="small-1 green-bg"><img src="'.$assetsLink.'images/plus.svg" style="height: 20px;"></button>';
                                    } echo'
                                </div>';
                            } echo'
                            </fieldset>';
                        } echo'

                    </div>
                </div>
            </div>';
        }
    } else{ $emptyMsg='Oprime el botón "Agregar tarifa" para configurar tus tasas y bases de cobro de envío.<br>Si tienes dudas, contáctanos 😉.'; }
?></div>
<div id="tarifaEmpty" class="h5 center" style="line-height: 23px;"><?=$emptyMsg?></div>

<?php if (isset($rid)){ echo'<div class="centr-centro-pag" style="justify-content: flex-end !important; margin-top: 20px;"><a onclick="ask4delete()" class="button red-bg" style="font-family: Titillium-Bold;">😨🤯😩 &nbsp; <img src="'.$assetsLink.'images/trash-alt.svg" style="height: 13px; margin-top: -4px;"> Eliminar Servicio &nbsp; 😱😧😰</a></div>
    <script>
        function ask4delete(){
            var ask=confirm("¿Estás segur@?, una vez confirmado la acción no se puede deshacer.");
            if (ask == true){
                window.location.href="?'.$link.'&delete='.urlencode($killKey).'";
            }
        }
    </script>
'; } ?>
</div></div></div></form>

<script>
    nTid=0; function addContainer(){ nTid++;
        var div = document.createElement('div'); div.setAttribute('class', 'acordeon change-Scrolldown');
        div.setAttribute('id', 'nt'+nTid);
        div.innerHTML = '<input type="radio" name="tarifas" id="tar'+nTid+'" checked><label for="tar'+nTid+'" class="acordeon-titulo mix13-bg marg-0"><select class="marg-0" name="newTarifa['+nTid+'][type]" id="tfSelConf[1]['+nTid+']" onchange="tarifaConfigs('+nTid+', 1, this)" style="width: 83% !important;" required><option value="0" disabled selected>-- Seleccionar tarifa --</option><option value="1">Tarifa plana (precio fijo)</option><option value="2">Por peso</option><option value="3">Por piezas, peso y dimensiones</option><option value="4">Por cantidad de piezas/bultos</option><option value="5">Según el monto del pedido (SIN envío)</option></select><button type="button" onclick="killDiv(\'nt'+nTid+'\', \'newTtar\')" class="red-bg" style="width: 7%; height: 39px;"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button><img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down"></label>              <div class="acordeon-content lightdark-bg marg-0"><h5 style="font-family: Titillium-Bold;">Para envíos</h5><div class="grid-x"><div class="large-2 small-3" style="font-size: 1.09em; display: flex !important; align-items: center !important;">Desde</div><div class="large-3 small-9 grid-x"><select name="newTarifa['+nTid+'][from][]" class="small-10 marg-0"><?=optReload4Return($zoneOpts, null, "valueFormat")?></select><button type="button" class="green-bg small-2" style="height: 39px;" onclick="addLocationSp(0, '+nTid+', 1)"><img src="<?=$assetsLink?>images/plus.svg" style="height: 20px;"></button></div><div class="large-7 small-12 grid-x magic-x-slider-container overflow-x-pinkStyle" id="fromExt'+nTid+'"></div></div><div class="grid-x"><div class="large-2 small-3" style="font-size: 1.09em; display: flex !important; align-items: center !important;">Hacia</div><div class="large-3 small-9 grid-x"><select class="small-10 marg-0" name="newTarifa['+nTid+'][to][]"><?=optReload4Return($zoneOpts, null, "valueFormat")?></select><button type="button" class="green-bg small-2" style="height: 39px;" onclick="addLocationSp(1, '+nTid+', 1)"><img src="<?=$assetsLink?>images/plus.svg" style="height: 20px;"></button></div><div class="large-7 small-12 grid-x magic-x-slider-container overflow-x-pinkStyle" id="toExt'+nTid+'"></div></div><hr><div id="newtarConf'+nTid+'"></div></div>';

        document.getElementById('newTtar').appendChild(div);
        document.getElementById('tarifaEmpty').style.setProperty('display', 'none', 'important');
    }

    function killDiv(nomDiv, padre){
        var padre = document.getElementById(padre);
        var matarA = document.getElementById(nomDiv);
        padre.removeChild(matarA);
    }

    function tarifaConfigs(divId, divType, tarifaSel){
        if (divType == 0){ var old='old'; var shortOld='o'; } else { var old='new'; var shortOld='n'; }
        var elementName = old+'tarConf'+divId; //window.alert(elementName);
        var divContainer = document.getElementById(elementName);
        var select=tarifaSel; var selectedOption = select.options[select.selectedIndex].value;

        if (selectedOption == 3){ //peso, piezas y dimensiones
            var confPiezas='<div class="large-4 small-6 mob-marg-top-10px"><label style="font-size: 1.09em; line-height: 22px;"><b>Precio por pieza adicional</b><a class="tipDoor white-font"><img src="<?=$assetsLink?>images/question-circle-white.svg" style="margin-top: -5px;"><span class="dark-font tipContent" style="font-size: .9em;">Si el envío tiene más de 1 pieza/bulto, puedes establecer un recargo fijo por paquete adicional aquí</span></a><div class="grid-x"><div class="large-2 small-3 centr-centro-pag">&nbsp;<img src="<?=$assetsLink?>images/plus.svg" style="height:21px;"> &nbsp;<img src="<?=$assetsLink?>images/dollar-sign.svg" style="height:27px;">&nbsp;</div><div class="large-10 small-9"><input type="text" placeholder="2.500" name="'+old+'Tarifa['+divId+'][configs][3]" class="marg-0 displayBlock"></div></div></label></div>';
        } else{ var confPiezas=''; }
        var confBase='<fieldset style="border: 1.3px solid #fefaff;"><legend class="marg-0" style="font-family: Titillium-Bold; font-size: 1.2em;">Configuración Tarifaria</legend><div class="grid-x"><div class="large-3 small-12"><label style="font-size: 1.09em; line-height: 22px;"><b>Basar en</b><a class="tipDoor white-font"><img src="<?=$assetsLink?>images/question-circle-white.svg" style="margin-top: -5px;"><span class="dark-font tipContent" style="font-size: .9em;">Puedes cálcular tus tarifas según el peso bruto (ej. el que muestra una pesa/balanza) o el peso volumétrico (teórico, se basa en la cantidad de espacio que ocupa el envío)</span></a><div class="grid-x"><div class="small-12 cell"><select class="marg-0" name="'+old+'Tarifa['+divId+'][configs][0]" onchange="uiHelper(23, \'factorSpn_'+divId+'\', this)"><option value="1">Peso bruto</option><option value="2">Peso volumétrico</option><option value="3">Peso que sea mayor</option><option value="4">Peso que sea menor</option></select></div></div></label></div><div class="large-2 small-12 mob-marg-top-10px" id="factorSpn_'+divId+'" style="display: none;"><label style="font-size: 1.09em; line-height: 22px;"><b>Factor</b><a class="tipDoor white-font"><img src="<?=$assetsLink?>images/question-circle-white.svg" style="margin-top: -5px;"><span class="dark-font tipContent" style="font-size: .9em;">Número por el que se divide el volúmen total del envío para obtener el peso volumétrico.<br>Si no lo tienes o no sabes qué es, déjalo en 400<!-- (para envíos internacionales reemplazalo por 5000)-->.</span></a><div class="grid-x"><div class="small-12 cell"><input type="number" class="marg-0 displayBlock" value="400" name="'+old+'Tarifa['+divId+'][configs][1]" placeholder="Factor volumétrico"></div></div></label></div><div class="large-3 small-6 mob-marg-top-10px"><label style="font-size: 1.09em; line-height: 22px;"><b>Precio base</b> <em>(opcional)</em><a class="tipDoor white-font desktop-only" style="visibility: hidden !important;"><img src="<?=$assetsLink?>images/question-circle-white.svg" style="margin-top: -5px;"><span class="dark-font tipContent" style="font-size: .9em;">123</span></a><div class="grid-x"><div class="small-2 centr-centro-pag"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height:27px;"></div><div class="small-10"><input type="text" placeholder="2.500" name="'+old+'Tarifa['+divId+'][configs][2]" class="marg-0 displayBlock"></div></div></label></div>'+confPiezas+'</div></fieldset>';

        var confXPesos='<br><fieldset style="border: 1.3px solid #fefaff;" id="n'+divId+'_2"><legend class="marg-0" style="font-family: Titillium-Bold; font-size: 1.2em;">Criterios de Cobro</legend><div class="grid-x"><div class="small-11 grid-x"><div class="large-3 small-7"><select class="marg-0" name="'+old+'Tarifa['+divId+'][wSentences][0][0]"><option value="1">Por cada</option><option value="2">Si el peso es mayor a</option><option value="3">Si el peso es menor a</option><option value="4">Si el peso es igual a</option></select></div><div class="large-1 small-2"><input type="number" value="1" placeholder="1" name="'+old+'Tarifa['+divId+'][wSentences][0][1]" class="marg-0 displayBlock"></div><div class="large-2 small-3"><select class="marg-0" name="'+old+'Tarifa['+divId+'][wSentences][0][2]"><option value="1">Kilogramos (kg.)</option><option value="2">Gramos (g.)</option></select></div><div class="large-2 small-3 h5 marg-0 centr-centro-pag">El precio</div><div class="large-2 small-4"><select class="marg-0" name="'+old+'Tarifa['+divId+'][wSentences][0][3]"><option value="1">Aumenta</option><option value="2">Disminuye</option><option value="3">Queda en (ignorar precio base, si aplica<!--si fijaste precio base, esta opción hace que considere solo el precio que indiques a continuación-->)</option></select></div><div class="large-2 small-5 centr-centro-pag"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 27px; margin-right: 6px; margin-left: 4px;"><input type="text" placeholder="2.000" name="'+old+'Tarifa['+divId+'][wSentences][0][4]" class="marg-0 displayBlock"></div></div><button type="button" onclick="addChildren(\'n'+divId+'_2\', 21, 1, '+divId+', 0)" class="small-1 green-bg"><img src="<?=$assetsLink?>images/plus.svg" style="height: 20px;"></button></div></fieldset>';

        var confXVol='<br><fieldset style="border: 1.3px solid #fefaff;" id="n'+divId+'_3"><legend class="marg-0" style="font-family: Titillium-Bold; font-size: 1.2em;">Recargos por Volúmen</legend><div class="grid-x"><div class="small-11 grid-x"><div class="large-2 small-12 centr-centro-pag"><img src="<?=$assetsLink?>images/plus.svg" style="height: 21px; margin: 0 4px;"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 27px; margin: 0 4px;"><input type="text" placeholder="1.000" name="'+old+'Tarifa['+divId+'][volCharges][0][0]" class="marg-0 displayBlock" style="width: 95%;"></div><div class="large-3 small-6 h5 marg-0 centr-centro-pag">Si una pieza excede</div><div class="large-2 small-6"><select class="marg-0" name="'+old+'Tarifa['+divId+'][volCharges][0][1]" onchange="uiHelper(34, 0, this)"><option value="1">Peso y Dimensiones (en cm.)</option><option value="2">Dimensiones (en cm.)</option><option value="3">Peso</option></select></div><div class="large-3 small-6 grid-x" id="meRPVn2_0"><div class="small-3"><input type="number" placeholder="Al" class="marg-0 displayBlock" name="'+old+'Tarifa['+divId+'][volCharges][0][2][al]"></div><div class="small-1 h5 marg-0 centr-centro-pag">x</div><div class="small-4"><input type="number" placeholder="An" class="marg-0 displayBlock" name="'+old+'Tarifa['+divId+'][volCharges][0][2][an]"></div><div class="small-1 h5 marg-0 centr-centro-pag">x</div><div class="small-3"><input type="number" placeholder="L" class="marg-0 displayBlock" name="'+old+'Tarifa['+divId+'][volCharges][0][2][la]"></div></div><div class="large-2 small-6 grid-x" id="meRPVn3_0"><div class="small-8"><input type="number" placeholder="Peso máximo (números)" class="marg-0 displayBlock" name="'+old+'Tarifa['+divId+'][volCharges][0][3][val]"></div><div class="small-4"><select class="marg-0" name="'+old+'Tarifa['+divId+'][volCharges][0][3][unit]"><option value="1">kg.</option><option value="2">g.</option></select></div></div></div><button type="button" onclick="addChildren(\'n'+divId+'_3\', 32, 1, '+divId+', 0)" class="small-1 green-bg"><img src="<?=$assetsLink?>images/plus.svg" style="height: 20px;"></button></div></fieldset>';

        if (selectedOption == 1){ //tarifa plana
            divContainer.innerHTML='<fieldset style="border: 1.3px solid #fefaff;"><legend class="marg-0" style="font-family: Titillium-Bold; font-size: 1.2em;">Precio del envío</legend><div class="grid-x"><div class="small-2 centr-centro-pag"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height:27px;"></div><div class="small-5"><input type="text" placeholder="2.000" name="'+old+'Tarifa['+divId+'][price]" class="marg-0 displayBlock"></div><div class="small-5"><select class="marg-0"><option>Pesos</option></select></div></div></fieldset>';
        } else if (selectedOption == 2){ //por peso
            divContainer.innerHTML = confBase+confXPesos;
        } else if (selectedOption == 3){ //peso, piezas y dimensiones
            divContainer.innerHTML = confBase+confXPesos+confXVol;
        } else if(selectedOption == 4){ //POR CANT. PIEZAS
            divContainer.innerHTML='<fieldset style="border: 1.3px solid #fefaff;"><legend class="marg-0" style="font-family: Titillium-Bold; font-size: 1.2em;">Configuración Tarifaria</legend><div class="grid-x"><div class="large-1 small-2 centr-centro-pag"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height:27px; margin-left: 32.5px;"></div><div class="large-3 small-7"><input type="text" placeholder="2.500" name="'+old+'Tarifa['+divId+'][basePrice]" class="marg-0 displayBlock"></div><div class="large-2 small-3 h5 marg-0 centr-centro-pag">Por envío</div><div class="large-1 small-2 centr-centro-pag"><img src="<?=$assetsLink?>images/plus.svg" style="height:27px;">&nbsp; &nbsp;<img src="<?=$assetsLink?>images/dollar-sign.svg" style="height:27px;"></div><div class="large-2 small-6"><input type="text" placeholder="1.000" name="'+old+'Tarifa['+divId+'][extraBulkPrice]" class="marg-0 displayBlock"></div><div class="large-3 small-4 h5 marg-0 centr-centro-pag"><center>Por pieza adicional</center></div></div></fieldset>';
        } else if (selectedOption == 5){ //SEGUN MONTO PED
            divContainer.innerHTML='<fieldset style="border: 1.3px solid #fefaff;" id="n'+divId+'"><legend class="marg-0" style="font-family: Titillium-Bold; font-size: 1.2em;">Configuración Tarifaria</legend><div class="grid-x"><div class="small-11 grid-x"><div class="large-2 small-4"><select class="marg-0" name="'+old+'Tarifa['+divId+'][0][cd]" onchange="uiHelper(5, \''+shortOld+divId+'_0\', this)"><option value="1">Entre</option><option value="2">Sobre</option></select></div><div class="large-2 small-8 centr-centro-pag"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 27px; margin: 0 4px;"><input type="text" placeholder="30.000" name="'+old+'Tarifa['+divId+'][0][val1]" class="marg-0 w-100p displayBlock"></div><div class="large-3 small-12 centr-centro-pag" id="'+shortOld+divId+'_0"><span>y</span><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 27px; margin: 0 4px;"><input type="text" placeholder="50.000" name="'+old+'Tarifa['+divId+'][0][val2]" class="marg-0 w-80p displayBlock"></div><div class="large-2 small-5 h5 marg-0 centr-centro-pag" style="padding: 6px 0;">el envío cuesta</div><div class="large-3 small-7 centr-centro-pag"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 27px; margin: 0 4px;"><input type="text" placeholder="3.000" name="'+old+'Tarifa['+divId+'][0][price]" class="marg-0 w-100p displayBlock"></div></div><button type="button" onclick="addChildren(\''+shortOld+divId+'\', 55, 1, '+divId+', 0)" class="small-1 green-bg"><img src="<?=$assetsLink?>images/plus.svg" style="height: 20px;"></button></div></fieldset>';
        }
    }

    locId=0; function addLocationSp(type, id, divType){ locId++;
        if (divType == 0){ var old='old'; var oN='old'; } else { var old='new'; var oN=''; }
        if (type == 1){ var typeNom='to'; } else if (type == 0){ var typeNom='from'; }
        var divPadre=oN+typeNom+'Ext'+id;

        if (divType == 0){ var old='old'; } else { var old='new'; }

        var div = document.createElement('div');
        div.setAttribute('class', 'large-4 small-6 grid-x magic-x-slider-element');
        div.setAttribute('id', old+typeNom+locId);
        div.innerHTML = '<select class="small-10 marg-0" name="'+old+'Tarifa['+id+']['+typeNom+'][]"><?=optReload4Return($zoneOpts, null, "valueFormat")?></select><button type="button" class="red-bg small-2" style="height: 39px;" onclick="killDiv(\''+old+typeNom+locId+'\', \''+divPadre+'\')"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button>';
        document.getElementById(divPadre).appendChild(div);
    }

    Id=0; suma=0; function addChildren(father, home, divType, divId, lastChild){ Id++; suma++;
        var myId=home+'child'+Id; var div = document.createElement('div');
        div.setAttribute('class', 'grid-x'); div.setAttribute('id', myId);
        var existenceKiller='<button type="button" onclick="killDiv(\''+myId+'\', \''+father+'\')" class="remove small-1 red-bg"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button>';

        if (divType == 0){ var old='old'; var sume=lastChild+suma; } else { var old='new'; var sume=suma; }

        if (home == 21){
            var baby='<div class="small-11 grid-x"><div class="large-3 small-7"><select class="marg-0" name="'+old+'Tarifa['+divId+'][wSentences]['+sume+'][0]"><option value="1">Por cada</option><option value="2">Si el peso es mayor a</option><option value="3">Si el peso es menor a</option><option value="4">Si el peso es igual a</option></select></div><div class="large-1 small-2"><input type="number" value="1" placeholder="1" name="'+old+'Tarifa['+divId+'][wSentences]['+sume+'][1]" class="marg-0 displayBlock"></div><div class="large-2 small-3"><select class="marg-0" name="'+old+'Tarifa['+divId+'][wSentences]['+sume+'][2]"><option value="1">Kilogramos (kg.)</option><option value="2">Gramos (g.)</option></select></div><div class="large-2 small-3 h5 marg-0 centr-centro-pag">El precio</div><div class="large-2 small-4"><select class="marg-0" name="'+old+'Tarifa['+divId+'][wSentences]['+sume+'][3]"><option value="1">Aumenta</option><option value="2">Disminuye</option><option value="3">Queda en (ignorar precio base, si aplica<!--si fijaste precio base, esta opción hace que considere solo el precio que indiques a continuación-->)</option></select></div><div class="large-2 small-5 centr-centro-pag"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 27px; margin-right: 6px; margin-left: 4px;"><input type="text" placeholder="2.000" name="'+old+'Tarifa['+divId+'][wSentences]['+sume+'][4]" class="marg-0 displayBlock"></div></div>';
        } else if (home == 32){
            var baby='<div class="small-11 grid-x"><div class="large-2 small-12 centr-centro-pag"><img src="<?=$assetsLink?>images/plus.svg" style="height: 21px; margin: 0 4px;"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 27px; margin: 0 4px;"><input type="text" placeholder="1.000" name="'+old+'Tarifa['+divId+'][volCharges]['+sume+'][0]" class="marg-0 displayBlock" style="width: 95%;"></div><div class="large-3 small-6 h5 marg-0 centr-centro-pag">Si una pieza excede</div><div class="large-2 small-6"><select class="marg-0" name="'+old+'Tarifa['+divId+'][volCharges]['+sume+'][1]" onchange="uiHelper(34, '+Id+', this)"><option value="1">Peso y Dimensiones (en cm.)</option><option value="2">Dimensiones (en cm.)</option><option value="3">Peso</option></select></div><div class="large-3 small-6 grid-x" id="meRPVn2_'+Id+'"><div class="small-3"><input type="number" placeholder="Al" class="marg-0 displayBlock" name="'+old+'Tarifa['+divId+'][volCharges]['+sume+'][2][al]"></div><div class="small-1 h5 marg-0 centr-centro-pag">x</div><div class="small-4"><input type="number" placeholder="An" class="marg-0 displayBlock" name="'+old+'Tarifa['+divId+'][volCharges]['+sume+'][2][an]"></div><div class="small-1 h5 marg-0 centr-centro-pag">x</div><div class="small-3"><input type="number" placeholder="L" class="marg-0 displayBlock" name="'+old+'Tarifa['+divId+'][volCharges]['+sume+'][2][la]"></div></div><div class="large-2 small-6 grid-x" id="meRPVn3_'+Id+'"><div class="small-8"><input type="number" placeholder="Peso máximo (números)" class="marg-0 displayBlock" name="'+old+'Tarifa['+divId+'][volCharges]['+sume+'][3][val]"></div><div class="small-4"><select class="marg-0" name="'+old+'Tarifa['+divId+'][volCharges]['+sume+'][3][unit]"><option>kg.</option><option>g.</option></select></div></div></div>';
        } else if (home == 55){
            var baby='<div class="small-11 grid-x"><div class="large-2 small-4"><select class="marg-0" name="'+old+'Tarifa['+divId+']['+sume+'][cd]" onchange="uiHelper(5, \''+father+'_'+Id+'\', this)"><option value="1">Entre</option><option value="2">Sobre</option></select></div><div class="large-2 small-8 centr-centro-pag"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 27px; margin: 0 4px;"><input type="text" placeholder="30.000" name="'+old+'Tarifa['+divId+']['+sume+'][val1]" class="marg-0 w-100p displayBlock"></div><div class="large-3 small-12 centr-centro-pag" id="'+father+'_'+Id+'"><span>y</span><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 27px; margin: 0 4px;"><input type="text" placeholder="50.000" name="'+old+'Tarifa['+divId+']['+sume+'][val2]" class="marg-0 w-80p displayBlock"></div><div class="large-2 small-5 h5 marg-0 centr-centro-pag" style="padding: 6px 0;">el envío cuesta</div><div class="large-3 small-7 centr-centro-pag"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 27px; margin: 0 4px;"><input type="text" placeholder="3.000" name="'+old+'Tarifa['+divId+']['+sume+'][price]" class="marg-0 w-100p displayBlock"></div></div>';
        }
        div.innerHTML = baby+existenceKiller;

        document.getElementById(father).appendChild(div);
    }

    function uiHelper(what, where, selection){
        var select=selection; var selectedOption = select.options[select.selectedIndex].value;

        if (what == 5){ //window.alert(where);
            if (selectedOption == 1){ //entre
                document.getElementById(where).style.setProperty('display', 'flex');
            } else if (selectedOption == 2){ //sobre
                document.getElementById(where).style.setProperty('display', 'none', 'important');
            }
        } else if (what == 23){
            if (selectedOption == 1){
                document.getElementById(where).style.display="none";
            } else{
                document.getElementById(where).style.display="flex";
            }
        } else if (what == 34){
            if (selectedOption == 1){
                document.getElementById('meRPVn2_'+where).style.setProperty('display', 'flex');
                document.getElementById('meRPVn3_'+where).style.setProperty('display', 'flex');
            } else if (selectedOption == 2){
                document.getElementById('meRPVn2_'+where).style.setProperty('display', 'flex');
                document.getElementById('meRPVn3_'+where).style.setProperty('display', 'none');
            } else if (selectedOption == 3){
                document.getElementById('meRPVn2_'+where).style.setProperty('display', 'none');
                document.getElementById('meRPVn3_'+where).style.setProperty('display', 'flex');
            }
        }
    }
</script>
</body>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>