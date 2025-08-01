<?php
$here = "tracking"; $minifier=1; $useOrdersDB=1; $transactions=1;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';
echo'<div class="mobile-only"><br><br></div>';

#DEFINIR ORDEN DE LOS BLOQUES
if ($mode == "persona"){
    $g=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT pref_uso FROM accounts WHERE wid='$account'"));
    $pref=$g['pref_uso'];
} else{ $pref=2; } 

if ($pref == 0){ //TRABAJAR
    $blocks[7]=1; $blocks[1]=1; $blocks[2]=1; $blocks[3]=1; $blocks[4]=1; $blocks[5]=1; $blocks[6]=1;
    $blocks[8]=1; $blocks[9]=1;
} elseif ($pref == 1){ //CONSUMIR
    $blocks[5]=1; $blocks[6]=1; $blocks[8]=1; $blocks[9]=1; $blocks[7]=1; $blocks[4]=1; $blocks[2]=1; $blocks[3]=1;
    $blocks[1]=1;
} else{ //VENDER Y OFRECER
    $blocks[4]=1; $blocks[2]=1; $blocks[3]=1; $blocks[1]=1; $blocks[5]=1; $blocks[6]=1; $blocks[8]=1;
    $blocks[9]=1; $blocks[7]=1;
}

#MOSTRAR BLOQUES
$s=0; foreach ($blocks as $key => $b){ $s++;
    if ($s > 1){ echo "<hr>"; }

    if ($key == 1){
        $secTitle="ORDENES DE TRANSPORTE";
        $secNoCont="Nadie ha solicitado tus servicios de transporte aun";
    } elseif ($key == 2){
        $secTitle="ORDENES DE COTIZACIÓN";
        $secNoCont="Todavía nadie ha solicitado que cotices lo que ofreces";
    } elseif ($key == 3){
        $secTitle="SOLICITUDES DE NEGOCIACIÓN";
        $secNoCont="Nadie ha solicitado negociar contigo aún";
    } elseif ($key == 4){
        $secTitle="MIS VENTAS";
        $secNoCont="Aún no tienes ventas";
    } elseif ($key == 5){
        $secTitle="MIS PEDIDOS";
        $secNoCont="Todavía no has hecho pedidos";
    } elseif ($key == 6){
        $secTitle="MIS COTIZACIONES";
        $secNoCont="No has pedido cotizaciones aun";
    } elseif ($key == 7){
        $secTitle="MIS POSTULACIONES A TRABAJO";
        $secNoCont="No has postulado a trabajos aun";
    } elseif ($key == 8){
        $secTitle="MIS NEGOCIACIONES";
        $secNoCont="No has pedido negociar con vendedores aun";
    } elseif ($key == 9){
        $secTitle="MIS SUSCRIPCIONES";
        $secNoCont="No tienes suscripciones";
    }

    echo '<div class="medium-container shadow theme-hub" style="opacity: .9 !important; border-radius: 3px;">
        <div class="grid-x desktop-only" style="width: 100%; margin-top: -19px;">
            <div class="large-10 small-12">
                <p style="font-size: 3em; font-family: Titillium-Bold; margin: 0;"><b>'.$secTitle.'</b></p>
            </div>
            <div class="large-2 small-12 centr-centro-pag">
                <a href="history/?f='.$key.'" class="button secondary searcherbtns-formato w-100p marg-0" style="border-radius: 43px; padding: 5px;font-family: Titillium-Bold;"><h5 style="margin: 0;">VER TODOS</h5></a>
            </div>
        </div>
        <div class="grid-x mobile-only-flex" style="width: 100%; margin-top: -19px; padding: 15px;">
            <div class="large-10 small-12">
                <p style="font-size: 2em; font-family: Titillium-Bold; line-height: 34px !important; margin: 9px 0;"><b>'.$secTitle.'</b></p>
            </div>
            <div class="large-2 small-12 centr-centro-pag">
                <a href="history/?f='.$key.'" class="button secondary searcherbtns-formato w-100p marg-0" style="border-radius: 43px; padding: 5px;font-family: Titillium-Bold;"><h5 style="margin: 0;">VER TODOS</h5></a>
            </div>
        </div>

        <center id="loader'.$key.'" style="font-size: 1.29em;"><img src="/assets/infinity-loader.svg" style="height: 93px;"> Cargando...</center>
        <div class="invisible" id="msgNoC'.$key.'"><br><center><h4>'.$secNoCont.' 😭<!--😓--></h4></center></div>
        <div id="content'.$key.'"></div>
    </div>';
}

echo'</div></body>';

$disableKillAlien=true; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php';

#CICLO DE CONSULTAS
$a=mysqli_real_escape_string($ordersBD, $account);
foreach ($blocks as $key => $b){ $okContent=false;
    if ($key == 1){ //ORDENES DE TRANSPORTE
        $d=mysqli_query($ordersBD, "SELECT rq_id, sv_type, details, estado FROM shipping_rqs WHERE serv_man='$a' ORDER BY rq_id DESC LIMIT 4");
        while ($c = mysqli_fetch_assoc($d)){ $okContent=true;
            
        }
    } elseif ($key == 2){ //COTIZACIONES (LADO VENDEDOR)
        $d=mysqli_query($ordersBD, "SELECT  FROM requests WHERE ='$' ORDER BY  DESC LIMIT 4");
        while ($c = mysqli_fetch_assoc($d)){ $okContent=true;
            
        }
    } elseif ($key == 3){ //NEGOCIACIONES (LADO VENDEDOR)
        $d=mysqli_query($ordersBD, "SELECT  FROM requests WHERE ='$' ORDER BY  DESC LIMIT 4");
        while ($c = mysqli_fetch_assoc($d)){ $okContent=true;
            
        }
    } elseif ($key == 4){ //VENTAS (PEDIDOS LADO VENDEDOR)
        $d=mysqli_query($ordersBD, 'SELECT order_id, estado, total, content, submit_date FROM pedidos WHERE JSON_CONTAINS(content->"$.*.vend", "'.$a.'", "$") ORDER BY order_id DESC LIMIT 4');
        $ct=null; while ($c = mysqli_fetch_assoc($d)){ $okContent=true;
            $ct.=parseOrder(1, $c, $a, $bedge_cadena);
        }
        $content='<div class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle" style="width: 100%; /*margin-bottom: -19px;*/">'.$ct.'</div>';
    } elseif ($key == 5){ //PEDIDOS (LADO CLIENTE)
        $d=mysqli_query($ordersBD, "SELECT order_id, estado, total, content, submit_date FROM pedidos WHERE customer='$a' ORDER BY order_id DESC LIMIT 4");
        $ct=null; while ($c = mysqli_fetch_assoc($d)){ $okContent=true;
            $ct.=parseOrder(0, $c, $a, $bedge_cadena);
        }
        $content='<div class="grid-x grid-padding-x magic-x-slider-container overflow-x-pinkStyle" style="width: 100%; /*margin-bottom: -19px;*/">'.$ct.'</div>';
    } elseif ($key == 6){ //COTIZACIONES (LADO CLIENTE)
        $d=mysqli_query($ordersBD, "SELECT  FROM requests WHERE ='$' ORDER BY  DESC LIMIT 4");
        while ($c = mysqli_fetch_assoc($d)){ $okContent=true;
            
        }
    } elseif ($key == 7){ //MIS POSTULACIONES A TRABAJO
        //$d=mysqli_query($alienBD, "SELECT  FROM  WHERE ='$' LIMIT 4 ORDER BY  DESC");
        while ($c = mysqli_fetch_assoc($d)){ $okContent=true;
            
        }
    } elseif ($key == 8){ //NEGOCIACIONES (LADO CLIENTE)
        $d=mysqli_query($ordersBD, "SELECT  FROM requests WHERE ='$' ORDER BY  DESC LIMIT 4");
        while ($c = mysqli_fetch_assoc($d)){ $okContent=true;
            
        }
    } elseif ($key == 9){ //SUSCRIPCIONES
        //$d=mysqli_query($ordersBD, "SELECT  FROM  WHERE ='$' LIMIT 4 ORDER BY  DESC");
        while ($c = mysqli_fetch_assoc($d)){ $okContent=true;
            
        }
        #SIN CONFIGURACIÓN AÚN
    }

    if ($okContent == true){ ?>
        <script>
            document.getElementById("loader<?=$key?>").setAttribute("class", "invisible");
            document.getElementById("content<?=$key?>").innerHTML='<?=minify_html($content)?>';
        </script><?php
    } else{ ?>
        <script>
            document.getElementById("loader<?=$key?>").setAttribute("class", "invisible");
            document.getElementById("msgNoC<?=$key?>").setAttribute("class", "");
        </script><?php
    }
} mysqli_close($ordersBD); mysqli_close($alienBD); ?>