<?php
#ANALISAR QUE EL POST SEA UNA PETICIÓN VÁLIDA
if (empty($_GET)){ exit(); }
//if ( !( isset($_POST['']) OR isset($_POST['']) OR isset($_POST['']) OR isset($_POST['']) ) ){ exit(); }
//mod

#REALIZAR CONEXIÓN Y CHEQUEO DE LA SESIÓN
$extract_get = 0; $extract_post = 0; $extract_order="core"; $useOrdersDB=true;
$modulo[1]="accounts"; $modulo[2]="transactions";
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/account/dashboard/tracking/ot-detail/conejo_blanco.php';

    if(session_logged($_COOKIE['walker_session']) == false){ exit(); } $a = getAccountId(); //número de cuenta del usuario que tiene la sesión iniciada
    if (!is_null($a)){
        if ($_GET['mod'] == "wd"){
            #PREPARAR CONSULTA
                //CONSULTA BASE
                    $consulta="SELECT track_id, estado, submit_date, info FROM shippings WHERE transportista_id='$a' AND transportista_type=2 AND estado >= 0 ORDER BY track_id DESC"; //last_zone,

                #FILTROS

            #EJECUTAR CONSULTA
            $executedReq=mysqli_query($ordersBD, "$consulta"); $n=0;
            while ($shp = mysqli_fetch_assoc($executedReq)){ $rqId=$shp['track_id'];
                //echo $shp['track_id']."<br>";
                $link='ot-detail/?rq='.$rqId.'&bus='.@$_GET['bus'].'&bridge='.@$_GET['bridge']; $hash="soldItems";
                if ($n == 0){ $marginTop=0; } else{ $marginTop=7; } echo'

                <a href="/account/dashboard/tracking/'.$link.'&iframe=board#'.$hash.'" target="spaceWindow" onclick="hashFix('.++$n.')" id="opt'.$n.'">
                   <div class="card white-font w-100p marg-0 grid-x rqBTN" style="padding: 8px 3%; border-radius: 12px; margin-top: '.$marginTop.'px !important;" id="forStyle'.$n.'">
                       <div class="small-11">
                           <h4 class="marg-0" style="font-family: Titillium-Bold;">Envío #'.$rqId.'</h4>
                           <p class="marg-0 cursiva" style="font-size: 0.63em; color: #eaeaea; margin-top: -3px !important;"><b>Estado:</b> '.$otEstados[$shp['estado']].'</p>
                       </div>
                       <div class="small-1 centr-centro-pag" style="display: flex; justify-content: flex-end; align-items: center;">
                           <img src="'.$assetsLink.'images/chevron-circle-right.svg" class="toReplace ac-lab-down">
                       </div>
                   </div>
                </a>';
            }
        }
    } else{
        exit('<script> alert("Ha ocurrido un error. Cierra todas las ventanas y vuelve a iniciar sesión."); </script>');
    }
?>