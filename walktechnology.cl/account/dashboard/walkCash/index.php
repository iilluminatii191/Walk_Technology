<?php
$bsP1='background: linear-gradient(rgb(24 6 46 / 4%),rgba(24, 6, 46,0.6)), url(';
$bsP2='images/1417.jpg';
$bsP3='); background-size: cover; background-position: left !important; background-attachment: fixed !important;';
$bodyStyle="imageFix";
$here = "wcash"; $wcashMode = true; $js[1]="zepto";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

$account=mysqli_real_escape_string($accBD, $acid);
if ($account == 0){  exit(); }
//$sandia=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cache FROM accounts WHERE wid='$account'"));
//$cache=json_decode($sandia['cache'], true, 512, JSON_BIGINT_AS_STRING); unset($sandia);
//$saldoCache=@$cache['wcash'];

$ch = curl_init("ip.paylink/getSaldo.php");
curl_setopt($ch, CURLOPT_POSTFIELDS, "acc=".$acid); //http_build_query
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_VERBOSE, 0);
$result = json_decode(curl_exec($ch), true, 512, JSON_BIGINT_AS_STRING);
curl_close($ch); //print_r($result);

$saldo='$ '.number_format(@$result['r'], 0, ',', '.');
if (isset($result['e'])){
    foreach ($result['e'] as $k => $e) {
        if ($e == "sdpum"){
            $saldo="Contáctanos 🤐"; break;
        } elseif ($e == "isd"){
            $saldo="Contáctanos 🤐"; break;
        } elseif ($e == "sd-rbf"){
            $saldo="Contáctanos 🤐"; break;
        } elseif ($e == "bord"){ //error improbable. Si ocurre, hacerse el morido (lenguita afuera)
            $saldo="Contáctanos 🤐"; break;
        } elseif ($e == "sde"){
            $saldo="Contáctanos 🤐"; break;
        } elseif ($e == "ddem"){
            $saldo="Contáctanos 🤐"; break;
        }
    }
}

?><style>.acordeon input:checked ~ .acordeon-content{ height: 176px !important; }</style>
<div class="medium-container" style=" opacity: 0.9;"><div class="grid-x">
    <div class="large-4 medium-5 small-12"><div style="position: sticky; top: 130px;">
        <div class="dark-font" style="font-size: 2.5em;padding: 17px;border: solid #fefaff;background-color: greenyellow;border-radius: 12px;line-height: 40px;">
            <div>
                <span style="font-family: Titillium-Bold;">Saldo Actual</span>
                <a class="tipDoor desktop-only" style="font-size: 0.34em !important;">
                    <img src="<?=$assetsLink?>images/question-circle-dark.svg" style="height: 29px; margin-top: -20px;">
                    <span class="dark-font tipContent">El monto indicado es el saldo que se encuentra DISPONIBLE y LIBERADO para ser utilizado ahora mismo. No contempla movimientos tales como pendientes, en revisión, declinados, etc. Comisiones o cargos asociados a los movimientos ya están descontados.</span>
                </a>
            </div>
            <div style="text-align: right;"><span style="font-family: Titillium-Bold;"><?=$saldo?></span></div>
        </div>
        
        <div style="font-size: 1.37em; padding: 11px; border: solid 2px #fefaff; margin: 12px; background-color: limegreen;">
            <form id="cartolaForm">
                <div class="grid-x grid-padding-x">
                    <div class="small-2 right-align">
                        <select name="mes" class="marg-0" style="text-align-last: center;font-family: Titillium-Light;"><?php
                            $meses[1]="01"; $meses[2]="02"; $meses[3]="03"; $meses[4]="04";
                            $meses[5]="05"; $meses[6]="06"; $meses[7]="07"; $meses[8]="08";
                            $meses[9]="09"; $meses[10]="10"; $meses[11]="11"; $meses[12]="12";
                            
                            optReload($meses, date("m"));
                        ?></select>
                    </div>
                    <div class="small-3 right-align">
                        <select name="ano" class="marg-0" style="text-align-last: center;font-family: Titillium-Light;"><?php $year=date("Y");
                            for ($c=0; $year > 2020; $c++){ 
                                if ($c == 0){
                                    $opts[$year]=$year;
                                } else{
                                    $year=$year-1;
                                    $opts[$year]=$year;
                                }
                            }
                        
                            optReload($opts, date("Y"));
                        ?></select>
                    </div>
                    <div class="small-7 centr-centro-pag cell cellright-0">
                        <input type="hidden" name="bus" value="<?=urlencode(@$_GET['bus'])?>">
                        <input type="hidden" name="bridge" value="<?=urlencode(@$_GET['bridge'])?>">
                        <button type="button" class="button secondary w-100p marg-0" onclick="consultarCartola()" style="padding: 9px; font-size: .83em; font-family: 'Titillium-Light';">Ver cartola</button>
                    </div>
                </div>
            </form>
        </div>
        
        <div style="font-size: 1.37em; padding: 11px; margin: 14px;">
            <a href="recargar/?<?=$bedge_cadena?>" class="center">
                <div class="cashflow-btn white-font bold" style="/*background-color: greenyellow;*/">
                    <img src="<?=$assetsLink?>images/plus-circle.svg" style="height: 25px; margin-top: -4px;">&nbsp; Añadir Fondos
                </div>
            </a>
            <a href="retirar/?<?=$bedge_cadena?>" class="center">
                <div class="cashflow-btn white-font bold" style="/*background-color: greenyellow;*/">
                    <img src="<?=$assetsLink?>images/minus-circle.svg" style="height: 25px; margin-top: -4px;">&nbsp; Solicitar Retiro de Fondos
                </div>
            </a>
            <a href="crearPaylink/?<?=$bedge_cadena?>" class="center">
                <div class="cashflow-btn white-font bold" style="/*background-color: greenyellow;*/">
                    <img src="<?=$assetsLink?>images/money-check-alt.svg" style="height: 25px; margin-top: -4px;">&nbsp; Crear Enlace de Pago
                </div>
            </a>
        </div>
    </div></div>
    <!--<hr style="margin: 0; min-width: 100% !important; background: #fefaff;"><br>-->
    <div class="large-8 medium-7 small-12 desk-cell medium-cell" style="margin: -9px 0; display: inline-block;" id="cartola-loading">
        <div class="centr-centro-pag">
            <img src="<?=$assetsLink?>infinity-loader.svg">
        </div>
        <center><span style="font-family: Titillium-Bold; font-size: 1.9em; margin-top: -39px; display: block;">Cargando...</span></center>
    </div>
    <div class="large-8 medium-7 small-12 desk-cell medium-cell" style="margin: -9px 0; display: none;" id="cartola"></div>
</div></div>
</body>
<script>
    function consultarCartola(){
        $.ajax({
            type: 'POST', 
            url: 'getCartola.php',
            data: $('#cartolaForm').serialize(),
            beforeSend: function () {
                document.getElementById("cartola").style.display="none";
                document.getElementById("cartola-loading").style.display="inline-block";
            },
            success: function (data){
                $("#cartola").html(data);
                document.getElementById("cartola-loading").style.display="none";
                document.getElementById("cartola").style.display="inline-block";
//BORRAR!!!!! (SOLO PARA DEMO A INVERSIONISTAS)
                $("#cartola").html('<div class="oneMovement-cartola"><div class="grid-x grid-padding-x"style="margin-bottom:13px;padding-top:7px"><div class="cell centr-centro-pag large-1 small-2"><img src="<?=$assetsLink?>images/plus-circle.svg"style="width:83%"></div><div class="cell large-7 small-10"><div class="ellipsis-break"style="font-size:1.64em">Compra (Pedido #111)</div><span style="font-size:1.15em;font-family:Titillium-Thin">01-02-2023 18:10hrs.</span></div><div class="cell centr-centro-pag large-4 small-12"style="font-size:2.3em;justify-content:flex-end!important">+ $999.999</div></div><div class="acordeon change-Scrolldown"><input id="fkay0"name="f-acordeons"type="radio"> <label class="acordeon-titulo marg-0"for="fkay0"style="border-bottom-left-radius:12px;border-bottom-right-radius:12px">Ver Detalles del Movimiento <img src="<?=$assetsLink?>images/chevron-circle-down.svg"class="ac-lab-down toReplace"></label><div class="acordeon-content move-pargin white-font"><div class="grid-x"><div class="small-12 large-6"><div class="grid-x"><div class="small-6 bold">N° de Movimiento</div><div class="small-6 cursiva">19</div><div class="small-6 bold">Tipo de Movimiento</div><div class="small-6 cursiva">Abono</div><div class="small-6 bold">Estado</div><div class="small-6 cursiva">Autorizado</div><div class="small-6 bold">Ejecutado por</div><div class="small-6 cursiva">Juanito Pérez</div></div></div><div class="small-12 large-6"><div class="grid-x"><div class="small-6 bold">Comisión</div><div class="small-6 cursiva">$1.200</div></div></div></div></div></div></div>');
/////HASTA AQUÍ!!!
            },
            error: function (data){
                alert("Ha ocurrido un error al consultar la cartola solicitada, por favor intenta nuevamente. Si el problema persiste, ponte en contacto con nosotros.");
                document.getElementById("cartola-loading").style.display="none";
                document.getElementById("cartola").style.display="inline-block";
            }
        });
    }
    consultarCartola();

    function moreInfo(moveId, key){
        $.ajax({
            type: 'POST', 
            url: 'getInfo.php?move='+moveId+'&bus=<?=urlencode(@$_GET['bus'])?>&bridge=<?=urlencode(@$_GET['bridge'])?>',
            data: null,
            beforeSend: function () {
                document.getElementById("button-f"+key).setAttribute("style", "display: none !important;");
                document.getElementById("loading-f"+key).setAttribute("style", "display: flex !important;");
                document.getElementById("details-f"+key).setAttribute("style", "display: none !important;");
            },
            success: function (data){
                $("#details-f"+key).html(data);
                document.getElementById("loading-f"+key).setAttribute("style", "display: none !important;");
                document.getElementById("details-f"+key).setAttribute("style", "display: block !important;")
                document.getElementById("button-f"+key).setAttribute("style", "display: none !important;");
            },
            error: function (data){
                alert("Ha ocurrido un error al consultar la información del movimiento seleccionado. Contactanos si tienes dudas.");
                document.getElementById("loading-f"+key).setAttribute("style", "display: none !important;");
                document.getElementById("details-f"+key).setAttribute("style", "display: none !important;");
                document.getElementById("button-f"+key).setAttribute("style", "display: flex !important;");
            }
        });
    }
</script><?php
if (is_numeric(@$result['r'])){
    $sandia=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cache FROM accounts WHERE wid='$account'"));
    $cache=json_decode($sandia['cache'], true, 512, JSON_BIGINT_AS_STRING); unset($sandia);
    $cache['wcash']=@$result['r'];
    $cache=mysqli_real_escape_string($accBD, json_encode($cache));
    mysqli_query($accBD, "UPDATE accounts SET cache='$cache' WHERE wid='$account'");
}

require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php';
?>