<?php
$modulo[0]="analytics"; $modulo[1]="accounts"; $modulo[2]="profiles"; $modulo[3]="trabajos";
$modulo[4] = "zonas"; $modulo[5] = "dinero";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

$section = "sworks"; $extract_get = 0; $extract_post = 0; $extract_order=null;
$title="Buscar Trabajos"; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';
//echo json_encode(array(1, 2, 13));
?>
<body style="background: linear-gradient(rgb(0 2 117 / 40%), rgb(0 0 0 / 20%)), url(<?=$assetsLink?>images/3128610.jpg); background-size: cover; background-repeat: no-repeat; background-attachment: fixed !important; background-position: bottom;">
    <div style="background-color: rgb(58 0 222 / 21%);">
	<!-- STARTING BREADCRUMB -->
		<div class="breadcrumb desktop-only">
			Estás en: &nbsp; <a href="/" class="white-font wf-hover bold">INICIO</a> &nbsp; > &nbsp; BUSCADOR DE TRABAJOS
		</div>
	<!-- /end BREADCRUMB -->

    <br>
    <!--<div style="background-color: rgb(58 0 222 / 21%);">-->
    	<div class="container"><form action="results/" method="post">
    		<h2><b>ENCUENTRA TRABAJO CON NOSOTROS</b></h2>
    		<h4 style="margin-top: -14px;">No te tomará mucho tiempo 😉</h4>
            
            <div class="step-alignment" style="background-color: /*rgba(226,41,255,.05);*/">
                <div class="grid-x grid-padding-x" style="width: 100%;">
            		<div class="medium-1 small-12 cell">
                        <div class="step">
                            <span class="holder">PASO</span>
                            <span class="no">1</span>
                        </div>
                    </div>
                    <div class="medium-11 small-12 cell">
                        <span class="stp-title">INDICANOS EN QUÉ REGIÓN(ES)/CIUDAD(ES) TE INTERESA BUSCAR TRABAJO</span>
                        <div class="stp-description" style="overflow: auto; opacity: .97; height: 113px/*98.8*/ !important;"><!--overflow-x-pinkStyle--><?php
                            $regiones=getBaseZones();
                            foreach ($regiones as $regionZid => $region){
                                $extension = @$region['extension'] ? ", " . $region['extension'] : null;
                                $c=$regionZid; echo'

                                <input onclick="nacer('.$c.', true)" type="checkbox" id="locitem'.$c.'" name="regiones[]" value="'.$c.'">
                                <label style="font-size: 1.23em; padding: 0px 12px;" class="w-100p marg-0" for="locitem'.$c.'">'.$region['etiqueta'].$extension.'</label>

                                <div id="childrenKinder'.$c.'" class="invisible">';
                                    $ciudades=getChildTree($regionZid);
                                    foreach ($ciudades as $cityKey => $cityDats) { echo'
                                        <input onclick="" type="checkbox" id="baby'.$cityKey.'" name="r'.$c.'-ciudades[]" value="'.$cityKey.'">
                                        <label style="font-size: 1.23em; padding: 0px 12px;" class="w-100p marg-0" for="baby'.$cityKey.'"> &nbsp;&nbsp;<img src="'.$assetsLink.'images/caret-right.svg" style="height: 16px; margin-top: -4px;">&nbsp;'.$cityDats['etiqueta'].'</label>';
                                    } echo'
                                </div>';
                            }
                        ?></div>
                    </div>
                </div>
            </div><br>
            
            <div class="step-alignment" style="background-color: /*rgba(226,41,255,.05);*/">
                <div class="grid-x grid-padding-x" style="width: 100%;">
            		<div class="medium-1 small-12 cell">
                        <div class="step">
                            <span class="holder">PASO</span>
                            <span class="no">2</span>
                        </div>
                    </div>
                    <div class="medium-11 small-12 cell">
                        <span class="stp-title">INDICANOS QUE CARGA HORARIA TE SERÍA MÁS CONVENIENTE</span>
                        <span class="stp-description" style="opacity: .96;">
                            <input type="radio" id="radio1" name="time" value="null" checked>
                            <label style="width: 33%; font-size: 1.23em;" class="mob-w-100p" for="radio1">CUALQUIERA</label>
                            
                            <input type="radio" id="radio2" name="time" value="part">
                            <label style="width: 33%; font-size: 1.23em;" class="mob-w-100p" for="radio2">PART-TIME</label>
                            
                            <input type="radio" id="radio3" name="time" value="full">
                            <label style="width: 33%; font-size: 1.23em;" class="mob-w-100p" for="radio3">FULL-TIME</label>
                        </span>
                    </div>
                </div>
            </div><br>
            
            <div class="grid-x grid-padding-x w-100p">
                <div class="small-12 cell centr-centro-pag">
                    <input style="font-family: Titillium-Bold !important; border-radius: 3px;" class="button secondary searcherbtns-formato w-100p marg-0" type="submit" value="¡BUSCAR AHORA!">
                </div>
            </div>

            <!--<div class="step-alignment" style="background-color: /*rgba(226,41,255,.05);*/">
                <div class="grid-x grid-padding-x" style="width: 100%;">
            		<div class="medium-1 small-12 cell">
                        <div class="step">
                            <span class="holder">PASO</span>
                            <span class="no">3</span>
                        </div>
                    </div>
                    <div class="medium-11 small-12 cell">
                        <span class="stp-title">SELECCIONA QUÉ ÁREAS DE TRABAJO TE GUSTARÍA DESEMPEÑAR</span>
                        <div class="stp-description" style="overflow: auto; height: 98.8px !important;">
                            <input type=checkbox id="workitem0" name="worktype" value="null">
                            <label style="font-size: 1.23em;" class="w-100p" for="workitem0">TODAS / ME ES INDIFERENTE</label>
                            
                            <input type=checkbox id="workitem1" name="worktype" value="XV">
                            <label style="font-size: 1.23em;" class="w-100p" for="workitem1">XV. Región de Arica y Parinacota</label>
                            
                            <input type=checkbox id="workitem2" name="worktype" value="I">
                            <label style="font-size: 1.23em;" class="w-100p" for="workitem2">I. Región de Tarapacá</label>
                            
                            <input type=checkbox id="workitem3" name="worktype" value="II">
                            <label style="font-size: 1.23em;" class="w-100p" for="workitem3">II. Región de Antofagasta</label>
                            
                            <input type=checkbox id="workitem4" name="worktype" value="III">
                            <label style="font-size: 1.23em;" class="w-100p" for="workitem4">III. Región de Atacama</label>
                            
                            <input type=checkbox id="workitem5" name="worktype" value="IV">
                            <label style="font-size: 1.23em;" class="w-100p" for="workitem5">IV. Región de Coquimbo</label>
                            
                            <input type=checkbox id="workitem6" name="worktype" value="V">
                            <label style="font-size: 1.23em;" class="w-100p" for="workitem6">V. Región de Valparaíso</label>
                            
                            <input type=checkbox id="workitem7" name="worktype" value="RM">
                            <label style="font-size: 1.23em;" class="w-100p" for="workitem7">RM. Región Metropolitana</label>
                        </div>
                    </div>
                </div>
            </div><br>-->

            <!--<div class="grid-x grid-padding-x" style="width: 100%;">
                <div class="medium-9 small-12 cell">
                    <h4 style="display: inline-block;">SUBE TU CURRICULUM</h4> &nbsp; <h5 style="display: inline-block;"><em>(OPCIONAL)</em></h5><br>
                    <input type="file">
                </div>
                <div class="medium-3 small-12 cell centr-centro-pag">
                    <input style="width: 100%; margin: 0;" class="button secondary searcherbtns-formato" type="submit" value="¡BUSCAR AHORA!">
                </div>
            </div>-->
    	</form></div>
    <!--</div>-->
    

    <div class="medium-container">
        <div class="grid-x grid-padding-x">
            <div class="large-10 medium-12 cell"><h3><b>OFERTAS RECIÉN PUBLICADAS</b></h3></div>
            <!--<div class="large-2 medium-12 cell"><a class="button secondary searcherbtns-formato w-100p" href="">VER MÁS +</a></div>-->
        </div>
        <div class="grid-x grid-padding-x" style="margin-top: -16px;"><?php
            $last=mysqli_query($alienBD, "SELECT tid, empleador, cargo, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato, fecha_pub FROM trabajos WHERE estado=1 ORDER BY tid DESC LIMIT 9");
            while ($w=mysqli_fetch_assoc($last)){
                echo jobParser($w, "direct", $w['tid'], "large-4 medium-6 small-12 cell", true);
            }

            $bb=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT tid, empleador, cargo, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato, fecha_pub FROM trabajos WHERE estado=1 AND (JSON_SEARCH(zonas, 'one', '28')) ORDER BY tid DESC LIMIT 9"));
            //// FILTRO ANTIGUO (CUANDO LOS NÚMEROS NO ESTABAN ENCAPSULADOS POR "") /////
            //    2 MEMBER OF (zonas)=1    //
            /////////////////////////////////
            ?><!--<div class="large-3 medium-12 cell"><div class="shadow" style="background-color: #fefaff; height: 100%; width: 100%;"></div></div>-->
        </div>
    </div>
</div></body>
<script>
    function nacer(madre, confirmacion){
        if (confirmacion == true) {
            document.getElementById("locitem"+madre).setAttribute("onclick", "nacer("+madre+", false)");
            document.getElementById("childrenKinder"+madre).removeAttribute("class");
        } else {
            document.getElementById("locitem"+madre).setAttribute("onclick", "nacer("+madre+", true)");
            document.getElementById("childrenKinder"+madre).setAttribute("class", "invisible");
        }
    }
</script>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>