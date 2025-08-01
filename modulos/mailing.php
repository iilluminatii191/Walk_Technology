<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function odFulfill_dataLine($dato, $contenido){
	return '
	<!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
	<div style="background:#3A0089;background-color:#3A0089;Margin:0px auto;max-width:750px;">
	    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#3A0089;background-color:#3A0089;width:100%;">
	        <tbody>
	            <tr>
	                <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
	                    <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:375px;" ><![endif]-->
	                    <div class="mj-column-per-50 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
	                            <tbody>
	                                <tr>
	                                    <td style="vertical-align:top;padding:2px 0px 0px 0px;">
	                                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
	                                            <tr>
	                                                <td align="left" style="font-size:0px;padding:4px 4px 4px 7px;word-break:break-word;">
	                                                    <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
	                                                        <p><span style="font-size: 17px;"><strong><span style="color: #ffffff; font-family: arial, helvetica, sans-serif;">'.htmlspecialchars($dato).'</span></strong>
	                                                            </span>
	                                                        </p>
	                                                    </div>
	                                                </td>
	                                            </tr>
	                                        </table>
	                                    </td>
	                                </tr>
	                            </tbody>
	                        </table>
	                    </div>
	                    <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:375px;" ><![endif]-->
	                    <div class="mj-column-per-50 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                            <tr>
	                                <td align="left" style="font-size:0px;padding:4px 4px 4px 7px;word-break:break-word;">
	                                    <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
	                                        <p><span style="font-size: 17px; color: #ecf0f1;"><em><span style="font-family: arial, helvetica, sans-serif;">'.htmlspecialchars($contenido).'</span></em>
	                                            </span>
	                                        </p>
	                                    </div>
	                                </td>
	                            </tr>
	                        </table>
	                    </div>
	                    <!--[if mso | IE]> </td></tr></table><![endif]-->
	                </td>
	            </tr>
	        </tbody>
	    </table>
	</div>
	<!--[if mso | IE]> </td></tr></table> <![endif]-->';
}

function sendmail($type, $data){ global $filesRoot, $assetsLink;
$assetsRoot=$filesRoot."mailing-images/o/"; //"https://objects-us-east-1.dream.io/mailing-images/"; //https://mailing-cdn.walktechnology.com/
$walkLogo=$assetsRoot."logo.png";
require_once "accounts.php"; require_once "profiles.php";

//dirname($_SERVER['DOCUMENT_ROOT'], 1).'/librerias...
require_once 'librerias/phpmailer/PHPMailer.php';
require_once 'librerias/phpmailer/SMTP.php';
require_once 'librerias/phpmailer/Exception.php';
try {
    #Configuración SMTP
    $mail = new PHPMailer(true); 
    $mail->isSMTP();                                      // Set mailer to use SMTP
    $mail->Host = 'smtp.email.sa-santiago-1.oci.oraclecloud.com';              // Specify main and backup SMTP servers
    $mail->SMTPAuth = true;                               // Enable SMTP authentication
    $mail->Username = 'ocid1XXXXXXXXXXX.com'; // SMTP username
    $mail->Password = 'XXX';                         // SMTP password
    $mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
    $mail->Port = 587;                                    // TCP port to connect to //465
    $mail->AuthType = 'PLAIN';
    //$mail->SMTPDebug = 2;

    #Construcción del Cuerpo
    $toType="persona";
    if ($type == 1.0 OR $type == 1.1 OR $type == 1.01){
    	$nPrio=3; $Priority="High"; $asuntoHeader="PEDIDO #".$data['id'];

    	if ($type == 1.0){ //modo comprador
    		$Asunto="CONFIRMACIÓN DEL PEDIDO #".$data['id'];
    	} elseif ($type == 1.01){ //pedido del borrador pendiente de pago
    		$Asunto="PEDIDO #".$data['id']." PENDIENTE DE PAGO";
    	} else{ //modo vendedor
    		$Asunto="¡RECIBISTE UN PEDIDO!";
    	}

    	#SALUDO
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="vertical-align:top;padding:0px 0px 0px 23px;">
                                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
                                                    <tr>
                                                        <td align="left" style="font-size:0px;padding:0px 15px -5px 23px;word-break:break-word;">
                                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&iexcl;Muchas gracias por confiar en nosotros!. Hemos recibido el pedido #'.$data['id'].' exitosamente.</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">A continuaci&oacute;n se encuentra el detalle<!-- de lo que pediste-->:</span></span>
                                                                </p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <![endif]-->';

        #RECREAR MAPA DEL PEDIDO
        $pedido=array(); $got=array();
        foreach ($data['rqCont']['shipping'] as $seller => $ctL1){
        	foreach ($ctL1 as $shipWay => $ctL2){
        		foreach ($ctL2 as $shipId => $ctL3){
                    foreach ($ctL3 as $origenAdrId => $ctL4){
                        foreach ($ctL4 as $destAdrId => $ctL5){
		        			foreach ($ctL5['items'] as $arrKey => $itemKey){
		        				$pedido[$seller][$shipWay][$shipId][$origenAdrId][$destAdrId][$itemKey]=$data['rqCont'][$itemKey];
		        			}
		        		}
		        	}
        		}
        	}
        }

        #INICIO DEL BUCLE
        $shpCount=0; $productos=0; $servicios=0; $envio=0; $recargos=0;
        foreach ($pedido as $seller => $ctL1){
        	foreach ($ctL1 as $shipWay => $ctL2){
        		foreach ($ctL2 as $shipId => $ctL3){ //el ship id en este caso da lo mismo, pero sirve para diferenciar los diferentes bultos con el mismo shipway
                    foreach ($ctL3 as $origenAdrId => $ctL4){ //los datos de origen destino también son indiferentes, solo sirven de diferenciadores
                        foreach ($ctL4 as $destAdrId => $ctL5){
							$mailBody.='
					        <!-- LÍNEA AZUL -->
					        <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
					        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
					            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
					                <tbody>
					                    <tr>
					                        <td style="direction:ltr;font-size:0px;padding:4px 0px 4px 0px;text-align:center;vertical-align:top;">
					                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
					                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
					                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
					                                    <tr>
					                                        <td style="font-size:0px;padding:10px 25px;padding-top:10px;padding-right:0px;padding-bottom:10px;padding-left:0px;word-break:break-word;">
					                                            <p style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:100%;"> </p>
					                                            <!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:750px;" role="presentation" width="750px" > <tr> <td style="height:0;line-height:0;"> &nbsp; </td></tr></table><![endif]-->
					                                        </td>
					                                    </tr>
					                                </table>
					                            </div>
					                            <!--[if mso | IE]> </td></tr></table><![endif]-->
					                        </td>
					                    </tr>
					                </tbody>
					            </table>
					        </div>
					        <!--[if mso | IE]> </td></tr></table> <![endif]-->
					        <!-- /LÍNEA AZUL -->';

					        $shpCount++;
					        if (!isset($sellerName[$seller])){ $sellerName[$seller]=directProfileName($seller); }
				            if ($shipWay == "rt"){ $envioPor="RETIRO EN TIENDA"; }
				            elseif ($shipWay == "rtx"){ $envioPor="REUNIRSE EN PUNTO DE ENCUENTRO"; }
				            elseif ($shipWay == "dig"){ $envioPor="CUMPLIMIENTO A DISTANCIA"; }
				            elseif ($shipWay == "wd" OR $shipWay == "ws" OR $shipWay == "ss" OR $shipWay == "ts" OR $shipWay == "delivery"){ $envioPor="ENVÍO"; }
				            elseif ($shipWay == "ac"){ $envioPor="POR ACORDAR"; }
				            else{ $envioPor="CUMPLIMIENTO SIN INFORMACIÓN"; } $mailBody.='


					        <!-- ETIQUETA VENDEDOR - ENTREGA -->
					        <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
					        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
					            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
					                <tbody>
					                    <tr>
					                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
					                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
					                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
					                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
					                                    <tbody>
					                                        <tr>
					                                            <td style="vertical-align:top;padding:0px 0px 0px 0px;">
					                                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
					                                                    <tr>
					                                                        <td align="left" style="font-size:0px;padding:0px 0px -5px 0px;word-break:break-word;">
					                                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
					                                                                <div style="color: #fefaff; font-size: 20px; font-family: arial, helvetica, sans-serif; background: #f1004d; border-top-right-radius: 10px; width: fit-content; padding-top: 4px; padding-bottom: 4px;"><span style="padding: 5px;"><strong><b>'.$envioPor.'</b>';
					                                                                if (!isset($data['seller'])){
					                                                                	$mailBody.=' - VENDIDO POR '.ucwords(mb_strtolower($sellerName[$seller]));
					                                                                } $mailBody.='
					                                                                </strong></span></div>
					                                                            </div>
					                                                        </td>
					                                                    </tr>
					                                                </table>
					                                            </td>
					                                        </tr>
					                                    </tbody>
					                                </table>
					                            </div>
					                            <!--[if mso | IE]> </td></tr></table><![endif]-->
					                        </td>
					                    </tr>
					                </tbody>
					            </table>
					        </div>
					        <!--[if mso | IE]> </td></tr></table> <![endif]-->
					        <!-- /ETIQUETA VENDEDOR - ENTREGA -->



					        <!-- ITEMS -->
					        <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
					        <div style="background:#3A0089;background-color:#3A0089;Margin:0px auto;max-width:750px;">
					            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#3A0089;background-color:#3A0089;width:100%;">
					                <tbody>
					                    <tr>
					                        <td style="border:0px #000000 solid;direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
					                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <![endif]-->';

					                            #BUCLE PRODUCTOS/ÍTEMS
									        	foreach ($ctL5 as $itemKey => $itemData){
									        		if (isset($data['seller'])){
									        			if ($data['seller'] != $itemData['vend']){
									        				continue;
									        			}
									        		}
									        		$cont=$itemData['cont']; $mailBody.='
						                            <!--[if mso | IE]> <td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
						                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
						                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-right:2px #0043FA solid;vertical-align:top;" width="100%">
						                                    <tr>
						                                        <td align="center" style="font-size:0px;padding:0px 0px 0px 0px;word-break:break-word;">
						                                            <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
						                                                <tbody>
						                                                    <tr>
						                                                        <td style="width:75px;"> <img height="auto" src="'.imageSrcMaker($cont['itmType'], $cont['itmImag']).'" style="border:0;display:block;outline:none;text-decoration:none;height:auto;width:100%;font-size:13px;"
						                                                                width="75"> </td>
						                                                    </tr>
						                                                </tbody>
						                                            </table>
						                                        </td>
						                                    </tr>
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:07px 9px 3px 9px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p style="text-align: center;"><span style="font-family: arial, helvetica, sans-serif; font-size: 18px; color: #ffffff;"><strong>'.htmlspecialchars(mb_strtoupper($cont['itmName'])).'</strong></span></p>
						                                                <p style="text-align: center;"><span style="color: #ecf0f1;"><em><span style="font-family: arial, helvetica, sans-serif; font-size: 15px;">';
						                                                	$thisG=itemGlosaComas($cont); $mailBody.=$thisG.'</span></em>
						                                                    </span>
						                                                </p>';

						                                                if (empty($thisG)){ $mailBody.='
						                                                	<div style="line-height: 9px; text-align: center;"> </div>';
						                                                } $mailBody.='

						                                                <p style="text-align: center;"><span style="font-size: 16px; color: #ffffff;">';
										                            		if (@$cont['quantit'] > 0){
										                            			$pg=' x '.$cont['quantit'].' = </span></em>
						                                                		<strong><span style="font-family: arial, helvetica, sans-serif;">$'.number_format($cont['totalPr'], 0, ',', '.').'</span></strong>';
										                            		} else{
										                            			$pg='</span></em>';
										                            		}
										                            		$mailBody.='
						                                                	<em><span style="font-family: arial, helvetica, sans-serif;">$'.number_format($cont['unitPri'], 0, ',', '.').$pg.'
						                                                </span></p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                </table>
						                            </div>
						                            <!--[if mso | IE]> </td> <![endif]-->';

						                            if ($cont['itmType'] == 1){ $productos+=$cont['totalPr']; }
						                            else{ $servicios+=$cont['totalPr']; }
									        	} $mailBody.='

					                            <!--[if mso | IE]> </tr></table><![endif]-->
					                        </td>
					                    </tr>
					                </tbody>
					            </table>
					        </div>
					        <!-- /ITEMS -->



					        <!-- SEÑALADOR "DETALLES DE LA ENTREGA" -->
					        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
					        <div style="background:#4F00BA;background-color:#4F00BA;Margin:0px auto;max-width:750px;">
					            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#4F00BA;background-color:#4F00BA;width:100%;">
					                <tbody>
					                    <tr>
					                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
					                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
					                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
					                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
					                                    <tbody>
					                                        <tr>
					                                            <td style="vertical-align:top;padding:09px 0px 0px 0px;">
					                                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
					                                                    <tr>
					                                                        <td align="left" style="font-size:0px;padding:4px 4px 4px 7px;word-break:break-word;">
					                                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
					                                                                <p><span style="font-size: 20px; color: #ecf0f1;"><strong><span style="font-family: arial, helvetica, sans-serif;">Detalles de la Entrega</span></strong>
					                                                                    </span>
					                                                                </p>
					                                                            </div>
					                                                        </td>
					                                                    </tr>
					                                                </table>
					                                            </td>
					                                        </tr>
					                                    </tbody>
					                                </table>
					                            </div>
					                            <!--[if mso | IE]> </td></tr></table><![endif]-->
					                        </td>
					                    </tr>
					                </tbody>
					            </table>
					        </div>
					        <!--[if mso | IE]> </td></tr></table> <![endif]-->
					        <!-- /SEÑALADOR "DETALLES DE LA ENTREGA" -->';

					        #MOSTRAR DETALLES DE LA ENTREGA
		        			$root=$data['rqCont']['shipping'][$seller][$shipWay][$shipId][$origenAdrId][$destAdrId];
						    $adr=@$root['address']; $inf0=@$root['inf0']; $envio+=@$inf0['price'];
					        if ($shipWay == "wd" OR $shipWay == "ws" OR $shipWay == "ss" OR $shipWay == "ts" OR $shipWay == "delivery"){ //domicilios

					        	#### ESPACIADOR (SOLO SI ES ENTREGA A DOMICILIO) ####
					        	$mailBody.='
						        <!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
						        <div style="background:#3A0089;background-color:#3A0089;Margin:0px auto;max-width:750px;">
						            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#3A0089;background-color:#3A0089;width:100%;">
						                <tbody>
						                    <tr>
						                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
						                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
						                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
						                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
						                                    <tr>
						                                        <td style="font-size:0px;word-break:break-word;">
						                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="10" style="vertical-align:top;height:10px;"><![endif]-->
						                                            <div style="height:10px;"> &nbsp; </div>
						                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
						                                        </td>
						                                    </tr>
						                                </table>
						                            </div>
						                            <!--[if mso | IE]> </td></tr></table><![endif]-->
						                        </td>
						                    </tr>
						                </tbody>
						            </table>
						        </div>
						        <!--[if mso | IE]> </td></tr></table> <![endif]-->';
						        #### /ESPACIADOR (SOLO SI ES ENTREGA A DOMICILIO) ####

						        #### DETALLES DE LA ENTREGA (A DOMICILIO) ####
						        $mailBody.='
						        <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
						        <div style="background:#3A0089;background-color:#3A0089;Margin:0px auto;max-width:750px;">
						            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#3A0089;background-color:#3A0089;width:100%;">
						                <tbody>
						                    <tr>
						                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
						                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
						                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
						                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:5px 9px 5px 14px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><strong><span style="color: #ffffff; font-family: arial, helvetica, sans-serif; font-size: 17px;">Destinatario</span></strong></p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:0px 9px 0px 19px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><span style="color: #ecf0f1;"><em><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">'.htmlspecialchars($adr['destinatario']).'</span></em>
						                                                    </span>
						                                                </p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                </table>
						                            </div>
						                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
						                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
						                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:5px 9px 5px 14px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><strong><span style="color: #ffffff; font-family: arial, helvetica, sans-serif; font-size: 17px;">Tel&eacute;fono</span></strong></p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:0px 9px 0px 19px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><span style="color: #ecf0f1;"><em><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">'.htmlspecialchars($adr['tel']).'</span></em>
						                                                    </span>
						                                                </p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                </table>
						                            </div>
						                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
						                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
						                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:5px 9px 5px 14px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><strong><span style="color: #ffffff; font-family: arial, helvetica, sans-serif; font-size: 17px;">Medio de Env&iacute;o</span></strong></p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:0px 9px 0px 19px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><span style="color: #ecf0f1;"><em><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">'.htmlspecialchars($inf0['name']).'</span></em>
						                                                    </span>
						                                                </p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                </table>
						                            </div>
						                            <!--[if mso | IE]> </td></tr></table><![endif]-->
						                        </td>
						                    </tr>
						                </tbody>
						            </table>
						        </div>
						        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
						        <div style="background:#3A0089;background-color:#3A0089;Margin:0px auto;max-width:750px;">
						            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#3A0089;background-color:#3A0089;width:100%;">
						                <tbody>
						                    <tr>
						                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
						                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
						                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
						                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:5px 9px 5px 14px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><strong><span style="color: #ffffff; font-family: arial, helvetica, sans-serif; font-size: 17px;">Direcci&oacute;n</span></strong></p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:0px 9px 0px 19px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><span style="color: #ecf0f1;"><em><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">'.htmlspecialchars($adr['direccion']).'</span></em>
						                                                    </span>
						                                                </p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                </table>
						                            </div>
						                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
						                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
						                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:5px 9px 5px 14px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><strong><span style="color: #ffffff; font-family: arial, helvetica, sans-serif; font-size: 17px;">Ciudad</span></strong></p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:0px 9px 0px 19px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><span style="color: #ecf0f1;"><em><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">'.htmlspecialchars($adr['zona']).'</span></em>
						                                                    </span>
						                                                </p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                </table>
						                            </div>
						                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
						                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
						                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:5px 9px 5px 14px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><strong><span style="color: #ffffff; font-family: arial, helvetica, sans-serif; font-size: 17px;">Valor del Env&iacute;o</span></strong></p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:0px 9px 0px 19px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><span style="color: #ecf0f1;"><em><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">$'.number_format(@$inf0['price'], 0, ',', '.').'</span></em>
						                                                    </span>
						                                                </p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                </table>
						                            </div>
						                            <!--[if mso | IE]> </td></tr></table><![endif]-->
						                        </td>
						                    </tr>
						                </tbody>
						            </table>
						        </div>
						        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
						        <div style="background:#3A0089;background-color:#3A0089;Margin:0px auto;max-width:750px;">
						            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#3A0089;background-color:#3A0089;width:100%;">
						                <tbody>
						                    <tr>
						                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
						                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
						                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
						                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:5px 9px 5px 14px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><strong><span style="color: #ffffff; font-family: arial, helvetica, sans-serif; font-size: 17px;">C&oacute;d. Postal</span></strong></p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:0px 9px 0px 19px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><span style="color: #ecf0f1;"><em><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">';
						                                                if (!empty(@$adr['cod_postal'])){
						                                                	$mailBody.=$adr['cod_postal'];
						                                                } else{
						                                                	$mailBody.='Sin informaci&oacute;n';
						                                                } $mailBody.='
						                                                </span></em>
						                                                    </span>
						                                                </p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                </table>
						                            </div>
						                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
						                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
						                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
						                                    <tr>
						                                        <td align="left" style="font-size:0px;padding:5px 9px 5px 14px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><strong><span style="color: #ffffff; font-family: arial, helvetica, sans-serif; font-size: 17px;">E-Mail</span></strong></p>
						                                            </div>
						                                        </td>
						                                    </tr>
						                                    <!--<tr>
						                                        <td align="left" style="font-size:0px;padding:0px 9px 0px 19px;word-break:break-word;">
						                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
						                                                <p><span style="color: #ecf0f1;"><em><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">banana@hotmail.com</span></em>
						                                                    </span>
						                                                </p>
						                                            </div>
						                                        </td>
						                                    </tr>-->
						                                </table>
						                            </div>
						                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
						                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
						                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
						                                    <tr>
						                                        <td style="font-size:0px;word-break:break-word;">
						                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="10" style="vertical-align:top;height:10px;"><![endif]-->
						                                            <div style="height:10px;"> &nbsp; </div>
						                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
						                                        </td>
						                                    </tr>
						                                </table>
						                            </div>
						                            <!--[if mso | IE]> </td></tr></table><![endif]-->
						                        </td>
						                    </tr>
						                </tbody>
						            </table>
						        </div>
						        <!--[if mso | IE]> </td></tr></table> <![endif]-->';
						        #### /DETALLES DE LA ENTREGA (A DOMICILIO) ####

						        #### ESPACIADOR (SOLO SI ES ENTREGA A DOMICILIO) ####
						        $mailBody.='
						        <!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
						        <div style="background:#3A0089;background-color:#3A0089;Margin:0px auto;max-width:750px;">
						            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#3A0089;background-color:#3A0089;width:100%;">
						                <tbody>
						                    <tr>
						                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
						                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
						                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
						                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
						                                    <tr>
						                                        <td style="font-size:0px;word-break:break-word;">
						                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="10" style="vertical-align:top;height:10px;"><![endif]-->
						                                            <div style="height:10px;"> &nbsp; </div>
						                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
						                                        </td>
						                                    </tr>
						                                </table>
						                            </div>
						                            <!--[if mso | IE]> </td></tr></table><![endif]-->
						                        </td>
						                    </tr>
						                </tbody>
						            </table>
						        </div>
						        <!--[if mso | IE]> </td></tr></table> <![endif]-->';
						        #### /ESPACIADOR (SOLO SI ES ENTREGA A DOMICILIO) ####
					        } else{ //otro tipo de cumplimiento
					            if ($shipWay == "rt"){ //RETIRO EN TIENDA
					            	$mailBody.=odFulfill_dataLine("Tienda Seleccionada", "");
					            } elseif ($shipWay == "rtx"){ //REUNIRSE EN PUNTO DE ENCUENTRO
					            	$mailBody.=odFulfill_dataLine("Cumplimiento", "Reunirse en punto de encuentro");
					            } elseif ($shipWay == "dig"){ //CUMPLIMIENTO A DISTANCIA
					            	$mailBody.=odFulfill_dataLine("Cumplimiento", "A distancia");
					            } else { //POR ACORDAR
					            	$mailBody.=odFulfill_dataLine("Cumplimiento / Entrega", "A acordar");
					        	}

					        	if (@$inf0['price'] > 0){
					        		$recargos+=$inf0['price'];
					            	$mailBody.=odFulfill_dataLine("Recargo", "$".number_format($inf0['price'], 0, ',', '.'));
					        	}
					        }
					    }
					}
        		}
        	}
        }
        #FIN DEL BUCLE

        $mailBody.='
        <!-- LÍNEA AZUL FINAL -->
        <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:4px 0px 4px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;padding:10px 25px;padding-top:10px;padding-right:0px;padding-bottom:10px;padding-left:0px;word-break:break-word;">
                                            <p style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:100%;"> </p>
                                            <!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:750px;" role="presentation" width="750px" > <tr> <td style="height:0;line-height:0;"> &nbsp; </td></tr></table><![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <![endif]-->
        <!-- FIN ÚLTIMA LÍNEA AZUL -->';

        #RESUMEN DE VALORES
        	$buc[0]=$productos; $buc[1]=$servicios; $buc[2]=$envio; $buc[3]=$recargos;
        	//INICIAR BUCLE (PARA NO REPETIR EL BLOQUE HTML)
        	foreach ($buc as $key => $value){
        		if ($value > 0){
        			if ($key == 0){ $lb="PRODUCTOS"; }
        			elseif ($key == 1){ $lb="SERVICIOS"; }
        			elseif ($key == 2){ $lb="ENV&Iacute;O"; }
        			else{ $lb="RECARGOS"; } $mailBody.='

			        <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
			        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
			            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
			                <tbody>
			                    <tr>
			                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
			                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:450px;" ><![endif]-->
			                            <div class="mj-column-per-60 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
			                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
			                                    <tr>
			                                        <td align="left" style="font-size:0px;padding:0px 0px 0px 0px;word-break:break-word;">
			                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
			                                                <p style="text-align: right;"><span style="font-size: 28px;"><em><span style="color: #843fa1;"><strong>'.$lb.':</strong></span></em>
			                                                    </span>
			                                                </p>
			                                            </div>
			                                        </td>
			                                    </tr>
			                                </table>
			                            </div>
			                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:300px;" ><![endif]-->
			                            <div class="mj-column-per-40 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
			                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
			                                    <tr>
			                                        <td align="right" style="font-size:0px;padding:0px 4px 0px 0px;word-break:break-word;">
			                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:right;color:#000000;">
			                                                <p><span style="font-size: 28px;"><em><span style="color: #843fa1;">$'.number_format($value, 0, ',', '.').'</span></em>
			                                                    </span>
			                                                </p>
			                                            </div>
			                                        </td>
			                                    </tr>
			                                </table>
			                            </div>
			                            <!--[if mso | IE]> </td></tr></table><![endif]-->
			                        </td>
			                    </tr>
			                </tbody>
			            </table>
			        </div>
			        <!--[if mso | IE]> </td></tr></table> <![endif]-->';
        		}
        	}

	        //TOTAL
	        $total=$productos+$servicios+$envio+$recargos;
	        $mailBody.='<!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
	        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:450px;" ><![endif]-->
	                            <div class="mj-column-per-60 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="left" style="font-size:0px;padding:0px 5px 0px 5px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
	                                                <p style="text-align: right;"><span style="font-size: 30px; color: #843fa1;"><strong>TOTAL:</strong></span></p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:300px;" ><![endif]-->
	                            <div class="mj-column-per-40 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="right" style="font-size:0px;padding:0px 5px 5px 5px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:right;color:#000000;">
	                                                <p><strong><span style="font-size: 30px; color: #843fa1;">$'.number_format($total, 0, ',', '.').'</span></strong></p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]> </td></tr></table><![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>
	        <!--[if mso | IE]> </td></tr></table> <![endif]-->';

	    //ESPACIADOR
        $mailBody.='<!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;word-break:break-word;">
                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="30" style="vertical-align:top;height:30px;"><![endif]-->
                                            <div style="height:30px;"> &nbsp; </div>
                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <![endif]-->';

        //BLOQUE INFORMATIVO (ÚLTIMO BLOQUE DEL CORREO)
        $mailBody.='
        <!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="vertical-align:top;padding:0px 0px 0px 23px;">
                                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
                                                    <tr>
                                                        <td align="left" style="font-size:0px;padding:0px 15px -5px 23px;word-break:break-word;">
                                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">';
                                                        if ($type == 1.01){ //pedido pendiente de pago
                                                        	$mailBody.='
                                                            <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>El pedido se encuentra pendiente de pago</strong>, una vez que esté pagado el vendedor podrá comenzar a procesarlo.</span></span>
                                                            </p><!--Cambia el estado de los &iacute;tems que podrás procesar y cumple lo antes posible.-->
                                                            <p> </p>
                                                            <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>Para realizar el pago</strong> ve a "IR A MI CUENTA" -> "SEGUIMIENTO Y VENTAS" -> "COMPRAS" -> "MIS PEDIDOS" y selecciona el pedido en cuesti&oacute;n.</span></span>
                                                            </p>';
                                                        } else{
                                                            if (!isset($data['seller'])){ $mailBody.='
                                                                <p><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Los art&iacute;culos ser&aacute;n enviados y/o entregados por cada vendedor seg&uacute;n corresponda.</span></span></strong></p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>Puedes pedir el reembolso de los art&iacute;culos que a&uacute;n no hayan sido procesados.</strong> Si el o los art&iacute;culos que quer&iacute;as anular ya fueron procesados, puedes ponerte en contacto con el vendedor en la p&aacute;gina de seguimiento del pedido.</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>Para hacer seguimiento de tus pedidos</strong> ve a "IR A MI CUENTA" -> "SEGUIMIENTO Y VENTAS" -> "MIS PEDIDOS" y selecciona el pedido que quieres seguir.</span></span>
                                                                </p>';
                                                            } else{ $mailBody.='
                                                            	<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>Procura enviar/cumplir lo antes posible</strong>, ya que el cliente podr&aacute; pedir el reembolso de los art&iacute;culos que a&uacute;n no hayan sido procesados.</span></span>
                                                                </p><!--Cambia el estado de los &iacute;tems que podrás procesar y cumple lo antes posible.-->
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>Para modificar el estado del pedido, solicitar pagos adicionales, generar reembolsos y/o comunicarte con el cliente</strong> ve a "IR A MI CUENTA" -> "SEGUIMIENTO Y VENTAS" -> "VENTAS" -> "MIS VENTAS" y selecciona el pedido en cuesti&oacute;n.</span></span>
                                                                </p>';
                                                        	}
                                                        } $mailBody.='
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si tienes dudas o alg&uacute;n problema con el pedido, cont&aacute;ctanos para revisar en detalle la situaci&oacute;n.</span></span>
                                                                </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Quedaremos atentos a cualquier consulta.</span></span>
                                                                </p>
                                                                <p><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&iexcl;Que tengas un buen d&iacute;a</span></span></strong><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">!</span></span></strong></p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 2.0 OR $type == 2.1 OR $type == 2.2 OR $type == 3.0 OR $type == 3.1 OR $type == 3.2){
    	$nPrio=2; $Priority="Medium";
    	if ($type == 2.0){ //modo comprador
    		$Asunto="Recibimos tu cotización #".$data['id'];
    		$asuntoHeader="COTIZACIÓN #".$data['id'];

    		$fstP="A continuaci&oacute;n se encuentra una copia de la cotizaci&oacute;n que solicitaste a ".$data['nomVendedor'].":";
    		$secondPh="Para hacer seguimiento de esta solicitud o contactar al vendedor";
    		$ph3="Tan pronto como recibamos respuesta del vendedor te notificaremos por este mismo medio.";
    	} elseif ($type == 2.1){ //modo vendedor
    		$Asunto="Solicitud de Cotización #".$data['id'];
    		$asuntoHeader="COTIZACIÓN #".$data['id'];

    		$fstP="Hemos recibido una solicitud de cotizaci&oacute;n de los siguientes &iacute;tems:";
    		$secondPh="Para responder esta cotizaci&oacute;n";
    		$ph3="Te recomendamos atender pronto la solicitud para evitar que el cliente te descarte.";
    	} elseif ($type == 3.0){ //modo comprador
    		$Asunto="Recibimos tu solicitud de negociación #".$data['id'];
    		$asuntoHeader="NEGOCIACIÓN #".$data['id'];

    		$fstP="A continuaci&oacute;n se encuentra una copia de la cotizaci&oacute;n que solicitaste a ".$data['nomVendedor'].":";
    		$secondPh="Para hacer seguimiento de esta solicitud, responder a la negociaci&oacute;n o contactar al vendedor";
    		$ph3="Tan pronto como recibamos respuesta del vendedor te notificaremos por este mismo medio.";
    	} elseif ($type == 3.1){ //modo vendedor
    		$Asunto="Solicitud de Negociación #".$data['id'];
    		$asuntoHeader="NEGOCIACIÓN #".$data['id'];

    		$fstP="Hemos recibido una solicitud de negociaci&oacute;n de los siguientes &iacute;tems:";
    		$secondPh="Para responder esta negociaci&oacute;n";
    		$ph3="Te recomendamos atender pronto la solicitud para evitar que el cliente te descarte.";
    	} else{ //ACTUALIZACIÓN DEL REQUERIMIENTO
    		if ($type == 2.2){ $n="cotización";
    		} else{ $n="negociación"; }

    		$Asunto="Actualización de la $n #".$data['id'];
    		$asuntoHeader=mb_strtoupper($n)." #".$data['id'];

    		$fstP="¡Tenemos novedades!, a continuaci&oacute;n está el detalle:";
    		$secondPh="Para hacer seguimiento de esta solicitud, responder a la $n o contactar al vendedor";
    		$ph3=null;
    	}

	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="vertical-align:top;padding:0px 0px 0px 23px;">
                                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
                                                    <tr>
                                                        <td align="left" style="font-size:0px;padding:0px 15px -5px 23px;word-break:break-word;">
                                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">'.$fstP.'</span></span>
                                                                </p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#3A0089;background-color:#3A0089;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#3A0089;background-color:#3A0089;width:100%;">
                <tbody>
                    <tr>
                        <td style="border:0px #000000 solid;direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <![endif]-->';
                            
                            foreach ($data['items'] as $itK => $dd){
                            	if (isset($dd['dealPrice'])){
                            		if (isset($dd['quantit']) && $dd['quantit'] > 0){
                            			$ct=" x ".$dd['quantit']." = </em><b>$".number_format(($dd['dealPrice']*$dd['quantit']), 0, ',', '.')."</b><em>";
                            		} else{ $ct=null; }
                            		$rs="$".number_format($dd['dealPrice'], 0, ',', '.').$ct;
                            	} else{
                            		if (isset($dd['quantit']) && $dd['quantit'] > 0){
                            			$rs="x".$dd['quantit'];
                            		} else{ $rs=null; }
                            	} $mailBody.='

	                            <!--[if mso | IE]> <td class="" style="vertical-align:top;width:249.99999750000003px;" > <![endif]-->
	                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="/*border-right:2px #0043FA solid;*/ vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="center" style="font-size:0px;padding:0px 0px 0px 0px;word-break:break-word;">
	                                            <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
	                                                <tbody>
	                                                    <tr>
	                                                        <td style="width:75px;"> <img height="auto" src="'.imageSrcMaker($dd['itmType'], $dd['itmImag']).'" style="border:0;display:block;outline:none;text-decoration:none;height:auto;width:100%;font-size:13px;"
	                                                                width="75"> </td>
	                                                    </tr>
	                                                </tbody>
	                                            </table>
	                                        </td>
	                                    </tr>
	                                    <tr>
	                                        <td align="left" style="font-size:0px;padding:07px 9px 3px 9px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
	                                                <p style="text-align: center;"><span style="font-family: arial, helvetica, sans-serif; font-size: 18px; color: #ffffff;"><strong>'.htmlspecialchars($dd['itmName']).'</strong></span></p>
	                                                <p style="text-align: center;"><span style="color: #ecf0f1;"><em><span style="font-family: arial, helvetica, sans-serif; font-size: 15px;">';
	                                                	$thisG=itemGlosaComas($dd); $mailBody.=$thisG.'</span></em>
	                                                    </span>
	                                                </p>';

	                                                if (empty($thisG)){ $mailBody.='
	                                                	<div style="line-height: 9px; text-align: center;"> </div>';
	                                                } $mailBody.='
	                                                
	                                                <p style="text-align: center;"><span style="color: #ffffff; font-family: arial, helvetica, sans-serif;"><span style="font-size: 16px;"><em>'.$rs.'</em></span></span>
	                                                </p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]> </td> <![endif]-->';
                            } //$dd['sellDat']['vars']

                            $mailBody.='<!--[if mso | IE]> </tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="vertical-align:top;padding:0px 0px 0px 23px;">
                                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
                                                    <tr>
                                                        <td align="left" style="font-size:0px;padding:0px 15px -5px 23px;word-break:break-word;">
                                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">'.$ph3.'</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>'.$secondPh.'</strong> ve a "IR A MI CUENTA" -> "SEGUIMIENTO Y VENTAS" -> "VENTAS" y selecciona el requerimiento.</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Quedaremos atentos a cualquier consulta.</span></span>
                                                                </p>
                                                                <p><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&iexcl;Que tengas un buen d&iacute;a</span></span></strong><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">!</span></span></strong></p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 4){
    	$Asunto="Has recibido un mensaje"; $asuntoHeader="NOTIFICACIÓN DE MENSAJE"; $nPrio=2; $Priority="Medium";
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Alguien te ha enviado un mensaje con el siguiente asunto:</span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="center" style="background:#9760B8;font-size:0px;padding:20px 15px 20px 15px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:center;color:#FFFFFF;">
                                            	<p><strong><span style="font-family: arial, helvetica, sans-serif; font-size: 20px; letter-spacing: 3px;">'.$data['asunto'].'</span></strong></p></span></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 13px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">Para revisar este mensaje, inicia sesión en tu cuenta y selecciona la opción "<strong>MENSAJES</strong>".</p>
                                                <p> </p>
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;"><em>Si presentas dificultades para abrir el mensaje, no dudes en contactarnos para ayudarte.</em></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 5){
    	$Asunto="Código de Verificación para Retiro de Fondos"; $asuntoHeader="Código de Verificación para Solicitar Retiro"; $nPrio=1; $Priority="High";
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Utiliza el siguiente c&oacute;digo para confirmar el retiro de fondos de tu cuenta:</span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;word-break:break-word;">
                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="10" style="vertical-align:top;height:10px;"><![endif]-->
                                            <div style="height:10px;"> &nbsp; </div>
                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="center" style="background:#EFEFEF;font-size:0px;padding:15px 15px 15px 15px;word-break:break-word;">
                                            <div style="font-family:Arial, sans-serif;font-size:11px;line-height:1.5;text-align:center;color:#000000;">
                                                <p><strong><span style="font-size: 20px; letter-spacing: 3px;">'.$data['code'].'</span></strong></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;word-break:break-word;">
                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="15" style="vertical-align:top;height:15px;"><![endif]-->
                                            <div style="height:15px;"> &nbsp; </div>
                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 13px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;"><strong>NO ENTREGUES ESTE C&Oacute;DIGO A TERCEROS</strong>, podr&iacute;a ser un fraude para robar tu dinero.</span></p>
                                                <p> </p>
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">Si no has sido t&uacute; qui&eacute;n solicit&oacute; este c&oacute;digo, por favor cont&aacute;ctanos ahora mismo para proteger tu cuenta.</span></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 6){
    	$Asunto="Comprobante de Retiro de Fondos"; $asuntoHeader="Comprobante de Retiro"; $nPrio=2; $Priority="Medium";
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">Hemos recibido una solicitud de retiro de fondos por la suma de <strong>$'.$data['am'].'</strong> pesos, con transferencia a la siguiente cuenta bancaria:</span></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:375px;" ><![endif]-->
                            <div class="mj-column-per-50 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:3px 3px 3px 27px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><strong><span style="font-family: arial, sans-serif; font-weight: bold; font-size: 22px;">BANCO</span></strong></p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:3px 3px 3px 33px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 22px;">'.ucwords(mb_strtolower($banco[$data['bcData']['bco']])).'</span></p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:3px 3px 3px 27px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><strong><span style="font-family: arial, sans-serif; font-weight: bold; font-size: 22px;">N&deg; DE CUENTA</span></strong></p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:3px 3px 3px 33px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 22px;">'.$data['bcData']['ncta'].'</span></p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:3px 3px 3px 27px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><strong><span style="font-family: arial, sans-serif; font-weight: bold; font-size: 22px;">RUT</span></strong></p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:3px 3px 3px 33px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 22px;">'.$data['bcData']['nid'].'</span></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:375px;" ><![endif]-->
                            <div class="mj-column-per-50 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:3px 3px 3px 27px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><strong><span style="font-family: arial, sans-serif; font-weight: bold; font-size: 22px;">TIPO DE CUENTA</span></strong></p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:3px 3px 3px 33px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 22px;">'.$tipoCta[$data[['bcData']['ntp']]].'</span></p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:3px 3px 3px 27px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><strong><span style="font-family: arial, sans-serif; font-weight: bold; font-size: 22px;">NOMBRE</span></strong></p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:3px 3px 3px 33px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 22px;">'.mb_strtoupper($data['bcData']['nm']).'</span></p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:3px 3px 3px 27px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><strong><span style="font-family: arial, sans-serif; font-weight: bold; font-size: 22px;">E-MAIL</span></strong></p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:3px 3px 3px 33px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 22px;">'.mb_strtolower($data['bcData']['mail']).'</span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 13px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">Recibir&aacute;s los fondos en un plazo m&aacute;ximo de 7 d&iacute;as h&aacute;biles, siempre y cuando no existan retenciones, objeciones o sucesos que pudiesen interferir con esta operaci&oacute;n.</span></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 7){
    	$asuntillo=mb_strtoupper($data['asunto']);
    	$Asunto="Has recibido respuesta de \"$asuntillo\""; $asuntoHeader="RESPUESTA RECIBIDA"; $nPrio=1; $Priority="High";
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">¡Ya tienes respuesta en el mensaje "'.htmlspecialchars($data['asunto']).'"!. Inicia sesión en tu cuenta para verla.</span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 13px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;"><strong>Si presentas dificultades para abrir el mensaje, no dudes en contactarnos para ayudarte.</strong></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 8){
    	if ($data['rqTp'] == 0){ $cabecera="del pedido"; }
    	elseif ($data['rqTp'] == 1){ $cabecera="de la cotización"; }
    	elseif ($data['rqTp'] == 2){ $cabecera="de la negociación"; }
    	else{ $cabecera="del requerimiento"; }

    	$Asunto="Actualización del estado ".$cabecera." #".$data['id']; $asuntoHeader="NOTIFICACIÓN DE CAMBIO DE ESTADO"; $nPrio=2; $Priority="Medium";
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:750px;" > <![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="vertical-align:top;padding:0px 0px 0px 23px;">
                                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
                                                    <tr>
                                                        <td align="left" style="font-size:0px;padding:0px 15px -5px 23px;word-break:break-word;">
                                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&iexcl;Tenemos noticias!. El ';
                                                                if (isset($data['isTransportista'])){
                                                                	$mailBody.='transportista ha registrado movimientos en uno o m&aacute;s env&iacute;o/s relacionados a los siguientes &iacute;tems del pedido:';
                                                                } else{
                                                                	$mailBody.='vendedor '.$data['nomVendedor'].' ha actualizado el estado de el/los siguientes art&iacute;culos:';
                                                                } $mailBody.='
                                                                </span></span>
                                                                </p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!--[if mso | IE]></td></tr></table> <![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

		<!--[if mso | IE]></td></tr></table><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->
		<div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
		    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
		        <tbody>
		            <tr>
		                <td style="direction:ltr;font-size:0px;padding:4px 0px 4px 0px;text-align:center;vertical-align:top;">
		                    <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:750px;" > <![endif]-->
		                    <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
		                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
		                            <tr>
		                                <td style="font-size:0px;padding:10px 25px;padding-top:10px;padding-right:0px;padding-bottom:10px;padding-left:0px;word-break:break-word;">
		                                    <p style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:100%;"></p>
		                                    <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:750px;" role="presentation" width="750px" ><tr><td style="height:0;line-height:0;"> &nbsp;</td></tr></table> <![endif]-->
		                                </td>
		                            </tr>
		                        </table>
		                    </div>
		                    <!--[if mso | IE]></td></tr></table> <![endif]-->
		                </td>
		            </tr>
		        </tbody>
		    </table>
		</div>
		<!--[if mso | IE]></td></tr></table> <![endif]-->';

        foreach ($data['items'] as $key => $info){ $mailBody.='
	    	<!-- CT -->
	        <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->
	        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:300px;" > <![endif]-->
	                            <div class="mj-column-per-40 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="center" style="font-size:0px;padding:0px 0px 0px 0px;word-break:break-word;">
	                                            <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
	                                                <tbody>
	                                                    <tr>
	                                                        <td style="width:75px;"> <img height="auto" src="'.$info['imgURL'].'" style="border:0;display:block;outline:none;text-decoration:none;height:auto;width:100%;font-size:13px;"
	                                                                width="75"></td>
	                                                    </tr>
	                                                </tbody>
	                                            </table>
	                                        </td>
	                                    </tr>
	                                    <tr>
	                                        <td align="left" style="font-size:0px;padding:07px 9px 3px 9px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
	                                                <p style="text-align: center;"><span style="font-family: arial, helvetica, sans-serif; font-size: 18px; color: #000000;"><strong>'.htmlspecialchars($info['nomItem']).'</strong></span></p>
	                                                <p style="text-align: center;"><span style="color: #000000;"><em><span style="font-family: arial, helvetica, sans-serif; font-size: 15px;">'.htmlspecialchars($info['variables']).'</span></em>
	                                                    </span>
	                                                </p>
	                                                <div style="line-height: 9px; text-align: center;"> </div>
	                                                <p style="text-align: center;"><span style="font-size: 16px; color: #000000;"><em><span style="font-family: arial, helvetica, sans-serif;">'.$info['precioUnitario'].' x '.$info['cantidad'].' = </span></em><strong><span style="font-family: arial, helvetica, sans-serif;">'.$info['total'].'</span></strong></span>
	                                                </p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]></td><td class="" style="vertical-align:top;width:450px;" > <![endif]-->
	                            <div class="mj-column-per-60 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="left" style="font-size:0px;padding:15px 15px 15px 15px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
	                                                <p><span style="font-size: 16px; color: #34495e;">&Uacute;LTIMO MOVIMIENTO</span></p>
	                                                <p><span style="font-size: 22px;"><strong><span style="color: #2dc26b;">'.$info['estado'].'</span></strong>
	                                                    </span>
	                                                </p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                    <tr>
	                                        <td align="left" style="font-size:0px;padding:15px 15px 15px 15px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
	                                                <p><span style="font-size: 15px;"><span style="color: #34495e;">COMENTARIO:</span></span>
	                                                </p>
	                                                <p><span style="font-size: 15px;"><em><span style="color: #169179;">';
	                                                	if (!empty(trim($info['estadoComm']))){
	                                                		$mailBody.=trim($info['estadoComm']);
	                                                	} else{ $mailBody.="Sin comentarios"; } $mailBody.='
	                                                	</span></em></span>
	                                                </p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]></td></tr></table> <![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>
	        <!--[if mso | IE]></td></tr></table> <![endif]-->
	    	<!--/CT -->

	        <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->
	        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:4px 0px 4px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:750px;" > <![endif]-->
	                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td style="font-size:0px;padding:10px 25px;padding-top:10px;padding-right:0px;padding-bottom:10px;padding-left:0px;word-break:break-word;">
	                                            <p style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:100%;"></p>
	                                            <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:750px;" role="presentation" width="750px" ><tr><td style="height:0;line-height:0;"> &nbsp;</td></tr></table> <![endif]-->
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]></td></tr></table> <![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>
	        <!--[if mso | IE]></td></tr></table><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->';
	    } $mailBody.='

        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:750px;" > <![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;word-break:break-word;">
                                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="30" style="vertical-align:top;height:30px;"> <![endif]-->
                                            <div style="height:30px;"> &nbsp;</div>
                                            <!--[if mso | IE]></td></tr></table> <![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]></td></tr></table> <![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]></td></tr></table><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:750px;" > <![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="vertical-align:top;padding:0px 0px 0px 23px;">
                                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
                                                    <tr>
                                                        <td align="left" style="font-size:0px;padding:0px 15px -5px 23px;word-break:break-word;">
                                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Una vez que recibas el pedido, <strong>te recomendamos que indiques que est&aacute;s satisfech@ (o no)</strong> en la p&aacute;gina de seguimiento del pedido.</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>Si marcas que est&aacute;s satisfech@ y todo est&aacute; bien</strong>, liberaremos los fondos al vendedor de inmediato; de lo contrario, <strong>si indicas que tienes alg&uacute;n problema</strong>, el dinero del vendedor ser&aacute; retenido hasta que indiques que est&aacute;s conforme, transcurra el plazo m&aacute;ximo para que lo hagas, o bien, intervengamos en el pedido.</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>Recuerda que para hacer seguimiento de tus pedidos</strong> debes ir a "IR A MI CUENTA" -> "SEGUIMIENTO Y VENTAS" -> "MIS PEDIDOS" y selecciona el pedido que quieres seguir.</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si quieres ponerte en contacto con el vendedor, o tienes alguna duda respecto a tu pedido o lo recibido, solo debes escribir en el espacio de chat bajo el detalle de lo que compraste al vendedor y oprimir el bot&oacute;n morado (para enviar el mensaje).</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si tienes alg&uacute;n problema con el pedido, cont&aacute;ctanos para revisar en detalle la situaci&oacute;n.</span></span>
                                                                </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Quedaremos atentos a cualquier consulta.</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&iexcl;Que tengas un buen d&iacute;a</span></span></strong><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">!</span></span></strong></p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!--[if mso | IE]></td></tr></table> <![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 9){
    	$Asunto="Ítems del pedido #".$data['id']." finalizados"; $asuntoHeader="NOTIFICACIÓN DE CAMBIO DE ESTADO"; $nPrio=2; $Priority="Medium";
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:750px;" > <![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="vertical-align:top;padding:0px 0px 0px 23px;">
                                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
                                                    <tr>
                                                        <td align="left" style="font-size:0px;padding:0px 15px -5px 23px;word-break:break-word;">
                                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">El ';
                                                                if (isset($data['isTransportista'])){
                                                                	$mailBody.='transportista';
                                                                } else{
                                                                	$mailBody.='vendedor';
                                                                } $mailBody.=' nos ha informado que los siguientes &iacute;tems fueron entregados o completados:</span></span>
                                                                </p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!--[if mso | IE]></td></tr></table> <![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
	    <!--[if mso | IE]></td></tr></table> <![endif]-->';

        foreach ($data['items'] as $key => $info){ $mailBody.='
	        <!--[if mso | IE]></td></tr></table><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->
	        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:4px 0px 4px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:750px;" > <![endif]-->
	                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td style="font-size:0px;padding:10px 25px;padding-top:10px;padding-right:0px;padding-bottom:10px;padding-left:0px;word-break:break-word;">
	                                            <p style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:100%;"></p>
	                                            <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:750px;" role="presentation" width="750px" ><tr><td style="height:0;line-height:0;"> &nbsp;</td></tr></table> <![endif]-->
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]></td></tr></table> <![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>
	        <!--[if mso | IE]></td></tr></table><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->
	        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:187.5px;" > <![endif]-->
	                            <div class="mj-column-per-25 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="center" style="font-size:0px;padding:0px 0px 0px 0px;word-break:break-word;">
	                                            <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
	                                                <tbody>
	                                                    <tr>
	                                                        <td style="width:39px;"> <img height="auto" src="'.$assetsRoot.'check-circle.png" style="border:0;display:block;outline:none;text-decoration:none;height:auto;width:100%;font-size:13px;"
	                                                                width="39"></td>
	                                                    </tr>
	                                                </tbody>
	                                            </table>
	                                        </td>
	                                    </tr>
	                                    <tr>
	                                        <td align="left" style="font-size:0px;padding:0px 0px 7px 0px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
	                                                <p style="text-align: center;"><span style="color: #0069ff;"><strong><span style="font-size: 22px;">'.$info['estado'].'</span></strong>
	                                                    </span>
	                                                </p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]></td><td class="" style="vertical-align:top;width:187.5px;" > <![endif]-->
	                            <div class="mj-column-per-25 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="center" style="font-size:0px;padding:0px 0px 0px 0px;word-break:break-word;">
	                                            <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
	                                                <tbody>
	                                                    <tr>
	                                                        <td style="width:75px;"> <img height="auto" src="'.$info['imgURL'].'" style="border:0;display:block;outline:none;text-decoration:none;height:auto;width:100%;font-size:13px;"
	                                                                width="75"></td>
	                                                    </tr>
	                                                </tbody>
	                                            </table>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]></td><td class="" style="vertical-align:top;width:375px;" > <![endif]-->
	                            <div class="mj-column-per-50 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="left" style="font-size:0px;padding:07px 9px 3px 9px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
	                                                <p style="text-align: center;"><span style="font-family: arial, helvetica, sans-serif; font-size: 18px; color: #000000;"><strong>'.htmlspecialchars($info['nomItem']).'</strong></span></p>
	                                                <p style="text-align: center;"><span style="color: #000000;"><em><span style="font-family: arial, helvetica, sans-serif; font-size: 15px;">'.htmlspecialchars($info['variables']).'</span></em>
	                                                    </span>
	                                                </p>
	                                                <div style="line-height: 9px; text-align: center;"> </div>
	                                                <p style="text-align: center;"><span style="font-size: 16px; color: #000000;"><em><span style="font-family: arial, helvetica, sans-serif;">'.$info['precioUnitario'].' x '.$info['cantidad'].' = </span></em><strong><span style="font-family: arial, helvetica, sans-serif;">'.$info['total'].'</span></strong></span>
	                                                </p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]></td></tr></table> <![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>
	        <!--[if mso | IE]></td></tr></table><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->
	        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:4px 0px 4px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:750px;" > <![endif]-->
	                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td style="font-size:0px;padding:10px 25px;padding-top:10px;padding-right:0px;padding-bottom:10px;padding-left:0px;word-break:break-word;">
	                                            <p style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:100%;"></p>
	                                            <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:750px;" role="presentation" width="750px" ><tr><td style="height:0;line-height:0;"> &nbsp;</td></tr></table> <![endif]-->
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]></td></tr></table> <![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>
	        <!--[if mso | IE]></td></tr></table><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->';
	    } $mailBody.='

        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:750px;" > <![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;word-break:break-word;">
                                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="30" style="vertical-align:top;height:30px;"> <![endif]-->
                                            <div style="height:30px;"> &nbsp;</div>
                                            <!--[if mso | IE]></td></tr></table> <![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]></td></tr></table> <![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]></td></tr></table><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:750px;" > <![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="vertical-align:top;padding:0px 0px 0px 23px;">
                                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
                                                    <tr>
                                                        <td align="left" style="font-size:0px;padding:0px 15px -5px 23px;word-break:break-word;">
                                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
                                                                <p><span style="font-size: 18px;"><strong><span style="font-family: arial, helvetica, sans-serif;">&iexcl;Esperamos que hayas quedado conforme 🎉🎊!.</span></strong>
                                                                    </span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si es as&iacute;,</span></span><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"> <strong>te recomendamos que indiques que est&aacute;s satisfech@ (o no)</strong> en la p&aacute;gina de seguimiento del pedido.</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>Si marcas que est&aacute;s satisfech@ y todo est&aacute; bien</strong>, liberaremos los fondos al vendedor de inmediato; de lo contrario, <strong>si indicas que tienes alg&uacute;n problema</strong>, el dinero del vendedor ser&aacute; retenido hasta que indiques que est&aacute;s conforme, transcurra el plazo m&aacute;ximo para que lo hagas, o bien intervengamos en el pedido.</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">La p&aacute;gina para hacer seguimiento al pedido la puedes encontrar yendo a "IR A MI CUENTA" -> "SEGUIMIENTO Y VENTAS" -> "MIS PEDIDOS" y selecciona el pedido que quieres seguir.</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si quieres ponerte en contacto con el vendedor, o tienes alguna duda respecto a tu pedido o lo recibido, solo debes escribir en el espacio de chat bajo el detalle de lo que compraste al vendedor y oprimir el bot&oacute;n morado (para enviar el mensaje).</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si tienes alg&uacute;n problema con el pedido, cont&aacute;ctanos para revisar en detalle la situaci&oacute;n e intervenir si es necesario.</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Quedaremos atentos a cualquier consulta.</span></span>
                                                                </p>
                                                                <p><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&iexcl;Que tengas un buen d&iacute;a</span></span></strong><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">!</span></span></strong></p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!--[if mso | IE]></td></tr></table> <![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 10 OR $type == 10.1 OR $type == 11 OR $type == 11.1){ //info reembolso
    	$nPrio=3; $Priority="High"; $asuntoHeader="PEDIDO #".$data['id'];

    	if ($type == 10){ //comprobante de reembolso (vendedor)
    		$Asunto="COMPROBANTE DE REEMBOLSO - PEDIDO #".$data['id'];
    		$saludo='<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Hemos recibido exitosamente la solicitud de reembolso #'.$data['refundId'].' del pedido #'.$data['id'].'.</span></span></p>
            <p> </p>
            <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">A continuaci&oacute;n se encuentra el detalle del reembolso:</span></span></p>';
            
            $informativo='<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Le enviamos un e-mail al cliente con el detalle e instrucciones del reembolso. De tu parte ya <strong>no es necesaria ninguna acci&oacute;n adicional</strong>.</span></span></p>';

    	} elseif ($type == 11){ //comprobante de anulación (comprador)
    		$Asunto="COMPROBANTE DE ANULACIÓN DEL PEDIDO #".$data['id'];
    		$saludo='<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Hemos anulado exitosamente el pedido #'.$data['id'].' bajo el n&uacute;mero de reembolso #'.$data['refundId'].'.</span></span></p>
            <p> </p>
            <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">A continuaci&oacute;n se encuentra el detalle de la anulaci&oacute;n:</span></span></p>';
            
            $informativo='<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>Para confirmar c&oacute;mo quieres el reembolso</strong>, ve a los detalles del pedido <em>(yendo a "IR A MI CUENTA" -> "SEGUIMIENTO Y VENTAS" -> "VENTAS" -> "MIS VENTAS")</em> y selecciona el reembolso que quieres confirmar.</span></span></p>
            <p> </p>
            <p><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si no seleccionas el medio al cual reembolsaremos el dinero, al transcurrir 3 días el reembolso se realizar&aacute; directo al medio de pago original.</span></span></strong></p>
            <p> </p>
            <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si ya seleccionaste c&oacute;mo quieres el reembolso, por favor ingora este mensaje.</span></span></p>';

    	} elseif ($type == 10.1){ //notificación de anulación solicitada por cliente (para vendedor)
    		$Asunto="PEDIDO #".$data['id']." ANULADO POR EL CLIENTE";
    		$saludo='<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">El cliente del pedido #'.$data['id'].' ha anulado la transacción bajo el n&uacute;mero de reembolso #'.$data['refundId'].'.</span></span></p>
    		<p> </p>
            <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Recuerda que el cliente puede anular/reembolsar un pedido siempre y cuando a&uacute;n no haya sido procesado.</span></span></p>
            <p> </p>
            <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">A continuaci&oacute;n se encuentra el detalle de la anulaci&oacute;n:</span></span></p>';
            
            $informativo='<p><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si ya habías comenzado a procesar el pedido, o ya lo completaste pero no lo indicaste en el sistema, contactate con nosotros antes de que transcurran 24 horas de haber recibido este correo. <strong>Una vez ejecutado el reembolso, no podemos revertirlo.</strong></span></span></strong></p>';

    	} else{ //notificación de reembolso hecha por el vendedor (para cliente; 11.1)
    		$Asunto="REEMBOLSO DEL PEDIDO #".$data['id'];
    		$saludo='<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">El vendedor '.directProfileName($data['g']).' ha ingresado la solicitud de reembolso #'.$data['refundId'].' para el pedido #'.$data['id'].'</span></span></p>
            <p> </p>
            <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">A continuaci&oacute;n se encuentra el detalle del reembolso:</span></span></p>';
            
            $informativo='<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>Para confirmar c&oacute;mo quieres el reembolso</strong>, ve a los detalles del pedido <em>(yendo a "IR A MI CUENTA" -> "SEGUIMIENTO Y VENTAS" -> "VENTAS" -> "MIS VENTAS")</em> y selecciona el reembolso que quieres confirmar.</span></span></p>
            <p> </p>
            <p><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si no seleccionas el medio al cual reembolsaremos el dinero, al transcurrir 3 días el reembolso se realizar&aacute; directo al medio de pago original.</span></span></strong></p>
            <p> </p>
            <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si ya seleccionaste c&oacute;mo quieres el reembolso, por favor ingora este mensaje.</span></span></p>';
    	}

    	$informativo.='<p> </p>
    	<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong><u>NOTA:</u></strong> El detalle includo en este correo es solamente referencial e incluye solo los ítems reembolsados, costos de envío y otros gastos no se verán reflejados en este email.</span></span></p>';

    	#SALUDO
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="vertical-align:top;padding:0px 0px 0px 23px;">
                                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
                                                    <tr>
                                                        <td align="left" style="font-size:0px;padding:0px 15px -5px 23px;word-break:break-word;">
                                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                                '.$saludo.'
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <![endif]-->';

        #RECREAR MAPA DEL PEDIDO
        $pedido=array(); $got=array(); $sellerName=array();
        foreach ($data['rqCont'] as $itmKey => $ctL1){
        	if ($itmKey == 'shipping'){ continue; }
        	$seller=$ctL1['vend'];

        	$pedido[$seller][$itmKey]=$ctL1;
        	if (!isset($sellerName[$seller])){ $sellerName[$seller]=directProfileName($seller); }
        }

        #INICIO DEL BUCLE
        $shpCount=0; $productos=0; $servicios=0; $envio=0; $recargos=0;
        foreach ($pedido as $seller => $ctL3){ $mailBody.='
			<!-- LÍNEA AZUL -->
			<!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
			<div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
			    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
			        <tbody>
			            <tr>
			                <td style="direction:ltr;font-size:0px;padding:4px 0px 4px 0px;text-align:center;vertical-align:top;">
			                    <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
			                    <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
			                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
			                            <tr>
			                                <td style="font-size:0px;padding:10px 25px;padding-top:10px;padding-right:0px;padding-bottom:10px;padding-left:0px;word-break:break-word;">
			                                    <p style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:100%;"> </p>
			                                    <!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:750px;" role="presentation" width="750px" > <tr> <td style="height:0;line-height:0;"> &nbsp; </td></tr></table><![endif]-->
			                                </td>
			                            </tr>
			                        </table>
			                    </div>
			                    <!--[if mso | IE]> </td></tr></table><![endif]-->
			                </td>
			            </tr>
			        </tbody>
			    </table>
			</div>
			<!--[if mso | IE]> </td></tr></table> <![endif]-->
			<!-- /LÍNEA AZUL -->

			<!-- ETIQUETA VENDEDOR -->
			<!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
			<div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
			    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
			        <tbody>
			            <tr>
			                <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
			                    <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
			                    <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
			                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
			                            <tbody>
			                                <tr>
			                                    <td style="vertical-align:top;padding:0px 0px 0px 0px;">
			                                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
			                                            <tr>
			                                                <td align="left" style="font-size:0px;padding:0px 0px -5px 0px;word-break:break-word;">
			                                                    <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
			                                                        <div style="color: #fefaff; font-size: 20px; font-family: arial, helvetica, sans-serif; background: #f1004d; border-top-right-radius: 10px; width: fit-content; padding-top: 4px; padding-bottom: 4px;"><span style="padding: 5px;"><strong><b>'.ucwords(mb_strtolower($sellerName[$seller])).'</b>
			                                                        </strong></span></div>
			                                                    </div>
			                                                </td>
			                                            </tr>
			                                        </table>
			                                    </td>
			                                </tr>
			                            </tbody>
			                        </table>
			                    </div>
			                    <!--[if mso | IE]> </td></tr></table><![endif]-->
			                </td>
			            </tr>
			        </tbody>
			    </table>
			</div>
			<!--[if mso | IE]> </td></tr></table> <![endif]-->
			<!-- /ETIQUETA VENDEDOR -->



			<!-- ITEMS -->
			<!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
			<div style="background:#3A0089;background-color:#3A0089;Margin:0px auto;max-width:750px;">
			    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#3A0089;background-color:#3A0089;width:100%;">
			        <tbody>
			            <tr>
			                <td style="border:0px #000000 solid;direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
			                    <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <![endif]-->';

			                    #BUCLE PRODUCTOS/ÍTEMS
					        	foreach ($ctL3 as $itemKey => $itemData){
					        		if (isset($data['seller'])){
					        			if ($data['seller'] != $itemData['vend']){
					        				continue;
					        			}
					        		}
					        		$cont=$itemData['cont']; $mailBody.='
			                        <!--[if mso | IE]> <td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
			                        <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
			                            <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-right:2px #0043FA solid;vertical-align:top;" width="100%">
			                                <tr>
			                                    <td align="center" style="font-size:0px;padding:0px 0px 0px 0px;word-break:break-word;">
			                                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
			                                            <tbody>
			                                                <tr>
			                                                    <td style="width:75px;"> <img height="auto" src="'.imageSrcMaker($cont['itmType'], $cont['itmImag']).'" style="border:0;display:block;outline:none;text-decoration:none;height:auto;width:100%;font-size:13px;"
			                                                            width="75"> </td>
			                                                </tr>
			                                            </tbody>
			                                        </table>
			                                    </td>
			                                </tr>
			                                <tr>
			                                    <td align="left" style="font-size:0px;padding:07px 9px 3px 9px;word-break:break-word;">
			                                        <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
			                                            <p style="text-align: center;"><span style="font-family: arial, helvetica, sans-serif; font-size: 18px; color: #ffffff;"><strong>'.htmlspecialchars(mb_strtoupper($cont['itmName'])).'</strong></span></p>
			                                            <p style="text-align: center;"><span style="color: #ecf0f1;"><em><span style="font-family: arial, helvetica, sans-serif; font-size: 15px;">';
			                                            	$thisG=itemGlosaComas($cont); $mailBody.=$thisG.'</span></em>
			                                                </span>
			                                            </p>';

			                                            if (empty($thisG)){ $mailBody.='
			                                            	<div style="line-height: 9px; text-align: center;"> </div>';
			                                            } $mailBody.='

			                                            <p style="text-align: center;"><em><span style="font-size: 16px; color: #ffffff;">
			                                            	<b>Monto Reembolsado:</b>
			                                            	<span style="font-family: arial, helvetica, sans-serif;">$'.number_format($data['refund'][$itemKey]['am'], 0, ',', '.').'</span>
			                                            </em></span></p>';
			                                            if (!empty(@$data['refund'][$itemKey]['ct'])){ $mailBody.='
				                                            <p style="text-align: center;"><em><span style="font-size: 16px; color: #ffffff;">
				                                            	<b>Cantidad Reembolsada:</b>
				                                            	<span style="font-family: arial, helvetica, sans-serif;">'.$data['refund']['ct'].'</span>
				                                            </em></span></p>';
			                                            } $mailBody.='
			                                        </div>
			                                    </td>
			                                </tr>
			                            </table>
			                        </div>
			                        <!--[if mso | IE]> </td> <![endif]-->';
					        	} $mailBody.='

			                    <!--[if mso | IE]> </tr></table><![endif]-->
			                </td>
			            </tr>
			        </tbody>
			    </table>
			</div>
			<!-- /ITEMS -->';
        }
        #FIN DEL BUCLE

        $mailBody.='
        <!-- LÍNEA AZUL FINAL -->
        <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:4px 0px 4px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;padding:10px 25px;padding-top:10px;padding-right:0px;padding-bottom:10px;padding-left:0px;word-break:break-word;">
                                            <p style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:100%;"> </p>
                                            <!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:750px;" role="presentation" width="750px" > <tr> <td style="height:0;line-height:0;"> &nbsp; </td></tr></table><![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <![endif]-->
        <!-- FIN ÚLTIMA LÍNEA AZUL -->';

	    //ESPACIADOR
        $mailBody.='<!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;word-break:break-word;">
                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="30" style="vertical-align:top;height:30px;"><![endif]-->
                                            <div style="height:30px;"> &nbsp; </div>
                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <![endif]-->';

        //BLOQUE INFORMATIVO (ÚLTIMO BLOQUE DEL CORREO)
        $mailBody.='
        <!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="vertical-align:top;padding:0px 0px 0px 23px;">
                                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
                                                    <tr>
                                                        <td align="left" style="font-size:0px;padding:0px 15px -5px 23px;word-break:break-word;">
                                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                            	'.$informativo.'
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si tienes dudas o alg&uacute;n problema con el pedido, cont&aacute;ctanos para revisar en detalle la situaci&oacute;n.</span></span>
                                                                </p>

                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Quedaremos atentos a cualquier consulta.</span></span>
                                                                </p>
                                                                <p><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&iexcl;Que tengas un buen d&iacute;a</span></span></strong><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">!</span></span></strong></p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    }elseif ($type == 12){
    	$Asunto="Código de Verificación para Reembolso"; $asuntoHeader="Código de Verificación para Solicitar Reembolso"; $nPrio=1; $Priority="High";
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Utiliza el siguiente c&oacute;digo para confirmar el reembolso:</span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;word-break:break-word;">
                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="10" style="vertical-align:top;height:10px;"><![endif]-->
                                            <div style="height:10px;"> &nbsp; </div>
                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="center" style="background:#EFEFEF;font-size:0px;padding:15px 15px 15px 15px;word-break:break-word;">
                                            <div style="font-family:Arial, sans-serif;font-size:11px;line-height:1.5;text-align:center;color:#000000;">
                                                <p><strong><span style="font-size: 20px; letter-spacing: 3px;">'.$data['code'].'</span></strong></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;word-break:break-word;">
                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="15" style="vertical-align:top;height:15px;"><![endif]-->
                                            <div style="height:15px;"> &nbsp; </div>
                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 13px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;"><strong>NO ENTREGUES ESTE C&Oacute;DIGO A TERCEROS</strong>, podr&iacute;a ser un fraude.</span></p>
                                                <p> </p>
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">Si no has sido t&uacute; qui&eacute;n solicit&oacute; este c&oacute;digo, por favor cont&aacute;ctanos ahora mismo para proteger tu cuenta.</span></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 13){
    	$Asunto="Cobro adicional del pedido #".$data['id']; $asuntoHeader="SOLICITUD DE PAGO ADICIONAL"; $nPrio=1; $Priority="High";
    	if ($data['tp'] == 0){ $cp=" por concepto de envío "; }
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="vertical-align:top;padding:0px 0px 0px 23px;">
                                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
                                                    <tr>
                                                        <td align="left" style="font-size:0px;padding:0px 15px -5px 23px;word-break:break-word;">
                                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">'.$data['nomVendedor'].' ha creado una solicitud de pago adicional'.@$cp.' para el <strong>pedido #'.$data['id'].'</strong> por la suma de <strong>$'.$data['amount'].'</strong> pesos.</span></span>
                                                                </p>
                                                                <p> </p>';
                                                                if (!empty($data['comentario'])){ $mailBody.='
	                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Dej&oacute; el siguiente comentario: <em>'.$data['comentario'].'</em>.</span></span>
	                                                                </p>';
                                                                } $mailBody.='
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;word-break:break-word;">
                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="30" style="vertical-align:top;height:30px;"><![endif]-->
                                            <div style="height:30px;"> &nbsp; </div>
                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#5100FF;background-color:#5100FF;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#5100FF;background-color:#5100FF;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:4px 15px 0px 15px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="color: #ffffff;"><em><strong><span style="font-size: 24px;"><img style="height: 23px; margin-top: 4px;" src="'.$assetsRoot.'comment-dollar-reduc.png"> &iquest;C&oacute;mo pagar?</span></strong>
                                                    </em>
                                                    </span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="font-size:0px;padding:10px 25px;padding-top:10px;padding-right:10px;padding-bottom:10px;padding-left:10px;word-break:break-word;">
                                            <p style="border-top:solid 1px #00FFFF;font-size:1;margin:0px auto;width:100%;"> </p>
                                            <!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" style="border-top:solid 1px #00FFFF;font-size:1;margin:0px auto;width:730px;" role="presentation" width="730px" > <tr> <td style="height:0;line-height:0;"> &nbsp; </td></tr></table><![endif]-->
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 15px 15px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="color: #ffffff;"><strong><span style="font-size: 17px;">Para pagar, <span style="text-decoration: underline;">debes acceder a la p&aacute;gina de detalle del pedido</span> </span>
                                                    </strong><span style="font-size: 17px;">yendo a </span><span style="font-size: 17px;">"IR A MI CUENTA" -> "SEGUIMIENTO Y VENTAS" -> "MIS PEDIDOS"</span><span style="font-size: 17px;"> y selecciona el pedido #'.$data['id'].' (Ver Detalles)</span><strong><span style="font-size: 17px;">.</span></strong></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;word-break:break-word;">
                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="30" style="vertical-align:top;height:30px;"><![endif]-->
                                            <div style="height:30px;"> &nbsp; </div>
                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="vertical-align:top;padding:0px 0px 0px 23px;">
                                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style width="100%">
                                                    <tr>
                                                        <td align="left" style="font-size:0px;padding:0px 15px -5px 23px;word-break:break-word;">
                                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
                                                                <p><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Por seguridad nunca enviaremos enlaces mediante correo electr&oacute;nico, ni menos solicitando un pago ni informaci&oacute;n personal.</span></span></strong></p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si quieres ponerte en contacto con el vendedor, o tienes alguna duda respecto a tu pedido o lo recibido, solo debes escribir en el espacio de chat bajo el detalle de lo que compraste al vendedor y oprimir el bot&oacute;n morado (para enviar el mensaje).</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si tienes alg&uacute;n problema con el pedido, cont&aacute;ctanos para revisar en detalle la situaci&oacute;n e intervenir si es necesario.</span></span>
                                                                </p>
                                                                <p> </p>
                                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Quedaremos atentos a cualquier consulta.</span></span>
                                                                </p>
                                                                <p><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&iexcl;Que tengas un buen d&iacute;a</span></span></strong><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">!</span></span></strong></p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 14){
    	$Asunto=$data['asunto']; $asuntoHeader="ESTADO DE LA POSTULACIÓN"; $nPrio=2; $Priority="Medium";
    	if ($data['estado'] == 1){
    		$justirijillo="Nos complace informarte que el empleador del puesto ".$data['puesto']." te ha seleccionado.</span></span>
            </p>

            <p><span style=\"font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 17px;\">Inicia sesión con tu cuenta y revisa tus mensajes, deberías ser contactado en breve por el empleador para coordinar detalles de la contratación.</span></span>
            </p>

            <p><span style=\"font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 17px;\">Si presentas problemas con la plataforma o tienes alguna duda, no dudes en ponerte en contacto con nosotros."; //Inicia sesión con tu cuenta y revisa tus mensajes, te hemos enviado un mensaje generado automáticamente mediante el cual pueden establecer contacto para coordinar detalles de la contratación.
    	} else{
    		$justirijillo="Lamentamos la noticia 😥, te sugerimos que postules nuevamente a otro puesto de trabajo. Esperamos que tengas mucha suerte en tu próxima postulación 🍀.";
    	}
    	

	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">'.$justirijillo.'</span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 15){
    	$Asunto="Se han adjuntado archivos al ".$data['quesquese']." #".$data['oid'];
    	$asuntoHeader=ucwords($data['quesquese'])." #".$data['oid']; $nPrio=3; $Priority="Low";

    	if ($data['numArchivos'] == 1){ $conjugacion="el siguiente archivo"; }
    	else{ $conjugacion="los siguientes archivos"; }

		$mailBody='
	        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
	                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
	                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">El '.$data['mirol'].' '.$data['miname'].' ha adjuntado '.$conjugacion.' al '.$data['quesquese'].':</span></span>
	                                                </p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]> </td></tr></table><![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>
	        <!--[if mso | IE]> </td></tr></table><![endif]-->';



	        foreach ($data['files'] as $fileName => $type){ $mailBody.='
		        <!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
		        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
		            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
		                <tbody>
		                    <tr>
		                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
		                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:187.5px;" ><![endif]-->
		                            <div class="mj-column-per-25 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
		                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
		                                    <tr>
		                                        <td align="center" style="font-size:0px;padding:0px 0px 0px 0px;word-break:break-word;">
		                                            <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
		                                                <tbody>
		                                                    <tr>
		                                                        <td style="width:60px; margin-bottom: 12px;"> <img height="auto" src="'.$assetsRoot.'file.png" style="border:0;display:block;outline:none;text-decoration:none;height:auto;width:100%;font-size:13px;"
		                                                                width="50"> </td>
		                                                    </tr>
		                                                </tbody>
		                                            </table>
		                                        </td>
		                                    </tr>
		                                </table>
		                            </div>
		                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:562.5px;" ><![endif]-->
		                            <div class="mj-column-per-75 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
		                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
		                                    <tr>
		                                        <td align="left" style="font-size:0px;padding:5px 5px 5px 5px;word-break:break-word;">
		                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
		                                                <p><span style="font-size: 19px;"><strong><span style="font-family: arial, helvetica, sans-serif; color: #370182;">'.$fileName.'</span></strong>
		                                                    </span>
		                                                </p>
		                                            </div>
		                                        </td>
		                                    </tr>
		                                </table>
		                            </div>
		                            <!--[if mso | IE]> </td></tr></table><![endif]-->
		                        </td>
		                    </tr>
		                </tbody>
		            </table>
		        </div>
		        <!--[if mso | IE]> </td></tr></table><![endif]-->';
			} $mailBody.='



	        <!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
	        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
	                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="left" style="font-size:0px;padding:7px 15px 9px 23px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
	                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Puedes revisar el o los archivos en el detalle del '.$data['quesquese'].'.</span></span>
	                                                </p>
	                                                <p><strong>(POR SEGURIDAD, NUNCA INCLUIREMOS ENLACES EN NUESTROS CORREOS ELECTRÓNICOS)</strong></p>
	                                                <p> </p>
	                                                <p> </p>
	                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Si tienes alguna duda o inquietud, no dudes en contactarnos 😉.</span></span>
	                                                </p>
	                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>&iexcl;Que tengas un buen d&iacute;a!</strong></span></span>
	                                                </p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]> </td></tr></table><![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>';
    } elseif ($type == 16){
    	$Asunto="Recuperar mi contraseña"; $asuntoHeader="Código para Restablecer Contraseña"; $nPrio=1; $Priority="High";
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Utiliza el siguiente c&oacute;digo para cambiar tu contraseña:</span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;word-break:break-word;">
                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="10" style="vertical-align:top;height:10px;"><![endif]-->
                                            <div style="height:10px;"> &nbsp; </div>
                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="center" style="background:#EFEFEF;font-size:0px;padding:15px 15px 15px 15px;word-break:break-word;">
                                            <div style="font-family:Arial, sans-serif;font-size:11px;line-height:1.5;text-align:center;color:#000000;">
                                                <p><strong><span style="font-size: 20px; letter-spacing: 3px;">'.$data['code'].'</span></strong></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;word-break:break-word;">
                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="15" style="vertical-align:top;height:15px;"><![endif]-->
                                            <div style="height:15px;"> &nbsp; </div>
                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 13px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;"><strong>NO ENTREGUES ESTE C&Oacute;DIGO A TERCEROS</strong>, podr&iacute;a ser un fraude para robar informaci&oacute;n personal, dinero, acceder a cuentas vinculadas, etc.</span></p>
                                                <p> </p>
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">Si no has sido t&uacute; qui&eacute;n solicit&oacute; este c&oacute;digo, por favor cont&aacute;ctanos ahora mismo para proteger tu cuenta.</span></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 17){
    	$Asunto="Se cambió tu contraseña"; $asuntoHeader="CONTRASEÑA CAMBIADA EXITOSAMENTE"; $nPrio=1; $Priority="High";
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Hemos cambiado exitosamente tu contraseña para iniciar sesión.</span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 13px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif; font-size: 17px;">Si no has sido t&uacute; qui&eacute;n cambi&oacute; la contraseña, por favor cont&aacute;ctanos de inmediato para proteger tu cuenta.</span></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 18){
    	$Asunto="¡Recibiste una nueva orden de transporte!"; $asuntoHeader="Detalles de los nuevos envíos"; $nPrio=1; $Priority="High";
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Hemos ingresado los siguientes envíos:</b>.</span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!--[if mso | IE]></td></tr></table><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->
		<div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
		    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
		        <tbody>
		            <tr>
		                <td style="direction:ltr;font-size:0px;padding:4px 0px 4px 0px;text-align:center;vertical-align:top;">
		                    <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:750px;" > <![endif]-->
		                    <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
		                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
		                            <tr>
		                                <td style="font-size:0px;padding:10px 25px;padding-top:10px;padding-right:0px;padding-bottom:10px;padding-left:0px;word-break:break-word;">
		                                    <p style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:100%;"></p>
		                                    <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:750px;" role="presentation" width="750px" ><tr><td style="height:0;line-height:0;"> &nbsp;</td></tr></table> <![endif]-->
		                                </td>
		                            </tr>
		                        </table>
		                    </div>
		                    <!--[if mso | IE]></td></tr></table> <![endif]-->
		                </td>
		            </tr>
		        </tbody>
		    </table>
		</div>
		<!--[if mso | IE]></td></tr></table> <![endif]-->';

        foreach ($data as $idEnvio => $info){
        	if ($idEnvio == "to"){ continue; } $mailBody.='
	        <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->
	        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:300px;" > <![endif]-->
	                            <div class="mj-column-per-40 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="center" style="font-size:0px;padding:15px 15px 15px 15px;word-break:break-word;">
	                                            <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
	                                                <tbody>
	                                                    <tr>
	                                                        <td style="width:81;"> <img height="auto" src="'.$assetsLink.'images/dolly.svg" style="border:0;display:block;outline:none;text-decoration:none;height:auto;width:100%;font-size:13px;" width="81"></td>
	                                                    </tr>
	                                                </tbody>
	                                            </table>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]></td><td class="" style="vertical-align:top;width:450px;" > <![endif]-->
	                            <div class="mj-column-per-60 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="left" style="font-size:0px;padding:15px 15px 15px 15px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;">
	                                            	<p><span style="font-family: arial, helvetica, sans-serif; font-size: 23px; color: #000000;"><strong>'.htmlspecialchars($info['servicio']).'</strong></span></p>
	                                                <p><span style="font-size: 18px; color: #34495e;"><em><span style="font-family: arial, helvetica, sans-serif;">$'.number_format($info['tarifa'], 0, ',', '.').'</span></em></span>

	                                                <div style="line-height: 9px; text-align: center;"> </div>
	                                                <p><span style="font-size: 27px;"><strong><span style="color: #2dc26b;">Env&iacute;o #'.$info['ot'].'</span></strong>
	                                                    </span>
	                                                </p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]></td></tr></table> <![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>
	        <!--[if mso | IE]></td></tr></table> <![endif]-->
	    	<!--/CT -->

	        <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->
	        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:4px 0px 4px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:750px;" > <![endif]-->
	                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td style="font-size:0px;padding:10px 25px;padding-top:10px;padding-right:0px;padding-bottom:10px;padding-left:0px;word-break:break-word;">
	                                            <p style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:100%;"></p>
	                                            <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" style="border-top:solid 4px #0069FF;font-size:1;margin:0px auto;width:750px;" role="presentation" width="750px" ><tr><td style="height:0;line-height:0;"> &nbsp;</td></tr></table> <![endif]-->
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]></td></tr></table> <![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>
	        <!--[if mso | IE]></td></tr></table><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->';
	    } $mailBody.='

        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:750px;" > <![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td style="font-size:0px;word-break:break-word;">
                                            <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="30" style="vertical-align:top;height:30px;"> <![endif]-->
                                            <div style="height:30px;"> &nbsp;</div>
                                            <!--[if mso | IE]></td></tr></table> <![endif]-->
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]></td></tr></table> <![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>




        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 13px 23px;word-break:break-word;">
                                        	<p style="text-align: center;"><span style="color: #000000;"><strong><span style="font-size: 24px;">&iquest;Qu&eacute; sigue &#x1F914;?</span></strong>
                                            </span></p>

                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif; font-size:11px;line-height:1.5;text-align:left;color:#000000;text-align: center;">
                                                <p style="text-align: center;"><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>Deber&aacute;s programar la recolecci&oacute;n</strong> <em>(si aceptas el envío)</em>, o bien, rechazar la orden.</span></span></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

	    <!--[if mso | IE]></td></tr></table><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"> <![endif]-->
	    <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
	        <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
	            <tbody>
	                <tr>
	                    <td style="direction:ltr;font-size:0px;padding:4px 0px 4px 0px;text-align:center;vertical-align:top;">
	                        <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:750px;" > <![endif]-->
	                        <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                            <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                <tr>
	                                    <td style="font-size:0px;padding:10px 25px;padding-top:10px;padding-right:0px;padding-bottom:10px;padding-left:0px;word-break:break-word;">




	                                    </td>
	                                </tr>
	                            </table>
	                        </div>
	                        <!--[if mso | IE]></td></tr></table> <![endif]-->
	                    </td>
	                </tr>
	            </tbody>
	        </table>
	    </div>
	    <!--[if mso | IE]></td></tr></table> <![endif]-->

        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#fbfbfb;background-color:#fbfbfb;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fbfbfb;background-color:#fbfbfb;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 13px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
												<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Al recibir/retirar los bultos, <strong>debes verificar que recibas todo lo indicado</strong> en la orden de transporte, de lo contrario el remitente podr&#xED;a acusarte de extrav&iacute;o y/o hurto, perdiendo garant&#xED;a de recibir pago por el servicio de transporte.</span></span></p>
												<p>&#xA0;</p>
												<p><strong><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Una vez que entregues, deber&#xE1;s marcar la orden de transporte como <span style="text-decoration: underline;">entregada</span>.</span></span></strong></p>
												<p>&#xA0;</p><p>&#xA0;</p>
												<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>Para ver los detalles de la orden de transporte</strong> ve a &quot;IR A MI CUENTA&quot; -&gt; &quot;SEGUIMIENTO Y VENTAS&quot; -&gt; &quot;VENTAS&quot; -&gt; &quot;ORDENES DE TRANSPORTE&quot; y selecciona la orden de transporte a gestionar.</span></span></p>
												<p>&#xA0;</p>
												<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Tambi&eacute;n, antes de seleccionar la orden de transporte, <strong>puedes acceder al modo repartidor cuando est&eacute;s en reparto</strong> <em>(más funciones pr&oacute;ximamente)</em>.</span></span></p>
												<p>&#xA0;</p><p>&#xA0;</p><p>&#xA0;</p>
												<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Quedaremos atentos a cualquier consulta &#128521;.</span></span></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 19.0 OR $type == 19.1 OR $type == 19.2){
    	$Asunto="banana".$type; $asuntoHeader="bananon"; $nPrio=2; $Priority="Medium";
		$mailBody='
	        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
	                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
	                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">El vendedor{{vendedor}}ha adjuntado el siguiente archivo al pedido #13413325435.</span></span>
	                                                </p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]> </td></tr></table><![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>
	        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
	        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:187.5px;" ><![endif]-->
	                            <div class="mj-column-per-25 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="center" style="font-size:0px;padding:0px 0px 0px 0px;word-break:break-word;">
	                                            <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
	                                                <tbody>
	                                                    <tr>
	                                                        <td style="width:60px;"> <img height="auto" src="'.$assetsRoot.'file.png" style="border:0;display:block;outline:none;text-decoration:none;height:auto;width:100%;font-size:13px;"
	                                                                width="60"> </td>
	                                                    </tr>
	                                                </tbody>
	                                            </table>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:562.5px;" ><![endif]-->
	                            <div class="mj-column-per-75 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="left" style="font-size:0px;padding:5px 5px 5px 5px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
	                                                <p><span style="font-size: 28px;"><strong><span style="font-family: arial, helvetica, sans-serif; color: #370182;">Factura #1343124.pdf</span></strong>
	                                                    </span>
	                                                </p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]> </td></tr></table><![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>
	        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
	        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
	                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="left" style="font-size:0px;padding:7px 15px 9px 23px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
	                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Puedes revisar el archivo en la p&aacute;gina de seguimiento del pedido.</span></span>
	                                                </p>
	                                                <p> </p>
	                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&iexcl;Que tengas un buen d&iacute;a!</span></span>
	                                                </p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]> </td></tr></table><![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>';
    } elseif ($type == 20){
    	$asuntillo=mb_strtoupper($data['asunto']);
    	$Asunto="Se ha elevado el mensaje \"$asuntillo\""; $asuntoHeader="ELEVACIÓN PARA ASISTENCIA"; $nPrio=1; $Priority="High";
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">El hilo del mensaje <em>("'.htmlspecialchars($data['asunto']).'")</em> ha sido elevado, es decir, se ha solicitado a Walk que intervenga de algun modo en este asunto.</span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Tan pronto como tengamos respuesta, ambas partes serán notificadas por este mismo medio.</span></span>
                                                </p>

                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Es de vital importancia que est&eacute;s atent@ a cualquier movimiento que ocurra, así podr&aacute;s defenderte.</span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>SI NO RESPONDES A TIEMPO, CONSIDERAREMOS APROBADA CUALQUIER DECISI&Oacute;N.</strong></span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } elseif ($type == 21){
    	$asuntillo=mb_strtoupper($data['asunto']);
    	$Asunto="ACTUALIZACIÓN \"$asuntillo\""; $asuntoHeader="ELEVACIÓN PARA ASISTENCIA"; $nPrio=1; $Priority="High";
	    $mailBody='
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">El hilo del mensaje <em>("'.htmlspecialchars($data['asunto']).'")</em>, el cual había sido elevado para que intervinieramos, tiene un nuevo movimiento hecho por <strong><em>'.mb_strtoupper($data['interventor']).'</em></strong>. Este es el mensaje recibido:</span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                            	<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&nbsp;</span></span>
                                                </p>
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&nbsp;</span></span>
                                                </p>
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&nbsp;</span></span>
                                                </p>
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px; padding-right: 30px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong><em>'.nl2br($data['reply']).'</em></strong></span></span>
                                                </p>
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&nbsp;</span></span>
                                                </p>
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&nbsp;</span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div><!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                            	<p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&nbsp;</span></span>
                                                </p>

                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Es MUY IMPORTANTE que <u><strong>interact&uacute;es</strong></u> tan pronto como puedas para evitar nuevos conflictos en el futuro.</span></span>
                                                </p>

                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&nbsp;</span></span>
                                                </p>
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&nbsp;</span></span>
                                                </p>

                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Para responder o interactuar, debes ir al mensaje que ha sido elevado:</span></span>
                                                </p>
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&nbsp;&nbsp;En nuestro sitio web (walktechnology.cl), ve a "IR A MI CUENTA" -> MENSAJES -> <strong><em><u>'.trim(htmlspecialchars($data['asunto'])).'</u></em></strong>.</span></span>
                                                </p>

                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">&nbsp;</span></span>
                                                </p>

                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">Una vez allí, responde utilizando el espacio coloreado en <strong>VERDE</strong> (derecha).</span></span>
                                                </p>

                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;">NOTA: Los mensajes con proceso de intervención están marcados con un punto rojo en el asunto.</span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
                <tbody>
                    <tr>
                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:750px;" ><![endif]-->
                            <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                    <tr>
                                        <td align="left" style="font-size:0px;padding:0px 15px 9px 23px;word-break:break-word;">
                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#000000;">
                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>SI NO RESPONDES A TIEMPO, CONSIDERAREMOS APROBADA CUALQUIER DECISI&Oacute;N.</strong></span></span>
                                                </p>

                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>&nbsp;</strong></span></span>
                                                </p>

                                                <p><span style="font-family: arial, helvetica, sans-serif;"><span style="font-size: 17px;"><strong>Si tienes cualquier tipo de consulta o no puedes responder a la intervenci&oacute;n, CONT&Aacute;CTANOS A LA BREVEDAD.</strong></span></span>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!--[if mso | IE]> </td></tr></table><![endif]-->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>';
    } else{
    	return false; //exit("Ha ocurrido un error interno");
    }

    #Header y Footer
	$header='<!doctype html>
	<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">

		<head> <title></title> <meta http-equiv="X-UA-Compatible" content="IE=edge"> <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1"> <style type="text/css"> #outlook a{padding: 0;}.ReadMsgBody{width: 100%;}.ExternalClass{width: 100%;}.ExternalClass *{line-height: 100%;}body{margin: 0; padding: 0; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%;}table, td{border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt;}img{border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic;}p{display: block; margin: 13px 0;}</style> <style type="text/css"> @media only screen and (max-width:480px){@-ms-viewport{width: 320px;}@viewport{width: 320px;}}</style> <link href="https://fonts.googleapis.com/css?family=Ubuntu:300,400,500,700" rel="stylesheet" type="text/css"> <link href="https://fonts.googleapis.com/css?family=Cabin:400,700" rel="stylesheet" type="text/css"> <link href="https://fonts.googleapis.com/css?family=Arial" rel="stylesheet" type="text/css"> <style type="text/css"> @import url(https://fonts.googleapis.com/css?family=Ubuntu:300,400,500,700); @import url(https://fonts.googleapis.com/css?family=Cabin:400,700); @import url(https://fonts.googleapis.com/css?family=Arial); </style> <style type="text/css"> @media only screen and (min-width:480px){.mj-column-per-33{width: 33.333333% !important; max-width: 33.333333%;}.mj-column-per-100{width: 100% !important; max-width: 100%;}.mj-column-per-25{width: 25% !important; max-width: 25%;}.mj-column-per-75{width: 75% !important; max-width: 75%;}.mj-column-per-50{width: 50% !important; max-width: 50%;}}</style> <style type="text/css"> @media only screen and (max-width:480px){table.full-width-mobile{width: 100% !important;}td.full-width-mobile{width: auto !important;}}</style> <style type="text/css"> .hide_on_mobile{display: none !important;}@media only screen and (min-width: 480px){.hide_on_mobile{display: block !important;}}.hide_section_on_mobile{display: none !important;}@media only screen and (min-width: 480px){.hide_section_on_mobile{display: table !important;}}.hide_on_desktop{display: block !important;}@media only screen and (min-width: 480px){.hide_on_desktop{display: none !important;}}.hide_section_on_desktop{display: table !important;}@media only screen and (min-width: 480px){.hide_section_on_desktop{display: none !important;}}[owa] .mj-column-per-100{width: 100% !important;}[owa] .mj-column-per-50{width: 50% !important;}[owa] .mj-column-per-33{width: 33.333333333333336% !important;}p{margin: 0px;}@media only print and (min-width:480px){.mj-column-per-100{width: 100% !important;}.mj-column-per-40{width: 40% !important;}.mj-column-per-60{width: 60% !important;}.mj-column-per-50{width: 50% !important;}mj-column-per-33{width: 33.333333333333336% !important;}}</style></head>

	<body style="background-color:#8D20FB;">
	    <div style="background-color:#8D20FB;">
	        <!--[if mso | IE]> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
	        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
	                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="center" style="font-size:0px;padding:0px 0px 0px 0px;word-break:break-word;">
	                                            <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
	                                                <tbody>
	                                                    <tr>
	                                                        <td style="width:124px;"> <img height="auto" src="'.$walkLogo.'" style="border:0;display:block;outline:none;text-decoration:none;height:auto;width:100%;font-size:13px;"
	                                                                width="124"> </td>
	                                                    </tr>
	                                                </tbody>
	                                            </table>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
	                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="center" class="hide_on_mobile" style="font-size:0px;padding:23px 5px 23px 5px;word-break:break-word;">
	                                            <div style="font-family:Arial, sans-serif;font-size:11px;line-height:1.2;text-align:center;color:#000000;">
	                                                <p><strong><span style="font-size: 14px;">'.$asuntoHeader.'</span></strong></p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:249.99999750000003px;" ><![endif]-->
	                            <div class="mj-column-per-33 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td align="center" style="font-size:0px;padding:0px 0px 0px 0px;word-break:break-word;">
	                                            <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
	                                                <tbody>
	                                                    <tr>
	                                                        <td style="width:190px;">';
	                                                        	if (isset($secondLogo)){
	                                                        		$header.='<img height="auto" src="'.$secondLogo.'" style="border:0;display:block;outline:none;text-decoration:none;height:auto;width:100%;font-size:13px;"
	                                                                width="190">';
	                                                        	} $header.='
	                                                        </td>
	                                                    </tr>
	                                                </tbody>
	                                            </table>
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]> </td></tr></table><![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>
	        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->

	        <div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;"> <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;"> <tbody> <tr> <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;"> <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;"> <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%"> <tr> <td style="font-size:0px;padding:10px 25px;padding-top:3px;padding-right:10px;padding-bottom:3px;padding-left:10px;word-break:break-word;"> <p style="border-top:solid 1px #001CF7;font-size:1;margin:0px auto;width:100%;"> </p></td></tr></table> </div></td></tr></tbody> </table> </div>

	        <!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->';

	    $base=getProfileInfo($data['to'], 1); $name=profileShowName($base, null, $data['to']);
		if ($base['tipo'] == 1){ $saludoNombre="Estimados(as) $name,"; }
		else{ $saludoNombre="&iexcl;Hola $name!"; } $header.='

		<div style="background:#FBFBFB;background-color:#FBFBFB;Margin:0px auto;max-width:750px;"> <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#FBFBFB;background-color:#FBFBFB;width:100%;"> <tbody> <tr> <td style="direction:ltr;font-size:0px;padding:9px 0px 9px 0px;text-align:center;vertical-align:top;"> <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;"> <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%"> <tr> <td align="left" style="font-size:0px;padding:15px 15px 0px 16px;word-break:break-word;"> <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.2;text-align:left;color:#000000;"> <p><strong><span style="font-size: 24px; font-family: arial, helvetica, sans-serif;">'.$saludoNombre.'</span></strong></p></div></td></tr></table> </div></td></tr></tbody> </table> </div>
		<!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->';

    $footer='<!--[if mso | IE]> </td></tr></table> <table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:750px;" width="750" > <tr> <td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
	        <div style="background:#DE00BA;background-color:#DE00BA;Margin:0px auto;max-width:750px;">
	            <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#DE00BA;background-color:#DE00BA;width:100%;">
	                <tbody>
	                    <tr>
	                        <td style="direction:ltr;font-size:0px;padding:0px 0px 0px 0px;text-align:center;vertical-align:top;">
	                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"> <tr> <td class="" style="vertical-align:top;width:375px;" ><![endif]-->
	                            <div class="mj-column-per-50 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td style="font-size:0px;word-break:break-word;">
	                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="30" style="vertical-align:top;height:30px;"><![endif]-->
	                                            <div style="height:30px;"> &nbsp; </div>
	                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
	                                        </td>
	                                    </tr>
	                                    <tr>
	                                        <td align="left" style="font-size:0px;padding:0px 30px 0px 30px;word-break:break-word;">
	                                            <div style="font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:11px;line-height:1.5;text-align:left;color:#0A0A0A;">
	                                                <p><span style="font-family: arial, helvetica, sans-serif; color: #ecf0f1;" data-darkreader-inline-color><span style="font-size: 16px;">Atentamente,</span></span>
	                                                </p>
	                                                <p><span style="font-size: 16px; font-family: arial, helvetica, sans-serif; color: #ecf0f1;" data-darkreader-inline-color>Walk Technology Chile</span></p>
	                                            </div>
	                                        </td>
	                                    </tr>
	                                    <tr>
	                                        <td style="font-size:0px;word-break:break-word;">
	                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="30" style="vertical-align:top;height:30px;"><![endif]-->
	                                            <div style="height:30px;"> &nbsp; </div>
	                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]> </td><td class="" style="vertical-align:top;width:375px;" ><![endif]-->
	                            <div class="mj-column-per-50 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
	                                <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
	                                    <tr>
	                                        <td style="font-size:0px;word-break:break-word;">
	                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="30" style="vertical-align:top;height:30;"><![endif]-->
	                                            <div style="height:30;"> &nbsp; </div>
	                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
	                                        </td>
	                                    </tr>
	                                    <tr>
	                                        <td align="right" style="font-size:0px;padding:0px 30px 0px 0px;word-break:break-word;">
	                                            <!--[if mso | IE]> <table align="right" border="0" cellpadding="0" cellspacing="0" role="presentation" > <tr> <td><![endif]-->
	                                            <table align="right" border="0" cellpadding="0" cellspacing="0" role="presentation" style="float:none;display:inline-table;">
	                                                <tr>
	                                                    <td style="padding:4px;">
	                                                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:transparent;border-radius:3px;width:35px;">
	                                                            <tr>
	                                                                <td style="font-size:0;height:35px;vertical-align:middle;width:35px;"> <a href="https://www.facebook.com/walktechnology" target="_blank"> <img height="35" src="'.$assetsRoot.'facebook.png" style="border-radius:3px;display:block;" width="35"> </a>                                                                    </td>
	                                                            </tr>
	                                                        </table>
	                                                    </td>
	                                                </tr>
	                                            </table>
	                                            <!--[if mso | IE]> </td><td><![endif]-->
	                                            <table align="right" border="0" cellpadding="0" cellspacing="0" role="presentation" style="float:none;display:inline-table;">
	                                                <tr>
	                                                    <td style="padding:4px;">
	                                                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:transparent;border-radius:3px;width:35px;">
	                                                            <tr>
	                                                                <td style="font-size:0;height:35px;vertical-align:middle;width:35px;"> <a href="https://www.twitter.com/walktechnology" target="_blank"> <img height="35" src="'.$assetsRoot.'twitter.png" style="border-radius:3px;display:block;" width="35"> </a>                                                                    </td>
	                                                            </tr>
	                                                        </table>
	                                                    </td>
	                                                </tr>
	                                            </table>
	                                            <!--[if mso | IE]> </td><td><![endif]-->
	                                            <table align="right" border="0" cellpadding="0" cellspacing="0" role="presentation" style="float:none;display:inline-table;">
	                                                <tr>
	                                                    <td style="padding:4px;">
	                                                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:transparent;border-radius:3px;width:35px;">
	                                                            <tr>
	                                                                <td style="font-size:0;height:35px;vertical-align:middle;width:35px;"> <a href="https://www.instagram.com/walktechnology" target="_blank"> <img height="35" src="'.$assetsRoot.'instagram.png" style="border-radius:3px;display:block;" width="35"> </a>                                                                    </td>
	                                                            </tr>
	                                                        </table>
	                                                    </td>
	                                                </tr>
	                                            </table>
	                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
	                                        </td>
	                                    </tr>
	                                    <tr>
	                                        <td style="font-size:0px;word-break:break-word;">
	                                            <!--[if mso | IE]> <table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td height="30" style="vertical-align:top;height:30px;"><![endif]-->
	                                            <div style="height:30px;"> &nbsp; </div>
	                                            <!--[if mso | IE]> </td></tr></table><![endif]-->
	                                        </td>
	                                    </tr>
	                                </table>
	                            </div>
	                            <!--[if mso | IE]> </td></tr></table><![endif]-->
	                        </td>
	                    </tr>
	                </tbody>
	            </table>
	        </div>
	        <!--[if mso | IE]> </td></tr></table><![endif]-->
	    </div>
	</body></html>';

    #Configuración para el despacho
        //Remitente
            //$mail->setFrom('notificaciones@walktechnology.cl');
            $mail->From = 'notificaciones@walktechnology.cl';
            //$mail->AddCustomHeader("From: notificaciones@walktechnology.cl");
            $mail->FromName = "Walk Technology"; // Chile
        //Destinatario
            $Para=getAccEmail($data['to']);
            $mail->AddAddress("$Para");
            if (@$CC != null){ $mail->AddCC("$CC"); }
            if (@$BCC != null){ $mail->AddBCC("$BCC"); }
        //Asunto del correo
            $mail->Subject = $Asunto;

        //Enviado como HTML
            $mail->CharSet='UTF-8';
        //Prioridad
            //$mail->Priority = $nPrio; // 1 = High, 2 = Medium, 3 = Low
            //$mail->AddCustomHeader("X-MSMail-Priority: ".$Priority);
        //Configuración del cuerpo
            $mensaje = $header . $mailBody . $footer;
        //Carga del cuerpo al programa de envío
            $mail->Body = $mensaje;
            $mail->IsHTML(true);

    //Envío del mensaje
        $mail->Send();

    return true;
} catch (Exception $e) {
	return false;
	//echo $mail->ErrorInfo;
}
} ?>