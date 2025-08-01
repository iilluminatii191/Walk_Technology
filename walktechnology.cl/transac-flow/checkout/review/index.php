<?php
    $section = "checkout_1"; $title="Revisión del Pedido"; $js[1]="zepto"; $searchead=true;
    $extract_get=0; $extract_post=0; $extract_order="core"; $modulo[1]="security"; $modulo[2]="accounts";
    $modulo[3]="transactions"; $modulo[4]="analytics"; $modulo[5]="zonas"; $modulo[6]="dinero";
    $modulo[7]="sell-items"; $modulo[8]="profiles"; $modulo[9]="categories"; $modulo[10]="address";
    $modulo[11]="dates"; $modulo[12]="mailing"; $modulo[13]="messages"; $modulo[14]="uploader";
    if (@$_POST['aguila'] == 1){ $useOrdersDB=true; } require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
    $here=urlencode(base64_encode($_SERVER['REQUEST_URI'])); unset($estados);

    #HACER CHEQUEO DE COHERENCIA
        if (!session_logged($_COOKIE['walker_session'])){
            header("Location: /account/?redir_to=".$here); exit();
        } else{
            $customer=getAccountId(); $myid=$customer; $cartBruto=getCart();
            if (!empty($cartBruto[0])){
                $cart=$cartBruto[0]; unset($cartBruto);
                if (isset($_GET['fastCheck'])){ $tmpCart=array_reverse($cart, true); //si seleccionó "comprar ahora"
                    foreach ($tmpCart as $key => $value) {
                        if (isset($value['go']) OR $value['go'] == 1){
                            unset($cart); $cart[$key] = $value; unset($tmpCart); break;
                        }
                    }
                }
            } else{ header("Location: /transac-flow/cart/"); exit(); }
        }

        $coherencia=true;
        foreach ($cart as $key => $data){ $ruta="cart[".$key."]";
            if (@$data['mark'] == -1){ continue; }

            #CHEQUEAR RELACIÓN ÍTEM-(CANT./OFERTA/VARS./FORM.)
                if ($data['method'] === "now" || $data['method'] === "cart" || $data['method'] === "quotation" || $data['method'] === "trade"){ //now - quotation - trade - cart
                } else{ $coherencia=false; $problem="unknownMethod"; $id=$key; break; }
                

                if (!is_numeric($data['offer']) && $data['offer'] <= 0 && $data['offer'] == null){
                    $coherencia=false; $problem="unknownOffer"; $id=$key; break;
                }

                if (isset($data['cant'])){ //Si hay algún problema con la cantidad, se corrige automáticamente a 1 (aunque el add2cart debería haberlo corregido al igual que el dog del cart)
                    if (!is_numeric($data['cant']) && $data['cant'] <= 0 && $data['cant'] == null){
                        $$ruta['cant'] = 1;
                    }
                }

                if ($data['type'] == 1){ //Producto
                    if ($data['method'] === "trade"){
                        if (!is_numeric($data['dealPrice']) && $data['dealPrice'] <= 0 && $data['dealPrice'] == null){
                            //$coherencia=false; $problem="wrongDeal"; $id=$key; break;
                            $data['dealPrice']=1000; //en el carro se puede modificar la oferta, por lo que aquí no hay instancia para volver a hacerlo
                        }
                    }
                } elseif ($data['type'] == 2){ //Servicio - Producto a Medida
                    ######################################################################################
                    #### CHEQUEO DE ESTA LÓGICA LA HACE EL CARTCORE PARA AHORRAR RECURSOS Y NO HACER CONSULTAS DUPLICADAS ####
                    ######################################################################################
                        #CHEQUEO DE VARIABLES SELECCIONADAS
                            //$data['sopts'] = @$_POST['sellerOpts'];
                            //$data['sched'] = @$_POST['agenda'];
                            //$data['addns']
                        #CHEQUEO DE LA AGENDA
                } else{
                    $coherencia=false; $problem="unknownType"; $id=$key; break;
                }

            #CHEQUEAR VALIDEZ DEL MEDIO DE ENTREGA Y DATOS PARA EL CUMPLIMIENTO
                $shipWay=$data['shipw'];
                if ($data['method'] === "cart" OR $data['method'] === "now") {
                    if ($shipWay == "rt" OR $shipWay == "rtx"){
                        if (!is_numeric($data['shipId']) && $data['shipId'] <= 0 && $data['shipId'] == null && $data['type'] == 1){
                            $coherencia=false; $problem="badShipid"; $id=$key; break;
                        }
                    }
                    elseif ($shipWay == "wd" OR $shipWay == "ws" OR $shipWay == "ss" OR $shipWay == "ts" OR $shipWay == "delivery"){ // (delivery es medio de entrega a domicilio, pero por el vendedor; contexto servicios)
                        if ($shipWay != "delivery"){ //no tiene shipid porque es una modalidad
                            if (!is_numeric($data['shipId']) && $data['shipId'] <= 0 && $data['shipId'] == null){
                                $coherencia=false; $problem="badShipid"; $id=$key; break;
                            }
                        }

                        if (isset($data['delid'])) {
                            if ($data['deltype'] == 0 && is_numeric($data['delid'])){ //es una zona
                                $coherencia=false; $problem="zoneInsteadAdr"; $id=$key; break;
                            } elseif ($data['deltype'] == 1 && is_numeric($data['delid'])){ //es una dirección
                                ########################################################
                                #### CHEQUEAR QUE DIRECCIÓN CORRESPONDA A LA CUENTA ####
                                ########################################################

                                $thisAdrid=mysqli_real_escape_string($accBD, htmlspecialchars($data['delid']));
                                if (!isset($checkerAdr[$thisAdrid])){
                                    $checkerAdr[$thisAdrid]=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT adr_id, account, destinatario, zona, direccion, cod_postal, tipo, tel, email FROM acc_address WHERE adr_id='$thisAdrid'")); //antes recuperaba solo "account", para evitar doble consulta al pasar los datos al pedido final, consultamos todos los datos de la dirección
                                }

                                if ($checkerAdr[$thisAdrid]['account'] != $customer){
                                    $coherencia=false; $problem="adrNotAgree"; $id=$key; break;
                                }
                            } else{
                                $coherencia=false; $problem="badDeltype"; $id=$key; break;
                            }
                        }
                    }
                    elseif ($shipWay == "ac" OR $shipWay == "dig"){ } #ESTOS NO REQUIEREN MAYOR INFORMACIÓN
                    else{ $coherencia=false; $problem="unknownShipway"; $id=$key; break; }
                }
        }

    #OBTENER Y COMPILAR CARRO/ÍTEM
        if ($coherencia == true){
            $ginfo=mysqli_fetch_assoc(mysqli_query($accBD,"SELECT fact_info FROM accounts WHERE wid='$myid'"));
            $finf=json_decode(@$ginfo['fact_info'], true, 512, JSON_BIGINT_AS_STRING);

            $chequeoLogicaReview=true;
            $ignoreUncheckeds=true; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/cartCore.php';
            if (empty($carro)){ header("Location: /transac-flow/cart/"); exit("<script>window.location.href='/transac-flow/cart/';</script>"); } //si no hay nada seleccionado para procesar, o si el carro está directamente vacío, el cartcore devuelve el array $carro vacío
        } else{
            //$msg="Corrige lo siguiente para continuar";
        }

        #CHEQUEAR QUE EL VENDEDOR SEA DIFERENTE DEL USUARIO QUE VA A HACER LA COMPRA
            //Declarar función (para hacer otro chequeo antes de subir la transacción, con el id del que se le va a asignar la compra)
                function checkSellerLogic ($sellerId, $myId, $cartKeyId){
                    if ($sellerId == $myId){
                        #ELIMINAR ÍTEM DEL CARRO
                        global $alienBD, $accBD, $authBD;
                        $fromInside=true; $_GET['action']="checker"; $_GET['id']=$cartKeyId; $_GET['v1']="si";
                        include $_SERVER['DOCUMENT_ROOT'] . '/transac-flow/cart/dog.php';

                        #DEVOLVER RESPUESTA NEGATIVA (LÓGICA INCORRECTA)
                        return false;
                    } else{
                        #DEVOLVER RESPUESTA POSITIVA (LÓGICA CORRECTA)
                        return true;
                    }
                }

            #Hacer chequeo (deshabilitado aqui, ya que puede que aunque sea el vendedor, quiera asignar la compra a una cuenta vinculada o una empresa, el "chequeo" se hace al momento de ingresar el pedido llamando a la función)
                //foreach ($cart as $key => $data){
                //    if (@$data['mark'] == -1){ continue; }

                //    if (checkSellerLogic($logicCheck[$key], $myid, $key) == false){
                //        $msg="Lo sentimos, no es posible crear transacciones en las que el vendedor sea el comprador, por lo que se han deseleccionado algunos ítems del carro. Por favor verifica nuevamente el detalle de la compra o requerimiento para continuar.";
                //    }
                //}

    #GENERAR TRANSACCIÓN
        if (@$_POST['aguila'] == 1 && !empty($_POST['assignOrder']) && $coherencia == true && !isset($msg)){
            $errorMsg="Ha ocurrido un error al generar el pedido. Por favor intenta nuevamente. Si el problema persiste, por favor contáctanos.";
            $authKey=null;

            #DECLARAR FUNCIONES
                function sendMessages($contentt, $rqId, $acid, $tp, $seller){
                    global $ordersBD, $alienBD, $authBD, $accBD, $fecha_actual;
                    foreach ($contentt as $itemKey => $dataa){
                        if (isset($dataa['tempMsg']) && !empty($dataa['tempMsg'])){
                            $_POST['orderId']=$rqId; $_GET['od']=$rqId;
                            $_POST['s']="c"; $_GET['s']="c";
                            $_POST['message']=trim($dataa['tempMsg']);

                            $sellerId=@$dataa['vend']; //tp = pedido (1)
                            echo $sellerId."-";
                            if ($tp == 2){ $msgTitle="Cotización"; $sellerId=$seller; $makemeRequest=true; }
                            elseif ($tp == 3){ $msgTitle="Negociación"; $sellerId=$seller; $makemeRequest=true; }

                            $subtleSide=true; 
                            require $_SERVER["DOCUMENT_ROOT"]."/account/dashboard/tracking/order-detail/pikmin.php";

                            //eliminar el tempMsg del array
                            if (isset($okSend)){ unset($okSend);
                                unset($contentt[$itemKey]['tempMsg']);
                            }
                        }
                    }

                    return $contentt;
                }

                function deleteCartItems($content){ //no es trascendental eliminar el ítem del carro, por eso include
                    global $alienBD, $accBD, $authBD;
                    foreach ($content as $itemKey => $data){
                        if (!isset($data['cart']) OR empty($data['cart'])){ continue; } //por la iteración "shipping"

                        $fromInside=true; $_GET['action']="delete"; $_GET['id']=$data['cart'];
                        include $_SERVER['DOCUMENT_ROOT'] . '/transac-flow/cart/dog.php';
                        unset($_GET['action']); unset($_GET['id']);
                    }
                }

                function processRqFiles($content, $to, $me, $rqId){
                    $files=array(); global $fecha_actual, $ordersBD;

                    foreach ($content as $itemKey => $ct){
                        if ($itemKey != "shipping"){
                            if (!empty($ct['sopts'])){
                                foreach ($ct['sopts'] as $soptK => $fd){
                                    if (isset($fd['newFNM'])){
                                        copyFile($fd['newFNM'], null, 2, "cart-attachments", $to."-attachments");

                                        $files[$counter]['file'] = $fd['newFNM'];
                                        $files[$counter]['sourceNm'] = $fd['origFNM']." (".@$ct['cont']['itmName'].")";
                                        $files[$counter]['fc'] = $fecha_actual;
                                        $files[$counter]['u'] = $me; //usuario que subió el archivo
                                        $files[$counter]['s']=$ct['vend']; //indicar id del vendedor para que el resto de los vendedores no puedan ver el archivo
                                    }
                                }
                            }
                        }
                    }

                    if (!empty($files)){
                        $rqId=mysqli_real_escape_string($ordersBD, htmlspecialchars($rqId));
                        $files=mysqli_real_escape_string($ordersBD, json_encode($files));
                        if ($to == "request"){
                            return mysqli_query($ordersBD, "UPDATE requests SET files='$files' WHERE req_id='$rqId'");
                        } elseif ($to == "order"){
                            return mysqli_query($ordersBD, "UPDATE pedidos SET files='$files' WHERE req_id='$rqId'");
                        } else{ return false; }
                    } else{ return false; }
                }

            #DETERMINAR NÚMERO DE CLIENTE Y CORRESPONDENCIA
                $preCustomer=@$_POST['assignOrder'];
                if ($preCustomer == "default"){ if(!isset($customer)){ $customer=getAccountId(); } }
                else{
                    $llaves=json_decode(base64_decode($preCustomer), true, 512, JSON_BIGINT_AS_STRING);

                    if (!empty($llaves)){ $customer=accId_BP($llaves['bus'], $llaves['bridge']); }
                    else{ $msg=$errorMsg; $customer=null; }
                }

            if (@$customer != null){ //CHEQUEAR LÓGICA COMPRADOR-VENDEDOR
                foreach ($cart as $key => $data){
                    if (@$data['mark'] == -1){ unset($cart[$key]); continue; }

                    if (checkSellerLogic($logicCheck[$key], $customer, $key) == false){
                        $msg="Lo sentimos, no es posible crear transacciones en las que el vendedor sea el comprador, por lo que se han deseleccionado algunos ítems del carro. Por favor verifica nuevamente el detalle de la compra o requerimiento para continuar.";
                        $customer == null; $logicCheckUpdate=true; unset($cart[$key]);
                    }
                }
            }

            if (@$customer != null && !isset($msg)){
                #COMPILAR INFORMACIÓN PARA SEPARAR PEDIDO DE COTIZACIONES
                    foreach ($cart as $key => $data){ if (@$data['mark'] == -1){ continue; }
                        if ($data['method'] === "now" OR $data['method'] === "cart"){
                            if (!isset($pedido)){ $pedido=array(); }

                            $newKey=array_key_last($pedido)+1;
                            $pedido[$newKey]=$key;
                        } elseif ($data['method'] === "quotation"){
                            if (!isset($cotizacion)){ $cotizacion=array(); }

                            $newKey=array_key_last($cotizacion)+1;
                            $cotizacion[$newKey]=$key;
                        } elseif ($data['method'] === "trade"){
                            if (!isset($negociacion)){ $negociacion=array(); }

                            $newKey=array_key_last($negociacion)+1;
                            $negociacion[$newKey]=$key;
                        } else{ continue; }
                    }

                #GENERAR DATOS ALMACENABLES DEL PEDIDO
                if (isset($pedido) && !empty($pedido)){
                    foreach ($pedido as $itemKey => $cartKey) {

                        foreach ($carro as $sellerId => $data){
                            foreach ($data as $shipWay => $infinf){
                                foreach ($infinf as $shipId => $infer){
                                    foreach ($infer as $origenAdrId => $infur){
                                        foreach ($infur as $destAdrId => $inf){
                                            foreach ($inf[1] as $x => $cont){
                                                if ($cont['cartKey'] == $cartKey){
                                                    $pedido[$itemKey]=array();
                                                    $pedido[$itemKey]['cart']=$cartKey;
                                                    $pedido[$itemKey]['vend']=$sellerId;
                                                    $pedido[$itemKey]['cont']=$cont;
                                                    $pedido[$itemKey]['tempMsg']=@$cart[$cartKey]['notes'];
                                                    unset($cart[$cartKey]['notes']);
                                                    $pedido[$itemKey]['cartOriginal']=@$cart[$cartKey];

                                                    $pedido[$itemKey]['offerSs']=@$inv[$cartKey];

                                                    //$shipWay=@$cart[$cartKey]['shipw'];
                                                    //$shipId=@$cart[$cartKey]['shipId'];
                                                    //if (!empty($shipWay) && !empty($shipId)){}
                                                    $pedido['shipping'][$sellerId][$shipWay][$shipId][$origenAdrId][$destAdrId]['items'][]=$itemKey;
                                                    $pedido['shipping'][$sellerId][$shipWay][$shipId][$origenAdrId][$destAdrId]['inf0']=@$inf[0];
                                                    if (isset($cart[$cartKey]['delid']) && is_numeric($cart[$cartKey]['delid'])){ //si tiene delivery a domicilio (una dirección) @$cart[$cartKey]['deltype'] == 1 && 
                                                        if (!empty($checkerAdr[$cart[$cartKey]['delid']])){
                                                            $pedido['shipping'][$sellerId][$shipWay][$shipId][$origenAdrId][$destAdrId]['address']=$checkerAdr[$cart[$cartKey]['delid']];

                                                            $pedido['shipping'][$sellerId][$shipWay][$shipId][$origenAdrId][$destAdrId]['addressFr']=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT adr_id, account, destinatario, zona, direccion, cod_postal, tipo, tel, email FROM acc_address WHERE adr_id='$origenAdrId'"));
                                                            ### DATO!!: AUNQUE SE VEA REDUNDANTE, EL ADRID DE LA DIRECCIÓN HAY QUE INCLUIRLO EN EL ARRAY (PARA USO EN LA MANIPULACIÓN DEL PEDIDO DESPUÉS)
                                                        }
                                                    }

                                                    if (!empty(@$inf[0])){
                                                        $totalItems=0;
                                                        foreach ($inf[1] as $x => $cont){
                                                            $totalItems+=@$cont['quantit'];
                                                        }
                                                        if ($totalItems <= 0){ $totalItems=1; }
                                                        $inf[0]['price']=$inf[0]['price'] / $totalItems;
                                                        //echo $totalItems." - "; print_r($cont); echo PHP_EOL;
                                                        $pedido[$itemKey]['inf0']=$inf[0];
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }

                    } //exit();
                }

                #GENERAR COTIZACIONES Y NEGOCIACIONES
                $customer=mysqli_real_escape_string($ordersBD, $customer);
                if (!empty(@$cotizacion) OR !empty(@$negociacion)){ $reqCont=array();
                    if (!empty(@$cotizacion)){
                        foreach ($cotizacion as $itemKey => $cartKey) {
                            $rqType=2; require "kultrun.php";
                        }
                    }

                    if (!empty(@$negociacion)){
                        foreach ($negociacion as $itemKey => $cartKey) {
                            $rqType=3; require "kultrun.php";
                        }
                    }

                    #ALMACENAR REQUERIMIENTOS
                    foreach ($reqCont as $seller => $rData){
                        $seller=mysqli_real_escape_string($ordersBD, $seller);

                        foreach ($rData as $rqType => $saveData){
                            #GUARDAR REQUERIMIENTO
                                $rqType=mysqli_real_escape_string($ordersBD, $rqType);
                                $ct=mysqli_real_escape_string($ordersBD, json_encode($saveData));
                                if ($rqType == 2){ $l="c"; } else{ $l="n"; }
                                if (!mysqli_query($ordersBD, "INSERT INTO requests (tipo, customer, seller, estado, content_original, content, submit_date) VALUES ('$rqType', '$customer', '$seller', '0', '$ct', '$ct', '$fecha_actual')")){ continue; }
                                $reqId=mysqli_insert_id($ordersBD);

                                $authKey.=$l."-".$reqId."-".encode(@$llaves['bus'])."-".encode(@$llaves['bridge']).";";

                            #TRASPASAR ARCHIVOS COMO ADJUNTOS DEL PEDIDO/REQ. (SI APLICA)
                                processRqFiles($saveData, "request", $customer, $reqId);

                            #NOTIFICAR AL VENDEDOR Y CLIENTE DEL REQUERIMIENTO
                                $data=array(); $data['id']=$reqId; //$data['data']=$saveData;
                                foreach ($saveData as $itK => $do){
                                    $data['items'][$itK]=@$do['cont'];
                                }
                                //NOTIFICACIÓN AL VENDEDOR
                                    $data['to']=$seller;
                                    sendmail($rqType.".1", $data);

                                //NOTIFICACIÓN AL CLIENTE
                                    $data['to']=$customer; $data['nomVendedor']=directProfileName($seller);
                                    sendmail($rqType.".0", $data);

                            #GENERAR ENVÍO DE MENSAJES
                                $newContent=sendMessages($saveData, $reqId, $customer, $rqType, $seller);
                                $updated=mysqli_real_escape_string($ordersBD, json_encode($newContent));
                                mysqli_query($ordersBD, "UPDATE requests SET content='$updated' WHERE req_id='$reqId'");

                            //ELIMINAR LOS ÍTEMS DEL CARRO
                                deleteCartItems($saveData);
                        }
                    }
                }

                #CREAR PEDIDO
                    $factData=array(); $factData=@$_POST['factData']; $factData['tp']=@$_POST['dte'];
                    $factInfo=mysqli_real_escape_string($ordersBD, json_encode($factData));

                    if (!empty($pedido)){
                        $content=$pedido; $pedido = mysqli_real_escape_string($ordersBD, json_encode($pedido));
                        $total = $subtotalPr + $subtotalSv + $subtotalShipping + $subtotal_SRecs;
                        if ($total == 0){ //como el descuento de stock se hace al verificar el pago, no se procesarán los pedidos que no tengan pago (para evitar código duplicado y trabajo extra)
                            exit("<script>alert('Lo sentimos, el monto del pedido es inferior al mínimo ($1 peso). Si esto no es un error, por favor contacta a soporte.'); window.location.href='/transac-flow/cart/';</script>");
                        }
                        if ($total == 0){ $st=2; } else{ $st=0; }
                        mysqli_query($ordersBD, "INSERT INTO pedidos (customer, auth_by, estado, content_original, total, content, fact_data, submit_date) VALUES ('$customer', '$myid', '$st', '$pedido', '$total', '$pedido', '$factInfo', '$fecha_actual')");
                        $genOrderId=mysqli_insert_id($ordersBD);

                        $authKey.="p-".$genOrderId."-".encode(@$llaves['bus'])."-".encode(@$llaves['bridge']).";";

                        if ($genOrderId > 0){
                            //Generar inserción de mensajes
                                $newContent=sendMessages($content, $genOrderId, $customer, 1, null);
                                $pedido=mysqli_real_escape_string($ordersBD, json_encode($newContent));

                            //actualizar pedido
                                mysqli_query($ordersBD, "UPDATE pedidos SET content='$pedido' WHERE order_id='$genOrderId'");

                            //adjuntar los archivos al pedido (si aplica)
                                processRqFiles($newContent, "order", $customer, $genOrderId);

                            //eliminar los ítems del carro
                                deleteCartItems($content);
                        } else{
                            exit("<script>alert('Ha ocurrido un error al generar el pedido. Por favor intenta nuevamente más tarde.'); window.location.href='/transac-flow/cart/';</script>");
                        }
                        
                        if ($total > 0){ $goPayment=true; }
                    }

                #GENERAR ORDEN DE PAGO (SI APLICA)
                    if (@$goPayment == true){
                        if (@$genOrderId > 0) {
                            $killPay_Error="<script>alert('Ha ocurrido un error al generar la orden de pago. Por favor intenta nuevamente más tarde.'); window.location.href='/transac-flow/cart/';</script>";

                            $result = array();
                            $ch = curl_init("ip.paylink/create.php?order=".encode($genOrderId));
                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                            curl_setopt($ch, CURLOPT_HEADER, 0);
                            $result = curl_exec($ch);
                            curl_close($ch); if (empty($result)){ exit($killPay_Error); }

                            $result = json_decode($result, true, 512, JSON_BIGINT_AS_STRING);
                            $payOrder = $result['result'];

                            if ($payOrder == '0'){ exit($killPay_Error); }

                            $payLog=array();
                            $payLog[0]['id']=$payOrder; $payLog[0]['st']=false; $payLog[0]['dt']=$fecha_actual;
                            $payLog=mysqli_real_escape_string($ordersBD, json_encode($payLog));
                            mysqli_query($ordersBD, "UPDATE pedidos SET pay_log='$payLog' WHERE order_id='$genOrderId'");

                            //$authKey="m".$payOrder;
                        } else{
                            $msg=$errorMsg;
                        }
                    }

                #NOTIFICACIÓN AL SOCKET (SOLO PARA LOS COMPLETADOS)

                #REDIRECCIÓN SI TODO ESTÁ OK
                    if (!isset($msg) && !empty($authKey)){ $authKey=encode($authKey);
                        $finishURL = "//www.walktechnology.cl/transac-flow/checkout/result/?authKey=".$authKey;
                        if (isset($payOrder) && !empty($payOrder)){ //ya viene codificado
                            header("Location: ../payment/?id=".urlencode($payOrder)."&auth=".urlencode(base64_encode(encode($finishURL)))); exit();
                        } else{
                            header("Location: ".$finishURL);
                        }
                    } else{
                        $msg=$errorMsg;
                    }
            } else{
                if (!isset($msg)){ $msg=$errorMsg; }
                if (isset($logicCheckUpdate)){
                    if (empty($cart)){
                        header("Location: /transac-flow/cart/?msg=2");
                    } else{
                        if (isset($_GET['fastCheck'])){ $q="&msg=2"; }
                        else{ $q="?msg=2"; }
                        header("Location: ".$_SERVER["REQUEST_URI"].$q); //recargar página para mostrar los cambios
                    }
                }
            }
        }

    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';
?>

<body style="/*background: linear-gradient(rgba(24, 6, 46,0.5),rgba(24, 6, 46,0.5)), url(<?=$assetsLink?>images/12399.jpg), top, no-repeat;background-size: cover;background-attachment: fixed;background-position: top;background-repeat: no-repeat;*/background: linear-gradient(rgba(24, 6, 46,0.5),rgba(24, 6, 46,0.5)), url(<?=$assetsLink?>images/milky-way-mountains.jpg), top, no-repeat;background-size: cover;background-attachment: fixed;background-position: center;background-repeat: no-repeat; /*https://image.freepik.com/free-photo/green-northern-lights_159067-366.jpg*/" onkeypress="return pulsar(event)"><!--https://image.freepik.com/free-photo/northern-lights-bridge-with-illumination_159067-320.jpg-->
    <div class="mobOnly-centr-centro-pag steps-breadcrumb">
        <div class="step-container"><center>
            <img src="<?=$assetsLink?>images/walking.svg" class="tracking-walker"><!--<img src="<?=$assetsLink?>images/shoe-prints.svg" class="shoe-size">--><br>
            <span class="stp-holder">Paso 1</span><br>
            <span class="stp-detail">Confirma</span>
        </center></div>
        <div class="step-container"><center>
            <img src="<?=$assetsLink?>images/shoe-prints-dark.svg" class="shoe-size"><br>
            <span class="stp-holder">Paso 2</span><br>
            <span class="stp-detail">Paga</span>
        </center></div>
        <div class="step-container"><center>
            <img src="<?=$assetsLink?>images/shoe-prints-dark.svg" class="shoe-size"><br>
            <span class="stp-holder">Paso 3</span><br>
            <span class="stp-detail">¡Listo!</span>
        </center></div>
    </div>
    <div class="acc-side desktop-only">
        <div class="large-6 medium-12 right-align acc-side">
            Estás completando esta transacción como <a href="/account/dashboard/" class="white-font wf-hover cursiva bold"><?=$name=ucwords(mb_strtolower(getName($myid,null)))?></a>.<br>
            <a href="/account/logout/?redir_to=<?=$here?>" class="white-font wf-hover cursiva bold">¿No eres <?=$name?>?, <span class="subrayado">inicia sesión nuevamente</span>.</a>
        </div>
    </div>
    <div class="acc-side mobile-only" style="top: 0 !important;">
        <div class="large-6 medium-12 right-align acc-side" style="top: 0 !important;">
            Estás completando esta transacción como <a href="/account/dashboard/" class="white-font wf-hover cursiva bold"><?=$name=ucwords(mb_strtolower(getName($myid,null)))?></a>.<br>
            <a href="/account/logout/?redir_to=<?=$here?>" class="white-font wf-hover cursiva bold">¿No eres <?=$name?>?, <span class="subrayado">inicia sesión nuevamente</span>.</a>
        </div>
    </div>
    
    <hr><?php

    if (isset($msg)){
        echo'<div class="w-100p white-bg dark-font centr-centro-pag" style="padding: 18px; font-family: Titillium-Bold; margin-top: 13px; margin-bottom: -12px;">
            <img src="'.$assetsLink.'images/exclamation-circle-dark.svg" style="height: 24px; margin-top: 3px;"> &nbsp;'.$msg.'
        </div>';
    }

    if (@$_GET['msg'] == 2){
        echo'<div class="w-100p white-bg dark-font centr-centro-pag" style="padding: 18px; font-family: Titillium-Bold; margin-top: 13px; margin-bottom: -12px;">
            <img src="'.$assetsLink.'images/exclamation-circle-dark.svg" style="height: 24px; margin-top: 3px; margin-right: 7px;"> &nbsp;Lo sentimos, no es posible crear transacciones en las que el vendedor sea el comprador, por lo que se han deseleccionado algunos ítems del carro.<br>Por favor verifica nuevamente el detalle de la compra o requerimiento para continuar.
        </div>';
    } ?>

    <div class="medium-container" id="parentContainer" style="/*background: rgb(0,0,0,.25)*/"><?php
    if ($coherencia == true){ ?>
        <form action="" method="post">
            <!-- L1 -->
            <div class="step-alignment">
                <div class="grid-x grid-padding-x" style="width: 100%;">
                    <div class="large-1 medium-1 small-12 cell">
                        <div class="step">
                            <span class="holder">PASO</span>
                            <span class="no">1</span>
                        </div>
                    </div>
                    <div class="large-8 medium-8 small-12 cell">
                        <span class="stp-title">CONFIRMA QUE TODO ESTÁ EN ORDEN</span>
                        <span class="stp-description">Es necesario para asegurarnos que lo que pediste es lo que querías 😉.<br>Oprime el botón "Continuar" una vez que estés segur@ para realizar el pago.</span>
                    </div>
                    <div class="large-3 medium-3 small-12 cell centr-centro-pag">
                        <div class="mobile-only"><br><br><br></div>
                        <button type="submit" class="button secondary searcherbtns-formato w-100p ff-Tt-Bold-hover" style="border-radius: 30px; margin-bottom: 0px; border: 3px solid #4b00b5; box-shadow: 0px 0px 5px 6px rgb(255,255,255,0.3);">CONTINUAR &nbsp;<img src="<?=$assetsLink?>images/chevron-right.svg" style="height: 23px;     margin-top: -5px;"></button>
                    </div>
                </div>
            </div>
            <!-- L2 -->
            <br><div class="grid-x grid-padding-x" style="width: 100%;">
                <div class="large-8 medium-12 cell">
                    <h4 class="checkout-h4">Esto es lo que estás comprando/solicitando...</h4><?php

                $shpCount=0; foreach ($carro as $sellerId => $data){
                    foreach ($data as $shipWay => $infinf){
                        foreach ($infinf as $shipId => $infer){
                            foreach ($infer as $origenAdrId => $infur){
                                foreach ($infur as $destAdrId => $inf){
                                    $shippingLabel=null; $ship404=null;
                                    $p=@$inf[0]['price'];
                                    if ($p > 0){ $pNote=" <em>($".number_format($p,0,',','.').")</em>"; } else{ $pNote=null; }



                                    if ($shipWay == "rt"){
                                        if (!empty($inf[0]['name'])){ $nm=" en ".$inf[0]['name']; }
                                        else{ $nm=null; }
                                        $shipNm="Para retiro".$nm.@$pNote; $envioPor=null;
                                    }
                                    elseif ($shipWay == "rtx"){ $shipNm="En punto de encuentro".@$pNote; $envioPor=null; }
                                    elseif ($shipWay == "dig"){ $shipNm="A distancia".@$pNote; $envioPor=null; }
                                    elseif ($shipWay == "wd"){ $shipNm="Walk Delivery".@$pNote; $shpCount++; $envioPor="ENVÍO ".$shpCount." POR "; }
                                    elseif ($shipWay == "ws"){ $shipNm="Walk Shipping".@$pNote; $shpCount++; $envioPor="ENVÍO ".$shpCount." POR "; }
                                    elseif ($shipWay == "ss"){ $shipNm=$inf[0]['name'].@$pNote; $shpCount++; $envioPor="ENVÍO ".$shpCount." POR "; }
                                    elseif ($shipWay == "ts"){ $shipNm=$inf[0]['name'].@$pNote; $shpCount++; $envioPor="ENVÍO ".$shpCount." POR "; }
                                    elseif ($shipWay == "ac"){ $shipNm="A acordar".@$pNote; $envioPor=null; }
                                    elseif ($shipWay == "delivery"){ $shipNm="EL VENDEDOR".@$pNote; $shpCount++; $envioPor="ENVÍO ".$shpCount." POR "; }
                                    else{ $ship404=true; }

                                    if (!isset($ship404)){ $shippingLabel='<b>'.mb_strtoupper($envioPor).$shipNm.'</b> ·'; } echo'

                                    <!-- CHECKOUT CARD -->
                                    <div style="opacity: 0.9; margin-bottom: 20px;">
                                        <div class="h4" style="font-family: Titillium-Regular; letter-spacing: .2px; padding: .5px 15px; border-top-left-radius: 11px; border-top-right-radius: 11px; margin-bottom: 0; width: fit-content; z-index: 999; position: relative; background: #a1007d/*#f1004d*/; border-bottom-right-radius: 9px;">'.$shippingLabel.' Ofrecido por <a target="_blank" href="/profile/?id='.encode($sellerId).'" class="white-font wf-hover">'.ucwords(mb_strtolower($seller[$sellerId])).'</a></div>
                                        <div style="border-top-right-radius: 11px; border-bottom-right-radius: 11px; border-bottom-left-radius: 11px; background: #560cdf/*#74005a#a1007d#a10034#dd0000;*/">';
                                            $s=0; foreach ($inf[1] as $x => $cont){ $s++; echo'
                                                <div class="card marg-0 white-font" style="padding: 15px; border-radius: 7px; /*background: #4f0075;*/">
                                                        
                                                    <div class="grid-x" style="opacity: .95; background: #4f0075;">';
                                                        if ($cont['itmType'] == 1){ echo'
                                                            <div class="large-2 medium-4 small-4 centr-centro-pag white-bg">
                                                                <img src="'.imageSrcMaker($cont['itmType'], $cont['itmImag']).'" style="max-width: 100%; max-height: 139px;">
                                                            </div>';
                                                        } else{ echo'
                                                            <div class="large-2 medium-4 small-4" style="background: url('.imageSrcMaker($cont['itmType'], $cont['itmImag']).'); background-size: cover; background-position: center;"></div>';
                                                        } echo'
                                                        <div class="large-8 medium-8 small-8" style="padding: 13.4px; padding-top: 6px;">
                                                            <span style="font-size: 1.78em; font-family: Titillium-Bold; letter-spacing: .13px;"><a target="_blank" href="'.linkMaker($cont['itmType'], $cont['itmNumb']).'" class="white-font wf-hover" style="line-height: 29px;">'.$cont['itmName'].'</a></span>
                                                            <div class="grid-x">
                                                                <div class="medium-8 small-12" id="meh'.$x.'"><div class="overflow-x-pinkStyle" style="max-height: 98px; overflow-y: auto; overflow-x: hidden;">';
                                                                    if (!empty($cont['sellDat']['pComment'])){
                                                                        echo'<center><span style="font-size: 1.13em;"><em>'.$cont['sellDat']['pComment'].'</em></span></center>';
                                                                        unset($cont['sellDat']['pComment']);
                                                                    } echo'

                                                                    <ul style="list-style: square; margin-bottom: 0;">';
                                                                        itemGlosa($cont); echo'
                                                                    </ul>
                                                                </div></div>
                                                                <div class="medium-4 small-12 grid-x">
                                                                    <div class="small-12 mobile-only"><span style="font-size: .1em;">.</span></div>';

                                                                if ($cont['vMethod']==="now" OR $cont['vMethod']==="cart"){
                                                                    if ($cont['quantit'] > 0){ echo'
                                                                        <div class="medium-12 small-6 centr-centro-pag">
                                                                        <span style="font-size: 1.54em;">$'.number_format($cont['unitPri'],0,',','.');
                                                                            if (!empty($cont['sellDat']['unit'])){
                                                                                 echo'&nbsp;
                                                                                <a class="tipDoor desktop-only" style="font-size: 0.89em !important;">
                                                                                    <img src="'.$assetsLink.'images/question-circle-white.svg" style="height: 21px; margin-top: -9px;">
                                                                                    <span class="dark-font tipContent">Su venta es por '.mb_strtolower($cont['sellDat']['unit']).'
                                                                                    </span>
                                                                                </a>';
                                                                            } echo'
                                                                        </span>
                                                                        </div><div class="medium-12 small-6 centr-centro-pag">
                                                                        <span class="checkout-mrg" style="font-size: 2.9em;">X'.$cont['quantit'].'</span>
                                                                        </div>';
                                                                        $finalPrice='$'.number_format($cont['totalPr'],0,',','.').'.-';
                                                                    } elseif (@$cont['unitPri'] > 0){ ?>
                                                                        <script>document.getElementById("meh<?=$x?>").setAttribute("class", "small-12");</script><?php
                                                                        $finalPrice='$'.number_format($cont['totalPr'],0,',','.').'.-';
                                                                    } else{
                                                                        echo'<div class="small-12 centr-centro-pag mg-9">
                                                                            <h5 class="cursiva">Sin información del precio</h5>
                                                                        </div>'; //?? qué hacer aquí???!!!
                                                                    }
                                                                } elseif ($cont['vMethod'] === "quotation"){
                                                                    if ($cont['quantit'] > 0){ echo'
                                                                        <div class="medium-12 small-6 centr-centro-pag">
                                                                            <span style="font-size: 2.4em;">X'.$cont['quantit'].'</span>
                                                                        </div>';
                                                                    } else{ ?>
                                                                        <script>document.getElementById("meh<?=$x?>").setAttribute("class", "small-12");</script><?php
                                                                    }
                                                                    $finalPrice="Por cotizar";
                                                                } else{
                                                                    if ($cont['quantit'] > 0){ echo'
                                                                        <div class="medium-12 small-6 centr-centro-pag">
                                                                            <span style="font-size: 1.54em;">$'.number_format(@$cont['dealPrice'],0,',','.').'</span>
                                                                        </div>
                                                                        <div class="medium-12 small-6 centr-centro-pag">
                                                                            <span class="checkout-mrg" style="font-size: 2.4em;">X'.$cont['quantit'].'</span>
                                                                        </div>';
                                                                    } else{ ?>
                                                                        <script>document.getElementById("meh<?=$x?>").setAttribute("class", "small-12");</script><?php
                                                                    }
                                                                    $finalPrice="Por negociar";
                                                                } echo'

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="large-2 small-12 centr-centro-pag checkout-pinklabel" style="background-color: deeppink; font-size: 1.4em; font-size-adjust: auto;">
                                                            '.$finalPrice.'
                                                        </div>
                                                    </div>

                                                    <div class="acordeon">
                                                        <input onclick="infinity('.$cont['cartKey'].')" type="radio" name="ac" id="ac'.$cont['cartKey'].'">
                                                        <label for="ac'.$cont['cartKey'].'" class="acordeon-titulo marg-0">
                                                            Detalles e Información Adicional<!-- de Entrega y Origen-->
                                                            <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                                                        </label>
                                                        <div class="acordeon-content white-font">
                                                            <div id="loader'.$cont['cartKey'].'" class="centr-centro-pag">
                                                                <div>
                                                                    <img src="'.$assetsLink.'infinity-loader.svg" style="width: 150px;">
                                                                    <span style="font-family: Titillium-Bold; font-size: 2em;">CARGANDO...</span>
                                                                </div>
                                                            </div>
                                                            <div id="content'.$cont['cartKey'].'"><!-- no te engañes, no podrás "violar" el sistema (10^-17). Te esperamos 😉... --></div>
                                                            <input type="hidden" id="marker'.$cont['cartKey'].'" value="15">
                                                        </div>
                                                    </div>
                                                </div>';

                                                if (!isset($tope)){ $tope=$cont['cartKey']; }
                                                elseif ($tope < $cont['cartKey']){ $tope=$cont['cartKey']; }
                                            } echo'
                                        </div>
                                    </div>
                                    <!-- END CHECKOUT CARD -->';
                                }
                            }
                        }
                    }
                }
                    
                ?></div>
                <div class="large-4 medium-12 cell">
                   <div class="mobile-only"></div>
                    <h4 class="checkout-h4">La compra es...</h4>
                        <select name="assignOrder">
                            <option value="default">Para mí</option><?php
                            $lookup = mysqli_query($accBD, "SELECT edge_id, cta_child, privilegios, estado FROM accounts_edge WHERE cta_padre='$myid'");
                            while ($edge = mysqli_fetch_assoc($lookup)){ $pack=array();
                                $pack["bus"] = encode($edge['cta_child']);
                                $pack["bridge"] = encode($edge['edge_id']); echo'
                                <option value="'.urlencode(base64_encode(json_encode($pack))).'">Para '.ucwords(mb_strtolower(getName($edge['cta_child'], null))).'</option>';
                            }
                        ?></select><br><?php

                    if (@$subtotalPr > 0 OR @$subtotalSv > 0 OR @$subtotalShipping > 0 OR @$subtotal_SRecs > 0){ ?>
                        <h4>Esto es lo que vas a pagar...</h4>
                        <div class="sumside-cart" style="background: rgb(255,255,255,0.3) !important;">
                           <div class="in-pargin"><?php
                                if ($subtotalPr > 0){ echo'
                                    <h5 class="marg-0"><b>Productos:</b> $'.number_format($subtotalPr,0,',','.').'</h5>';
                                }
                                if ($subtotalSv > 0){ echo'
                                    <h5 class="marg-0"><b>Servicios:</b> $'.number_format($subtotalSv,0,',','.').'</h5>';
                                } echo'

                                <h5 class="marg-0"><b>Envío:</b> $'.number_format($subtotalShipping,0,',','.').'</h5>';
                                if ($subtotal_SRecs > 0){ echo'
                                    <h5 class="marg-0"><b>Recargos:</b> $'.number_format($subtotal_SRecs,0,',','.').'</h5>';
                                }

                                $total = $subtotalPr + $subtotalSv + $subtotalShipping + $subtotal_SRecs; echo'
                                <h3 style="font-family: Titillium-Bold;">TOTAL: <span class="subrayado">$'.number_format($total,0,',','.').'</span>.-</h3>';
                            ?></div>
                        </div><br><?php
                    } ?>
                   
                    <h4 class="checkout-h4">Para este pedido vamos a emitir...
                        <a class="tipDoor">
                            <img src="<?=$assetsLink?>images/exclamation-circle.svg" style="margin-top: -4px; height: 24px;">
                            <span class="dark-font tipContent" style="font-size: 0.63em;">Los documentos tributarios serán emitidos por cada vendedor, <b>siempre y cuando el artículo a comprar esté marcado como "facturable"</b>.</span>
                        </a>
                    </h4>
                        <div class="acordeon">
                            <input type="radio" name="dte" id="boleta" value="0" checked>
                            <label for="boleta" class="acordeon-titulo marg-0"><img src="<?=$assetsLink?>images/file-invoice-dollar.svg" style="height: 24px; margin-top: -3px;"> Boleta</label>
                        </div>
                        <div class="acordeon">
                            <input type="radio" name="dte" id="Factura" value="1">
                            <label for="Factura" class="acordeon-titulo marg-0"><img src="<?=$assetsLink?>images/file-invoice.svg" style="height: 24px; margin-top: -3px;"> Factura</label>
                            <div class="acordeon-content white-font">
                                <input class="displayBlock" type="text" name="factData[rut]" placeholder="RUT" value="<?=@$finf['rut']?>">
                                <input class="displayBlock" type="text" name="factData[rs]" placeholder="Razón Social" value="<?=@$finf['rs']?>">
                                <input class="displayBlock" type="text" name="factData[giros]" placeholder="Giro/s" value="<?=@$finf['giros']?>">
                                <input class="displayBlock" type="text" name="factData[tel]" placeholder="Teléfono" value="<?=@$finf['tel']?>">
                                <input class="displayBlock" type="text" name="factData[dir]" placeholder="Dirección" value="<?=@$finf['dir']?>">
                                <input class="displayBlock" type="text" name="factData[comuna]" placeholder="Comuna" value="<?=@$finf['comuna']?>">
                                <input class="displayBlock" type="text" name="factData[ciudad]" placeholder="Ciudad" value="<?=@$finf['ciudad']?>">
                            </div>
                        </div>
                </div>
            </div>
            <!-- L3 -->
            <br><input type="hidden" name="aguila" value="1">
            <button type="submit" class="button secondary searcherbtns-formato w-100p ff-Tt-Bold-hover" style="border-radius: 30px; margin-bottom: 0px; border: 3px solid #4b00b5; box-shadow: 0px 0px 5px 6px rgb(255,255,255,0.3);">CONTINUAR &nbsp;<img src="<?=$assetsLink?>images/chevron-right.svg" style="height: 23px; margin-top: -5px;"></button>
        </form><?php
    } else{ //echo $problem.$id; print_r($data);

        unset($cart); $cart[$id]=$data;
        $banShippingQuoter=true; //no es necesario, ya que el ovni trae el juego de configuración de entregas si aplica al caso (y se evita repetir y sobrecargar la bd)
        require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/cartCore.php';

        foreach ($carro as $k1 => $v1){
            foreach ($v1 as $k2 => $v2){
                foreach ($v2 as $k3 => $v3){
                    foreach ($v3 as $k4 => $v4){ //hasta acá llegaba antes para problema con un producto (ult. mod 25-07-2021) || si hay problemas es porque algo es incompatible con el recorrido del array
                        foreach ($v4 as $k5 => $v5){
                            foreach ($v5 as $k6 => $v6){
                                foreach ($v6 as $k7 => $v7){
                                    //echo "<br>--".$v7['cartKey']."--".$id."--<br>"; print_r($v7);
                                    if (@$v7['cartKey'] === @$id){
                                        $carro=$v7; break;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        } ///print_r($carro); 

        function killItem($id){
            global $alienBD, $authBD, $accBD;

            $cart=getCart();
            if (empty($cart)){ exit("Ha ocurrido un error interno"); }

            if ($cart[1] == "logged"){
                $table="accounts"; $sp="cart"; $where="wid"; $wid=mysqli_real_escape_string($accBD, $cart[2]);
            } elseif ($cart[1] == "temp"){
                $table="temp_carts"; $sp="content"; $where="walker_id"; $wid=mysqli_real_escape_string($accBD, $cart[2]);
            } else{ exit("Error al obtener información"); }

            unset($cart[0][$id]); $saveThis=mysqli_real_escape_string($accBD, json_encode($cart[0]));
            mysqli_query($accBD, "UPDATE $table SET $sp='$saveThis' WHERE $where='$wid'");
        }

        if (isset($_GET['fastCheck'])){ $f="&fastCheck=".$_GET['fastCheck']; $ff=$f; }
        function finiteIncatatem(){
            #ELIMINAR ÍTEM DEL CARRO
                killItem($id);

            #RECARGAR PÁGINA Y MOSTRAR MENSAJE QUE EL ÍTEM SE ELIMINÓ
                global $f;
                exit('<script>window.location.href="?msg=Uno o más ítems del carro fueron eliminados automáticamente (se detectaron datos corruptos)'.@$f.'";</script>');
        }

        if ($problem === 'unknownMethod'){
            finiteIncatatem();
        } elseif ($problem === 'unknownOffer'){
            finiteIncatatem();
        } elseif ($problem === 'wrongDeal'){
            $humanProblem='Debes proporcionar tu oferta inicial para negociar';
            $dealInsteadOvni=true;
        } elseif ($problem === 'unknownType'){
            finiteIncatatem();
        } elseif ($problem === 'badShipid'){
            $humanProblem='Por favor selecciona nuevamente el medio de entrega';
        } elseif ($problem === 'zoneInsteadAdr'){
            $humanProblem='Selecciona una dirección de entrega';
        } elseif ($problem === 'adrNotAgree'){
            $humanProblem='Por favor selecciona la dirección de entrega nuevamente';
        } elseif ($problem === 'badDeltype'){
            $humanProblem='Por favor reingresa los datos de entrega';
        } elseif ($problem === 'unknownShipway' && ($data['type'] === "cart" OR $data['type'] === "now")){
            $humanProblem='Por favor selecciona nuevamente el medio de entrega';
        } else{
            $humanProblem='Error desconocido. Intenta vaciar el carro y agregar todo nuevamente.';
            $doh=true;
        }

        ?><span style="font-size: 1.9em;font-family: Titillium-Bold;line-height: 29px;margin-top: 9px;display: block;background: #03e3a0;border-radius: 36px;padding: 13px;/* color: beige; */color: #f8f8f8; margin-bottom: 20px; opacity: .89;" class="center"><img src="<?=$assetsLink?>images/exclamation-triangle.svg" style="height: 24px; margin-top: -4px;"> &nbsp; <?=@$humanProblem?><?php if (isset($doh)){ echo'<span style="font-size: .8em !important;display: block;font-family: Titillium-Light;">Si el problema persiste, por favor contáctanos.</span>'; exit(); } ?></span>

        <!--<hr style="max-width: 90%;">-->
        <div class="grid-x grid-padding-x">
            <div class="large-4 medium-6 small-12" style="background: url(<?=$assetsLink?>cartItmCover.svg), url(<?=imageSrcMaker($carro['itmType'], $carro['itmImag'])?>); background-size: cover; background-position: center;">
                <div class="ccart-style overflow-x-pinkStyle" style="padding: .9rem; height: 100%; overflow-y: auto; overflow-x: hidden;">
                    <span style="font-size: 1.78em; font-family: Titillium-Bold; letter-spacing: .13px;"><a target="_blank" href="<?=linkMaker($carro['itmType'], $carro['itmNumb'])?>" class="white-font wf-hover" style="line-height: 29px;"><?=$carro['itmName']?></a></span>
                    <style>ul li h6{ font-size: 1.19em !important; }</style><?php

                    if (!empty($carro['sellDat']['pComment'])){
                        echo'<center><span style="font-size: 1.13em;"><em>'.$carro['sellDat']['pComment'].'</em></span></center>';
                        unset($carro['sellDat']['pComment']);
                    } echo'

                    <ul style="list-style: square; margin-bottom: 0;">';
                        itemGlosa($carro); echo'
                    </ul>';
                    ?>
                </div>
            </div>
            <div class="large-8 medium-6 small-12 cell">
                <!--<span style="font-size: 1.9em; font-family: Titillium-Bold; line-height: 29px; margin-top: 9px; display: block;">Selecciona una dirección de entrega</span>
                <hr style="/*margin-top: 0;*/">-->
                <?php
                $saverInfo=$info;
                unset($_GET); $_GET['id']=$id; if (isset($ff)){ $_GET['fastCheck']=true; }
                require "ovni.php"; $info=$saverInfo;
                ?>
            </div>
        </div><?php
    } ?></div>
<div class="modal" id="loading">
    <div class="centr-centro-pag">
        <span style="font-family: Titillium-Bold;position: absolute;font-size: 2em;">CARGANDO...</span>
        <img src="<?=$assetsLink?>loading.svg" style="width: 30vw;">
    </div>
</div>
</body>
<?php if ($coherencia==true){ ?>
    <script><?php require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . "/js/disableSubmitWithEnter.js"; ?>
        function infinity(id){
            if($('#ac'+id).prop('checked') && document.getElementById("marker"+id).value == 15) {
                var tope=<?=$tope?>; document.getElementById("marker"+id).setAttribute("value", "16");

                for (var banana=0; banana <= tope; banana++){
                    if ($('#content'+banana).length && banana != id) {
                        $('#ac'+banana).removeAttr('checked');
                        document.getElementById('content'+banana).innerHTML='';
                        document.getElementById("marker"+banana).setAttribute("value", "15");
                    }
                }

                $.ajax({
                    type: 'POST',
                    url: 'ovni.php?id='+id,
                    data: null, //$('#fulfillmentConfigs').serialize()
                    beforeSend: function () {
                        document.getElementById("loader"+id).style="display: block;";
                        document.getElementById("content"+id).style="display: none;";
                    },
                    success: function (data){ //window.location.hash = '#focusme';
                        document.getElementById("loader"+id).setAttribute("style", "display: none !important;");
                        document.getElementById("content"+id).style="display: block;";
                        $("#content"+id).html(data);
                    },
                    error: function (data){
                        document.getElementById("loader"+id).setAttribute("style", "display: none !important;");
                        document.getElementById("content"+id).style="display: block;";
                        $("#content"+id).html("<div style='height: 115px;'><div class='centr-centro-pag'><h1 class='marg-0' style='font-family: Titillium-Bold;'>¡Nooo 😫!</h1></div><div class='centr-centro-pag' style='margin-top: -13px;'><h3 class='marg-0'>Ha ocurrido un error</h3></div></div>");
                    }
                });
            } else{
                let urgent=document.getElementById('ac'+id); urgent.checked = !urgent.checked;
                document.getElementById('content'+id).innerHTML='';
                document.getElementById("marker"+id).setAttribute("value", "15");
            }
        }
<?php } ?>
</script>
<?php $disableCartBtn=true; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>