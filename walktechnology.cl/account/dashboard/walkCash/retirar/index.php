<?php $transactions=true; $js[1]="zepto";
$bsP1='background: url('; $bsP2='images/450.jpg'; $bsP3='); background-size: cover;';
$bodyStyle="imageFix";
$here = "wcash"; $var="add"; $wcashMode = true; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php'; ?>
<div class="medium-container" style=" opacity: 0.9;">
    <h1>SOLICITAR RETIRO DE FONDOS</h1>
    <hr style="min-width: 100% !important; background: #fefaff;">

    <div style="padding: 19px;"><form id="rForm">
        <!-- P1 -->
        <h2 class="marg-0"><span class="bold">Paso 1:</span> Ingresa el monto que deseas retirar</h2>
        <h5 class="bold">IMPORTANTE: El monto será redondeado si colocas un valor decimal (con coma)</span>.</h5><br>
        
        <img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 33px; display: inline-block; margin-top: -5px;"> &nbsp; <input type="text" class="mob-w-80p" placeholder="Ej.: 20000" name="amount" id="amount" style="width: 360px; display: inline-block;" autocomplete="off" step="any" required><!-- oninput="checkAmount(this)"-->
        <div id="amountMsg" style="color: #ff5475;font-size: 1.23em;font-family: Titillium-Bold;"></div>
        
        <!-- P2 -->
        <br><br><h2 class="marg-0">
            <span class="bold">Paso 2:</span>
            Indícanos tus datos bancarios
            
            <a class="tipDoor">
                <img src="<?=$assetsLink?>images/question-circle-white.svg" style="height: 33px;">
                <span class="dark-font tipContent" style="font-size: .6em !important; line-height: 33px;">Este dato es necesario para que podamos enviar el monto solicitado a través de una transferencia electrónica de fondos.<!-- Si no dispones de una cuenta, o no deseas que realizemos una transferencia, ponte en contacto con nosotros.--></span>
            </a>
        </h2><br>
        
        <div class="grid-x grid-padding-x" style="font-size: 1.2em;">
            <div class="large-3 medium-6 small-12 cell bold">
                Banco
            </div>
            <div class="large-3 medium-6 small-12 cell">
                <select name="bcData[bco]" required>
                    <option value="1">BANCO ESTADO</option>
                    <option value="2">BANCO DE CHILE</option>
                    <option value="3">BANCO INTERNACIONAL</option>
                    <option value="4">SCOTIABANK-DESARROLLO</option>
                    <option value="5">BANCO DE CREDITO E INVERSIONES (BCI)</option>
                    <option value="6">CORP-BANCA</option>
                    <option value="7">BICE</option>
                    <option value="8">HSBC BANK CHILE</option>
                    <option value="9">BANCO SANTANDER</option>
                    <option value="10">BANCO ITAU</option>
                    <option value="11">MUFG BANK, LTD.</option>
                    <option value="12">BANCO SECURITY</option>
                    <option value="13">BANCO FALABELLA</option>
                    <option value="14">BANCO RIPLEY</option>
                    <option value="15">BANCO CONSORCIO</option>
                    <option value="16">BANCO BBVA</option>
                    <option value="17">COOPEUCH</option>
                    <option value="18">PREPAGO LOS HEROES</option>
                    <option value="19">PREPAGO TENPO</option>
                </select>
            </div>
            <div class="large-3 medium-6 small-12 cell bold">
                Tipo de Cuenta
            </div>
            <div class="large-3 medium-6 small-12 cell">
                <select name="bcData[ntp]" required>
                    <option value="1">Cuenta Vista</option>
                    <option value="2">Cuenta Corriente</option>
                    <option value="3">Cuenta de Ahorro</option>
                </select>
            </div>
            <div class="large-3 medium-6 small-12 cell bold">
                N° de Cuenta
            </div>
            <div class="large-3 medium-6 small-12 cell">
                <input name="bcData[ncta]" type="number" required>
            </div>
            <div class="large-3 medium-6 small-12 cell bold">
                Nombre
            </div>
            <div class="large-3 medium-6 small-12 cell">
                <input name="bcData[nm]" type="text" required>
            </div>
            <div class="large-3 medium-6 small-12 cell bold">
                RUN
            </div>
            <div class="large-3 medium-6 small-12 cell">
                <input name="bcData[nid]" type="text" required>
            </div>
            <div class="large-3 medium-6 small-12 cell bold">
                Correo Electrónico
            </div>
            <div class="large-3 medium-6 small-12 cell">
                <input name="bcData[mail]" type="email">
            </div>
        </div>

        <!-- P3 -->
        <br><br><h2 class="marg-0"><span class="bold">Paso 3:</span> Verificación de Seguridad</h2>
        <h5 class="bold">Oprime el botón "Enviar código" para que enviemos al correo electrónico registrado en la cuenta un código de autorización de retiro</span>. Si no lo recibes de inmediato, revisa la carpeta de spam, promociones, etc. Puede tardar hasta 5 minutos en llegar.</h5><br>
        <div class="grid-x grid-padding-x">
            <div class="large-4 medium-6 small-12 cell" style="line-height: 23px;">
                <div class="centr-centro-pag"><button type="button" onclick="sendCode()" id="sendCodeBtn" class="button secondary w-80p mob-w-100p marg-0" style="border-radius: 50px; font-family: GlacialIndifference-Regular; font-size: 1.03em; padding: 9px;"><img src="<?=$assetsLink?>images/envelope-dark.svg" style="height: 23px;margin-top: -3px;">&nbsp; Enviar código</button></div>
                <div id="codeSendingMsg" style="font-size: 1.19em; padding-top: 4%; color: aliceblue; text-align: center;"></div>
                <div id="terminal"></div>
            </div>
            <div class="large-3 medium-6 small-12 cell" style="display: none !important;" id="vf1">
                <div class="centr-centro-pag"><input type="number" class="mob-w-80p marg-0" placeholder="12345678" name="verifCode" id="verifCode" style="width: 360px; display: inline-block;"></div>
                <div id="codeApprovalMsg" style="font-size: 1.19em; padding-top: 4%; color: aliceblue; text-align: center;"></div>
                <div id="terminal2"></div>
            </div>
            <div class="large-5 small-12 cell centr-centro-pag" style="display: none !important;" id="vf2"><button type="button" id="confirmBtn" onclick="confirmWtd()" class="cashflow-btn marg-0 white-font" style="display: block; font-size: 1.5em; padding: 7px 17px; border-radius: 35px;">Confirmar Retiro de Fondos</button></div>
        </div>
    </form></div>
</div>
</body>
<script>
    var topeSaldo=<?=ww_checkSaldoCache($acid)?>;

    <?php require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/filterInput_Numeros.js"; ?>
    <?php require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/formatNumber.js"; ?>

    function checkAmount(inp){
        var entry=inp.value; entry=entry.replace(/\,/g,''); entry=entry.replace(/\./g,'');
        var formatedEntry=Numeros(entry);

        if (formatedEntry > topeSaldo){
            document.getElementById("amountMsg").innerHTML="El monto a retirar no debe exceder el saldo disponible en la cuenta ("+formatNumber.new(topeSaldo, "$")+").";
            document.getElementById("amount").value=topeSaldo;
        } else{
            document.getElementById("amount").value=formatedEntry;
            document.getElementById("amountMsg").innerHTML="";
        }
    }

    function sendCode(){
        $.ajax({
            type: 'POST', 
            url: 'sendCode.php?<?=$bedge_cadena?>',
            data: null,
            beforeSend: function () {
                document.getElementById("codeSendingMsg").innerHTML="Enviando código de verificación...";
            },
            success: function (data){
                document.getElementById("sendCodeBtn").setAttribute("disabled", "");
                $("#terminal").html(data);
                setTimeout(function(){
                    document.getElementById("sendCodeBtn").removeAttribute("disabled");
                }, 45000);
            },
            error: function (data){
                document.getElementById("codeSendingMsg").innerHTML="Ha ocurrido un error al enviar el código de verificación. Por favor intenta nuevamente.";
            }
        });
    }
</script>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>