<?php
$here = "tracking"; $js[1]="zepto"; //$minifier=1; $useOrdersDB=1; $transactions=1;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';
echo'<div class="mobile-only"><br><br></div>'; ?>
<style>
    input[type=radio] + label, input[type=checkbox] + label, .selector, .selected{ background-color: #5000f0; }
    input[type=radio]:checked + label.specialHover, input[type=checkbox]:checked + label.specialHover{ background-color: #4400cc;/*#6500f2*/ }
</style>

<!-- INTERFAZ B
<div style="margin: 2px; width: 100%;">
    <input type="radio" id="cp1" name="contactPreference" value="mail" checked="">
    <label style="width: 50%;font-size: 1.36em;border-top-left-radius: 50px;" class="mob-w-100p center specialHover" for="cp1">Compras</label>
    <input type="radio" id="cp2" name="contactPreference" value="llamada">
    <label style="width: 50%;font-size: 1.36em;border-top-right-radius: 50px;" class="mob-w-100p center specialHover" for="cp2">Ventas</label>
</div>
<div class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle" style="background: #bdd7ff61; font-size: 1.34em;">
    <a class="large-2 medium-4 small-4 cell magic-x-slider-element center white-font wf-hover" style="padding: 5px;">TODO</a><a class="large-2 medium-4 small-4 cell magic-x-slider-element center white-font wf-hover" style="padding: 5px;">MIS PEDIDOS</a>
    <a class="large-3 medium-4 small-4 cell magic-x-slider-element center white-font wf-hover" style="padding: 5px;">MIS COTIZACIONES</a>
    <a class="large-3 medium-4 small-4 cell magic-x-slider-element center white-font wf-hover" style="padding: 5px;">MIS NEGOCIACIONES</a>
    <a class="large-3 medium-4 small-4 cell magic-x-slider-element center white-font wf-hover" style="padding: 5px;">MIS SUSCRIPCIONES</a>
    <--<a class="large-2 medium-4 small-4 cell magic-x-slider-element center white-font wf-hover" style="padding: 5px;">MIS POSTULACIONES A TRABAJO</a>--<
</div>-->

<!-- INTERFAZ C -->
<style>
    .anim{ transition: all 0.57s !important; }
    .hovr:hover{ background: #0f0691; border-radius: 15px !important; }
    .menu{ font-size: 1.2em; padding: 7px; }
</style>
<div class="grid-x grid-padding-x">
    <div class="large-4 small-12">
        <div style="margin: 2px; width: 100%;">
            <input type="radio" onclick="chgTo(1)" id="cp1" name="bananaSel" value="1">
            <label style="width: 50%; font-size: 1.36em; font-family: Titillium-Bold; border-top-left-radius: 50px;" class="mob-w-100p center specialHover" for="cp1">COMPRAS</label>
            <input type="radio" onclick="chgTo(2)" id="cp2" name="bananaSel" value="2">
            <label style="width: 50%; font-size: 1.36em; font-family: Titillium-Bold; border-top-right-radius: 50px;" class="mob-w-100p center specialHover" for="cp2">VENTAS</label>
        </div>
        <div class="menu" style="display: none;" id="menuCompras">
            <a id="btnCompras-0" onclick="changeWhat(0, 1)">TODO</a>
            <a id="btnCompras-1" onclick="changeWhat(1, 1)">MIS PEDIDOS</a>
            <a id="btnCompras-2" onclick="changeWhat(2, 1)">MIS COTIZACIONES</a>
            <a id="btnCompras-3" onclick="changeWhat(3, 1)">MIS NEGOCIACIONES</a>
            <a id="btnCompras-4" onclick="changeWhat(4, 1)">MIS SUSCRIPCIONES</a>
        </div>
        <div class="menu" style="display: none;" id="menuVentas">
            <a id="btnVentas-0" onclick="changeWhat(0, 2)">TODO</a>
            <a id="btnVentas-1" onclick="changeWhat(1, 2)">MIS VENTAS</a>
            <a id="btnVentas-2" onclick="changeWhat(2, 2)">COTIZACIONES</a>
            <a id="btnVentas-3" onclick="changeWhat(3, 2)">NEGOCIACIONES</a>
            <a id="btnVentas-4" onclick="changeWhat(4, 2)">MIS ENVÍOS</a>
        </div>
    </div>
    <div class="large-8 small-12 cell" id="sandbox">
        <br><br><br><center style="font-size: 1.29em;"><img src="<?=$assetsLink?>infinity-loader.svg" style="height: 93px;"> Cargando...</center>
    </div>
</div>
<script>
    var loader='<br><br><br><center style="font-size: 1.29em;"><img src="<?=$assetsLink?>infinity-loader.svg" style="height: 93px;"> Cargando...</center>';

    function sameAjax(what, channel, pagina){
        $.ajax({
            type: 'POST', 
            url: 'vision.php?what='+what+'&channel='+channel+'&p='+pagina+'&<?=$bedge_cadena?>',
            data: null, //$('#msgMaker').serialize()
            beforeSend: function () {
                document.getElementById("sandbox").innerHTML=loader;
            },
            success: function (data){
                $("#sandbox").html(data);<?php
                if (!isset($_GET['msg'])){ echo'window.location.hash="#iGod";'; } ?>
            },
            error: function (data){
                document.getElementById("sandbox").innerHTML="<br><br><div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>Oh oh 🤯</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error de conexión</h3></div></div>";
                window.location.hash="#iGod";
            }
        });
    }

    var selectedBtnClass='anim center w-100p white-font wf-hover displayBlock';
    var unselectedBtnClass='anim center w-100p white-font wf-hover displayBlock hovr';
    var selectedBtnStyle='padding: 5px; margin-bottom: 4px; background: #1d10e4; border-radius: 23px;';
    var unselectedBtnStyle='padding: 5px; border-radius: 3px; margin-bottom: 4px;';
    function chgTo(channel){
        if (channel == 1) { //compras
            me="Compras"; otro="Ventas"; channelOtro=2;
        } else { //ventas
            me="Ventas"; otro="Compras"; channelOtro=1;
        }

        //CAMBIAR VISUALMENTE DE MENÚ
        let urgent=document.getElementById('cp'+channelOtro); urgent.checked = !urgent.checked;

        document.getElementById("menu"+me).removeAttribute("style");
        document.getElementById("menu"+otro).setAttribute("style", "display: none;");

        document.getElementById("btn"+me+"-0").setAttribute("class", selectedBtnClass);
        document.getElementById("btn"+me+"-0").setAttribute("style", selectedBtnStyle);

        document.getElementById("btn"+me+"-1").setAttribute("class", unselectedBtnClass);
        document.getElementById("btn"+me+"-1").setAttribute("style", unselectedBtnStyle);

        document.getElementById("btn"+me+"-2").setAttribute("class", unselectedBtnClass);
        document.getElementById("btn"+me+"-2").setAttribute("style", unselectedBtnStyle);

        document.getElementById("btn"+me+"-3").setAttribute("class", unselectedBtnClass);
        document.getElementById("btn"+me+"-3").setAttribute("style", unselectedBtnStyle);

        document.getElementById("btn"+me+"-4").setAttribute("class", unselectedBtnClass);
        document.getElementById("btn"+me+"-4").setAttribute("style", unselectedBtnStyle);

        //SOLICITAR DATOS Y MOSTRAR
        sameAjax(0, channel, null);
    }

    function changeWhat(what, channel){
        if (channel == 1) { me="Compras"; }
        else { me="Ventas"; }

        document.getElementById("btn"+me+"-0").setAttribute("class", unselectedBtnClass);
        document.getElementById("btn"+me+"-0").setAttribute("style", unselectedBtnStyle);
        document.getElementById("btn"+me+"-1").setAttribute("class", unselectedBtnClass);
        document.getElementById("btn"+me+"-1").setAttribute("style", unselectedBtnStyle);
        document.getElementById("btn"+me+"-2").setAttribute("class", unselectedBtnClass);
        document.getElementById("btn"+me+"-2").setAttribute("style", unselectedBtnStyle);
        document.getElementById("btn"+me+"-3").setAttribute("class", unselectedBtnClass);
        document.getElementById("btn"+me+"-3").setAttribute("style", unselectedBtnStyle);
        document.getElementById("btn"+me+"-4").setAttribute("class", unselectedBtnClass);
        document.getElementById("btn"+me+"-4").setAttribute("style", unselectedBtnStyle);

        document.getElementById("btn"+me+"-"+what).setAttribute("class", selectedBtnClass);
        document.getElementById("btn"+me+"-"+what).setAttribute("style", selectedBtnStyle);

        sameAjax(what, channel, null);
    }
</script><?php

#DEFINIR CARGA INICIAL
if ($mode == "persona"){
    $g=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT pref_uso FROM accounts WHERE wid='$account'"));
    $pref=$g['pref_uso'];
} else{ $pref=2; } 

if ($pref == 0 OR $pref == 2){ //TRABAJAR // VENDER Y OFRECER
    echo'<script>chgTo(2);</script>';
} else{ //CONSUMIR
    echo'<script>chgTo(1);</script>';
} ?>

</div></body><?php
//$disableKillAlien=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>