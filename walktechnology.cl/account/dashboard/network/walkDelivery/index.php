<?php
$modulo[1]="analytics"; $modulo[2]="security"; $modulo[3]="accounts"; $modulo[4]="zonas";
$modulo[5]="dinero"; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

if (session_logged($_COOKIE['walker_session']) == false){ header("Location: /"); }

$thisProfId=accId_BP(@$_GET['bus'], @$_GET['bridge']); //dejar así o que solo use el personal?? (se supone que solo los usuarios civiles pueden ofrecer el servicio walk delivery)
$sel=null; $itw0=null; $itw1=null; $itw2=null; $itw3=null; $itw4=null; $itw5=null; $itw6=null; $howId=null;
$get=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT * FROM walk_delivery WHERE profile_id='$thisProfId'"));

if ($_POST){
    if (isset($_POST['deliveryZone'])){ $deliveryZone=mysqli_real_escape_string($alienBD, htmlspecialchars($_POST['deliveryZone'])); } else{ $deliveryZone=null; }
    $tarifaCLP=mysqli_real_escape_string($alienBD, htmlspecialchars(moneyFormat(trim($_POST['tarifa']), 0)));
    $method=mysqli_real_escape_string($alienBD, htmlspecialchars($_POST['method']));
    $howId=mysqli_real_escape_string($alienBD, htmlspecialchars(trim($_POST['howId'])));
}

if (!empty($get)){
    if ($_POST){
        if (!isset($_POST['update'])){
            mysqli_query($alienBD, "DELETE FROM walk_delivery WHERE profile_id='$thisProfId'");
            header("Location: ".$_SERVER['REQUEST_URI']."&msg=Te has estás desconectado de Walk Delivery. Si tenías algún pedido activo, recuerda finalizarlo.#");
        } else{
            mysqli_query($alienBD, "UPDATE walk_delivery SET tarifa='$tarifaCLP', delivery_tool='$method', id_note='$howId' WHERE profile_id='$thisProfId'");
            header("Location: ".$_SERVER['REQUEST_URI']."#");
        }
    }
    $estado='<span class="cursiva green" style="font-family: Titillium-Light;">(En línea)</span>';
    $zoneIps=true; $sel="disabled"; $itwName="itw".$get['delivery_tool']; $$itwName="checked";
    $howId=$get['id_note']; $zoneIpsid=$get['zona']; $tarifa=number_format($get['tarifa'], 0, ',', '.');
} else{
    if ($_POST){
        mysqli_query($alienBD, "INSERT INTO walk_delivery (profile_id, zona, tarifa, delivery_tool, id_note) VALUES ('$thisProfId', '$deliveryZone', '$tarifaCLP', '$method', '$howId')");

        header("Location: ".$_SERVER['REQUEST_URI']."#!");
    }
    $estado='<span class="cursiva" style="font-family: Titillium-Light;">(Desconectado)</span>';
    $tarifa=null;
}
$here = "network"; $var = "walkerZone"; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';
if ($mode == "business"){ require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/zoneInBuilding.php'; exit(); /*exit('<script>window.location.href="/account/dashboard/";</script>');*/ } ?>

<div class="medium-container">
    <h2 style="font-family: Titillium-Bold;">WALK DELIVERY <?=$estado?></h2><?php
        if (isset($zoneIps)){
            $wbLink='/account/dashboard/wizard-board/board/?ch=2&mod=wd&'.$bedge_cadena;
            echo'<div class="lightdark-bg" style="padding: 9px 23px; margin-bottom: 23px !important; border-radius: 7px;">
                <label><h3 style="margin: 0 0 5px 0;"><img src="'.$assetsLink.'images/check-circle.svg" style="height: 33px;"><b>&nbsp;¡YA ESTÁS ACTIVO 😄🎉!</b></h3>
                    <!--<h5>Recuerda mantener activas las notificaciones para que puedas recibir pedidos (oprime la campana <img src="'.$assetsLink.'images/bell.svg" style="height: 20px;"> para reactivarlas)</h5>-->
                    <!--<h5>Recuerda mantener activas las notificaciones <img src="'.$assetsLink.'images/bell.svg" style="height: 20px;"> y sincronización de tu correo electrónico.</h5>-->
                    <h5>Recuerda mantener activa la sincronización de tu correo electrónico <img src="'.$assetsLink.'images/bell.svg" style="height: 20px;">.<br>Recuerda revisar todos los encargos en la <a href="'.$wbLink.'" class="subrayado negrita" style="color: deepskyblue;">Wizard Board</a>.</h5>
                </label>
            </div>'; ?>
            <script>
                if (location.hash == "#!") {
                    setTimeout(function(){
                        window.location.href="<?=$wbLink?>";
                    }, 5000); //1000 milisegundos = 1 segundo
                }
            </script><?php
        }
    ?><form action="" method="post" id="xD">
        <div class="grid-x grid-padding-x">
            <div class="large-6 small-12 cell">
                <b class="h5 marg-0">Dónde vas a trabajar</b>
                <select name="deliveryZone" <?=$sel?>><?php
                    if (isset($zoneIps)){
                        echo '<option>'.getZoneNameById($zoneIpsid).'</option>';
                    } else{
                        echo optReload(ZoneSelectOpts(false), getActualZoneId());
                    }
                ?></select>
            </div>
            <div class="large-6 small-12 cell">
                <b class="h5 marg-0">Cuánto vas a cobrar</b>
                <div class="centr-centro-pag">
                    <img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 33px !important; margin-top: -14px !important; margin-left: 6px !important; margin-right: 6px !important;">
                    <input type="text" name="tarifa" value="<?=$tarifa?>" placeholder="1000" required>
                </div>
            </div>
            <div class="large-6 small-12 cell"><?php require "deliveryTools.php"; ?>
                <b class="h5 marg-0">Cómo vas a trabajar</b>
                <div class="magic-x-slider-container overflow-x-pinkStyle w-100p" style="border-radius: 30px !important; margin-bottom: 10px !important;">
                    <input type="radio" id="radio1" name="method" value="0" required <?=$itw0?>>
                    <label class="magic-x-slider-element" style="width: 30%;" for="radio1"><center>
                        <img src="<?=$assetsLink?>images/walking.svg" style="height: 40px; margin-bottom: -6px; margin-top: 6px; display: block;">
                        <?=$dtools[0]?>
                    </center></label>

                    <input type="radio" id="radio2" name="method" value="1" required <?=$itw1?>>
                    <label class="magic-x-slider-element" style="width: 30%;" for="radio2"><center>
                        <img src="<?=$assetsLink?>images/biking.svg" style="height: 40px; margin-bottom: -6px; margin-top: 6px; display: block;">
                        <?=$dtools[1]?>
                    </center></label>

                    <input type="radio" id="radio3" name="method" value="2" required <?=$itw2?>>
                    <label class="magic-x-slider-element" style="width: 30%;" for="radio3"><center>
                        <img src="<?=$assetsLink?>images/motorcycle.svg" style="height: 40px; margin-bottom: -6px; margin-top: 6px; display: block;">
                        <?=$dtools[2]?>
                    </center></label>

                    <input type="radio" id="radio4" name="method" value="3" required <?=$itw3?>>
                    <label class="magic-x-slider-element" style="width: 30%;" for="radio4"><center>
                        <img src="<?=$assetsLink?>images/car.svg" style="height: 40px; margin-bottom: -6px; margin-top: 6px; display: block;">
                        <?=$dtools[3]?>
                    </center></label>

                    <input type="radio" id="radio5" name="method" value="4" required <?=$itw4?>>
                    <label class="magic-x-slider-element" style="width: 40%;" for="radio5"><center>
                        <img src="<?=$assetsLink?>images/truck-pickup.svg" style="height: 40px; margin-bottom: -6px; margin-top: 6px; display: block;">
                        <?=$dtools[4]?>
                    </center></label>

                    <input type="radio" id="radio6" name="method" value="5" required <?=$itw5?>>
                    <label class="magic-x-slider-element" style="width: 40%;" for="radio6"><center>
                        <img src="<?=$assetsLink?>images/shuttle-van.svg" style="height: 40px; margin-bottom: -6px; margin-top: 6px; display: block;">
                        <?=$dtools[5]?>
                    </center></label>

                    <input type="radio" id="radio7" name="method" value="6" required <?=$itw6?>>
                    <label class="magic-x-slider-element" style="width: 40%;" for="radio7"><center>
                        <img src="<?=$assetsLink?>images/truck.svg" style="height: 40px; margin-bottom: -6px; margin-top: 6px; display: block;">
                        <?=$dtools[6]?>
                    </center></label>
                </div>
            </div>
            <div class="large-6 small-12 cell">
                <b class="h5 marg-0">Cómo te pueden identificar</b>
                <textarea name="howId" rows="3" placeholder="Ej. Estoy vestido con parka azul, gorro de lana y botas amarillas. Mi auto es de color gris." required><?=$howId?></textarea>
            </div><?php
            if (isset($zoneIps)) {
                echo'<div class="large-6 small-12 cell">
                    <br><div class="centr-centro-pag">
                        <button type="submit" class="button secondary w-100p marg-0" style="font-family: Titillium-Bold !important; font-size: 1.3em; padding: 11.4px;"><img src="'.$assetsLink.'images/power-off.svg" style="height: 25px; margin-top: -4px;"> DESCONECTARME</button>
                    </div>
                </div>
                <div class="large-6 small-12 cell">
                    <br><div class="centr-centro-pag">
                        <input type="checkbox" id="btn1" name="update" value="upd" onclick="document.getElementById(\'xD\').submit()">
                        <label for="btn1" class=" marg-0 centr-centro-pag w-100p pg-orderbtn" style="font-size: 1.12em; background: transparent !important; color: #fefaff !important; height: 47.9px; border: 1px solid #fefaff; margin-bottom: 13px !important;">GUARDAR CAMBIOS</label>
                    </div>
                </div>';
            } else{
                echo'<div class="small-12 cell">
                    <br><div class="centr-centro-pag">
                        <input type="submit" value="CONECTARME A WALK DELIVERY" class="button secondary w-100p bg-pan-right bg-gradient-hor white-font marg-0" style="font-family:Titillium-Bold !important; font-size: 1.3em;">
                    </div>
                    <h6 class="center" style="margin-bottom: 5px;"><b><u>IMPORTANTE:</u></b> <em>Al conectarte confirmas que la información ingresada es correcta y que entiendes cómo funciona el servicio</em>.</h6>
                </div>';
            }
        ?></div>
    </form>
</div>
<!-- FIN DEL CUERPO -->
</div> </div> </body>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>