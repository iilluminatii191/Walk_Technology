<?php
    if (!empty($cart)){
        $carro=array(); $subtotalPr=0; $subtotalSv=0; $subtotalShipping=0; $subtotal_SRecs=0;
        $x=0; foreach ($cart as $key => $data){ $x++; $sellingInfo=array();
            if (isset($_GET['procOrder']) && isset($data['go'])){ header("Location: prepareOrder.php"); }
            if (isset($ignoreUncheckeds)){ if (@$data['mark'] == -1){ continue; } }

            if (isset($data['deltype'])){
                $dId = mysqli_real_escape_string($accBD, htmlspecialchars(@$data['delid']));
                if ($data['deltype'] == 0){ //Zona
                    $shipZ=$dId;// echo"<script>alert(123);</script>";
                } elseif ($data['deltype'] == 1){ //Dirección
                    $gAdr=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT zona FROM acc_address WHERE adr_id='$dId'"));
                    if (!empty($gAdr)){
                        $shipZ=$gAdr['zona'];// echo"<script>alert(456);</script>";
                    } else{
                        if (!isset($actualZid)){ $actualZid=getActualZoneId(); }
                        $shipZ=$actualZid;// echo"<script>alert(789);</script>";
                    }
                }// echo"<script>alert('banana');</script>";
            }

            #Obtener información del ítem, vendedor y envío
                $invId = mysqli_real_escape_string($alienBD, htmlspecialchars($data['offer']));
                if ($data['type'] == 1){ //Producto
                    $shipWay=@$data['shipw'];
                    $shipId = mysqli_real_escape_string($alienBD, htmlspecialchars(@$data['shipId']));

                    $data['cant']=floatval($data['cant']);

                    if (isset($inv)){
                        foreach ($inv as $kay => $arr){
                            $myName="inv".$kay;
                            if (@$$myName === $invId){
                                $inv[$key] = $inv[$kay]; $setThisInv=false; break;
                            } else{
                                $setThisInv=true;
                            }
                        }
                    } else{ $setThisInv=true; }

                    if ($setThisInv == true){
                        $myName="inv".$key; $$myName=$invId;
                        $inv[$key]=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT pid, bloque, acc_owner, stock, stock_type, stock_unity, disp, launch_date, next_rep, estado, shipping_configs, facturable, address_id, adr_zone_cache, estado_pub FROM pr_inventory WHERE inventor_id='$invId'"));
                    }

                    if (empty($inv[$key])){
                        #ELIMINAR ÍTEM DEL CARRO
                        $fromInside=true; $_GET['action']="delete"; $_GET['id']=$key;
                        include $_SERVER['DOCUMENT_ROOT'] . '/transac-flow/cart/dog.php';
                        unset($_GET['action']); unset($_GET['id']);

                        #DESCONTENER ÍTEM DE LA ITERACIÓN
                        unset($$myName); unset($inv[$key]); continue;
                    }

                    ### VERIFICAR QUE EL STOCK SEA MAYOR A 0 (STOCK LIMITADO) ###

                        if ($inv[$key]['stock_type'] == 0){ //si el tipo de stock es limitado (0)
                            if ($inv[$key]['stock'] == 0){ // si el stock de esta oferta es 0...
                                
                                $maxStock=getPrMaxStock($inv[$key]['pid'], $inv[$key]['address_id'], $inv[$key]['stock'], $inv[$key]['stock_type'], $inv[$key]['acc_owner'], $inv[$key]['estado']);
                                if ($maxStock == 0){ //si el stock de las ofertas de este producto (que ofrece el mismo vendedor) sigue siendo 0, se debe alertar al cliente
                                    $ALERTA_NOSTOCK[$key]="noStock";

                                    #DESELECCIONAR EL ÍTEM (NO DEBE PROCESARSE LA COMPRA, YA QUE EL STOCK ES LIMITADO Y POR LO TANTO EL VENEDOR NO PODRÍA CUMPLIR)
                                    $fromInside=true; $_GET['action']="checker"; $_GET['id']=$key;
                                    $_GET['v1']="si";
                                    include $_SERVER['DOCUMENT_ROOT'] . '/transac-flow/cart/dog.php';
                                    unset($_GET['action']); unset($_GET['id']); unset($_GET['v1']);

                                }

                            } elseif ($data['cant'] > $inv[$key]['stock']){ //si la cantidad seleccionada supera el stock de esta oferta en particular, verificar si hay más stock que pueda suplir lo faltante

                                $maxStock=getPrMaxStock($inv[$key]['pid'], $inv[$key]['address_id'], $inv[$key]['stock'], $inv[$key]['stock_type'], $inv[$key]['acc_owner'], $inv[$key]['estado']);
                                if ($maxStock == 0){ //stock máximo agotado (puede que justo se haya vendido todo)

                                    $fromInside=true; $_GET['action']="checker"; $_GET['id']=$key; $_GET['v1']="si";
                                    include $_SERVER['DOCUMENT_ROOT'] . '/transac-flow/cart/dog.php';
                                    unset($_GET['action']); unset($_GET['id']); unset($_GET['v1']);

                                    $ALERTA_NOSTOCK[$key]="noStock";

                                } elseif ($data['cant'] > $maxStock){ //la cantidad agregada es insuficiente

                                    #ANOTAR ADVERTENCIA
                                        $ALERTA_QUANT_SUP_STOCK[$key]['unit']=$inv[$key]['stock_unity'];
                                        $ALERTA_QUANT_SUP_STOCK[$key]['mxS']=$maxStock;
                                        $ALERTA_QUANT_SUP_STOCK[$key]['cant']=$data['cant'];

                                    #ACTUALIZAR CANTIDAD ANOTADA A LA CANTIDAD MÁXIMA OBTENIDA
                                        $fromInside=true; $_GET['action']="update"; $_GET['id']=$key;
                                        $_GET['v1']=$maxStock;
                                        include $_SERVER['DOCUMENT_ROOT'] . '/transac-flow/cart/dog.php';
                                        unset($_GET['action']); unset($_GET['id']); unset($_GET['v1']);

                                    ##########################
                                    ## EL ÍTEM PUEDE PERMANECER SELECCIONADO... SE LE MOSTRARÁ UNA ÚLTIMA ADVERTENCIA JUSTO ANTES DE PAGAR
                                    #############################################################################################################
                                    #### MENSAJE VESTIGIO... EL ÍTEM NO PUEDE PASAR A PAGO PORQUE EL STOCK TIENDE A SER INSUFICIENTE. SI EL CLIENTE QUIERE COMPRAR MÁS, QUE HABLE CON EL VENDEDOR
                                    ###############################################################################################################
                                }
                            }
                        }

                    #############################################################

                    ###### AVISAR QUE SE ESTÁN USANDO DECIMALES (SI APLICA) #######
                        if ( !( isset($ALERTA_NOSTOCK[$key]) OR isset($ALERTA_QUANT_SUP_STOCK[$key]) ) ){
                            if (str_contains($data['cant'], ".") OR str_contains($data['cant'], ",")){ //is_float($data['cant'])
                                $ALERT_FLOAT_QUANT[$key]=true;
                            }
                        }
                    #############################################################

                    $prid=mysqli_real_escape_string($alienBD, htmlspecialchars($inv[$key]['pid']));
                    $sller=mysqli_real_escape_string($alienBD, htmlspecialchars($inv[$key]['acc_owner']));
                    $itmNumb=$prid; $origen=$inv[$key]['address_id'];

                    $prod=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT nombre, marca, images, estado, storability, blocks, variables FROM productos WHERE prid='$prid'"));

                    $precio = getPrInvPrice($invId, $data['cant'], false);
                    if (@$data['mark'] != -1){ $subtotalPr += @$precio[2]; }

                    $name = mb_strtoupper($prod['nombre']); //ucfirst(mb_strtolower(
                    $image = pr1stImage($prod['images']); //pr1stImgLoc

                    //Unidad, Disponibilidad (o datos de la preventa), etc.
                        $stock_unit=$inv[$key]['stock_unity']; $fromZcache=$inv[$key]['adr_zone_cache'];
                        if (!isset($unit[$stock_unit])){ $unit[$stock_unit] = stockUnity_name($stock_unit); }
                        $sellingInfo['unit']=$unit[$stock_unit];

                        if (!isset($estados[$inv[$key]['estado']])){ $estados[$inv[$key]['estado']]=prEstado_name($inv[$key]['estado']); }
                        $sellingInfo['estado']=$estados[$inv[$key]['estado']];

                        $var=json_decode($prod['variables'], true, 512, JSON_BIGINT_AS_STRING);
                        $blocks=json_decode($prod['blocks'], true, 512, JSON_BIGINT_AS_STRING);
                        $thisBlockId=$inv[$key]['bloque']; $v2extract=$blocks[$thisBlockId]['vars'];
                        if (!empty($v2extract) && !empty($var)){
                            foreach ($var as $var_id => $array){ $thisPrVar[$var_id]=$var[$var_id]['var']; }

                            $tivariabilis = explode(";", $v2extract);
                            $i=0; foreach ($tivariabilis as $buho => $varId){
                                if (!empty($varId)) {
                                    ++$i; $coma=null;

                                    if (isset($blockName[$thisBlockId])) { //si ya estaba definido, se acumula sobre sí
                                        $blockName[$thisBlockId] .= ", " . $thisPrVar[$varId];
                                    } else{ //sino, se pone "=" para que no salten los errores de que no existe
                                        $blockName[$thisBlockId] = $thisPrVar[$varId];
                                    }
                                }
                            }

                            $sellingInfo['vars']=$blockName[$thisBlockId]; unset($blockName[$thisBlockId]);
                        }

                        $sellingInfo['disp']=$inv[$key]['disp'];
                        $sellingInfo['launch_date']=$inv[$key]['launch_date'];
                } elseif ($data['type'] == 2){ //Servicio - Producto a Medida
                    $svS=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT categoria, stock_loc, loc_type, adr_id, seller_id, estado, shipping_configs, facturable, walk_del, agenda, estructura, disponibilidad, price_configs FROM sv_plantillas WHERE t_id='$invId'"));
                    if (empty($svS)){
                        #ELIMINAR ÍTEM DEL CARRO
                        $fromInside=true; $_GET['action']="delete"; $_GET['id']=$key;
                        include $_SERVER['DOCUMENT_ROOT'] . '/transac-flow/cart/dog.php';
                        unset($_GET['action']); unset($_GET['id']);

                        #DESCONTENER ÍTEM DE LA ITERACIÓN
                        unset($svS); continue;
                    }

                    $sinv[$key]=$svS; $myName="sinv".$key; $$myName=$invId;
                    $catInfo=catLookup($svS['categoria']); $origen=$sinv[$key]['adr_id'];

                    $itmNumb=$svS['categoria'];
                    $sller=$svS['seller_id'];

                    $name = mb_strtoupper($catInfo['etiqueta']);
                    $image = $catInfo['imagen']; //catImageLocation(

                    $pc=json_decode($svS['price_configs'], true, 512, JSON_BIGINT_AS_STRING);
                    if ($pc[0]['ct'] == 1){ //tarifa plana
                        $svPrice = $pc[1]['pv']; $sellingInfo['pComment'] = $pc[1]['pc'];
                    } elseif ($pc[0]['ct'] == 2){ //tarifa corregir??dinámica
                        $svPrice=svDynamicPrice_Calc($invId, @$data['sopts'], @$data['sched'], @$data['disps']);
                        if ($svPrice == null OR $svPrice == -12 OR $svPrice == -13){
                            unset($cart[$key]); //se elimina "temporalmente" (no del carro; corregir??)
                            continue;
                        }
                    } elseif ($pc[0]['ct'] == 0){ //tarifa manual
                        $data['method']="quotation"; $svPrice=0;
                    }

                    if (isset($data['shipw'])){
                        $shipWay=$data['shipw'];
                    } else{ $shipWay='0'; } //echo $key."->".$data['shipId']."<br>";
                    $shipId = mysqli_real_escape_string($alienBD, htmlspecialchars(@$data['shipId']));

                    $sellingInfo['selAgenda'] = @$data['sched'];
                    $sellingInfo['s'] = @$data['sopts']; //lo elegido del formulario
                    $sellingInfo['addons'] = @$data['addns'];
                    $sellingInfo['agenda'] = json_decode($svS['agenda'], true, 512, JSON_BIGINT_AS_STRING);
                    $sellingInfo['form'] = json_decode($svS['estructura'], true, 512, JSON_BIGINT_AS_STRING);
                    $sellingInfo['modals'] = json_decode($svS['disponibilidad'],true,512,JSON_BIGINT_AS_STRING);

                    if (isset($chequeoLogicaReview)){
                        #CHEQUEO DE VARIABLES SELECCIONADAS, SI LAS VARIABLES SON TODAS LAS REQUERIDAS...
                        if (!empty($sellingInfo['form'])){
                            foreach ($sellingInfo['form'] as $inputKey => $dedo){
                                if ($dedo["rf"] == 1){ //requerido
                                   foreach ($sellingInfo['s'] as $inpK => $value){
                                        if ($inpK == $inputKey){ //que corresponda el key obligatorio con el respondido
                                            if (empty($value)){ //si no se respondió, eliminarlo del carro y redirigir al servicio a completar el formulario de nuevo
                                                $fromInside=true; $_GET['action']="delete"; $_GET['id']=$key;
                                                include $_SERVER['DOCUMENT_ROOT'] . '/transac-flow/cart/dog.php';
                                                unset($_GET['action']); unset($_GET['id']);

                                                exit("<script>alert('Algunos campos obligatorios del formulario no fueron completados, por favor completalo nuevamente para continuar.'); window.location.href='/search/holder/servicio/?sc=".encode($svS['categoria'])."';</script>");
                                            }
                                            break; //frenar el recorrido del bucle
                                        }
                                   }
                                }
                            }
                        }
                        //$data['sopts'] = @$_POST['sellerOpts'];
                        //$data['sched'] = @$_POST['agenda'];
                        //$data['addns']

                        #CHEQUEAR QUE LA HORA A AGENDAR ESTÉ ACTIVA, SINO REDIRIGIR
                        $d=$sellingInfo;
                        if(!empty($d['selAgenda']) && !empty($d['agenda'])){
                            $agLabel=null;
                            foreach ($d['agenda'][0] as $kk => $data){
                                if ($kk == $d['selAgenda']){
                                    $ctt=$data; $act=strtotime(date("Y-m-d", time())); $loro=null;

                                    if ($act == strtotime($ctt['dia'])){
                                        $horaActual=strtotime(date("H:i", time())); //dar tolerancia de 15 minutos
                                        $thisHoraEn15Min=strtotime(date("H:i", strtotime($ctt['hora']."+ 15 minutes")));

                                        if ($horaActual > $thisHoraEn15Min){ $loro=true; }
                                    }
                                    elseif ($act > strtotime($ctt['dia'])){ $loro=true; }

                                    break;
                                }
                            }

                            if (@$loro == true){
                                $fromInside=true; $_GET['action']="delete"; $_GET['id']=$key;
                                include $_SERVER['DOCUMENT_ROOT'] . '/transac-flow/cart/dog.php';
                                unset($_GET['action']); unset($_GET['id']);

                                exit("<script>alert('La hora a agendar no es válida, por favor selecciona otra para continuar.'); window.location.href='/search/holder/servicio/?sc=".encode($svS['categoria'])."';</script>");
                            }
                        } unset($d);
                    }
                } else{ continue; }

                if (!isset($seller[$sller])){
                    $s=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT profile_showname, tipo FROM accounts WHERE wid='$sller'"));
                    $seller[$sller]=profileShowName($s, null, $sller);
                }

            #Reestructurar datos
                $destino=@$dId;//@$shipZ; //origen está definido atrás (dependiendo si es producto o servicio)
                $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['itmType'] = $data['type'];
                $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['itmNumb'] = $itmNumb; //$data['offer']
                $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['itmName'] = $name;
                $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['itmImag'] = $image;
                $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['cartKey'] = $key;
                $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['mark'] = @$data['mark'];
                $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['vMethod'] = $data['method'];
                $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['shippId'] = @$shipId;
                $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['zshipTo'] = @$shipZ;
                $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['zshipFr'] = @$fromZcache;
                if ($data['type'] == 1){
                    $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['unitPri'] = @$precio[4];
                    $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['quantit'] = $data['cant'];
                    $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['totalPr'] = @$precio[2];
                    $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['dealPrice'] = @$data['dealPrice'];
                } else{
                    $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['unitPri'] = $svPrice;
                    $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['quantit'] = @$data['cant'];
                    if (!empty($data['cant'])){ $cantidad=$data['cant']; } else{ $cantidad=1; }

                    $thisSubt = $svPrice * $cantidad;

                    if (@$data['mark'] != -1){ $subtotalSv += $thisSubt; }
                    $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['totalPr'] = $thisSubt;

                    #VALORES DE ENVÍO (TARIFAS SEGÚN MODALIDAD)
                    if ($shipWay === "delivery" OR $shipWay === "rt" OR $shipWay === "rtx"){ //delivery=medio de entrega definido por el vendedor (modalidad del servicio) | rtx=punto de encuentro (servicios)
                        #COMPILAR LAS MODALIDADES QUE TIENE DISPONIBLE ESTA OFERTA
                        $modTarifa=0; foreach ($sellingInfo['modals'] as $llave => $content) {
                            #BUSCAR LA/S MODALIDAD/ES QUE COINCIDA/N CON EL SHIPWAY SELECCIONADO
                            if ($shipWay === "delivery"){
                                if ($content['md'] != 1){ continue; } //domSM
                            } else{
                                if ($content['md'] != 2){ continue; } //rt y rtx de servicio
                                $rt=true;
                            }

                            #CALCULAR TARIFA
                            if (@$pc[0]['ct'] == 2){ //solo si es tarifa dinámica
                                foreach ($pc as $xxx => $bb){
                                    if ($xxx == 0){ continue; }
                                    if (!isset($bb['pv']) OR !is_numeric($bb['pv']) OR empty($bb['pv'])){ continue; }
                                    if ($bb['cr'] == -12){ // si el criterio es una modalidad (-12)
                                        if ($bb['co'][1] != $llave){ continue; }
                                        if ($bb['op'] == 0){ //operador 0 = es
                                            if ($bb['pi'] == 0){ //aumenta
                                                $modTarifa+=$bb['pv']; //se suma
                                            } elseif ($bb['pi'] == 1){ //disminuye
                                                $modTarifa-=$bb['pv']; //se resta
                                            } //el 3 es queda pendiente
                                        } elseif ($bb['op'] == 1){ //operador 1 = no es
                                            //aplicar la tarifa a todos las demás modalidades (menos esta obviamente)
                                            foreach ($modals as $kk => $pp){
                                                if ($bb['pi'] == 0){ //aumenta
                                                    $modTarifa+=$bb['pv']; //se suma
                                                } elseif ($bb['pi'] == 1){ //disminuye
                                                    $modTarifa-=$bb['pv']; //se resta
                                                } //el 3 es queda pendiente
                                            }
                                        }
                                    }
                                }
                            }
                        }

                        #DEFINIR TARIFA (REEMPLAZA EL PRECIO ANTERIOR QUE SE HUBIERE DEFINIDO, NO ES SUMATIVA)
                        $carro[$sller][$shipWay][@$shipId][$origen][$destino][0]['price']=$modTarifa;
                        $subtotalShipping = $modTarifa;
                            //+= para hacerlos sumativos a ambos calculos

                        if (isset($rt)){ unset($rt);
                            $carro[$sller][$shipWay][@$shipId][$origen][$destino][0]['name'] = adrNameV2(@$shipId);
                            $carro[$sller][$shipWay][@$shipId][$origen][$destino][0]['type'] = $shipWay;
                        }
                    }
                }
                $carro[$sller][$shipWay][@$shipId][$origen][$destino][1][$x]['sellDat'] = @$sellingInfo;

                if (isset($chequeoLogicaReview)){ //DEVOLVER ARRAY CON INFO DE VENDEDOR DE CADA OFERTA PARA HACER EL CHEQUEO DE LÓGICA DE VENTA
                    $logicCheck[$key] = $sller; //key es el número del ítem en el carro
                }

            #Acumular los ítems que "cambiaron" de precio y modificaciones que se hicieron en el carro

            #Guardar modificaciones al carro (si hubieron)
        }

        #COTIZAR VALORES DE ENVÍO
        if (!isset($banShippingQuoter)){
            foreach ($carro as $sller => $dat){
                foreach ($dat as $shipWay => $infinf){
                    foreach ($infinf as $shipId => $infer){
                        foreach ($infer as $origen => $infur){
                            foreach ($infur as $destino => $inf){ $thisTotal=0; $cantidad=array();
                                if (isset($carro[$sller][$shipWay][@$shipId][$origen][$destino][0]['price'])){ continue; } //pasar de largo si ya está calculado
                                $c=0; foreach ($inf[1] as $x => $f){
                                    //$shipId = $f['shippId']; (Vestigio, antes el shipid no estaba después del infinf)

                                    if (@$f['mark'] == -1){ continue; } else{ $c++; }
                                    $thisTotal+=$f['totalPr']; //Obtiene el total acumulado para esos productos (a lo mejor descuentos por monto del pedido)
                                    $cantidad[$c] = @$f['quantit'];
                                    if (isset($inv[$f['cartKey']])) {
                                        $thisInvs[$c] = $inv[$f['cartKey']];
                                    } elseif (isset($sinv[$f['cartKey']])) {
                                        $thisInvs[$c] = $sinv[$f['cartKey']];
                                    }
                                    $zonaTo=@$f['zshipTo']; $zonaFrom=@$f['zshipFr'];
                                }

                                if ($shipWay === "rt" && !empty($shipId)){
                                    $selectedStore=$shipId; //id de la dirección (tienda) seleccionada (se supone que para todos estos items)
                                    $microsuma_RT=0;

                                    #RECORRER TODOS LOS ÍTEMS QUE TIENEN ESTE MISMO DESPACHO A LA MISMA TIENDA Y GENERAR ARRAY (PICKUP) DE LOS MEDIOS DE RETIRO EN TIENDA (CADA ÍTEM PUEDE PROVENIR DE DISTINTAS TIENDAS, POR LO QUE PODRÍAN TENER DIFERENTES VALORES)
                                    $c=0; foreach ($inf[1] as $x => $f){
                                        if (@$f['mark'] == -1){ continue; } else{ $c++; }

                                        if (isset($inv[$f['cartKey']])){ $inventory=$inv[$f['cartKey']]; }
                                        else{ //eliminar ítem del carro
                                            $fromInside=true; $_GET['action']="delete"; $_GET['id']=$f['cartKey'];
                                            require $_SERVER['DOCUMENT_ROOT'] . '/transac-flow/cart/dog.php';
                                            unset($_GET['action']); unset($_GET['id']);
                                        }


                                        $thisAdrid = $inventory['address_id']; $stockTp=$inventory['stock_type'];
                                        $invZone=$inventory['adr_zone_cache']; $gThisDir['direccion']=null;

                                        if (!isset($gotRTfrom[$thisAdrid])){ //Para ahorrar recursos si ya se calculó el retiro en tienda con origen ($thisAdrid) esa sucursal (y destino; $selectedStore)
                                            $pid=$inventory['pid']; $sellerId=$sller;

                                            $shipConf = json_decode($inventory['shipping_configs'], true, 512, JSON_BIGINT_AS_STRING);
                                            $baseAdr = addressSellingConf($inventory['address_id']);
                                            $adrConf = json_decode($baseAdr['preferences'], true, 512, JSON_BIGINT_AS_STRING);

                                            $pickup=array(); require $_SERVER['DOCUMENT_ROOT'] . "/search/holder/producto/rt_underworker.php";
                                        } else{
                                            $tiendas[$selectedStore]['price']=$gotRTfrom[$thisAdrid];
                                        }

                                        #POR CADA UNO DE LOS ÍTEMS QUE SE HAYAN SELECCIONADO PARA RETIRO, SUMAR SU VALOR DE RECARGO (SI TIENE)
                                            #BUSCAR LA TIENDA EN EL ARRAY
                                                foreach ($pickup as $zonaTiendas => $tiendas){
                                                    if (isset($tiendas[$selectedStore])){
                                                        $subtotal_SRecs += @$tiendas[$selectedStore]['price'];
                                                        $microsuma_RT += @$tiendas[$selectedStore]['price'];
                                                        $gotRTfrom[$thisAdrid]=@$tiendas[$selectedStore]['price'];
                                                        break;
                                                    }
                                                }
                                    }

                                    $carro[$sller][$shipWay][@$shipId][$origen][$destino][0]['name'] = adrNameV2($selectedStore);
                                    $carro[$sller][$shipWay][@$shipId][$origen][$destino][0]['price'] = $microsuma_RT;
                                    $carro[$sller][$shipWay][@$shipId][$origen][$destino][0]['type'] = $shipWay;
                                    unset($microsuma_RT);

                                } elseif ($shipWay === "wd" && !empty($shipId)){
                                    $gShip=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT tarifa FROM walk_delivery WHERE profile_id='$shipId' AND zona='$zonaTo'"));

                                    $carro[$sller][$shipWay][@$shipId][$origen][$destino][0]['price'] = @$gShip['tarifa'];
                                    $carro[$sller][$shipWay][@$shipId][$origen][$destino][0]['name'] = "Walk Delivery";

                                    $subtotalShipping += @$gShip['tarifa'];

                                } elseif ($shipWay === "ws" OR $shipWay === "ss" OR $shipWay === "ts" && !empty($shipId)){
                                    $gShip=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT nname, limits, tarifas FROM shipping_services WHERE sird='$shipId' AND estado=1"));
                                    $shippingName=$gShip['nname'];

                                    //$thisTars=json_decode(, true, 512, JSON_BIGINT_AS_STRING);
                                    $thisLimits=json_decode($gShip['limits'], true, 512, JSON_BIGINT_AS_STRING);

                                    $carro[$sller][$shipWay][@$shipId][$origen][$destino][0]['name'] = @$shippingName;
                                    if ($c == 0){ continue; }
                                    $carro[$sller][$shipWay][@$shipId][$origen][$destino][0]['price'] = ssQuote($gShip['tarifas'], "multipleInv", $thisInvs, $cantidad, $thisTotal, $zonaTo, $zonaFrom, $thisLimits);

                                    $subtotalShipping += $carro[$sller][$shipWay][@$shipId][$origen][$destino][0]['price'];

                                } else{ //Ante cualquier cosa, el else es para entrega a acordar (aunque el vendedor no lo haya configurado)

                                }
                            }
                        }
                    }
                }
            }
        }
    }

    function itemGlosa($cont){
        $acum=null; global $cartAttchs_dir;
        if ($cont['itmType'] == 1){ //producto
            #DETERMINAR SI ESTÁ EN PREVENTA
                if (@$cont['sellDat']['disp'] == 1){
                    if ($cont['sellDat']['launch_date'] == "0000-00-00 00:00:00"){
                        $launchDate='(sin fecha confirmada)';
                    } else{
                        $launchDate=date("d/m/Y", strtotime($cont['sellDat']['launch_date']));
                    } $acum.='

                    <li><h6><b>Fecha de Lanzamiento Estimada:</b> '.$launchDate.'</h6></li>';
                }

            #DATOS GENERALES
            $acum.= '
            <li><h6><b>Estado:</b> '.$cont['sellDat']['estado'].'</h6></li>';
            if (!empty($cont['sellDat']['vars'])){ $acum.='
                <li><h6><b>Variable:</b> '.$cont['sellDat']['vars'].'</h6></li>';
            }
        } else{ //servicio o prod a medida
            if (!empty($cont['sellDat'])){ $d=$cont['sellDat'];

                if(!empty($d['selAgenda']) && !empty($d['agenda'])){
                    $agLabel=null;
                    foreach ($d['agenda'][0] as $key => $data){
                        if ($key == $d['selAgenda']){
                            $ctt=$data; $act=strtotime(date("Y-m-d", time())); $loro=null;

                            if ($act == strtotime($ctt['dia'])){
                                $horaActual=strtotime(date("H:i", time())); //dar tolerancia de 15 minutos
                                $thisHoraEn15Min=strtotime(date("H:i", strtotime($ctt['hora']."+ 15 minutes")));

                                if ($horaActual > $thisHoraEn15Min){ $loro=" <b>(caducada)</b>"; }
                            }
                            elseif ($act > strtotime($ctt['dia'])){ $loro=" <b>(caducada)</b>"; }

                            $acum.='<li><h6><b>Hora a agendar:</b> '.date("d/m/Y", strtotime($data['dia'])).' a las '.$data['hora'].'hrs.'.$loro.'</h6></li>';
                            break;
                        }
                    }
                }
                if (!empty($d['s']) && !empty($d['form'])){
                    foreach ($d['form'] as $inputKey => $value){
                        $tlab=$value['nm'];
                        if ($value["tp"] == 0 OR $value["tp"] == 1 OR $value["tp"] == 2){ //0txt corto | 1txt largo | 2números
                            if (!empty($d['s'][$inputKey])){ $sublabel=cortar_string($d['s'][$inputKey], 50); }
                            else{ $sublabel="Sin responder"; }

                            $acum.='<li><h6><b>'.$tlab.':</b> '.$sublabel.'</h6></li>';
                        } elseif ($value["tp"] == 3){ //resp. múltiple escrita
                            $acum.='<li><h6><b>'.$tlab.':</b>
                                <ul class="chevron2right-list" style="margin-bottom: 0 !important; margin-left: 23px;">';
                                    $okMe=false;
                                    foreach ($d['s'][$inputKey] as $subk => $resp){
                                        if (!empty($resp)){ $acum.='<li>'.$resp.'</li>'; $okMe=true; }
                                    }
                                    if ($okMe == false){
                                        $acum.='<li>Sin responder</li>';
                                    } $acum.='
                                </ul>
                            </h6></li>';
                        } elseif ($value["tp"] == 4){ //dirección
                            $acum.='<li><h6><b>'.$tlab.':</b> '.$d['s'][$inputKey][0].', '.getZoneNameById($d['s'][$inputKey][1]).'</h6></li>';
                        } elseif ($value["tp"] == 5){ //fecha
                            $acum.='<li><h6><b>'.$tlab.':</b> '.date("d/m/Y", strtotime($d['s'][$inputKey])).'</h6></li>';
                        } elseif ($value["tp"] == 6){ //hora
                            $acum.='<li><h6><b>'.$tlab.':</b> '.$d['s'][$inputKey].'</h6></li>';
                        } elseif (($value["tp"] == 7 OR $value["tp"] == 8 OR $value["tp"] == 9) && !empty($d['s'][$inputKey]['newFNM'])){ //adjuntos
                            $acum.='<li><h6><b>'.$tlab.':</b>
                            <a href="'.$cartAttchs_dir.$d['s'][$inputKey]['newFNM'].'" class="white-font wf-hover cursiva">[Ver adjunto]</a></h6></li>';
                        } elseif ($value["tp"] == 10){ //selección múltiple
                            $acum.='<li><h6><b>'.$tlab.':</b>
                                <ul class="chevron2right-list" style="margin-bottom: 0 !important; margin-left: 23px;">';
                                    foreach ($d['s'][$inputKey] as $subk => $resp){
                                        $acum.='<li>'.$value["v"][$resp].'</li>';
                                    } $acum.='
                                </ul>
                            </h6></li>';
                        } elseif ($value["tp"] == 11){ //opciones
                            $acum.='<li><h6><b>'.$tlab.':</b> '.$value["v"][$resp].'</h6></li>';
                        }
                    }
                }
                if (!empty($d['addons'])){
                    # code...
                }

                $d=null; //para liberar recursos (?)
            }
        }

        if (isset($cont['forReturn'])){ return $acum; }
        else{ echo $acum; }
    }
?>