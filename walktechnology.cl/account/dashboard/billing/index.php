<?php
$extract_get = 0; $extract_post = 0; $extract_order="core";
$modulo[1] = "analytics"; $modulo[2] = "security"; $modulo[3] = "accounts";
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

$acid=accId_BP(@$_GET['bus'], @$_GET['bridge']);

if (!empty($_POST['factData'])){
    $finfo=mysqli_real_escape_string($accBD, json_encode($_POST['factData']));
    if (mysqli_query($accBD, "UPDATE accounts SET fact_info='$finfo' WHERE wid='$acid'")){
        $msg="Los datos de facturación han sido actualizados exitosamente.";
    } else{ $msg="Ha ocurrido un error al actualizar los datos de facturación, intenta nuevamente más tarde"; }
}

$ginfo=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT subscription, fact_info FROM accounts WHERE wid='$acid'")); $finf=json_decode(@$ginfo['fact_info'], true, 512, JSON_BIGINT_AS_STRING);
$here = "billing"; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

if ($mode == "business"){
} elseif ($mode == "persona"){
} 
?>

<div class="medium-container">
    <div class="grid-x">
        <div class="large-8 small-12" style="padding: 7px;">
            <h3 style="display: inline-block; font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/handshake-white.svg" style="height: 34px; margin-top: -4px;"> &nbsp;Mis Tarifas&nbsp;</h3>
            <a class="tipDoor">
                <img src="<?=$assetsLink?>images/question-circle-white.svg" style="margin-top: -9px;">
                <span class="dark-font tipContent">Si tienes un acuerdo de tarifas activo, los valores aplicables a tu cuenta se mostrarán aquí.</span>
            </a><?php
            $result = array(); //reemplazar paylink.walktechnology.cl por la ip de ese servidor
            $ch = curl_init("ip.paylink/getTarifas.php");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, "acc=".$account);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            $result = curl_exec($ch);
            curl_close($ch);
            $result = json_decode($result, true, 512, JSON_BIGINT_AS_STRING);
            //print_r($result); ?>
            <ul class="chevron2right-list" style="font-size: 1.24em !important;">
                <li><b>Productos:</b> <em><?=($result['pr']*100)?>%</em></li>
                <li><b>Servicios:</b> <em><?=($result['sv']*100)?>%</em></li>
                <li><b>Servicios de Envío:</b> <em><?=($result['ss']*100)?>%</em></li>
                <li><b>Walk Delivery:</b> <em><?=($result['wd']*100)?>%</em></li>
                <li><b>Enlaces de Pago:</b> <em><?=($result['pl']*100)?>%</em></li>
            </ul>

            <!--<h3 style="display: inline-block;"><img src="<?=$assetsLink?>images/rocket.svg" style="height: 34px; margin-top: -4px;"> &nbsp;Información de tu plan&nbsp;</h3>
            <a class="tipDoor">
                <img src="<?=$assetsLink?>images/question-circle-white.svg" style="margin-top: -9px;">
                <span class="dark-font tipContent">Lo puedes actualizar ahora mismo. Si ya tenías un plan pagado activo, solo pagarás la diferencia del que quieres actualizar, o bien, quedará como saldo a favor (siempre que no hayan transcurrido más de 10 días) si decides bajar a un plan más barato.</span>
            </a>
            <div class="grid-x">
                <div class="medium-4 small-12" style="padding: 2px;">
                    <div class="card shadow white-font mix10-bg">
                        <center>
                            <img src="<?=$assetsLink?>images/user-astronaut.svg" style="height: 57px;">
                            <h4>PLAN <u><b>WALKER</b></u></h4>
                            <h5 style="margin-top: -12px;"><b>¡GRATIS!</b></h5>
                        </center>

                        <div class="plan-char">Característica 1</div>
                        <div class="plan-char">Característica 2</div>
                        <div class="plan-char">Característica 3</div>

                        <a class="w-100p shadow plan-btn plan-btn-disabled">YA TIENES ESTE PLAN</a>
                    </div>
                </div>
                <div class="medium-4 small-12" style="padding: 2px;">
                    <div class="card shadow white-font mix10-bg">
                        <center>
                            <img src="<?=$assetsLink?>images/user-astronaut.svg" style="height: 57px;">
                            <h4 style="line-height: 23px; margin-bottom: 1.2rem;">PLAN <u><b>EMPERADOR</b></u></h4>
                            <h5 style="margin-top: -12px;"><b>$2.990 al mes</b></h5>
                        </center>

                        <div class="plan-char">Prioridad Media</div>
                        <div class="plan-char">Característica 2</div>
                        <div class="plan-char">Característica 3</div>
                        <div class="plan-char">Característica 3</div>

                        <a href="chPlan.php?to=<?php //urlencode(base64_encode(2)) ?>" class="w-100p shadow plan-btn">¡QUIERO ESTE PLAN!</a>
                    </div>
                </div>
                <div class="medium-4 small-12" style="padding: 2px;">
                    <div class="card shadow white-font mix10-bg">
                        <center>
                            <img src="<?=$assetsLink?>images/user-astronaut.svg" style="height: 57px;">
                            <h4 style="line-height: 23px; margin-bottom: 1.2rem;">PLAN <u><b>ILLUMINATI</b></u></h4>
                            <h5 style="margin-top: -12px;"><b>$4.990 al mes</b></h5>
                        </center>

                        <div class="plan-char">Ejecutivo Personal</div>
                        <div class="plan-char">Prioridad Máxima</div>
                        <div class="plan-char">Descuentos Exclusivos</div>
                        <div class="plan-char">Característica 3</div>
                        <div class="plan-char">Característica 3</div>

                        <a href="chPlan.php?to=<?php //urlencode(base64_encode(3)) ?>" class="w-100p shadow plan-btn">¡QUIERO ESTE PLAN!</a>
                    </div>
                </div>
            </div>-->
        </div>
        <div class="large-4 small-12"><form action="" method="post">
            <h3 style="display: inline-block; line-height: 33px; font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/file-invoice.svg" style="height: 34px; margin-top: -4px;"> &nbsp;Datos para Facturación&nbsp;
                <a class="tipDoor">
                    <img src="<?=$assetsLink?>images/question-circle-white.svg" style="margin-top: -3px;">
                    <span class="dark-font tipContent" style="font-size: 0.63em;">Los usaremos cuando quieras que emitamos factura en vez de boleta al finalizar tu pedido (los puedes cambiar "sobre la marcha").</span>
                </a>
            </h3>
            <input type="text" name="factData[rut]" placeholder="RUT" value="<?=@$finf['rut']?>" style="margin-bottom:  11px; border-radius: 4px;">
            <input type="text" name="factData[rs]" placeholder="Razón Social" value="<?=@$finf['rs']?>" style="margin-bottom:  11px; border-radius: 4px;">
            <input type="text" name="factData[giros]" placeholder="Giro/s" value="<?=@$finf['giros']?>" style="margin-bottom:  11px; border-radius: 4px;">
            <input type="text" name="factData[tel]" placeholder="Teléfono" value="<?=@$finf['tel']?>" style="margin-bottom:  11px; border-radius: 4px;">
            <input type="text" name="factData[dir]" placeholder="Dirección" value="<?=@$finf['dir']?>" style="margin-bottom:  11px; border-radius: 4px;">
            <input type="text" name="factData[comuna]" placeholder="Comuna" value="<?=@$finf['comuna']?>" style="margin-bottom:  11px; border-radius: 4px;">
            <input type="text" name="factData[ciudad]" placeholder="Ciudad" value="<?=@$finf['ciudad']?>" style="margin-bottom:  11px; border-radius: 4px;">
            
            <input type="submit" class="button secondary searcherbtns-formato w-100p bold" style="border-radius: 30px; margin-bottom: 0px; margin-top: 15px;" value="ACTUALIZAR INFORMACIÓN">
        </form></div>
    </div><br>
</div>

        </div>
    </div>
</body>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>