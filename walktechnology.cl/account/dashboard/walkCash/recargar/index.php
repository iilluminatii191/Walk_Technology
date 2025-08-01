<?php
if (@$_GET['st'] == "r" && !empty($_POST['amount']) && is_numeric($_POST['amount'])){
    $extract_get=0; $extract_post=0; $extract_order="core"; $modulo[1]="accounts";  $modulo[2]="dinero";
    require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

    $acc=accId_BP(@$_GET['bus'], @$_GET['bridge']);
    $amount=moneyFormat($_POST['amount'], 0);

    $ch = curl_init("ip.paylink/new_rq_Abono.php");
    curl_setopt($ch, CURLOPT_POSTFIELDS, "tp=ab&amount=".$amount."&acc=".encode($acc));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_VERBOSE, 0);
    $result = curl_exec($ch);

    curl_close($ch);

    header("Location: //paylink.walktechnology.cl/?k=".$result); exit();
}

$bsP1='background: url('; $bsP2='images/450.jpg'; $bsP3='); background-size: cover;';
$bodyStyle="imageFix";
$here = "wcash"; $var="add"; $wcashMode = true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';
?>

<div class="medium-container" style=" opacity: 0.9;">
    <h1>AÑADIR FONDOS</h1>
    <hr style="min-width: 100% !important; background: #fefaff;"><?php

    $result = array(); //reemplazar paylink.walktechnology.cl por la ip de ese servidor
    $ch = curl_init("ip.paylink/getTarifas.php");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, "acc=".$acid);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    $result = curl_exec($ch);
    curl_close($ch);
    $result = json_decode($result, true, 512, JSON_BIGINT_AS_STRING);

    ?><div style="padding: 19px;">
        <h2 class="marg-0">Ingresa el monto que deseas añadir a tu cuenta</h2>
        <h5 class="bold">IMPORTANTE: Por cada recarga se realizará el cargo de una comisión del <?=($result['pl']*100)?>% (IVA exento).</h5><br>
        <form action="?st=r&<?=$bedge_cadena?>" method="post">
            <img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 33px; display: inline-block; margin-top: -5px;"> &nbsp; <input type="number" class="mob-w-80p" placeholder="Ej.: 20000" name="amount" id="amount" style="width: 360px; display: inline-block;" autocomplete="off" step="any" required><!-- oninput="checkAmount(this)"-->
            <input type="submit" class="cashflow-btn white-font" value="Continuar" style="display: block; font-size: 1.7em; padding: 3px 17px; border-radius: 35px;">
        </form>
    </div>
</div>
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