<?php
#ANALISAR QUE EL POST SEA UNA PETICIÓN VÁLIDA
if (empty($_GET)){ exit(); } if (!isset($_GET['ch'])){ exit(); }
if ( !( isset($_POST['filtroAntiguedad']) OR isset($_POST['filtroEstado']) OR isset($_POST['findOrder']) OR isset($_POST['initialLoad']) ) ){ exit(); }

#REALIZAR CONEXIÓN Y CHEQUEO DE LA SESIÓN
$extract_get = 0; $extract_post = 0; $extract_order="core"; $useOrdersDB=true;
$modulo[1]="accounts"; $modulo[2]="transactions";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

    if(session_logged($_COOKIE['walker_session']) == false){ exit(); } $a = getAccountId();
    if (!is_null($a)){ //paginación desactivada..... (activarla??)
        #PREPARAR CONSULTA
            #PREPARAR QUERY
                require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/visionQuerys.php';
                if ($_GET['ch'] == 1){ //MIS VENTAS
                    $query=$transacQ[2][1]; $orderIndex="order_id"; $statusIndex="estado";
                } elseif ($_GET['ch'] == 2){ //ORDENES DE TRANSPORTE
                    $query=$transacQ[2][4]; $orderIndex="rq_id"; $statusIndex="";
                } elseif ($_GET['ch'] == 3){ //COTIZACIONES
                    $query=$transacQ[2][2]; $orderIndex="req_id"; $statusIndex="";
                } elseif ($_GET['ch'] == 4){ //NEGOCIACIONES
                    $query=$transacQ[2][3]; $orderIndex="req_id"; $statusIndex="";
                }

            #COMPILAR Y PREPARAR FILTROS
                if (isset($_POST['findOrder']) && empty($_POST['findOrder'])){
                    $_POST['initialLoad']=true; unset($_POST['findOrder']);
                }

                if (isset($_POST['filtroAntiguedad']) && isset($_POST['filtroEstado'])) {
                    if ($_POST['filtroAntiguedad'] == 1){ $order="DESC"; } else{ $order="ASC"; }
                    #FILTRO ESTADO DEPENDE DEL CANAL
                    if ($_GET['ch'] == 1) {
                        ##### NOTA: AUNQUE LOS NÚMEROS QUE SE PASAN POR EL CLIENTE SON LOS MISMOS MANEJADOS INTERNAMENTE, EL USUARIO NO TIENE COMO SABER QUE CORRESPONDEN (A EXCEPCIÓN DE LOS ANULADOS) AL MISMO DEL SELECT, POR LO QUE LO MÁS OBVIO ES PROBABLE QUE SEA IGNORADO POR USUARIOS POCO EXPERIMIENTADOS QUE QUIERAN INTERVENIR EL SISTEMA
                        if ($_POST['filtroEstado'] == 0){ $filterStatus="1 OR ".$statusIndex."=2"; } //todos (menos los anulados, obviamente)
                        elseif ($_POST['filtroEstado'] == 1){ $filterStatus=1; } //pagados
                        elseif ($_POST['filtroEstado'] == 2){ $filterStatus=2; } //en proceso
                        elseif ($_POST['filtroEstado'] == 3){ $filterStatus=5; } //anulados
                        else{ exit(); }
                    }

                    $query.="AND (".$statusIndex."=".$filterStatus.") ORDER BY $orderIndex $order";
                } elseif (isset($_POST['findOrder'])){
                    $cleanOrderId=mysqli_real_escape_string($ordersBD, htmlspecialchars($_POST['findOrder']));
                    $query="SELECT order_id, estado, content, submit_date FROM pedidos WHERE order_id=$cleanOrderId AND $pedidoSellerSearchQuery";
                } elseif (isset($_POST['initialLoad'])){
                    $query.=" AND (".$statusIndex."=1 OR ".$statusIndex."=2) ORDER BY $orderIndex DESC";
                } else{ exit(); }

        #EJECUTAR CONSULTA
            $executedReq=mysqli_query($ordersBD, "$query");

        #MOSTRAR RESULTADOS
            $n=0;
            while ($req = mysqli_fetch_assoc($executedReq)){
                //if ($_GET['ch'] == 1) { //pedidos
                    $rqId=$req['order_id']; $estado=orderStatus($req['estado']);
                    $link='order-detail/?od='.$rqId.'&s=s&bus='.@$_GET['bus'].'&bridge='.@$_GET['bridge']; $hash="soldItems";
                //} elseif ($_GET['ch'] == 2){ //envíos
                //    $rqId=null; $estado=null;
                //    $link=''; $hash='';
                //}

                if ($n == 0){ $marginTop=0; } else{ $marginTop=7; } echo'
                <a href="/account/dashboard/tracking/'.$link.'&iframe=board#'.$hash.'" target="spaceWindow" onclick="hashFix('.++$n.')" id="opt'.$n.'">
                   <div class="card white-font w-100p marg-0 grid-x rqBTN" style="padding: 8px 3%; border-radius: 12px; margin-top: '.$marginTop.'px !important;" id="forStyle'.$n.'">
                       <div class="small-11">
                           <h4 class="marg-0" style="font-family: Titillium-Bold;">Pedido #'.$rqId.'</h4>
                           <p class="marg-0 cursiva" style="font-size: 0.63em; color: #eaeaea; margin-top: -3px !important;"><b>Estado:</b> '.$estado.'</p>
                       </div>
                       <div class="small-1 centr-centro-pag" style="display: flex; justify-content: flex-end; align-items: center;">
                           <img src="'.$assetsLink.'images/chevron-circle-right.svg" class="toReplace ac-lab-down">
                       </div>
                   </div>
                </a>';
            }

            if ($n == 0){ echo'
                <center class="w-100p" style="font-size: 1.67em; font-family: Titillium-Bold; letter-spacing: 1px;"><br>
                    <span style="font-size: 2em;">😥</span>
                    <p style="padding-bottom: 15px; margin-top: -23px;">Sin resultados</p>
                </center><br>';
            }
    } else{
        exit('<script> alert("Ha ocurrido un error. Cierra todas las ventanas y vuelve a iniciar sesión."); </script>');
    }
?>