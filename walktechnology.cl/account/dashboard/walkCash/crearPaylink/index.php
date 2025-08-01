<?php
$bsP1='background: url('; $bsP2='images/450.jpg'; $bsP3='); background-size: cover;';
$bodyStyle="imageFix";
$here = "wcash"; $var="add"; $wcashMode = true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

if (@$_GET['st'] == "pl" && !empty($_POST['amount']) && is_numeric($_POST['amount']) && $_POST['amount'] > 0){
    $extract_get=0; $extract_post=0; $extract_order="core"; $modulo[1]="accounts";  $modulo[2]="dinero";
    require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

    $acc=encode($acid); //accId_BP(@$_GET['bus'], @$_GET['bridge'])
    $amount=moneyFormat($_POST['amount'], 0);

    $ch = curl_init("ip.paylink/new_rq_Abono.php");
    curl_setopt($ch, CURLOPT_POSTFIELDS, "tp=pl&amount=".$amount."&acc=".$acc);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_VERBOSE, 0);
    $result = curl_exec($ch);
    curl_close($ch);
}

//OBTENER TARIFAS SOLO COMO INFORMACIÓN PARA EL USUARIO
    $tarifas = array(); //reemplazar paylink.walktechnology.cl por la ip de ese servidor
    $ch = curl_init("ip.paylink/getTarifas.php");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, "acc=".$acid);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    $tarifas = curl_exec($ch);
    curl_close($ch);
    $tarifas = json_decode($tarifas, true, 512, JSON_BIGINT_AS_STRING);

//MOSTRAR INTERFAZ
if (!empty(@$result) && @$result != -1){ ?>
    <div class="medium-container" style=" opacity: 0.9;">
        <h1 style="font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/check-circle.svg" style="height: 57px;margin-top: -5px;">&nbsp;¡LISTO!</h1>
        <hr style="min-width: 100% !important; background: #fefaff;">

        <div style="padding: 19px;">
            <h2 class="marg-0">Copia el siguiente enlace y envíaselo a quien le quieras cobrar</h2>
            <h5 class="bold">Recuerda que del monto pagado descontaremos una comisión del <?=($tarifas['pl']*100)?>%.</h5><br>
            <div style="background: aquamarine; width: fit-content; padding: 16px 17px; color: black; font-size: 1.19em;">walktechnology.cl/s?pl=<?=$result?></div>
        </div>
    </div><?php
} else{ 
    if (@$result == -1){ ?><script>alert("Ha ocurrido un error al generar el enlace, por favor intenta nuevamente.");</script><?php } ?>
    <div class="medium-container" style=" opacity: 0.9;">
        <h1>CREAR ENLACE DE PAGO</h1>
        <hr style="min-width: 100% !important; background: #fefaff;">

        <div style="padding: 19px;">
            <h2 class="marg-0">Ingresa el monto que deseas cobrar</h2>
            <h5 class="bold">IMPORTANTE: Del monto a cobrar, descontaremos una comisión del <?=($tarifas['pl']*100)?>% (IVA exento).</h5><br>
            <form action="?st=pl&<?=$bedge_cadena?>" method="post">
                <img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 33px; display: inline-block; margin-top: -5px;"> &nbsp; <input type="number" class="mob-w-80p" placeholder="Ej.: 20.000" name="amount" id="amount" style="width: 360px; display: inline-block;" step="any" required><!-- oninput="checkAmount(this)"-->
                <input type="submit" class="cashflow-btn white-font" value="Continuar" style="display: block; font-size: 1.7em; padding: 3px 17px; border-radius: 35px;">
            </form>
        </div>
    </div>
<?php } ?>
</body>
<script>
    <?php require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/filterInput_Numeros.js"; ?>
    function checkAmount(inp){
        var entry=inp.value; //entry=entry.replace(/\,/g,''); entry=entry.replace(/\./g,'');
        var formatedEntry=Numeros(entry);
        document.getElementById("amount").value=formatedEntry;
    }
</script>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>